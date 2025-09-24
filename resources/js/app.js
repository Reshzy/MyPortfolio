import './bootstrap';
import Alpine from 'alpinejs';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger);

window.Alpine = Alpine;
window.gsap = gsap;

// Initialize smooth scrolling with Lenis
const lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    direction: 'vertical',
    gestureDirection: 'vertical',
    smooth: true,
    mouseMultiplier: 1,
    smoothTouch: false,
    touchMultiplier: 2,
    infinite: false,
});

function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
}
requestAnimationFrame(raf);

// Custom cursor
class CustomCursor {
    constructor() {
        this.cursor = {
            dot: null,
            outline: null
        };
        this.mouse = { x: 0, y: 0 };
        this.cursorPos = { x: 0, y: 0 };
        this.cursorOutlinePos = { x: 0, y: 0 };

        this.init();
    }

    init() {
        // Add custom cursor class to body
        document.body.classList.add('custom-cursor');

        // Create cursor elements
        this.cursor.dot = document.createElement('div');
        this.cursor.dot.className = 'cursor-dot';

        this.cursor.outline = document.createElement('div');
        this.cursor.outline.className = 'cursor-outline';

        document.body.appendChild(this.cursor.dot);
        document.body.appendChild(this.cursor.outline);

        // Show cursors after a brief delay
        setTimeout(() => {
            this.cursor.dot.classList.add('active');
            this.cursor.outline.classList.add('active');
        }, 100);

        // Track mouse movement
        document.addEventListener('mousemove', (e) => {
            this.mouse.x = e.clientX;
            this.mouse.y = e.clientY;
        });

        // Hide cursors when mouse leaves window
        document.addEventListener('mouseleave', () => {
            this.cursor.dot.style.opacity = '0';
            this.cursor.outline.style.opacity = '0';
        });

        // Show cursors when mouse enters window
        document.addEventListener('mouseenter', () => {
            this.cursor.dot.style.opacity = '1';
            this.cursor.outline.style.opacity = '1';
        });

        // Add hover effects
        const hoverElements = document.querySelectorAll('a, button, .card, .btn-primary, .btn-secondary, .magnetic-button');
        hoverElements.forEach(el => {
            el.addEventListener('mouseenter', () => {
                this.cursor.outline.style.transform = 'scale(1.5)';
                this.cursor.outline.style.borderColor = 'rgba(249, 115, 22, 0.8)';
                this.cursor.dot.style.transform = 'scale(1.5)';
                this.cursor.dot.style.background = 'linear-gradient(45deg, #ea580c, #dc2626)';
            });

            el.addEventListener('mouseleave', () => {
                this.cursor.outline.style.transform = 'scale(1)';
                this.cursor.outline.style.borderColor = 'rgba(249, 115, 22, 0.5)';
                this.cursor.dot.style.transform = 'scale(1)';
                this.cursor.dot.style.background = 'linear-gradient(45deg, #f97316, #ea580c)';
            });
        });

        this.animate();
    }

    animate() {
        // Smooth cursor movement
        this.cursorPos.x += (this.mouse.x - this.cursorPos.x) * 0.15;
        this.cursorPos.y += (this.mouse.y - this.cursorPos.y) * 0.15;

        this.cursorOutlinePos.x += (this.mouse.x - this.cursorOutlinePos.x) * 0.1;
        this.cursorOutlinePos.y += (this.mouse.y - this.cursorOutlinePos.y) * 0.1;

        this.cursor.dot.style.left = this.cursorPos.x + 'px';
        this.cursor.dot.style.top = this.cursorPos.y + 'px';

        this.cursor.outline.style.left = this.cursorOutlinePos.x + 'px';
        this.cursor.outline.style.top = this.cursorOutlinePos.y + 'px';

        requestAnimationFrame(() => this.animate());
    }
}

// Magnetic button effect
class MagneticButtons {
    constructor() {
        this.buttons = document.querySelectorAll('.magnetic-button, .btn-primary, .btn-secondary');
        this.init();
    }

    init() {
        this.buttons.forEach(button => {
            button.addEventListener('mousemove', (e) => {
                const rect = button.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;

                gsap.to(button, {
                    duration: 0.3,
                    x: x * 0.3,
                    y: y * 0.3,
                    ease: "power2.out"
                });
            });

            button.addEventListener('mouseleave', () => {
                gsap.to(button, {
                    duration: 0.5,
                    x: 0,
                    y: 0,
                    ease: "elastic.out(1, 0.3)"
                });
            });
        });
    }
}

// Particle system
class ParticleSystem {
    constructor() {
        this.particles = [];
        this.init();
    }

    init() {
        const heroSection = document.querySelector('#home');
        if (!heroSection) return;

        // Create particles
        for (let i = 0; i < 20; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.width = Math.random() * 4 + 2 + 'px';
            particle.style.height = particle.style.width;
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 8 + 's';
            particle.style.animationDuration = (Math.random() * 3 + 5) + 's';

            heroSection.appendChild(particle);
            this.particles.push(particle);
        }
    }
}

// Scroll animations
class ScrollAnimations {
    constructor() {
        this.init();
    }

    init() {
        // Hero section animations
        gsap.from(".hero-content h1", {
            duration: 1.2,
            y: 100,
            opacity: 0,
            ease: "power3.out",
            delay: 0.2
        });

        gsap.from(".hero-content p", {
            duration: 1,
            y: 50,
            opacity: 0,
            ease: "power3.out",
            delay: 0.5
        });

        gsap.from(".hero-content .btn-primary, .hero-content .btn-secondary", {
            duration: 0.8,
            y: 30,
            opacity: 0,
            stagger: 0.2,
            ease: "power3.out",
            delay: 0.8
        });

        // Floating elements animation
        gsap.to(".floating-element", {
            duration: 6,
            y: -20,
            rotation: 360,
            ease: "none",
            repeat: -1,
            yoyo: true,
            stagger: 2
        });

        // Cards animation on scroll
        gsap.utils.toArray('.card').forEach((card, i) => {
            gsap.from(card, {
                scrollTrigger: {
                    trigger: card,
                    start: "top 80%",
                    end: "bottom 20%",
                    toggleActions: "play none none reverse"
                },
                duration: 0.8,
                y: 60,
                opacity: 0,
                delay: i * 0.1,
                ease: "power3.out"
            });
        });

        // Tech logos animation
        gsap.utils.toArray('.tech-logo').forEach((logo, i) => {
            gsap.from(logo, {
                scrollTrigger: {
                    trigger: logo,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                },
                duration: 0.6,
                scale: 0,
                rotation: 180,
                delay: i * 0.1,
                ease: "back.out(1.7)"
            });
        });

        // Parallax effect for background elements
        gsap.utils.toArray('.parallax-bg').forEach(bg => {
            gsap.to(bg, {
                scrollTrigger: {
                    trigger: bg,
                    start: "top bottom",
                    end: "bottom top",
                    scrub: true
                },
                yPercent: -50,
                ease: "none"
            });
        });

        // Progress bar animations
        gsap.utils.toArray('.progress-bar').forEach(bar => {
            const width = bar.style.width;
            gsap.from(bar, {
                scrollTrigger: {
                    trigger: bar,
                    start: "top 80%",
                    toggleActions: "play none none reverse"
                },
                duration: 1.5,
                width: "0%",
                ease: "power2.out"
            });
        });
    }
}

// Theme transition enhancement
class ThemeTransitions {
    constructor() {
        this.init();
    }

    init() {
        const themeToggle = document.querySelector('[x-on\\:click="darkMode = !darkMode"]');
        if (!themeToggle) return;

        themeToggle.addEventListener('click', () => {
            document.body.classList.add('theme-transition');

            // Create ripple effect
            const ripple = document.createElement('div');
            ripple.style.cssText = `
                position: fixed;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                background: radial-gradient(circle, rgba(249,115,22,0.2) 0%, transparent 70%);
                border-radius: 50%;
                transform: translate(-50%, -50%);
                pointer-events: none;
                z-index: 9999;
                transition: all 0.6s ease-out;
            `;

            document.body.appendChild(ripple);

            requestAnimationFrame(() => {
                ripple.style.width = '200vmax';
                ripple.style.height = '200vmax';
            });

            setTimeout(() => {
                ripple.remove();
                document.body.classList.remove('theme-transition');
            }, 600);
        });
    }
}

// Technology carousel
class TechCarousel {
    constructor() {
        this.init();
    }

    init() {
        const carousel = document.querySelector('.tech-carousel');
        if (!carousel) return;

        // Clone items for infinite scroll
        const items = carousel.children;
        const itemsArray = Array.from(items);

        itemsArray.forEach(item => {
            const clone = item.cloneNode(true);
            carousel.appendChild(clone);
        });
    }
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Wait a bit for AOS to initialize first
    setTimeout(() => {
        // Only initialize cursor on non-touch devices
        if (!('ontouchstart' in window)) {
            new CustomCursor();
        }

        new MagneticButtons();
        new ParticleSystem();
        new ScrollAnimations();
        new ThemeTransitions();
        new TechCarousel();

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    lenis.scrollTo(target, { offset: -100 });
                }
            });
        });

        // Force refresh AOS after our animations are loaded
        if (typeof AOS !== 'undefined') {
            AOS.refresh();
        }
    }, 100);
});

Alpine.start();