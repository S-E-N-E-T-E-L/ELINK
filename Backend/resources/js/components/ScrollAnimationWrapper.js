/**
 * ScrollAnimationWrapper
 * 
 * Wrapper component that triggers animations as elements scroll into view
 * Uses Intersection Observer for performance
 */

class ScrollAnimationWrapper {
    constructor() {
        this.observer = null;
        this.init();
    }

    init() {
        const options = {
            root: null,
            rootMargin: '0px 0px -50px 0px',
            threshold: 0.1
        };

        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.triggerAnimation(entry.target);
                    this.observer.unobserve(entry.target);
                }
            });
        }, options);

        // Observe all elements with data-scroll-animate
        this.observeElements();
    }

    observeElements() {
        const elements = document.querySelectorAll('[data-scroll-animate]');
        elements.forEach(element => {
            this.observer.observe(element);
        });
    }

    triggerAnimation(element) {
        const animationType = element.getAttribute('data-scroll-animate');
        const duration = element.getAttribute('data-scroll-duration') || '0.8';

        switch (animationType) {
            case 'fade-up':
                this.fadeUp(element, duration);
                break;
            case 'fade-in':
                this.fadeIn(element, duration);
                break;
            case 'slide-left':
                this.slideLeft(element, duration);
                break;
            case 'slide-right':
                this.slideRight(element, duration);
                break;
            case 'scale-up':
                this.scaleUp(element, duration);
                break;
            default:
                this.fadeUp(element, duration);
        }
    }

    fadeUp(element, duration) {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = `all ${duration}s cubic-bezier(0.34, 1.56, 0.64, 1)`;

        // Trigger reflow to start animation
        element.offsetHeight;
        element.style.opacity = '1';
        element.style.transform = 'translateY(0)';
    }

    fadeIn(element, duration) {
        element.style.opacity = '0';
        element.style.transition = `opacity ${duration}s ease-out`;

        element.offsetHeight;
        element.style.opacity = '1';
    }

    slideLeft(element, duration) {
        element.style.opacity = '0';
        element.style.transform = 'translateX(-40px)';
        element.style.transition = `all ${duration}s cubic-bezier(0.34, 1.56, 0.64, 1)`;

        element.offsetHeight;
        element.style.opacity = '1';
        element.style.transform = 'translateX(0)';
    }

    slideRight(element, duration) {
        element.style.opacity = '0';
        element.style.transform = 'translateX(40px)';
        element.style.transition = `all ${duration}s cubic-bezier(0.34, 1.56, 0.64, 1)`;

        element.offsetHeight;
        element.style.opacity = '1';
        element.style.transform = 'translateX(0)';
    }

    scaleUp(element, duration) {
        element.style.opacity = '0';
        element.style.transform = 'scale(0.9)';
        element.style.transition = `all ${duration}s cubic-bezier(0.34, 1.56, 0.64, 1)`;

        element.offsetHeight;
        element.style.opacity = '1';
        element.style.transform = 'scale(1)';
    }
}

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new ScrollAnimationWrapper();
    });
} else {
    new ScrollAnimationWrapper();
}

export default ScrollAnimationWrapper;
