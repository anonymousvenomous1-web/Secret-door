// Vice City / Leonida Interactive HUD, Drag Gallery, Morphing Filters, Modal, Dispatch Form

document.addEventListener('DOMContentLoaded', () => {
    initLeonidaClock();
    initHudNav();
    initScrollSpy();
    initParallax();
    initPostcardInteractions();
    initClickRipples();
    initMobileNav();
    initDragGallery();
    initReactionTickers();
    initNightlifeTuner();
    initProjectFilters();
    initProjectModal();
    initContactForm();
    initScrollReveal();
});

/* ── Scroll-Spy HUD Nav ── */
function initScrollSpy() {
    const sections = ['top', 'projects', 'architecture', 'experience', 'contact']
        .map(id => document.getElementById(id))
        .filter(Boolean);
    const tabs = document.querySelectorAll('[data-hud-tab]');
    if (!sections.length || !tabs.length) return;

    const obs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const id = entry.target.id;
            tabs.forEach(t => {
                t.classList.toggle('is-active', t.getAttribute('href') === `#${id}`);
            });
        });
    }, { rootMargin: '-35% 0px -55% 0px' });

    sections.forEach(sec => obs.observe(sec));
}

/* ── Mouse + Scroll Parallax ── */
function initParallax() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const layers = document.querySelectorAll('[data-parallax]');
    if (!layers.length) return;

    let mouseX = 0;
    let mouseY = 0;
    let targetX = 0;
    let targetY = 0;

    window.addEventListener('mousemove', e => {
        targetX = (e.clientX / window.innerWidth - 0.5) * 2;
        targetY = (e.clientY / window.innerHeight - 0.5) * 2;
    }, { passive: true });

    function tick() {
        mouseX += (targetX - mouseX) * 0.08;
        mouseY += (targetY - mouseY) * 0.08;
        const scrollY = window.scrollY || 0;

        layers.forEach(el => {
            const factor = parseFloat(el.dataset.parallax) || 0.1;
            const px = mouseX * 26 * factor;
            const py = (mouseY * 18 * factor) - (scrollY * factor * 0.25);
            el.style.transform = `translate3d(${px.toFixed(1)}px, ${py.toFixed(1)}px, 0)`;
        });

        requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
}

/* ── Interactive Postcard / Polaroid Click & Tilt ── */
function initPostcardInteractions() {
    const cards = document.querySelectorAll('[data-postcard]');
    if (!cards.length) return;

    cards.forEach(card => {
        card.addEventListener('click', () => {
            cards.forEach(c => {
                c.style.zIndex = '10';
            });
            card.style.zIndex = '30';
            card.animate(
                [
                    { transform: 'scale(0.96) rotate(0deg)' },
                    { transform: 'scale(1.04) rotate(0deg)' },
                    { transform: 'scale(1)' },
                ],
                { duration: 260, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' }
            );
        });
    });
}

/* ── OnClick Neon Ripple Feedback ── */
function initClickRipples() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const targets = document.querySelectorAll('.btn-vice-primary, .btn-vice-secondary, .hud-nav-pill, [data-chip-pop]');
    targets.forEach(el => {
        el.addEventListener('click', e => {
            const ripple = document.createElement('span');
            ripple.className = 'vice-click-ripple';
            ripple.style.left = `${e.clientX}px`;
            ripple.style.top = `${e.clientY}px`;
            document.body.appendChild(ripple);
            setTimeout(() => ripple.remove(), 460);
        });
    });
}

/* ── Live Leonida Clock Ticker ── */
function initLeonidaClock() {
    const el = document.getElementById('leonida-clock');
    if (!el) return;

    function update() {
        const now = new Date();
        el.textContent = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true,
        });
    }
    update();
    setInterval(update, 15000);
}

/* ── HUD Nav Active Pill Highlight ── */
function initHudNav() {
    const tabs = document.querySelectorAll('[data-hud-tab]');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('is-active'));
            tab.classList.add('is-active');
        });
    });
}

/* ── Mobile Navigation ── */
function initMobileNav() {
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;

    const close = () => {
        menu.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
    };

    btn.addEventListener('click', () => {
        const isOpen = !menu.classList.contains('hidden');
        if (isOpen) {
            close();
        } else {
            menu.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
        }
    });

    menu.querySelectorAll('a').forEach(a => a.addEventListener('click', close));
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
            close();
            btn.focus();
        }
    });
}

/* ── Smooth Horizontal Drag-Scrolling ("Only in Leonida") ── */
function initDragGallery() {
    const slider = document.getElementById('leonida-drag-gallery');
    if (!slider) return;

    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;

    slider.addEventListener('mousedown', e => {
        if (e.target.closest('button, a')) return;
        isDown = true;
        slider.classList.add('is-dragging');
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
    });

    window.addEventListener('mouseup', () => {
        isDown = false;
        slider.classList.remove('is-dragging');
    });

    slider.addEventListener('mousemove', e => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        const walk = (x - startX) * 1.4;
        slider.scrollLeft = scrollLeft - walk;
    });
}

/* ── Interactive Reaction Tickers ── */
function initReactionTickers() {
    document.querySelectorAll('[data-reaction-btn]').forEach(btn => {
        btn.addEventListener('click', () => {
            const countEl = btn.querySelector('[data-reaction-count]');
            if (!countEl) return;
            const current = parseInt(countEl.textContent, 10) || 0;
            countEl.textContent = String(current + 1);
            btn.style.borderColor = '#00F5D4';
            btn.style.boxShadow = '0 0 12px rgba(0, 245, 212, 0.45)';
            setTimeout(() => {
                btn.style.borderColor = 'rgba(255,42,133,0.35)';
                btn.style.boxShadow = 'none';
            }, 220);
        });
    });
}

/* ── Nightlife Tuner (Range Slider & Chromatic Toggle) ── */
function initNightlifeTuner() {
    const slider = document.getElementById('neon-intensity-slider');
    const valEl = document.getElementById('neon-intensity-value');
    const bgEl = document.querySelector('.vice-horizon-bg');
    const toggle = document.getElementById('chromatic-toggle');

    if (slider && valEl && bgEl) {
        slider.addEventListener('input', () => {
            valEl.textContent = `${slider.value}%`;
            bgEl.style.opacity = String(0.35 + (Number(slider.value) / 100) * 0.65);
        });
    }

    if (toggle) {
        toggle.addEventListener('change', () => {
            document.body.style.filter = toggle.checked ? 'none' : 'saturate(0.75)';
        });
    }
}

/* ── Morphing Filter Tabs ── */
function initProjectFilters() {
    const tablist = document.getElementById('project-filter-tablist');
    const pill = document.getElementById('project-filter-pill');
    const tabs = document.querySelectorAll('.project-filter-tab');
    const cards = document.querySelectorAll('.project-card');
    const emptyState = document.getElementById('projects-empty-state');
    if (!tablist || !tabs.length) return;

    let activeTab = Array.from(tabs).find(t => t.getAttribute('aria-selected') === 'true') || tabs[0];

    function updatePill(tab, animate = true) {
        if (!pill || !tab) return;
        if (!animate) pill.style.transition = 'none';
        else pill.style.transition = '';

        pill.style.transform = `translate3d(${tab.offsetLeft}px, ${tab.offsetTop}px, 0)`;
        pill.style.width = `${tab.offsetWidth}px`;
        pill.style.height = `${tab.offsetHeight}px`;
        pill.style.opacity = '1';

        if (!animate) {
            void pill.offsetHeight;
            pill.style.transition = '';
        }
    }

    function selectTab(tab) {
        activeTab = tab;
        const cat = tab.dataset.category;
        tabs.forEach(t => {
            const isActive = t === tab;
            t.setAttribute('aria-selected', isActive ? 'true' : 'false');
            t.tabIndex = isActive ? 0 : -1;
        });
        updatePill(tab, true);

        let visibleCount = 0;
        cards.forEach(card => {
            const match = cat === 'all' || card.dataset.category === cat;
            if (match) {
                visibleCount++;
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    updatePill(activeTab, false);
    tabs.forEach(tab => tab.addEventListener('click', () => selectTab(tab)));
    window.addEventListener('resize', () => updatePill(activeTab, false), { passive: true });
}

/* ── Dossier Modal ── */
function initProjectModal() {
    const modal = document.getElementById('project-modal');
    if (!modal) return;

    const get = id => document.getElementById(id);
    let lastFocus = null;

    function open(data) {
        lastFocus = document.activeElement;
        get('modal-project-title').textContent = data.title || '';
        get('modal-project-tagline').textContent = data.tagline || '';
        get('modal-project-category').textContent = data.categoryLabel || data.category || '';
        get('modal-project-description').textContent = data.description || '';

        const archWrap = get('modal-project-architecture-wrapper');
        if (data.architectureNotes?.trim()) {
            get('modal-project-architecture').textContent = data.architectureNotes;
            archWrap.classList.remove('hidden');
        } else {
            archWrap.classList.add('hidden');
        }

        const metWrap = get('modal-project-metrics-wrapper');
        if (data.systemMetrics?.trim()) {
            get('modal-project-metrics').textContent = data.systemMetrics;
            metWrap.classList.remove('hidden');
        } else {
            metWrap.classList.add('hidden');
        }

        const list = get('modal-project-features');
        list.innerHTML = '';
        (data.keyFeatures || []).forEach(f => {
            const li = document.createElement('li');
            li.className = 'flex items-center gap-2.5 text-sm text-[#F8F0FC]';
            li.innerHTML = `<span class="h-1.5 w-1.5 rounded-full bg-[#00F5D4] shrink-0"></span><span>${esc(f)}</span>`;
            list.appendChild(li);
        });

        const stack = get('modal-project-tech-stack');
        stack.innerHTML = '';
        (data.techStack || []).forEach(t => {
            const s = document.createElement('span');
            s.className = 'rounded border px-2.5 py-1 font-mono text-xs text-[#F8F0FC]';
            s.style.borderColor = 'rgba(255,42,133,0.35)';
            s.style.background = '#09040E';
            s.textContent = t;
            stack.appendChild(s);
        });

        const gh = get('modal-project-github');
        const demo = get('modal-project-demo');
        gh.classList.toggle('hidden', !data.githubUrl);
        if (data.githubUrl) gh.href = data.githubUrl;
        demo.classList.toggle('hidden', !data.demoUrl);
        if (data.demoUrl) demo.href = data.demoUrl;

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        modal.querySelector('[data-modal-close]')?.focus();
    }

    function close() {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        lastFocus?.focus();
    }

    document.querySelectorAll('[data-open-project-modal]').forEach(btn => {
        btn.addEventListener('click', () => {
            try {
                open(JSON.parse(btn.closest('.project-card').dataset.projectJson));
            } catch (e) {
                console.error(e);
            }
        });
    });

    modal.querySelectorAll('[data-modal-close]').forEach(b => b.addEventListener('click', close));
    modal.addEventListener('click', e => { if (e.target === modal) close(); });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) close();
    });
}

/* ── Contact / Dispatch Form ── */
function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;

    const submitBtn = form.querySelector('button[type="submit"]');
    const btnText = document.getElementById('submit-btn-text');
    const btnSpinner = document.getElementById('submit-btn-spinner');
    const statusBox = document.getElementById('contact-form-status');

    function showStatus(msg, ok = true) {
        if (!statusBox) return;
        statusBox.className = ok
            ? 'mb-6 rounded border border-[#00F5D4] bg-[#00F5D4]/10 p-4 font-mono text-xs text-[#00F5D4]'
            : 'mb-6 rounded border border-[#FF006E] bg-[#FF006E]/10 p-4 font-mono text-xs text-[#FF006E]';
        statusBox.textContent = msg;
        statusBox.focus();
    }

    form.addEventListener('submit', async e => {
        e.preventDefault();
        form.querySelectorAll('[data-error-feedback]').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        form.querySelectorAll('input, textarea').forEach(el => el.classList.remove('error'));

        if (submitBtn) submitBtn.disabled = true;
        if (btnText) btnText.textContent = 'Mengirim pesan...';
        if (btnSpinner) btnSpinner.classList.remove('hidden');

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
            });
            const data = await res.json();

            if (res.ok && data.success) {
                form.reset();
                showStatus(data.message || 'Pesan Anda berhasil dikirim! Terima kasih, saya akan segera membalasnya.', true);
            } else if (res.status === 422 && data.errors) {
                Object.entries(data.errors).forEach(([field, msgs]) => {
                    const fb = form.querySelector(`[data-error-feedback="${field}"]`);
                    const input = form.querySelector(`[name="${field}"]`);
                    if (fb) { fb.textContent = msgs[0]; fb.classList.remove('hidden'); }
                    if (input) input.classList.add('error');
                });
                showStatus('Mohon periksa kembali kolom isian yang ditandai.', false);
            } else {
                showStatus('Terjadi kendala saat mengirim pesan. Silakan coba lagi.', false);
            }
        } catch {
            form.submit();
        } finally {
            if (submitBtn) submitBtn.disabled = false;
            if (btnText) btnText.textContent = 'Kirim Pesan';
            if (btnSpinner) btnSpinner.classList.add('hidden');
        }
    });
}

/* ── Scroll Reveal ── */
function initScrollReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) return;
    const obs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    items.forEach(el => obs.observe(el));
}

function esc(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
