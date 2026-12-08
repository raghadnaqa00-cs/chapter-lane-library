// Mobile navigation
const menuButton = document.getElementById('menu-button');
const navLinks = document.getElementById('nav-links');
menuButton.addEventListener('click', function () {
    const open = navLinks.classList.toggle('open');
    menuButton.setAttribute('aria-expanded', open);
});

// Home slideshow
const featured = document.getElementById('featured-cover');
if (featured) {
    const slides = [
        ['pride.jpg', 'Pride and Prejudice'],
        ['anne.jpg', 'Anne of Green Gables'],
        ['holmes.jpg', 'The Adventures of Sherlock Holmes'],
        ['alice.jpg', 'Alice in Wonderland']
    ];
    let index = 0;
    function showSlide() {
        featured.src = 'assets/covers/' + slides[index][0];
        featured.alt = slides[index][1] + ' cover';
        document.getElementById('featured-title').textContent = slides[index][1];
    }
    document.getElementById('slide-back').addEventListener('click', function () {
        index = (index - 1 + slides.length) % slides.length;
        showSlide();
    });
    document.getElementById('slide-next').addEventListener('click', function () {
        index = (index + 1) % slides.length;
        showSlide();
    });
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        setInterval(function () {
            index = (index + 1) % slides.length;
            showSlide();
        }, 6000);
    }
}

// Display the selected book without leaving the collection page.
const dialog = document.getElementById('book-dialog');
if (dialog) {
    const buttons = document.querySelectorAll('.book-button');
    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            const book = JSON.parse(button.dataset.book);
            document.getElementById('detail-cover').src = button.dataset.cover;
            document.getElementById('detail-cover').alt = book.name + ' cover';
            document.getElementById('detail-title').textContent = book.name;
            document.getElementById('detail-author').textContent = book.author;
            document.getElementById('detail-category').textContent = book.category;
            document.getElementById('detail-description').textContent = book.description;
            document.getElementById('detail-year').textContent = 'Published: ' + book.published_year;
            document.getElementById('detail-copies').textContent = 'Available copies: ' + book.copies;
            dialog.showModal();
        });
    });
    document.getElementById('close-book').addEventListener('click', function () {
        dialog.close();
    });
}

// Check required fields and email format before sending feedback.
const feedbackForm = document.getElementById('feedback-form');
if (feedbackForm) {
    feedbackForm.addEventListener('submit', function (event) {
        const name = document.getElementById('name');
        const email = document.getElementById('email');
        const message = document.getElementById('message');
        const error = document.getElementById('form-error');
        let problem = '';
        if (!name.value.trim() || !email.value.trim() || !message.value.trim()) {
            problem = 'Please fill in all required fields.';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            problem = 'Please enter a valid email address.';
        }
        error.hidden = !problem;
        error.textContent = problem;
        if (problem) event.preventDefault();
    });
}

// Confirm before removing a book.
document.querySelectorAll('.delete-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm('Delete this book from the collection?')) event.preventDefault();
    });
});
