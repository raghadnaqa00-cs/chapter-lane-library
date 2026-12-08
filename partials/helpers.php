<?php
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
$categories = ['Fiction', 'Mystery', 'Adventure', 'Science', 'Biography'];
function coverPath($file) {
    $file = basename($file);
    if (!is_file(__DIR__ . '/../assets/covers/' . $file)) {
        $file = 'default.jpg';
    }
    return 'assets/covers/' . rawurlencode($file);
}
