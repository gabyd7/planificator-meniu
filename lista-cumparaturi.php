<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Cumpărături</title>
    <link rel="stylesheet" href="css/style.css">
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
                  🌐 RO ▾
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

<div class="shopping-container">

    <div class="page-header">
        <h1>🛒 Lista de cumpărături pentru 7 zile</h1>
        <p>Toate ingredientele necesare pentru meniul săptămânal.</p>
    </div>

   <div class="shopping-grid">

    <!-- LUNI -->
    <div class="category-card">
        <h2>📅 Luni</h2>

        <h3>🍳 Mic dejun</h3>
        <ul>
            <li>2 ouă</li>
            <li>50 g brânză</li>
            <li>2 felii pâine integrală</li>
            <li>1 roșie</li>
        </ul>

        <h3>🍲 Prânz</h3>
        <ul>
            <li>200 g piept de pui</li>
            <li>150 g orez</li>
            <li>1 ardei gras</li>
            <li>1 ceapă</li>
        </ul>

        <h3>🍎 Gustare</h3>
        <ul>
            <li>1 măr</li>
            <li>20 g migdale</li>
        </ul>

        <h3>🌙 Cină</h3>
        <ul>
            <li>150 g ton</li>
            <li>Salată verde</li>
            <li>1 castravete</li>
            <li>1 lingură ulei de măsline</li>
        </ul>
    </div>

    <!-- MARTI -->
    <div class="category-card">
        <h2>📅 Marți</h2>

        <h3>🍳 Mic dejun</h3>
        <ul>
            <li>60 g fulgi de ovăz</li>
            <li>250 ml lapte</li>
            <li>1 banană</li>
        </ul>

        <h3>🍲 Prânz</h3>
        <ul>
            <li>200 g carne de vită</li>
            <li>250 g cartofi</li>
            <li>1 morcov</li>
        </ul>

        <h3>🍎 Gustare</h3>
        <ul>
            <li>1 iaurt grecesc</li>
        </ul>

        <h3>🌙 Cină</h3>
        <ul>
            <li>150 g mozzarella</li>
            <li>2 roșii</li>
            <li>Busuioc</li>
        </ul>
    </div>

    <!-- MIERCURI -->
    <div class="category-card">
        <h2>📅 Miercuri</h2>

        <h3>🍳 Mic dejun</h3>
        <ul>
            <li>2 ouă</li>
            <li>1 avocado</li>
            <li>2 felii pâine integrală</li>
        </ul>

        <h3>🍲 Prânz</h3>
        <ul>
            <li>200 g somon</li>
            <li>200 g broccoli</li>
            <li>1 lingură ulei de măsline</li>
        </ul>

        <h3>🍎 Gustare</h3>
        <ul>
            <li>1 portocală</li>
        </ul>

        <h3>🌙 Cină</h3>
        <ul>
            <li>150 g brânză telemea</li>
            <li>1 castravete</li>
            <li>2 roșii</li>
        </ul>
    </div>

    <!-- JOI -->
    <div class="category-card">
        <h2>📅 Joi</h2>

        <h3>🍳 Mic dejun</h3>
        <ul>
            <li>200 g iaurt grecesc</li>
            <li>30 g nuci</li>
            <li>1 banană</li>
        </ul>

        <h3>🍲 Prânz</h3>
        <ul>
            <li>200 g piept de pui</li>
            <li>150 g quinoa</li>
            <li>1 ardei gras</li>
        </ul>

        <h3>🍎 Gustare</h3>
        <ul>
            <li>1 măr</li>
        </ul>

        <h3>🌙 Cină</h3>
        <ul>
            <li>Omletă din 3 ouă</li>
            <li>50 g brânză</li>
        </ul>
    </div>

    <!-- VINERI -->
    <div class="category-card">
        <h2>📅 Vineri</h2>

        <h3>🍳 Mic dejun</h3>
        <ul>
            <li>60 g fulgi de ovăz</li>
            <li>250 ml lapte</li>
            <li>1 kiwi</li>
        </ul>

        <h3>🍲 Prânz</h3>
        <ul>
            <li>200 g carne tocată</li>
            <li>150 g paste</li>
            <li>Sos de roșii</li>
        </ul>

        <h3>🍎 Gustare</h3>
        <ul>
            <li>20 g migdale</li>
        </ul>

        <h3>🌙 Cină</h3>
        <ul>
            <li>Salată verde</li>
            <li>100 g ton</li>
            <li>1 castravete</li>
        </ul>
    </div>

    <!-- SAMBATA -->
    <div class="category-card">
        <h2>📅 Sâmbătă</h2>

        <h3>🍳 Mic dejun</h3>
        <ul>
            <li>2 ouă</li>
            <li>2 felii pâine integrală</li>
            <li>1 roșie</li>
        </ul>

        <h3>🍲 Prânz</h3>
        <ul>
            <li>200 g somon</li>
            <li>250 g cartofi</li>
            <li>Salată verde</li>
        </ul>

        <h3>🍎 Gustare</h3>
        <ul>
            <li>1 iaurt</li>
        </ul>

        <h3>🌙 Cină</h3>
        <ul>
            <li>150 g mozzarella</li>
            <li>2 roșii</li>
        </ul>
    </div>

    <!-- DUMINICA -->
    <div class="category-card">
        <h2>📅 Duminică</h2>

        <h3>🍳 Mic dejun</h3>
        <ul>
            <li>Clătite din 2 ouă</li>
            <li>150 ml lapte</li>
            <li>1 lingură miere</li>
        </ul>

        <h3>🍲 Prânz</h3>
        <ul>
            <li>250 g piept de pui</li>
            <li>200 g orez</li>
            <li>Legume mixte</li>
        </ul>

        <h3>🍎 Gustare</h3>
        <ul>
            <li>1 portocală</li>
            <li>20 g nuci</li>
        </ul>

        <h3>🌙 Cină</h3>
        <ul>
            <li>150 g brânză telemea</li>
            <li>1 castravete</li>
            <li>2 roșii</li>
        </ul>
    </div>


</div>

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