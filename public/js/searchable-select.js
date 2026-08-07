(function () {
    'use strict';

    var HIDDEN_CLASS = 'is-hidden';

    function enhance(select) {
        if (!select || select.getAttribute('data-searchable') === 'on') return;
        select.setAttribute('data-searchable', 'on');

        var options = [];
        for (var i = 0; i < select.options.length; i++) {
            var opt = select.options[i];
            if (opt.value === '' && !opt.selected) continue;
            options.push(opt);
        }

        var wrap = document.createElement('div');
        wrap.className = 'bb-searchable';

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = select.className + ' bb-searchable__trigger';
        trigger.setAttribute('role', 'combobox');
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-autocomplete', 'list');

        var triggerValue = document.createElement('span');
        triggerValue.className = 'bb-searchable__value';

        var caret = document.createElement('span');
        caret.className = 'bb-searchable__caret';
        caret.setAttribute('aria-hidden', 'true');

        trigger.appendChild(triggerValue);
        trigger.appendChild(caret);

        var clear = document.createElement('button');
        clear.type = 'button';
        clear.className = 'bb-searchable__clear is-hidden';
        clear.setAttribute('aria-label', 'Clear selection');
        clear.textContent = '×';

        var popup = document.createElement('div');
        popup.className = 'bb-searchable__popup is-hidden';

        var search = document.createElement('input');
        search.type = 'text';
        search.className = 'bb-searchable__search';
        search.setAttribute('role', 'searchbox');
        search.setAttribute('aria-autocomplete', 'list');
        search.setAttribute('aria-controls', 'bb-searchable-list-' + (select.id || (select.name || 'sel')));
        search.autocomplete = 'off';
        search.placeholder = 'Search...';

        var list = document.createElement('ul');
        list.className = 'bb-searchable__list';
        list.setAttribute('role', 'listbox');
        list.setAttribute('id', search.getAttribute('aria-controls'));

        popup.appendChild(search);
        popup.appendChild(list);

        var selectedValue = select.value || '';
        var activeId = 0;

        function selectedText() {
            if (!selectedValue) return '';
            for (var j = 0; j < options.length; j++) {
                if (options[j].value === selectedValue) return options[j].textContent;
            }
            return '';
        }

        function placeholderText() {
            if (select.options.length) {
                for (var i = 0; i < select.options.length; i++) {
                    if (select.options[i].value === '') return select.options[i].textContent;
                }
            }
            return 'Select...';
        }

        function setTrigger(value) {
            triggerValue.textContent = value || placeholderText();
            trigger.classList.toggle('bb-has-value', Boolean(value));
            clear.classList.toggle(HIDDEN_CLASS, !value);
        }

        function setSelection(value) {
            selectedValue = value || '';
            select.value = value || '';
            setTrigger(selectedText() || (selectedValue ? selectedValue : ''));
        }

        function render(filter) {
            list.innerHTML = '';
            activeId = 0;
            var q = (filter || '').toLowerCase();
            var count = 0;
            options.forEach(function (opt) {
                var text = opt.textContent || '';
                if (q && text.toLowerCase().indexOf(q) === -1) return;
                var li = document.createElement('li');
                li.className = 'bb-searchable__option';
                li.setAttribute('role', 'option');
                li.setAttribute('id', list.id + '-opt-' + count);
                li.textContent = text;
                li.setAttribute('data-value', opt.value);
                li.addEventListener('mousedown', function (e) { e.preventDefault(); });
                li.addEventListener('click', function () {
                    setSelection(opt.value);
                    close();
                });
                list.appendChild(li);
                count++;
            });
            if (!count) {
                var empty = document.createElement('li');
                empty.className = 'bb-searchable__empty';
                empty.setAttribute('role', 'presentation');
                empty.textContent = 'No matches found';
                list.appendChild(empty);
            } else {
                var hint = document.createElement('li');
                hint.className = 'bb-searchable__count';
                hint.setAttribute('role', 'presentation');
                hint.textContent = count + (count === 1 ? ' result' : ' results');
                list.appendChild(hint);
            }
        }

        function activeItem() {
            return list.querySelector('li.bb-searchable__option.is-active');
        }

        function markActive(index) {
            var items = list.querySelectorAll('li.bb-searchable__option');
            if (!items.length) return;
            if (index < 0) index = items.length - 1;
            if (index >= items.length) index = 0;
            items.forEach(function (li, k) {
                li.classList.toggle('is-active', k === index);
                if (k === index) li.setAttribute('aria-selected', 'true');
                else li.removeAttribute('aria-selected');
            });
            activeId = index;
            var active = items[index];
            if (active && active.scrollIntoView) {
                active.scrollIntoView({ block: 'nearest' });
            }
            search.setAttribute('aria-activedescendant', items[index].id);
        }

        var POPUP_PAD = 56;
        var MAX_LIST = 256;
        var MIN_SPACE = 176;
        var GAP = 4;

        function positionPopup() {
            var rect = trigger.getBoundingClientRect();
            var vw = window.innerWidth || document.documentElement.clientWidth;
            var vh = window.innerHeight || document.documentElement.clientHeight;

            var spaceBelow = vh - rect.bottom - GAP;
            var spaceAbove = rect.top - GAP;

            var openUp = spaceBelow < MIN_SPACE && spaceAbove > spaceBelow;
            var available = openUp ? spaceAbove : spaceBelow;

            var listMax = Math.min(MAX_LIST, available - POPUP_PAD);
            listMax = Math.max(listMax, 40);
            list.style.maxHeight = listMax + 'px';

            var width = Math.min(rect.width, vw);
            var left = Math.min(rect.left, Math.max(0, vw - width));

            popup.style.position = 'fixed';
            popup.style.zIndex = '1100';
            popup.style.width = Math.round(width) + 'px';
            popup.style.left = Math.round(left) + 'px';

            if (openUp) {
                popup.style.top = 'auto';
                popup.style.bottom = Math.round(vh - rect.top + GAP) + 'px';
            } else {
                popup.style.top = Math.round(rect.bottom + GAP) + 'px';
                popup.style.bottom = 'auto';
            }
        }

        function open() {
            if (!popup.classList.contains(HIDDEN_CLASS)) return;
            search.value = '';
            render('');
            popup.classList.remove(HIDDEN_CLASS);
            trigger.setAttribute('aria-expanded', 'true');
            positionPopup();
            search.focus();
            markActive(0);
        }

        function close() {
            if (popup.classList.contains(HIDDEN_CLASS)) return;
            popup.classList.add(HIDDEN_CLASS);
            trigger.setAttribute('aria-expanded', 'false');
            search.removeAttribute('aria-activedescendant');
        }

        function openFromKeyboard() {
            open();
        }

        trigger.addEventListener('click', function () {
            if (popup.classList.contains(HIDDEN_CLASS)) open();
            else close();
        });

        clear.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            setSelection('');
            close();
            trigger.focus();
        });

        search.addEventListener('input', function () {
            render(search.value);
            markActive(0);
        });

        search.addEventListener('keydown', function (e) {
            var items = list.querySelectorAll('li.bb-searchable__option');
            if (e.key === 'Escape') {
                e.preventDefault();
                e.stopPropagation();
                close();
                trigger.focus();
                return;
            }
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                var step = e.key === 'ArrowDown' ? 1 : -1;
                markActive(activeId + step);
                return;
            }
            if (e.key === 'Home') {
                e.preventDefault();
                markActive(0);
                return;
            }
            if (e.key === 'End') {
                e.preventDefault();
                markActive(items.length - 1);
                return;
            }
            if (e.key === 'Enter') {
                e.preventDefault();
                var active = activeItem() || items[0];
                if (active) {
                    setSelection(active.getAttribute('data-value'));
                    close();
                    trigger.focus();
                }
                return;
            }
            if (e.key === 'Tab') {
                close();
            }
        });

        trigger.addEventListener('keydown', function (e) {
            if (popup.classList.contains(HIDDEN_CLASS)) {
                if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openFromKeyboard();
                }
                return;
            }
            if (e.key === 'Escape') {
                e.preventDefault();
                close();
                trigger.focus();
            }
        });

        window.addEventListener('resize', function () {
            if (!popup.classList.contains(HIDDEN_CLASS)) positionPopup();
        });

        window.addEventListener('scroll', function () {
            if (!popup.classList.contains(HIDDEN_CLASS)) positionPopup();
        }, true);

        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target) && !popup.contains(e.target)) close();
        });

        document.addEventListener('focusin', function (e) {
            if (!wrap.contains(e.target) && !popup.contains(e.target)) close();
        });

        select.style.display = 'none';
        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(trigger);
        wrap.appendChild(clear);
        document.body.appendChild(popup);

        setSelection(select.value || '');

        var form = select.closest('form');
        if (form && select.hasAttribute('required')) {
            form.addEventListener('submit', function (e) {
                if (!select.value) {
                    e.preventDefault();
                    trigger.classList.add('bb-searchable__invalid');
                    open();
                } else {
                    trigger.classList.remove('bb-searchable__invalid');
                }
            });
        }
    }

    function init() {
        document.querySelectorAll('select[data-searchable]').forEach(enhance);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
