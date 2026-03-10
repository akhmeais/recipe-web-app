<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="review.css">
    <title>O nás - Maminkino</title>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main class="about-page">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h1>O nás</h1>
                    <p class="about-intro">Vítejte v Maminkino - vašem spolehlivém průvodci světem vaření!</p>
                    
                    <div class="about-section">
                        <h2>Naše poslání</h2>
                        <p>Jsme tady, abychom vám pomohli stát se lepšími kuchaři. Ať už jste začátečník nebo zkušený kuchař, naše platforma vám poskytne všechny potřebné nástroje a znalosti pro přípravu chutných pokrmů.</p>
                    </div>
                    
                    <div class="about-section">
                        <h2>Co nabízíme</h2>
                        <ul class="about-features">
                            <li>Podrobné recepty s postupným návodem</li>
                            <li>Tipy a triky od zkušených kuchařů</li>
                            <li>Videotutoriály pro lepší pochopení</li>
                            <li>Interaktivní komunitu kuchařů</li>
                        </ul>
                    </div>
                </div>
                <div class="about-image">
                    <img src="assets/images/odborna4.png" alt="O nás">
                </div>
            </div>
        </div>
    </main>
</body>
</html>