// Asset Inventory System Main Client JS

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sidebar Toggle Mobile (drawer + backdrop)
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (sidebarToggle && sidebar) {
        const setDrawer = (open) => {
            sidebar.classList.toggle('open', open);
            if (backdrop) backdrop.classList.toggle('show', open);
        };
        sidebarToggle.addEventListener('click', () => setDrawer(!sidebar.classList.contains('open')));
        if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));
        sidebar.querySelectorAll('.nav-link, .footer-link').forEach(a =>
            a.addEventListener('click', () => setDrawer(false)));
    }

    // 1b. User Account Dropdown (Profil / Keluar)
    const userBtn = document.getElementById('userMenuButton');
    const userMenu = document.getElementById('userMenuDropdown');
    if (userBtn && userMenu) {
        userBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            userMenu.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
            if (!userMenu.contains(e.target) && e.target !== userBtn) {
                userMenu.classList.add('hidden');
            }
        });
    }

    // 2. Notification Dropdown Toggle
    const notifBtn = document.getElementById('notifButton');
    const notifDropdown = document.getElementById('notifDropdown');
    if (notifBtn && notifDropdown) {
        notifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            notifDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
            if (!notifDropdown.contains(e.target) && e.target !== notifBtn) {
                notifDropdown.classList.add('hidden');
            }
        });
    }

    // 3. Global Search with Shortcut "/" (UI-01)
    const searchInput = document.getElementById('globalSearchInput');
    const searchDropdown = document.getElementById('searchResultsDropdown');

    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && document.activeElement !== searchInput && !['input', 'textarea'].includes(document.activeElement.tagName.toLowerCase())) {
            e.preventDefault();
            if (searchInput) searchInput.focus();
        }
    });

    let debounceTimer;
    if (searchInput && searchDropdown) {
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            const query = searchInput.value.trim();
            if (query.length < 2) {
                searchDropdown.classList.add('hidden');
                searchDropdown.innerHTML = '';
                return;
            }

            debounceTimer = setTimeout(() => {
                fetch(`/api/search?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        searchDropdown.innerHTML = '';
                        if (data.length === 0) {
                            searchDropdown.innerHTML = `<div class="p-3 text-muted text-center small" style="padding: 12px; color: #64748b; font-size: 13px;">Tidak ada aset atau PIC yang cocok</div>`;
                        } else {
                            data.forEach(item => {
                                const link = document.createElement('a');
                                link.className = 'search-result-item';
                                link.href = `/assets/${item.id}`;
                                const title = document.createElement('div');
                                title.className = 'search-result-title';
                                title.textContent = item.title;
                                const sub = document.createElement('div');
                                sub.className = 'search-result-sub';
                                sub.textContent = item.sub;
                                link.append(title, sub);
                                searchDropdown.appendChild(link);
                            });
                        }
                        searchDropdown.classList.remove('hidden');
                    })
                    .catch(err => console.error(err));
            }, 250);
        });

        document.addEventListener('click', (e) => {
            if (!searchDropdown.contains(e.target) && e.target !== searchInput) {
                searchDropdown.classList.add('hidden');
            }
        });
    }
});

// Helper open/close modal
function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('hidden');
    if (!el._closable) {
        el._closable = true;
        // klik area gelap di luar dialog -> tutup
        el.addEventListener('mousedown', function (e) {
            if (e.target === el) closeModal(id);
        });
        el.addEventListener('touchstart', function (e) {
            if (e.target === el) closeModal(id);
        }, { passive: true });
    }
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('hidden');
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay:not(.hidden)').forEach(function (m) {
            closeModal(m.id);
        });
    }
});
