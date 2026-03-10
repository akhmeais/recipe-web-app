<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$offersFile = 'users.json';
$offers = file_exists($offersFile) ? json_decode(file_get_contents($offersFile), true) : [];
?>

<header>
    <div class="navbar">
    <div class="header-content">
        <div class="header-conten-logo-a-nazev">
        <img
            class="header-content-logo"
            src="assets/images/icon.png"
            alt=""
        />
        <p>Maminkino</p>
        </div>
        <nav>
        <a href="index.php">Dům</a>
        <a href="vyhledavani.php">Vyhledávání</a>
        <a href="myrecept.php">Váš recept</a>
        <a href="about.php">O nás</a></nav>
        <div class="header-content-last">
            <?php if (isset($_SESSION['loggedin'])): ?>
                <!-- Uživatel je přihlášen -->
                <span>Dobrý den, <?= htmlspecialchars($_SESSION['name']) ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        (Admin)
                    <?php endif; ?>
                </span>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <!-- Tlačítko pro přidání nabídky, pouze pro admina -->
                <a href="changerole.php" class="button">Změnit roli</a>
                    <?php endif; ?>
                    <a href="logout.php" class="button">Odhlásit se</a>
                <?php else: ?>
                    <!-- Uživatel není přihlášen -->
                    <a href="login.php" class="button">Přihlášení / Registrace</a>
                <?php endif; ?>
        </div>
    </div>
    </div>
</header>    


