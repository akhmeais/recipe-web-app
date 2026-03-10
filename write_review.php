<?php
session_start();

// Zpracování dat při odeslání formuláře
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $offer_id = isset($_POST['offer_id']) ? (int)$_POST['offer_id'] : 0;
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $review = isset($_POST['review']) ? trim($_POST['review']) : '';
    $user = isset($_SESSION['name']) ? $_SESSION['name'] : null;

    // Validace vstupů
    if ($offer_id && $rating > 0 && $review !== '') {
        $offers = json_decode(file_get_contents('recepts.json'), true);

        // Vyhledání nabídky podle ID
        foreach ($offers as &$offer) {
            if ($offer['id'] === $offer_id) {
                $offer['comments'][] = [
                    'user' => $user,
                    'comment' => $review,
                    'rating' => $rating,
                ];
                break;
            }
        }

        // Aktualizace JSON databáze
        file_put_contents('recepts.json', json_encode($offers, JSON_PRETTY_PRINT));

        // Přesměrování zpět na stránku s detaily
        header("Location: recept.php?id=$offer_id");
        exit;
    } else {
        $error = "Vyplňte prosím všechna pole.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="review.css" media="all">
    <script src="scripts.js"></script>
    <title>Napište recenzi</title>
</head>
<body>
<div class="review-popup">
<div class="review-content">
    <span class="close">&times;</span>
    <h2>Napište recenzi</h2>
    <p>Podělte se o své recenzi.</p>
    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form id="review-form" method="POST">
        <input type="hidden" name="offer_id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">
        <div class="rating-section">
            <label for="rating">Hodnocení</label>
            <div class="rating-slider-container">
                <input type="range" id="rating-slider" name="rating" min="0" max="5" step="1" value="0">
                <div class="rating-display">
                    <div class="stars">
                        <span class="star">&#9733;</span>
                        <span class="star">&#9733;</span>
                        <span class="star">&#9733;</span>
                        <span class="star">&#9733;</span>
                        <span class="star">&#9733;</span>
                    </div>
                    <span id="rating-value">0</span>
                </div>
            </div>
        </div>
        <label for="review-text">Vaše recenze</label>
        <textarea id="review-text" name="review" placeholder="Napište nám sem své zkušenosti..."><?= htmlspecialchars($review ?? "") ?> </textarea>
        <button type="submit" class="submit-btn">Odeslat recenzi</button>
    </form>
</div>
</div>
</body>
</html>