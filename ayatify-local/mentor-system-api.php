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
    respond(401, ['success' => false, 'message' => 'Silakan login untuk membuka data Mentor System.']);
}
if (($_SESSION['role'] ?? '') !== 'mentor') {
    respond(403, ['success' => false, 'message' => 'Data ini hanya tersedia untuk akun mentor.']);
}

try {
    $conn->query(
        "CREATE TABLE IF NOT EXISTS mentor_system_states (
            mentor_id INT NOT NULL PRIMARY KEY,
            state_json LONGTEXT NOT NULL,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $mentorId = (int) $_SESSION['user_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $conn->prepare(
            "SELECT state_json FROM mentor_system_states WHERE mentor_id = ?"
        );
        $stmt->bind_param('i', $mentorId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) {
            respond(200, ['success' => true, 'state' => null]);
        }

        $state = json_decode($row['state_json'], true);
        if (!is_array($state)) {
            respond(500, ['success' => false, 'message' => 'Data Mentor System di database tidak dapat dibaca.']);
        }
        respond(200, ['success' => true, 'state' => $state]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(405, ['success' => false, 'message' => 'Metode permintaan tidak didukung.']);
    }

    $body = file_get_contents('php://input');
    if ($body === false || strlen($body) > 2097152) {
        respond(413, ['success' => false, 'message' => 'Ukuran data Mentor System terlalu besar.']);
    }

    $state = json_decode($body, true);
    $requiredLists = ['groups', 'students', 'submissions', 'assignments', 'schedule', 'evaluations', 'attendance'];
    if (
        !is_array($state) ||
        ($state['version'] ?? null) !== 1 ||
        !isset($state['mentorName']) || !is_string($state['mentorName']) ||
        !isset($state['theme']) || !in_array($state['theme'], ['light', 'dark'], true)
    ) {
        respond(400, ['success' => false, 'message' => 'Format data Mentor System tidak valid.']);
    }

    foreach ($requiredLists as $listName) {
        if (!isset($state[$listName]) || !is_array($state[$listName])) {
            respond(400, ['success' => false, 'message' => 'Daftar data Mentor System tidak valid.']);
        }
    }

    $serialized = json_encode($state);
    if ($serialized === false) {
        respond(400, ['success' => false, 'message' => 'Data Mentor System tidak dapat diproses.']);
    }

    $stmt = $conn->prepare(
        "INSERT INTO mentor_system_states (mentor_id, state_json)
         VALUES (?, ?)
         ON DUPLICATE KEY UPDATE state_json = VALUES(state_json)"
    );
    $stmt->bind_param('is', $mentorId, $serialized);
    $stmt->execute();
    $stmt->close();

    respond(200, ['success' => true]);
} catch (mysqli_sql_exception $error) {
    error_log('Mentor System database error: ' . $error->getMessage());
    respond(500, ['success' => false, 'message' => 'Gagal mengakses database Mentor System.']);
}
