/* Ubah <select data-searchable> menjadi input ketik-cari dengan daftar pilihan.
   Tanpa JavaScript, select asli tetap dipakai seperti biasa. */
(function () {
    'use strict';

    function init(select) {
        if (select.dataset.ssReady === '1') return;
        select.dataset.ssReady = '1';

        const options = Array.from(select.options).map(o => ({
            value: o.value,
            label: (o.textContent || '').trim().replace(/\s+/g, ' '),
            desc: (o.dataset.desc || '').trim(),
            disabled: o.disabled
        }));

        const emptyOption = options.find(o => o.value === '');
        const placeholder = select.dataset.placeholder ||
            (emptyOption ? emptyOption.label.replace(/^[-–—\s]+|[-–—\s]+$/g, '') : 'Ketik untuk mencari...');

        const wrap = document.createElement('div');
        wrap.className = 'ss-wrap';
        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);

        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control ss-input';
        input.placeholder = placeholder;
        input.autocomplete = 'off';
        input.spellcheck = false;
        input.setAttribute('role', 'combobox');
        input.setAttribute('aria-expanded', 'false');
        input.setAttribute('aria-autocomplete', 'list');
        if (select.required) input.required = true;

        const icon = document.createElement('i');
        icon.className = 'fa-solid fa-magnifying-glass ss-icon';
        icon.setAttribute('aria-hidden', 'true');

        const clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 'ss-clear';
        clearBtn.setAttribute('aria-label', 'Kosongkan pilihan');
        clearBtn.tabIndex = -1;
        clearBtn.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';

        const list = document.createElement('div');
        list.className = 'ss-list';
        list.setAttribute('role', 'listbox');

        wrap.append(input, icon, clearBtn, list);
        select.classList.add('ss-native');
        select.tabIndex = -1;

        let filtered = [];
        let hl = -1;

        const current = () => options.find(o => o.value === select.value && o.value !== '') || null;

        function fireChange() {
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function syncView() {
            const option = current();
            wrap.classList.toggle('has-value', !!option);
        }

        function setValue(value, label) {
            const changed = select.value !== value;
            select.value = value;
            input.value = label;
            input.setCustomValidity('');
            syncView();
            if (changed) fireChange();
        }

        function syncFromSelect() {
            const option = current();
            input.value = option ? option.label : '';
            input.setCustomValidity('');
            syncView();
        }

        function close() {
            list.classList.remove('open');
            input.setAttribute('aria-expanded', 'false');
            hl = -1;
        }

        function filterOptions(text) {
            const tokens = text.trim().toLowerCase().split(/\s+/).filter(Boolean);
            return options
                .filter(o => o.value !== '' && !o.disabled)
                .filter(o => {
                    if (!tokens.length) return true;
                    const hay = (o.label + ' ' + o.desc).toLowerCase();
                    return tokens.every(t => hay.includes(t));
                })
                .slice(0, 60);
        }

        function render() {
            const hasAnyOption = options.some(o => o.value !== '');
            filtered = filterOptions(input.value);

            list.textContent = '';
            if (!filtered.length) {
                const empty = document.createElement('div');
                empty.className = 'ss-empty';
                empty.textContent = hasAnyOption ? 'Tidak ada pilihan yang cocok.' : 'Belum ada pilihan tersedia.';
                list.appendChild(empty);
            } else {
                filtered.forEach(o => {
                    const row = document.createElement('div');
                    row.className = 'ss-opt';
                    row.setAttribute('role', 'option');

                    const label = document.createElement('div');
                    label.className = 'ss-opt-label';
                    label.textContent = o.label;
                    row.appendChild(label);

                    if (o.desc) {
                        const desc = document.createElement('div');
                        desc.className = 'ss-opt-desc';
                        desc.textContent = o.desc;
                        row.appendChild(desc);
                    }

                    row.addEventListener('mousedown', e => {
                        e.preventDefault();
                        pick(o);
                    });
                    list.appendChild(row);
                });
            }

            list.classList.add('open');
            input.setAttribute('aria-expanded', 'true');
            hl = -1;
        }

        function highlight(index) {
            hl = index;
            Array.from(list.children).forEach((el, i) => {
                if (el.classList.contains('ss-opt')) el.classList.toggle('hl', i === index);
            });
            const el = list.children[index];
            if (el && el.scrollIntoView) el.scrollIntoView({ block: 'nearest' });
        }

        function pick(option) {
            setValue(option.value, option.label);
            close();
        }

        function handleTyping() {
            const typed = input.value.trim();
            const exact = typed
                ? options.find(o => o.value !== '' && o.label.toLowerCase() === typed.toLowerCase())
                : null;

            if (exact) {
                const changed = select.value !== exact.value;
                select.value = exact.value;
                syncView();
                input.setCustomValidity('');
                if (changed) fireChange();
            } else {
                if (select.value !== '') {
                    select.value = '';
                    syncView();
                    fireChange();
                }
                input.setCustomValidity(typed ? 'Pilih salah satu opsi dari daftar.' : '');
            }
            render();
        }

        input.addEventListener('focus', render);
        input.addEventListener('click', () => {
            if (!list.classList.contains('open')) render();
        });
        input.addEventListener('input', handleTyping);

        input.addEventListener('keydown', e => {
            if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey && select.value) {
                input.value = '';
                select.value = '';
                syncView();
                fireChange();
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (!list.classList.contains('open')) {
                    render();
                } else if (filtered.length) {
                    highlight(Math.min(hl + 1, filtered.length - 1));
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (filtered.length) highlight(Math.max(hl - 1, 0));
            } else if (e.key === 'Enter') {
                if (list.classList.contains('open') && filtered.length) {
                    e.preventDefault();
                    const typed = input.value.trim().toLowerCase();
                    const exact = filtered.find(o => o.label.toLowerCase() === typed);
                    pick(exact || filtered[Math.max(hl, 0)]);
                }
            } else if (e.key === 'Escape') {
                close();
            } else if (e.key === 'Tab') {
                close();
            }
        });

        input.addEventListener('blur', () => {
            setTimeout(() => {
                close();
                if (select.value) {
                    syncFromSelect();
                } else if (input.value.trim()) {
                    input.value = '';
                    input.setCustomValidity('');
                    syncView();
                }
            }, 120);
        });

        clearBtn.addEventListener('mousedown', e => e.preventDefault());
        clearBtn.addEventListener('click', () => {
            setValue('', '');
            input.focus();
        });

        syncFromSelect();
    }

    document.querySelectorAll('select[data-searchable]').forEach(init);
})();
