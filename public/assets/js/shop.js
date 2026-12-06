/* OM Perfume Online — storefront interactions (no dependencies). */
(function () {
    'use strict';

    const $ = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
    const body = document.body;
    const csrf = $('meta[name="csrf-token"]')?.getAttribute('content');
    const isAuth = body.dataset.auth === '1';
    const routes = {
        cart: body.dataset.cartUrl,
        checkout: body.dataset.checkoutUrl,
    };

    /* ------------------------------------------------------------------ */
    /* HTTP                                                                */
    /* ------------------------------------------------------------------ */
    async function request(url, { method = 'GET', data = null } = {}) {
        const opts = {
            method,
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
            credentials: 'same-origin',
        };
        if (data instanceof FormData) {
            opts.body = data;
        } else if (data) {
            opts.headers['Content-Type'] = 'application/json';
            opts.body = JSON.stringify(data);
        }

        let res;
        try {
            res = await fetch(url, opts);
        } catch (e) {
            throw { message: 'We could not reach the store. Please check your connection and try again.' };
        }

        let json = {};
        try { json = await res.json(); } catch (e) { /* non-JSON */ }

        if (res.status === 419) {
            throw { status: 419, message: 'Your session expired. Please refresh the page and try again.' };
        }
        if (!res.ok) {
            const firstError = json.errors ? Object.values(json.errors)[0][0] : null;
            throw { status: res.status, errors: json.errors || {}, message: json.message && res.status !== 422 ? json.message : (firstError || 'Something went wrong. Please try again.'), data: json };
        }
        return json;
    }

    function setLoading(btn, on) {
        if (!btn) return;
        btn.classList.toggle('is-loading', on);
        btn.disabled = on;
        if (on && !btn.querySelector('.spinner')) {
            const s = document.createElement('span');
            s.className = 'spinner';
            s.setAttribute('aria-hidden', 'true');
            btn.prepend(s);
        }
    }

    /* ------------------------------------------------------------------ */
    /* Toasts                                                              */
    /* ------------------------------------------------------------------ */
    const toastRoot = $('#toasts');
    function toast(message, type = 'success', link = null) {
        if (!toastRoot || !message) return;
        const el = document.createElement('div');
        el.className = 'toast' + (type === 'error' ? ' toast-error' : '');
        el.setAttribute('role', type === 'error' ? 'alert' : 'status');
        const icon = type === 'error' ? 'bi-exclamation-circle' : (type === 'info' ? 'bi-info-circle' : 'bi-check2-circle');
        el.innerHTML = `<i class="bi ${icon}" aria-hidden="true"></i><div class="toast-body"></div><button type="button" class="toast-close" aria-label="Dismiss">&times;</button>`;
        const bodyEl = el.querySelector('.toast-body');
        bodyEl.textContent = message;
        if (link) {
            const a = document.createElement('a');
            a.href = link.href;
            a.textContent = link.label;
            bodyEl.append(' ', a);
        }
        const close = () => { el.classList.add('is-leaving'); setTimeout(() => el.remove(), 300); };
        el.querySelector('.toast-close').addEventListener('click', close);
        toastRoot.append(el);
        setTimeout(close, type === 'error' ? 7000 : 4500);
    }
    window.shopToast = toast;

    $$('[data-flash]').forEach(el => toast(el.dataset.message, el.dataset.flash));

    /* ------------------------------------------------------------------ */
    /* Header, search, drawer, account menu                                */
    /* ------------------------------------------------------------------ */
    const header = $('.site-header');
    const onScroll = () => header && header.classList.toggle('is-scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const searchPanel = $('#search-panel');
    $$('[data-search-toggle]').forEach(btn => btn.addEventListener('click', () => {
        const open = !searchPanel.classList.contains('is-open');
        searchPanel.classList.toggle('is-open', open);
        btn.setAttribute('aria-expanded', open);
        if (open) setTimeout(() => $('input', searchPanel)?.focus(), 50);
    }));

    const backdrop = $('#drawer-backdrop');
    const drawer = $('#mobile-drawer');
    function openDrawer(el) {
        el.classList.add('is-open');
        backdrop.classList.add('is-open');
        body.classList.add('is-locked');
        backdrop.onclick = () => closeDrawer(el);
    }
    function closeDrawer(el) {
        el.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        body.classList.remove('is-locked');
    }
    $$('[data-drawer-open]').forEach(b => b.addEventListener('click', () => openDrawer(drawer)));
    $$('[data-drawer-close]').forEach(b => b.addEventListener('click', () => closeDrawer(drawer)));

    $$('.account-menu').forEach(menu => {
        const trigger = $('[data-account-toggle]', menu);
        trigger?.addEventListener('click', e => {
            e.stopPropagation();
            const open = !menu.classList.contains('is-open');
            menu.classList.toggle('is-open', open);
            trigger.setAttribute('aria-expanded', open);
        });
    });

    document.addEventListener('click', e => {
        $$('.account-menu.is-open').forEach(m => { if (!m.contains(e.target)) m.classList.remove('is-open'); });
        if (searchPanel?.classList.contains('is-open') && !searchPanel.contains(e.target) && !e.target.closest('[data-search-toggle]')) {
            searchPanel.classList.remove('is-open');
        }
    });

    document.addEventListener('keydown', e => {
        if (e.key !== 'Escape') return;
        searchPanel?.classList.remove('is-open');
        $$('.account-menu.is-open').forEach(m => m.classList.remove('is-open'));
        if (drawer?.classList.contains('is-open')) closeDrawer(drawer);
        const filters = $('#filters');
        if (filters?.classList.contains('is-open')) closeDrawer(filters);
        closeModal();
    });

    /* ------------------------------------------------------------------ */
    /* Cart count                                                          */
    /* ------------------------------------------------------------------ */
    function setCartCount(count) {
        $$('[data-cart-count]').forEach(el => {
            el.textContent = count;
            el.classList.toggle('is-empty', !count);
            el.classList.remove('bump');
            void el.offsetWidth;
            el.classList.add('bump');
            setTimeout(() => el.classList.remove('bump'), 300);
        });
    }

    /* ------------------------------------------------------------------ */
    /* Quantity steppers                                                   */
    /* ------------------------------------------------------------------ */
    function syncStepper(wrap) {
        const input = $('input', wrap);
        const min = parseInt(input.min || '1', 10);
        const max = parseInt(input.max || '99', 10);
        let val = parseInt(input.value, 10);
        if (isNaN(val) || val < min) val = min;
        if (val > max) val = max;
        input.value = val;
        $('[data-qty-dec]', wrap).disabled = val <= min;
        $('[data-qty-inc]', wrap).disabled = val >= max;
        return val;
    }
    $$('[data-qty]').forEach(wrap => {
        const input = $('input', wrap);
        syncStepper(wrap);
        $('[data-qty-dec]', wrap).addEventListener('click', () => {
            input.value = parseInt(input.value, 10) - 1;
            syncStepper(wrap);
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
        $('[data-qty-inc]', wrap).addEventListener('click', () => {
            const max = parseInt(input.max || '99', 10);
            if (parseInt(input.value, 10) >= max) {
                toast(`Only ${max} available.`, 'info');
                return;
            }
            input.value = parseInt(input.value, 10) + 1;
            syncStepper(wrap);
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
        input.addEventListener('blur', () => syncStepper(wrap));
    });

    /* ------------------------------------------------------------------ */
    /* Add to cart (cards, product page, wishlist)                         */
    /* ------------------------------------------------------------------ */
    document.addEventListener('submit', async e => {
        const form = e.target.closest('form[data-cart-add]');
        if (!form) return;
        e.preventDefault();

        const submitter = e.submitter || $('button[type="submit"]', form);
        const buyNow = submitter?.hasAttribute('data-buy-now');
        const qtyInput = form.dataset.qtySource ? $(form.dataset.qtySource) : null;
        const data = new FormData(form);
        if (qtyInput) data.set('qty', qtyInput.value);

        setLoading(submitter, true);
        try {
            const json = await request(form.action, { method: 'POST', data });
            setCartCount(json.cart.count);
            if (buyNow) {
                goToCheckout();
                return;
            }
            toast(json.message, 'success', { href: routes.cart, label: 'View cart' });
        } catch (err) {
            toast(err.message, 'error');
        } finally {
            setLoading(submitter, false);
        }
    });

    function goToCheckout() {
        if (isAuth) {
            window.location.href = routes.checkout;
        } else {
            openModal('login', '/checkout', true);
        }
    }

    $$('[data-checkout]').forEach(el => el.addEventListener('click', e => {
        if (el.classList.contains('is-disabled')) { e.preventDefault(); return; }
        if (!isAuth) {
            e.preventDefault();
            openModal('login', '/checkout', true);
        }
    }));

    /* ------------------------------------------------------------------ */
    /* Cart page                                                           */
    /* ------------------------------------------------------------------ */
    const cartPage = $('[data-cart-page]');
    if (cartPage) {
        const timers = {};

        function renderSummary(cart) {
            setCartCount(cart.count);
            $$('[data-summary]').forEach(el => {
                const key = el.dataset.summary;
                if (cart.formatted[key] !== undefined) el.textContent = cart.formatted[key];
                if (key === 'count') el.textContent = cart.count;
            });
            cart.lines.forEach(line => {
                const row = $(`[data-line="${line.item_id}"]`);
                if (!row) return;
                $('[data-line-total]', row).textContent = line.formatted_line_total;
                const warn = $('[data-line-warn]', row);
                if (warn) warn.classList.toggle('hidden', line.available);
            });
            const checkoutBtn = $('[data-checkout]');
            const blocked = cart.has_unavailable || cart.count === 0;
            checkoutBtn?.classList.toggle('is-disabled', blocked);
            $('[data-unavailable-note]')?.classList.toggle('hidden', !cart.has_unavailable);
        }

        cartPage.addEventListener('change', e => {
            const input = e.target.closest('[data-line-qty]');
            if (!input) return;
            const row = input.closest('[data-line]');
            const id = row.dataset.line;
            clearTimeout(timers[id]);
            timers[id] = setTimeout(async () => {
                row.style.opacity = '.6';
                try {
                    const json = await request(row.dataset.updateUrl, { method: 'PATCH', data: { qty: parseInt(input.value, 10) } });
                    input.value = json.item_qty;
                    syncStepper(input.closest('[data-qty]'));
                    renderSummary(json.cart);
                    if (json.message !== 'Cart updated.') toast(json.message, 'info');
                } catch (err) {
                    toast(err.message, 'error');
                } finally {
                    row.style.opacity = '';
                }
            }, 350);
        });

        cartPage.addEventListener('submit', async e => {
            const form = e.target.closest('form[data-line-remove]');
            if (!form) return;
            e.preventDefault();
            const row = form.closest('[data-line]');
            row.classList.add('is-removing');
            try {
                const json = await request(form.action, { method: 'DELETE' });
                setTimeout(() => {
                    row.remove();
                    if (json.cart.count === 0) window.location.reload();
                }, 300);
                renderSummary(json.cart);
                toast(json.message, 'success');
            } catch (err) {
                row.classList.remove('is-removing');
                toast(err.message, 'error');
            }
        });
    }

    /* ------------------------------------------------------------------ */
    /* Auth modal                                                          */
    /* ------------------------------------------------------------------ */
    const modal = $('#auth-modal');
    let lastFocus = null;

    function switchAuth(root, pane) {
        $$('[data-auth-tab]', root).forEach(t => {
            const on = t.dataset.authTab === pane;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on);
        });
        $$('[data-auth-pane]', root).forEach(p => p.classList.toggle('is-active', p.dataset.authPane === pane));
        const firstInput = $(`[data-auth-pane="${pane}"] input:not([type=hidden])`, root);
        if (root === modal && firstInput) setTimeout(() => firstInput.focus(), 60);
    }

    function openModal(pane = 'login', redirect = null, fromCheckout = false) {
        if (!modal) {
            window.location.href = (pane === 'register' ? body.dataset.registerUrl : body.dataset.loginUrl) + (redirect ? '?redirect=' + encodeURIComponent(redirect) : '');
            return;
        }
        lastFocus = document.activeElement;
        $$('input[name="redirect"]', modal).forEach(i => { i.value = redirect || window.location.pathname + window.location.search; });
        $$('[data-checkout-note]', modal).forEach(n => n.classList.toggle('hidden', !fromCheckout));
        switchAuth(modal, pane);
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        body.classList.add('is-locked');
    }

    function closeModal() {
        if (!modal || !modal.classList.contains('is-open')) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        body.classList.remove('is-locked');
        lastFocus?.focus?.();
    }

    $$('[data-auth-open]').forEach(el => el.addEventListener('click', e => {
        if (isAuth) return;
        e.preventDefault();
        openModal(el.dataset.authOpen || 'login', el.dataset.redirect || null, el.hasAttribute('data-from-checkout'));
    }));
    $$('[data-auth-close]').forEach(el => el.addEventListener('click', closeModal));
    modal?.addEventListener('click', e => { if (e.target === modal) closeModal(); });

    // Keep keyboard focus inside the modal.
    modal?.addEventListener('keydown', e => {
        if (e.key !== 'Tab') return;
        const focusables = $$('button:not([disabled]), input:not([type=hidden]):not([disabled]), a[href], select, textarea', modal).filter(el => el.offsetParent !== null);
        if (!focusables.length) return;
        const first = focusables[0], last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });

    // Tabs/switch links work in the modal and on the standalone pages.
    $$('[data-auth-root]').forEach(root => {
        $$('[data-auth-tab], [data-auth-switch]', root).forEach(btn => btn.addEventListener('click', e => {
            const target = btn.dataset.authTab || btn.dataset.authSwitch;
            if (!$(`[data-auth-pane="${target}"]`, root)) return;
            e.preventDefault();
            switchAuth(root, target);
        }));
    });

    function clearErrors(form) {
        $$('.field-error[data-error-for]', form).forEach(el => { el.textContent = ''; el.classList.add('hidden'); });
        $$('.is-invalid', form).forEach(el => el.classList.remove('is-invalid'));
        const alert = $('[data-form-alert]', form);
        if (alert) { alert.classList.add('hidden'); alert.textContent = ''; }
    }

    function showErrors(form, errors, message) {
        let shown = false;
        Object.entries(errors || {}).forEach(([field, msgs]) => {
            const slot = $(`.field-error[data-error-for="${field}"]`, form);
            const input = form.elements[field];
            if (input && input.classList) input.classList.add('is-invalid');
            if (slot) { slot.textContent = msgs[0]; slot.classList.remove('hidden'); shown = true; }
        });
        if (!shown) {
            const alert = $('[data-form-alert]', form);
            if (alert) { alert.textContent = message; alert.classList.remove('hidden'); }
            else toast(message, 'error');
        }
        const firstInvalid = $('.is-invalid', form);
        firstInvalid?.focus();
    }

    $$('form[data-auth-form]').forEach(form => {
        form.addEventListener('submit', async e => {
            if (!validateClient(form)) { e.preventDefault(); return; }
            e.preventDefault();
            clearErrors(form);
            const btn = $('button[type="submit"]', form);
            setLoading(btn, true);
            try {
                const json = await request(form.action, { method: 'POST', data: new FormData(form) });
                window.location.href = json.redirect || window.location.href;
            } catch (err) {
                setLoading(btn, false);
                showErrors(form, err.errors, err.message);
            }
        });
    });

    /* Client-side validation for auth forms (server validates again). */
    function validateClient(form) {
        clearErrors(form);
        const errors = {};
        const val = name => (form.elements[name]?.value || '').trim();
        if (form.elements.name && !val('name')) errors.name = ['Please enter your full name.'];
        if (form.elements.email) {
            if (!val('email')) errors.email = ['Please enter your email address.'];
            else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val('email'))) errors.email = ['Please enter a valid email address.'];
        }
        if (form.elements.phone && !/^\+?[0-9][0-9\s\-()]{6,18}$/.test(val('phone'))) errors.phone = ['Please enter a valid contact number.'];
        if (form.elements.password && !form.elements.password.value) errors.password = ['Please enter your password.'];
        if (form.elements.password_confirmation) {
            const pw = form.elements.password.value;
            if (pw && (pw.length < 8 || !/[A-Za-z]/.test(pw) || !/[0-9]/.test(pw))) errors.password = ['Use at least 8 characters with letters and numbers.'];
            if (pw !== form.elements.password_confirmation.value) errors.password_confirmation = ['Passwords do not match.'];
        }
        if (form.elements.terms && !form.elements.terms.checked) errors.terms = ['Please accept the Terms and Conditions to continue.'];
        if (Object.keys(errors).length) { showErrors(form, errors); return false; }
        return true;
    }

    $$('[data-toggle-password]').forEach(btn => btn.addEventListener('click', () => {
        const input = btn.parentElement.querySelector('input');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        btn.innerHTML = `<i class="bi ${show ? 'bi-eye-slash' : 'bi-eye'}" aria-hidden="true"></i>`;
    }));

    /* ------------------------------------------------------------------ */
    /* Wishlist                                                            */
    /* ------------------------------------------------------------------ */
    $$('[data-wishlist]').forEach(btn => btn.addEventListener('click', async () => {
        if (!isAuth) { openModal('login'); return; }
        const fd = new FormData();
        fd.set('item_id', btn.dataset.wishlist);
        fd.set('toggle', '1');
        btn.disabled = true;
        try {
            const json = await request(btn.dataset.url, { method: 'POST', data: fd });
            btn.classList.toggle('is-active', json.in_wishlist);
            btn.setAttribute('aria-pressed', json.in_wishlist);
            btn.innerHTML = `<i class="bi ${json.in_wishlist ? 'bi-heart-fill' : 'bi-heart'}" aria-hidden="true"></i>`;
            toast(json.message, 'success');
        } catch (err) {
            toast(err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    }));

    /* ------------------------------------------------------------------ */
    /* Newsletter                                                          */
    /* ------------------------------------------------------------------ */
    $$('form[data-newsletter]').forEach(form => form.addEventListener('submit', async e => {
        e.preventDefault();
        const msg = $('.newsletter-msg', form.parentElement);
        const btn = $('button[type="submit"]', form);
        setLoading(btn, true);
        try {
            const json = await request(form.action, { method: 'POST', data: new FormData(form) });
            form.reset();
            if (msg) { msg.textContent = json.message; msg.style.color = 'var(--success)'; }
        } catch (err) {
            if (msg) { msg.textContent = err.message; msg.style.color = 'var(--danger)'; }
        } finally {
            setLoading(btn, false);
        }
    }));

    /* ------------------------------------------------------------------ */
    /* Catalog filters                                                     */
    /* ------------------------------------------------------------------ */
    const filterForm = $('#filter-form');
    if (filterForm) {
        const results = $('.catalog-results');
        const submit = () => {
            results?.classList.add('is-loading');
            // Drop empty fields so URLs stay clean and shareable.
            $$('input, select', filterForm).forEach(el => { if (!el.value) el.disabled = true; });
            filterForm.submit();
        };
        const isMobile = () => window.matchMedia('(max-width: 1024px)').matches;
        filterForm.addEventListener('change', e => {
            if (e.target.matches('input[type=number]')) return;
            if (isMobile() && e.target.closest('#filters')) return; // applied with the button on mobile
            submit();
        });
        $$('input[type=number]', filterForm).forEach(i => i.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); submit(); } }));
        $$('[data-filter-apply]').forEach(b => b.addEventListener('click', e => { e.preventDefault(); submit(); }));
        const filters = $('#filters');
        $$('[data-filters-open]').forEach(b => b.addEventListener('click', () => openDrawer(filters)));
        $$('[data-filters-close]').forEach(b => b.addEventListener('click', () => closeDrawer(filters)));
    }

    /* ------------------------------------------------------------------ */
    /* Tabs                                                                */
    /* ------------------------------------------------------------------ */
    $$('[data-tabs]').forEach(root => {
        $$('[data-tab]', root).forEach(tab => tab.addEventListener('click', () => {
            $$('[data-tab]', root).forEach(t => { t.classList.toggle('is-active', t === tab); t.setAttribute('aria-selected', t === tab); });
            $$('[data-tab-panel]', root).forEach(p => p.classList.toggle('is-active', p.dataset.tabPanel === tab.dataset.tab));
        }));
    });

    /* ------------------------------------------------------------------ */
    /* Product gallery                                                     */
    /* ------------------------------------------------------------------ */
    const galleryMain = $('[data-gallery-main]');
    if (galleryMain) {
        const mainImg = $('img', galleryMain);
        $$('[data-gallery-thumb]').forEach(btn => btn.addEventListener('click', () => {
            $$('[data-gallery-thumb]').forEach(b => b.classList.toggle('is-active', b === btn));
            mainImg.style.opacity = '0';
            setTimeout(() => { mainImg.src = btn.dataset.galleryThumb; mainImg.style.opacity = '1'; }, 150);
            galleryMain.classList.remove('is-zoomed');
        }));
        galleryMain.addEventListener('click', () => galleryMain.classList.toggle('is-zoomed'));
        galleryMain.addEventListener('mousemove', e => {
            if (!galleryMain.classList.contains('is-zoomed')) return;
            const r = galleryMain.getBoundingClientRect();
            mainImg.style.transformOrigin = `${((e.clientX - r.left) / r.width) * 100}% ${((e.clientY - r.top) / r.height) * 100}%`;
        });
    }

    /* ------------------------------------------------------------------ */
    /* Checkout: saved addresses fill the form                             */
    /* ------------------------------------------------------------------ */
    $$('input[name="saved_address"]').forEach(radio => radio.addEventListener('change', () => {
        const form = radio.form;
        if (radio.value === 'new') {
            ['address_line', 'city', 'province', 'postal_code'].forEach(f => { form.elements[f].value = ''; });
            form.elements.address_line.focus();
            return;
        }
        const data = JSON.parse(radio.dataset.address || '{}');
        Object.entries(data).forEach(([k, v]) => { if (form.elements[k]) form.elements[k].value = v || ''; });
    }));

    /* ------------------------------------------------------------------ */
    /* Misc                                                                */
    /* ------------------------------------------------------------------ */
    $$('form[data-confirm]').forEach(form => form.addEventListener('submit', e => {
        if (!window.confirm(form.dataset.confirm)) e.preventDefault();
    }));

    $$('form[data-loading]').forEach(form => form.addEventListener('submit', e => {
        if (e.defaultPrevented) return;
        if (!form.checkValidity()) return;
        setLoading($('button[type="submit"]', form), true);
    }));

    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(entries => entries.forEach(en => {
            if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
        }), { rootMargin: '0px 0px -8% 0px' });
        $$('.reveal').forEach(el => io.observe(el));
    } else {
        $$('.reveal').forEach(el => el.classList.add('is-visible'));
    }

    // Open the auth modal automatically when asked (e.g. ?auth=login).
    const params = new URLSearchParams(window.location.search);
    if (!isAuth && params.get('auth') && modal) openModal(params.get('auth') === 'register' ? 'register' : 'login', params.get('redirect'));
})();
