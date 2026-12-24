
/**
 * ApartRent Scroll Effects
 * GSAP + ScrollTrigger + Lenis
 */

(function () {
    'use strict';

    function initApartRentScrollEffects() {
        const reduceMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        let lenis = null;

        // =====================================
        // LENIS - SMOOTH SCROLL
        // =====================================

        if (!reduceMotion && typeof window.Lenis === 'function') {
            try {
                lenis = new window.Lenis({
                    duration: 1.05,
                    smoothWheel: true,
                    smoothTouch: false,
                    wheelMultiplier: 0.9,
                    anchors: true
                });

                if (!window.gsap) {
                    function raf(time) {
                        lenis.raf(time);
                        requestAnimationFrame(raf);
                    }

                    requestAnimationFrame(raf);
                }

            } catch (error) {
                console.warn('Lenis gagal dijalankan:', error);
            }
        }

        // Hormati pengaturan reduced motion
        if (
            reduceMotion ||
            !window.gsap ||
            !window.ScrollTrigger
        ) {
            return;
        }

        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;

        gsap.registerPlugin(ScrollTrigger);

        // Sinkronisasi Lenis dengan ScrollTrigger
        if (lenis) {
            lenis.on('scroll', ScrollTrigger.update);

            gsap.ticker.add(function (time) {
                lenis.raf(time * 1000);
            });

            gsap.ticker.lagSmoothing(0);
        }

        // =====================================
        // HERO TITLE - ANIMASI PER KATA
        // =====================================

        const heroTitle = document.querySelector(
            '.hero-content h1'
        );

        if (heroTitle && !heroTitle.dataset.wordsAnimated) {
            heroTitle.dataset.wordsAnimated = 'true';

            const plainText = heroTitle.textContent
                .replace(/\s+/g, ' ')
                .trim();

            const words = plainText.split(' ');

            heroTitle.setAttribute('aria-label', plainText);

            heroTitle.innerHTML = words.map(function (word) {
                return (
                    '<span class="gsap-word" aria-hidden="true">' +
                    word +
                    '</span>'
                );
            }).join(' ');

            const wordSpans = heroTitle.querySelectorAll(
                '.gsap-word'
            );

            gsap.set(wordSpans, {
                opacity: 0,
                y: 24,
                rotateX: -25
            });

            gsap.to(wordSpans, {
                opacity: 1,
                y: 0,
                rotateX: 0,
                duration: 0.62,
                stagger: 0.075,
                ease: 'power3.out',
                delay: 0.12,
                clearProps: 'transform'
            });
        }

        // =====================================
        // CARD REVEAL SAAT SCROLL
        // =====================================

        const revealTargets = document.querySelectorAll(
            '.room-card, .why-image, .why-content, .step-card, .feature-item'
        );

        revealTargets.forEach(function (element, index) {
            gsap.fromTo(
                element,
                {
                    autoAlpha: 0,
                    y: 34
                },
                {
                    autoAlpha: 1,
                    y: 0,
                    duration: 0.72,
                    delay: Math.min(index % 3, 2) * 0.08,
                    ease: 'power2.out',

                    scrollTrigger: {
                        trigger: element,
                        start: 'top 88%',
                        once: true
                    }
                }
            );
        });

        // =====================================
        // HERO PARALLAX
        // =====================================

        const hero = document.querySelector('.hero-section');

        if (hero) {
            const heroImage = getComputedStyle(hero).backgroundImage;

            if (heroImage && heroImage !== 'none') {
                gsap.to(hero, {
                    backgroundPosition: '50% 68%',
                    ease: 'none',

                    scrollTrigger: {
                        trigger: hero,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 0.7
                    }
                });
            }
        }

        // =====================================
        // IMAGE PARALLAX
        // =====================================

        const whyImage = document.querySelector(
            '.why-image img'
        );

        if (whyImage) {
            gsap.fromTo(
                whyImage,
                {
                    yPercent: -4,
                    scale: 1.06
                },
                {
                    yPercent: 4,
                    scale: 1.06,
                    ease: 'none',

                    scrollTrigger: {
                        trigger: whyImage,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 0.8
                    }
                }
            );
        }

        // =====================================
        // CARD HOVER ANIMATION
        // =====================================

        if (
            window.matchMedia(
                '(hover: hover) and (pointer: fine)'
            ).matches
        ) {
            document.querySelectorAll(
                '.room-card, .step-card'
            ).forEach(function (card) {

                card.addEventListener('mouseenter', function () {
                    gsap.to(card, {
                        y: -7,
                        scale: 1.012,
                        duration: 0.25,
                        ease: 'power2.out',
                        overwrite: 'auto'
                    });
                });

                card.addEventListener('mouseleave', function () {
                    gsap.to(card, {
                        y: 0,
                        scale: 1,
                        duration: 0.32,
                        ease: 'power2.out',
                        overwrite: 'auto'
                    });
                });

            });
        }

        // =====================================
        // REFRESH SCROLL TRIGGER
        // =====================================

        window.addEventListener('load', function () {
            ScrollTrigger.refresh();
        }, { once: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initApartRentScrollEffects,
            { once: true }
        );
    } else {
        initApartRentScrollEffects();
    }

})();