<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

final class DamageCalculator
{
    /**
     * Base Damage Table at Level 150 (No bonuses)
     */
    public static array $defaultBaseTable = [
        'dps_finalizador' => [
            'name' => 'DPS Finalizador',
            'tiers' => ['t3' => 40000, 't2' => 50000, 't1' => 60000, 'sr' => 70000, 'ur' => 82000, 'legendary' => 95000, 'mythic' => 110000]
        ],
        'dps_hardcc' => [
            'name' => 'DPS HardCC',
            'tiers' => ['t3' => 35000, 't2' => 45000, 't1' => 54000, 'sr' => 60000, 'ur' => 70000, 'legendary' => 80000, 'mythic' => 95000]
        ],
        'off_tanker' => [
            'name' => 'Off Tanker',
            'tiers' => ['t3' => 30000, 't2' => 40000, 't1' => 50000, 'sr' => 55000, 'ur' => 65000, 'legendary' => 75000, 'mythic' => 90000]
        ],
        'tanker' => [
            'name' => 'Tanker',
            'tiers' => ['t3' => 30000, 't2' => 30000, 't1' => 32000, 'sr' => 32000, 'ur' => 34000, 'legendary' => 38000, 'mythic' => 45000]
        ]
    ];

    /**
     * Star Bonus multipliers per tier
     */
    public static array $defaultStarBonuses = [
        't3' => 0.02,
        't2' => 0.04,
        't1' => 0.06,
        'sr' => 0.08,
        'ur' => 0.10,
        'legendary' => 0.15,
        'mythic' => 0.20
    ];

    /**
     * Calculate individual Pokémon estimated damage with Boost (+3 levels per boost).
     */
    public static function calculatePokemonDamage(
        string $role,
        string $tier,
        int $characterLevel,
        int $pokemonBoost,
        int $stars,
        float $guildBonusPct = 0.14,
        float $talentBonusPct = 0.13,
        float $itemHeldBonusPct = 0.16,
        float $growthPerLevel = 0.00264,
        ?array $customBaseTable = null,
        ?array $customStarBonuses = null
    ): float {
        $baseTable = $customBaseTable ?? self::$defaultBaseTable;
        $starBonuses = $customStarBonuses ?? self::$defaultStarBonuses;

        $baseDmg = $baseTable[$role]['tiers'][$tier] ?? 35000;
        $starBonusRate = $starBonuses[$tier] ?? 0.05;

        // Effective Level = Character Level + (Boost * 3)
        $effectiveLevel = $characterLevel + ($pokemonBoost * 3);

        // Multipliers
        $starMultiplier = 1.0 + ($stars * $starBonusRate);
        $levelMultiplier = 1.0 + max(0, ($effectiveLevel - 150) * $growthPerLevel);
        $externalBonusMultiplier = 1.0 + ($guildBonusPct + $talentBonusPct + $itemHeldBonusPct);

        // Always round down (floor)
        return floor($baseDmg * $starMultiplier * $levelMultiplier * $externalBonusMultiplier);
    }

    /**
     * Calculate Team damage and evaluate 550k target meta.
     */
    public static function evaluateTeam(
        array $pokemons,
        string $metaMode = 'early_game',
        float $targetDamage = 550000.0,
        int $characterLevel = 324,
        float $guildBonusPct = 0.14,
        float $talentBonusPct = 0.13,
        float $itemHeldBonusPct = 0.16
    ): array {
        $activeCount = $metaMode === 'end_game' ? 2 : 3;
        $totalDamage = 0.0;
        $calculatedPokemons = [];

        for ($i = 0; $i < $activeCount; $i++) {
            $poke = $pokemons[$i] ?? [];
            $role = $poke['role'] ?? 'dps_hardcc';
            $tier = $poke['tier'] ?? 'sr';
            $boost = (int)($poke['boost'] ?? 0);
            $stars = (int)($poke['stars'] ?? 3);

            $dmg = self::calculatePokemonDamage($role, $tier, $characterLevel, $boost, $stars, $guildBonusPct, $talentBonusPct, $itemHeldBonusPct);
            $totalDamage += $dmg;

            $calculatedPokemons[] = [
                'slot' => $i + 1,
                'role' => $role,
                'tier' => $tier,
                'boost' => $boost,
                'effectiveLevel' => $characterLevel + ($boost * 3),
                'stars' => $stars,
                'damage' => $dmg
            ];
        }

        $metaReached = $totalDamage >= $targetDamage;
        $diff = $totalDamage - $targetDamage;

        return [
            'metaMode' => $metaMode,
            'activePokemonCount' => $activeCount,
            'targetDamage' => $targetDamage,
            'totalDamage' => $totalDamage,
            'metaReached' => $metaReached,
            'diffDamage' => $diff,
            'pokemons' => $calculatedPokemons
        ];
    }
}
