// ── Mobile Nav ──────────────────────────────────
const menuBtn = document.getElementById('menuBtn')
const mobileNav = document.getElementById('mobileNav')
const closeNav = document.getElementById('closeNav')
const overlay = document.getElementById('navOverlay')

function openNav () {
  mobileNav.classList.add('open')
  document.body.style.overflow = 'hidden'
}
function closeNavFn () {
  mobileNav.classList.remove('open')
  document.body.style.overflow = ''
}

menuBtn.addEventListener('click', openNav)
closeNav.addEventListener('click', closeNavFn)
overlay.addEventListener('click', closeNavFn)
mobileNav
  .querySelectorAll('a')
  .forEach(a => a.addEventListener('click', closeNavFn))

// ── Scroll reveal ───────────────────────────────
const observer = new IntersectionObserver(
  entries => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('in'), i * 60)
        observer.unobserve(e.target)
      }
    })
  },
  { threshold: 0.12 }
)

document.querySelectorAll('.reveal').forEach(el => observer.observe(el))

// ── Active nav link on scroll ───────────────────
const sections = document.querySelectorAll('section[id], div[id="request"]')
const navLinks = document.querySelectorAll('nav a')
window.addEventListener(
  'scroll',
  () => {
    let current = ''
    sections.forEach(s => {
      if (window.scrollY >= s.offsetTop - 120) current = s.id
    })
    navLinks.forEach(a => {
      a.classList.remove('active')
      if (a.getAttribute('href') === '#' + current) a.classList.add('active')
    })
  },
  { passive: true }
)
