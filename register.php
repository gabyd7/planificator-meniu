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

// ── JSON: salvează utilizatorii ─────────────────────────────
function saveUsers(string $file, array $users): void {
    if (!is_dir(dirname($file))) mkdir(dirname($file), 0755, true);
    file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['nume'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['parola'] ?? '';
    $conf  = $_POST['confirma_parola'] ?? '';

    if (!$name || !$email || !$pass || !$conf) {
        $error = 'Completați toate câmpurile obligatorii.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresa de email nu este validă.';
    } elseif ($pass !== $conf) {
        $error = 'Parolele nu coincid!';
    } elseif (strlen($pass) < 6) {
        $error = 'Parola trebuie să aibă cel puțin 6 caractere.';
    } else {
        // ── JSON: verifică dacă emailul există deja ──────────
        $users = getUsers($usersFile);
        foreach ($users as $u) {
            if (strtolower($u['email']) === strtolower($email)) {
                $error = 'Această adresă de email este deja înregistrată.';
                break;
            }
        }

        if (!$error) {
            // ── JSON: adaugă utilizatorul nou ─────────────────
            $newId    = count($users) > 0 ? max(array_column($users, 'id')) + 1 : 1;
            $users[]  = [
                'id'         => $newId,
                'name'       => $name,
                'email'      => $email,
                'password'   => password_hash($pass, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ];
            saveUsers($usersFile, $users);

            $_SESSION['user_id']    = $newId;
            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Înregistrare – Planificator Meniu Săptămânal</title>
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

    <h2 style="margin-top:12px;">Crează cont nou</h2>
    <p class="subtitle">Completează formularul pentru a te înregistra</p>

    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php" onsubmit="return validateForm('regForm')" id="regForm">
      <div class="form-group">
        <label>Nume complet</label>
        <div class="input-icon">
          <span class="icon">👤</span>
          <input type="text" name="nume" placeholder="Numele tău" value="<?= htmlspecialchars($_POST['nume'] ?? '') ?>" required>
        </div>
      </div>
      <div class="form-group">
        <label>Email</label>
        <div class="input-icon">
          <span class="icon">✉️</span>
          <input type="email" name="email" placeholder="email@exemplu.ro" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
      </div>
      <div class="form-group">
        <label>Parolă</label>
        <div class="input-icon">
          <span class="icon">🔒</span>
          <input type="password" name="parola" placeholder="Minim 6 caractere" required>
        </div>
      </div>
      <div class="form-group">
        <label>Confirmă parola</label>
        <div class="input-icon">
          <span class="icon">🔒</span>
          <input type="password" name="confirma_parola" placeholder="Repetă parola" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-full" style="margin-top:4px;">Crează cont</button>
    </form>

    <div class="auth-footer">
      Ai deja cont? <a href="login.php" class="link">Autentifică-te</a>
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