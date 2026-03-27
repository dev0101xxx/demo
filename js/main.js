// current year
const yearEl = document.getElementById('year');
if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
}

// simple scroll reveal
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, {threshold: 0.18});

document.querySelectorAll('.fade-in-up').forEach(el => observer.observe(el));

// navbar active state (для index.html)
const navLinks = document.querySelectorAll('.mh-nav-link');
const sections = [...document.querySelectorAll('section, header')];

function setActiveNav() {
    if (!sections.length) return;
    const scrollPos = window.scrollY + 90;
    let currentId = 'home';

    for (const sec of sections) {
        if (sec.id && sec.offsetTop <= scrollPos) {
            currentId = sec.id;
        }
    }

    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (!href || !href.startsWith('#')) return;
        const id = href.replace('#', '');
        link.classList.toggle('active', id === currentId);
    });
}

window.addEventListener('scroll', setActiveNav);
setActiveNav();

// Bootstrap custom form validation
(function () {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
