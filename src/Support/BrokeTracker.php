<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

/**
 * Broke Tracker & Catch Rate Estimator
 * Based on PokéAlliance Public Pokédex Data by Mts Vitor
 */
final class BrokeTracker
{
    public const CREDITS = "PokéAlliance Public Pokédex (By Mts Vitor)";

    /**
     * Max Brokes threshold discovered by the community per Tier
     */
    public static array $maxBrokesByTier = [
        'mythic' => ['name' => 'Mythic', 'max' => 30000, 'label' => 'Mythic (~30.000)'],
        'legendary' => ['name' => 'Legendary', 'max' => 22535, 'label' => 'Legendary (22.535)'],
        'ur' => ['name' => 'Ultra Rare (UR)', 'max' => 9400, 'label' => 'Ultra Rare (9.400)'],
        'sr' => ['name' => 'Super Rare (SR)', 'max' => 3500, 'label' => 'Super Rare (3.500)'],
        't1' => ['name' => 'Tier 1 (T1)', 'max' => 1280, 'label' => 'Tier 1 (1.280)'],
        't2' => ['name' => 'Tier 2 (T2)', 'max' => 900, 'label' => 'Tier 2 (~900)'],
        't3' => ['name' => 'Tier 3 (T3)', 'max' => 700, 'label' => 'Tier 3 (~700)'],
        't4' => ['name' => 'Tier 4 (T4)', 'max' => 600, 'label' => 'Tier 4 (~600)'],
        't5' => ['name' => 'Tier 5 (T5)', 'max' => 400, 'label' => 'Tier 5 (~400)'],
        't6' => ['name' => 'Tier 6 (T6)', 'max' => 200, 'label' => 'Tier 6 (~200)'],
    ];

    /**
     * Ball Rate Multipliers
     */
    public static array $ballRates = [
        'pb' => ['name' => 'Pokéball (PB)', 'rate' => 4.0],
        'ub' => ['name' => 'Ultraball (UB)', 'rate' => 4.0],
        'ab' => ['name' => 'Premier / Alliance Ball (AB)', 'rate' => 5.0],
        'elemental' => ['name' => 'Elemental Ball', 'rate' => 5.0]
    ];

    /**
     * Load full map of 422 Shinies and their Tiers from JSON file
     */
    public static function getShinyTiersMap(): array
    {
        $file = __DIR__ . '/shiny_tiers.json';
        if (file_exists($file)) {
            $json = json_decode(file_get_contents($file), true);
            if (is_array($json)) {
                return $json;
            }
        }
        return [];
    }

    /**
     * Extract all Shinies encountered/killed across imported JSON hunts
     */
    public static function extractShiniesFromHunts(array $hunts): array
    {
        $shinyMap = [];
        $tiersMap = self::getShinyTiersMap();

        foreach ($hunts as $hunt) {
            $creaturesList = is_array($hunt->creatures ?? null) ? $hunt->creatures : [];
            foreach ($creaturesList as $c) {
                $name = $c->creatureName ?? '';
                if ($name !== '' && stripos($name, 'shiny') !== false) {
                    if (!isset($shinyMap[$name])) {
                        $tier = $tiersMap[$name] ?? 'sr';
                        $shinyMap[$name] = [
                            'name' => $name,
                            'tier' => $tier,
                            'totalKills' => 0,
                            'totalDamage' => 0
                        ];
                    }
                    $shinyMap[$name]['totalKills'] += (int)($c->kills ?? 0);
                    $shinyMap[$name]['totalDamage'] += (float)($c->totalDamage ?? 0);
                }
            }
        }

        ksort($shinyMap);
        return array_values($shinyMap);
    }
}
