<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Tech\Atm\Office\Model\LocationSchedule;
use Tech\Atm\Office\Model\LocationScheduleItem;
use Tech\Atm\Office\Model\LocationScheduleLabel;
use Tech\Atm\Office\Model\SegmentTime;

class LocationScheduleParse extends Command
{
    protected $signature = 'location:schedules {type : Тип импорта - atm или branch}';
    protected $description = 'Parse work hours data from XML format to structured array';

    // Лейблы для поиска в тексте
    protected array $labels = [
        'Касса для юридических лиц',
        'Касса',
        'Обслуживание юридических лиц',
        'Обслуживание физических лиц',
        'физических лиц',
        'юридических лиц',
        'Депозитарий',
        'Sales register for legal entities',
        'Cash',
        'Servicing of legal entities',
        'Service for individuals',
        'individuals',
        'The Depository',
        'Booking for entities',
        'Booking',
        'Timetable for the entities',
        'Depository',
        'касса',
        'обслуживание',
        'депозитарий'
    ];

    // Кэш для быстрого доступа к данным
    protected array $labelCache = [];
    protected array $segmentTimeCache = [];

    public function handle()
    {
        $type = $this->argument('type');

        if (!in_array($type, ['atm', 'branch'])) {
            $this->error('Неверный тип. Используйте: atm или branch');
            return CommandAlias::FAILURE;
        }

        $this->info("Starting location schedule parsing for type: {$type}...");

        // Загружаем кэш лейблов и временных отрезков
        $this->loadCaches();

        // Выбираем только нужные расписания
        $locationSchedules = LocationSchedule::where(
            'raw_schedule',
            'LIKE',
            $type === 'branch' ? '%workHours.workHours%' : '%workhours%'
        )->get();

        $bar = $this->output->createProgressBar(count($locationSchedules));
        $bar->start();

        foreach ($locationSchedules as $locationSchedule) {
            try {
                $this->processLocationSchedule($locationSchedule, $type);
            } catch (Exception $e) {
                $this->error("Error processing schedule {$locationSchedule->id}: ".$e->getMessage());
            }
            $bar->advance();
        }

        $bar->finish();
        $this->info("\nParsing completed! Processed ".count($locationSchedules)." schedules for type: {$type}");

        return CommandAlias::SUCCESS;
    }

    /**
     * Загружает кэш лейблов и временных отрезков
     */
    private function loadCaches(): void
    {
        $this->info('Loading caches...');

        // Загружаем лейблы
        $labels = LocationScheduleLabel::with('translations')->get();
        foreach ($labels as $label) {
            foreach ($label->translations as $translation) {
                $this->labelCache[$translation->name] = $label->id;
            }
        }

        // Загружаем временные отрезки
        $segmentTimes = SegmentTime::all();
        foreach ($segmentTimes as $segmentTime) {
            $key = $this->getSegmentTimeKey($segmentTime->day, $segmentTime->start, $segmentTime->end);
            $this->segmentTimeCache[$key] = $segmentTime->id;
        }

        $this->info('Caches loaded successfully.');
    }

    /**
     * Обрабатывает одно расписание
     */
    private function processLocationSchedule(LocationSchedule $locationSchedule, string $type): void
    {
        // Пропускаем если нет raw_schedule
        if (empty($locationSchedule->raw_schedule)) {
            $this->warn("Empty raw_schedule for schedule {$locationSchedule->id}");
            return;
        }

        // Проверяем соответствие типа
        $isBranchFormat = str_contains($locationSchedule->raw_schedule, 'workHours.workHours');
        $isAtmFormat = str_contains($locationSchedule->raw_schedule, 'workhours');

        if (($type === 'branch' && !$isBranchFormat) || ($type === 'atm' && !$isAtmFormat)) {
            $this->warn("Schedule {$locationSchedule->id} doesn't match type {$type}, skipping");
            return;
        }

        // Удаляем существующие items для этого расписания
        LocationScheduleItem::where('location_schedule_id', $locationSchedule->id)->delete();

        // Парсим в зависимости от типа
        $parsedData = $this->parseWorkHours($locationSchedule->raw_schedule, $type);

        if (empty($parsedData)) {
            $this->warn("No parsed data for schedule {$locationSchedule->id}");
            return;
        }

        // Сохраняем в базу
        foreach ($parsedData as $labelName => $schedule) {
            $this->saveScheduleItems($locationSchedule->id, $labelName, $schedule);
        }
    }

    /**
     * Парсит рабочие часы из текста (поддерживает оба формата)
     */
    private function parseWorkHours(string $content, string $type): array
    {
        // Для branch - только workHours.workHours
        if ($type === 'branch') {
            if (str_contains($content, 'workHours.workHours[')) {
                if (preg_match('/workHours\.workHours\[(.*?)\]$/s', $content, $matches)) {
                    $content = $matches[1];
                    // ДОБАВЛЕНО: проверка на HTML-контент
                    if (str_contains($content, '<br') || str_contains($content, '&lt;')) {
                        return $this->parseOfficeSchedule($content);
                    } else {
                        // Если это не HTML, пробуем как простой schedule
                        return $this->parseSimpleSchedule($content);
                    }
                }
            }
            $this->warn("Invalid branch format: {$content}");
            return [];
        }

        // Для atm - только workhours
        if ($type === 'atm') {
            if (str_contains($content, 'workhours[')) {
                if (preg_match('/workhours\[(.*?)\]$/s', $content, $matches)) {
                    $content = $matches[1];
                    return $this->parseSimpleSchedule($content);
                }
            }
            $this->warn("Invalid atm format: {$content}");
            return [];
        }

        return [];
    }

    /**
     * Парсит расписание офисов (оригинальный функционал)
     */
    private function parseOfficeSchedule(string $content): array
    {
        $this->info("Processing office schedule: {$content}");

        $result = [];

        // Удаляем HTML теги и лишние пробелы, но сохраняем структуру
        $content = preg_replace('/<br\s*\/?>/i', "\n", $content);
        $content = strip_tags($content);
        $content = preg_replace('/\s+/', ' ', $content);
        $content = mb_trim($content);

        $this->info("After cleanup: {$content}");

        // Разделяем контент по лейблам
        $pattern = '/('.implode('|', array_map('preg_quote', $this->labels)).')/u';

        $parts = preg_split($pattern, $content, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        $currentLabel = null;
        $scheduleText = '';

        foreach ($parts as $part) {
            $part = mb_trim($part);

            if (empty($part)) {
                continue;
            }

            // Проверяем, является ли часть лейблом
            if ($this->isLabel($part)) {
                $this->info("Found label: {$part}");

                // Если у нас уже есть лейбл и расписание, сохраняем предыдущий
                if ($currentLabel && !empty($scheduleText)) {
                    $parsedSchedule = $this->parseSchedule($scheduleText);
                    if ($parsedSchedule) {
                        $normalizedLabel = $this->normalizeLabel($currentLabel);
                        $result[$normalizedLabel] = $parsedSchedule;
                        $this->info("Saved schedule for: {$normalizedLabel}");
                    }
                }

                $currentLabel = $part;
                $scheduleText = '';
            } else {
                // Это часть расписания
                $scheduleText .= $part.' ';
            }
        }

        // Обрабатываем последний элемент
        if ($currentLabel && !empty($scheduleText)) {
            $parsedSchedule = $this->parseSchedule($scheduleText);
            if ($parsedSchedule) {
                $normalizedLabel = $this->normalizeLabel($currentLabel);
                $result[$normalizedLabel] = $parsedSchedule;
                $this->info("Saved final schedule for: {$normalizedLabel}");
            }
        }

        if (empty($result)) {
            $this->warn("No data parsed from office schedule");
        }

        return $result;
    }

    /**
     * Парсит простое расписание (для банкоматов)
     */
    private function parseSimpleSchedule(string $content): array
    {
        // Дополнительная проверка - если пришел формат офисов, пробуем парсить как office schedule
        if (str_contains($content, 'Касса') ||
            str_contains($content, 'юридических лиц') ||
            str_contains($content, 'физических лиц') ||
            str_contains($content, 'Депозитарий')) {
            $this->warn("Office format detected in simple parsing, trying office parser: {$content}");
            return $this->parseOfficeSchedule($content);
        }

        $result = [];

        // Нормализуем текст
        $content = strip_tags($content);
        $content = preg_replace('/\s+/', ' ', $content);
        $content = mb_trim($content);
        $content = mb_strtolower($content);

        $this->info("Processing simple schedule: {$content}");

        // Сначала пробуем сложные форматы
        $complexSchedule = $this->parseComplexFormats($content);
        if (!empty($complexSchedule)) {
            $defaultLabel = $this->findAvailableLabel();
            $result[$defaultLabel] = $complexSchedule;
            return $result;
        }

        // Затем стандартные паттерны
        $schedule = $this->parseSimpleSchedulePatterns($content);

        if ($schedule) {
            $defaultLabel = $this->findAvailableLabel();
            $result[$defaultLabel] = $schedule;
        }

        return $result;
    }

    /**
     * Парсит простые форматы расписания
     */
    private function parseSimpleSchedulePatterns(string $content): ?array
    {
        $content = mb_strtolower(mb_trim($content));
        $this->info("Parsing: {$content}");

        // 1. Круглосуточно
        if (str_contains($content, '24 hours') ||
            str_contains($content, 'круглосуточно') ||
            str_contains($content, 'ежедневно, круглосуточно')) {
            return $this->createAllDaysSchedule('00:00', '23:59');
        }

        // 2. Ежедневно одно время
        if (preg_match('/(ежедневно|every day|пн-вс|monday-sunday)[^:]*:\s*(\d{1,2}:\d{2})[^\d]*(\d{1,2}:\d{2})/iu', $content, $matches)) {
            return $this->createAllDaysSchedule($matches[2], $matches[3]);
        }

        if (preg_match('/(?:every day|daily)\s+from\s+(\d{1,2}:\d{2})\s+till\s+(\d{1,2}:\d{2})/iu', $content, $matches)) {
            return $this->createAllDaysSchedule($matches[1], $matches[2]);
        }

        if (preg_match('/from\s+(\d{1,2}:\d{2})\s+till\s+(\d{1,2}:\d{2})/iu', $content, $matches)) {
            return $this->createAllDaysSchedule($matches[1], $matches[2]);
        }

        // 3. Сложные форматы с индивидуальными днями
        $schedule = $this->parseComplexDayRanges($content);
        if (!empty($schedule)) {
            return $schedule;
        }

        // 4. Простые диапазоны (последнее средство)
        if (preg_match_all('/(\d{1,2}:\d{2})[^\d]*(\d{1,2}:\d{2})/u', $content, $matches)) {
            return $this->parseByTimeCount($content, $matches);
        }

        $this->warn("Cannot parse schedule: {$content}");
        return null;
    }

    private function parseComplexDayRanges(string $content): array
    {
        $schedule = array_fill_keys([
            'monday_start', 'monday_end', 'tuesday_start', 'tuesday_end',
            'wednesday_start', 'wednesday_end', 'thursday_start', 'thursday_end',
            'friday_start', 'friday_end', 'saturday_start', 'saturday_end',
            'sunday_start', 'sunday_end'
        ], null);

        // Маппинг дней
        $dayMap = [
            'пн' => 'monday', 'mon' => 'monday', 'monday' => 'monday',
            'вт' => 'tuesday', 'tue' => 'tuesday', 'tuesday' => 'tuesday',
            'ср' => 'wednesday', 'wed' => 'wednesday', 'wednesday' => 'wednesday',
            'чт' => 'thursday', 'thu' => 'thursday', 'thursday' => 'thursday',
            'пт' => 'friday', 'fri' => 'friday', 'friday' => 'friday',
            'сб' => 'saturday', 'sat' => 'saturday', 'saturday' => 'saturday',
            'вс' => 'sunday', 'sun' => 'sunday', 'sunday' => 'sunday'
        ];

        // Разбиваем на части по запятым
        $parts = preg_split('/,\s*/u', $content);

        foreach ($parts as $part) {
            $part = mb_trim($part);

            // Пропускаем пустые части
            if (empty($part)) {
                continue;
            }

            // Проверяем на "выходной"
            if (str_contains($part, 'выходной') || str_contains($part, 'closed') || mb_trim($part) === '-') {
                continue; // Пропускаем выходные дни
            }

            // Ищем дни и время
            if (preg_match('/((?:[а-яa-z]+(?:-[а-яa-z]+)?)+)[^:]*:\s*([^\d]*)(\d{1,2}:\d{2})[^\d]*(\d{1,2}:\d{2})/iu', $part, $matches)) {
                $daysStr = mb_trim($matches[1]);
                $startTime = $matches[3];
                $endTime = $matches[4];

                $this->processDayRange($daysStr, $startTime, $endTime, $dayMap, $schedule);
            }
            // Альтернативный формат: дни с дефисами
            elseif (preg_match('/([а-яa-z]+-[а-яa-z]+)[^\d]*(\d{1,2}:\d{2})[^\d]*(\d{1,2}:\d{2})/iu', $part, $matches)) {
                $daysStr = mb_trim($matches[1]);
                $startTime = $matches[2];
                $endTime = $matches[3];

                $this->processDayRange($daysStr, $startTime, $endTime, $dayMap, $schedule);
            }
            // Формат с индивидуальными днями через запятую
            elseif (preg_match('/((?:[а-яa-z]+,?\s*)+)[^\d]*(\d{1,2}:\d{2})[^\d]*(\d{1,2}:\d{2})/iu', $part, $matches)) {
                $daysStr = mb_trim($matches[1]);
                $startTime = $matches[2];
                $endTime = $matches[3];

                $this->processDayRange($daysStr, $startTime, $endTime, $dayMap, $schedule);
            }
            // Формат с 24 hours
            elseif (preg_match('/([а-яa-z]+)[^:]*:\s*24 hours/iu', $part, $matches)) {
                $daysStr = mb_trim($matches[1]);
                $this->processDayRange($daysStr, '00:00', '23:59', $dayMap, $schedule);
            }
        }

        return $schedule;
    }

    private function processDayRange(string $daysStr, string $startTime, string $endTime, array $dayMap, array &$schedule): void
    {
        $daysStr = mb_strtolower(mb_trim($daysStr));

        // Обработка диапазонов дней
        if (str_contains($daysStr, '-')) {
            list($startDay, $endDay) = explode('-', $daysStr);
            $startDay = mb_trim($startDay);
            $endDay = mb_trim($endDay);

            if (isset($dayMap[$startDay], $dayMap[$endDay])) {
                $startIndex = array_search($dayMap[$startDay], array_values($dayMap));
                $endIndex = array_search($dayMap[$endDay], array_values($dayMap));

                if ($startIndex !== false && $endIndex !== false) {
                    $days = array_slice(array_values($dayMap), $startIndex, $endIndex - $startIndex + 1);
                    foreach ($days as $day) {
                        $schedule[$day.'_start'] = $startTime;
                        $schedule[$day.'_end'] = $endTime;
                    }
                }
            }
        }
        // Обработка отдельных дней через запятую
        elseif (str_contains($daysStr, ',')) {
            $days = array_map('trim', explode(',', $daysStr));
            foreach ($days as $day) {
                if (isset($dayMap[$day])) {
                    $schedule[$dayMap[$day].'_start'] = $startTime;
                    $schedule[$dayMap[$day].'_end'] = $endTime;
                }
            }
        }
        // Один день
        else {
            if (isset($dayMap[$daysStr])) {
                $schedule[$dayMap[$daysStr].'_start'] = $startTime;
                $schedule[$dayMap[$daysStr].'_end'] = $endTime;
            }
        }
    }

    private function parseByTimeCount(string $content, array $matches): array
    {
        $timeCount = count($matches[1]);

        switch ($timeCount) {
            case 1:
                return $this->createAllDaysSchedule($matches[1][0], $matches[2][0]);

            case 2:
                // Будни + выходные
                return [
                    'monday_start' => $matches[1][0], 'monday_end' => $matches[2][0],
                    'tuesday_start' => $matches[1][0], 'tuesday_end' => $matches[2][0],
                    'wednesday_start' => $matches[1][0], 'wednesday_end' => $matches[2][0],
                    'thursday_start' => $matches[1][0], 'thursday_end' => $matches[2][0],
                    'friday_start' => $matches[1][0], 'friday_end' => $matches[2][0],
                    'saturday_start' => $matches[1][1], 'saturday_end' => $matches[2][1],
                    'sunday_start' => $matches[1][1], 'sunday_end' => $matches[2][1]
                ];

            case 3:
                // Пн-Чт, Пт, Сб-Вс
                return [
                    'monday_start' => $matches[1][0], 'monday_end' => $matches[2][0],
                    'tuesday_start' => $matches[1][0], 'tuesday_end' => $matches[2][0],
                    'wednesday_start' => $matches[1][0], 'wednesday_end' => $matches[2][0],
                    'thursday_start' => $matches[1][0], 'thursday_end' => $matches[2][0],
                    'friday_start' => $matches[1][1], 'friday_end' => $matches[2][1],
                    'saturday_start' => $matches[1][2], 'saturday_end' => $matches[2][2],
                    'sunday_start' => $matches[1][2], 'sunday_end' => $matches[2][2]
                ];

            default:
                // Для 4+ временных диапазонов используем первый для всех
                $this->warn("Multiple time ranges found, using first for all days: {$content}");
                return $this->createAllDaysSchedule($matches[1][0], $matches[2][0]);
        }
    }

    /**
     * Создает расписание для всех дней
     */
    private function createAllDaysSchedule(string $start, string $end): array
    {
        return [
            'monday_start' => $start, 'monday_end' => $end,
            'tuesday_start' => $start, 'tuesday_end' => $end,
            'wednesday_start' => $start, 'wednesday_end' => $end,
            'thursday_start' => $start, 'thursday_end' => $end,
            'friday_start' => $start, 'friday_end' => $end,
            'saturday_start' => $start, 'saturday_end' => $end,
            'sunday_start' => $start, 'sunday_end' => $end
        ];
    }

    /**
     * Находит доступный лейбл для использования
     */
    private function findAvailableLabel(): string
    {
        // Пробуем найти "Обслуживание физических лиц" или аналогичный
        $preferredLabels = [
            'Обслуживание физических лиц',
            'Service for individuals',
            'Касса',
            'Cash'
        ];

        foreach ($preferredLabels as $label) {
            if (isset($this->labelCache[$label])) {
                return $label;
            }
        }

        // Если не нашли, возвращаем первый доступный
        return array_key_first($this->labelCache) ?? 'Обслуживание физических лиц';
    }

    /**
     * Проверяет, является ли текст лейблом
     */
    private function isLabel(string $text): bool
    {
        foreach ($this->labels as $label) {
            if (str_contains($text, $label)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Нормализует лейбл к стандартному виду
     */
    private function normalizeLabel(string $label): string
    {
        $originalLabel = $label;
        $label = mb_trim($label);
        $labelLower = mb_strtolower($label);

        $this->info("Normalizing label: '{$originalLabel}'");

        // Специальная обработка для "Касса для юридических лиц"
        if (str_contains($labelLower, 'касса') &&
            (str_contains($labelLower, 'юридических') || str_contains($labelLower, 'legal'))) {
            $this->info("✓ Special normalization: касса + юридических -> Касса для юридических лиц");
            return 'Касса для юридических лиц';
        }

        $mapping = [
            'касса для юридических лиц' => 'Касса для юридических лиц',
            'sales register for legal entities' => 'Касса для юридических лиц',
            'обслуживание юридических лиц' => 'Обслуживание юридических лиц',
            'servicing of legal entities' => 'Обслуживание юридических лиц',
            'обслуживание физических лиц' => 'Обслуживание физических лиц',
            'service for individuals' => 'Обслуживание физических лиц',
            'физических лиц' => 'Обслуживание физических лиц',
            'юридических лиц' => 'Обслуживание юридических лиц',
            'the depository' => 'Депозитарий',
            'depository' => 'Депозитарий',
            'депозитарий' => 'Депозитарий',
            'cash' => 'Касса',
            'касса' => 'Касса',
            'booking' => 'Касса',
            'individuals' => 'Обслуживание физических лиц'
        ];

        foreach ($mapping as $from => $to) {
            if (str_contains($labelLower, $from)) {
                $this->info("✓ Normalized '{$originalLabel}' -> '{$to}'");
                return $to;
            }
        }

        $this->info("➡ No normalization for: '{$originalLabel}'");
        return $label;
    }

    /**
     * Парсит расписание из текста (специально для офисов)
     */
    private function parseSchedule(string $scheduleText): ?array
    {
        $scheduleText = mb_trim($scheduleText);
        $this->info("Parsing schedule text: {$scheduleText}");

        if (empty($scheduleText)) {
            return null;
        }

        $result = [
            'monday_start' => null, 'monday_end' => null,
            'tuesday_start' => null, 'tuesday_end' => null,
            'wednesday_start' => null, 'wednesday_end' => null,
            'thursday_start' => null, 'thursday_end' => null,
            'friday_start' => null, 'friday_end' => null,
            'saturday_start' => null, 'saturday_end' => null,
            'sunday_start' => null, 'sunday_end' => null
        ];

        // Обрабатываем Понедельник-Четверг (русский и английский)
        if (preg_match('/(Понедельник-Четверг|Monday-Thursday):\s*(?:с|from)?\s*(\d{1,2}:\d{2})\s*(?:до|till)\s*(\d{1,2}:\d{2})/iu', $scheduleText, $matches)) {
            $result['monday_start'] = $matches[2];
            $result['monday_end'] = $matches[3];
            $result['tuesday_start'] = $matches[2];
            $result['tuesday_end'] = $matches[3];
            $result['wednesday_start'] = $matches[2];
            $result['wednesday_end'] = $matches[3];
            $result['thursday_start'] = $matches[2];
            $result['thursday_end'] = $matches[3];
            $this->info("Found Monday-Thursday: {$matches[2]} - {$matches[3]}");
        }

        // Обрабатываем Пятницу (русский и английский)
        if (preg_match('/(Пятница|Friday):\s*(?:с|from)?\s*(\d{1,2}:\d{2})\s*(?:до|till)\s*(\d{1,2}:\d{2})/iu', $scheduleText, $matches)) {
            $result['friday_start'] = $matches[2];
            $result['friday_end'] = $matches[3];
            $this->info("Found Friday: {$matches[2]} - {$matches[3]}");
        }

        // Обрабатываем Понедельник-Пятницу (русский и английский)
        if (preg_match('/(Понедельник-Пятница|Monday-Friday):\s*(?:с|from)?\s*(\d{1,2}:\d{2})\s*(?:до|till)\s*(\d{1,2}:\d{2})/iu', $scheduleText, $matches)) {
            $result['monday_start'] = $matches[2];
            $result['monday_end'] = $matches[3];
            $result['tuesday_start'] = $matches[2];
            $result['tuesday_end'] = $matches[3];
            $result['wednesday_start'] = $matches[2];
            $result['wednesday_end'] = $matches[3];
            $result['thursday_start'] = $matches[2];
            $result['thursday_end'] = $matches[3];
            $result['friday_start'] = $matches[2];
            $result['friday_end'] = $matches[3];
            $this->info("Found Monday-Friday: {$matches[2]} - {$matches[3]}");
        }

        // Обрабатываем Субботу (русский и английский)
        if (preg_match('/(Суббота|Saturday):\s*(?:с|from)?\s*(\d{1,2}:\d{2})\s*(?:до|till)\s*(\d{1,2}:\d{2})/iu', $scheduleText, $matches)) {
            $result['saturday_start'] = $matches[2];
            $result['saturday_end'] = $matches[3];
            $this->info("Found Saturday: {$matches[2]} - {$matches[3]}");
        }

        // Обрабатываем Воскресенье (русский и английский)
        if (preg_match('/(Воскресенье|Sunday):\s*(?:с|from)?\s*(\d{1,2}:\d{2})\s*(?:до|till)\s*(\d{1,2}:\d{2})/iu', $scheduleText, $matches)) {
            $result['sunday_start'] = $matches[2];
            $result['sunday_end'] = $matches[3];
            $this->info("Found Sunday: {$matches[2]} - {$matches[3]}");
        }

        // Обрабатываем отдельные дни с английским форматом времени
        if (preg_match('/(Monday-Thursday):\s*from\s*(\d{1,2}:\d{2})\s*till\s*(\d{1,2}:\d{2})/iu', $scheduleText, $matches)) {
            $result['monday_start'] = $matches[2];
            $result['monday_end'] = $matches[3];
            $result['tuesday_start'] = $matches[2];
            $result['tuesday_end'] = $matches[3];
            $result['wednesday_start'] = $matches[2];
            $result['wednesday_end'] = $matches[3];
            $result['thursday_start'] = $matches[2];
            $result['thursday_end'] = $matches[3];
            $this->info("Found English Monday-Thursday: {$matches[2]} - {$matches[3]}");
        }

        if (preg_match('/(Friday):\s*from\s*(\d{1,2}:\d{2})\s*till\s*(\d{1,2}:\d{2})/iu', $scheduleText, $matches)) {
            $result['friday_start'] = $matches[2];
            $result['friday_end'] = $matches[3];
            $this->info("Found English Friday: {$matches[2]} - {$matches[3]}");
        }

        if (preg_match('/(Monday-Friday):\s*from\s*(\d{1,2}:\d{2})\s*till\s*(\d{1,2}:\d{2})/iu', $scheduleText, $matches)) {
            $result['monday_start'] = $matches[2];
            $result['monday_end'] = $matches[3];
            $result['tuesday_start'] = $matches[2];
            $result['tuesday_end'] = $matches[3];
            $result['wednesday_start'] = $matches[2];
            $result['wednesday_end'] = $matches[3];
            $result['thursday_start'] = $matches[2];
            $result['thursday_end'] = $matches[3];
            $result['friday_start'] = $matches[2];
            $result['friday_end'] = $matches[3];
            $this->info("Found English Monday-Friday: {$matches[2]} - {$matches[3]}");
        }

        // Проверяем, есть ли вообще данные
        $hasData = false;
        foreach ($result as $value) {
            if ($value !== null) {
                $hasData = true;
                break;
            }
        }

        if (!$hasData) {
            $this->warn("No schedule data found in: {$scheduleText}");
            return null;
        }

        return $result;
    }

    /**
     * Сохраняет элементы расписания в базу
     */
    private function saveScheduleItems(string $locationScheduleId, string $labelName, array $schedule): void
    {
        $this->info("Processing label: {$labelName} for schedule: {$locationScheduleId}");

        $labelId = $this->getLabelId($labelName);
        if (!$labelId) {
            $this->warn("Label not found: {$labelName}");
            return;
        }

        $allSegments = [];
        $daysMapping = [
            'monday' => 1, 'tuesday' => 2, 'wednesday' => 3,
            'thursday' => 4, 'friday' => 5, 'saturday' => 6, 'sunday' => 7
        ];

        foreach ($daysMapping as $dayKey => $dayNumber) {
            $startKey = $dayKey.'_start';
            $endKey = $dayKey.'_end';

            // Пропускаем дни без времени
            if (!empty($schedule[$startKey]) && !empty($schedule[$endKey]) &&
                $schedule[$startKey] !== null && $schedule[$endKey] !== null) {
                $formattedStart = $this->formatTime($schedule[$startKey]);
                $formattedEnd = $this->formatTime($schedule[$endKey]);

                if ($formattedStart && $formattedEnd) {
                    $allSegments[] = [
                        'day' => $dayNumber,
                        'start' => $formattedStart,
                        'end' => $formattedEnd
                    ];
                    $this->info("Added segment: day {$dayNumber}, {$formattedStart} - {$formattedEnd}");
                }
            }
        }

        $this->info("Total segments to process: ".count($allSegments));

        foreach ($allSegments as $segmentData) {
            $segmentTimeId = $this->getOrCreateSegmentTime($segmentData);
            if (!$segmentTimeId) {
                $this->error("Failed to create segment time for day {$segmentData['day']}");
                continue;
            }

            // Проверка на существование записи
            $existingItem = LocationScheduleItem::where([
                'location_schedule_id' => $locationScheduleId,
                'location_schedule_label_id' => $labelId,
                'segment_time_id' => $segmentTimeId
            ])->first();

            if (!$existingItem) {
                try {
                    LocationScheduleItem::create([
                        'location_schedule_id' => $locationScheduleId,
                        'location_schedule_label_id' => $labelId,
                        'segment_time_id' => $segmentTimeId
                    ]);
                    $this->info("Created schedule item for day {$segmentData['day']}");
                } catch (Exception $e) {
                    $this->error("Error creating schedule item: ".$e->getMessage());
                }
            } else {
                $this->info("Schedule item already exists for day {$segmentData['day']}");
            }
        }
    }

    /**
     * Получает ID лейбла по названию
     */
    private function getLabelId(string $labelName): ?string
    {
        return $this->labelCache[$labelName] ?? null;
    }

    /**
     * Форматирует время в правильный формат
     */
    private function formatTime(?string $time): ?string
    {
        if (!$time) {
            return null;
        }

        $time = mb_trim($time);

        // Добавляем ведущий ноль если нужно (9:30 -> 09:30)
        if (preg_match('/^(\d):(\d{2})$/', $time, $matches)) {
            $time = '0'.$matches[1].':'.$matches[2];
        }

        // Добавляем секунды если нужно
        if (mb_strlen($time) === 5 && mb_substr_count($time, ':') === 1) {
            return $time.':00';
        }

        // Проверяем корректность времени
        if (preg_match('/^(\d{1,2}):(\d{2}):(\d{2})$/', $time) ||
            preg_match('/^(\d{1,2}):(\d{2})$/', $time)) {
            return $time;
        }

        $this->warn("Invalid time format: {$time}");
        return null;
    }

    /**
     * Дополнительная обработка сложных форматов
     */
    private function parseComplexFormats(string $content): array
    {
        $content = mb_strtolower(mb_trim($content));

        if (preg_match('/Every day  from (\d{1,2}:\d{2}) till (\d{1,2}:\d{2})/u', $content, $matches)) {
            return $this->createAllDaysSchedule($matches[1], $matches[2]);
        }

        // Обработка формата "ежедневно с 2:00 до 21:00"
        if (preg_match('/ежедневно с (\d{1,2}:\d{2}) до (\d{1,2}:\d{2})/u', $content, $matches)) {
            return $this->createAllDaysSchedule($matches[1], $matches[2]);
        }

        // Обработка формата "пн-пт: 10:00-19:00, сб: 10:00-14:00"
        if (preg_match('/(пн-пт|monday-friday):\s*(\d{1,2}:\d{2})-(\d{1,2}:\d{2}).*?(сб|saturday):\s*(\d{1,2}:\d{2})-(\d{1,2}:\d{2})/iu', $content, $matches)) {
            return [
                'monday_start' => $matches[2], 'monday_end' => $matches[3],
                'tuesday_start' => $matches[2], 'tuesday_end' => $matches[3],
                'wednesday_start' => $matches[2], 'wednesday_end' => $matches[3],
                'thursday_start' => $matches[2], 'thursday_end' => $matches[3],
                'friday_start' => $matches[2], 'friday_end' => $matches[3],
                'saturday_start' => $matches[5], 'saturday_end' => $matches[6],
                'sunday_start' => null, 'sunday_end' => null
            ];
        }

        // Добавьте здесь другие сложные форматы по мере необходимости

        return [];
    }

    /**
     * Генерирует ключ для кэша временных отрезков
     */
    private function getSegmentTimeKey(int $day, string $start, string $end): string
    {
        return $day.'_'.$start.'_'.$end;
    }

    /**
     * Получает или создает временной отрезок
     */
    private function getOrCreateSegmentTime(array $segmentData): ?string
    {
        if (empty($segmentData['day']) || empty($segmentData['start']) || empty($segmentData['end'])) {
            $this->error("Invalid segment data: ".json_encode($segmentData));
            return null;
        }

        $key = $this->getSegmentTimeKey($segmentData['day'], $segmentData['start'], $segmentData['end']);

        // Проверяем в кэше
        if (isset($this->segmentTimeCache[$key])) {
            return $this->segmentTimeCache[$key];
        }

        // Создаем новый отрезок
        try {
            $segmentTime = SegmentTime::create([
                'day' => $segmentData['day'],
                'start' => $segmentData['start'],
                'end' => $segmentData['end']
            ]);

            $this->segmentTimeCache[$key] = $segmentTime->id;
            return $segmentTime->id;
        } catch (Exception $e) {
            $this->error("Error creating segment time for key {$key}: ".$e->getMessage());

            // Попробуем найти существующий отрезок в базе (на случай если кэш устарел)
            try {
                $existingSegment = SegmentTime::query()
                    ->where('day', $segmentData['day'])
                    ->where('start', $segmentData['start'])
                    ->where('end', $segmentData['end'])
                    ->first();

                if ($existingSegment) {
                    $this->segmentTimeCache[$key] = $existingSegment->id;
                    return $existingSegment->id;
                }
            } catch (Exception $e2) {
                $this->error("Error finding existing segment time: ".$e2->getMessage());
            }

            return null;
        }
    }
}
