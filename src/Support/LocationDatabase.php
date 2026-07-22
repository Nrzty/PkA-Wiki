<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

/**
 * Pokémon Hunting Locations Database
 * Based on PokéAlliance Public Pokédex Data by Mts Vitor
 */
final class LocationDatabase
{
    public const CREDITS = "PokéAlliance Public Pokédex (By Mts Vitor)";

    public static function getLocations(): array
    {
        $file = __DIR__ . '/locations_db.json';
        if (file_exists($file)) {
            $json = json_decode(file_get_contents($file), true);
            if (is_array($json)) {
                return $json;
            }
        }
        return [];
    }
}
