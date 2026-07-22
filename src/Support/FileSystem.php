<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

final class Filesystem
{
    private function __construct()
    {
    }

    public static function ensureDir(string $path): void
    {
        if (!is_dir($path) && !mkdir($path, 0775, true) && !is_dir($path)) {
            throw new \RuntimeException("Não foi possível criar o diretório: {$path}");
        }
    }

    public static function readJson(string $path): array
    {
        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new \RuntimeException("Não foi possível ler o arquivo: {$path}");
        }

        $data = json_decode($contents, true);
        if (!is_array($data)) {
            throw new \RuntimeException("JSON inválido em: {$path}");
        }

        return $data;
    }

    public static function writeJson(string $path, array $data): void
    {
        $json = json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
        );

        if ($json === false) {
            throw new \RuntimeException("Falha ao codificar JSON para: {$path}");
        }

        $dir = dirname($path);
        self::ensureDir($dir);

        $tmpPath = $dir . '/.' . basename($path) . '.' . uniqid('', true) . '.tmp';

        if (file_put_contents($tmpPath, $json, LOCK_EX) === false) {
            throw new \RuntimeException("Falha ao escrever arquivo temporário: {$tmpPath}");
        }

        if (!rename($tmpPath, $path)) {
            @unlink($tmpPath);
            throw new \RuntimeException("Falha ao mover arquivo para: {$path}");
        }
    }

    public static function listDirectories(string $path): array
    {
        if (!is_dir($path)) {
            return [];
        }

        $entries = scandir($path) ?: [];
        $directories = [];

        foreach ($entries as $entry) {
            if ($entry !== '.' && $entry !== '..' && is_dir($path . '/' . $entry)) {
                $directories[] = $entry;
            }
        }

        return $directories;
    }

    public static function listJsonFiles(string $path): array
    {
        if (!is_dir($path)) {
            return [];
        }

        $files = glob($path . '/*.json');

        return $files !== false ? $files : [];
    }

    public static function deleteDirectory(string $path): void
    {
        if (!is_dir($path)) {
            return;
        }

        foreach (scandir($path) ?: [] as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $itemPath = $path . '/' . $item;
            is_dir($itemPath) ? self::deleteDirectory($itemPath) : unlink($itemPath);
        }

        rmdir($path);
    }
}