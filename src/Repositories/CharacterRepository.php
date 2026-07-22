<?php

declare(strict_types=1);

namespace HuntAnalyzer\Repositories;

use HuntAnalyzer\Exceptions\CharacterNotFoundException;
use HuntAnalyzer\Models\Character;
use HuntAnalyzer\Support\Filesystem;

final class CharacterRepository
{
    public function __construct(
        private readonly string $baseDir,
    ) {
    }

    public function exists(string $slug): bool
    {
        return is_file($this->profilePath($slug));
    }

    public function find(string $slug): ?Character
    {
        $path = $this->profilePath($slug);

        return is_file($path) ? Character::fromArray(Filesystem::readJson($path)) : null;
    }

    public function get(string $slug): Character
    {
        return $this->find($slug)
            ?? throw new CharacterNotFoundException("Personagem não encontrado: {$slug}");
    }

    public function all(): array
    {
        $slugs = array_filter(
            Filesystem::listDirectories($this->baseDir),
            fn(string $slug): bool => $this->exists($slug),
        );

        $characters = array_map(fn(string $slug): Character => $this->get($slug), $slugs);

        usort($characters, static fn(Character $a, Character $b): int => $a->name <=> $b->name);

        return array_values($characters);
    }

    public function save(Character $character): void
    {
        Filesystem::writeJson($this->profilePath($character->slug), $character->toArray());
    }

    public function createIfMissing(string $slug, string $displayName): Character
    {
        $existing = $this->find($slug);
        if ($existing !== null) {
            return $existing;
        }

        $character = Character::create($slug, $displayName);
        $this->save($character);

        return $character;
    }

    public function delete(string $slug): void
    {
        Filesystem::deleteDirectory($this->characterDir($slug));
    }

    public function characterDir(string $slug): string
    {
        return $this->baseDir . '/' . $slug;
    }

    private function profilePath(string $slug): string
    {
        return $this->characterDir($slug) . '/profile.json';
    }
}