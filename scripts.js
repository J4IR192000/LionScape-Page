    const header = document.getElementById('site-header');
    const burger = document.getElementById('burger');
    const mobileMenu = document.getElementById('mobile-menu');
    const navLinks = document.querySelectorAll('nav a, .mobile-menu a');
    let lastScroll = 0;

    window.addEventListener('scroll', () => {
      const currentScroll = window.pageYOffset;
      if (currentScroll > lastScroll && currentScroll > 80) {
        header.classList.add('hide');
      } else {
        header.classList.remove('hide');
      }
      lastScroll = currentScroll;
    });

    burger.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
    });

    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.remove('open');
      });
    });

    const sectionIds = ['inicio', 'quienes-somos', 'servicios', 'referencias', 'contacto'];
    const sections = sectionIds.map(id => document.getElementById(id));
    const navItems = Array.from(document.querySelectorAll('nav a'));

    window.addEventListener('scroll', () => {
      const fromTop = window.scrollY + 120;
      let currentIndex = 0;
      sections.forEach((section, index) => {
        if (section.offsetTop <= fromTop) {
          currentIndex = index;
        }
      });
      navItems.forEach((link, index) => {
        link.classList.toggle('active', index === currentIndex);
      });
    });