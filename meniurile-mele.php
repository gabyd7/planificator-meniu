
<?php
session_start();

$lang = $_SESSION['lang'] ?? 'ro';

if(isset($_GET['lang'])){
    $_SESSION['lang'] = $_GET['lang'];
    $lang = $_GET['lang'];
}

$meniuri = [
    [
        "id" => 1,
        "nume" => "Meniu Săptămânal 1",
        "perioada" => "20 - 26 Mai 2024",
        "kcal" => 2450
    ],
    [
        "id" => 2,
        "nume" => "Meniu Săptămânal 2",
        "perioada" => "13 - 19 Mai 2024",
        "kcal" => 2300
    ],
    [
        "id" => 3,
        "nume" => "Meniu Săptămânal 3",
        "perioada" => "6 - 12 Mai 2024",
        "kcal" => 2100
    ]
];
?>

<!DOCTYPE html>
<html lang="ro">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Meniurile mele</title>

<link rel="stylesheet" href="css/style.css?v=2">
<link rel="stylesheet" href="css/meniuri.css?v=2">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<header class="navbar" id="navbar">

    <div class="navbar__inner">
        

        <a href="dashboard.php" class="navbar__logo" title="Deschide Dashboard">

            <div class="navbar__logo-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                    <circle cx="12" cy="12" r="3" fill="currentColor" stroke="none"/>
                    <path d="M8.5 12a3.5 3.5 0 017 0"/>
                </svg>
            </div>

            <div class="navbar__logo-text">
                <span class="navbar__logo-title">
                    Planificator Meniu
                </span>

                <span class="navbar__logo-sub">
                    Săptămânal
                </span>
            </div>

        </a>

        <nav class="navbar__nav">
            <a href="index.php" class="navbar__link">Acasă</a>
            <a href="index.php#functionalitati" class="navbar__link">Funcționalități</a>
            <a href="index.php#preturi" class="navbar__link">Prețuri</a>
            <a href="contact.php" class="navbar__link">Contact</a>
        </nav>

        <div class="navbar__actions">

            <button id="themeToggle"
                    class="navbar__icon-btn"
                    aria-label="Schimbă tema">

                🌙

            </button>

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

            <a href="register.php" class="btn-navbar">
                Contul meu
            </a>

        </div>

    </div>

</header>
 </div>
</header>

<section class="saved-container">

    <div class="page-header">

        <span class="badge">
            ⭐ Meniuri salvate
        </span>

        <h1>Meniurile mele</h1>

        <p>
            Vizualizează, modifică și gestionează meniurile tale săptămânale.
        </p>

    </div>
<?php foreach($meniuri as $meniu): ?>

<?php
$links = [
    1 => "planificator1.php",
    2 => "planificator2.php",
    3 => "planificator3.php"
];
?>

<a href="<?= $links[$meniu['id']] ?>" class="menu-card-link">

    <div class="menu-card">

        <div class="menu-left">

            <h3><?= $meniu['nume']; ?></h3>

            <p>
                <i class="fa-regular fa-calendar"></i>
                <?= $meniu['perioada']; ?>
            </p>

        </div>

        <div class="menu-right">

            <div class="kcal-badge">
                <?= $meniu['kcal']; ?> kcal
            </div>

        </div>

    </div>

</a>

<?php endforeach; ?>

   <div class="btn-wrapper">

    <a href="planificator1.php" class="new-menu-btn">
        + Creează meniu nou
    </a>

</div>

    </div>

</section>

<script>

const themeBtn = document.getElementById('themeToggle');

if(localStorage.getItem('theme') === 'dark'){
    document.body.classList.add('dark-mode');
    themeBtn.innerHTML = '☀️';
}

themeBtn.addEventListener('click', () => {

    document.body.classList.toggle('dark-mode');

    if(document.body.classList.contains('dark-mode')){
        localStorage.setItem('theme','dark');
        themeBtn.innerHTML = '☀️';
    }else{
        localStorage.setItem('theme','light');
        themeBtn.innerHTML = '🌙';
    }

});

</script>
<script src="js/translations.js"></script>
<script src="js/i18n.js"></script>
</body>
</html>

