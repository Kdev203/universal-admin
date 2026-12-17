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

    // Notifications bell
    (function () {
        var bell = document.getElementById('uaBell');
        if (!bell) return;

        var countEl = document.getElementById('uaBellCount');
        var listEl = document.getElementById('uaNotifList');
        var readAllBtn = document.getElementById('uaReadAll');
        var meta = document.querySelector('meta[name="csrf-token"]');
        var token = meta ? meta.getAttribute('content') : '';
        var icons = {
            info: 'bi-info-circle',
            success: 'bi-check-circle',
            warning: 'bi-exclamation-triangle',
            danger: 'bi-x-octagon'
        };

        function post(url) {
            return fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
            });
        }

        function setCount(n) {
            if (n > 0) {
                countEl.textContent = n > 99 ? '99+' : String(n);
                countEl.classList.remove('d-none');
            } else {
                countEl.classList.add('d-none');
            }
        }

        function el(tag, className, text) {
            var node = document.createElement(tag);
            if (className) node.className = className;
            if (text) node.textContent = text;
            return node;
        }

        function render(items) {
            listEl.innerHTML = '';

            if (!items.length) {
                listEl.appendChild(el('div', 'text-center text-body-secondary small py-4', 'No notifications yet'));
                return;
            }

            items.forEach(function (item) {
                var level = icons[item.level] ? item.level : 'info';
                var link = el('a', 'ua-notif-item' + (item.read ? '' : ' unread'));
                link.href = '#';

                var iconWrap = el('span', 'ua-notif-icon bg-' + level + '-subtle text-' + level);
                iconWrap.appendChild(el('i', 'bi ' + icons[level]));

                var body = el('span', 'ua-notif-body');
                body.appendChild(el('span', 'ua-notif-title', item.title));
                body.appendChild(el('span', 'ua-notif-text', item.message));
                body.appendChild(el('span', 'ua-notif-time', item.time));

                link.appendChild(iconWrap);
                link.appendChild(body);

                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    post(item.read_url)
                        .then(function (r) { return r.ok ? r.json() : {}; })
                        .then(function (data) {
                            if (data && data.url) {
                                window.location.href = data.url;
                            } else {
                                load();
                            }
                        })
                        .catch(load);
                });

                listEl.appendChild(link);
            });
        }

        function load() {
            return fetch(bell.getAttribute('data-feed'), {
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' }
            })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (data) {
                    if (!data) return;
                    setCount(data.count);
                    render(data.items);
                })
                .catch(function () {});
        }

        bell.addEventListener('show.bs.dropdown', load);

        readAllBtn.addEventListener('click', function () {
            post(bell.getAttribute('data-read-all')).then(load).catch(function () {});
        });

        // Har minute count refresh (tab visible ho tabhi)
        setInterval(function () {
            if (!document.hidden) load();
        }, 60000);
    })();
})();