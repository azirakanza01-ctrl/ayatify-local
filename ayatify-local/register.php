<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Nama atau email tidak valid.';
    } elseif ($password !== $confirm || strlen($password) < 8) {
        $error = 'Password minimal 8 karakter dan harus sama.';
    } elseif (!in_array($role, ['murid', 'mentor'], true)) {
        $error = 'Pilih peran yang valid.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $email, $hash, $role);

        try {
            $stmt->execute();
            $success = 'Registrasi berhasil!';
        } catch (mysqli_sql_exception $e) {
            $error = $e->getCode() == 1062
                ? 'Email sudah terdaftar.'
                : 'Registrasi gagal.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Register | AyatIfy</title>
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
      <span class="auth-eyebrow"><i class="bi bi-heart-fill"></i> START YOUR JOURNEY</span>
      <h1>Bertumbuh bersama dalam belajar Al-Qur'an.</h1>
      <p>Pilih peranmu sebagai Murid atau Mentor, lalu mulai perjalanan yang terarah dan penuh manfaat.</p>
    </div>
    <div class="auth-orbit" aria-hidden="true">
      <i class="bi bi-stars"></i>
    </div>
  </section>

  <section class="auth-card-wrap">
    <div class="auth-card auth-card--register">
      <a class="auth-mobile-logo hw-logo" href="index.html#home">
        <span class="hw-logo-mark"><i class="bi bi-book-half"></i></span>
        Ayat<span class="dot">Ify</span>
      </a>
      <span class="auth-card-kicker">BUAT AKUN BARU</span>
      <h2>Daftar ke AyatIfy</h2>
      <p class="auth-card-subtitle">Mulai perjalanan belajar sesuai peranmu.</p>

      <?php if ($error !== ''): ?>
        <div class="auth-alert auth-alert--error" role="alert"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>
      <?php if ($success !== ''): ?>
        <div class="auth-alert auth-alert--success" role="status"><i class="bi bi-check-circle"></i><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?> <a href="login.php">Masuk sekarang</a></div>
      <?php endif; ?>

      <form method="POST" class="auth-form">
        <label for="name">Nama lengkap</label>
        <div class="auth-field"><i class="bi bi-person"></i><input id="name" type="text" name="name" autocomplete="name" placeholder="Nama lengkap" required></div>

        <label for="email">Email</label>
        <div class="auth-field"><i class="bi bi-envelope"></i><input id="email" type="email" name="email" autocomplete="email" placeholder="nama@email.com" required></div>

        <div class="auth-field-grid">
          <div>
            <label for="password">Password</label>
            <div class="auth-field"><i class="bi bi-lock"></i><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" required></div>
          </div>
          <div>
            <label for="confirm">Konfirmasi password</label>
            <div class="auth-field"><i class="bi bi-shield-lock"></i><input id="confirm" type="password" name="confirm" minlength="8" autocomplete="new-password" placeholder="Ulangi password" required></div>
          </div>
        </div>

        <label for="role">Daftar sebagai</label>
        <div class="auth-field auth-field--select">
          <i class="bi bi-person-badge"></i>
          <select id="role" name="role" required>
            <option value="">Pilih peran</option>
            <option value="murid">Murid</option>
            <option value="mentor">Mentor</option>
          </select>
        </div>

        <button type="submit" class="auth-submit">Daftar <i class="bi bi-arrow-right"></i></button>
      </form>

      <p class="auth-switch">Sudah punya akun? <a href="login.php">Masuk sekarang</a></p>
    </div>
  </section>
</main>

</body>
</html>