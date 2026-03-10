<?php
session_start();
// Load recipes from JSON file
$data = file_get_contents('recepts.json');
$offers = json_decode($data, true);

// Handle filters and search
$searchQuery = $_GET['search'] ?? '';
$timeFilter = $_GET['time'] ?? '';
$categoryFilter = $_GET['cuisine'] ?? '';
$dateSort = $_GET['sort'] ?? 'desc';

// Apply search filter
if (!empty($searchQuery)) {
    $offers = array_filter($offers, function ($offer) use ($searchQuery) {
        return stripos($offer['name'], $searchQuery) !== false;
    });
}

// Apply time filter
if (!empty($timeFilter)) {
    $offers = array_filter($offers, function ($offer) use ($timeFilter) {
        return isset($offer['time']) && $offer['time'] === $timeFilter;
    });
}

// Apply category filter
if (!empty($categoryFilter)) {
    $offers = array_filter($offers, function ($offer) use ($categoryFilter) {
        return isset($offer['cuisine']) && $offer['cuisine'] === $categoryFilter;
    });
}



// Pagination parameters
$itemsPerPage = 3;
$totalItems = count($offers);
$totalPages = ceil($totalItems / $itemsPerPage);

// Current page
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) {
    $currentPage = 1;
} elseif ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}

// Calculate indices for current page
$startIndex = ($currentPage - 1) * $itemsPerPage;
$currentPageOffers = array_slice($offers, $startIndex, $itemsPerPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="review.css" media="all">
    <title>Recipe List</title>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <!-- Filters -->
    <form method="GET" action="" class="search-form">
    <input type="text" name="search" placeholder="Search by name..." value="<?= htmlspecialchars($searchQuery) ?>" />
    <select name="time">
        <option value="">Čas přípravy</option>
        <option value="30 minut" <?= $timeFilter === '30 minut' ? 'selected' : '' ?>>30 min</option>
        <option value="1 hodina" <?= $timeFilter === '1 hodina' ? 'selected' : '' ?>>hodina</option>
        <option value="2 hodiny a více" <?= $timeFilter === '2 hodiny a více' ? 'selected' : '' ?>>2 hodiny a více</option>
    </select>
    <select name="cuisine">
        <option value="">Typ kuchyně</option>
        <option value="Asijská" <?= $categoryFilter === 'Asijská' ? 'selected' : '' ?>>Asian</option>
        <option value="Evropská" <?= $categoryFilter === 'Evropská' ? 'selected' : '' ?>>European</option>
        <option value="Domácí" <?= $categoryFilter === 'Domácí' ? 'selected' : '' ?>>Home</option>
        <option value="Italská" <?= $categoryFilter === 'Italská' ? 'selected' : '' ?>>Italian</option>
        <option value="Mexická" <?= $categoryFilter === 'Mexická' ? 'selected' : '' ?>>Mexican</option>
        <option value="Indická" <?= $categoryFilter === 'Indická' ? 'selected' : '' ?>>Indian</option>
    </select>
    <button type="submit">Hledat</button>
</form>

    <!-- Recipes -->
    <?php foreach ($currentPageOffers as $offer): ?>
        <div class="recipt-card">
            <div class="recept_foto">
                <img src="<?= htmlspecialchars($offer['image']) ?>" alt="Recipe Image">
                <h3><?= htmlspecialchars($offer['name']) ?></h3>
            </div>
            <div class="recept-card-content">
                <div class="recipe-info">
                    <h4>Typ kuchyně</h4>
                    <p><?= htmlspecialchars($offer['cuisine']) ?></p>
                    <h4>Čas přípravy:</h4>
                    <p><?= htmlspecialchars($offer['time']) ?></p>
                    <h4>Anotace:</h4>
                    <p><?= htmlspecialchars($offer['anons']) ?></p>
                    
                </div>
                <div class="button-group">
                    <?php if ((isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || 
                            (isset($_SESSION['role']) && $_SESSION['role'] === 'user' && 
                            $offer['author'] === $_SESSION['email'])): ?>
                        <a href="myrecept.php?edit=<?= $offer['id'] ?>" class="button">Upravit recept</a>
                    <?php endif; ?>
                    <a href="recept.php?id=<?= $offer['id'] ?>" class="button">Zobrazit detaily</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Pagination -->
    
    <div class="pagination">
        <?php if ($currentPage > 1): ?>
            <a href="?page=<?= $currentPage - 1 ?>" class="prev">Předchozí</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>" class="<?= $i === $currentPage ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a href="?page=<?= $currentPage + 1 ?>" class="next">Další</a>
        <?php endif; ?>
    </div>
</div>
</body>
</html>