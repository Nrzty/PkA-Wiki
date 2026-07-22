<?php

declare(strict_types=1);

namespace HuntAnalyzer\Models;

final readonly class CreatureKill
{
    public function __construct(
        public string $creatureName,
        public int $lookType,
        public int $kills,
        public float $totalDamage,
        public float $damagePerKill,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            creatureName: (string) $data['creatureName'],
            lookType: (int) $data['lookType'],
            kills: (int) $data['kills'],
            totalDamage: (float) $data['totalDamage'],
            damagePerKill: (float) $data['damagePerKill'],
        );
    }

    public function toArray(): array
    {
        return [
            'creatureName' => $this->creatureName,
            'lookType' => $this->lookType,
            'kills' => $this->kills,
            'totalDamage' => $this->totalDamage,
            'damagePerKill' => $this->damagePerKill,
        ];
    }
}