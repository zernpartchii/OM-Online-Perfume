/* OM Perfume Online — admin interactions (vanilla JS, no dependencies except optional Chart.js). */
(function () {
    'use strict';

    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
    const root = document.documentElement;
    const body = document.body;
    const desktop = window.matchMedia('(min-width: 1025px)');

    /* ------------------------------------------------------------------ */
    /* Sidebar: collapse on desktop (remembered), drawer on mobile         */
    /* ------------------------------------------------------------------ */
    $$('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (desktop.matches) {
                const collapsed = root.classList.toggle('sidebar-collapsed');
                try { localStorage.setItem('om-admin-sidebar', collapsed ? 'collapsed' : 'open'); } catch (e) { /* ignore */ }
                btn.setAttribute('aria-expanded', String(!collapsed));
            } else {
                setDrawer(!body.classList.contains('sidebar-open'));
            }
        });
    });

    function setDrawer(open) {
        body.classList.toggle('sidebar-open', open);
        $$('.menu-toggle-mobile').forEach((b) => b.setAttribute('aria-expanded', String(open)));
        if (open) {
            const first = $('.sidebar .nav-link');
            first && first.focus();
        }
    }

    const overlay = $('.sidebar-overlay');
    overlay && overlay.addEventListener('click', () => setDrawer(false));
    desktop.addEventListener('change', () => setDrawer(false));

    // Collapsible nav groups (remembered).
    $$('[data-nav-group]').forEach((btn) => {
        const key = 'om-admin-group-' + btn.dataset.navGroup;
        try {
            if (localStorage.getItem(key) === 'closed' && !btn.nextElementSibling.querySelector('.active')) {
                btn.setAttribute('aria-expanded', 'false');
            }
        } catch (e) { /* ignore */ }
        btn.addEventListener('click', () => {
            const open = btn.getAttribute('aria-expanded') !== 'false';
            btn.setAttribute('aria-expanded', String(!open));
            try { localStorage.setItem(key, open ? 'closed' : 'open'); } catch (e) { /* ignore */ }
        });
    });

    /* ------------------------------------------------------------------ */
    /* Dropdowns                                                          */
    /* ------------------------------------------------------------------ */
    function closeDropdowns(except) {
        $$('.dropdown.open').forEach((d) => {
            if (d !== except) {
                d.classList.remove('open');
                const t = $('[data-dropdown-toggle]', d);
                t && t.setAttribute('aria-expanded', 'false');
            }
        });
    }

    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('[data-dropdown-toggle]');
        if (toggle) {
            e.preventDefault();
            const dd = toggle.closest('.dropdown');
            const open = !dd.classList.contains('open');
            closeDropdowns(dd);
            dd.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', String(open));
            if (open) {
                const first = $('.dropdown-menu a, .dropdown-menu button', dd);
                first && setTimeout(() => first.focus(), 30);
            }
            return;
        }
        if (!e.target.closest('.dropdown-menu')) closeDropdowns();
    });

    document.addEventListener('keydown', (e) => {
        const menu = e.target.closest && e.target.closest('.dropdown.open .dropdown-menu');
        if (menu && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) {
            e.preventDefault();
            const items = $$('a, button', menu).filter((el) => !el.disabled);
            const i = items.indexOf(document.activeElement);
            const next = e.key === 'ArrowDown' ? (i + 1) % items.length : (i - 1 + items.length) % items.length;
            items[next] && items[next].focus();
        }
        if (e.key === 'Escape') {
            const open = $('.dropdown.open');
            if (open) {
                closeDropdowns();
                const t = $('[data-dropdown-toggle]', open);
                t && t.focus();
            } else if (body.classList.contains('sidebar-open')) {
                setDrawer(false);
            }
        }
    });

    /* ------------------------------------------------------------------ */
    /* Modals                                                             */
    /* ------------------------------------------------------------------ */
    let lastFocus = null;

    function openModal(modal) {
        lastFocus = document.activeElement;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        body.classList.add('modal-open');
        const focusable = $('[data-autofocus]', modal) || $('button, a, input, select, textarea', modal);
        focusable && setTimeout(() => focusable.focus(), 40);
    }

    function closeModal(modal) {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        if (!$('.modal.open')) body.classList.remove('modal-open');
        lastFocus && lastFocus.focus && lastFocus.focus();
    }

    document.addEventListener('click', (e) => {
        const opener = e.target.closest('[data-modal-open]');
        if (opener) {
            const modal = $(opener.dataset.modalOpen);
            if (modal) {
                e.preventDefault();
                fillModal(modal, opener);
                openModal(modal);
            }
            return;
        }
        const closer = e.target.closest('[data-modal-close]');
        if (closer) {
            closeModal(closer.closest('.modal'));
            return;
        }
        if (e.target.classList && e.target.classList.contains('modal')) closeModal(e.target);
    });

    document.addEventListener('keydown', (e) => {
        const modal = $('.modal.open');
        if (!modal) return;
        if (e.key === 'Escape') {
            e.stopPropagation();
            closeModal(modal);
        }
        if (e.key === 'Tab') {
            const items = $$('a[href], button:not([disabled]), input:not([type=hidden]), select, textarea, [tabindex]:not([tabindex="-1"])', modal)
                .filter((el) => el.offsetParent !== null);
            if (!items.length) return;
            const first = items[0];
            const last = items[items.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });

    // Fill [data-field="x"] elements in a modal from data-x attributes on the opener.
    function fillModal(modal, opener) {
        $$('[data-field]', modal).forEach((el) => {
            const value = opener.dataset[el.dataset.field] || '';
            if (el.tagName === 'IMG') {
                el.src = value;
                const wrap = el.closest('[data-field-wrap]');
                wrap && (wrap.hidden = !value);
            } else if (el.tagName === 'A') {
                el.href = el.dataset.prefix ? el.dataset.prefix + value : value;
                if (el.dataset.text !== undefined) el.textContent = value;
            } else if (el.tagName === 'FORM') {
                el.action = value;
            } else {
                el.textContent = value;
            }
        });
    }

    /* ------------------------------------------------------------------ */
    /* Confirmation dialog for destructive / important actions            */
    /* ------------------------------------------------------------------ */
    const confirmModal = $('#confirm-modal');
    let pendingForm = null;

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form.matches('form[data-confirm]') || form.dataset.confirmed === '1' || !confirmModal) return;
        e.preventDefault();
        pendingForm = form;
        $('[data-confirm-title]', confirmModal).textContent = form.dataset.confirmTitle || 'Are you sure?';
        $('[data-confirm-text]', confirmModal).textContent = form.dataset.confirm;
        const danger = form.dataset.confirmVariant === 'danger';
        const ok = $('[data-confirm-ok]', confirmModal);
        ok.textContent = form.dataset.confirmButton || 'Confirm';
        ok.className = 'btn ' + (danger ? 'btn-danger' : 'btn-primary');
        $('.confirm-icon', confirmModal).className = 'confirm-icon' + (danger ? ' danger' : '');
        $('.confirm-icon i', confirmModal).className = 'bi ' + (danger ? 'bi-trash3' : 'bi-question-lg');
        openModal(confirmModal);
    }, true);

    if (confirmModal) {
        $('[data-confirm-ok]', confirmModal).addEventListener('click', () => {
            if (!pendingForm) return;
            const form = pendingForm;
            pendingForm = null;
            form.dataset.confirmed = '1';
            closeModal(confirmModal);
            if (typeof form.requestSubmit === 'function') form.requestSubmit();
            else { markLoading(form); form.submit(); }
        });
    }

    /* ------------------------------------------------------------------ */
    /* Loading state on submit                                            */
    /* ------------------------------------------------------------------ */
    function markLoading(form) {
        const btn = form.querySelector('[type=submit]');
        if (btn) {
            btn.classList.add('is-loading');
            btn.setAttribute('aria-busy', 'true');
        }
    }

    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;
        if (e.target.matches('form[data-loading], form[data-confirm]')) markLoading(e.target);
    });

    // Restore buttons when navigating back (bfcache).
    window.addEventListener('pageshow', () => {
        $$('.is-loading').forEach((b) => { b.classList.remove('is-loading'); b.removeAttribute('aria-busy'); });
        $$('form[data-confirmed]').forEach((f) => delete f.dataset.confirmed);
    });

    /* ------------------------------------------------------------------ */
    /* Filters: auto-submit selects, per-page selector                    */
    /* ------------------------------------------------------------------ */
    $$('[data-autosubmit]').forEach((el) => {
        el.addEventListener('change', () => {
            const form = el.form || el.closest('form');
            if (form) {
                const page = form.querySelector('input[name=page]');
                page && page.remove();
                form.requestSubmit ? form.requestSubmit() : form.submit();
            }
        });
    });

    $$('[data-per-page]').forEach((select) => {
        select.addEventListener('change', () => {
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', select.value);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        });
    });

    /* ------------------------------------------------------------------ */
    /* Toasts                                                             */
    /* ------------------------------------------------------------------ */
    function dismiss(toast) {
        toast.classList.add('leaving');
        setTimeout(() => toast.remove(), 220);
    }

    $$('.toast').forEach((toast) => {
        const close = $('[data-toast-close]', toast);
        close && close.addEventListener('click', () => dismiss(toast));
        const timeout = toast.classList.contains('error') ? 9000 : 5000;
        let timer = setTimeout(() => dismiss(toast), timeout);
        toast.addEventListener('mouseenter', () => clearTimeout(timer));
        toast.addEventListener('mouseleave', () => { timer = setTimeout(() => dismiss(toast), 2500); });
    });

    /* ------------------------------------------------------------------ */
    /* Image upload previews                                              */
    /* ------------------------------------------------------------------ */
    $$('[data-upload]').forEach((zone) => {
        const input = $('input[type=file]', zone);
        const img = $('img.preview', zone);
        const name = $('.upload-name', zone);
        const original = img ? img.getAttribute('src') : '';

        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (file && file.type.startsWith('image/') && img) {
                img.src = URL.createObjectURL(file);
                zone.classList.add('has-preview');
            }
            if (name) name.textContent = file ? file.name + ' · ' + Math.round(file.size / 1024) + ' KB' : '';
        });
        ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.add('is-dragover')));
        ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.remove('is-dragover')));

        const form = zone.closest('form');
        form && form.addEventListener('reset', () => {
            setTimeout(() => {
                if (img) {
                    if (original) { img.src = original; } else { img.removeAttribute('src'); zone.classList.remove('has-preview'); }
                }
                if (name) name.textContent = '';
            });
        });
    });

    $$('[data-gallery-input]').forEach((input) => {
        const target = $(input.dataset.galleryInput);
        input.addEventListener('change', () => {
            if (!target) return;
            target.innerHTML = '';
            Array.from(input.files || []).slice(0, 8).forEach((file) => {
                if (!file.type.startsWith('image/')) return;
                const tile = document.createElement('div');
                tile.className = 'thumb-tile';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                tile.appendChild(img);
                target.appendChild(tile);
            });
            target.hidden = !target.children.length;
        });
        const form = input.closest('form');
        form && form.addEventListener('reset', () => setTimeout(() => { if (target) { target.innerHTML = ''; target.hidden = true; } }));
    });

    /* ------------------------------------------------------------------ */
    /* Charts (Chart.js, loaded only on pages that need it)               */
    /* ------------------------------------------------------------------ */
    if (window.Chart) {
        const currency = body.dataset.currency || '';
        const fmtMoney = (v) => currency + Number(v).toLocaleString(undefined, { maximumFractionDigits: 0 });
        Chart.defaults.font.family = getComputedStyle(body).fontFamily;
        Chart.defaults.font.size = 12;
        Chart.defaults.color = '#78716c';
        Chart.defaults.borderColor = '#efedeb';

        $$('canvas[data-chart]').forEach((canvas) => {
            let cfg;
            try { cfg = JSON.parse(canvas.dataset.chart); } catch (e) { return; }
            const money = cfg.money !== false;
            const datasets = cfg.datasets.map((d) => Object.assign({
                borderWidth: d.type === 'line' ? 2 : 0,
                borderRadius: d.type === 'line' ? 0 : 4,
                maxBarThickness: 36,
                tension: 0.3,
                pointRadius: 0,
                pointHoverRadius: 4,
            }, d));

            new Chart(canvas, {
                type: cfg.type || 'bar',
                data: { labels: cfg.labels, datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: datasets.length > 1, position: 'bottom', labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true } },
                        tooltip: {
                            backgroundColor: '#1c1917', padding: 10, cornerRadius: 8, displayColors: datasets.length > 1,
                            callbacks: {
                                label: (ctx) => {
                                    const isMoney = ctx.dataset.yAxisID !== 'y1' && money;
                                    return (ctx.dataset.label ? ctx.dataset.label + ': ' : '') + (isMoney ? fmtMoney(ctx.parsed.y) : ctx.parsed.y);
                                },
                            },
                        },
                    },
                    scales: Object.assign({
                        x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 12 } },
                        y: { beginAtZero: true, grace: '5%', ticks: { callback: (v) => (money ? fmtMoney(v) : v), maxTicksLimit: 6 } },
                    }, datasets.some((d) => d.yAxisID === 'y1') ? {
                        y1: { position: 'right', beginAtZero: true, grid: { display: false }, ticks: { precision: 0, maxTicksLimit: 6 } },
                    } : {}),
                },
            });
        });
    }
})();
