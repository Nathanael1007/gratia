import './bootstrap';

import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Check prefers-reduced-motion
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Smooth scroll with Lenis
if (!prefersReducedMotion) {
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smooth: true,
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    // Smooth scroll for anchor clicks (including ./#section or #section)
    document.querySelectorAll('a[href*="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const href = anchor.getAttribute('href') || '';
            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;
            const beforeHash = href.slice(0, hashIndex);
            const targetId = href.slice(hashIndex);
            const isSamePage =
                beforeHash === '' ||
                beforeHash === './' ||
                beforeHash === window.location.pathname ||
                beforeHash === window.location.href.split('#')[0];

            if (isSamePage && targetId.length > 1) {
                const targetEl = document.querySelector(targetId);
                if (targetEl) {
                    e.preventDefault();
                    const isWhatsappCta = targetId === '#whatsapp-cta-link';
                    const scrollOffset = isWhatsappCta
                        ? -Math.max(96, Math.round(window.innerHeight / 2 - targetEl.offsetHeight / 2))
                        : -70;
                    lenis.scrollTo(targetEl, { offset: scrollOffset });
                    if (isWhatsappCta) {
                        setTimeout(() => window.triggerWhatsappCtaAttention?.(), 350);
                    }
                }
            }
        });
    });

    window.lenis = lenis;
} else {
    document.querySelectorAll('a[href="#whatsapp-cta-link"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const targetEl = document.getElementById('whatsapp-cta-link');
            if (!targetEl) return;
            e.preventDefault();
            targetEl.scrollIntoView({ behavior: 'auto', block: 'center' });
            window.triggerWhatsappCtaAttention?.();
        });
    });
}

// GSAP Animations
if (!prefersReducedMotion) {
    // Fade Up Elements
    gsap.utils.toArray('.animate-fade-up').forEach((el) => {
        gsap.from(el, {
            y: 40,
            opacity: 0,
            duration: 0.9,
            ease: 'power3.out',
            clearProps: 'opacity,transform',
            scrollTrigger: {
                trigger: el,
                start: 'top 85%',
                toggleActions: 'play none none none',
            },
        });
    });

    // Stagger Container
    gsap.utils.toArray('.animate-stagger').forEach((container) => {
        gsap.from(container.children, {
            y: 30,
            opacity: 0,
            duration: 0.7,
            stagger: 0.12,
            ease: 'power3.out',
            clearProps: 'opacity,transform',
            scrollTrigger: {
                trigger: container,
                start: 'top 85%',
                toggleActions: 'play none none none',
            },
        });
    });

    // Refresh ScrollTrigger when images and styles finish loading
    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    });

    // Number counters
    gsap.utils.toArray('.counter').forEach((counter) => {
        const target = parseInt(counter.dataset.target, 10) || 0;
        gsap.to(counter, {
            innerHTML: target,
            duration: 1.8,
            snap: { innerHTML: 1 },
            ease: 'power2.out',
            scrollTrigger: {
                trigger: counter,
                start: 'top 90%',
                toggleActions: 'play none none none',
            },
        });
    });
}

// Navbar scroll shadow & background
const navbar = document.getElementById('navbar');
if (navbar) {
    const handleScroll = () => {
        if (window.scrollY > 40) {
            navbar.classList.add('bg-white/95', 'backdrop-blur-md', 'shadow-sm');
            navbar.classList.remove('bg-transparent');
        } else {
            navbar.classList.remove('bg-white/95', 'backdrop-blur-md', 'shadow-sm');
            navbar.classList.add('bg-transparent');
        }
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
}

// Mobile Menu Toggle
window.toggleMobileMenu = function () {
    const menu = document.getElementById('mobile-menu');
    if (menu) {
        menu.classList.toggle('hidden');
        document.body.classList.toggle('overflow-hidden');
    }
};

// Minimalist Top Scroll Progress Bar
const scrollProgress = document.getElementById('scroll-progress');
if (scrollProgress) {
    const updateProgress = () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
        scrollProgress.style.width = `${progress}%`;
    };
    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
}

// Minimalist OnClick Ripple & Tactile Press Animation
if (!prefersReducedMotion) {
    document.addEventListener('click', (e) => {
        const target = e.target.closest('.btn-primary, .btn-outline, .btn-accent, .interactive-pill, .ui-ripple-host');
        if (!target) return;

        target.classList.add('ui-ripple-host');
        const rect = target.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const circle = document.createElement('span');
        circle.className = 'ui-ripple-circle';
        circle.style.width = `${size}px`;
        circle.style.height = `${size}px`;
        circle.style.left = `${e.clientX - rect.left - size / 2}px`;
        circle.style.top = `${e.clientY - rect.top - size / 2}px`;

        target.querySelectorAll('.ui-ripple-circle').forEach((el) => el.remove());
        target.appendChild(circle);
        setTimeout(() => circle.remove(), 550);
    });
}

// Copy-to-Clipboard with minimalist feedback
window.copyTextWithFeedback = async function (buttonEl, text) {
    try {
        await navigator.clipboard.writeText(text);
    } catch {
        const input = document.createElement('input');
        input.value = text;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        input.remove();
    }

    const label = buttonEl.querySelector('[data-copy-label]');
    if (!label) return;
    if (!label.dataset.originalText) {
        label.dataset.originalText = label.textContent;
    }
    label.textContent = 'Tersalin ✓';
    buttonEl.classList.add('ring-2', 'ring-emerald-400/60', 'scale-[0.97]');
    setTimeout(() => {
        label.textContent = label.dataset.originalText;
        buttonEl.classList.remove('ring-2', 'ring-emerald-400/60', 'scale-[0.97]');
    }, 1800);
};

// Toggle Instagram Scrollable Frame Height (Compact Scrollable <-> Expanded)
window.toggleInstagramExpand = function (buttonEl) {
    const viewport = document.getElementById('instagram-scroll-viewport');
    const label = buttonEl?.querySelector('[data-expand-label]');
    if (!viewport) return;

    const isExpanded = viewport.dataset.expanded === 'true';
    if (isExpanded) {
        viewport.classList.add('max-h-[540px]', 'sm:max-h-[600px]');
        viewport.classList.remove('max-h-[1150px]');
        viewport.dataset.expanded = 'false';
        if (label) label.textContent = 'Perluas';
    } else {
        viewport.classList.remove('max-h-[540px]', 'sm:max-h-[600px]');
        viewport.classList.add('max-h-[1150px]');
        viewport.dataset.expanded = 'true';
        if (label) label.textContent = 'Ringkas';
    }
};

// Attention animation on WhatsApp CTA button (blink + scale + wiggle)
window.triggerWhatsappCtaAttention = function () {
    const cta = document.getElementById('whatsapp-cta-link');
    if (!cta) return;
    cta.classList.remove('cta-attention-animate');
    void cta.offsetWidth; // restart CSS animation cleanly
    cta.classList.add('cta-attention-animate');
    cta.addEventListener(
        'animationend',
        () => cta.classList.remove('cta-attention-animate'),
        { once: true }
    );
};

// Interactive Service Tag Selector in Hubungi Pengurus
window.selectServiceTag = function (buttonEl, serviceName) {
    const container = buttonEl.closest('[data-service-tags]');
    const cta = document.getElementById('whatsapp-cta-link');
    const hint = document.getElementById('selected-service-hint');
    if (!container) return;

    container.querySelectorAll('[data-service-btn]').forEach((btn) => {
        btn.classList.remove('bg-[#FFBC01]', 'text-[#1A1A1A]', 'border-[#FFBC01]', 'font-bold');
        btn.classList.add('bg-white/5', 'text-gray-300', 'border-white/15');
    });

    buttonEl.classList.remove('bg-white/5', 'text-gray-300', 'border-white/15');
    buttonEl.classList.add('bg-[#FFBC01]', 'text-[#1A1A1A]', 'border-[#FFBC01]', 'font-bold');

    if (cta) {
        const msg = `Halo Thea Atra Vania, saya ingin berkonsultasi mengenai layanan ${serviceName} dari Gratia Choir`;
        cta.href = `https://wa.me/6285117300395?text=${encodeURIComponent(msg)}`;
        window.triggerWhatsappCtaAttention();
    }
    if (hint) {
        hint.textContent = `Topik dipilih: ${serviceName}`;
        hint.classList.remove('opacity-0');
    }
};
