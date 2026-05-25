<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planificator de Meniu Săptămânal</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header class="navbar">

        <div class="logo">
            Planificator de Meniu
        </div>

        <nav>
            <a href="index.php">Acasă</a>
            <a href="dashboard.php">Planner</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>

        <button id="toggleMode">
            🌙
        </button>

    </header>

    <section class="hero">

        <div class="hero-text">

            <h1>
                Planifică mesele săptămânale rapid și ușor
            </h1>

            <p>
                Organizează meniul pentru fiecare zi,
                descoperă rețete noi și creează automat
                lista de cumpărături.
            </p>

            <div class="hero-buttons">

                <a href="dashboard.php" class="btn">
                    Începe acum
                </a>

                <a href="login.php" class="btn-secondary">
                    Login
                </a>

            </div>

        </div>

        <div class="hero-image">
            <img src="images/food.jpg" alt="Mâncare">
        </div>

    </section>

    <section class="features">

        <div class="card">
            <h2>📅 Planner</h2>

            <p>
                Creează meniuri pentru fiecare zi a săptămânii.
            </p>
        </div>

        <div class="card">
            <h2>🍔 Rețete</h2>

            <p>
                Descoperă rețete organizate pe categorii.
            </p>
        </div>

        <div class="card">
            <h2>🛒 Shopping List</h2>

            <p>
                Generează automat lista ingredientelor necesare.
            </p>
        </div>

    </section>

    <section class="recipes">

        <h2 class="section-title">
            Rețete populare
        </h2>

        <div class="recipes-container">

            <div class="recipe-card">

                <img src="images/pasta.jpg" alt="Paste">

                <h3>Paste Carbonara</h3>

                <p>⏱ 25 minute</p>

                <p>⭐ 4.8</p>

            </div>

            <div class="recipe-card">

                <img src="images/salad.jpg" alt="Salată">

                <h3>Salată Caesar</h3>

                <p>⏱ 15 minute</p>

                <p>⭐ 4.6</p>

            </div>

            <div class="recipe-card">

                <img src="images/burger.jpg" alt="Burger">

                <h3>Burger Gourmet</h3>

                <p>⏱ 35 minute</p>

                <p>⭐ 4.9</p>

            </div>

        </div>

    </section>

    <footer class="footer">

        <p>
            © 2026 Planificator de Meniu Săptămânal
        </p>

    </footer>

    <script src="js/script.js"></script>

</body>

</html>