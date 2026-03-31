<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Tech\Atm\Office\Model\Attribute;
use Tech\Atm\Office\Model\AttributeValue;
use Tech\Atm\Office\Model\AttributeValueTranslation;

class SyncMetroData extends Command
{
    protected $signature = 'metro:sync';
    protected $description = 'Синхронизировать цвета веток метро из API';

    protected const string BASE_URL = 'https://api.hh.ru/metro';

    public function handle(): int
    {
        $this->info('Синхронизация цветов метро...');

        $stationNames = $this->getMetroStationNamesFromDB();
        if (empty($stationNames)) {
            $this->error('В базе нет станций метро');
            return CommandAlias::FAILURE;
        }

        $this->info("Найдено станций в базе: ".count($stationNames));

        $metroData = $this->loadMetroDataFromApi();
        if (empty($metroData)) {
            $this->error('Не удалось загрузить данные из API');
            return CommandAlias::FAILURE;
        }

        $colorMap = $this->createColorMap($metroData);
        $updatedCount = $this->updateStationColors($stationNames, $colorMap);

        $this->info("Синхронизация завершена! Обновлено станций: {$updatedCount}");
        return CommandAlias::SUCCESS;
    }

    /**
     * Получить все имена станций метро из базы
     */
    protected function getMetroStationNamesFromDB(): array
    {
        $attribute = Attribute::query()
            ->where('code', 'underground')
            ->first();

        if (!$attribute) {
            $this->error('Атрибут underground не найден');
            return [];
        }

        return AttributeValueTranslation::query()
            ->whereHas('attributeValue', static function ($query) use ($attribute): void {
                $query->where('attribute_id', $attribute->id);
            })
            ->where('locale', 'ru')
            ->pluck('name')
            ->unique()
            ->toArray();
    }

    /**
     * Загрузить данные метро из API
     */
    protected function loadMetroDataFromApi(): array
    {
        try {
            $response = Http::timeout(30)->get(self::BASE_URL);
            if ($response->failed()) {
                Log::error('HH API Error: '.$response->body());
                return [];
            }

            $cities = $response->json();

            $allMetroData = [];
            foreach ($cities as $city) {
                $cityData = $this->getCityMetro((int)$city['id']);

                if ($cityData) {
                    $allMetroData[] = $cityData;
                }
            }

            return $allMetroData;
        } catch (Exception $e) {
            Log::error('HH API Exception: '.$e->getMessage());
            return [];
        }
    }

    /**
     * Получить данные метро для города
     */
    protected function getCityMetro(int $cityId): ?array
    {
        try {
            $response = Http::timeout(30)->get(self::BASE_URL.'/'.$cityId);
            return $response->successful() ? $response->json() : null;
        } catch (Exception $e) {
            Log::error("HH API Exception for city {$cityId}: ".$e->getMessage());
            return null;
        }
    }

    /**
     * Создать карту цветов станций
     */
    protected function createColorMap(array $metroData): array
    {
        $colorMap = [];
        foreach ($metroData as $cityData) {
            foreach ($cityData['lines'] as $line) {
                $color = '#'.$line['hex_color'];

                foreach ($line['stations'] as $station) {
                    $stationName = $station['name'];

                    if (!isset($colorMap[$stationName])) {
                        $colorMap[$stationName] = [];
                    }

                    if (!in_array($color, $colorMap[$stationName])) {
                        $colorMap[$stationName][] = $color;
                    }
                }
            }
        }

        return $colorMap;
    }

    /**
     * Обновить цвета станций в базе
     */
    protected function updateStationColors(array $stationNames, array $colorMap): int
    {
        $attribute = Attribute::query()
            ->where('code', 'underground')
            ->first();

        if (!$attribute) {
            return 0;
        }

        $updatedCount = 0;
        foreach ($stationNames as $stationName) {
            if (isset($colorMap[$stationName])) {
                $colors = $colorMap[$stationName];

                if ($this->updateStationColor($attribute->id, $stationName, $colors)) {
                    $updatedCount++;
                }
            } else {
                $this->line("Станция не найдена в API: {$stationName}");
            }
        }

        return $updatedCount;
    }

    /**
     * Обновить цвет для конкретной станции
     */
    protected function updateStationColor(string $attributeId, string $stationName, array $colors): bool
    {
        try {
            $attributeValue = AttributeValue::query()
                ->where('attribute_id', $attributeId)
                ->whereHas('translations', static function ($query) use ($stationName): void {
                    $query->where('name', $stationName)
                        ->where('locale', 'ru');
                })
                ->first();

            if (!$attributeValue) {
                $this->line("Не найдена запись для станции: {$stationName}");
                return false;
            }

            $currentOptions = $attributeValue->options ?? [];
            $updatedOptions = array_merge($currentOptions, [
                'colors' => $currentOptions['colors'] ?? []
            ]);

            $currentColors = collect($updatedOptions['colors'])->pluck('c')->toArray();

            $newColors = array_diff($colors, $currentColors);

            if (empty($newColors)) {
                $this->line("Все цвета уже существуют для станции: {$stationName}");
                return false;
            }

            foreach ($newColors as $color) {
                $nextKey = count($updatedOptions['colors']) + 1;
                $updatedOptions['colors'][$nextKey] = ['c' => $color];
                $this->info("Добавлен цвет для: {$stationName} → {$color} (ключ: {$nextKey})");
            }

            $attributeValue->update(['options' => $updatedOptions]);

            return true;
        } catch (Exception $e) {
            Log::error("Ошибка обновления станции {$stationName}: ".$e->getMessage());
            $this->error("Ошибка: {$stationName}");
            return false;
        }
    }
}
