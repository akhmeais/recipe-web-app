<?php
session_start();

// Проверка авторизации
function checkAuthorization() {
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header("Location: login.php");
        exit;
    }
}

// Загрузка изображения
function handleImageUpload($file, $allowedMimeTypes, $maxFileSize = 5242880) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => "Chyba nahrávání souboru. Kód: {$file['error']}."];
    }
    if ($file['size'] > $maxFileSize) {
        return ['error' => "Velikost souboru přesahuje povolený limit 5MB."];
    }
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedMimeTypes)) {
        return ['error' => "Neplatný typ souboru. Jsou povoleny pouze soubory JPEG, PNG a GIF."];
    }
    
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = uniqid('img_') . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
    $filePath = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return ['path' => $filePath];
    } else {
        return ['error' => "Nepodařilo se přesunout nahraný soubor."];
    }
}

// Режим редактирования
function getEditModeData(&$offers, &$errors) {
    $editOfferId = (int)($_GET['edit'] ?? 0);
    $editMode = false;

    foreach ($offers as $offer) {
        if (
            $offer['id'] === $editOfferId &&
            (
                (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || 
                (isset($_SESSION['role']) && $_SESSION['role'] === 'user' && $offer['author'] === $_SESSION['email'])
            )
        ) {
            $editMode = true;
            return [
                'editMode' => $editMode,
                'editOfferId' => $editOfferId,
                'offerData' => $offer
            ];
        }
    }

    if (!$editMode) {
        header("Location: index.php");
        exit;
    }
}

// Обработка формы
function handleFormSubmission(&$offers, $editMode, $editOfferId, $offersFile, &$errors) {
    $name = trim($_POST['name'] ?? '');
    $anons = trim($_POST['anons'] ?? '');
    $potraviny = trim($_POST['potraviny'] ?? '');
    $recept = trim($_POST['recept'] ?? '');
    $cuisine = $_POST['cuisine'] ?? '';
    $time = $_POST['time'] ?? '';
    $submissionTime = date('Y-m-d H:i:s');

    if (empty($name)) $errors['name'] = "Název je povinný.";
    if (empty($anons)) $errors['anons'] = "Anotace je povinná.";
    if (empty($potraviny)) $errors['potraviny'] = "Ingredience jsou povinné.";
    if (empty($recept)) $errors['recept'] = "Recept je povinný.";
    if (empty($cuisine)) $errors['cuisine'] = "Typ kuchyně je povinný.";
    if (empty($time)) $errors['time'] = "Čas přípravy je povinný.";

    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadResult = handleImageUpload($_FILES['image'], $allowedMimeTypes);
        if (isset($uploadResult['error'])) {
            $errors['image'] = $uploadResult['error'];
        } else {
            $imagePath = $uploadResult['path'];
        }
    } elseif (!$editMode) {
        $errors['image'] = "Nahrání obrázku je povinné.";
    }

    if (empty($errors)) {
        if ($editMode) {
            foreach ($offers as &$offer) {
                if ($offer['id'] === $editOfferId) {
                    $offer['name'] = $name;
                    $offer['anons'] = $anons;
                    $offer['potraviny'] = $potraviny;
                    $offer['recept'] = $recept;
                    $offer['cuisine'] = $cuisine;
                    $offer['time'] = $time;
                    $offer['submitted_at'] = $submissionTime;
                    if (!empty($imagePath)) $offer['image'] = $imagePath;
                    break;
                }
            }
        } else {
            $new_id = !empty($offers) ? end($offers)['id'] + 1 : 1;
            $offers[] = [
                "id" => $new_id,
                "name" => $name,
                "anons" => $anons,
                "potraviny" => $potraviny,
                "recept" => $recept,
                "cuisine" => $cuisine,
                "time" => $time,
                "author" => $_SESSION['email'],
                "image" => $imagePath ?? '',
                "submitted_at" => $submissionTime,
                "comments" => []
            ];
        }

        if (file_put_contents($offersFile, json_encode($offers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            header('Location: index.php');
            exit();
        } else {
            $errors['general'] = "Nepodařilo se uložit data.";
        }
    }
}

checkAuthorization();

$errors = [];
$offersFile = 'recepts.json';
$offers = file_exists($offersFile) ? json_decode(file_get_contents($offersFile), true) : [];
$cuisines = ['Asijská', 'Evropská', 'Domácí', 'Italská', 'Mexická', 'Indická'];
$timeOptions = ['30 minut', '1 hodina', '2 hodiny a více'];

$editMode = false;
$editOfferId = null;
$name = $anons = $potraviny = $recept = $cuisine = $time = $image = '';

if (isset($_GET['edit'])) {
    $editData = getEditModeData($offers, $errors);
    if ($editData) {
        extract($editData['offerData']);
        $editMode = $editData['editMode'];
        $editOfferId = $editData['editOfferId'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleFormSubmission($offers, $editMode, $editOfferId, $offersFile, $errors);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="myrecept.css">
    <link rel="stylesheet" href="review.css">
    <script src="scripts.js"></script>
    <title><?= $editMode ? 'Upravit recept' : 'Přidat recept' ?></title>
</head>
<body>
    <form class="myrecept-form" action="" method="post" enctype="multipart/form-data">
        <div class="myrecept_header">
            <h1><?= $editMode ? 'Upravit recept' : 'Přidat recept' ?></h1>
            <a class="close-button" href="vyhledavani.php">&times;</a>
</div>
        <label class="myrecept-label" for="name">Název:</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name ?? '') ?>" required>
        <?php if (isset($errors['name'])): ?><p class="error"><?= $errors['name'] ?></p><?php endif; ?>

        <label class="myrecept-label" for="cuisine">Typ kuchyně:</label>
        <select id="cuisine" name="cuisine" required>
            <option value="">Vyberte typ kuchyně</option>
            <?php foreach ($cuisines as $option): ?>
                <option value="<?= htmlspecialchars($option) ?>" <?= ($cuisine ?? '') === $option ? 'selected' : '' ?>>
                    <?= htmlspecialchars($option) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['cuisine'])): ?><p class="error"><?= $errors['cuisine'] ?></p><?php endif; ?>

        <label class="myrecept-label" for="time">Čas přípravy:</label>
        <select id="time" name="time" required>
            <option value="">Vyberte čas přípravy</option>
            <?php foreach ($timeOptions as $option): ?>
                <option value="<?= htmlspecialchars($option) ?>" <?= ($time ?? '') === $option ? 'selected' : '' ?>>
                    <?= htmlspecialchars($option) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['time'])): ?><p class="error"><?= $errors['time'] ?></p><?php endif; ?>

        <label class="myrecept-label" for="anons">Anotace:</label>
        <textarea id="anons" name="anons" required><?= htmlspecialchars($anons ?? '') ?></textarea>
        <?php if (isset($errors['anons'])): ?><p class="error"><?= $errors['anons'] ?></p><?php endif; ?>

        <label class="myrecept-label" for="potraviny">Ingredience:</label>
        <textarea id="potraviny" name="potraviny" required><?= htmlspecialchars($potraviny ?? '') ?></textarea>
        <?php if (isset($errors['potraviny'])): ?><p class="error"><?= $errors['potraviny'] ?></p><?php endif; ?>

        <label class="myrecept-label" for="recept">Recept:</label>
        <textarea id="recept" name="recept" required><?= htmlspecialchars($recept ?? '') ?></textarea>
        <?php if (isset($errors['recept'])): ?><p class="error"><?= $errors['recept'] ?></p><?php endif; ?>

        <label class="myrecept-label" for="image">Obrazek:</label>
        <input type="file" id="image" name="image" accept="image/*">
        <?php if (isset($errors['image'])): ?><p class="error"><?= $errors['image'] ?></p><?php endif; ?>
        <?php if (!empty($image)): ?>
            <p>Obrazek:<br><img src="<?= htmlspecialchars($image) ?>" alt="Recipe Image" style="max-width: 200px;"></p>
        <?php endif; ?>
<div class="myrecept_buttons">
        <button class="myrecept-button" type="submit"><?= $editMode ? 'Upravit recept' : 'Přidat recept' ?></button>
        </div>
    </form>
</body>
</html>
