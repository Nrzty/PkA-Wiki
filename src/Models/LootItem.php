<?php

namespace HuntAnalyzer\Models;

final readonly class LootItem
{
    public function __construct(
        public int $itemClientId,
        public string $itemName,
        public int $count,
        public float $minValue,
        public float $maxValue,
        public float $avgValue,
        public float $totalValue,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            itemClientId: (int) $data['itemClientId'],
            itemName: (string) $data['itemName'],
            count: (int) $data['count'],
            minValue: (float) $data['minValue'],
            maxValue: (float) $data['maxValue'],
            avgValue: (float) $data['avgValue'],
            totalValue: (float) $data['totalValue'],
        );
    }

    public function toArray(): array
    {
        return [
            'itemClientId' => $this->itemClientId,
            'itemName' => $this->itemName,
            'count' => $this->count,
            'minValue' => $this->minValue,
            'maxValue' => $this->maxValue,
            'avgValue' => $this->avgValue,
            'totalValue' => $this->totalValue,
        ];
    }
}