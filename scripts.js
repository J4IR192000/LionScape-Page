    const header = document.getElementById('site-header');
    const burger = document.getElementById('burger');
    const mobileMenu = document.getElementById('mobile-menu');
    const navLinks = document.querySelectorAll('nav a, .mobile-menu a');

    burger.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
    });

    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.remove('open');
      });
    });

    const sectionIds = ['home', 'about', 'services', 'references', 'contact'];
    const sections = sectionIds.map(id => document.getElementById(id));
    const navItems = Array.from(document.querySelectorAll('nav a'));

    window.addEventListener('scroll', () => {
      const fromTop = window.scrollY + 120;
      let currentIndex = 0;
      sections.forEach((section, index) => {
        if (section && section.offsetTop <= fromTop) {
          currentIndex = index;
        }
      });
      navItems.forEach((link, index) => {
        link.classList.toggle('active', index === currentIndex);
      });
    });

    // Carousel functionality
    let currentCarouselIndex = 0;
    const carouselImages = document.querySelectorAll('.carousel-image');
    const carouselContainer = document.querySelector('.carousel');
    const carouselPrev = document.querySelector('.carousel-prev');
    const carouselNext = document.querySelector('.carousel-next');
    let autoSlideInterval;

    function showCarouselImage(index) {
      if (carouselImages.length === 0) return;
      currentCarouselIndex = (index + carouselImages.length) % carouselImages.length;
      carouselImages.forEach((img, i) => {
        img.style.opacity = i === currentCarouselIndex ? '1' : '0';
        img.style.position = i === currentCarouselIndex ? 'relative' : 'absolute';
      });
    }

    function autoSlide() {
      showCarouselImage(currentCarouselIndex + 1);
    }

    if (carouselPrev) {
      carouselPrev.addEventListener('click', () => {
        showCarouselImage(currentCarouselIndex - 1);
      });
    }

    if (carouselNext) {
      carouselNext.addEventListener('click', () => {
        showCarouselImage(currentCarouselIndex + 1);
      });
    }

    // Initialize carousel and start auto-slide
    if (carouselImages.length > 0) {
      showCarouselImage(0);
      autoSlideInterval = setInterval(autoSlide, 5000);
    }
