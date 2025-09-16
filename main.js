(function () {
    "use strict";

/**
     * Scroll top button
     */
    let scrollTop = document.querySelector('.scroll-top');

    function toggleScrollTop() {
        if (scrollTop) {
            window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
        }
    }
    scrollTop.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    window.addEventListener('load', toggleScrollTop);
    document.addEventListener('scroll', toggleScrollTop);

    /**
     * Animation on scroll function and init
     */
    function aosInit() {
        AOS.init({
            duration: 600,
            easing: 'ease-in-out',
            once: true,
            mirror: false
        });
    }
    window.addEventListener('load', aosInit);

        /**
     * Preloader
     */
    const preloader = document.querySelector('#preloader');
    if (preloader) {
        window.addEventListener('load', () => {
            preloader.remove();
        });
    }
    
    document.addEventListener('DOMContentLoaded', function() {
    // Get toggle elements
    const themeToggleNav = document.getElementById('themeToggleNav');
    const themeIconNav = document.getElementById('themeIconNav');
    const themeTextNav = document.getElementById('themeTextNav');

    // Load saved theme or default to 'light'
    const currentTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', currentTheme);
    updateThemeDisplay(currentTheme);

    // Toggle theme function
    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme');
        const newTheme = current === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme); // Save user choice
        updateThemeDisplay(newTheme);
    }

    // Update icon/text
    function updateThemeDisplay(theme) {
        if (theme === 'dark') {
            if (themeIconNav) themeIconNav.className = 'bi bi-sun-fill me-2';
            if (themeTextNav) themeTextNav.textContent = 'Light Mode';
        } else {
            if (themeIconNav) themeIconNav.className = 'bi bi-moon-fill me-2';
            if (themeTextNav) themeTextNav.textContent = 'Dark Mode';
        }
    }

    // Add click listener
    if (themeToggleNav) {
        themeToggleNav.addEventListener('click', function(e) {
            e.preventDefault();
            toggleTheme();
        });
    }
});

})();