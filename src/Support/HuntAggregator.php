<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

use HuntAnalyzer\Models\Hunt;

final class HuntAggregator
{
    /**
     * Aggregate an array of Hunt objects for a given period in days (7, 30, 60, or 0 for all time).
     *
     * @param Hunt[] $hunts
     * @param int $periodDays
     * @return array
     */
    public static function aggregate(array $hunts, int $periodDays = 0): array
    {
        $now = time();
        $cutoff = $periodDays > 0 ? $now - ($periodDays * 86400) : 0;

        $filteredHunts = array_filter(
            $hunts,
            static fn(Hunt $h) => $cutoff === 0 || $h->sessionStart >= $cutoff
        );

        $totalExperience = 0.0;
        $totalBalance = 0.0;
        $totalLoot = 0.0;
        $totalSpent = 0.0;
        $totalDamage = 0.0;
        $totalDurationSeconds = 0;
        $huntsCount = count($filteredHunts);

        $creatureKillsAggregated = [];
        $lootItemsAggregated = [];

        foreach ($filteredHunts as $hunt) {
            $totalExperience += $hunt->totalExperience;
            $totalBalance += $hunt->balance;
            $totalLoot += $hunt->loot;
            $totalSpent += $hunt->spent;
            $totalDamage += $hunt->totalDamage;
            $totalDurationSeconds += $hunt->durationSeconds;

            // Consolidate creature kills
            foreach ($hunt->creatures as $creature) {
                $name = $creature->creatureName ?? $creature->name ?? $creature->race ?? 'Desconhecido';
                $killsCount = $creature->kills ?? $creature->count ?? 0;
                $key = strtolower($name);

                if (!isset($creatureKillsAggregated[$key])) {
                    $creatureKillsAggregated[$key] = [
                        'creatureName' => $name,
                        'kills' => 0,
                    ];
                }
                $creatureKillsAggregated[$key]['kills'] += $killsCount;
            }

            // Consolidate loot items
            foreach ($hunt->lootItems as $item) {
                $name = $item->itemName ?? $item->name ?? 'Item';
                $itemCount = $item->count ?? 1;
                $totalVal = $item->totalValue ?? 0.0;
                $key = strtolower($name);

                if (!isset($lootItemsAggregated[$key])) {
                    $lootItemsAggregated[$key] = [
                        'itemName' => $name,
                        'count' => 0,
                        'totalValue' => 0.0,
                        'avgValue' => $item->avgValue ?? 0.0,
                    ];
                }
                $lootItemsAggregated[$key]['count'] += $itemCount;
                $lootItemsAggregated[$key]['totalValue'] += $totalVal;
            }
        }

        // Sort creatures by total kills descending
        usort($creatureKillsAggregated, static fn($a, $b) => $b['kills'] <=> $a['kills']);

        // Sort loot items by total value descending
        usort($lootItemsAggregated, static fn($a, $b) => $b['totalValue'] <=> $a['totalValue']);

        $durationHours = $totalDurationSeconds > 0 ? $totalDurationSeconds / 3600 : 0;
        $avgXpPerHour = $durationHours > 0 ? $totalExperience / $durationHours : 0;
        $avgBalancePerHour = $durationHours > 0 ? $totalBalance / $durationHours : 0;
        $avgLootPerHour = $durationHours > 0 ? $totalLoot / $durationHours : 0;
        $avgSpentPerHour = $durationHours > 0 ? $totalSpent / $durationHours : 0;

        $hours = floor($totalDurationSeconds / 3600);
        $minutes = floor(($totalDurationSeconds % 3600) / 60);

        return [
            'huntsCount' => $huntsCount,
            'periodDays' => $periodDays,
            'totalExperience' => $totalExperience,
            'totalBalance' => $totalBalance,
            'totalLoot' => $totalLoot,
            'totalSpent' => $totalSpent,
            'totalDamage' => $totalDamage,
            'totalDurationSeconds' => $totalDurationSeconds,
            'durationFormatted' => sprintf('%02dh %02dm', $hours, $minutes),
            'avgXpPerHour' => $avgXpPerHour,
            'avgBalancePerHour' => $avgBalancePerHour,
            'avgLootPerHour' => $avgLootPerHour,
            'avgSpentPerHour' => $avgSpentPerHour,
            'creatures' => array_map(static fn($c) => (object)$c, $creatureKillsAggregated),
            'items' => array_map(static fn($i) => (object)$i, $lootItemsAggregated),
        ];
    }
}
