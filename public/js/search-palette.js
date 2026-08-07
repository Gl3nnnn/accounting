(function () {
    'use strict';

    var palette = document.getElementById('search-palette');
    if (!palette) return;

    var trigger = document.getElementById('search-palette-trigger');
    var input = palette.querySelector('.sp-input');
    var list = palette.querySelector('.sp-list');
    var status = palette.querySelector('.sp-status');
    var wrapper = document.getElementById('wrapper');

    var links = [];
    var results = [];
    var activeIndex = -1;
    var MAX_RESULTS = 30;

    function collectIndex() {
        links = [];
        document.querySelectorAll('[data-nav-group]').forEach(function (a) {
            var label = (a.textContent || '').replace(/\s+/g, ' ').trim();
            var group = a.getAttribute('data-nav-group') || '';
            if (!label) return;
            links.push({ label: label, group: group, href: a.getAttribute('href') });
        });
    }

    function lockScroll(lock) {
        if (wrapper) wrapper.style.overflow = lock ? 'hidden' : '';
    }

    function open() {
        collectIndex();
        input.value = '';
        activeIndex = 0;
        render();
        palette.classList.remove('hidden');
        palette.classList.add('flex');
        lockScroll(true);
        setTimeout(function () { input.focus(); }, 20);
    }

    function close() {
        palette.classList.add('hidden');
        palette.classList.remove('flex');
        lockScroll(false);
    }

    function matches(link, query) {
        if (!query) return true;
        var haystack = (link.label + ' ' + link.group).toLowerCase();
        return query.toLowerCase().split(/\s+/).every(function (token) {
            return haystack.indexOf(token) !== -1;
        });
    }

    function render() {
        var query = input.value.trim();
        results = query ? links.filter(function (l) { return matches(l, query); }) : links;
        if (activeIndex >= results.length) activeIndex = results.length - 1;
        if (activeIndex < 0 && results.length) activeIndex = 0;

        list.innerHTML = '';

        if (!results.length) {
            var none = document.createElement('div');
            none.className = 'px-4 py-8 text-center text-sm font-medium text-slate-500';
            none.textContent = 'No matches found';
            list.appendChild(none);
            status.textContent = '';
            return;
        }

        var frag = document.createDocumentFragment();
        var shown = results.slice(0, MAX_RESULTS);
        shown.forEach(function (link, i) {
            var a = document.createElement('a');
            a.href = link.href;
            a.className = 'flex items-center justify-between gap-3 rounded-lg px-3 py-2 text-sm font-semibold transition-colors duration-100 ' +
                (i === activeIndex ? 'bg-sky-100 text-sky-950' : 'text-slate-700 hover:bg-sky-50 hover:text-sky-950');

            var left = document.createElement('span');
            left.className = 'min-w-0 truncate';
            left.textContent = link.label;

            var right = document.createElement('span');
            right.className = 'shrink-0 rounded-md bg-sky-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-sky-700 ring-1 ring-sky-100';
            right.textContent = link.group;

            a.appendChild(left);
            a.appendChild(right);
            a.addEventListener('click', close);
            frag.appendChild(a);
        });
        list.appendChild(frag);

        status.textContent = results.length + (results.length === 1 ? ' result' : ' results');
    }

    function move(delta) {
        if (!results.length) return;
        activeIndex = (activeIndex + delta + results.length) % results.length;
        render();
        var active = list.querySelector('.bg-sky-100');
        if (active && active.scrollIntoView) active.scrollIntoView({ block: 'nearest' });
    }

    input.addEventListener('input', function () {
        activeIndex = 0;
        render();
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            move(1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            move(-1);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            var active = list.querySelector('.bg-sky-100') || list.querySelector('a');
            if (active) active.click();
        } else if (e.key === 'Escape') {
            e.preventDefault();
            close();
        }
    });

    palette.addEventListener('click', function (e) {
        if (e.target.closest('[data-sp-close]')) close();
    });

    if (trigger) {
        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            open();
        });
    }

    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (palette.classList.contains('hidden')) open();
            else close();
        }
    });
})();
