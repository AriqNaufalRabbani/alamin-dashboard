(function () {
    'use strict';

    /* ══════════════════════════════════════
       ACCORDION — supports all 3 levels
       Elements with [data-acc] trigger the
       acc-body with matching id
    ══════════════════════════════════════ */
    function initAccordion() {
        document.querySelectorAll('[data-acc]').forEach(trigger => {
            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                const targetId = this.getAttribute('data-acc');
                const body = document.getElementById(targetId);
                if (!body) return;

                const isOpen = body.classList.contains('open');

                // Toggle this one
                if (isOpen) {
                    body.classList.remove('open');
                    this.classList.remove('open');
                } else {
                    body.classList.add('open');
                    this.classList.add('open');
                }
            });
        });

        // Leaf nav items (plain links in sub lists) — mark active
        document.querySelectorAll('.sub2-item, .sub-item:not([data-acc])').forEach(item => {
            item.addEventListener('click', function (e) {
                document.querySelectorAll('.sub2-item, .sub-item').forEach(n => n.classList
                    .remove('active'));
                this.classList.add('active');
                if (isMobile()) closeMobile();
            });
        });
    }

    initAccordion();

    /* ══════════════════════════════════════
       SIDEBAR TOGGLE
    ══════════════════════════════════════ */
    const sidebar = document.getElementById('sidebar');
    const layout = document.getElementById('layout');
    const overlay = document.getElementById('overlay');
    const hambBtn = document.getElementById('hambBtn');
    const closeBtn = document.getElementById('sbClose');
    const BREAK = 960;

    let desktopOpen = window.innerWidth >= BREAK;

    function isMobile() {
        return window.innerWidth < BREAK;
    }

    function openMobile() {
        document.body.classList.add('sidebar-open');
        hambBtn.setAttribute('aria-expanded', 'true');
    }

    function closeMobile() {
        document.body.classList.remove('sidebar-open');
        hambBtn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    function applyDesktop(open) {
        sidebar.style.transform = open ? 'translateX(0)' : 'translateX(-100%)';
        layout.style.marginLeft = open ? 'var(--sw)' : '0';
        hambBtn.setAttribute('aria-expanded', String(open));
    }

    function toggle() {
        if (isMobile()) {
            document.body.classList.contains('sidebar-open') ? closeMobile() : openMobile();
        } else {
            desktopOpen = !desktopOpen;
            applyDesktop(desktopOpen);
        }
    }

    function init() {
        if (isMobile()) {
            sidebar.style.transform = '';
            layout.style.marginLeft = '';
            closeMobile();
        } else {
            applyDesktop(desktopOpen);
        }
    }

    init();

    hambBtn.addEventListener('click', toggle);
    closeBtn.addEventListener('click', closeMobile);
    overlay.addEventListener('click', closeMobile);
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeMobile();
    });

    let rsTimer;
    window.addEventListener('resize', () => {
        clearTimeout(rsTimer);
        rsTimer = setTimeout(() => {
            if (!isMobile()) {
                closeMobile();
                applyDesktop(desktopOpen);
            } else {
                sidebar.style.transform = '';
                layout.style.marginLeft = '';
            }
        }, 120);
    });

    /* ── Top-level nav plain items ── */
    // document.querySelectorAll('.nav-item:not([data-acc])').forEach(item => {
    //     item.addEventListener('click', e => {
    //         e.preventDefault();
    //         document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    //         item.classList.add('active');
    //         if (isMobile()) closeMobile();
    //     });
    // });

    /* ── Quick tabs ── */
    document.querySelectorAll('.qtab').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.qtab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    /* ── Progress bars ── */
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                document.querySelectorAll('.prog-fill[data-w]').forEach(el => {
                    requestAnimationFrame(() => requestAnimationFrame(() => {
                        el.style.width = el.getAttribute('data-w') + '%';
                    }));
                });
                io.disconnect();
            }
        });
    }, {
        threshold: 0.2
    });

    const pl = document.querySelector('.prog-list');
    if (pl) io.observe(pl);
})();