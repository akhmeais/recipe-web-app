<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

if (isAjaxRequest()) {
    handleAjaxLogin();
    exit;
}

/**
 * Zkontroluje, jestli je požadavek AJAX.
 *
 * @return bool
 */
function isAjaxRequest()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Zpracuje AJAX požadavek na přihlášení.
 */
function handleAjaxLogin()
{
    header('Content-Type: application/json'); // Nastavíme JSON záhlaví

    $users = loadUsers('users.json');
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $response = ['success' => false, 'message' => ''];

    if (validateLoginInput($email, $password, $response)) {
        authenticateUser($email, $password, $users, $response);
    }

    echo json_encode($response);
}

/**
 * Načte uživatele z JSON souboru.
 *
 * @param string $file Cesta k souboru uživatelů
 * @return array
 */
function loadUsers($file)
{
    return json_decode(file_get_contents($file), true) ?? [];
}

/**
 * Ověří vstupní data pro přihlášení.
 *
 * @param string $email
 * @param string $password
 * @param array &$response Odpověď na AJAX požadavek
 * @return bool True, pokud jsou data platná
 */
function validateLoginInput($email, $password, &$response)
{
    if (empty($email) || empty($password)) {
        $response['message'] = 'Vyplňte všechna pole!';
        return false;
    }
    return true;
}

/**
 * Ověří uživatele a nastaví odpověď.
 *
 * @param string $email
 * @param string $password
 * @param array $users
 * @param array &$response Odpověď na AJAX požadavek
 */
function authenticateUser($email, $password, $users, &$response)
{
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            if (password_verify($password, $user['password'])) {
                initializeSession($user);
                $response['success'] = true;
                $response['message'] = 'Přihlášení bylo úspěšné!';
                $response['redirect'] = 'index.php';
            } else {
                $response['message'] = 'Špatné heslo!';
            }
            return;
        }
    }
    $response['message'] = 'Uživatel nebyl nalezen!';
}

/**
 * Inicializuje session pro přihlášeného uživatele.
 *
 * @param array $user Data uživatele
 */
function initializeSession($user)
{
    $_SESSION['loggedin'] = true;
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['email'] = $user['email'];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="review.css">
    <link rel="icon" href="assets/images/icon.png">
    <script src="scripts.js"></script>
    <title>Přihlášení</title>

</head>
<body class="logregbody">
    <?php require "header.php" ?>
    <section class="logreg">
    <div class="register-form-container">
        <h1 class="register-title">Přihlášení</h1>
        <div id="message"></div>
        <div class="form-fields">
            <form action="login.php" id="loginForm" method="post">
                <div>
                    <label for="email">Email:<span class="required">*</span></label>
                    <input type="email" class="inputtext" placeholder="Email" name="email" id="email" required>
                </div>
                <div>
                    <label for="password">Heslo:<span class="required">*</span></label>
                    <input type="password" class="inputtext" placeholder="Heslo" name="password" id="password" required>
                </div>
                <div class="buttons">
                    <button type="submit" class="styledbutton">Přihlásit se</button>
                </div>
            </form>
            <div class="divider">nebo</div>
            <form action="register.php">
                <button class="styledbutton">Ještě nemám účet</button>
            </form>
        </div>
    </div>
</section>

</body>
</html>