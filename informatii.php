<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Întrebări Frecvente</title>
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


<section class="faq-hero">

    <div class="faq-hero-content">

        <span class="faq-badge">
            Întrebări Frecvente
        </span>

        <h1>
            Tot ce trebuie să știi despre Planificatorul de Meniu Săptămânal
        </h1>

        <p>
            Găsește rapid răspunsurile la cele mai comune întrebări despre
            funcționalități, abonamente și beneficiile versiunii PRO.
        </p>

    </div>

</section>

<section class="faq-section">

    <div class="faq-container">

        <div class="faq-item">
            <button class="faq-question">
                Ce este Planificatorul de Meniu Săptămânal?
            </button>

            <div class="faq-answer">
                <p>
                    Este o platformă care te ajută să organizezi mesele pentru întreaga săptămână,
                    să economisești timp și să generezi automat liste de cumpărături.
                </p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Pot utiliza platforma gratuit?
            </button>

            <div class="faq-answer">
                <p>
                    Da. Versiunea gratuită oferă acces la funcțiile de bază pentru
                    planificarea meniurilor și gestionarea rețetelor.
                </p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Ce beneficii oferă versiunea PRO?
            </button>

            <div class="faq-answer">
                <p>
                    Versiunea PRO oferă meniuri personalizate, recomandări bazate pe preferințe,
                    liste inteligente de cumpărături, export PDF și acces la sute de rețete exclusive.
                </p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Cum mă ajută lista de cumpărături automată?
            </button>

            <div class="faq-answer">
                <p>
                    Platforma analizează meniul săptămânal și generează automat toate ingredientele
                    necesare, grupate și organizate pentru cumpărături rapide.
                </p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Pot modifica meniurile generate?
            </button>

            <div class="faq-answer">
                <p>
                    Desigur. Poți schimba orice masă, ingredient sau rețetă și poți salva
                    propriile combinații pentru utilizări viitoare.
                </p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Există rețete pentru diete speciale?
            </button>

            <div class="faq-answer">
                <p>
                    Da. Platforma include rețete vegetariene, vegane, low-carb,
                    bogate în proteine și multe alte categorii.
                </p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Pot folosi platforma de pe telefon?
            </button>

            <div class="faq-answer">
                <p>
                    Da. Site-ul este complet responsive și poate fi utilizat de pe telefon,
                    tabletă sau calculator.
                </p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Merită să cumpăr versiunea PRO?
            </button>

            <div class="faq-answer">
                <p>
                    Dacă îți dorești meniuri personalizate, mai multe rețete, planificare avansată
                    și economisirea timpului în fiecare săptămână, versiunea PRO este alegerea ideală.
                </p>
            </div>
        </div>

    </div>
</section>


<script>
document.querySelectorAll('.faq-question').forEach(button => {

    button.addEventListener('click', () => {

        const answer = button.nextElementSibling;

        answer.classList.toggle('active');

    });

});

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

</script>
<script src="js/translations.js"></script>
<script src="js/i18n.js"></script>
</body>
</html>