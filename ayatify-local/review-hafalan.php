<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'mentor') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['submission_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id > 0 && in_array($action, ['approved', 'rejected'], true)) {

        $stmt = $conn->prepare(
            "UPDATE hafalan_submissions
            SET status = ?, updated_at = NOW()
            WHERE id = ? AND status = 'pending'"
        );

        $stmt->bind_param("si", $action, $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: mentor-system.php");
exit;
?>