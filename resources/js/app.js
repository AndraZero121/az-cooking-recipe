import '../css/app.css';
import './bootstrap';
import Lenis from 'lenis';
import { animate, stagger } from 'framer-motion';
import 'lenis/dist/lenis.css';
import '@fortawesome/fontawesome-free/css/all.min.css';
import React from 'react';
import { createRoot } from 'react-dom/client';
import { Toaster, toast } from 'sonner';

const initLenis = () => {
    const lenis = new Lenis({
        smoothWheel: true,
        lerp: 0.12,
        duration: 1.2,
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }

    requestAnimationFrame(raf);

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const hash = link.getAttribute('href');
            const target = document.querySelector(hash);
            if (hash && target) {
                event.preventDefault();
                lenis.scrollTo(target, { offset: -80 });
            }
        });
    });
};

const initMotion = () => {
    const nodes = document.querySelectorAll('[data-motion]');
    if (!nodes.length) {
        return;
    }

    animate(
        nodes,
        { opacity: [0, 1], y: [24, 0] },
        {
            delay: stagger(0.08),
            duration: 0.8,
            ease: [0.22, 1, 0.36, 1],
        },
    );
};

const initToaster = () => {
    const container = document.getElementById('sonner-root');
    if (!container) {
        return;
    }

    const root = createRoot(container);
    root.render(React.createElement(Toaster, { position: 'top-right', richColors: true }));

    const { flash, flashError, errors } = document.body.dataset;
    if (flash) {
        toast.success(flash, { duration: 4000 });
    }
    if (flashError) {
        toast.error(flashError, { duration: 5000 });
    }
    if (errors) {
        try {
            const parsed = JSON.parse(errors);
            parsed.forEach((message, index) => {
                toast.warning(message, { duration: 5000, id: `error-${index}` });
            });
        } catch (error) {
            console.error('Failed to parse validation errors', error);
        }
    }
};

window.addEventListener('DOMContentLoaded', () => {
    initLenis();
    initMotion();
    initToaster();
    const toggle = document.getElementById('mobileMenuToggle');
    const menu = document.getElementById('mobileMenu');
    toggle?.addEventListener('click', () => {
        menu?.classList.toggle('hidden');
    });

    const profileToggle = document.getElementById('profileMenuToggle');
    const profileMenu = document.getElementById('profileMenu');
    profileToggle?.addEventListener('click', (event) => {
        event.preventDefault();
        profileMenu?.classList.toggle('hidden');
    });
    document.addEventListener('click', (event) => {
        if (!profileMenu || !profileToggle) {
            return;
        }
        if (!profileMenu.contains(event.target) && !profileToggle.contains(event.target)) {
            profileMenu.classList.add('hidden');
        }
    });
});
