(function() {
// ═══ PAGE NAVIGATION ═══
function showPage(id) {
  document.querySelectorAll('.page-section').forEach(s => s.classList.remove('active'));
  const page = document.getElementById('page-' + id);
  if (page) {
    page.classList.add('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
    initAnimations();
  }
}

// ═══ NAVBAR SCROLL ═══
window.addEventListener('scroll', () => {
  const nav = document.getElementById('navbar');
  nav.classList.toggle('scrolled', window.scrollY > 40);
});

// ═══ SCROLL ANIMATIONS ═══
function initAnimations() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.1 });
  document.querySelectorAll('.fade-up').forEach(el => {
    el.classList.remove('visible');
    observer.observe(el);
  });
  // Counters
  document.querySelectorAll('.counter-num').forEach(el => {
    const obs = new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) { animateCounter(el); obs.disconnect(); }
    }, { threshold: 0.5 });
    obs.observe(el);
  });
}

function animateCounter(el) {
  const span = el.querySelector('span:not(.cnt-plus):not(.cnt-pct)');
  if (!span) return;
  const target = parseInt(span.textContent);
  let current = 0;
  const step = target / 60;
  const interval = setInterval(() => {
    current = Math.min(current + step, target);
    span.textContent = Math.floor(current);
    if (current >= target) clearInterval(interval);
  }, 25);
}

// ═══ FAQ TOGGLE ═══
function toggleFaq(btn) {
  const item = btn.parentElement;
  item.classList.toggle('open');
}

// ═══ PROJECT FILTER ═══
function filterProjects(cat, btn) {
  document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('#projects-grid-full .project-card').forEach(card => {
    if (cat === 'all' || card.dataset.cat === cat) {
      card.style.display = '';
      card.style.animation = 'fadeIn 0.4s ease';
    } else {
      card.style.display = 'none';
    }
  });
}

// ═══ FORM SUBMIT ═══
function submitForm() {
  const form = document.getElementById('contactForm');
  const success = document.getElementById('formSuccess');
  if (form && success) {
    form.querySelectorAll('input, select, textarea, button').forEach(el => el.style.display = 'none');
    success.style.display = 'block';
  }
}

// ═══ MOBILE MENU ═══
function toggleMobileMenu() {
  document.getElementById('mobileMenu').classList.toggle('open');
  document.getElementById('mobileOverlay').classList.toggle('open');
  document.body.style.overflow = document.getElementById('mobileMenu').classList.contains('open') ? 'hidden' : '';
}

// ═══ INIT ═══
document.addEventListener('DOMContentLoaded', () => {
  initAnimations();
  // Trigger scrolled state check
  document.getElementById('navbar').classList.add('scrolled');
});

window.showPage = showPage;
window.toggleMobileMenu = toggleMobileMenu;
window.toggleFaq = toggleFaq;
window.filterProjects = filterProjects;
window.submitForm = submitForm;
})();
