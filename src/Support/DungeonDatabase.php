<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

/**
 * Dungeon & Task Database
 * Based on PokéAlliance Public Pokédex Data by Mts Vitor
 */
final class DungeonDatabase
{
    public const CREDITS = "PokéAlliance Public Pokédex (By Mts Vitor)";

    public static function getDatabase(): array
    {
        $file = __DIR__ . '/dungeons_db.json';
        if (file_exists($file)) {
            $json = json_decode(file_get_contents($file), true);
            if (is_array($json)) {
                return $json;
            }
        }
        return ['dungeons' => [], 'hazardTasks' => [], 'gyms' => []];
    }
}
