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

// Mobile Menu Toggle Listeners (CSP-safe, no inline onclick)
document.querySelectorAll('[data-mobile-menu-toggle]').forEach((el) => {
    el.addEventListener('click', () => window.toggleMobileMenu());
});

// Service Tag Selector Listeners (CSP-safe, no inline onclick)
document.querySelectorAll('[data-service-btn]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const serviceName = btn.dataset.serviceBtn || btn.textContent.trim();
        window.selectServiceTag(btn, serviceName);
    });
});

// Prestasi Category Filter (replaces Alpine runtime for strict CSP)
const prestasiSection = document.querySelector('[data-prestasi-filter]');
if (prestasiSection) {
    const cards = Array.from(prestasiSection.querySelectorAll('[data-achievement-level]'));
    const counterBtns = Array.from(prestasiSection.querySelectorAll('[data-achievement-filter-btn]'));
    const pillBtns = Array.from(prestasiSection.querySelectorAll('[data-achievement-pill]'));

    const applyFilter = (level) => {
        cards.forEach((card) => {
            const matches = level === 'semua' || card.dataset.achievementLevel === level;
            card.classList.toggle('hidden', !matches);
        });

        counterBtns.forEach((btn) => {
            const target = btn.dataset.achievementFilterBtn;
            btn.classList.remove('ring-2', 'ring-[#862B7A]/30', 'ring-indigo-500/30', 'ring-[#FFBC01]/50');
            if (target === level) {
                if (level === 'nasional') btn.classList.add('ring-2', 'ring-indigo-500/30');
                else if (level === 'internasional') btn.classList.add('ring-2', 'ring-[#FFBC01]/50');
                else btn.classList.add('ring-2', 'ring-[#862B7A]/30');
            }
        });

        pillBtns.forEach((btn) => {
            const active = btn.dataset.achievementPill === level;
            btn.classList.toggle('bg-[#862B7A]', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('shadow-sm', active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('text-[#6B6B6B]', !active);
            btn.classList.toggle('border', !active);
            btn.classList.toggle('border-gray-200', !active);
        });
    };

    counterBtns.forEach((btn) => btn.addEventListener('click', () => applyFilter(btn.dataset.achievementFilterBtn)));
    pillBtns.forEach((btn) => btn.addEventListener('click', () => applyFilter(btn.dataset.achievementPill)));
}

// Dokumentasi Year Filter & Sort (replaces Alpine runtime for strict CSP)
const videoGallery = document.querySelector('[data-video-gallery]');
if (videoGallery) {
    const items = Array.from(videoGallery.querySelectorAll('[data-video-item]'));
    const yearBtns = Array.from(videoGallery.querySelectorAll('[data-year-filter-btn]'));
    const sortBtn = videoGallery.querySelector('[data-video-sort-btn]');
    const sortIcon = videoGallery.querySelector('[data-sort-icon]');
    const sortLabel = videoGallery.querySelector('[data-sort-label]');

    let selectedYear = 'all';
    let sortAsc = false;

    const renderGallery = () => {
        const total = items.length;
        items.forEach((item) => {
            const matches = selectedYear === 'all' || item.dataset.year === selectedYear;
            item.classList.toggle('hidden', !matches);
            const idx = parseInt(item.dataset.index || '0', 10);
            item.style.order = String(sortAsc ? total - idx : idx);
        });

        yearBtns.forEach((btn) => {
            const btnYear = btn.dataset.yearFilterBtn;
            const active = btnYear === selectedYear;
            btn.classList.remove('bg-[#1A1A1A]', 'bg-[#862B7A]', 'text-white', 'shadow-sm', 'bg-[#F7F5F8]', 'text-[#6B6B6B]', 'border', 'border-gray-200');
            if (active) {
                btn.classList.add(btnYear === 'all' ? 'bg-[#1A1A1A]' : 'bg-[#862B7A]', 'text-white', 'shadow-sm');
            } else {
                btn.classList.add('bg-[#F7F5F8]', 'text-[#6B6B6B]', 'border', 'border-gray-200');
            }
        });

        if (sortIcon) sortIcon.classList.toggle('rotate-180', sortAsc);
        if (sortLabel) sortLabel.textContent = sortAsc ? 'Tahun: Terlama → Terbaru' : 'Tahun: Terbaru → Terlama';
    };

    yearBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedYear = btn.dataset.yearFilterBtn || 'all';
            renderGallery();
        });
    });

    if (sortBtn) {
        sortBtn.addEventListener('click', () => {
            sortAsc = !sortAsc;
            renderGallery();
        });
    }

    renderGallery();
}

// Click-to-play Video Embed (replaces Alpine runtime for strict CSP)
document.querySelectorAll('[data-video-card]').forEach((card) => {
    const ytId = card.dataset.youtubeId;
    const title = card.dataset.videoTitle || 'YouTube video player';
    const poster = card.querySelector('[data-video-poster]');
    const player = card.querySelector('[data-video-player]');
    const label = card.querySelector('[data-video-toggle-label]');
    let isPlaying = false;

    const updateState = () => {
        if (!poster || !player) return;
        if (isPlaying && ytId) {
            poster.classList.add('hidden');
            player.classList.remove('hidden');
            if (!player.querySelector('iframe')) {
                const iframe = document.createElement('iframe');
                iframe.src = `https://www.youtube-nocookie.com/embed/${ytId}?autoplay=1&rel=0`;
                iframe.title = title;
                iframe.className = 'w-full h-full border-0';
                iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
                iframe.allowFullscreen = true;
                player.appendChild(iframe);
            }
            if (label) label.textContent = 'Tutup Pemutar';
        } else {
            player.innerHTML = '';
            player.classList.add('hidden');
            poster.classList.remove('hidden');
            if (label) label.textContent = 'Putar Video';
        }
    };

    card.querySelectorAll('[data-video-toggle]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            isPlaying = !isPlaying;
            updateState();
        });
    });
});

// Org Chart SVG Orthogonal Connectors & Triangle Arrowheads
const orgCanvas = document.getElementById('org-chart-canvas');
const orgSvg = document.getElementById('org-chart-svg');
if (orgCanvas && orgSvg) {
    const solidStroke = '#D8B4FE';
    const dashedStroke = '#862B7A';

    const rectRel = (el) => {
        const c = orgCanvas.getBoundingClientRect();
        const r = el.getBoundingClientRect();
        return {
            left: r.left - c.left,
            right: r.right - c.left,
            top: r.top - c.top,
            bottom: r.bottom - c.top,
            cx: (r.left + r.right) / 2 - c.left,
            cy: (r.top + r.bottom) / 2 - c.top,
        };
    };

    const addPath = (d, { stroke = solidStroke, width = 2, dashed = false } = {}) => {
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('d', d);
        path.setAttribute('fill', 'none');
        path.setAttribute('stroke', stroke);
        path.setAttribute('stroke-width', String(width));
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        if (dashed) path.setAttribute('stroke-dasharray', '6 5');
        orgSvg.appendChild(path);
    };

    const addArrowHead = (tipX, tipY, direction, { fill = dashedStroke, size = 9 } = {}) => {
        const halfW = size * 0.55;
        const points = direction === 'down'
            ? `${tipX},${tipY} ${tipX - halfW},${tipY - size} ${tipX + halfW},${tipY - size}`
            : `${tipX},${tipY} ${tipX - halfW},${tipY + size} ${tipX + halfW},${tipY + size}`;
        const poly = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
        poly.setAttribute('points', points);
        poly.setAttribute('fill', fill);
        orgSvg.appendChild(poly);
    };

    const drawConnectors = () => {
        orgSvg.querySelectorAll('path, polygon').forEach((el) => el.remove());
        if (orgCanvas.offsetParent === null) return;

        const get = (id) => {
            const el = document.getElementById(id);
            return el ? rectRel(el) : null;
        };

        const dosen = get('org-dosen');
        const artistic = get('org-artistic');
        const ketua = get('org-ketua-umum');
        const dewan = get('org-dewan');
        const k1 = get('org-ketua-1');
        const k2 = get('org-ketua-2');
        const k3 = get('org-ketua-3');
        const bendahara = get('org-bendahara');
        const sek1 = get('org-sekretaris-1');
        const sek2 = get('org-sekretaris-2');
        const kepelatihan = get('org-kepelatihan');
        const pengarsipan = get('org-pengarsipan');
        const humas = get('org-humas');
        const hr = get('org-hr');
        const sarpras = get('org-sarpras');
        const danus = get('org-danus');

        if (!dosen || !ketua || !k1 || !k2 || !k3) return;

        addPath(`M ${dosen.cx} ${dosen.bottom} L ${ketua.cx} ${ketua.top}`);
        if (artistic) addPath(`M ${artistic.right} ${ketua.cy} L ${ketua.left} ${ketua.cy}`, { stroke: dashedStroke, dashed: true });
        if (dewan) addPath(`M ${ketua.right} ${ketua.cy} L ${dewan.left} ${ketua.cy}`, { stroke: dashedStroke, dashed: true });

        const mainBusY = Math.round((ketua.bottom + k2.top) / 2);
        addPath(`M ${ketua.cx} ${ketua.bottom} L ${ketua.cx} ${mainBusY}`);
        addPath(`M ${k1.cx} ${mainBusY} L ${k3.cx} ${mainBusY}`);
        addPath(`M ${k1.cx} ${mainBusY} L ${k1.cx} ${k1.top}`);
        addPath(`M ${k2.cx} ${mainBusY} L ${k2.cx} ${k2.top}`);
        addPath(`M ${k3.cx} ${mainBusY} L ${k3.cx} ${k3.top}`);

        if (bendahara && sek1) {
            const adminDropX = Math.round((k1.right + k2.left) / 2);
            const adminBusY = Math.round((Math.max(k1.bottom, k2.bottom) + bendahara.top) / 2);
            addPath(`M ${adminDropX} ${mainBusY} L ${adminDropX} ${adminBusY}`);
            addPath(`M ${bendahara.cx} ${adminBusY} L ${sek1.cx} ${adminBusY}`);
            addPath(`M ${bendahara.cx} ${adminBusY} L ${bendahara.cx} ${bendahara.top}`);
            addPath(`M ${sek1.cx} ${adminBusY} L ${sek1.cx} ${sek1.top}`);
        }
        if (sek1 && sek2) addPath(`M ${sek1.cx} ${sek1.bottom} L ${sek2.cx} ${sek2.top}`);

        if (kepelatihan && pengarsipan) {
            const busDiv1Y = Math.round(((sek2 ? sek2.bottom : k1.bottom) + kepelatihan.top) / 2);
            addPath(`M ${k1.cx} ${k1.bottom} L ${k1.cx} ${busDiv1Y}`);
            addPath(`M ${kepelatihan.cx} ${busDiv1Y} L ${pengarsipan.cx} ${busDiv1Y}`);
            addPath(`M ${kepelatihan.cx} ${busDiv1Y} L ${kepelatihan.cx} ${kepelatihan.top}`);
            addPath(`M ${pengarsipan.cx} ${busDiv1Y} L ${pengarsipan.cx} ${pengarsipan.top}`);
        }

        if (humas && hr) {
            const busDiv2Y = Math.round(((sek2 ? sek2.bottom : k2.bottom) + humas.top) / 2);
            addPath(`M ${k2.cx} ${k2.bottom} L ${k2.cx} ${busDiv2Y}`);
            addPath(`M ${humas.cx} ${busDiv2Y} L ${hr.cx} ${busDiv2Y}`);
            addPath(`M ${humas.cx} ${busDiv2Y} L ${humas.cx} ${humas.top}`);
            addPath(`M ${hr.cx} ${busDiv2Y} L ${hr.cx} ${hr.top}`);
        }

        if (sarpras && danus) {
            const busDiv3Y = Math.round(((sek2 ? sek2.bottom : k3.bottom) + sarpras.top) / 2);
            addPath(`M ${k3.cx} ${k3.bottom} L ${k3.cx} ${busDiv3Y}`);
            addPath(`M ${sarpras.cx} ${busDiv3Y} L ${danus.cx} ${busDiv3Y}`);
            addPath(`M ${sarpras.cx} ${busDiv3Y} L ${sarpras.cx} ${sarpras.top}`);
            addPath(`M ${danus.cx} ${busDiv3Y} L ${danus.cx} ${danus.top}`);
        }

        if (artistic && kepelatihan) {
            const laneDownX = Math.round(kepelatihan.left + 16);
            const laneUpX = Math.round(kepelatihan.left + 34);
            const topY = artistic.bottom + 2;
            const bottomY = kepelatihan.top - 2;

            addPath(`M ${laneDownX} ${topY} L ${laneDownX} ${bottomY - 7}`, { stroke: dashedStroke, width: 2.2, dashed: true });
            addArrowHead(laneDownX, bottomY, 'down', { fill: dashedStroke, size: 9 });

            addPath(`M ${laneUpX} ${bottomY} L ${laneUpX} ${topY + 7}`, { stroke: dashedStroke, width: 2.2, dashed: true });
            addArrowHead(laneUpX, topY, 'up', { fill: dashedStroke, size: 9 });
        }
    };

    requestAnimationFrame(drawConnectors);
    window.addEventListener('resize', drawConnectors);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(drawConnectors);
    if (typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(drawConnectors).observe(orgCanvas);
    }
}
