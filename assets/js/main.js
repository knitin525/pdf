/**
 * Oltag-PDF - Global Interactions & Dynamic Dashboard
 */

window.showToast = function (message, type = 'info') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast-item toast-${type}`;
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(8px)';
        toast.style.transition = 'all 0.2s ease';
        setTimeout(() => toast.remove(), 220);
    }, 3600);
};

document.addEventListener('DOMContentLoaded', () => {
    // 1. Theme Management (Light / Dark Mode Toggle)
    const themeToggleBtn = document.getElementById('theme-toggle');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)');

    const storedTheme = localStorage.getItem('oltag-pdf_theme');
    if (storedTheme === 'light') {
        document.body.classList.add('light-theme');
    } else if (storedTheme === 'dark') {
        document.body.classList.remove('light-theme');
    } else if (!systemPrefersDark.matches) {
        document.body.classList.add('light-theme');
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            document.body.classList.toggle('light-theme');
            const theme = document.body.classList.contains('light-theme') ? 'light' : 'dark';
            localStorage.setItem('oltag-pdf_theme', theme);
        });
    }

    // 2. Homepage Tool Search, Voice Search & Filter Logic
    const searchInput = document.getElementById('global-search');
    const voiceBtn = document.getElementById('voice-search-btn');
    const filterButtons = document.querySelectorAll('.category-filter-bar .filter-btn');
    const toolCards = document.querySelectorAll('.tool-card[data-name]');
    const emptyState = document.getElementById('tools-empty-state');
    const clearSearchBtn = document.getElementById('clear-search-btn');

    function applySearch(query) {
        const q = query.toLowerCase().trim();
        if (searchInput && searchInput.value !== query) searchInput.value = query;

        if (q !== '') {
            filterButtons.forEach((btn) => btn.classList.remove('active'));
            const allBtn = document.querySelector('.category-filter-bar [data-filter="all"]');
            if (allBtn) allBtn.classList.add('active');
        }

        let visibleCount = 0;
        toolCards.forEach((card) => {
            const name = (card.dataset.name || '').toLowerCase();
            const desc = (card.dataset.desc || '').toLowerCase();
            const match = q === '' || name.includes(q) || desc.includes(q);
            card.style.display = match ? 'flex' : 'none';
            if (match) visibleCount++;
        });

        if (emptyState) {
            emptyState.classList.toggle('d-none', visibleCount > 0);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', (e) => applySearch(e.target.value));
    }

    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', () => applySearch(''));
    }

    if (voiceBtn && searchInput) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        voiceBtn.addEventListener('click', () => {
            if (!SpeechRecognition) {
                window.showToast('Voice search is not supported in this browser.', 'info');
                searchInput.focus();
                return;
            }
            const rec = new SpeechRecognition();
            rec.lang = 'en-US';
            rec.interimResults = false;
            voiceBtn.classList.add('listening');
            rec.onresult = (event) => {
                const transcript = event.results[0][0].transcript;
                applySearch(transcript);
            };
            rec.onerror = () => voiceBtn.classList.remove('listening');
            rec.onend = () => voiceBtn.classList.remove('listening');
            rec.start();
        });
    }

    // Keyboard shortcut: '/' or Ctrl+K to focus search, Escape to clear
    document.addEventListener('keydown', (e) => {
        const activeTag = document.activeElement?.tagName;
        const isTyping = activeTag === 'INPUT' || activeTag === 'TEXTAREA' || activeTag === 'SELECT';

        if (((e.key === '/' && !isTyping) || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k')) && searchInput) {
            e.preventDefault();
            searchInput.focus();
        } else if (e.key === 'Escape' && document.activeElement === searchInput) {
            applySearch('');
            searchInput.blur();
        }
    });

    if (filterButtons.length > 0) {
        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';

                filterButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.dataset.filter;
                let visibleCount = 0;
                toolCards.forEach((card) => {
                    const match = filter === 'all' || card.dataset.category === filter;
                    card.style.display = match ? 'flex' : 'none';
                    if (match) visibleCount++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('d-none', visibleCount > 0);
                }
            });
        });
    }

    // 3. Scroll to Top Floating Button
    const scrollTopBtn = document.getElementById('scroll-top');
    if (scrollTopBtn) {
        window.addEventListener('scroll', () => {
            scrollTopBtn.classList.toggle('visible', window.scrollY > 300);
        });

        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 4. Newsletter Form
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const emailInput = newsletterForm.querySelector('.newsletter-input');
            const email = emailInput.value.trim();
            if (email) {
                window.showToast(`Subscribed! Updates will be sent to ${email}.`, 'success');
                emailInput.value = '';
            }
        });
    }
});


// 5. Mega-Menu Hover Grace Delay & Click Toggle
document.addEventListener('DOMContentLoaded', () => {
    const dropdowns = document.querySelectorAll('.nav-dropdown');
    dropdowns.forEach((dropdown) => {
        let closeTimer = null;
        const trigger = dropdown.querySelector('.nav-dropdown-trigger');

        dropdown.addEventListener('mouseenter', () => {
            clearTimeout(closeTimer);
            dropdowns.forEach((other) => {
                if (other !== dropdown) other.classList.remove('open');
            });
            dropdown.classList.add('open');
        });

        dropdown.addEventListener('mouseleave', () => {
            closeTimer = setTimeout(() => {
                dropdown.classList.remove('open');
            }, 180);
        });

        if (trigger) {
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = dropdown.classList.contains('open');
                dropdowns.forEach((other) => other.classList.remove('open'));
                if (!isOpen) dropdown.classList.add('open');
            });
        }
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.nav-dropdown')) {
            dropdowns.forEach((d) => d.classList.remove('open'));
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            dropdowns.forEach((d) => d.classList.remove('open'));
        }
    });
});
