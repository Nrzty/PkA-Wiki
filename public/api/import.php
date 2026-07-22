<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config.php';

use HuntAnalyzer\Repositories\CharacterRepository;
use HuntAnalyzer\Repositories\HuntRepository;
use HuntAnalyzer\Support\AuthGuard;
use HuntAnalyzer\Support\HuntImporter;
use HuntAnalyzer\Support\Security;

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método HTTP não permitido. Use POST.']);
    exit;
}

$security = new Security();
$characterRepository = new CharacterRepository(DATA_PATH);
$huntRepository = new HuntRepository(DATA_PATH);
$allCharacters = $characterRepository->all();
$auth = new AuthGuard($allCharacters);

$importer = new HuntImporter($characterRepository, $huntRepository);

$rawContent = '';

// Check if a JSON File was uploaded via form multipart
if (!empty($_FILES['json_file']['tmp_name']) && is_uploaded_file($_FILES['json_file']['tmp_name'])) {
    $rawContent = file_get_contents($_FILES['json_file']['tmp_name']);
} else {
    // Check raw POST body or text field
    $rawContent = $_POST['raw_content'] ?? file_get_contents('php://input');
}

$result = $importer->importRawJson((string) $rawContent);

if ($result['success']) {
    http_response_code(200);
} elseif (!empty($result['duplicate'])) {
    // HTTP 409 Conflict for duplicate resource (Idempotent notice)
    http_response_code(409);
} else {
    http_response_code(400);
}

echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
