<?php

declare(strict_types=1);

namespace HuntAnalyzer\Support;

use HuntAnalyzer\Models\Hunt;
use HuntAnalyzer\Repositories\CharacterRepository;
use HuntAnalyzer\Repositories\HuntRepository;
use Throwable;

final class HuntImporter
{
    public function __construct(
        private readonly CharacterRepository $characterRepository,
        private readonly HuntRepository $huntRepository,
    ) {
    }

    /**
     * Process an imported payload (raw JSON string or decoded array).
     * Returns an array with status, message, and duplicate flag (Idempotency).
     */
    public function importRawJson(string $jsonString): array
    {
        $jsonString = trim($jsonString);
        if (empty($jsonString)) {
            return [
                'success' => false,
                'duplicate' => false,
                'message' => 'O conteúdo enviado está vazio.',
            ];
        }

        try {
            $raw = json_decode($jsonString, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable $e) {
            return [
                'success' => false,
                'duplicate' => false,
                'message' => 'O formato enviado não é um JSON válido: ' . $e->getMessage(),
            ];
        }

        return $this->importDecodedArray($raw);
    }

    /**
     * Process a decoded array payload idempotently.
     */
    public function importDecodedArray(array $raw): array
    {
        if (empty($raw['meta']['character']) || empty($raw['meta']['sessionStart']) || empty($raw['meta']['exportedAt'])) {
            return [
                'success' => false,
                'duplicate' => false,
                'message' => 'Estrutura de JSON inválida. Faltam os campos obrigatórios em "meta" (character, sessionStart, exportedAt).',
            ];
        }

        $charName = (string) $raw['meta']['character'];
        $slug = Str::slugify($charName);
        $sessionStart = (int) $raw['meta']['sessionStart'];
        $exportedAt = (int) $raw['meta']['exportedAt'];

        // Generate deterministic Hunt ID (Idempotency Key)
        $huntId = Str::huntId($charName, $sessionStart, $exportedAt);

        // IDEMPOTENCY CHECK: Verify if hunt already exists
        if ($this->huntRepository->exists($slug, $huntId)) {
            return [
                'success' => false,
                'duplicate' => true,
                'huntId' => $huntId,
                'character' => $charName,
                'message' => "Esta sessão de hunt ({$charName}) já foi importada anteriormente. Nenhuma duplicata foi inserida.",
            ];
        }

        // Create Character if missing
        $character = $this->characterRepository->createIfMissing($slug, $charName);

        // Build Hunt Model & Save
        $hunt = Hunt::fromExport($raw, $huntId);
        $this->huntRepository->save($slug, $hunt);

        return [
            'success' => true,
            'duplicate' => false,
            'huntId' => $huntId,
            'character' => $charName,
            'message' => "Sessão de hunt do personagem \"{$charName}\" importada com sucesso!",
        ];
    }
}
