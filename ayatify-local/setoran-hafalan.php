<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'murid') {
    header("Location: login.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION['user_id'];
    $surah = (int) ($_POST['surah'] ?? 0);
    $awal = (int) ($_POST['awal'] ?? 0);
    $akhir = (int) ($_POST['akhir'] ?? 0);

    if ($surah >= 1 && $surah <= 114 &&
        $awal >= 1 && $akhir >= $awal) {

        $stmt = $conn->prepare(
            "INSERT INTO hafalan_submissions
            (user_id, surah_number, ayat_start, ayat_end)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("iiii", $user_id, $surah, $awal, $akhir);
        $stmt->execute();
        $stmt->close();

        $pesan = "Setoran berhasil dikirim!";
    } else {
        $pesan = "Nomor surah atau rentang ayat tidak valid.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Setoran Hafalan — AyatIfy</title>
</head>
<body>

    <h1>Setoran Hafalan</h1>

    <p><?= htmlspecialchars($pesan) ?></p>

    <form method="POST">
        <label>Nomor Surah</label>
        <input type="number" name="surah"
               min="1" max="114" required>

        <br><br>

        <label>Ayat Awal</label>
        <input type="number" name="awal"
               min="1" required>

        <br><br>

        <label>Ayat Akhir</label>
        <input type="number" name="akhir"
               min="1" required>

        <br><br>

        <button type="submit">Kirim Setoran</button>
    </form>

</body>
</html>