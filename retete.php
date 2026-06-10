<?php
session_start();

$lang = $_SESSION['lang'] ?? 'ro';
?>

<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/style.css">
  
  <title>Rețete – Planificator Meniu Săptămânal</title>
  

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

<div class="retete-page">
    
    <!-- PAGE HEADER -->
    <div class="retete-page-header">
      <h1>
    <a href="dashboard.php" class="retete-page-title">
        Rețete
    </a>
</h1>
      <button class="retete-btn-primary">+ Adaugă rețetă</button>
    </div>

    <!-- FEATURED BANNER -->
    <div class="retete-banner">
      <div class="retete-banner__text">
        <h2>Rețeta săptămânii 🌿</h2>
        <p>Salată mediteraneeană cu quinoa, roșii cherry și feta — 320 kcal, 18g proteine, gata în 15 minute.</p>
      </div>
      <button class="retete-btn-banner">Vezi rețeta</button>
    </div>

    <!-- FILTERS -->
    <div class="retete-filters">
      <div class="retete-search-wrap">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
        </svg>
        <input class="retete-search-input" type="text" placeholder="Caută rețete...">
      </div>
    </div>

    <!-- CATEGORY TABS -->
    <div class="retete-tabs">
      <button class="retete-tab retete-tab--active">Toate</button>
      <button class="retete-tab">🌅 Mic dejun</button>
      <button class="retete-tab">☀️ Prânz</button>
      <button class="retete-tab">🌙 Cină</button>
      <button class="retete-tab">🍎 Gustări</button>
      <button class="retete-tab">🥗 Salate</button>
      <button class="retete-tab">🍲 Supe</button>
      <button class="retete-tab">🌱 Vegan</button>
    </div>

    <div class="retete-section-label">386 rețete disponibile</div>

    <!-- RECIPE GRID -->
    <div class="retete-grid">

      <div class="retete-card">
        <div class="retete-card__thumb">
    <img src="images/ovaz cu fructe.jpg" alt="Ovăz cu fructe de pădure">
</div>
        <div class="retete-card__body">
          <div class="retete-card__meta">
            <span class="retete-badge retete-badge--orange">Mic dejun</span>
            <span class="retete-badge retete-badge--green">Ușor</span>
          </div>
          <div class="retete-card__title">Ovăz cu fructe</div>
          <div class="retete-card__desc">Ovăz cremos cu afine, căpșuni și miere. Bogat în fibre și antioxidanți.</div>
          <div class="retete-card__stats">
            <div class="retete-stat"><span class="retete-stat__value">310</span><span class="retete-stat__label">kcal</span></div>
            <div class="retete-stat"><span class="retete-stat__value">12g</span><span class="retete-stat__label">proteine</span></div>
            <div class="retete-stat"><span class="retete-stat__value">8g</span><span class="retete-stat__label">grăsimi</span></div>
          </div>
          <div class="retete-card__footer">
            <div class="retete-card__time">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              10 min
            </div>
            <button class="retete-btn-add">+ Adaugă la plan</button>
          </div>
        </div>
      </div>

      <div class="retete-card">
       <div class="retete-card__thumb">
    <img src="images/salata greceasca.jpg" alt="Salată grecească">
</div>
        <div class="retete-card__body">
          <div class="retete-card__meta">
            <span class="retete-badge retete-badge--blue">Prânz</span>
            <span class="retete-badge retete-badge--purple">Vegan</span>
          </div>
          <div class="retete-card__title">Salată grecească</div>
          <div class="retete-card__desc">Castraveți, roșii, măsline, feta și ulei de măsline.</div>
          <div class="retete-card__stats">
            <div class="retete-stat"><span class="retete-stat__value">320</span><span class="retete-stat__label">kcal</span></div>
            <div class="retete-stat"><span class="retete-stat__value">18g</span><span class="retete-stat__label">proteine</span></div>
            <div class="retete-stat"><span class="retete-stat__value">14g</span><span class="retete-stat__label">grăsimi</span></div>
          </div>
          <div class="retete-card__footer">
            <div class="retete-card__time">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              15 min
            </div>
            <button class="retete-btn-add">+ Adaugă la plan</button>
          </div>
        </div>
      </div>

      <div class="retete-card">
        <div class="retete-card__thumb">
    <img src="images/omleta.jpg" alt="Omletă cu legume">
</div>
        <div class="retete-card__body">
          <div class="retete-card__meta">
            <span class="retete-badge retete-badge--orange">Mic dejun</span>
            <span class="retete-badge retete-badge--green">Ușor</span>
          </div>
          <div class="retete-card__title">Omletă cu legume</div>
          <div class="retete-card__desc">Ouă, ciuperci, brocoli, roșii și avocado. Bogat în proteine.</div>
          <div class="retete-card__stats">
            <div class="retete-stat"><span class="retete-stat__value">280</span><span class="retete-stat__label">kcal</span></div>
            <div class="retete-stat"><span class="retete-stat__value">22g</span><span class="retete-stat__label">proteine</span></div>
            <div class="retete-stat"><span class="retete-stat__value">18g</span><span class="retete-stat__label">grăsimi</span></div>
          </div>
          <div class="retete-card__footer">
            <div class="retete-card__time">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              12 min
            </div>
            <button class="retete-btn-add">+ Adaugă la plan</button>
          </div>
        </div>
      </div>

      <div class="retete-card">
        <div class="retete-card__thumb">
    <img src="images/pui-cuptor.jpg" alt="Piept de pui la cuptor">
</div>
        <div class="retete-card__body">
          <div class="retete-card__meta">
            <span class="retete-badge retete-badge--blue">Cină</span>
            <span class="retete-badge retete-badge--green">Mediu</span>
          </div>
          <div class="retete-card__title">Piept de pui la cuptor</div>
          <div class="retete-card__desc">Pui marinat în lămâie și ierburi aromatice, servit cu legume la aburi.</div>
          <div class="retete-card__stats">
            <div class="retete-stat"><span class="retete-stat__value">420</span><span class="retete-stat__label">kcal</span></div>
            <div class="retete-stat"><span class="retete-stat__value">45g</span><span class="retete-stat__label">proteine</span></div>
            <div class="retete-stat"><span class="retete-stat__value">12g</span><span class="retete-stat__label">grăsimi</span></div>
          </div>
          <div class="retete-card__footer">
            <div class="retete-card__time">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              35 min
            </div>
            <button class="retete-btn-add">+ Adaugă la plan</button>
          </div>
        </div>
      </div>

      <div class="retete-card">
        <div class="retete-card__thumb">
    <img src="images/supa-dovleac.jpg" alt="Supă cremă de dovleac">
</div>
        <div class="retete-card__body">
          <div class="retete-card__meta">
            <span class="retete-badge retete-badge--blue">Prânz</span>
            <span class="retete-badge retete-badge--purple">Vegan</span>
          </div>
          <div class="retete-card__title">Supă cremă de dovleac</div>
          <div class="retete-card__desc">Dovleac copt, ghimbir, turmeric și lapte de cocos. Reconfortant și nutritiv.</div>
          <div class="retete-card__stats">
            <div class="retete-stat"><span class="retete-stat__value">240</span><span class="retete-stat__label">kcal</span></div>
            <div class="retete-stat"><span class="retete-stat__value">6g</span><span class="retete-stat__label">proteine</span></div>
            <div class="retete-stat"><span class="retete-stat__value">10g</span><span class="retete-stat__label">grăsimi</span></div>
          </div>
          <div class="retete-card__footer">
            <div class="retete-card__time">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              30 min
            </div>
            <button class="retete-btn-add">+ Adaugă la plan</button>
          </div>
        </div>
      </div>

      <div class="retete-card">
        <div class="retete-card__thumb">
    <img src="images/somon.png" alt="Somon la tigaie">
</div>
        <div class="retete-card__body">
          <div class="retete-card__meta">
            <span class="retete-badge retete-badge--blue">Cină</span>
            <span class="retete-badge retete-badge--green">Mediu</span>
          </div>
          <div class="retete-card__title">Somon la tigaie</div>
          <div class="retete-card__desc">File de somon cu crustă de ierburi, servit cu orez brun și broccoli.</div>
          <div class="retete-card__stats">
            <div class="retete-stat"><span class="retete-stat__value">510</span><span class="retete-stat__label">kcal</span></div>
            <div class="retete-stat"><span class="retete-stat__value">42g</span><span class="retete-stat__label">proteine</span></div>
            <div class="retete-stat"><span class="retete-stat__value">22g</span><span class="retete-stat__label">grăsimi</span></div>
          </div>
          <div class="retete-card__footer">
            <div class="retete-card__time">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              20 min
            </div>
            <button class="retete-btn-add">+ Adaugă la plan</button>
          </div>
        </div>
      </div>

      <div class="retete-card">
        <div class="retete-card__thumb">
    <img src="images/toast-avocado.jpg" alt="Toast cu avocado">
</div>
        <div class="retete-card__body">
          <div class="retete-card__meta">
            <span class="retete-badge retete-badge--orange">Gustare</span>
            <span class="retete-badge retete-badge--green">Ușor</span>
          </div>
          <div class="retete-card__title">Toast cu avocado</div>
          <div class="retete-card__desc">Pâine integrală prăjită cu pastă de avocado, ou poșat și semințe de chia.</div>
          <div class="retete-card__stats">
            <div class="retete-stat"><span class="retete-stat__value">350</span><span class="retete-stat__label">kcal</span></div>
            <div class="retete-stat"><span class="retete-stat__value">14g</span><span class="retete-stat__label">proteine</span></div>
            <div class="retete-stat"><span class="retete-stat__value">20g</span><span class="retete-stat__label">grăsimi</span></div>
          </div>
          <div class="retete-card__footer">
            <div class="retete-card__time">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              8 min
            </div>
            <button class="retete-btn-add">+ Adaugă la plan</button>
          </div>
        </div>
      </div>

      <div class="retete-card">
        <div class="retete-card__thumb">
    <img src="images/wrap-pui.png" alt="Wrap cu pui">
</div>
        <div class="retete-card__body">
          <div class="retete-card__meta">
            <span class="retete-badge retete-badge--blue">Prânz</span>
            <span class="retete-badge retete-badge--green">Ușor</span>
          </div>
          <div class="retete-card__title">Wrap cu pui și legume</div>
          <div class="retete-card__desc">Tortilla integrală cu pui grătar, salată, roșii și sos de iaurt cu usturoi.</div>
          <div class="retete-card__stats">
            <div class="retete-stat"><span class="retete-stat__value">460</span><span class="retete-stat__label">kcal</span></div>
            <div class="retete-stat"><span class="retete-stat__value">38g</span><span class="retete-stat__label">proteine</span></div>
            <div class="retete-stat"><span class="retete-stat__value">16g</span><span class="retete-stat__label">grăsimi</span></div>
          </div>
          <div class="retete-card__footer">
            <div class="retete-card__time">
              <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              18 min
            </div>
            <button class="retete-btn-add">+ Adaugă la plan</button>
          </div>
        </div>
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