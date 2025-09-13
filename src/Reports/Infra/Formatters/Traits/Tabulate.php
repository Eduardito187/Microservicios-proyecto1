<?php

namespace Reports\Infra\Formatters\Traits;

trait Tabulate
{
    /**
     * @param array $data
     * @return array
     */
    private function normalize(array $data): array
    {
        if (isset($data['headers'], $data['rows']) && is_array($data['headers']) && is_array($data['rows'])) {
            $headers = array_values(array_map('strval', $data['headers']));
            $rows = array_map(function ($r) use ($headers) {
                $r = is_array($r) ? $r : [];
                $out = [];
                foreach ($headers as $h) $out[$h] = $r[$h] ?? null;
                return $out;
            }, $data['rows']);
            return [$headers, $rows];
        }

        $isList = array_is_list($data);

        if ($isList && isset($data[0]) && is_array($data[0])) {
            $headers = [];
            foreach ($data as $row) {
                foreach (array_keys($row) as $k) {
                    if (!in_array($k, $headers, true)) $headers[] = $k;
                }
            }
            $rows = array_map(function ($r) use ($headers) {
                $out = [];
                foreach ($headers as $h) $out[$h] = $r[$h] ?? null;
                return $out;
            }, $data);
            return [$headers, $rows];
        }

        if ($isList) {
            $headers = ['value'];
            $rows = array_map(fn($value) => ['value' => $value], $data);
            return [$headers, $rows];
        }

        if (!$isList && $data && !is_array(reset($data))) {
            $headers = ['key', 'value'];
            $rows = [];
            foreach ($data as $k => $value) $rows[] = ['key' => (string)$k, 'value' => $value];
            return [$headers, $rows];
        }

        return [[], []];
    }

    /**
     * @param mixed $value
     * @return string
     */
    private function stringParser(mixed $value): string
    {
        if ($value === null) return '';

        if (is_bool($value)) return $value ? '1' : '0';

        if (is_array($value) || is_object($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return (string)$value;
    }
}