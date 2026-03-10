<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="review.css">
    <title>Domů - Maminkino</title>
</head>
<body>
    <?php require 'header.php'; ?>
    <main class="home-page">
        <div class="container-home">
            <div class="home-hero">
                <div class="home-text">
                    <h1>Objevte svět chutí s Maminkino</h1>
                    <p class="home-intro">Vaše oblíbené recepty na jednom místě. Od tradičních českých jídel až po moderní mezinárodní kuchyni.</p>
                    <div class="home-features">
                        <div class="feature">
                            <h3>1000+ Receptů</h3>
                            <p>Rozsáhlá sbírka receptů pro každou příležitost</p>
                        </div>
                        <div class="feature">
                            <h3>Snadná příprava</h3>
                            <p>Podrobné postupy krok za krokem</p>
                        </div>
                        <div class="feature">
                            <h3>Komunita</h3>
                            <p>Sdílejte své recepty s ostatními</p>
                        </div>
                    </div>
                    <a href="vyhledavani.php" class="button">Prozkoumat recepty</a>
                </div>
                <div class="home-image">
                    <img src="assets/images/main.png" alt="Domů">
                </div>
            </div>
        </div>
    </main>
</body>
</html>