/*

    Tooplate 2169 Hustle Bee

    https://www.tooplate.com/view/2169-hustle-bee

    Free HTML CSS Template

*/

// ===== NAV =====
const nav = document.getElementById('nav');
const navToggle = document.getElementById('navToggle');
const navLinks = document.getElementById('navLinks');
window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 40));
navToggle.addEventListener('click', () => { navToggle.classList.toggle('active'); navLinks.classList.toggle('open'); });
navLinks.querySelectorAll('a').forEach(l => l.addEventListener('click', () => { navToggle.classList.remove('active'); navLinks.classList.remove('open'); }));

// ===== SCROLL REVEAL =====
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
document.querySelectorAll('.reveal, .reveal-scale').forEach(el => observer.observe(el));

// ===== ACTIVE NAV LINK =====
const navLinkList = document.querySelectorAll('.nav-links a[data-route]');
const currentRoute = document.body.dataset.route;

function setActiveNavLink(activeLink) {
  navLinkList.forEach(link => {
    link.classList.remove('is-active');
    link.removeAttribute('aria-current');
  });

  if (activeLink) {
    activeLink.classList.add('is-active');
    activeLink.setAttribute('aria-current', 'page');
  }
}

const routeLink = Array.from(navLinkList).find(link =>
  link.dataset.route && link.dataset.route === currentRoute
);
setActiveNavLink(routeLink);

const hashLinks = Array.from(navLinkList).filter(link => link.getAttribute('href').startsWith('#'));
if (hashLinks.length) {
  const sections = document.querySelectorAll('section[id]');

  window.addEventListener('scroll', () => {
    const currentSection = Array.from(sections)
      .reverse()
      .find(section => scrollY >= section.offsetTop - 120);
    const hashLink = currentSection
      ? hashLinks.find(link => link.getAttribute('href') === '#' + currentSection.id)
      : null;

    setActiveNavLink(hashLink || routeLink);
  });
}