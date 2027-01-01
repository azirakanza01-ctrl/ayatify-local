<?php
header('Content-Type: application/json; charset=utf-8');

function respond($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function textLength($value)
{
    $length = preg_match_all('/./us', $value, $matches);
    return $length === false ? null : $length;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'message' => 'Metode permintaan tidak didukung.']);
}

$name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) && is_string($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) && is_string($_POST['message']) ? trim($_POST['message']) : '';

$nameLength = textLength($name);
$subjectLength = textLength($subject);
$messageLength = textLength($message);

if (
    $name === '' || $email === '' || $message === '' ||
    $nameLength === null || $nameLength > 120 ||
    strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $subjectLength === null || $subjectLength > 200 ||
    $messageLength === null || $messageLength > 5000
) {
    respond(400, ['success' => false, 'message' => 'Periksa kembali nama, email, subjek, dan pesan Anda.']);
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    require_once __DIR__ . '/config.php';
    $conn->set_charset('utf8mb4');
    $conn->query(
        "CREATE TABLE IF NOT EXISTS contact_messages (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(254) NOT NULL,
            subject VARCHAR(200) NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $subjectValue = $subject === '' ? null : $subject;
    $stmt = $conn->prepare(
        "INSERT INTO contact_messages (name, email, subject, message)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param('ssss', $name, $email, $subjectValue, $message);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    respond(200, ['success' => true, 'message' => 'Pesan berhasil disimpan.']);
} catch (mysqli_sql_exception $error) {
    error_log('Contact message database error: ' . $error->getMessage());
    respond(500, ['success' => false, 'message' => 'Pesan gagal disimpan. Silakan coba lagi nanti.']);
}
