<?php
require __DIR__ . '/config.php';

use HuntAnalyzer\Models\Hunt;
use HuntAnalyzer\Repositories\CharacterRepository;
use HuntAnalyzer\Repositories\HuntRepository;
use HuntAnalyzer\Support\Str;

$characters = new CharacterRepository(DATA_PATH);
$hunts = new HuntRepository(DATA_PATH);

$raw = json_decode(file_get_contents(__DIR__ . '/exemplo.json'), true);
$slug = Str::slugify($raw['meta']['character']);

$character = $characters->createIfMissing($slug, $raw['meta']['character']);
echo "Personagem salvo: {$character->name} (slug: {$character->slug})\n";

$huntId = Str::huntId($raw['meta']['character'], $raw['meta']['sessionStart'], $raw['meta']['exportedAt']);
$hunt = Hunt::fromExport($raw, $huntId);
$hunts->save($slug, $hunt);
echo "Hunt salva com id: {$hunt->id}\n";

echo "Personagens cadastrados: " . count($characters->all()) . "\n";
echo "Hunts do {$character->name}: " . count($hunts->allForCharacter($slug)) . "\n";

// tenta salvar de novo com o mesmo id (simula reimportação do mesmo arquivo)
echo $hunts->exists($slug, $huntId) ? "Duplicata detectável: SIM\n" : "Duplicata detectável: NÃO\n";