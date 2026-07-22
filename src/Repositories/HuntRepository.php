<?php

declare(strict_types=1);

namespace HuntAnalyzer\Repositories;

use HuntAnalyzer\Models\Hunt;
use HuntAnalyzer\Support\Filesystem;

final class HuntRepository
{
    public function __construct(
        private readonly string $baseDir,
    ) {
    }

    public function exists(string $slug, string $huntId): bool
    {
        return is_file($this->huntPath($slug, $huntId));
    }

    public function find(string $slug, string $huntId): ?Hunt
    {
        $path = $this->huntPath($slug, $huntId);

        return is_file($path) ? Hunt::fromArray(Filesystem::readJson($path)) : null;
    }

    public function save(string $slug, Hunt $hunt): void
    {
        Filesystem::writeJson($this->huntPath($slug, $hunt->id), $hunt->toArray());
    }

    public function allForCharacter(string $slug): array
    {
        $hunts = array_map(
            static fn(string $path): Hunt => Hunt::fromArray(Filesystem::readJson($path)),
            Filesystem::listJsonFiles($this->huntsDir($slug)),
        );

        usort($hunts, static fn(Hunt $a, Hunt $b): int => $a->sessionStart <=> $b->sessionStart);

        return array_values($hunts);
    }

    public function delete(string $slug, string $huntId): void
    {
        $path = $this->huntPath($slug, $huntId);

        if (is_file($path)) {
            unlink($path);
        }
    }

    private function huntsDir(string $slug): string
    {
        return $this->baseDir . '/' . $slug . '/hunts';
    }

    private function huntPath(string $slug, string $huntId): string
    {
        return $this->huntsDir($slug) . '/' . $huntId . '.json';
    }
}