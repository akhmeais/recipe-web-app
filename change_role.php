<?php
session_start();

$file = 'users.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleRoleUpdate($file, $_POST);
    redirectTo('index.php');
}

/**
 * Zpracovává aktualizace uživatelských rolí
 *
 * @param string $file Cesta k souboru s údaji o uživateli
 * @param array $postData Data z požadavku POST
 */
function handleRoleUpdate($file, $postData)
{
    if (isset($postData['user_index'], $postData['new_role'])) {
        $index = intval($postData['user_index']);
        $newRole = $postData['new_role'];

        if (file_exists($file)) {
            $users = loadUsers($file);

            if (isValidUserIndex($index, $users) && isValidRole($newRole)) {
                updateUserRole($users, $index, $newRole, $file);
            }
        }
    }
}

/**
 * Načte uživatelská data ze souboru
 *
 * @param string $file Cesta k souboru s uživatelskými daty
 * @return array Pole uživatelů
 */
function loadUsers($file)
{
    return json_decode(file_get_contents($file), true) ?? [];
}

/**
 * Zkontroluje, zda je index uživatele platný, nebo ne.
 *
 * @param int $index Uživatelský index
 * @param array $users Pole uživatelů
 * @return bool
 */
function isValidUserIndex($index, $users)
{
    return isset($users[$index]);
}

/**
 * Zkontroluje, zda je role platná
 *
 * @param string $role Role uživatele
 * @return bool
 */
function isValidRole($role)
{
    return in_array($role, ['admin', 'user']);
}

/**
 * Aktualizuje roli uživatele a uloží změny do souboru.
 *
 * @param array $users Pole uživatelů
 * @param int $index Index uživatele
 * @param string $newRole Nová role
 * @param string $file Cesta k souboru s údaji o uživateli
 */
function updateUserRole(&$users, $index, $newRole, $file)
{
    $users[$index]['role'] = $newRole;
    file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Přesměruje na zadanou adresu URL
 *
 * @param string $url URL pro přesměrování
 */
function redirectTo($url)
{
    header("Location: $url");
    exit;
}
?>
