<?php

require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

function json_out(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function str_or_null(mixed $value): ?string
{
    if ($value === null) {
        return null;
    }
    $value = trim((string)$value);
    return $value === '' ? null : $value;
}

try {
    $pdo = db();
} catch (Throwable $e) {
    json_out(['ok' => false, 'message' => $e->getMessage()], 500);
}

$action = $_GET['action'] ?? $_POST['action'] ?? null;
if (!is_string($action) || $action === '') {
    json_out(['ok' => false, 'message' => 'Missing action'], 400);
}

try {
    if ($action === 'fetch') {
        $stmt = $pdo->query('SELECT id, member_id, fullname, faculty, created_at FROM members ORDER BY id DESC');
        json_out(['ok' => true, 'data' => $stmt->fetchAll()]);
    }

    if ($action === 'get_single') {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            json_out(['ok' => false, 'message' => 'Invalid id'], 400);
        }
        $stmt = $pdo->prepare('SELECT id, member_id, fullname, faculty FROM members WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) {
            json_out(['ok' => false, 'message' => 'Not found'], 404);
        }
        json_out(['ok' => true, 'data' => $row]);
    }

    $body = read_json_body();

    if ($action === 'insert') {
        $memberId = str_or_null($body['member_id'] ?? $_POST['member_id'] ?? null);
        $fullname = str_or_null($body['fullname'] ?? $_POST['fullname'] ?? null);
        $faculty = str_or_null($body['faculty'] ?? $_POST['faculty'] ?? null);

        if ($memberId === null || $fullname === null || $faculty === null) {
            json_out(['ok' => false, 'message' => 'member_id, fullname, faculty are required'], 400);
        }

        $stmt = $pdo->prepare('INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)');
        $stmt->execute([$memberId, $fullname, $faculty]);
        json_out(['ok' => true, 'message' => 'Inserted', 'id' => (int)$pdo->lastInsertId()]);
    }

    if ($action === 'update') {
        $id = (int)($body['id'] ?? $_POST['id'] ?? 0);
        $memberId = str_or_null($body['member_id'] ?? $_POST['member_id'] ?? null);
        $fullname = str_or_null($body['fullname'] ?? $_POST['fullname'] ?? null);
        $faculty = str_or_null($body['faculty'] ?? $_POST['faculty'] ?? null);

        if ($id <= 0) {
            json_out(['ok' => false, 'message' => 'Invalid id'], 400);
        }
        if ($memberId === null || $fullname === null || $faculty === null) {
            json_out(['ok' => false, 'message' => 'member_id, fullname, faculty are required'], 400);
        }

        $stmt = $pdo->prepare('UPDATE members SET member_id = ?, fullname = ?, faculty = ? WHERE id = ?');
        $stmt->execute([$memberId, $fullname, $faculty, $id]);
        json_out(['ok' => true, 'message' => 'Updated']);
    }

    if ($action === 'delete') {
        $id = (int)($body['id'] ?? $_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            json_out(['ok' => false, 'message' => 'Invalid id'], 400);
        }
        $stmt = $pdo->prepare('DELETE FROM members WHERE id = ?');
        $stmt->execute([$id]);
        json_out(['ok' => true, 'message' => 'Deleted']);
    }

    json_out(['ok' => false, 'message' => 'Unknown action'], 400);
} catch (PDOException $e) {
    json_out(['ok' => false, 'message' => 'Database error'], 500);
} catch (Throwable $e) {
    json_out(['ok' => false, 'message' => 'Server error'], 500);
}