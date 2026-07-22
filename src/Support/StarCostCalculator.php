<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

/**
 * Star & Boost Cost Calculator
 * Based on PokéAlliance Public Pokédex Data by Mts Vitor
 */
final class StarCostCalculator
{
    public const CREDITS = "PokéAlliance Public Pokédex (By Mts Vitor)";

    /**
     * Incremental Cost table per Star transition (DD, KK)
     */
    public static array $starCostsPerLevel = [
        't3' => [
            1 => ['dd' => 4, 'kk' => 1.0],
            2 => ['dd' => 8, 'kk' => 2.0],
            3 => ['dd' => 12, 'kk' => 3.0],
            4 => ['dd' => 16, 'kk' => 4.0],
            5 => ['dd' => 20, 'kk' => 5.0],
        ],
        't2' => [
            1 => ['dd' => 6, 'kk' => 1.5],
            2 => ['dd' => 12, 'kk' => 3.0],
            3 => ['dd' => 18, 'kk' => 4.5],
            4 => ['dd' => 24, 'kk' => 6.0],
            5 => ['dd' => 30, 'kk' => 7.5],
        ],
        't1' => [
            1 => ['dd' => 12, 'kk' => 3.0],
            2 => ['dd' => 24, 'kk' => 6.0],
            3 => ['dd' => 36, 'kk' => 9.0],
            4 => ['dd' => 48, 'kk' => 12.0],
            5 => ['dd' => 60, 'kk' => 15.0],
        ],
        'sr' => [
            1 => ['dd' => 18, 'kk' => 4.5],
            2 => ['dd' => 36, 'kk' => 9.0],
            3 => ['dd' => 54, 'kk' => 13.5],
            4 => ['dd' => 72, 'kk' => 18.0],
            5 => ['dd' => 90, 'kk' => 22.5],
        ],
        'ur' => [
            1 => ['dd' => 24, 'kk' => 6.0],
            2 => ['dd' => 48, 'kk' => 12.0],
            3 => ['dd' => 72, 'kk' => 18.0],
            4 => ['dd' => 96, 'kk' => 24.0],
            5 => ['dd' => 120, 'kk' => 30.0],
        ],
        'legendary' => [
            1 => ['dd' => 36, 'kk' => 9.0],
            2 => ['dd' => 72, 'kk' => 18.0],
            3 => ['dd' => 108, 'kk' => 27.0],
            4 => ['dd' => 144, 'kk' => 36.0],
            5 => ['dd' => 180, 'kk' => 45.0],
        ],
        'mythic' => [
            1 => ['dd' => 50, 'kk' => 12.5],
            2 => ['dd' => 100, 'kk' => 25.0],
            3 => ['dd' => 150, 'kk' => 37.5],
            4 => ['dd' => 200, 'kk' => 50.0],
            5 => ['dd' => 250, 'kk' => 62.5],
        ]
    ];

    /**
     * Calculate cumulative Star ascension cost (0 to targetStars)
     */
    public static function getCumulativeStarCost(string $tier, int $targetStars): array
    {
        $tier = strtolower($tier);
        $costs = self::$starCostsPerLevel[$tier] ?? self::$starCostsPerLevel['sr'];

        $totalDD = 0;
        $totalKK = 0.0;

        for ($s = 1; $s <= min(5, $targetStars); $s++) {
            if (isset($costs[$s])) {
                $totalDD += $costs[$s]['dd'];
                $totalKK += $costs[$s]['kk'];
            }
        }

        return [
            'tier' => strtoupper($tier),
            'targetStars' => $targetStars,
            'totalDD' => $totalDD,
            'totalKK' => $totalKK,
            'credits' => self::CREDITS
        ];
    }
}
