<?php $title = 'Home'; require 'partials/top.php'; ?>
<section class="hero">
    <div class="wrap hero-layout">
        <div class="hero-text"><p class="hero-note">A place for curious minds</p><h1>Find your<br>next chapter<span>.</span></h1><p>Explore a collection of stories, discover something new and make time to read.</p><a class="btn gold" href="collection.php">Browse the collection →</a></div>
        <div class="showcase">
            <div class="book-stage"><img class="side-book left-book" src="assets/covers/garden.jpg" alt="The Secret Garden cover"><img class="side-book right-book" src="assets/covers/treasure.jpg" alt="Treasure Island cover"><img id="featured-cover" src="assets/covers/pride.jpg" alt="Pride and Prejudice cover"></div>
            <div class="slide-bar"><button type="button" id="slide-back" aria-label="Previous book">←</button><div><small>ON THE SHELF</small><strong id="featured-title" aria-live="polite">Pride and Prejudice</strong></div><button type="button" id="slide-next" aria-label="Next book">→</button></div>
        </div>
    </div>
</section>
<section class="quick-links wrap" aria-label="Library links">
    <a href="collection.php"><span>01 / EXPLORE</span><b>Find a book →</b><small>Search by title or author</small></a>
    <a href="events.php"><span>02 / CONNECT</span><b>Join an event →</b><small>Reading groups and activities</small></a>
    <a href="visit.php"><span>03 / VISIT</span><b>Plan your visit →</b><small>Hours and library services</small></a>
</section>
<section class="wrap section-space"><div class="section-heading"><div><p class="kicker">START READING</p><h2>Four books to pick up</h2></div><a href="collection.php">All books →</a></div>
    <div class="shelf home-shelf">
        <?php $picks = [['alice.jpg','Alice in Wonderland','Lewis Carroll'],['holmes.jpg','The Adventures of Sherlock Holmes','Arthur Conan Doyle'],['time.jpg','A Brief History of Time','Stephen Hawking'],['anne.jpg','Anne of Green Gables','L. M. Montgomery']]; foreach ($picks as $book): ?>
        <a class="book-tile" href="collection.php?q=<?= urlencode($book[1]) ?>"><div class="cover-mat"><img src="assets/covers/<?= h($book[0]) ?>" alt="<?= h($book[1]) ?> cover"></div><h3><?= h($book[1]) ?></h3><p><?= h($book[2]) ?></p></a>
        <?php endforeach; ?>
    </div>
</section>
<section class="wrap reading-banner"><div><p class="kicker">MORE THAN A BOOKSHELF</p><h2>Make reading a habit.</h2><p>Discover simple reading tips and a short audio guide.</p></div><a class="btn" href="reading.php">Visit the reading room</a></section>
<?php require 'partials/bottom.php'; ?>
