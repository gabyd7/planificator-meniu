<?php
session_start();

$lang = $_SESSION['lang'] ?? 'ro';
if (isset($_GET['lang'])) { $_SESSION['lang'] = $_GET['lang']; $lang = $_GET['lang']; }

// ── JSON: calea către baza de date ──────────────────────────
$usersFile = __DIR__ . '/data/users.json';

// ── JSON: citește utilizatorii ──────────────────────────────
function getUsers(string $file): array {
    if (!file_exists($file)) return [];
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['parola'] ?? '';

    if (!$email || !$pass) {
        $error = 'Completați email-ul și parola.';
    } else {
        // ── JSON: caută utilizatorul și verifică parola ──────
        $found = false;
        foreach (getUsers($usersFile) as $user) {
            if (strtolower($user['email']) === strtolower($email)) {
                $found = true;
                if (password_verify($pass, $user['password'])) {
                    $_SESSION['user_id']    = $user['id'];
                    $_SESSION['user_name']  = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = 'Email sau parolă incorectă.';
                }
                break;
            }
        }
        if (!$found) $error = 'Email sau parolă incorectă.';
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Autentificare – Planificator Meniu Săptămânal</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card"
   style="position:relative;overflow:hidden;">
    <div class="deco-leaves">🌿</div>

    <div class="top-actions" style="display:flex; gap:10px; justify-content:flex-end; margin-bottom:15px;">

    <!-- DARK MODE -->
    <button id="themeToggle" class="theme-btn">🌙</button>

    <!-- LANGUAGE -->
    <div class="lang-dropdown">
        <button class="lang-btn">
            🌐 <?= strtoupper($lang) ?> ▾
        </button>

        <div class="lang-menu">
            <a href="?lang=ro">Română</a>
            <a href="?lang=en">English</a>
            <a href="?lang=ru">Русский</a>
        </div>

    </div>

</div>
    
  <a href="index.php" class="brand">
      <div class="brand-icon">🌿</div>
      <span style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;">Planificator Meniu Săptămânal</span>
    </a>
    <h2>Bine ai revenit!</h2>
    <p class="subtitle">Autentifică-te pentru a continua</p>

    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="form-group">
        <label>Email</label>
        <div class="input-icon">
          <span class="icon">✉️</span>
          <input type="email" name="email" placeholder="email@exemplu.ro" required>
        </div>
      </div>
      <div class="form-group">
        <label>Parolă</label>
        <div class="input-icon">
          <span class="icon">🔒</span>
          <input type="password" name="parola" placeholder="Parola ta" required>
        </div>
      </div>
      <div class="form-row">
        <label class="form-check">
          <input type="checkbox" name="tine_minte"> Ține-mă minte
        </label>
        <a href="mesaj.php" class="link">Ai uitat parola?</a>
      </div>
      <button type="submit" class="btn btn-primary btn-full">Autentifică-te</button>
    </form>

    <div class="auth-footer">
      Nu ai cont? <a href="register.php" class="link">Înregistrează-te</a>
    </div>
  </div>
</div>

<script src="js/app.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const themeBtn = document.getElementById('themeToggle');

    if (!themeBtn) return;

    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
        themeBtn.innerHTML = '☀️';
    }

    themeBtn.addEventListener('click', () => {

        document.body.classList.toggle('dark-mode');

        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            themeBtn.innerHTML = '☀️';
        } else {
            localStorage.setItem('theme', 'light');
            themeBtn.innerHTML = '🌙';
        }
    });

});
</script>

<script src="js/translations.js"></script>
<script src="js/i18n.js"></script>
</body>
</html>