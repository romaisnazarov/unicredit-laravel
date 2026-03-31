<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

class TimeZoneResolver
{
    private const string PATH_TIMEZONE_GRID = 'geo/timezone_grid';

    private function findFileWithData(float $lat, float $lon): ?array
    {
        $gridSize = 10;
        $cellLat = floor($lat / $gridSize) * $gridSize;
        $cellLon = floor($lon / $gridSize) * $gridSize;

        $filename = "{$cellLon}_{$cellLat}.json";

        $json = file_get_contents(storage_path(sprintf('%s/%s', self::PATH_TIMEZONE_GRID, $filename)));
        $data = json_decode($json, true);
        return $data['features'] ?? null;
    }

    public function resolve(float $lat, float $lon): ?string
    {
        $features = $this->findFileWithData($lat, $lon);

        if ($features === null) {
            return null;
        }

        foreach ($features as $feature) {
            $timezone = $feature['properties']['tzid'] ?? null;
            $geometry = $feature['geometry'] ?? [];

            if ($geometry['type'] === 'Polygon') {
                if ($this->pointInPolygon([$lon, $lat], $geometry['coordinates'][0])) {
                    return $timezone;
                }
            } elseif ($geometry['type'] === 'MultiPolygon') {
                if (array_any($geometry['coordinates'], fn ($polygon) => $this->pointInPolygon([$lon, $lat], $polygon[0]))) {
                    return $timezone;
                }
            }
        }

        return null;
    }

    private function pointInPolygon(array $point, array $polygon): bool
    {
        [$x, $y] = $point;
        $inside = false;
        $n = count($polygon);

        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            [$xi, $yi] = $polygon[$i];
            [$xj, $yj] = $polygon[$j];

            $intersect = (($yi > $y) !== ($yj > $y)) &&
                ($x < ($xj - $xi) * ($y - $yi) / (($yj - $yi) ?: 1e-12) + $xi);

            if ($intersect) {
                $inside = !$inside;
            }
        }

        return $inside;
    }
}
