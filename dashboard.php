<?php
require 'partials/helpers.php';
require 'partials/database.php';
$title = 'Dashboard';
$error = '';
$editing = false;
$book = ['id'=>0, 'name'=>'', 'author'=>'', 'category'=>'Fiction', 'published_year'=>'', 'copies'=>0, 'description'=>'', 'cover'=>'default.jpg'];
// Process the submitted form before displaying the page.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($action === 'delete' && $id > 0) {
        $stmt = $db->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);
        header('Location: dashboard.php?status=deleted');
        exit;
    }
    if ($action === 'add' || $action === 'update') {
        $book = ['id'=>$id, 'name'=>trim($_POST['name'] ?? ''), 'author'=>trim($_POST['author'] ?? ''), 'category'=>$_POST['category'] ?? '', 'published_year'=>$_POST['published_year'] ?? '', 'copies'=>$_POST['copies'] ?? '', 'description'=>trim($_POST['description'] ?? ''), 'cover'=>$_POST['cover'] ?? 'default.jpg'];
        $editing = $action === 'update';
        $year = filter_var($book['published_year'], FILTER_VALIDATE_INT);
        $copies = filter_var($book['copies'], FILTER_VALIDATE_INT);
        if ($book['name'] === '' || strlen($book['name']) > 150 || $book['author'] === '' || strlen($book['author']) > 100 || !in_array($book['category'], $categories) || $year === false || $year < 1 || $year > 2100 || $copies === false || $copies < 0 || $copies > 999 || $book['description'] === '' || strlen($book['description']) > 2000 || ($editing && $id <= 0)) {
            $error = 'Check the book details and enter valid numbers.';
        } else {
            $cover = basename($book['cover']);
            if (!is_file(__DIR__ . '/assets/covers/' . $cover) || !preg_match('/^[a-z]+\.jpg$/', $cover)) $cover = 'default.jpg';
            $values = [$book['name'], $book['author'], $book['category'], $year, $copies, $book['description'], $cover];
            if ($editing) {
                $stmt = $db->prepare('UPDATE books SET name=?, author=?, category=?, published_year=?, copies=?, description=?, cover=? WHERE id=?');
                $values[] = $id;
                $status = 'updated';
            } else {
                $stmt = $db->prepare('INSERT INTO books (name, author, category, published_year, copies, description, cover) VALUES (?, ?, ?, ?, ?, ?, ?)');
                $status = 'added';
            }
            $stmt->execute($values);
            header('Location: dashboard.php?status=' . $status);
            exit;
        }
    }
} elseif (isset($_GET['edit'])) {
    $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    $stmt = $db->prepare('SELECT * FROM books WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) { $book = $found; $editing = true; }
    else { $error = 'Book not found.'; }
}
$q = trim($_GET['q'] ?? '');
$stmt = $db->prepare('SELECT * FROM books WHERE name LIKE ? OR author LIKE ? ORDER BY id DESC');
$stmt->execute(['%' . $q . '%', '%' . $q . '%']);
$books = $stmt->fetchAll();
$total = $db->query('SELECT COUNT(*) FROM books')->fetchColumn();
$available = $db->query('SELECT COUNT(*) FROM books WHERE copies > 0')->fetchColumn();
$feedbackCount = $db->query('SELECT COUNT(*) FROM feedback')->fetchColumn();
$messages = ['added'=>'Book added successfully.', 'updated'=>'Book updated successfully.', 'deleted'=>'Book deleted successfully.'];
require 'partials/top.php';
?>
<section class="wrap page-intro"><p class="kicker">LIBRARY / MANAGEMENT</p><h1>Manage the collection.</h1><p>Add, edit, remove and search books in the library database.</p></section>
<div class="wrap stats"><div><small>BOOK TITLES</small><strong><?= h($total) ?></strong></div><div><small>AVAILABLE TITLES</small><strong><?= h($available) ?></strong></div><div><small>FEEDBACK RECEIVED</small><strong><?= h($feedbackCount) ?></strong></div></div>
<div class="wrap dashboard-layout">
    <section class="article-block inventory"><div class="section-heading"><h2>Book inventory</h2><span class="muted"><?= count($books) ?> results</span></div>
        <?php if (isset($messages[$_GET['status'] ?? ''])): ?><p class="notice" role="status"><?= h($messages[$_GET['status']]) ?></p><?php endif; ?>
        <form class="search-line" action="dashboard.php" method="get"><input name="q" aria-label="Search by title or author" placeholder="Search title or author" value="<?= h($q) ?>"><button class="btn" type="submit">Search</button><a href="dashboard.php">Clear</a></form>
        <div class="table-scroll"><table><thead><tr><th>ID</th><th>Book / author</th><th>Genre</th><th>Copies</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($books as $row): ?><tr><td><?= h($row['id']) ?></td><td><b><?= h($row['name']) ?></b><small class="table-author"><?= h($row['author']) ?></small></td><td><?= h($row['category']) ?></td><td><?= h($row['copies']) ?></td><td><div class="actions"><a href="dashboard.php?edit=<?= h($row['id']) ?>#book-form">Edit</a><form method="post" class="delete-form" action="dashboard.php"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= h($row['id']) ?>"><button class="delete-button" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?>
        <?php if (!$books): ?><tr><td colspan="5">No matching books.</td></tr><?php endif; ?>
        </tbody></table></div>
    </section>
    <section class="article-block editor" id="book-form"><p class="kicker">BOOK DETAILS</p><h2><?= $editing ? 'Edit book' : 'Add a book' ?></h2><?php if ($error): ?><p class="error" role="alert"><?= h($error) ?></p><?php endif; ?>
    <form method="post" action="dashboard.php#book-form">
        <input type="hidden" name="action" value="<?= $editing ? 'update' : 'add' ?>"><input type="hidden" name="id" value="<?= h($book['id']) ?>">
        <label for="book-name">Title *</label><input id="book-name" name="name" required maxlength="150" value="<?= h($book['name']) ?>">
        <label for="author">Author *</label><input id="author" name="author" required maxlength="100" value="<?= h($book['author']) ?>">
        <label for="book-category">Genre</label><select id="book-category" name="category"><?php foreach ($categories as $c): ?><option <?= $book['category'] === $c ? 'selected' : '' ?>><?= h($c) ?></option><?php endforeach; ?></select>
        <div class="two-fields"><div><label for="year">Year *</label><input id="year" type="number" min="1" max="2100" name="published_year" required value="<?= h($book['published_year']) ?>"></div><div><label for="copies">Copies *</label><input id="copies" type="number" min="0" max="999" name="copies" required value="<?= h($book['copies']) ?>"></div></div>
        <label for="desc">Description *</label><textarea id="desc" name="description" rows="4" required maxlength="2000"><?= h($book['description']) ?></textarea>
        <label for="cover">Cover</label><select id="cover" name="cover"><?php foreach (glob(__DIR__ . '/assets/covers/*.jpg') as $path): $file = basename($path); ?><option value="<?= h($file) ?>" <?= $book['cover'] === $file ? 'selected' : '' ?>><?= h($file) ?></option><?php endforeach; ?></select>
        <button class="btn" type="submit"><?= $editing ? 'Save changes' : 'Add book' ?></button><?php if ($editing): ?> <a class="reset" href="dashboard.php#book-form">Cancel</a><?php endif; ?>
    </form></section>
</div>
<?php require 'partials/bottom.php'; ?>
