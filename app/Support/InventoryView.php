<?php

namespace App\Support;

/** Small compatibility helpers used by the migrated inventory Blade templates. */
final class InventoryView
{
    public static function get(mixed $value, string|int $key, mixed $default = null): mixed
    {
        if (is_array($value) || $value instanceof \ArrayAccess) {
            return $value[$key] ?? $default;
        }
        if (is_object($value)) {
            return $value->{$key} ?? $default;
        }
        if (is_string($value) && is_int($key)) {
            return mb_substr($value, $key, 1);
        }
        return $default;
    }

    public static function asArray(mixed $value): array
    {
        return $value instanceof \Traversable ? iterator_to_array($value) : (array) $value;
    }

    public static function length(mixed $value): int
    {
        return is_string($value) ? mb_strlen($value) : count(self::asArray($value));
    }

    public static function contains(mixed $haystack, mixed $needle): bool
    {
        return is_string($haystack)
            ? str_contains($haystack, (string) $needle)
            : in_array($needle, self::asArray($haystack), true);
    }

    public static function add(mixed $a, mixed $b): mixed
    {
        return is_string($a) || is_string($b) ? (string) $a . (string) $b : $a + $b;
    }

    public static function items(array $array): array
    {
        $items = [];
        foreach ($array as $key => $value) {
            $items[] = [$key, $value];
        }
        return $items;
    }

    public static function map(mixed $items, string $key): array
    {
        return array_map(fn ($item) => self::get($item, $key), self::asArray($items));
    }

    public static function sort(array $items, string|int $key, bool $reverse = false): array
    {
        usort($items, fn ($a, $b) => ($reverse ? -1 : 1) * (self::get($a, $key) <=> self::get($b, $key)));
        return $items;
    }

    public static function maximum(array $items): mixed { return $items ? max($items) : 0; }
    public static function first(array $items): mixed { return reset($items); }
    public static function identity(mixed $value): mixed { return $value; }
    public static function truncate(mixed $value, int $length, bool $killwords = false, string $end = '...'): string
    {
        $value = (string) $value;
        return mb_strlen($value) > $length
            ? mb_substr($value, 0, max(0, $length - mb_strlen($end))) . $end : $value;
    }

    public static function json(mixed $value): string
    {
        return json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    }

    public static function date(mixed $value): string
    {
        if (!$value) return '-';
        try { return \Carbon\Carbon::parse($value)->locale('id')->translatedFormat('d M Y'); }
        catch (\Exception) { return '-'; }
    }

    public static function time(mixed $value): string
    {
        if (!$value) return '-';
        try { return \Carbon\Carbon::parse($value)->format('H:i'); }
        catch (\Exception) { return '-'; }
    }

    public static function messages(): array
    {
        $messages = [];
        if (session('ok')) $messages[] = ['success', session('ok')];
        if (session('error')) $messages[] = ['danger', session('error')];
        if (session('errors')) {
            foreach (session('errors')->all() as $error) $messages[] = ['danger', $error];
        }
        return $messages;
    }
}
