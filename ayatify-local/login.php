<?php
session_start();
require_once 'config.php';

$error = '';
$nextPage = ($_POST['next'] ?? $_GET['next'] ?? '') === 'group-learning.php'
    ? 'group-learning.php'
    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT id, name, password, role
         FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if ($nextPage !== '') {
            header('Location: ' . $nextPage);
        } elseif ($user['role'] === 'mentor') {
            header("Location: mentor-system.php");
        } else {
            header("Location: personal-learning.php");
        }
        exit;
    } else {
        $error = 'Email atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Login | AyatIfy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Nunito+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="assets/style.css" rel="stylesheet">
    <link href="assets/auth.css" rel="stylesheet">
</head>
<body class="auth-page">
<main class="auth-shell">
  <section class="auth-story" aria-label="Tentang AyatIfy">
    <a class="hw-logo auth-logo" href="index.html#home">
      <span class="hw-logo-mark"><i class="bi bi-book-half"></i></span>
      Ayat<span class="dot">Ify</span>
    </a>
    <div class="auth-story-copy">
      <span class="auth-eyebrow"><i class="bi bi-stars"></i> LEARN WITH HEART</span>
      <h1>Melangkah lebih dekat melalui setiap ayat.</h1>
      <p>Masuk untuk melanjutkan perjalanan membaca, menghafal, murajaah, dan dibimbing bersama AyatIfy.</p>
    </div>
    <div class="auth-orbit" aria-hidden="true">
      <i class="bi bi-journal-bookmark-fill"></i>
    </div>
  </section>

  <section class="auth-card-wrap">
    <div class="auth-card">
      <a class="auth-mobile-logo hw-logo" href="index.html#home">
        <span class="hw-logo-mark"><i class="bi bi-book-half"></i></span>
        Ayat<span class="dot">Ify</span>
      </a>
      <span class="auth-card-kicker">ASSALAMU'ALAIKUM</span>
      <h2>Masuk ke akunmu</h2>
      <p class="auth-card-subtitle">Lanjutkan perjalanan belajar Al-Qur'anmu.</p>

      <?php if ($error !== ''): ?>
        <div class="auth-alert auth-alert--error" role="alert"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <form method="POST" class="auth-form">
        <?php if ($nextPage !== ''): ?>
          <input type="hidden" name="next" value="<?= htmlspecialchars($nextPage, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <label for="email">Email</label>
        <div class="auth-field">
          <i class="bi bi-envelope"></i>
          <input id="email" type="email" name="email" autocomplete="email" placeholder="nama@email.com" required>
        </div>

        <label for="password">Password</label>
        <div class="auth-field">
          <i class="bi bi-lock"></i>
          <input id="password" type="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="auth-submit">Masuk <i class="bi bi-arrow-right"></i></button>
      </form>

      <p class="auth-switch">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </div>
  </section>
</main>

</body>
</html>