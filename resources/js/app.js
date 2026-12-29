import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import Swal from 'sweetalert2';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.Chart = Chart;
window.Swal = Swal;

window.initLucide = () => {
    try {
        createIcons({ icons });
    } catch (e) {
        console.warn('Lucide init warning:', e);
    }
};

window.confirmDelete = (formId, message = 'This action cannot be undone!') => {
    Swal.fire({
        title: 'Are you sure?',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, proceed',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId)?.submit();
        }
    });
};

window.addEventListener('DOMContentLoaded', () => {
    window.initLucide();

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const progress = document.createElement('div');
    progress.className = 'scroll-progress';
    progress.setAttribute('aria-hidden', 'true');
    document.body.prepend(progress);

    const revealTargets = document.querySelectorAll(
        '#about .lg\\:grid, #facilities article, #academics [x-data] , #gallery .max-w-7xl, #school-video .grid, #notices .grid, #contact .grid'
    );

    revealTargets.forEach((element, index) => {
        element.classList.add('public-reveal');
        if (index % 3 === 1) element.classList.add('public-reveal-delay-1');
        if (index % 3 === 2) element.classList.add('public-reveal-delay-2');
    });

    if (!reducedMotion && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealTargets.forEach((element) => revealObserver.observe(element));
    } else {
        revealTargets.forEach((element) => element.classList.add('is-visible'));
    }

    if (!reducedMotion) {
        let ticking = false;

        const updatePublicMotion = () => {
            const scrollTop = window.scrollY;
            const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.width = `${maxScroll > 0 ? (scrollTop / maxScroll) * 100 : 0}%`;

            const hero = document.querySelector('#home');
            const heroImage = hero?.querySelector('img');
            if (hero && heroImage) {
                const offset = Math.min(Math.max(scrollTop - hero.offsetTop, 0), hero.offsetHeight);
                heroImage.style.transform = `translate3d(0, ${offset * 0.16}px, 0) scale(1.06)`;
            }

            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(updatePublicMotion);
                ticking = true;
            }
        }, { passive: true });

        updatePublicMotion();
    }
});

Alpine.start();
