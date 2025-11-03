document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menu-toggle');
    const sidebar = document.querySelector('.sidebar');

    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }

    // Adiciona a classe 'active' ao link do menu da página atual
    const currentPage = window.location.search;
    const navLinks = document.querySelectorAll('.sidebar nav ul li a');

    navLinks.forEach(link => {
        if (link.getAttribute('href') === `index.php${currentPage}`) {
            link.classList.add('active');
        }
    });
});
