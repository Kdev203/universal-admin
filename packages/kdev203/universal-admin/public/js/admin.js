(function () {
    'use strict';

    // Sidebar toggle (mobile)
    document.querySelectorAll('[data-ua-toggle="sidebar"]').forEach(function (el) {
        el.addEventListener('click', function () {
            document.body.classList.toggle('ua-sidebar-open');
        });
    });

    // Theme toggle (light / dark)
    var root = document.documentElement;
    var toggle = document.getElementById('uaThemeToggle');
    var icon = document.querySelector('[data-ua-theme-icon]');

    function syncIcon() {
        if (!icon) return;
        icon.className = root.getAttribute('data-bs-theme') === 'dark'
            ? 'bi bi-sun'
            : 'bi bi-moon-stars';
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', next);
            try { localStorage.setItem('ua-theme', next); } catch (e) {}
            syncIcon();
        });
    }

    syncIcon();
})();