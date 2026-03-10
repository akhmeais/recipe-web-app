<?php
session_start();
$file = 'users.json';

function checkAuthorizationAdmin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: index.php");
        exit;
    }
}

// Call the function to ensure only admins can access this page
checkAuthorizationAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="review.css">
    <title>Seznam uživatelů</title>
    <script src="scripts.js"></script>
</head>
<body>
<div class="changerolelist">
    <div class="userlistandlink">
        <h2>Seznam uživatelů</h2>
        <a class="close-button" href="vyhledavani.php">&times;</a>
    </div>
    <!-- Форма для поиска пользователя по email -->
    <label for="search_email">Hledat podle emailu:</label>
    <input type="text" id="search_email" placeholder="Enter email">
    <button type="submit" id="search_button">Hledat</button>
    <div id="results"></div>

    <?php
    if (file_exists($file)) {
        $users = json_decode(file_get_contents($file), true);

        // Вывод списка всех пользователей
        if (!empty($users)) {
            echo '<ul id="user_list">';
            foreach ($users as $index => $user) {
                echo '<li data-email="' . htmlspecialchars($user['email']) . '">';
                echo htmlspecialchars($user['name']) . ' (' . htmlspecialchars($user['email']) . ') — ';
                echo 'Role: ' . htmlspecialchars($user['role']) . ' ';
                
                // Форма для смены роли
                echo '<form method="POST" action="change_role.php" ;">';
                echo '<input type="hidden" name="user_index" value="' . $index . '">';
                echo '<select name="new_role">';
                echo '<option value="user"' . ($user['role'] === 'user' ? ' selected' : '') . '>User</option>';
                echo '<option value="admin"' . ($user['role'] === 'admin' ? ' selected' : '') . '>Admin</option>';
                echo '</select>';
                echo '<button type="submit">Změnit roli</button>';
                echo '</form>';

                // Кнопка для удаления пользователя
                echo '<form method="POST" action="delete_user.php" style="display:inline;">';
                echo '<input type="hidden" name="user_index" value="' . $index . '">';
                echo '<button type="submit">Smazat</button>';
                echo '</form>';
                echo '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>No users</p>';
        }
    } else {
        echo '<p>Invalid connection</p>';
    }
    ?>
</div>

<script src="scripts.js"></script>
</body>
</html>
