<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false]);
    exit;
}

$user_id = $_SESSION['user_id'];
$note = trim($_POST['note'] ?? '');

$stmt = $conn->prepare(
    "INSERT INTO personal_notes (user_id, note)
     VALUES (?, ?)"
);

$stmt->bind_param("is", $user_id, $note);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}

$stmt->close();
$conn->close();
?>