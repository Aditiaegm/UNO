import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { animate, hover, press, stagger } from 'motion';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function setupCurtainPageTransitions() {
    const curtain = document.getElementById('unoPageCurtain');
    if (!curtain) return;

    const resetCurtain = () => {
        curtain.style.transform = 'translateY(-100%)';
        curtain.style.opacity = '1';
    };

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            resetCurtain();
            sessionStorage.removeItem('uno_transition_pending');
        }
    });

    if (prefersReducedMotion) {
        resetCurtain();
        sessionStorage.removeItem('uno_transition_pending');
        return;
    }

    if (sessionStorage.getItem('uno_transition_pending') === '1') {
        sessionStorage.removeItem('uno_transition_pending');
        curtain.style.transform = 'translateY(0%)';
        gsap.to(curtain, {
            yPercent: -100,
            y: 0,
            duration: 0.45,
            ease: 'power3.out',
            clearProps: 'transform',
        });
    }

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const link = e.target.closest('a[href]');
        if (!link) return;

        if (
            link.hasAttribute('download') ||
            link.getAttribute('target') === '_blank' ||
            link.hasAttribute('data-bs-toggle') ||
            link.classList.contains('uno-fav-btn')
        ) {
            return;
        }

        const rawHref = link.getAttribute('href') || '';
        if (
            rawHref.startsWith('#') ||
            rawHref.startsWith('mailto:') ||
            rawHref.startsWith('tel:') ||
            rawHref.startsWith('javascript:')
        ) {
            return;
        }

        let targetUrl;
        try {
            targetUrl = new URL(link.href, window.location.origin);
        } catch {
            return;
        }

        if (targetUrl.origin !== window.location.origin) return;
        if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash) {
            return;
        }

        e.preventDefault();
        sessionStorage.setItem('uno_transition_pending', '1');
        curtain.style.transform = 'translateY(100%)';

        gsap.to(curtain, {
            y: 0,
            duration: 0.26,
            ease: 'power3.inOut',
            onComplete: () => {
                window.location.href = targetUrl.href;
            },
        });
    });
}

function setupMotionMicroInteractions() {
    if (prefersReducedMotion) return;

    const pressTargets = '.btn, .de-btn-primary, .de-btn-outline-dark, .de-btn-outline-ivory, .uno-cat-pill, .uno-fav-btn, .de-fav-btn-dark, .uno-sidebar .nav-link';
    press(pressTargets, (el) => {
        animate(el, { scale: 0.965 }, { duration: 0.1 });
        return () => {
            animate(el, { scale: 1 }, { type: 'spring', stiffness: 450, damping: 24 });
        };
    });

    const isTouch = window.matchMedia('(hover: none)').matches;
    if (!isTouch) {
        hover('.uno-card-hover, .de-benefit-cell', (el) => {
            animate(el, { y: -4 }, { duration: 0.2, ease: 'easeOut' });
            return () => {
                animate(el, { y: 0 }, { duration: 0.22, ease: 'easeOut' });
            };
        });
    }

    document.addEventListener('uno:favorite-toggled', (e) => {
        const icon = e.target.querySelector('i');
        if (icon) {
            animate(icon, { scale: [1, 1.38, 0.92, 1] }, { duration: 0.36, ease: 'easeOut' });
        }
    });

    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        animate(alerts, { opacity: [0, 1], y: [-10, 0] }, { duration: 0.32, ease: 'easeOut' });
    }

    // Smooth gallery crossfade on Item Detail
    const mainImg = document.getElementById('mainItemImage');
    const thumbs = document.querySelectorAll('.item-thumb');
    if (mainImg && thumbs.length) {
        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                animate(mainImg, { opacity: [0.5, 1], scale: [0.985, 1] }, { duration: 0.28, ease: 'easeOut' });
            });
        });
    }
}

function setupGsapScrollAndParallax() {
    if (prefersReducedMotion) return;

    const deNavbar = document.getElementById('deMainNavbar');
    if (deNavbar) {
        const syncNav = () => deNavbar.classList.toggle('de-navbar-scrolled', window.scrollY > 24);
        syncNav();
        window.addEventListener('scroll', syncNav, { passive: true });
    }

    // Hero staggered entrance on Landing Page
    const heroSection = document.querySelector('.de-hero-full');
    if (heroSection) {
        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
        tl.from('.de-hero-title', { y: 28, opacity: 0, duration: 0.65, clearProps: 'transform,opacity' })
            .from('.de-hero-full p', { y: 18, opacity: 0, duration: 0.5, stagger: 0.08, clearProps: 'transform,opacity' }, '-=0.4')
            .from('.de-hero-full .de-btn-primary, .de-hero-full .de-btn-outline-dark', { y: 14, opacity: 0, duration: 0.45, stagger: 0.08, clearProps: 'transform,opacity' }, '-=0.35')
            .from('#unoHeroStage', { y: 20, opacity: 0, duration: 0.65, clearProps: 'transform,opacity' }, '-=0.5');
    }

    // Parallax scrolling layers (desktop/tablet >= 768px for crisp mobile FPS)
    if (window.innerWidth >= 768) {
        document.querySelectorAll('[data-parallax]').forEach((el) => {
            const speed = el.dataset.parallax === 'medium' ? -12 : -6;
            gsap.to(el, {
                yPercent: speed,
                ease: 'none',
                scrollTrigger: {
                    trigger: el,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 0.6,
                },
            });
        });
    }

    // Scroll-triggered staggered card groups across Landing, Explore, and Dashboards
    const batchGroups = [
        '.de-cat-tile',
        '#featured-items .de-card-dark',
        '#how-it-works .border-bottom',
        '.de-benefit-cell',
        '.uno-card-hover',
        '.uno-chat-in, .uno-chat-out',
    ];

    batchGroups.forEach((selector) => {
        const nodes = document.querySelectorAll(selector);
        if (!nodes.length) return;

        ScrollTrigger.batch(nodes, {
            start: 'top 90%',
            once: true,
            onEnter: (batch) => {
                gsap.from(batch, {
                    y: 22,
                    opacity: 0,
                    duration: 0.52,
                    stagger: 0.07,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                });
            },
        });
    });

    // Stat number subtle count-up animation in Owner / Renter / Admin dashboards
    document.querySelectorAll('.uno-stat-num').forEach((el) => {
        const raw = el.textContent.trim();
        if (!/^\d+$/.test(raw)) return;
        const target = parseInt(raw, 10);
        if (target <= 0 || target > 100000) return;

        const counter = { val: 0 };
        ScrollTrigger.create({
            trigger: el,
            start: 'top 92%',
            once: true,
            onEnter: () => {
                gsap.to(counter, {
                    val: target,
                    duration: 0.75,
                    ease: 'power2.out',
                    onUpdate: () => {
                        el.textContent = String(Math.round(counter.val));
                    },
                    onComplete: () => {
                        el.textContent = raw;
                    },
                });
            },
        });
    });

    // Reveal dashboard tables cleanly on scroll without hiding initial rows
    const rows = document.querySelectorAll('main table tbody tr');
    if (rows.length > 0 && rows.length <= 25) {
        animate(rows, { opacity: [0, 1], x: [-8, 0] }, { duration: 0.35, delay: stagger(0.03), ease: 'easeOut' });
    }
}

function initAllMotion() {
    setupCurtainPageTransitions();
    setupMotionMicroInteractions();
    setupGsapScrollAndParallax();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllMotion);
} else {
    initAllMotion();
}
