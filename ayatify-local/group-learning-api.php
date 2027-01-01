<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

function respond($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    respond(401, ['success' => false, 'message' => 'Silakan login untuk membuka data Group Learning.']);
}

try {
    $conn->query(
        "CREATE TABLE IF NOT EXISTS group_learning_states (
            user_id INT NOT NULL PRIMARY KEY,
            state_json LONGTEXT NOT NULL,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $userId = (int) $_SESSION['user_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $conn->prepare(
            "SELECT state_json FROM group_learning_states WHERE user_id = ?"
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) {
            respond(200, ['success' => true, 'state' => null]);
        }

        $state = json_decode($row['state_json'], true);
        if (!is_array($state)) {
            respond(500, ['success' => false, 'message' => 'Data Group Learning di database tidak dapat dibaca.']);
        }
        respond(200, ['success' => true, 'state' => $state]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(405, ['success' => false, 'message' => 'Metode permintaan tidak didukung.']);
    }

    $body = file_get_contents('php://input');
    if ($body === false || strlen($body) > 2097152) {
        respond(413, ['success' => false, 'message' => 'Ukuran data Group Learning terlalu besar.']);
    }

    $state = json_decode($body, true);
    if (
        !is_array($state) ||
        ($state['version'] ?? null) !== 1 ||
        !isset($state['userName']) || !is_string($state['userName']) ||
        !isset($state['theme']) || !in_array($state['theme'], ['light', 'dark'], true) ||
        !isset($state['activeGroupId']) || !is_string($state['activeGroupId']) ||
        !isset($state['groups']) || !is_array($state['groups']) ||
        count($state['groups']) < 1 || count($state['groups']) > 50
    ) {
        respond(400, ['success' => false, 'message' => 'Format data Group Learning tidak valid.']);
    }

    $hasActiveGroup = false;
    foreach ($state['groups'] as $group) {
        if (!is_array($group) || !isset($group['id']) || !is_string($group['id'])) {
            respond(400, ['success' => false, 'message' => 'Data kelompok tidak valid.']);
        }
        if ($group['id'] === $state['activeGroupId']) {
            $hasActiveGroup = true;
        }
    }
    if (!$hasActiveGroup) {
        respond(400, ['success' => false, 'message' => 'Kelompok aktif tidak ditemukan.']);
    }

    $serialized = json_encode($state);
    if ($serialized === false) {
        respond(400, ['success' => false, 'message' => 'Data Group Learning tidak dapat diproses.']);
    }

    $stmt = $conn->prepare(
        "INSERT INTO group_learning_states (user_id, state_json)
         VALUES (?, ?)
         ON DUPLICATE KEY UPDATE state_json = VALUES(state_json)"
    );
    $stmt->bind_param('is', $userId, $serialized);
    $stmt->execute();
    $stmt->close();

    respond(200, ['success' => true]);
} catch (mysqli_sql_exception $error) {
    error_log('Group Learning database error: ' . $error->getMessage());
    respond(500, ['success' => false, 'message' => 'Gagal mengakses database Group Learning.']);
}
