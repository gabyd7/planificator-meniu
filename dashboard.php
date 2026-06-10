<?php
session_start();

$lang = $_SESSION['lang'] ?? 'ro';

if(isset($_GET['lang'])){
    $_SESSION['lang'] = $_GET['lang'];
    $lang = $_GET['lang'];
}

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">
        <div class="logo">
    <a href="index.php">Planificator Meniu Săptămânal</a>
</div>

        <nav>
            <a class="active" href="#">Dashboard</a>
            <a href="planificator.php">Planificare Meniu</a>
            <a href="meniurile-mele.php">Meniurile mele</a>
            <a href="retete.php">Rețete</a>
            <a href="lista-cumparaturi.php">Lista de cumpărături</a>
            <a href="logout.php">Deconectare</a>
        </nav>
    </aside>

    <main class="content">

      <header class="topbar">

    <h3>Bun venit, <?php echo htmlspecialchars($user); ?> 👋</h3>

    <div style="display:flex; gap:10px; align-items:center;">

        <!-- DARK MODE BUTTON -->
        <button id="themeToggle" class="theme-btn">🌙</button>

        <!-- LANG -->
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

</header>

</header>

        <section class="stats">

            <div class="card">
                <h2>12</h2>
                <p>Mese planificate</p>
            </div>

            <div class="card">
                <h2>2450</h2>
                <p>Calorii totale</p>
            </div>

            <div class="card">
                <h2>8/7</h2>
                <p>Zile completate</p>
            </div>

            <div class="card">
                <h2>3.2L</h2>
                <p>Apă consumată</p>
            </div>

        </section>

        <div class="title-row">
            <h2>Meniul tău săptămânal</h2>

            <button class="btn">
                Planifică meniu nou
            </button>
        </div>

        <section class="week-menu">

            <div class="day">
                <h4>Luni</h4>
                <img src="images/Luni.jpg">
            </div>

            <div class="day">
                <h4>Marți</h4>
                <img src="images/Marți.jpg">
            </div>

            <div class="day">
                <h4>Miercuri</h4>
                <img src="images/Miercuri.jpg">
            </div>

            <div class="day">
                <h4>Joi</h4>
                <img src="images/Joi.jpg">
            </div>

            <div class="day">
                <h4>Vineri</h4>
                <img src="images/Vineri.jpg">
            </div>

            <div class="day">
                <h4>Sâmbătă</h4>
                <img src="images/Sâmbătă.jpg">
            </div>

            <div class="day">
                <h4>Duminică</h4>
                <img src="images/Duminică.jpg">
            </div>

        </section>

        <section class="bottom-cards">

            <div class="progress-card">
                <h3>Obiectiv calorii</h3>

                <div class="calories">
                    2450 <span>/ 2800 kcal</span>
                </div>

                <div class="bar">
                    <div class="fill"></div>
                </div>
            </div>

            <div class="progress-card">
                <h3>Progres săptămânal</h3>

                <div class="circle">
                    85%
                </div>
            </div>

        </section>

    </main>

</div>
<script>
const themeBtn = document.getElementById('themeToggle');

if(localStorage.getItem('theme') === 'dark'){
    document.body.classList.add('dark-mode');
    if(themeBtn) themeBtn.innerHTML = '☀️';
}

if(themeBtn){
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
}
</script>
<script src="js/translations.js"></script>
<script src="js/i18n.js"></script>
</body>
</html>