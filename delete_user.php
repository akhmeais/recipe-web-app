<?php
session_start();

$file = 'users.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleUserDeletion($file, $_POST);
    redirectTo('index.php');
}

/**
 * Zpracovává odstranění uživatele
 *
 * @param string $file Cesta k souboru s údaji o uživateli
 * @param array $postData Data z požadavku POST
 */
function handleUserDeletion($file, $postData)
{
    if (isset($postData['user_index'])) {
        $index = intval($postData['user_index']);

        if (file_exists($file)) {
            $users = loadUsers($file);

            if (isValidUserIndex($index, $users)) {
                deleteUser($users, $index, $file);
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
 * Odstraní uživatele z pole a uloží změny do souboru.
 *
 * @param array $users Pole uživatelů
 * @param int $index Index uživatele
 * @param string $file Cesta k souboru s údaji o uživateli
 */
function deleteUser(&$users, $index, $file)
{
    unset($users[$index]);
    $users = array_values($users); // Переиндексация массива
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
