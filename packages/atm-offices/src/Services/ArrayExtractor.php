<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Services;

use Illuminate\Support\Str;

class ArrayExtractor
{
    public function extractAttributePaths(array $data, array $prefixes = []): array
    {
        $results = [];

        foreach ($prefixes as $prefix) {
            if (empty($prefix)) {
                continue;
            }

            $segments = explode('.', $prefix);
            $subtree = $this->dig($data, $segments);

            if (is_array($subtree)) {
                $results = array_merge($results, $this->walkPath($subtree, $prefix));
            } elseif ($subtree !== null) {
                $valStr = mb_trim((string)$subtree);
                if ($valStr !== '') {
                    $results[] = "{$prefix}[{$valStr}]";
                }
            }
        }

        return array_unique($results);
    }

    protected function dig(array $data, array $segments)
    {
        foreach ($segments as $segment) {
            if (!isset($data[$segment])) {
                return null;
            }
            $data = $data[$segment];
        }
        return $data;
    }

    protected function walkPath(array $data, string $prefix = ''): array
    {
        $results = [];

        foreach ($data as $key => $value) {
            $path = $prefix === '' ? $key : $prefix.'.'.$key;

            if (is_array($value)) {
                $results = array_merge(
                    $results,
                    $this->walkPath($value, $path)
                );
            } else {
                $valStr = mb_trim((string)$value);
                if ($valStr !== '') {
                    $results[] = "{$path}[{$valStr}]";
                }
            }
        }

        return $results;
    }

    public function matchXmlPath(array $data, string $pattern): array
    {
        preg_match('/^(.*?)\\[(.*?)\\]$/', $pattern, $parsed);
        $path = explode('.', $parsed[1]);
        $expectedValue = $parsed[2] ?? null;

        $results = [];

        $walker = static function ($array, $segments) use (&$walker, &$results, $expectedValue): void {
            if (!$segments) {
                return;
            }

            $key = array_shift($segments);
            if ($key === '*') {
                foreach ($array as $k => $v) {
                    if (empty($segments) && (string)$v === $expectedValue) {
                        $results[] = ['key' => $k, 'value' => $v];
                    } elseif (is_array($v)) {
                        $walker($v, $segments);
                    }
                }
            } elseif (isset($array[$key])) {
                if (empty($segments) && is_string($array[$key]) && Str::slug($array[$key]) === Str::slug($expectedValue)) {
                    $results[] = ['key' => $key, 'value' => $array[$key]];
                } elseif (is_array($array[$key])) {
                    $walker($array[$key], $segments);
                }
            }
        };

        $walker($data, $path);
        return $results;
    }
}
