<?php
session_start();
$offer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$offers = json_decode(file_get_contents('recepts.json'), true);

$offer = null;
foreach ($offers as $item) {
    if ($item['id'] == $offer_id) {
        $offer = $item;
        break;
    }
}

if (!$offer) {
    echo "Offer not found!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="review.css" media="all">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="scripts.js"></script>
    <title>Recipe Details</title>

</head>
<body>
    <?php include "header.php" ?>

    <div class="recipe-container">
        <div class="recipe-card">
            <!-- Header -->
            <div class="card-header">
                <h2><?= htmlspecialchars($offer['name']) ?></h2>
                <button class="close-button">&times;</button>
            </div>

            <!-- Image Section -->
            <div class="image-section">
                <img src="<?= htmlspecialchars($offer['image']) ?>" 
                     alt="<?= htmlspecialchars($offer['name']) ?>">
            </div>

            <!-- Content Section -->
            <div class="content-section">
                <!-- Recipe Information -->
                <div class="recipe-info">
                    <div class="info-block">
                        <h3>Recipt informace</h3>
                        <p><strong>Anotace</strong> <?= htmlspecialchars($offer['anons']) ?></p>
                        <p><strong>Typ kuchyně</strong> <?= htmlspecialchars($offer['cuisine']) ?></p>
                        <p><strong>Čas přípravy</strong> <?= htmlspecialchars($offer['time']) ?></p>
                        <p><strong>Ingredience:</strong> $<?= htmlspecialchars($offer['potraviny']) ?></p>
                    </div>

                    <div class="info-block">
                        <h3>Recept</h3>
                        <p><?= htmlspecialchars($offer['recept']) ?></p>
                    </div>
                </div>

                <!-- Reviews Section -->
                <div class="reviews-section">
                    <h3>Recenze</h3>
                    
                    <?php if (!empty($offer['comments'])): ?>
                        <?php foreach ($offer['comments'] as $comment): ?>
                            <div class="review">
                                <div class="review-header">
                                    <span class="reviewer-name"><?= htmlspecialchars($comment['user']) ?></span>
                                    <div class="stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <span class="<?= $i <= $comment['rating'] ? 'star' : 'star-o' ?>">
                                                <?= $i <= $comment['rating'] ? '★' : '☆' ?>
                                            </span>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p><?= htmlspecialchars($comment['comment']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No reviews yet.</p>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true): ?>
                        <a href="write_review.php?id=<?= htmlspecialchars($offer['id']) ?>" class="write-review-btn">
                        Napište recenzi
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>