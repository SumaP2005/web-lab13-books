<?php
// GET /api/books.php?q=dune  ->  {"query":"dune","books":[...]}
require __DIR__ . '/../../vendor/autoload.php';

use App\Books;
use App\LibraryClient;

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';
$query = is_string($query) ? trim($query) : '';
if (strlen($query) < 3 || strlen($query) > 100) {
    http_response_code(400);
    echo json_encode(['error' => 'Type between 3 and 100 characters.']);
    exit;
}

try {
    $raw = (new LibraryClient())->search($query);
    echo json_encode(['query' => $query, 'books' => Books::summarize($raw)]);
} catch (Throwable $e) {
    http_response_code(502);                       // 502 Bad Gateway: the API behind us failed
    echo json_encode(['error' => $e->getMessage()]);
}
