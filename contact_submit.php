<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/includes/bootstrap.php';

$name = trim((string) ($_POST['name'] ?? ''));
$phone = trim((string) ($_POST['contact'] ?? $_POST['phone'] ?? ''));
$queryType = trim((string) ($_POST['query'] ?? $_POST['query_type'] ?? ''));
$ward = trim((string) ($_POST['ward'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Name and message are required']);
    exit;
}

try {
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $st = db()->prepare(
        'INSERT INTO contact_submissions (name, phone, query_type, ward, message, ip_address)
         VALUES (?,?,?,?,?,?)'
    );
    $st->execute([$name, $phone, $queryType, $ward, $message, $ip]);
    echo json_encode(['ok' => true, 'id' => (int) db()->lastInsertId()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save. Check database setup.']);
}
