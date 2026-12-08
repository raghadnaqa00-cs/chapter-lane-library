<?php
require 'partials/helpers.php';
$title = 'Feedback';
$name = $email = $message = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($name) > 100 || strlen($email) > 150 || strlen($message) > 1000) {
        $error = 'Please enter a name, a valid email and a message (up to 1000 characters).';
    } else {
        require 'partials/database.php';
        $stmt = $db->prepare('INSERT INTO feedback (name, email, message) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $message]);
        header('Location: feedback.php?sent=1');
        exit;
    }
}
require 'partials/top.php';
?>
<section class="wrap page-intro"><p class="kicker">THE LIBRARY / FEEDBACK</p><h1>We are listening.</h1><p>Recommend a book or share a suggestion for the library.</p></section>
<div class="wrap feedback-layout"><section class="article-block"><h2>Send a message</h2><?php if (isset($_GET['sent'])): ?><p class="notice" role="status">Thank you! Your feedback was saved.</p><?php endif; ?><?php if ($error): ?><p class="error" role="alert"><?= h($error) ?></p><?php endif; ?>
<form id="feedback-form" method="post" action="feedback.php" novalidate>
    <label for="name">Full name *</label><input id="name" name="name" required maxlength="100" value="<?= h($name) ?>" autocomplete="name">
    <label for="email">Email address *</label><input id="email" type="email" name="email" required maxlength="150" value="<?= h($email) ?>" autocomplete="email">
    <label for="message">Message *</label><textarea id="message" name="message" rows="5" required maxlength="1000"><?= h($message) ?></textarea>
    <p id="form-error" class="error" role="alert" hidden></p><button class="btn" type="submit">Send feedback</button>
</form></section><aside class="audio-panel"><p class="kicker">GOOD TO KNOW</p><h2>What can I share?</h2><ul><li>Book suggestions</li><li>Questions about services</li><li>Ideas for reading activities</li></ul><a href="visit.php">View library services →</a></aside></div>
<?php require 'partials/bottom.php'; ?>
