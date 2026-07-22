<?php

declare(strict_types=1);

namespace HuntAnalyzer\Models;

final readonly class Hunt
{
    public function __construct(
        public string $id,
        public string $character,
        public int $sessionStart,
        public int $exportedAt,
        public int $durationSeconds,
        public string $duration,
        public float $balance,
        public float $totalExperience,
        public float $spent,
        public float $loot,
        public float $totalDamage,
        public float $damagePerHour,
        public float $xpPerHour,
        public float $lootPerHour,
        public float $spentPerHour,
        public float $balancePerHour,
        public array $lootItems,
        public array $creatures,
        public int $uniqueItemTypes,
        public int $totalItemsDropped,
        public float $itemizedValueSum,
        public float $totalLootGp,
        public int $uniqueCreatureTypes,
        public int $totalCreaturesKilled,
    ) {
    }

    public static function fromExport(array $raw, string $id): self
    {
        $meta = $raw['meta'];
        $summary = $raw['summary'];
        $rates = $raw['rates'];
        $loot = $raw['loot'];
        $damage = $raw['damage'];

        return new self(
            id: $id,
            character: (string) $meta['character'],
            sessionStart: (int) $meta['sessionStart'],
            exportedAt: (int) $meta['exportedAt'],
            durationSeconds: (int) $meta['durationSeconds'],
            duration: (string) $meta['duration'],
            balance: (float) $summary['balance'],
            totalExperience: (float) $summary['totalExperience'],
            spent: (float) $summary['spent'],
            loot: (float) $summary['loot'],
            totalDamage: (float) $summary['totalDamage'],
            damagePerHour: (float) $rates['damagePerHour'],
            xpPerHour: (float) $rates['xpPerHour'],
            lootPerHour: (float) $rates['lootPerHour'],
            spentPerHour: (float) $rates['spentPerHour'],
            balancePerHour: (float) $rates['balancePerHour'],
            lootItems: array_map(
                static fn(array $item): LootItem => LootItem::fromArray($item),
                $loot['items'],
            ),
            creatures: array_map(
                static fn(array $creature): CreatureKill => CreatureKill::fromArray($creature),
                $damage['creatures'],
            ),
            uniqueItemTypes: (int) $loot['uniqueItemTypes'],
            totalItemsDropped: (int) $loot['totalItemsDropped'],
            itemizedValueSum: (float) $loot['itemizedValueSum'],
            totalLootGp: (float) $loot['totalLootGp'],
            uniqueCreatureTypes: (int) $damage['uniqueCreatureTypes'],
            totalCreaturesKilled: (int) $damage['totalCreaturesKilled'],
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            character: (string) $data['character'],
            sessionStart: (int) $data['sessionStart'],
            exportedAt: (int) $data['exportedAt'],
            durationSeconds: (int) $data['durationSeconds'],
            duration: (string) $data['duration'],
            balance: (float) $data['balance'],
            totalExperience: (float) $data['totalExperience'],
            spent: (float) $data['spent'],
            loot: (float) $data['loot'],
            totalDamage: (float) $data['totalDamage'],
            damagePerHour: (float) $data['damagePerHour'],
            xpPerHour: (float) $data['xpPerHour'],
            lootPerHour: (float) $data['lootPerHour'],
            spentPerHour: (float) $data['spentPerHour'],
            balancePerHour: (float) $data['balancePerHour'],
            lootItems: array_map(
                static fn(array $item): LootItem => LootItem::fromArray($item),
                $data['lootItems'],
            ),
            creatures: array_map(
                static fn(array $creature): CreatureKill => CreatureKill::fromArray($creature),
                $data['creatures'],
            ),
            uniqueItemTypes: (int) $data['uniqueItemTypes'],
            totalItemsDropped: (int) $data['totalItemsDropped'],
            itemizedValueSum: (float) $data['itemizedValueSum'],
            totalLootGp: (float) $data['totalLootGp'],
            uniqueCreatureTypes: (int) $data['uniqueCreatureTypes'],
            totalCreaturesKilled: (int) $data['totalCreaturesKilled'],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'character' => $this->character,
            'sessionStart' => $this->sessionStart,
            'exportedAt' => $this->exportedAt,
            'durationSeconds' => $this->durationSeconds,
            'duration' => $this->duration,
            'balance' => $this->balance,
            'totalExperience' => $this->totalExperience,
            'spent' => $this->spent,
            'loot' => $this->loot,
            'totalDamage' => $this->totalDamage,
            'damagePerHour' => $this->damagePerHour,
            'xpPerHour' => $this->xpPerHour,
            'lootPerHour' => $this->lootPerHour,
            'spentPerHour' => $this->spentPerHour,
            'balancePerHour' => $this->balancePerHour,
            'lootItems' => array_map(
                static fn(LootItem $item): array => $item->toArray(),
                $this->lootItems,
            ),
            'creatures' => array_map(
                static fn(CreatureKill $creature): array => $creature->toArray(),
                $this->creatures,
            ),
            'uniqueItemTypes' => $this->uniqueItemTypes,
            'totalItemsDropped' => $this->totalItemsDropped,
            'itemizedValueSum' => $this->itemizedValueSum,
            'totalLootGp' => $this->totalLootGp,
            'uniqueCreatureTypes' => $this->uniqueCreatureTypes,
            'totalCreaturesKilled' => $this->totalCreaturesKilled,
        ];
    }
}