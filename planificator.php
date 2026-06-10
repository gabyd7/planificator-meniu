<?php
session_start();

$isLogged = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? 'Utilizator';
$lang = $_SESSION['lang'] ?? 'ro';

if(isset($_GET['lang'])){
    $_SESSION['lang'] = $_GET['lang'];
    $lang = $_GET['lang'];
}

$weekOffset = isset($_GET['week']) ? (int)$_GET['week'] : 0;
$monday = new DateTime('monday this week');
$monday->modify("{$weekOffset} weeks");
$sunday = clone $monday;
$sunday->modify('+6 days');
$luniRo = ['Ianuarie','Februarie','Martie','Aprilie','Mai','Iunie','Iulie','August','Septembrie','Octombrie','Noiembrie','Decembrie'];
$weekLabel = $monday->format('d') . ' - ' . $sunday->format('d') . ' ' . $luniRo[(int)$sunday->format('n')-1] . ' ' . $sunday->format('Y');
$prevWeek = $weekOffset - 1;
$nextWeek = $weekOffset + 1;

// ── MENIU COMPLET ──
$meniu = [
    [
        'zi' => 'Luni',
        'mic_dejun' => ['nume'=>'Omletă cu spanac și roșii','detalii'=>'3 ouă, 50g spanac proaspăt, 2 roșii cherry, 1 felie pâine integrală, 1 linguriță ulei de măsline','kcal'=>380,'p'=>24,'c'=>28,'g'=>16],
        'gustare1'  => ['nume'=>'Iaurt grecesc cu miere și migdale','detalii'=>'150g iaurt grecesc 2%, 1 linguriță miere, 10 migdale crude','kcal'=>210,'p'=>12,'c'=>18,'g'=>9],
        'pranz'     => ['nume'=>'Piept de pui la grătar cu orez brun','detalii'=>'180g piept pui, 100g orez brun fiert, salată de castraveți cu mărar și lămâie','kcal'=>520,'p'=>42,'c'=>48,'g'=>8],
        'gustare2'  => ['nume'=>'Măr cu unt de arahide','detalii'=>'1 măr mediu (180g), 1 lingură unt de arahide natural, fără zahăr adăugat','kcal'=>195,'p'=>4,'c'=>28,'g'=>8],
        'cina'      => ['nume'=>'Supă cremă de dovleac','detalii'=>'300g dovleac, morcov, ceapă, 50ml smântână 12%, semințe de dovleac, 1 felie pâine prăjită','kcal'=>290,'p'=>8,'c'=>32,'g'=>12],
    ],
    [
        'zi' => 'Marți',
        'mic_dejun' => ['nume'=>'Ovăz cu banană și fructe de pădure','detalii'=>'80g fulgi ovăz, 200ml lapte semi, 1 banană, 50g afine, 1 lingură semințe chia','kcal'=>420,'p'=>14,'c'=>68,'g'=>9],
        'gustare1'  => ['nume'=>'Smoothie verde energizant','detalii'=>'1 mână spanac baby, 1 măr verde, ½ castraveți, suc de ½ lămâie, ghimbir, 200ml apă','kcal'=>120,'p'=>3,'c'=>24,'g'=>1],
        'pranz'     => ['nume'=>'Paste integrale cu ton și roșii','detalii'=>'150g paste integrale, 120g ton în apă, 200g roșii proaspete, usturoi, busuioc, 20g parmezan','kcal'=>580,'p'=>38,'c'=>62,'g'=>12],
        'gustare2'  => ['nume'=>'Mix de nuci și stafide','detalii'=>'20g nuci, 10g migdale, 15g stafide aurii, 10g caju nesărat','kcal'=>230,'p'=>6,'c'=>18,'g'=>16],
        'cina'      => ['nume'=>'Somon la cuptor cu legume colorate','detalii'=>'160g file somon atlantic, broccoli, morcov, ardei roșu, ulei de măsline, lămâie, cimbru','kcal'=>420,'p'=>36,'c'=>14,'g'=>22],
    ],
    [
        'zi' => 'Miercuri',
        'mic_dejun' => ['nume'=>'Toast cu avocado și ou poșat','detalii'=>'2 felii pâine integrală prăjită, ½ avocado, 2 ouă poșate, roșii cherry, fulgi chili, sare roz','kcal'=>450,'p'=>20,'c'=>34,'g'=>24],
        'gustare1'  => ['nume'=>'Portocală cu brânză cottage','detalii'=>'1 portocală mare (200g), 100g brânză cottage 2% grăsime','kcal'=>170,'p'=>14,'c'=>20,'g'=>2],
        'pranz'     => ['nume'=>'Ciorbă de legume cu pui','detalii'=>'150g pui, cartofi, morcov, țelină, pătrunjel verde, roșii, ceapă, 2 linguri smântână, leuștean','kcal'=>390,'p'=>32,'c'=>30,'g'=>10],
        'gustare2'  => ['nume'=>'Bețe de legume cu hummus','detalii'=>'Morcov, țelină, ardei galben tăiate bețe, 80g hummus de casă cu tahini și lămâie','kcal'=>175,'p'=>7,'c'=>20,'g'=>7],
        'cina'      => ['nume'=>'Salată Niçoise cu ton','detalii'=>'Salată verde, 100g ton, 2 ouă fierte, roșii, 10 măsline, fasole verde, dressing lămâie-muștar','kcal'=>340,'p'=>28,'c'=>16,'g'=>16],
    ],
    [
        'zi' => 'Joi',
        'mic_dejun' => ['nume'=>'Pancakes proteice cu căpșuni','detalii'=>'2 ouă, 80g fulgi ovăz măcinați, 1 banană coaptă, 150g căpșuni proaspete, 1 lingură sirop arțar','kcal'=>410,'p'=>18,'c'=>58,'g'=>10],
        'gustare1'  => ['nume'=>'Iaurt cu granola de casă','detalii'=>'150g iaurt natural, 30g granola cu semințe și nuci, 1 linguriță miere de salcâm','kcal'=>240,'p'=>10,'c'=>34,'g'=>7],
        'pranz'     => ['nume'=>'Orez cu tofu și legume la tigaie','detalii'=>'120g orez brun, 150g tofu ferm, ardei roșu, ciuperci, broccoli, sos soia, ghimbir, usturoi','kcal'=>490,'p'=>24,'c'=>56,'g'=>14],
        'gustare2'  => ['nume'=>'Pară cu ciocolată neagră','detalii'=>'1 pară medie coaptă (180g), 20g ciocolată neagră 70% cacao','kcal'=>185,'p'=>2,'c'=>30,'g'=>7],
        'cina'      => ['nume'=>'Pui la tavă cu cartofi dulci','detalii'=>'170g pulpă pui dezosată, 200g cartofi dulci, rozmarin, usturoi, 1 linguriță ulei de măsline, salată verde','kcal'=>460,'p'=>36,'c'=>40,'g'=>14],
    ],
    [
        'zi' => 'Vineri',
        'mic_dejun' => ['nume'=>'Iaurt cu semințe și fructe tropicale','detalii'=>'200g iaurt grecesc, 1 lingură semințe in, semințe susan, 80g mango, 1 kiwi, cocos ras','kcal'=>320,'p'=>16,'c'=>36,'g'=>10],
        'gustare1'  => ['nume'=>'Ouă fierte cu crackere integrale','detalii'=>'2 ouă fierte tari, 4 crackere integrale cu semințe, sare roz himalayan','kcal'=>210,'p'=>14,'c'=>16,'g'=>8],
        'pranz'     => ['nume'=>'Burger de casă cu salată verde','detalii'=>'150g carne vită 90% slabă, chiflă integrală, salată verde, roșie, ceapă roșie, muștar Dijon, 30g cheddar','kcal'=>560,'p'=>38,'c'=>42,'g'=>22],
        'gustare2'  => ['nume'=>'Smoothie bowl cu banană și cocos','detalii'=>'1 banană congelată, 100g mango, 50ml lapte cocos, topping: 20g granola, cocos ras, fructe de pădure','kcal'=>280,'p'=>5,'c'=>52,'g'=>8],
        'cina'      => ['nume'=>'Cod la cuptor cu quinoa și rucola','detalii'=>'180g file cod atlantic, 80g quinoa albă fiartă, salată rucola, lămâie, ulei măsline extravirgin','kcal'=>380,'p'=>40,'c'=>32,'g'=>9],
    ],
    [
        'zi' => 'Sâmbătă',
        'mic_dejun' => ['nume'=>'Brunch: Ouă benedictine','detalii'=>'2 ouă poșate, 2 felii sunculiță afumată, pâine prăjită, sos hollandaise ușor, rucola proaspătă','kcal'=>520,'p'=>26,'c'=>28,'g'=>28],
        'gustare1'  => ['nume'=>'Fructe de sezon proaspete','detalii'=>'200g pepene roșu, 1 nectarină, 80g struguri albi, mentă proaspătă','kcal'=>150,'p'=>2,'c'=>34,'g'=>1],
        'pranz'     => ['nume'=>'Risotto cu ciuperci și parmezan','detalii'=>'120g orez arborio, 200g ciuperci mixte, 40g parmezan, 50ml vin alb sec, bulion legume, ceapă, usturoi','kcal'=>540,'p'=>18,'c'=>72,'g'=>16],
        'gustare2'  => ['nume'=>'Bruschette cu roșii și busuioc','detalii'=>'2 felii pâine de casă prăjită, roșii maturizate, busuioc proaspăt, usturoi, ulei măsline extravirgin','kcal'=>220,'p'=>6,'c'=>30,'g'=>8],
        'cina'      => ['nume'=>'Friptură de vită cu piure de mazăre','detalii'=>'160g mușchi de vită mediu, 200g mazăre verde fiartă, mentă, 1 linguriță unt, salată de sezon','kcal'=>480,'p'=>42,'c'=>28,'g'=>18],
    ],
    [
        'zi' => 'Duminică',
        'mic_dejun' => ['nume'=>'Clătite cu ricotta și zmeură','detalii'=>'3 clătite subțiri, 100g ricotta proaspătă, 80g zmeură, scorțișoară, 1 lingură miere, mentă','kcal'=>480,'p'=>18,'c'=>56,'g'=>16],
        'gustare1'  => ['nume'=>'Lapte de migdale cu curmale','detalii'=>'250ml lapte de migdale neîndulcit, 3 curmale Medjool, 1 praf scorțișoară','kcal'=>200,'p'=>3,'c'=>38,'g'=>5],
        'pranz'     => ['nume'=>'Tocăniță de pui cu mămăligă','detalii'=>'200g pui, roșii, ardei gras, ceapă, usturoi, 2 linguri smântână, 150g mămăligă, 30g brânză de oaie','kcal'=>620,'p'=>44,'c'=>52,'g'=>20],
        'gustare2'  => ['nume'=>'Compot de mere cu scorțișoară','detalii'=>'2 mere ionatan, 500ml apă, 1 baton scorțișoară, coajă de lămâie, 1 linguriță zahăr brun','kcal'=>140,'p'=>0,'c'=>34,'g'=>0],
        'cina'      => ['nume'=>'Salată de quinoa cu legume coapte','detalii'=>'100g quinoa tricoloră, vinete coapte, ardei copt, roșii uscate în ulei, 40g feta, dressing tahini-lămâie','kcal'=>420,'p'=>18,'c'=>48,'g'=>16],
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
        <a href="dashboard.php" class="navbar__logo">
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
            <h1><span class="icon">🌿</span> Planificare Meniu</h1>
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