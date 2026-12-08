<?php
require 'partials/helpers.php';
require 'partials/database.php';
$title = 'Collection';
$q = trim($_GET['q'] ?? '');
$category = $_GET['category'] ?? '';
if (!in_array($category, $categories)) $category = '';
$sql = 'SELECT * FROM books WHERE (name LIKE ? OR author LIKE ?)';
$params = ['%' . $q . '%', '%' . $q . '%'];
if ($category !== '') { $sql .= ' AND category = ?'; $params[] = $category; }
$sql .= ' ORDER BY name';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
require 'partials/top.php';
?>
<section class="wrap page-intro"><p class="kicker">THE LIBRARY / COLLECTION</p><h1>Browse the shelves.</h1><p>Find a title, choose a genre or open a book to see its details.</p></section>
<div class="wrap collection-layout">
    <aside class="filter-panel"><h2>Find books</h2><form method="get" action="collection.php"><label for="q">Title or author</label><input id="q" name="q" value="<?= h($q) ?>" placeholder="Search books"><label for="category">Genre</label><select id="category" name="category"><option value="">All genres</option><?php foreach ($categories as $c): ?><option <?= $c === $category ? 'selected' : '' ?>><?= h($c) ?></option><?php endforeach; ?></select><button class="btn" type="submit">Search</button><a href="collection.php" class="reset">Clear filters</a></form><hr><p class="muted">Click any book to read its description and check the number of available copies.</p></aside>
    <section class="results"><div class="section-heading"><h2><?= count($books) ?> books found</h2><span class="muted">A–Z</span></div>
        <?php if (!$books): ?><p class="empty">No books found. Try a different search.</p><?php endif; ?>
        <div class="shelf collection-shelf">
        <?php foreach ($books as $book): ?>
            <button class="book-tile book-button" type="button" data-book="<?= h(json_encode($book, JSON_INVALID_UTF8_SUBSTITUTE)) ?>" data-cover="<?= h(coverPath($book['cover'])) ?>">
                <div class="cover-mat"><img src="<?= h(coverPath($book['cover'])) ?>" alt="<?= h($book['name']) ?> cover" loading="lazy"></div><small class="genre"><?= h($book['category']) ?></small><h3><?= h($book['name']) ?></h3><p><?= h($book['author']) ?></p><span class="availability <?= $book['copies'] > 0 ? 'available' : 'unavailable' ?>"><?= $book['copies'] > 0 ? 'Available' : 'On loan' ?></span>
            </button>
        <?php endforeach; ?>
        </div>
    </section>
</div>
<dialog id="book-dialog"><div class="dialog-inner"><button type="button" id="close-book" aria-label="Close details">×</button><img id="detail-cover" alt="Book cover"><div><p class="kicker" id="detail-category"></p><h2 id="detail-title"></h2><p id="detail-author" class="muted"></p><p id="detail-description"></p><p id="detail-year"></p><p id="detail-copies"></p></div></div></dialog>
<?php require 'partials/bottom.php'; ?>
