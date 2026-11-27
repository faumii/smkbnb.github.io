document.addEventListener('DOMContentLoaded', () => {
  const header = document.getElementById('siteHeader');
  const toggle = document.getElementById('mobileToggle');
  const navCollapse = document.getElementById('navCollapse');

  // Ensure responsive flex/block sync on resize
  const syncNav = () => {
    if (!navCollapse) return;
    if (window.innerWidth > 820) {
      navCollapse.style.display = 'flex';
      navCollapse.classList.remove('open');
    } else if (!navCollapse.classList.contains('open')) {
      navCollapse.style.display = '';
    }
  };
  syncNav();
  window.addEventListener('resize', syncNav);

  if (toggle && navCollapse) {
    toggle.addEventListener('click', () => {
      const isOpen = navCollapse.classList.toggle('open');
      navCollapse.style.display = isOpen ? 'flex' : '';
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  }

  window.addEventListener('scroll', () => {
    if (!header) return;
    header.classList.toggle('scrolled', window.scrollY > 18);
  });

  // Scroll reveal observer
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && reveals.length > 0) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );
    reveals.forEach((el) => observer.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('visible'));
  }

  // Live image preview on article form
  const imageInput = document.getElementById('articleImageInput');
  const previewImg = document.getElementById('articleImagePreview');
  if (imageInput && previewImg) {
    imageInput.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        if (ev.target?.result) {
          previewImg.src = ev.target.result;
        }
      };
      reader.readAsDataURL(file);
    });
  }
});
