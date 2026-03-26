// ============================================================
// Bishop Stuart Demonstration Primary School - Main JS
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // --- Navbar: sticky + scroll class ---
    const navbar = document.getElementById('mainNav');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
        if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 60);
        if (backToTop) backToTop.classList.toggle('visible', window.scrollY > 400);
    });

    // --- Mobile nav toggle ---
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('open');
            navToggle.classList.toggle('active');
        });
    }

    // --- Mobile dropdowns ---
    document.querySelectorAll('.has-dropdown > a').forEach(link => {
        link.addEventListener('click', function (e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                this.parentElement.classList.toggle('open');
            }
        });
    });

    // --- Back to top ---
    if (backToTop) {
        backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    // --- Auto-dismiss flash messages ---
    const flash = document.getElementById('flashMsg');
    if (flash) setTimeout(() => flash.remove(), 5000);

    // --- Lightbox ---
    initLightbox();

    // --- Gallery filter ---
    initGalleryFilter();

    // --- Activity filter ---
    initActivityFilter();

    // --- Counter animation ---
    initCounters();

    // --- Newsletter form ---
    initNewsletter();

    // --- Animate on scroll ---
    initScrollAnimations();
});

// ============================================================
// Lightbox
// ============================================================
function initLightbox() {
    const lightbox   = document.getElementById('lightbox');
    const lbImg      = document.getElementById('lightboxImg');
    const lbCaption  = document.getElementById('lightboxCaption');
    const lbClose    = document.getElementById('lightboxClose');
    const lbPrev     = document.getElementById('lightboxPrev');
    const lbNext     = document.getElementById('lightboxNext');
    if (!lightbox) return;

    let images   = [];
    let currentIdx = 0;

    function openLightbox(idx) {
        currentIdx = idx;
        lbImg.src = images[idx].src;
        if (lbCaption) lbCaption.textContent = images[idx].caption;
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
        lbImg.src = '';
    }

    function showImage(idx) {
        currentIdx = (idx + images.length) % images.length;
        lbImg.src = images[currentIdx].src;
        if (lbCaption) lbCaption.textContent = images[currentIdx].caption;
    }

    // Collect all gallery items
    document.querySelectorAll('.gallery-item').forEach((item, i) => {
        const img = item.querySelector('img');
        if (img) {
            images.push({ src: img.src, caption: img.alt || '' });
            item.addEventListener('click', () => openLightbox(i));
            item.setAttribute('tabindex', '0');
            item.addEventListener('keypress', e => { if (e.key === 'Enter') openLightbox(i); });
        }
    });

    if (lbClose) lbClose.addEventListener('click', closeLightbox);
    if (lbPrev)  lbPrev.addEventListener('click',  () => showImage(currentIdx - 1));
    if (lbNext)  lbNext.addEventListener('click',  () => showImage(currentIdx + 1));
    lightbox.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
    document.addEventListener('keydown', e => {
        if (!lightbox.classList.contains('active')) return;
        if (e.key === 'Escape')     closeLightbox();
        if (e.key === 'ArrowLeft')  showImage(currentIdx - 1);
        if (e.key === 'ArrowRight') showImage(currentIdx + 1);
    });
}

// ============================================================
// Gallery Filter
// ============================================================
function initGalleryFilter() {
    const tabs  = document.querySelectorAll('.filter-tab[data-gallery]');
    const items = document.querySelectorAll('.gallery-item');
    if (!tabs.length) return;

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const cat = tab.dataset.gallery;
            items.forEach(item => {
                const match = cat === 'all' || item.dataset.category === cat;
                item.style.display = match ? 'block' : 'none';
            });
        });
    });
}

// ============================================================
// Activity Filter
// ============================================================
function initActivityFilter() {
    const tabs  = document.querySelectorAll('.filter-tab[data-activity]');
    const items = document.querySelectorAll('.activity-card');
    if (!tabs.length) return;

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const cat = tab.dataset.activity;
            items.forEach(item => {
                const match = cat === 'all' || item.dataset.category === cat;
                item.style.animation = 'none';
                item.style.display   = match ? '' : 'none';
                if (match) { item.style.animation = ''; item.classList.add('animate-in'); }
            });
        });
    });
}

// ============================================================
// Animated counters
// ============================================================
function initCounters() {
    const counters = document.querySelectorAll('.counter');
    if (!counters.length) return;

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el     = entry.target;
            const target = parseInt(el.dataset.target || el.textContent);
            const suffix = el.dataset.suffix || '';
            let current  = 0;
            const step   = Math.ceil(target / 60);
            const timer  = setInterval(() => {
                current = Math.min(current + step, target);
                el.textContent = current.toLocaleString() + suffix;
                if (current >= target) clearInterval(timer);
            }, 30);
            observer.unobserve(el);
        });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
}

// ============================================================
// Newsletter form (AJAX)
// ============================================================
function initNewsletter() {
    const form = document.getElementById('newsletterForm');
    const msg  = document.getElementById('newsletterMsg');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        const data = Object.fromEntries(new FormData(form));

        if (!data.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email)) {
            showFormMsg(msg, 'error', 'Please enter a valid email address.');
            return;
        }

        btn.innerHTML = '<span class="spinner"></span> Subscribing...';
        btn.disabled = true;

        try {
            const res  = await fetch('/api/newsletter.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data),
            });
            const json = await res.json();
            if (json.success) {
                showFormMsg(msg, 'success', '✓ Subscribed! Thank you for joining us.');
                form.reset();
            } else {
                showFormMsg(msg, 'error', json.message || 'Something went wrong. Please try again.');
            }
        } catch {
            showFormMsg(msg, 'error', 'Network error. Please try again.');
        } finally {
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> Subscribe';
            btn.disabled = false;
        }
    });
}

// ============================================================
// Scroll animations
// ============================================================
function initScrollAnimations() {
    const animates = document.querySelectorAll('.animate-on-scroll');
    if (!animates.length) return;

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    animates.forEach(el => observer.observe(el));
}

// ============================================================
// Form validation helpers
// ============================================================
function validateForm(formId, rules) {
    const form  = document.getElementById(formId);
    let   valid = true;

    // Clear previous errors
    form.querySelectorAll('.form-group').forEach(g => g.classList.remove('has-error'));

    rules.forEach(({ field, message, test }) => {
        const el    = form.querySelector(`[name="${field}"]`);
        const group = el?.closest('.form-group');
        if (!el || !group) return;

        const value = el.value.trim();
        const pass  = typeof test === 'function' ? test(value) : (value !== '');

        if (!pass) {
            group.classList.add('has-error');
            let errEl = group.querySelector('.error-msg');
            if (!errEl) {
                errEl = document.createElement('div');
                errEl.className = 'error-msg';
                group.appendChild(errEl);
            }
            errEl.textContent = message;
            errEl.style.display = 'block';
            valid = false;
        }
    });

    return valid;
}

// ============================================================
// Admission form submission
// ============================================================
const admissionForm = document.getElementById('admissionForm');
if (admissionForm) {
    admissionForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const rules = [
            { field: 'student_first_name', message: 'First name is required.' },
            { field: 'student_last_name',  message: 'Last name is required.' },
            { field: 'date_of_birth',      message: 'Date of birth is required.' },
            { field: 'class_applied',      message: 'Please select a class.' },
            { field: 'gender',             message: 'Please select gender.' },
            { field: 'parent_name',        message: 'Parent/guardian name is required.' },
            { field: 'parent_email',       message: 'Email is required.', test: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) },
            { field: 'parent_phone',       message: 'Phone number is required.' },
            { field: 'parent_relation',    message: 'Relationship is required.' },
        ];

        if (!validateForm('admissionForm', rules)) return;

        const btn = admissionForm.querySelector('.btn-submit');
        btn.innerHTML = '<span class="spinner"></span> Submitting Application...';
        btn.disabled = true;

        const fd = new FormData(admissionForm);
        try {
            const res  = await fetch('/api/apply.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (json.success) {
                document.getElementById('admissionFormWrap').style.display = 'none';
                document.getElementById('successBox').style.display = 'block';
                window.scrollTo({ top: document.getElementById('successBox').offsetTop - 100, behavior: 'smooth' });
            } else {
                showAlert('error', json.message || 'Submission failed. Please try again.');
            }
        } catch {
            showAlert('error', 'Network error. Please check your connection and try again.');
        } finally {
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Application';
            btn.disabled = false;
        }
    });
}

// ============================================================
// Contact form submission
// ============================================================
const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const rules = [
            { field: 'name',    message: 'Your name is required.' },
            { field: 'email',   message: 'Valid email is required.', test: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) },
            { field: 'subject', message: 'Subject is required.' },
            { field: 'message', message: 'Message is required.' },
        ];
        if (!validateForm('contactForm', rules)) return;

        const btn  = contactForm.querySelector('button[type="submit"]');
        btn.innerHTML = '<span class="spinner"></span> Sending...';
        btn.disabled = true;

        const data = Object.fromEntries(new FormData(contactForm));
        try {
            const res  = await fetch('/api/contact.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const json = await res.json();
            if (json.success) {
                document.getElementById('contactFormWrap').style.display = 'none';
                document.getElementById('contactSuccess').style.display = 'block';
            } else {
                showAlert('error', json.message || 'Failed to send. Please try again.');
            }
        } catch {
            showAlert('error', 'Network error. Please try again later.');
        } finally {
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
            btn.disabled = false;
        }
    });
}

// ============================================================
// Utility helpers
// ============================================================
function showFormMsg(el, type, text) {
    if (!el) return;
    el.textContent = text;
    el.className   = 'newsletter-msg';
    el.style.color = type === 'success' ? '#6ee7b7' : '#fca5a5';
    el.style.display = 'block';
}

function showAlert(type, message) {
    const alertEl = document.createElement('div');
    alertEl.className = `flash-message flash-${type}`;
    alertEl.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}
        <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>`;
    document.body.appendChild(alertEl);
    setTimeout(() => alertEl.remove(), 6000);
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// File upload display
document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function () {
        const display = this.closest('.file-upload')?.querySelector('.file-name');
        if (display && this.files[0]) {
            display.textContent = this.files[0].name;
        }
    });
});
