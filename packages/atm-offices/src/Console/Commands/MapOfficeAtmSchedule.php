<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Tech\Atm\Office\Enums\LocationType;
use Tech\Atm\Office\Model\Import;
use Tech\Atm\Office\Services\SegmentTimeService;

class MapOfficeAtmSchedule extends Command
{
    protected $signature = 'map:schedules {type : Тип импорта - branch или atm}';

    protected $description = 'Map office work schedules to time segments for Branch or ATM';

    private array $dayMap = [
        // Русские
        'Понедельник' => 1, 'понедельник' => 1,
        'Вторник' => 2, 'вторник' => 2,
        'Среда' => 3, 'среда' => 3,
        'Четверг' => 4, 'четверг' => 4,
        'Пятница' => 5, 'пятница' => 5,
        'Суббота' => 6, 'суббота' => 6,
        'Воскресенье' => 7, 'воскресенье' => 7,

        // Русские сокращения
        'пн' => 1, 'Пн' => 1, 'пн.' => 1,
        'вт' => 2, 'Вт' => 2, 'вт.' => 2,
        'ср' => 3, 'Ср' => 3, 'ср.' => 3,
        'чт' => 4, 'Чт' => 4, 'чт.' => 4,
        'пт' => 5, 'Пт' => 5, 'пт.' => 5,
        'сб' => 6, 'Сб' => 6, 'сб.' => 6,
        'вс' => 7, 'Вс' => 7, 'вс.' => 7,

        // Английские
        'Monday' => 1, 'monday' => 1,
        'Tuesday' => 2, 'tuesday' => 2,
        'Wednesday' => 3, 'wednesday' => 3,
        'Thursday' => 4, 'thursday' => 4,
        'Friday' => 5, 'friday' => 5,
        'Saturday' => 6, 'saturday' => 6,
        'Sunday' => 7, 'sunday' => 7,

        // Английские сокращения
        'mon' => 1, 'Mon' => 1, 'mon.' => 1,
        'tue' => 2, 'Tue' => 2, 'tue.' => 2,
        'wed' => 3, 'Wed' => 3, 'wed.' => 3,
        'thu' => 4, 'Thu' => 4, 'thu.' => 4,
        'fri' => 5, 'Fri' => 5, 'fri.' => 5,
        'sat' => 6, 'Sat' => 6, 'sat.' => 6,
        'sun' => 7, 'Sun' => 7, 'sun.' => 7,

        // Ежедневно/круглосуточно
        'ежедневно' => 'all', 'Ежедневно' => 'all',
        'круглосуточно' => 'all', 'Круглосуточно' => 'all',
        'every day' => 'all', 'Every day' => 'all',
        '24 hours' => 'all', '24h' => 'all',
        'в режиме работы организации' => 'all',
        'В режиме работы организации' => 'all',
    ];

    public function __construct(
        protected SegmentTimeService $segmentTimeService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $typeInput = mb_strtolower($this->argument('type'));

        $locationType = match ($typeInput) {
            'branch' => LocationType::BRANCH,
            'atm' => LocationType::ATM,
            default => null
        };

        if (!$locationType) {
            $this->error('Неверный тип. Используйте: branch или atm');
            return CommandAlias::FAILURE;
        }

        $import = Import::where('type', $locationType->value)->first();

        if (!$import) {
            $this->error("Import record with name '{$locationType->name}' not found");
            return CommandAlias::FAILURE;
        }

        $mapping = $import->mapping;

        if (!isset($mapping['segment_times'])) {
            $this->error('No segment_times found in mapping');
            return CommandAlias::FAILURE;
        }

        $this->info("Starting to map schedules for {$locationType->name}...");
        $this->info('Total schedules to process: '.count($mapping['segment_times']));

        $processed = 0;
        $total = count($mapping['segment_times']);

        foreach ($mapping['segment_times'] as $index => $segmentTimeData) {
            if (!isset($segmentTimeData['path'])) {
                continue;
            }

            $scheduleText = $segmentTimeData['path'];
            $matchingSegments = $this->findMinMaxSegments($scheduleText);

            if (!empty($matchingSegments)) {
                $mapping['segment_times'][$index]['segment_times'] = $matchingSegments;
                $processed++;

                if ($processed % 10 === 0) {
                    $this->info("Processed {$processed}/{$total} schedules");
                }
            } else {
                $this->warn("No segments found for: ".mb_substr($scheduleText, 0, 50)."...");
            }
        }

        $import->mapping = $mapping;
        $import->save();

        $this->info("Successfully mapped {$processed}/{$total} schedules for {$locationType->name}");
        return CommandAlias::SUCCESS;
    }

    private function findMinMaxSegments(string $scheduleText): array
    {
        // Для Branch: workHours.workHours[...]
        if (preg_match('/workHours\.workHours\[(.*?)\]$/s', $scheduleText, $matches)) {
            $content = $matches[1];
            return $this->processBranchContent($content);
        }

        // Для ATM: workhours[...]
        if (preg_match('/workhours\[(.*?)\]$/s', $scheduleText, $matches)) {
            $content = $matches[1];
            return $this->processAtmContent($content);
        }

        return [];
    }

    private function processBranchContent(string $content): array
    {
        $timeSlots = [];

        $blocks = preg_split('/<br\s*\/?>\s*<p>|<\/p>\s*<br\s*\/?>/', $content);

        foreach ($blocks as $block) {
            $block = mb_trim(strip_tags($block));
            if (empty($block)) {
                continue;
            }

            $timeSlots = array_merge($timeSlots, $this->extractTimeSlotsFromBlock($block));
        }

        $dayTimeRanges = $this->calculateDayTimeRanges($timeSlots);
        return $this->findOrCreateMatchingSegments($dayTimeRanges);
    }

    private function processAtmContent(string $content): array
    {
        $content = mb_trim(strip_tags($content));
        if (empty($content)) {
            return [];
        }

        if (preg_match('/^(круглосуточно|Круглосуточно|24 hours|24h|В режиме работы организации)$/iu', $content)) {
            $this->info("DEBUG: Found круглосуточно pattern: {$content}");
            // Создаем слоты для всех дней с 00:00 до 23:59
            $timeSlots = [];
            for ($day = 1; $day <= 7; $day++) {
                $timeSlots[] = [
                    'day' => $day,
                    'start' => '00:00:00',
                    'end' => '23:59:59'
                ];
            }
            $dayTimeRanges = $this->calculateDayTimeRanges($timeSlots);
            return $this->findOrCreateMatchingSegments($dayTimeRanges);
        }

        $timeSlots = $this->extractTimeSlotsFromBlock($content);
        $dayTimeRanges = $this->calculateDayTimeRanges($timeSlots);

        return $this->findOrCreateMatchingSegments($dayTimeRanges);
    }

    private function extractTimeSlotsFromBlock(string $block): array
    {
        $this->info("DEBUG: Parsing block: ".mb_substr($block, 0, 100));

        $timeSlots = [];

        // Обрабатываем случай, когда весь блок - это "Круглосуточно"
        if (preg_match('/^(круглосуточно|Круглосуточно|24 hours|24h)$/iu', mb_trim($block))) {
            $this->info("DEBUG: Processing круглосуточно block");
            for ($day = 1; $day <= 7; $day++) {
                $timeSlots[] = [
                    'day' => $day,
                    'start' => '00:00:00',
                    'end' => '23:59:59'
                ];
            }
            return $timeSlots;
        }

        if (str_contains($block, ';')) {
            $parts = explode(';', $block);
            foreach ($parts as $part) {
                $partTimeSlots = $this->extractTimeSlotsFromBlock(mb_trim($part));
                $timeSlots = array_merge($timeSlots, $partTimeSlots);
            }
            return $timeSlots;
        }

        $days = $this->extractDaysFromBlock($block);

        // ОБНОВЛЕННЫЕ ПАТТЕРНЫ ДЛЯ ВРЕМЕНИ
        $timePatterns = [
            // Русские: c 10:00 по 19:00 (3 элемента) - ИСПРАВЛЕННЫЙ ПАТТЕРН
            '/c\s*(\d{1,2}:\d{2})\s*по\s*(\d{1,2}:\d{2})/iu',

            // Русские: с 10:00 до 19:00 (3 элемента) - ИСПРАВЛЕННЫЙ ПАТТЕРН
            '/с\s*(\d{1,2}:\d{2})\s*до\s*(\d{1,2}:\d{2})/iu',

            // Русские: 10:00-19:00 (3 элемента)
            '/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/u',

            // Русские: 10:00 - 19:00 (3 элемента) - с пробелами
            '/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/u',

            // Английские: from 10:30 till 17:00 (3 элемента)
            '/from\s*(\d{1,2}:\d{2})\s*till\s*(\d{1,2}:\d{2})/i',

            // Английские: 10:30 to 17:00 (3 элемента)
            '/(\d{1,2}:\d{2})\s*to\s*(\d{1,2}:\d{2})/i',

            // Русские форматы с точками: c 10.00 по 19.00 (5 элементов)
            '/c\s*(\d{1,2})\.(\d{2})\s*по\s*(\d{1,2})\.(\d{2})/iu',
            '/с\s*(\d{1,2})\.(\d{2})\s*до\s*(\d{1,2})\.(\d{2})/iu',

            // Формат 24h и круглосуточно
            '/24\s*hours?/i',
            '/круглосуточно/i'
        ];

        $timeFound = false;

        foreach ($timePatterns as $pattern) {
            if (preg_match_all($pattern, $block, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $this->info("DEBUG: Found time pattern: ".json_encode($match));

                    // Определяем тип формата по количеству элементов
                    if (count($match) === 3) {
                        // Формат: c 09:00 по 18:00
                        $startTime = $this->normalizeTime($match[1]);
                        $endTime = $this->normalizeTime($match[2]);
                    } elseif (count($match) === 5) {
                        // Формат: c 10.00 по 19.00
                        $startTime = $match[1].':'.$match[2].':00';
                        $endTime = $match[3].':'.$match[4].':00';
                    } else {
                        // Для круглосуточного режима
                        $startTime = '00:00:00';
                        $endTime = '23:59:59';
                    }

                    foreach ($days as $day) {
                        $timeSlots[] = [
                            'day' => $day,
                            'start' => $startTime,
                            'end' => $endTime
                        ];
                    }

                    $timeFound = true;
                    $this->info("DEBUG: Created slots for days: ".json_encode($days)." with time: {$startTime} - {$endTime}");
                    break;
                }
            }
            if ($timeFound) {
                break;
            }
        }

        // Если время не найдено, но есть дни - используем время по умолчанию
        if (empty($timeSlots)) {
            $this->info("DEBUG: No time pattern found, using default time");
            foreach ($days as $day) {
                $timeSlots[] = [
                    'day' => $day,
                    'start' => '00:00:00',
                    'end' => '23:59:59'
                ];
            }
        }

        return $timeSlots;
    }

    private function normalizeTime(string $time): string
    {
        $time = mb_trim($time);
        if (preg_match('/^\d{1,2}:\d{2}$/', $time)) {
            return $time.':00';
        }

        return $time;
    }

    private function extractDaysFromBlock(string $block): array
    {
        $days = [];

        // Исправляем кодировку для русских букв
        $block = mb_convert_encoding($block, 'UTF-8', 'UTF-8');

        // Сначала ищем "ежедневно"/"круглосуточно"
        foreach (['ежедневно', 'круглосуточно', 'every day', '24 hours', '24h', 'режим работы организации'] as $key) {
            if (mb_stripos($block, $key) !== false) {
                return [1, 2, 3, 4, 5, 6, 7];
            }
        }

        // Обрабатываем диапазоны с точками: пн.-пт.
        $rangePattern = '/([А-Яа-яA-Za-z]+\.?)\s*[-–]\s*([А-Яа-яA-Za-z]+\.?)/u';

        if (preg_match_all($rangePattern, $block, $rangeMatches, PREG_SET_ORDER)) {
            foreach ($rangeMatches as $match) {
                $startDay = mb_trim($match[1]);
                $endDay = mb_trim($match[2]);

                // Нормализуем названия дней (убираем точки если есть)
                $startDay = mb_rtrim($startDay, '.');
                $endDay = mb_rtrim($endDay, '.');

                if (isset($this->dayMap[$startDay], $this->dayMap[$endDay])) {
                    $startNum = $this->dayMap[$startDay];
                    $endNum = $this->dayMap[$endDay];

                    for ($day = $startNum; $day <= $endNum; $day++) {
                        $days[] = $day;
                    }
                }
            }
        }

        // ДОБАВЛЯЕМ: обработку отдельных дней с двоеточием (пн.:, вт.: и т.д.)
        $singleDayPattern = '/([А-Яа-яA-Za-z]+\.?):/u';
        if (preg_match_all($singleDayPattern, $block, $singleMatches, PREG_SET_ORDER)) {
            foreach ($singleMatches as $match) {
                $dayName = mb_trim(mb_rtrim($match[1], '.'));
                if (isset($this->dayMap[$dayName]) && $this->dayMap[$dayName] !== 'all') {
                    $days[] = $this->dayMap[$dayName];
                }
            }
        }

        // Ищем одиночные дни
        foreach ($this->dayMap as $dayName => $dayNumber) {
            if ($dayNumber === 'all') {
                continue;
            }

            if (preg_match('/\b'.preg_quote($dayName, '/').'\b/iu', $block)) {
                $days[] = $dayNumber;
            }
        }

        // Убираем дубликаты и сортируем
        $days = array_unique($days);
        sort($days);

        // Если дни не найдены, предполагаем рабочие дни (1-5)
        if (empty($days)) {
            $days = [1, 2, 3, 4, 5];
        }

        $this->info("DEBUG: Extracted days: ".json_encode($days));
        return $days;
    }

    private function calculateDayTimeRanges(array $timeSlots): array
    {
        $dayRanges = [];

        foreach ($timeSlots as $slot) {
            $day = $slot['day'];
            $start = $slot['start'];
            $end = $slot['end'];

            if (!isset($dayRanges[$day])) {
                $dayRanges[$day] = ['min_start' => $start, 'max_end' => $end];
            } else {
                if ($start < $dayRanges[$day]['min_start']) {
                    $dayRanges[$day]['min_start'] = $start;
                }
                if ($end > $dayRanges[$day]['max_end']) {
                    $dayRanges[$day]['max_end'] = $end;
                }
            }
        }

        return $dayRanges;
    }

    private function findOrCreateMatchingSegments(array $dayRanges): array
    {
        $matchingIds = [];

        foreach ($dayRanges as $day => $range) {
            try {
                $segment = $this->segmentTimeService->getOrCreate(
                    $day,
                    $range['min_start'],
                    $range['max_end']
                );

                $matchingIds[] = $segment->id;
                $this->info("Found/created segment for day {$day}: {$range['min_start']} - {$range['max_end']}");
            } catch (Exception $e) {
                $this->error("Error creating segment for day {$day}: {$e->getMessage()}");
            }
        }

        return $matchingIds;
    }
}
