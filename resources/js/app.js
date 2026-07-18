import './bootstrap';
import { initSmoothScroll } from './smooth-scroll';
import { initAnimations } from './animations';

// Livewire/Filament already boots Alpine — do not import/start a second copy.

document.addEventListener('DOMContentLoaded', () => {
    initSmoothScroll();
    initAnimations();
    document.documentElement.classList.remove('gsap-pending');
});
