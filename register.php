<?php
session_start();
$file = 'users.json';

$errorMessage = '';
$successMessage = '';
$redirect = false;
// Основная логика
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleRegistration($file);
}

/**
 * Obsluha registrace
 *
 * @param string $file Cesta k souboru s uživatelskými údaji
 */
function handleRegistration($file)
{
    global $errorMessage, $successMessage, $redirect;

    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);
    $users = loadUsers($file);

    if (!validatePasswords($password, $confirmPassword)) {
        $errorMessage = 'Hesla se neshodují';
    } elseif (emailExists($email, $users)) {
        $errorMessage = 'Tento e-mail je již používán.';
    } else {
        addUser($name, $email, $password, $file, $users);
        $successMessage = 'Registrace úspěšná!';
        header("Location: login.php");
        exit; 
    }
}



/**
 * Čte uživatelská data ze souboru
 *
 * @param string $file Cesta k souboru s uživatelskými daty
 * @return pole
 */
function loadUsers($file)
{
    if (file_exists($file)) {
        return json_decode(file_get_contents($file), true) ?? [];
    }
    return [];
}

/**
 * Zkontroluje, zda se hesla shodují
 *
 * @param řetězec $heslo
 * @param string $confirmPassword
 * @return bool
 */
function validatePasswords($password, $confirmPassword)
{
    return $password === $confirmPassword;
}

/**
 * Zkontroluje, zda mezi uživateli existuje e-mail
 *
 * @param string $email
 * @param pole $users
 * @return bool
 */
function emailExists($email, $users)
{
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            return true;
        }
    }
    return false;
}

/**

 * Přidá nového uživatele do seznamu a uloží jeho údaje.
 *
 * @param string $name
 * @param string $email
 * @param string $password
 * @param string $file
 * @param array $users
 * @return void
 */
function addUser($name, $email, $password, $file, &$users)
{
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $users[] = [
        'name' => $name,
        'email' => $email,
        'password' => $hashedPassword,
        'role' => 'user'
    ];
    file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Sanitizace vstupních dat
 *
 * @param string $data
 * @return string
 */
function sanitizeInput($data)
{
    return htmlspecialchars(trim($data));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="review.css">
    <link rel="icon" href="assets/images/icon.png">
    <script src="scripts.js"></script>
    <title>Registrace</title>
</head>
<body>
    <?php require 'header.php'; ?>

    <section class="logreg">
        <div class="register-form-container">
            <h1 class="register-title">Registrace</h1>
            <div class="form-fields">
                <?php if (!empty($errorMessage)) {
    echo '<div class="error-message-register">' . htmlspecialchars($errorMessage) . '</div>';
}?>
                <?php if (!empty($successMessage)) : ?>
                    <p class="register-error-green"><?= $successMessage; ?></p>
                <?php endif; ?>
                <form action="register.php" method="POST">
                    <label for="name">Jmeno:<span class="required">*</span></label><br>
                    <input type="text" class="inputtext" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required><br><br>

                    <label for="email">Email:<span class="required">*</span></label><br>
                    <input type="email" class="inputtext" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required><br><br>

                    <label for="password">Heslo:<span class="required">*</span></label><br>
                    <input type="password" class="inputtext" id="password1" name="password" required><br><br>

                    <label for="confirm_password">Opakujte heslo:<span class="required">*</span></label><br>
                    <input type="password" class="inputtext" id="password2" name="confirm_password" required><br><br>
                    <span class="error-text">Hesla se neshoduji.</span>
                    <div class="buttons">

                        <button type="submit" class="styledbutton">Přihlásit se</button></form>
                        <div class="divider">nebo</div>
                        <form action="login.php"> <button  class="styledbutton">Už mám účet</button></form>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        initForm();
    </script>
</body>
</html>
