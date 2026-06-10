<?php
session_start();

$isLogged = true;

$userName = $_SESSION['user_name'] ?? 'Utilizator';
$lang = $_SESSION['lang'] ?? 'ro';

$weekOffset = isset($_GET['week']) ? (int)$_GET['week'] : 0;

$monday = new DateTime('monday this week');
$monday->modify("{$weekOffset} weeks");

$sunday = clone $monday;
$sunday->modify('+6 days');

$luniRo = ['Ianuarie','Februarie','Martie','Aprilie','Mai','Iunie','Iulie','August','Septembrie','Octombrie','Noiembrie','Decembrie'];

$weekLabel = $monday->format('d') . ' - ' . $sunday->format('d') . ' ' . $luniRo[(int)$sunday->format('n')-1] . ' ' . $sunday->format('Y');

$prevWeek = $weekOffset - 1;
$nextWeek = $weekOffset + 1;

/* ── MENIU 1 ── */
$meniu = [
    [
        'zi' => 'Luni',
        'mic_dejun' => ['nume'=>'Terci de ovăz cu măr și scorțișoară','detalii'=>'80g ovăz, lapte, măr, scorțișoară','kcal'=>410,'p'=>16,'c'=>58,'g'=>12],
        'gustare1'  => ['nume'=>'Iaurt cu fructe','detalii'=>'iaurt grecesc și fructe de pădure','kcal'=>180,'p'=>12,'c'=>16,'g'=>7],
        'pranz'     => ['nume'=>'Curcan cu piure','detalii'=>'piept curcan, piure cartofi','kcal'=>560,'p'=>44,'c'=>46,'g'=>15],
        'gustare2'  => ['nume'=>'Banana și migdale','detalii'=>'banană și migdale','kcal'=>190,'p'=>4,'c'=>26,'g'=>8],
        'cina'      => ['nume'=>'Supă de legume','detalii'=>'legume mixte','kcal'=>310,'p'=>10,'c'=>40,'g'=>10],
    ],

  [
    'zi' => 'Marți',
    'mic_dejun' => ['nume'=>'Omletă cu brânză și legume','detalii'=>'3 ouă, 40g brânză slabă, ardei, roșii, 2 felii pâine integrală','kcal'=>430,'p'=>28,'c'=>26,'g'=>22],
    'gustare1'  => ['nume'=>'Pară și nuci','detalii'=>'1 pară mare, 20g nuci','kcal'=>220,'p'=>4,'c'=>24,'g'=>12],
    'pranz'     => ['nume'=>'Tocăniță de vită cu orez','detalii'=>'170g carne vită slabă, 120g orez, legume','kcal'=>610,'p'=>42,'c'=>54,'g'=>18],
    'gustare2'  => ['nume'=>'Chefir și biscuiți integrali','detalii'=>'250ml chefir, 3 biscuiți integrali','kcal'=>180,'p'=>10,'c'=>22,'g'=>5],
    'cina'      => ['nume'=>'Salată cu ton și ou','detalii'=>'Ton în suc propriu, ou fiert, salată verde, castraveți, porumb','kcal'=>350,'p'=>30,'c'=>14,'g'=>16],
],

   [
    'zi' => 'Miercuri',
    'mic_dejun' => ['nume'=>'Iaurt cu granola și banană','detalii'=>'200g iaurt grecesc, 40g granola, 1 banană','kcal'=>420,'p'=>18,'c'=>56,'g'=>12],
    'gustare1'  => ['nume'=>'Măr și brânză cottage','detalii'=>'1 măr, 100g brânză cottage','kcal'=>170,'p'=>13,'c'=>18,'g'=>4],
    'pranz'     => ['nume'=>'Ciorbă rădăuțeană cu pâine integrală','detalii'=>'Porție mare ciorbă cu carne de pui și legume','kcal'=>480,'p'=>34,'c'=>34,'g'=>18],
    'gustare2'  => ['nume'=>'Morcovi cu hummus','detalii'=>'150g morcovi cruzi, 70g hummus','kcal'=>190,'p'=>6,'c'=>18,'g'=>10],
    'cina'      => ['nume'=>'Pește alb cu broccoli','detalii'=>'180g șalău la cuptor, broccoli și lămâie','kcal'=>340,'p'=>38,'c'=>12,'g'=>12],
],

   [
    'zi' => 'Joi',
    'mic_dejun' => ['nume'=>'Clătite integrale cu iaurt și fructe','detalii'=>'3 clătite integrale, iaurt și fructe proaspete','kcal'=>440,'p'=>18,'c'=>60,'g'=>14],
    'gustare1'  => ['nume'=>'Kiwi și migdale','detalii'=>'2 kiwi, 15g migdale','kcal'=>160,'p'=>4,'c'=>18,'g'=>8],
    'pranz'     => ['nume'=>'Pulpe de pui la cuptor cu cartofi','detalii'=>'180g pui, 220g cartofi copți, salată','kcal'=>620,'p'=>40,'c'=>52,'g'=>24],
    'gustare2'  => ['nume'=>'Iaurt natural','detalii'=>'150g iaurt natural 2%','kcal'=>110,'p'=>8,'c'=>8,'g'=>4],
    'cina'      => ['nume'=>'Legume la grătar cu brânză feta','detalii'=>'Dovlecel, vinete, ardei și 50g feta','kcal'=>320,'p'=>12,'c'=>18,'g'=>18],
],

    [
    'zi' => 'Vineri',
    'mic_dejun' => ['nume'=>'Toast cu avocado și ou','detalii'=>'2 felii pâine integrală, avocado, 2 ouă','kcal'=>450,'p'=>20,'c'=>34,'g'=>24],
    'gustare1'  => ['nume'=>'Portocală și semințe','detalii'=>'1 portocală mare, 15g semințe floarea-soarelui','kcal'=>170,'p'=>4,'c'=>20,'g'=>8],
    'pranz'     => ['nume'=>'Paste integrale cu pui și legume','detalii'=>'150g paste integrale, 150g pui, legume','kcal'=>590,'p'=>40,'c'=>58,'g'=>16],
    'gustare2'  => ['nume'=>'Smoothie de fructe','detalii'=>'Banană, căpșuni, lapte','kcal'=>190,'p'=>6,'c'=>34,'g'=>3],
    'cina'      => ['nume'=>'Supă cremă de broccoli','detalii'=>'Broccoli, cartof, ceapă, semințe de dovleac','kcal'=>290,'p'=>10,'c'=>28,'g'=>12],
],

    [
    'zi' => 'Sâmbătă',
    'mic_dejun' => ['nume'=>'Ouă ochiuri cu legume și pâine integrală','detalii'=>'3 ouă, roșii, castraveți, 2 felii pâine integrală','kcal'=>430,'p'=>24,'c'=>26,'g'=>22],
    'gustare1'  => ['nume'=>'Fructe de sezon','detalii'=>'200g fructe proaspete asortate','kcal'=>140,'p'=>2,'c'=>32,'g'=>1],
    'pranz'     => ['nume'=>'Sarmale cu mămăligă','detalii'=>'4 sarmale de casă, 150g mămăligă, smântână','kcal'=>650,'p'=>34,'c'=>54,'g'=>30],
    'gustare2'  => ['nume'=>'Iaurt și nuci','detalii'=>'150g iaurt, 15g nuci','kcal'=>180,'p'=>10,'c'=>10,'g'=>10],
    'cina'      => ['nume'=>'Salată cu pui și legume','detalii'=>'150g pui, salată verde, castraveți, roșii','kcal'=>320,'p'=>30,'c'=>12,'g'=>14],
],

    [
    'zi' => 'Duminică',
    'mic_dejun' => ['nume'=>'Budincă de chia cu fructe','detalii'=>'30g semințe chia, lapte, fructe de pădure','kcal'=>390,'p'=>14,'c'=>38,'g'=>18],
    'gustare1'  => ['nume'=>'Măr și unt de arahide','detalii'=>'1 măr, 1 lingură unt de arahide','kcal'=>200,'p'=>4,'c'=>24,'g'=>10],
    'pranz'     => ['nume'=>'Friptură de porc slabă cu legume','detalii'=>'180g mușchi de porc, legume la cuptor','kcal'=>620,'p'=>42,'c'=>34,'g'=>28],
    'gustare2'  => ['nume'=>'Chefir și banană','detalii'=>'250ml chefir, 1 banană','kcal'=>210,'p'=>9,'c'=>30,'g'=>4],
    'cina'      => ['nume'=>'Salată de quinoa cu feta','detalii'=>'100g quinoa, roșii, castraveți, 40g feta','kcal'=>370,'p'=>14,'c'=>38,'g'=>16],
],
];

foreach($meniu as &$zi) {
    $zi['total'] = $zi['mic_dejun']['kcal'] + $zi['gustare1']['kcal'] + $zi['pranz']['kcal'] + $zi['gustare2']['kcal'] + $zi['cina']['kcal'];
    $zi['total_p'] = $zi['mic_dejun']['p'] + $zi['gustare1']['p'] + $zi['pranz']['p'] + $zi['gustare2']['p'] + $zi['cina']['p'];
    $zi['total_c'] = $zi['mic_dejun']['c'] + $zi['gustare1']['c'] + $zi['pranz']['c'] + $zi['gustare2']['c'] + $zi['cina']['c'];
    $zi['total_g'] = $zi['mic_dejun']['g'] + $zi['gustare1']['g'] + $zi['pranz']['g'] + $zi['gustare2']['g'] + $zi['cina']['g'];
}
unset($zi);

$totalSaptamana  = array_sum(array_column($meniu, 'total'));
$totalP = array_sum(array_column($meniu, 'total_p'));
$totalC = array_sum(array_column($meniu, 'total_c'));
$totalG = array_sum(array_column($meniu, 'total_g'));
$mediaZilnica = round($totalSaptamana / 7);

// ── EXEMPLU GUEST (3 zile, fără detalii extinse) ──
$exemplu = array_slice($meniu, 0, 3);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planificator Meniu Săptămânal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/planificare.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="navbar__inner">
        <a href="meniurile-mele.php" class="navbar__logo">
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
        <nav class="navbar__nav">
            <a href="index.php" class="navbar__link">Acasă</a>
            <a href="planificator.php" class="navbar__link navbar__link--active">Planificator</a>
            <a href="index.php#functionalitati" class="navbar__link">Funcționalități</a>
            <a href="index.php#preturi" class="navbar__link">Prețuri</a>
            <a href="contact.php" class="navbar__link">Contact</a>
        </nav>
        <div class="navbar__actions">
            <button id="themeToggle" class="btn-icon" aria-label="Comută tema">🌙</button>
            <div class="lang-dropdown">
                <button class="lang-btn">🌐 <?= strtoupper($lang) ?> ▾</button>
                <div class="lang-menu">
                    <a href="?lang=ro">🇷🇴 Română</a>
                    <a href="?lang=en">🇬🇧 English</a>
                    <a href="?lang=ru">🇷🇺 Русский</a>
                </div>
            </div>
            <a href="register.php" class="btn btn-primary btn-lg">Contul meu</a>
        </div>
    </div>
</header>

<div class="planificare-wrap">

<?php if(!$isLogged): ?>
<!-- ═══════════════════════════════════════
     VIZITATOR NEAUTENTIFICAT
════════════════════════════════════════ -->

    <!-- HERO BANNER -->
    <div class="plan-guest-hero">
        <div class="plan-guest-hero__content">
            <span class="plan-guest-badge">📋 Previzualizare gratuită</span>
            <h1>Meniu săptămânal echilibrat</h1>
            <p>Descoperă cum arată un plan alimentar complet — mic dejun, gustări, prânz și cină pentru fiecare zi. Autentifică-te pentru a-ți crea și salva propriul meniu personalizat.</p>
            <div class="plan-guest-hero__btns">
                <a href="register.php" class="plan-btn plan-btn-primary">✨ Creează cont gratuit</a>
                <a href="login.php" class="plan-btn plan-btn-outline">Autentificare</a>
            </div>
        </div>
        <div class="plan-guest-hero__stats">
            <div class="plan-stat-box">
                <span class="plan-stat-num">~1800</span>
                <span class="plan-stat-lbl">kcal/zi recomandate</span>
            </div>
            <div class="plan-stat-box">
                <span class="plan-stat-num">5</span>
                <span class="plan-stat-lbl">mese pe zi</span>
            </div>
            <div class="plan-stat-box">
                <span class="plan-stat-num">7</span>
                <span class="plan-stat-lbl">zile planificate</span>
            </div>
        </div>
    </div>

    <!-- LEGENDĂ -->
    <div class="plan-legend">
        <span class="legend-item"><span class="legend-dot dot-md"></span> Mic dejun</span>
        <span class="legend-item"><span class="legend-dot dot-g1"></span> Gustare 1</span>
        <span class="legend-item"><span class="legend-dot dot-pr"></span> Prânz</span>
        <span class="legend-item"><span class="legend-dot dot-g2"></span> Gustare 2</span>
        <span class="legend-item"><span class="legend-dot dot-cn"></span> Cină</span>
        <span class="legend-spacer"></span>
        <span class="plan-legend-note">🔒 Afișăm 3 din 7 zile — autentifică-te pentru meniul complet</span>
    </div>

    <!-- TABEL EXEMPLU -->
    <div class="plan-card">
        <table class="plan-table">
            <thead>
                <tr>
                    <th class="th-zi">Zi</th>
                    <th>🌅 Mic dejun</th>
                    <th>🍎 Gustare 1</th>
                    <th>☀️ Prânz</th>
                    <th>🍊 Gustare 2</th>
                    <th>🌙 Cină</th>
                    <th class="th-total">Total</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($exemplu as $zi): ?>
                <tr>
                    <td class="td-day"><?= $zi['zi'] ?></td>
                    <?php foreach(['mic_dejun','gustare1','pranz','gustare2','cina'] as $masa): ?>
                    <td class="td-masa">
                        <span class="meal-name"><?= $zi[$masa]['nume'] ?></span>
                        <span class="meal-details"><?= $zi[$masa]['detalii'] ?></span>
                        <div class="meal-macros">
                            <span class="macro macro-kcal"><?= $zi[$masa]['kcal'] ?> kcal</span>
                            <span class="macro macro-p">P <?= $zi[$masa]['p'] ?>g</span>
                            <span class="macro macro-c">C <?= $zi[$masa]['c'] ?>g</span>
                            <span class="macro macro-g">G <?= $zi[$masa]['g'] ?>g</span>
                        </div>
                    </td>
                    <?php endforeach; ?>
                    <td class="td-zi-total">
                        <span class="zi-kcal"><?= $zi['total'] ?></span>
                        <span class="zi-kcal-label">kcal/zi</span>
                    </td>
                </tr>
            <?php endforeach; ?>

            <!-- RÂNDURI BLOCATE -->
            <?php for($i = 0; $i < 4; $i++): ?>
            <tr class="tr-locked">
                <td class="td-day"><?= ['Joi','Vineri','Sâmbătă','Duminică'][$i] ?></td>
                <?php for($j = 0; $j < 5; $j++): ?>
                <td class="td-masa">
                    <div class="locked-cell">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <span>Disponibil după autentificare</span>
                    </div>
                </td>
                <?php endfor; ?>
                <td class="td-zi-total"><span class="zi-kcal locked-kcal">—</span></td>
            </tr>
            <?php endfor; ?>
            </tbody>
        </table>

        <div class="plan-total plan-total--guest">
            <span class="plan-total-label">🔒 Autentifică-te pentru a vedea meniul complet de 7 zile</span>
            <div class="plan-total-guest-btns">
                <a href="login.php" class="plan-btn plan-btn-primary">Autentificare</a>
                <a href="register.php" class="plan-btn plan-btn-outline">Înregistrare gratuită</a>
            </div>
        </div>
    </div>

<?php else: ?>
<!-- ═══════════════════════════════════════
     UTILIZATOR AUTENTIFICAT
════════════════════════════════════════ -->

    <!-- HEADER -->
    <div class="plan-header">
        <div class="plan-header__left">
            <h1><span class="icon">🌿</span>
            <a class="active" href="meniurile-mele.php">Meniurile mele</a></h1>
            <span class="plan-welcome">Bună, <strong><?= htmlspecialchars($userName) ?></strong>! Meniul tău pentru săptămâna:</span>
        </div>
        <div class="week-nav">
            <a href="?week=<?= $prevWeek ?>">&#8249;</a>
            <span><?= $weekLabel ?></span>
            <a href="?week=<?= $nextWeek ?>">&#8250;</a>
        </div>
        <a href="#" class="plan-btn plan-btn-outline">+ Adaugă masă</a>
        <button class="plan-btn plan-btn-primary">💾 Salvează planul</button>
    </div>

    <!-- SUMAR SĂPTĂMÂNAL -->
    <div class="plan-summary">
        <div class="summary-card summary-kcal">
            <span class="summary-icon">🔥</span>
            <div>
                <span class="summary-val"><?= number_format($totalSaptamana,0,',',' ') ?></span>
                <span class="summary-lbl">kcal total săptămână</span>
            </div>
        </div>
        <div class="summary-card summary-avg">
            <span class="summary-icon">📊</span>
            <div>
                <span class="summary-val"><?= $mediaZilnica ?></span>
                <span class="summary-lbl">kcal medie / zi</span>
            </div>
        </div>
        <div class="summary-card summary-p">
            <span class="summary-icon">💪</span>
            <div>
                <span class="summary-val"><?= $totalP ?>g</span>
                <span class="summary-lbl">proteine / săptămână</span>
            </div>
        </div>
        <div class="summary-card summary-c">
            <span class="summary-icon">⚡</span>
            <div>
                <span class="summary-val"><?= $totalC ?>g</span>
                <span class="summary-lbl">carbohidrați / săptămână</span>
            </div>
        </div>
        <div class="summary-card summary-g">
            <span class="summary-icon">🥑</span>
            <div>
                <span class="summary-val"><?= $totalG ?>g</span>
                <span class="summary-lbl">grăsimi / săptămână</span>
            </div>
        </div>
    </div>

    <!-- LEGENDĂ -->
    <div class="plan-legend">
        <span class="legend-item"><span class="legend-dot dot-md"></span> Mic dejun</span>
        <span class="legend-item"><span class="legend-dot dot-g1"></span> Gustare 1</span>
        <span class="legend-item"><span class="legend-dot dot-pr"></span> Prânz</span>
        <span class="legend-item"><span class="legend-dot dot-g2"></span> Gustare 2</span>
        <span class="legend-item"><span class="legend-dot dot-cn"></span> Cină</span>
    </div>

    <!-- TABEL COMPLET -->
    <div class="plan-card">
        <table class="plan-table">
            <thead>
                <tr>
                    <th class="th-zi">Zi</th>
                    <th class="th-masa">🌅 Mic dejun</th>
                    <th class="th-gust">🍎 Gustare 1</th>
                    <th class="th-masa">☀️ Prânz</th>
                    <th class="th-gust">🍊 Gustare 2</th>
                    <th class="th-masa">🌙 Cină</th>
                    <th class="th-total">Total zi</th>
                    <th class="col-actions"></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($meniu as $zi): ?>
                <tr>
                    <td class="td-day">
                        <?= $zi['zi'] ?>
                        <div class="td-day-macros">
                            <span><?= $zi['total_p'] ?>g P</span>
                            <span><?= $zi['total_c'] ?>g C</span>
                            <span><?= $zi['total_g'] ?>g G</span>
                        </div>
                    </td>
                    <?php foreach(['mic_dejun','gustare1','pranz','gustare2','cina'] as $masa): ?>
                    <td class="td-masa">
                        <span class="meal-name"><?= $zi[$masa]['nume'] ?></span>
                        <span class="meal-details"><?= $zi[$masa]['detalii'] ?></span>
                        <div class="meal-macros">
                            <span class="macro macro-kcal"><?= $zi[$masa]['kcal'] ?> kcal</span>
                            <span class="macro macro-p">P <?= $zi[$masa]['p'] ?>g</span>
                            <span class="macro macro-c">C <?= $zi[$masa]['c'] ?>g</span>
                            <span class="macro macro-g">G <?= $zi[$masa]['g'] ?>g</span>
                        </div>
                    </td>
                    <?php endforeach; ?>
                    <td class="td-zi-total">
                        <span class="zi-kcal"><?= $zi['total'] ?></span>
                        <span class="zi-kcal-label">kcal</span>
                    </td>
                    <td class="td-actions">
                        <button class="action-btn" title="Editează">✏️</button>
                        <button class="action-btn delete" title="Șterge">🗑️</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="plan-total">
            <div class="plan-total-info">
                <span class="plan-total-label">🔥 Calorii totale săptămână</span>
                <span class="plan-total-sub">
                    Media zilnică: <strong><?= $mediaZilnica ?> kcal/zi</strong>
                    &nbsp;·&nbsp; P: <?= $totalP ?>g &nbsp;·&nbsp; C: <?= $totalC ?>g &nbsp;·&nbsp; G: <?= $totalG ?>g
                </span>
            </div>
            <span class="plan-total-value"><?= number_format($totalSaptamana,0,',',' ') ?> kcal</span>
        </div>
    </div>

<?php endif; ?>
</div>

<footer class="footer">
    <div class="container">
        <div class="footer__bottom">
            <p>&copy; 2026 Planificator Meniu Săptămânal. Toate drepturile rezervate.</p>
            <p>Realizat cu ❤️ în Moldova</p>
        </div>
    </div>
</footer>

<script>
const themeBtn = document.getElementById('themeToggle');
if(localStorage.getItem('theme') === 'dark'){
    document.body.classList.add('dark-mode');
    if(themeBtn) themeBtn.innerHTML = '☀️';
}
if(themeBtn){
    themeBtn.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
        themeBtn.innerHTML = document.body.classList.contains('dark-mode') ? '☀️' : '🌙';
    });
}
</script>
<script src="js/translations.js"></script>
<script src="js/i18n.js"></script>
</body>
</html>