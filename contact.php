<?php
session_start();
$lang = $_SESSION['lang'] ?? 'ro';
if (isset($_GET['lang'])) { $_SESSION['lang'] = $_GET['lang']; $lang = $_GET['lang']; }
$currentPage = 'contact';

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['nume'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['mesaj'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Completați toate câmpurile obligatorii.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresa de email nu este validă.';
    } else {
        $success = 'Mesajul a fost trimis! Vă vom contacta în curând.';
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact –Planificare Meniu Săptămânal</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/contact.css">
</head>
<body>

<div class="contact-page">
  <div class="contact-card">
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

<a href="index.php" class="brand" style="display:flex;justify-content:center;align-items:center;gap:10px;width:100%;text-decoration:none;">
    <div class="brand-icon">🌿</div>
    <span style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;">
        Planificator Meniu Săptămânal
    </span>
</a>

    <h1>Contactează-ne</h1>
    <p class="subtitle">Ai întrebări sau sugestii? Trimite-ne un mesaj!</p>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">

      <div class="form-group">
        <label for="nume">Nume complet</label>
        <div class="input-wrap">
          <span class="icon">👤</span>
          <input type="text" id="nume" name="nume"
                 placeholder="Numele tău"
                 value="<?= htmlspecialchars($_POST['nume'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <div class="input-wrap">
          <span class="icon">✉️</span>
          <input type="email" id="email" name="email"
                 placeholder="email@exemplu.ro"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group">
        <label for="subject">Subiect</label>
        <div class="input-wrap">
          <span class="icon">📌</span>
          <input type="text" id="subject" name="subject"
                 placeholder="Subiectul mesajului"
                 value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group">
        <label for="mesaj">Mesaj</label>
        <div class="input-wrap textarea-wrap">
          <span class="icon">💬</span>
          <textarea id="mesaj" name="mesaj"
                    placeholder="Scrie mesajul tău..."><?= htmlspecialchars($_POST['mesaj'] ?? '') ?></textarea>
        </div>
      </div>

      <button type="submit" class="btn-submit">Trimite mesajul</button>

    </form>

    <div class="contact-info">
      <div class="contact-item">
        <span class="ci-icon">📧</span> contact@planificator.meniu_MD
      </div>
      <div class="contact-item">
        <span class="ci-icon">📞</span> +40 123 456 789
      </div>
      <div class="contact-item">
        <span class="ci-icon">📍</span> Str. Sănătății, Nr. 10
      </div>
    </div>

    <div class="social-section">
      <p>Urmărește-ne</p>
      <div class="social-row">
        <a href="#" class="social-btn" title="Facebook">📘</a>
        <a href="#" class="social-btn" title="Instagram">📷</a>
        <a href="#" class="social-btn" title="Twitter">🐦</a>
        <a href="#" class="social-btn" title="YouTube">▶️</a>
      </div>
    </div>

  </div>
</div>

<footer class="footer">
  <p>© 2026Planificator Meniu Săptămânal – Toate drepturile rezervate</p>
</footer>

<script src="js/app.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const themeBtn = document.getElementById('themeToggle');

    if(!themeBtn) return; // protecție

    // aplică tema salvată
    if(localStorage.getItem('theme') === 'dark'){
        document.body.classList.add('dark-mode');
        themeBtn.innerHTML = '☀️';
    }

    themeBtn.addEventListener('click', () => {

        document.body.classList.toggle('dark-mode');

        if(document.body.classList.contains('dark-mode')){
            localStorage.setItem('theme','dark');
            themeBtn.innerHTML = '☀️';
        } else {
            localStorage.setItem('theme','light');
            themeBtn.innerHTML = '🌙';
        }

    });

});
</script>
<script src="js/translations.js"></script>
<script src="js/i18n.js"></script>
</body>
</html>