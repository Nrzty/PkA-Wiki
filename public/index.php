<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

use HuntAnalyzer\Models\Hunt;
use HuntAnalyzer\Repositories\CharacterRepository;
use HuntAnalyzer\Repositories\HuntRepository;
use HuntAnalyzer\Support\AuthGuard;
use HuntAnalyzer\Support\BrokeTracker;
use HuntAnalyzer\Support\DamageCalculator;
use HuntAnalyzer\Support\Filesystem;
use HuntAnalyzer\Support\HuntAggregator;
use HuntAnalyzer\Support\Security;
use HuntAnalyzer\Support\Str;

// Initialize Security & Session Auth Guard
$security = new Security();
$characterRepository = new CharacterRepository(DATA_PATH);
$huntRepository = new HuntRepository(DATA_PATH);

// Auto-seed sample data if repositories are empty
$allCharacters = $characterRepository->all();
if (empty($allCharacters) && file_exists(BASE_PATH . '/exemplo.json')) {
    $raw = json_decode(file_get_contents(BASE_PATH . '/exemplo.json'), true);
    $slug = Str::slugify($raw['meta']['character']);
    $character = $characterRepository->createIfMissing($slug, $raw['meta']['character']);

    $huntId = Str::huntId($raw['meta']['character'], $raw['meta']['sessionStart'], $raw['meta']['exportedAt']);
    $hunt = Hunt::fromExport($raw, $huntId);
    $huntRepository->save($slug, $hunt);
    $allCharacters = $characterRepository->all();
}

$auth = new AuthGuard($allCharacters);
$ownedSlugs = $auth->getOwnedSlugs();

// Active Tab Selector ('dashboard', 'planner', 'costs', 'brokes', 'locations', 'dungeons', 'tasks', 'gyms')
$activeTab = $_GET['tab'] ?? 'dashboard';

// Filters from Query String
$rawToken = $_GET['c'] ?? $_GET['character'] ?? 'all';
$selectedPeriodDays = isset($_GET['p']) ? (int) $_GET['p'] : (isset($_GET['period']) ? (int) $_GET['period'] : 0);

// Resolve obfuscated token back to authorized slug
$resolvedSlug = $security->resolveToken((string) $rawToken, $ownedSlugs, 'all');
$selectedCharacterSlug = $auth->enforce($resolvedSlug);

$allHuntsToAggregate = [];

if ($selectedCharacterSlug === 'all' || empty($selectedCharacterSlug)) {
    foreach ($allCharacters as $char) {
        if ($auth->isAuthorized($char->slug)) {
            $charHunts = $huntRepository->allForCharacter($char->slug);
            foreach ($charHunts as $h) {
                $allHuntsToAggregate[] = $h;
            }
        }
    }
} else {
    $allHuntsToAggregate = $huntRepository->allForCharacter($selectedCharacterSlug);
}

// Aggregate metrics according to selected period
$stats = HuntAggregator::aggregate($allHuntsToAggregate, $selectedPeriodDays);
$kills = $stats['creatures'];
$items = $stats['items'];

// Extract imported Shinies for Broke Tracker
$importedShinies = BrokeTracker::extractShiniesFromHunts($allHuntsToAggregate);

$charNameLabel = $selectedCharacterSlug === 'all' ? 'Todos os Personagens' : ($selectedCharacterSlug);
$title = "PkA Wiki - " . ($activeTab === 'planner' ? "Planejador de Times" : ($activeTab === 'costs' ? "Calculadora Star" : ($activeTab === 'brokes' ? "Brokes & Catch Rate (Mts Vitor)" : ($activeTab === 'locations' ? "Localizações de Caça (Mts Vitor)" : ($activeTab === 'dungeons' ? "Guia de Dungeons (Mts Vitor)" : ($activeTab === 'tasks' ? "Tasks & Hazard Tasks (Mts Vitor)" : ($activeTab === 'gyms' ? "Ginásios (Mts Vitor)" : "Dashboard ({$charNameLabel})")))))));

require_once BASE_PATH . '/templates/pages/dashboard.php';
