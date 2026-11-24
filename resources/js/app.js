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

    // Smooth scroll for anchor clicks
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            if (targetId && targetId !== '#') {
                const targetEl = document.querySelector(targetId);
                if (targetEl) {
                    e.preventDefault();
                    lenis.scrollTo(targetEl, { offset: -70 });
                }
            }
        });
    });

    window.lenis = lenis;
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
