document.addEventListener("DOMContentLoaded", function(){

    const langBtn = document.getElementById("langBtn");
    const langMenu = document.getElementById("langMenu");

    if(!langBtn || !langMenu) return;

    langBtn.addEventListener("click", function(e){

        e.preventDefault();
        e.stopPropagation();

        langMenu.classList.toggle("show");

    });

    document.addEventListener("click", function(){

        langMenu.classList.remove("show");

    });

    langMenu.addEventListener("click", function(e){

        e.stopPropagation();

    });

});

// ═══════════════════════════════════════════════════
//  js/translations.js
//  Dicționar complet pentru toate paginile site-ului
// ═══════════════════════════════════════════════════

const translations = {

  ro: {
    // ── NAVBAR ──────────────────────────────────────
    nav_home:          "Acasă",
    nav_planner:       "Planificator",
    nav_features:      "Funcționalități",
    nav_prices:        "Prețuri",
    nav_about:         "Despre",
    nav_contact:       "Contact",
    nav_my_account:    "Contul meu",

    // ── HERO (index.php) ─────────────────────────────
    hero_badge:        "Aplicația #1 pentru planificarea meselor în Moldova",
    hero_title:        "Planifică mesele tale",
    hero_title2:       "rapid și sănătos",
    hero_desc:         "Organizează meniul săptămânal, generează lista de cumpărături și urmărești valorile nutriționale — totul într-o singură aplicație.",
    hero_btn_register: "Creează cont gratuit",
    hero_btn_more:     "Află mai mult",
    hero_stat_users:   "utilizatori activi",
    hero_stat_recipes: "rețete sănătoase",
    hero_stat_sat:     "satisfacție",
    hero_card_week:    "Săptămâna planificată",
    hero_card_meals:   "mese planificate",
    hero_card_today:   "Astăzi: Prânz",
    hero_card_meal:    "Salată grecească",

    // ── FEATURES SECTION ────────────────────────────
    feat_badge:        "Funcționalități",
    feat_title:        "Tot ce ai nevoie pentru o alimentație sănătoasă",
    feat_1_title:      "Planificare săptămânală",
    feat_1_desc:       "Organizează toate mesele pentru întreaga săptămână într-un singur loc.",
    feat_2_title:      "Rețete sănătoase",
    feat_2_desc:       "Acces la sute de rețete filtrate după preferințe și obiective nutriționale.",
    feat_3_title:      "Listă de cumpărături",
    feat_3_desc:       "Generează automat lista de cumpărături din meniul planificat.",
    feat_4_title:      "Valori nutriționale",
    feat_4_desc:       "Urmărește caloriile, proteinele, carbohidrații și grăsimile pentru fiecare masă.",

    // ── PRICING SECTION ──────────────────────────────
    price_badge:       "Prețuri",
    price_title:       "Alege planul potrivit pentru tine",
    price_free:        "Gratuit",
    price_pro:         "Pro",
    price_family:      "Familie",
    price_per_month:   "/ lună",
    price_btn_free:    "Începe gratuit",
    price_btn_pro:     "Alege Pro",
    price_btn_family:  "Alege Familie",
    price_popular:     "Cel mai popular",

    // ── TESTIMONIALS ────────────────────────────────
    test_badge:        "Recenzii",
    test_title:        "Ce spun utilizatorii noștri",

    // ── FOOTER ───────────────────────────────────────
    footer_products:   "Produse",
    footer_company:    "Companie",
    footer_legal:      "Legal",
    footer_rights:     "Toate drepturile rezervate.",
    footer_made:       "Realizat cu ❤️ în Moldova",
    footer_planner:    "Planificator",
    footer_recipes:    "Rețete",
    footer_shopping:   "Listă cumpărături",
    footer_tracker:    "Tracker nutrițional",
    footer_about:      "Despre noi",
    footer_blog:       "Blog",
    footer_careers:    "Cariere",
    footer_terms:      "Termeni și condiții",
    footer_privacy:    "Politica de confidențialitate",
    footer_cookies:    "Cookie-uri",

    // ── DASHBOARD ────────────────────────────────────
    welcome:           "Bun venit",
    dash_meals:        "Mese planificate",
    dash_calories:     "Calorii totale",
    dash_days:         "Zile completate",
    dash_water:        "Apă consumată",
    dash_menu_title:   "Meniul tău săptămânal",
    dash_new_menu:     "Planifică meniu nou",
    dash_cal_goal:     "Obiectiv calorii",
    dash_progress:     "Progres săptămânal",

    // ── SIDEBAR ───────────────────────────────────────
    sidebar_dashboard: "Dashboard",
    sidebar_planner:   "Planificare Meniu",
    sidebar_my_menus:  "Meniurile mele",
    sidebar_recipes:   "Rețete",
    sidebar_shopping:  "Lista de cumpărături",
    sidebar_logout:    "Deconectare",

    // ── LOGIN ─────────────────────────────────────────
    login_title:       "Bine ai revenit!",
    login_subtitle:    "Autentifică-te pentru a continua",
    login_email:       "Email",
    login_password:    "Parolă",
    login_remember:    "Ține-mă minte",
    login_forgot:      "Ai uitat parola?",
    login_btn:         "Autentifică-te",
    login_no_account:  "Nu ai cont?",
    login_register:    "Înregistrează-te",

    // ── REGISTER ─────────────────────────────────────
    reg_title:         "Crează cont nou",
    reg_subtitle:      "Completează formularul pentru a te înregistra",
    reg_name:          "Nume complet",
    reg_email:         "Email",
    reg_password:      "Parolă",
    reg_confirm:       "Confirmă parola",
    reg_btn:           "Crează cont",
    reg_has_account:   "Ai deja cont?",
    reg_login:         "Autentifică-te",

    // ── CONTACT ───────────────────────────────────────
    contact_title:     "Contactează-ne",
    contact_subtitle:  "Ai întrebări sau sugestii? Trimite-ne un mesaj!",
    contact_name:      "Nume complet",
    contact_email:     "Email",
    contact_subject:   "Subiect",
    contact_message:   "Mesaj",
    contact_btn:       "Trimite mesajul",
    contact_follow:    "Urmărește-ne",

    // ── SHOPPING LIST ─────────────────────────────────
    shopping_title:    "Lista de cumpărături pentru 7 zile",
    shopping_subtitle: "Toate ingredientele necesare pentru meniul săptămânal.",

    // ── ZILE ─────────────────────────────────────────
    day_mon:           "Luni",
    day_tue:           "Marți",
    day_wed:           "Miercuri",
    day_thu:           "Joi",
    day_fri:           "Vineri",
    day_sat:           "Sâmbătă",
    day_sun:           "Duminică",

    // ── MESE ─────────────────────────────────────────
    meal_breakfast:    "Mic dejun",
    meal_lunch:        "Prânz",
    meal_snack:        "Gustare",
    meal_dinner:       "Cină",

    // ── MENIURILE MELE ────────────────────────────────
    my_menus_badge:    "Meniuri salvate",
    my_menus_title:    "Meniurile mele",
    my_menus_subtitle: "Vizualizează, modifică și gestionează meniurile tale săptămânale.",
    my_menus_new:      "+ Creează meniu nou",

    // ── FAQ / INFORMATII ──────────────────────────────
    faq_badge:         "Întrebări Frecvente",
    faq_title:         "Tot ce trebuie să știi despre Planificatorul de Meniu Săptămânal",
    faq_subtitle:      "Găsește rapid răspunsurile la cele mai comune întrebări.",
  },

  // ════════════════════════════════════════════════════
  en: {
    nav_home:          "Home",
    nav_planner:       "Planner",
    nav_features:      "Features",
    nav_prices:        "Pricing",
    nav_about:         "About",
    nav_contact:       "Contact",
    nav_my_account:    "My account",

    hero_badge:        "#1 meal planning app in Moldova",
    hero_title:        "Plan your meals",
    hero_title2:       "fast and healthy",
    hero_desc:         "Organize your weekly menu, generate your shopping list and track nutritional values — all in one app.",
    hero_btn_register: "Create free account",
    hero_btn_more:     "Learn more",
    hero_stat_users:   "active users",
    hero_stat_recipes: "healthy recipes",
    hero_stat_sat:     "satisfaction",
    hero_card_week:    "Week planned",
    hero_card_meals:   "meals planned",
    hero_card_today:   "Today: Lunch",
    hero_card_meal:    "Greek salad",

    feat_badge:        "Features",
    feat_title:        "Everything you need for healthy eating",
    feat_1_title:      "Weekly planning",
    feat_1_desc:       "Organize all meals for the entire week in one place.",
    feat_2_title:      "Healthy recipes",
    feat_2_desc:       "Access hundreds of recipes filtered by preferences and nutritional goals.",
    feat_3_title:      "Shopping list",
    feat_3_desc:       "Automatically generate your shopping list from the planned menu.",
    feat_4_title:      "Nutritional values",
    feat_4_desc:       "Track calories, protein, carbs and fats for every meal.",

    price_badge:       "Pricing",
    price_title:       "Choose the right plan for you",
    price_free:        "Free",
    price_pro:         "Pro",
    price_family:      "Family",
    price_per_month:   "/ month",
    price_btn_free:    "Start for free",
    price_btn_pro:     "Choose Pro",
    price_btn_family:  "Choose Family",
    price_popular:     "Most popular",

    test_badge:        "Reviews",
    test_title:        "What our users say",

    footer_products:   "Products",
    footer_company:    "Company",
    footer_legal:      "Legal",
    footer_rights:     "All rights reserved.",
    footer_made:       "Made with ❤️ in Moldova",
    footer_planner:    "Planner",
    footer_recipes:    "Recipes",
    footer_shopping:   "Shopping list",
    footer_tracker:    "Nutrition tracker",
    footer_about:      "About us",
    footer_blog:       "Blog",
    footer_careers:    "Careers",
    footer_terms:      "Terms & conditions",
    footer_privacy:    "Privacy policy",
    footer_cookies:    "Cookies",

    welcome:           "Welcome",
    dash_meals:        "Planned meals",
    dash_calories:     "Total calories",
    dash_days:         "Days completed",
    dash_water:        "Water consumed",
    dash_menu_title:   "Your weekly menu",
    dash_new_menu:     "Plan new menu",
    dash_cal_goal:     "Calorie goal",
    dash_progress:     "Weekly progress",

    sidebar_dashboard: "Dashboard",
    sidebar_planner:   "Menu Planning",
    sidebar_my_menus:  "My menus",
    sidebar_recipes:   "Recipes",
    sidebar_shopping:  "Shopping list",
    sidebar_logout:    "Log out",

    login_title:       "Welcome back!",
    login_subtitle:    "Sign in to continue",
    login_email:       "Email",
    login_password:    "Password",
    login_remember:    "Remember me",
    login_forgot:      "Forgot password?",
    login_btn:         "Sign in",
    login_no_account:  "Don't have an account?",
    login_register:    "Register",

    reg_title:         "Create new account",
    reg_subtitle:      "Fill in the form to register",
    reg_name:          "Full name",
    reg_email:         "Email",
    reg_password:      "Password",
    reg_confirm:       "Confirm password",
    reg_btn:           "Create account",
    reg_has_account:   "Already have an account?",
    reg_login:         "Sign in",

    contact_title:     "Contact us",
    contact_subtitle:  "Have questions or suggestions? Send us a message!",
    contact_name:      "Full name",
    contact_email:     "Email",
    contact_subject:   "Subject",
    contact_message:   "Message",
    contact_btn:       "Send message",
    contact_follow:    "Follow us",

    shopping_title:    "Shopping list for 7 days",
    shopping_subtitle: "All ingredients needed for the weekly menu.",

    day_mon:           "Monday",
    day_tue:           "Tuesday",
    day_wed:           "Wednesday",
    day_thu:           "Thursday",
    day_fri:           "Friday",
    day_sat:           "Saturday",
    day_sun:           "Sunday",

    meal_breakfast:    "Breakfast",
    meal_lunch:        "Lunch",
    meal_snack:        "Snack",
    meal_dinner:       "Dinner",

    my_menus_badge:    "Saved menus",
    my_menus_title:    "My menus",
    my_menus_subtitle: "View, edit and manage your weekly menus.",
    my_menus_new:      "+ Create new menu",

    faq_badge:         "FAQ",
    faq_title:         "Everything you need to know about the Weekly Menu Planner",
    faq_subtitle:      "Quickly find answers to the most common questions.",
  },

  // ════════════════════════════════════════════════════
  ru: {
    nav_home:          "Главная",
    nav_planner:       "Планировщик",
    nav_features:      "Функции",
    nav_prices:        "Цены",
    nav_about:         "О нас",
    nav_contact:       "Контакт",
    nav_my_account:    "Мой аккаунт",

    hero_badge:        "Приложение №1 для планирования питания в Молдове",
    hero_title:        "Планируй своё питание",
    hero_title2:       "быстро и здорово",
    hero_desc:         "Организуйте недельное меню, создавайте список покупок и отслеживайте пищевую ценность — всё в одном приложении.",
    hero_btn_register: "Создать бесплатный аккаунт",
    hero_btn_more:     "Узнать больше",
    hero_stat_users:   "активных пользователей",
    hero_stat_recipes: "здоровых рецептов",
    hero_stat_sat:     "удовлетворённость",
    hero_card_week:    "Неделя распланирована",
    hero_card_meals:   "блюд запланировано",
    hero_card_today:   "Сегодня: Обед",
    hero_card_meal:    "Греческий салат",

    feat_badge:        "Функции",
    feat_title:        "Всё необходимое для здорового питания",
    feat_1_title:      "Недельное планирование",
    feat_1_desc:       "Организуйте все приёмы пищи на всю неделю в одном месте.",
    feat_2_title:      "Здоровые рецепты",
    feat_2_desc:       "Доступ к сотням рецептов, отфильтрованных по предпочтениям.",
    feat_3_title:      "Список покупок",
    feat_3_desc:       "Автоматически создавайте список покупок из запланированного меню.",
    feat_4_title:      "Пищевая ценность",
    feat_4_desc:       "Отслеживайте калории, белки, углеводы и жиры для каждого приёма пищи.",

    price_badge:       "Цены",
    price_title:       "Выберите подходящий план",
    price_free:        "Бесплатно",
    price_pro:         "Pro",
    price_family:      "Семья",
    price_per_month:   "/ месяц",
    price_btn_free:    "Начать бесплатно",
    price_btn_pro:     "Выбрать Pro",
    price_btn_family:  "Выбрать Семья",
    price_popular:     "Самый популярный",

    test_badge:        "Отзывы",
    test_title:        "Что говорят наши пользователи",

    footer_products:   "Продукты",
    footer_company:    "Компания",
    footer_legal:      "Правовая информация",
    footer_rights:     "Все права защищены.",
    footer_made:       "Сделано с ❤️ в Молдове",
    footer_planner:    "Планировщик",
    footer_recipes:    "Рецепты",
    footer_shopping:   "Список покупок",
    footer_tracker:    "Трекер питания",
    footer_about:      "О нас",
    footer_blog:       "Блог",
    footer_careers:    "Карьера",
    footer_terms:      "Условия использования",
    footer_privacy:    "Политика конфиденциальности",
    footer_cookies:    "Куки",

    welcome:           "Добро пожаловать",
    dash_meals:        "Запланированных блюд",
    dash_calories:     "Всего калорий",
    dash_days:         "Завершённых дней",
    dash_water:        "Выпито воды",
    dash_menu_title:   "Ваше недельное меню",
    dash_new_menu:     "Запланировать новое меню",
    dash_cal_goal:     "Цель по калориям",
    dash_progress:     "Недельный прогресс",

    sidebar_dashboard: "Панель управления",
    sidebar_planner:   "Планирование меню",
    sidebar_my_menus:  "Мои меню",
    sidebar_recipes:   "Рецепты",
    sidebar_shopping:  "Список покупок",
    sidebar_logout:    "Выйти",

    login_title:       "С возвращением!",
    login_subtitle:    "Войдите, чтобы продолжить",
    login_email:       "Эл. почта",
    login_password:    "Пароль",
    login_remember:    "Запомнить меня",
    login_forgot:      "Забыли пароль?",
    login_btn:         "Войти",
    login_no_account:  "Нет аккаунта?",
    login_register:    "Зарегистрироваться",

    reg_title:         "Создать новый аккаунт",
    reg_subtitle:      "Заполните форму для регистрации",
    reg_name:          "Полное имя",
    reg_email:         "Эл. почта",
    reg_password:      "Пароль",
    reg_confirm:       "Подтвердите пароль",
    reg_btn:           "Создать аккаунт",
    reg_has_account:   "Уже есть аккаунт?",
    reg_login:         "Войти",

    contact_title:     "Свяжитесь с нами",
    contact_subtitle:  "Есть вопросы или предложения? Напишите нам!",
    contact_name:      "Полное имя",
    contact_email:     "Эл. почта",
    contact_subject:   "Тема",
    contact_message:   "Сообщение",
    contact_btn:       "Отправить сообщение",
    contact_follow:    "Подписывайтесь",

    shopping_title:    "Список покупок на 7 дней",
    shopping_subtitle: "Все ингредиенты для недельного меню.",

    day_mon:           "Понедельник",
    day_tue:           "Вторник",
    day_wed:           "Среда",
    day_thu:           "Четверг",
    day_fri:           "Пятница",
    day_sat:           "Суббота",
    day_sun:           "Воскресенье",

    meal_breakfast:    "Завтрак",
    meal_lunch:        "Обед",
    meal_snack:        "Перекус",
    meal_dinner:       "Ужин",

    my_menus_badge:    "Сохранённые меню",
    my_menus_title:    "Мои меню",
    my_menus_subtitle: "Просматривайте, редактируйте и управляйте своими недельными меню.",
    my_menus_new:      "+ Создать новое меню",

    faq_badge:         "Частые вопросы",
    faq_title:         "Всё, что нужно знать о Планировщике недельного меню",
    faq_subtitle:      "Быстро найдите ответы на самые распространённые вопросы.",
  }
};

// ═══════════════════════════════════════════════════
//  js/i18n.js
//  Include DUPĂ translations.js pe fiecare pagină
// ═══════════════════════════════════════════════════

(function () {

  const LANGS = ['ro', 'en', 'ru'];
  const DEFAULT_LANG = 'ro';

  // ── 1. Determină limba ──────────────────────────
  // Prioritate: ?lang= din URL > localStorage > default
  function getLang() {
    const params = new URLSearchParams(window.location.search);
    const urlLang = params.get('lang');
    if (urlLang && LANGS.includes(urlLang)) {
      localStorage.setItem('lang', urlLang);
      // Curăță URL-ul (elimină ?lang=xx) fără reload
      params.delete('lang');
      const newUrl = params.toString()
        ? window.location.pathname + '?' + params.toString()
        : window.location.pathname;
      history.replaceState(null, '', newUrl);
      return urlLang;
    }
    const saved = localStorage.getItem('lang');
    return LANGS.includes(saved) ? saved : DEFAULT_LANG;
  }

  // ── 2. Aplică traducerile ───────────────────────
  function applyLang(lang) {
    const dict = translations[lang] || translations[DEFAULT_LANG];

    // Traduce orice element cu data-i18n="cheie"
    document.querySelectorAll('[data-i18n]').forEach(el => {
      const key = el.dataset.i18n;
      if (dict[key] !== undefined) {
        el.textContent = dict[key];
      }
    });

    // Traduce placeholder-uri cu data-i18n-placeholder="cheie"
    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
      const key = el.dataset.i18nPlaceholder;
      if (dict[key] !== undefined) {
        el.placeholder = dict[key];
      }
    });

    // Actualizează atribut lang pe <html>
    document.documentElement.lang = lang;

    // Actualizează textul din toate butoanele de limbă
    document.querySelectorAll('.lang-btn').forEach(btn => {
      btn.innerHTML = '🌐 ' + lang.toUpperCase() + ' ▾';
    });

    // Marchează link-ul activ în dropdown
    document.querySelectorAll('.lang-menu a').forEach(a => {
      const aLang = new URLSearchParams(new URL(a.href, location.href).search).get('lang');
      a.style.fontWeight = aLang === lang ? '600' : '400';
    });
  }

  // ── 3. Init ─────────────────────────────────────
  const currentLang = getLang();
  applyLang(currentLang);

  // ── 4. Click pe linkurile din dropdown ──────────
  // Când utilizatorul alege o limbă, o salvăm și aplicăm fără reload
  document.addEventListener('click', function (e) {
    const a = e.target.closest('.lang-menu a');
    if (!a) return;

    const params = new URLSearchParams(new URL(a.href, location.href).search);
    const newLang = params.get('lang');
    if (!newLang || !LANGS.includes(newLang)) return;

    e.preventDefault();
    localStorage.setItem('lang', newLang);
    applyLang(newLang);
  });

})();