<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

final class Str
{
    private function __construct()
    {
    }

    public static function slugify(string $value): string
    {
        return $value
            |> trim(...)
            |> mb_strtolower(...)
            |> (static fn(string $s): string => (string) preg_replace('/[^a-z0-9]+/', '-', $s))
            |> (static fn(string $s): string => trim($s, '-'));
    }

    public static function huntId(string $character, int $sessionStart, int $exportedAt): string
    {
        return substr(hash('sha256', $character . '|' . $sessionStart . '|' . $exportedAt), 0, 16);
    }
}