<?php

declare(strict_types=1);

namespace HuntAnalyzer\Models;

final readonly class Character
{
    public function __construct(
        public string $slug,
        public string $name,
        public ?string $vocation,
        public ?string $notes,
        public int $createdAt,
    ) {
    }

    public static function create(string $slug, string $name): self
    {
        return new self(
            slug: $slug,
            name: $name,
            vocation: null,
            notes: null,
            createdAt: time(),
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) $data['slug'],
            name: (string) $data['name'],
            vocation: $data['vocation'] !== null ? (string) $data['vocation'] : null,
            notes: $data['notes'] !== null ? (string) $data['notes'] : null,
            createdAt: (int) $data['createdAt'],
        );
    }

    public function toArray(): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'vocation' => $this->vocation,
            'notes' => $this->notes,
            'createdAt' => $this->createdAt,
        ];
    }

    public function withName(string $name): self
    {
        return clone($this, ['name' => $name]);
    }

    public function withVocation(?string $vocation): self
    {
        return clone($this, ['vocation' => $vocation]);
    }

    public function withNotes(?string $notes): self
    {
        return clone($this, ['notes' => $notes]);
    }
}