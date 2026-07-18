import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initAnimations() {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduced) {
        document.documentElement.classList.remove('gsap-pending');
        return;
    }

    const mm = gsap.matchMedia();

    mm.add('(min-width: 768px)', () => {
        const heroCopy = gsap.utils.toArray('.js-home-hero .js-hero-logos, .js-home-hero h1, .js-home-hero p, .js-home-hero a');
        if (heroCopy.length) {
            gsap.from(heroCopy, {
                y: 28,
                opacity: 0,
                duration: 0.9,
                stagger: 0.1,
                ease: 'power2.out',
            });
        }

        const visual = document.querySelector('.js-hero-visual');
        if (visual) {
            gsap.from(visual, {
                x: 36,
                opacity: 0,
                duration: 1.1,
                delay: 0.15,
                ease: 'power2.out',
            });
        }

        const wave = document.querySelector('.js-hero-wave');
        if (wave) {
            gsap.from(wave, {
                y: 16,
                opacity: 0,
                duration: 0.8,
                delay: 0.35,
                ease: 'power2.out',
            });
        }
    });

    gsap.utils.toArray('.js-page-hero').forEach((el) => {
        const targets = el.querySelectorAll('h1, p');
        if (!targets.length) {
            return;
        }

        gsap.from(targets, {
            y: 20,
            opacity: 0,
            duration: 0.7,
            stagger: 0.08,
            ease: 'power2.out',
        });
    });

    gsap.utils.toArray('.js-reveal-section').forEach((section) => {
        const items = section.querySelectorAll('.js-reveal-item');
        const targets = items.length ? items : [section];

        gsap.from(targets, {
            scrollTrigger: {
                trigger: section,
                start: 'top 80%',
            },
            y: 24,
            opacity: 0,
            duration: 0.7,
            stagger: 0.1,
            ease: 'power2.out',
        });
    });

    const header = document.querySelector('.js-site-header');
    if (header) {
        ScrollTrigger.create({
            start: 24,
            onUpdate: (self) => {
                header.classList.toggle('is-scrolled', self.scroll > 24);
            },
        });
    }
}
