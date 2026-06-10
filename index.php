<?php
$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_COOKIE['lang']) ? $_COOKIE['lang'] : 'ro');
setcookie('lang', $lang, time() + 60*60*24*30, '/');
?>

<!DOCTYPE html>
<html lang="ro">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Planificator Meniu Săptămânal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>

  
  <header class="navbar" id="navbar">
    <div class="navbar__inner">

      <!-- Logo -->
      <a href="dashboard.php" class="navbar__logo" title="Deschide Dashboard">
        <div class="navbar__logo-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
            <circle cx="12" cy="12" r="3" fill="currentColor" stroke="none"/>
            <path d="M8.5 12a3.5 3.5 0 017 0"/>
          </svg>
        </div>
        <div class="navbar__logo-text">
          <span class="navbar__logo-title">Planificator Meniu</span>
          <span class="navbar__logo-sub">Săptămânal</span>
        </div>
      </a>

      <!-- Nav links -->
      <nav class="navbar__nav">
        <a href="#" class="navbar__link">Acasă</a>
        <a href="planificator.php" class="navbar__link">Planificator</a>
        <a href="#functionalitati" class="navbar__link">Funcționalități</a>
        <a href="#preturi" class="navbar__link">Prețuri</a>
        <a href="#despre" class="navbar__link">Despre</a>
        <a href="contact.php" class="navbar__link">Contact</a>
      </nav>

       <!-- Right actions -->
      <div class="navbar__actions">

        <!-- Dark mode toggle -->
        <button id="themeToggle" class="navbar__icon-btn" aria-label="Schimbă tema" title="Dark/Light mode">
          🌙
        </button>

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


        <a href="register.php" class="btn-navbar">Contul meu</a>
      </div>

      <!-- Hamburger -->
      <button class="navbar__hamburger" id="hamburger" aria-label="Meniu">
        <span></span><span></span><span></span>
      </button>
</div>
    

    <!-- Mobile nav -->
    <div class="navbar__mobile" id="mobile-nav">
      <a href="#" class="navbar__link">Acasă</a>
      <a href="#" class="navbar__link">Planificator</a>
      <a href="#functionalitati" class="navbar__link">Funcționalități</a>
      <a href="#preturi" class="navbar__link">Prețuri</a>
      <a href="#despre" class="navbar__link">Despre</a>
      <a href="contact.php" class="navbar__link">Contact</a>
      <a href="#" class="btn-navbar" style="margin-top:8px;text-align:center;border-radius:8px;padding:10px 18px;display:block;">Contul meu</a>
    </div>
  </header>

  <main>

    
    <section class="hero">
      <div class="hero__inner">

        <!-- Left: content -->
        <div class="hero__content">

          <div class="hero__badge">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="#f5a623"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            Aplicația #1 pentru planificarea meselor în Moldova
          </div>

          <h1 class="hero__heading">
            Planifică mesele tale
            <span class="hero__heading-accent">rapid și sănătos</span>
          </h1>

          <p class="hero__desc">
            Organizează meniul săptămânal, generează lista de
            cumpărături și urmărești valorile nutriționale — totul într-o
            singură aplicație.
          </p>

          <div class="hero__cta">
            <a href="register.php" class="btn-hero-primary">
              Creează cont gratuit
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
            <a href="informatii.php" class="btn-hero-secondary">
  Află mai mult
  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
    <polyline points="6 9 12 15 18 9"/>
  </svg>
</a>
          </div>

          <div class="hero__stats">
            <div class="hero__stat">
              <span class="hero__stat-number">12 mii</span>
              <span class="hero__stat-label">utilizatori activi</span>
            </div>
            <div class="hero__stat-divider"></div>
            <div class="hero__stat">
              <span class="hero__stat-number">500+</span>
              <span class="hero__stat-label">rețete sănătoase</span>
            </div>
            <div class="hero__stat-divider"></div>
            <div class="hero__stat">
              <span class="hero__stat-number">98%</span>
              <span class="hero__stat-label">satisfacție</span>
            </div>
          </div>
        </div>

        <!-- Right: image with floating cards -->
        <div class="hero__visual">
          <div class="hero__img-wrap">

            <img
              src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=700&q=85&fit=crop"
              alt="Bol sănătos cu legume colorate"
              class="hero__img"
            />

            <!-- Top-right floating card: 21/21 -->
            <div class="hero__card-top">
              <div class="hero__card-dot"></div>
              <div>
                <div class="hero__card-label">Săptămâna planificată</div>
                <div class="hero__card-value">21 / 21</div>
                <div class="hero__card-sub">mese planificate</div>
              </div>
            </div>

            <!-- Bottom-left floating card: meal info -->
            <div class="hero__card-bottom">
              <div class="hero__card-prantz">Astăzi: Prânz</div>
              <div class="hero__card-meal">Salată grecească</div>
              <div class="hero__card-meta">320 kcal · 18g proteină</div>
            </div>

          </div>
        </div>

      </div>
    </section>

    
    <section class="features" id="functionalitati">
      <div class="container">
        <div class="section-header">
          <div class="section-badge">Funcționalități</div>
          <h2 class="section-title">Tot ce ai nevoie pentru o<br>alimentație echilibrată</h2>
          <p class="section-desc">Descoperă instrumentele care îți simplifică planificarea meselor zilnice.</p>
        </div>

        <div class="features__grid">
          <div class="feature-card feature-card--highlight">
            <div class="feature-card__icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
              </svg>
            </div>
            <h3 class="feature-card__title">Planificator săptămânal</h3>
            <p class="feature-card__desc">Planifică toate mesele pentru 7 zile cu drag & drop. Micul dejun, prânz și cină — organizate perfect.</p>
          </div>

          <div class="feature-card">
            <div class="feature-card__icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>
              </svg>
            </div>
            <h3 class="feature-card__title">Listă de cumpărături</h3>
            <p class="feature-card__desc">Generează automat lista de cumpărături din meniu. Grupate pe categorii pentru o experiență mai ușoară.</p>
          </div>

          <div class="feature-card">
            <div class="feature-card__icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
              </svg>
            </div>
            <h3 class="feature-card__title">Valori nutriționale</h3>
            <p class="feature-card__desc">Urmărește caloriile, proteinele, carbohidrații și grăsimile pentru fiecare masă în parte.</p>
          </div>

          <div class="feature-card">
            <div class="feature-card__icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
              </svg>
            </div>
            <h3 class="feature-card__title">500+ rețete sănătoase</h3>
            <p class="feature-card__desc">Baza de date cu sute de rețete filtrate după preferințe, alergii și obiective nutriționale.</p>
          </div>
        </div>
      </div>
    </section>

    
    <section class="how-it-works">
      <div class="container">
        <div class="section-header">
          <div class="section-badge">Cum funcționează</div>
          <h2 class="section-title">3 pași simpli spre o<br>alimentație mai bună</h2>
        </div>
        <div class="steps">
          <div class="step">
            <span class="step__number">01</span>
            <h3 class="step__title">Creează contul</h3>
            <p class="step__desc">Înregistrare rapidă și gratuită. Configurezi preferințele alimentare și obiectivele nutriționale.</p>
          </div>
          <div class="step__arrow">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </div>
          <div class="step">
            <span class="step__number">02</span>
            <h3 class="step__title">Planifică meniul</h3>
            <p class="step__desc">Alege rețetele preferate sau lasă aplicația să sugereze un meniu complet pentru săptămână.</p>
          </div>
          <div class="step__arrow">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </div>
          <div class="step">
            <span class="step__number">03</span>
            <h3 class="step__title">Bucură-te de rezultate</h3>
            <p class="step__desc">Urmăreste progresul, ajustează rețetele și mănâncă sănătos în fiecare zi a săptămânii.</p>
          </div>
        </div>
      </div>
    </section>

    
    <section class="pricing" id="preturi">
      <div class="container">
        <div class="section-header">
          <div class="section-badge">Prețuri</div>
          <h2 class="section-title">Simplu și transparent</h2>
          <p class="section-desc">Alege planul potrivit pentru tine.</p>
        </div>

        <div class="pricing__grid">
          <div class="pricing-card">
            <div class="pricing-card__name">Gratuit</div>
            <div class="pricing-card__price">
              <span class="pricing-card__amount">0 lei</span>
              <span class="pricing-card__period">/ lună</span>
            </div>
            <ul class="pricing-card__features">
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Planificare 1 săptămână</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> 50 rețete disponibile</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Listă de cumpărături</li>
              <li class="disabled"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Valori nutriționale</li>
              <li class="disabled"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Suport prioritar</li>
            </ul>
            <a href="#" class="pricing-card__btn">Începe gratuit</a>
          </div>

          <div class="pricing-card pricing-card--featured">
            <div class="pricing-card__badge">Cel mai popular</div>
            <div class="pricing-card__name">Pro</div>
            <div class="pricing-card__price">
              <span class="pricing-card__amount">79 lei</span>
              <span class="pricing-card__period">/ lună</span>
            </div>
            <ul class="pricing-card__features">
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Planificare nelimitată</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> 500+ rețete disponibile</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Listă de cumpărături</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Valori nutriționale complete</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Suport prioritar</li>
            </ul>
            <a href="#" class="pricing-card__btn pricing-card__btn--primary">Alege Pro</a>
          </div>

          <div class="pricing-card">
            <div class="pricing-card__name">Familie</div>
            <div class="pricing-card__price">
              <span class="pricing-card__amount">129 lei</span>
              <span class="pricing-card__period">/ lună</span>
            </div>
            <ul class="pricing-card__features">
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Tot din Pro</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Până la 5 conturi</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Meniuri individuale</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Rapoarte nutriționale</li>
              <li><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Suport 24/7</li>
            </ul>
            <a href="#" class="pricing-card__btn">Alege Familie</a>
          </div>
        </div>
      </div>
    </section>

    
    <section class="testimonials">
      <div class="container">
        <div class="section-header">
          <div class="section-badge">Recenzii</div>
          <h2 class="section-title">Ce spun utilizatorii noștri</h2>
        </div>
        <div class="testimonials__grid">
          <div class="testimonial-card">
            <div class="testimonial-card__stars">★★★★★</div>
            <p class="testimonial-card__text">"Am economisit atât de mult timp cu această aplicație! Nu mai pierd ore întregi gândindu-mă ce să gătesc."</p>
            <div class="testimonial-card__author">
              <div class="testimonial-card__avatar">AM</div>
              <div>
                <div class="testimonial-card__name">Ana M.</div>
                <div class="testimonial-card__role">Utilizator Pro · Chișinău</div>
              </div>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="testimonial-card__stars">★★★★★</div>
            <p class="testimonial-card__text">"Lista de cumpărături generată automat este fantastică. Merg la piață cu un plan clar și nu mai cumpăr inutil."</p>
            <div class="testimonial-card__author">
              <div class="testimonial-card__avatar">RI</div>
              <div>
                <div class="testimonial-card__name">Radu I.</div>
                <div class="testimonial-card__role">Plan Familie · Bălți</div>
              </div>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="testimonial-card__stars">★★★★★</div>
            <p class="testimonial-card__text">"Urmărirea valorilor nutriționale m-a ajutat enorm. Am slăbit 5 kg în 2 luni mâncând sănătos și variat."</p>
            <div class="testimonial-card__author">
              <div class="testimonial-card__avatar">MP</div>
              <div>
                <div class="testimonial-card__name">Maria P.</div>
                <div class="testimonial-card__role">Utilizator Pro · Cahul</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

 
  <footer class="footer" id="contact">
    <div class="container">
      <div class="footer__top">

        <div class="footer__brand">
          <a href="#" class="navbar__logo" style="display:inline-flex;">
            <div class="navbar__logo-icon" style="background:#1f7d49;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                <circle cx="12" cy="12" r="3" fill="currentColor" stroke="none"/>
                <path d="M8.5 12a3.5 3.5 0 017 0"/>
              </svg>
            </div>
            <div class="navbar__logo-text">
              <span class="navbar__logo-title" style="color:#111;">Planificator Meniu</span>
              <span class="navbar__logo-sub" style="color:#888;">Săptămânal</span>
            </div>
          </a>
          <p class="footer__brand-desc">Organizează meniul săptămânal, generează lista de cumpărături și urmărești valorile nutriționale.</p>
          <div class="footer__social">
            <a href="#" class="footer__social-link" aria-label="Facebook">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
            </a>
            <a href="#" class="footer__social-link" aria-label="Instagram">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="#" class="footer__social-link" aria-label="TikTok">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.32 6.32 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.78 1.52V6.76a4.85 4.85 0 01-1.01-.07z"/></svg>
            </a>
          </div>
        </div>

        <div class="footer__links">
          <div class="footer__col">
            <h4 class="footer__col-title">Produse</h4>
            <ul>
              <li><a href="#">Planificator</a></li>
              <li><a href="#">Rețete</a></li>
              <li><a href="#">Listă cumpărături</a></li>
              <li><a href="#">Tracker nutrițional</a></li>
            </ul>
          </div>
          <div class="footer__col">
            <h4 class="footer__col-title">Companie</h4>
            <ul>
              <li><a href="#" id="despre">Despre noi</a></li>
              <li><a href="#">Blog</a></li>
              <li><a href="#">Cariere</a></li>
              <li><a href="#">Contact</a></li>
            </ul>
          </div>
          <div class="footer__col">
            <h4 class="footer__col-title">Legal</h4>
            <ul>
              <li><a href="#">Termeni și condiții</a></li>
              <li><a href="#">Politica de confidențialitate</a></li>
              <li><a href="#">Cookie-uri</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="footer__bottom">
        <p>&copy; 2026 Planificator Meniu Săptămânal. Toate drepturile rezervate.</p>
        <p>Realizat cu ❤️ în Moldova</p>
      </div>
    </div>
  </footer>

  <script src="js/script.js"></script>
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
</body>

</html>