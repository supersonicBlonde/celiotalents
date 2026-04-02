import domReady from '@roots/sage/client/dom-ready';

/**
 * Application entrypoint
 */
domReady(async () => {
  // ...
});

/**
 * @see {@link https://webpack.js.org/api/hot-module-replacement/}
 */
if (import.meta.webpackHot) import.meta.webpackHot.accept(console.error);

// import Swiper bundle with all modules installed
import Swiper from 'swiper/bundle';

// import styles bundle
import 'swiper/css/bundle';


/**
SLIDER HOME
 */
const swiper = new Swiper('.swiper', {
  // Optional parameters
  direction: 'horizontal',

  spaceBetween: 30,
  slidesPerView: 1.25,

  // Navigation arrows
  navigation: {
    nextEl: '.swiper-next',
    prevEl: '.swiper-prev',
  },
  on: {
    // When swiper reaches the first slide
    reachBeginning: function () {
      document.querySelector('.swiper-prev').style.opacity = 0.5;
    },
    // When swiper reaches the last slide
    reachEnd: function () {
      document.querySelector('.swiper-next').style.opacity = 0.5;
    },
    // On slide change, reset the button opacity
    slideChange: function () {
      document.querySelector('.swiper-next').style.opacity = 1;
      document.querySelector('.swiper-prev').style.opacity = 1;
    }
  },
  breakpoints: {
    // when window width is >= 320px
    320: {
      slidesPerView: 1.25
    },
    // when window width is >= 768
    768: {
      slidesPerView: 2.25,
     
    },
    // when window width is >= 640px
    1024: {
      slidesPerView: 1,
    
    }
  }

});

/**
SLIDER TESTIMONIALS
 */
const swiper_testimonials = new Swiper('.swiper-testimonials', {
  // Optional parameters
  direction: 'horizontal',
  loop: true,
  spaceBetween: 50,
  slidesPerView: 1.75,
 
  breakpoints: {
    // when window width is >= 320px
    320: {
      slidesPerView: 1.75
    },
    // when window width is >= 480px
    768: {
      slidesPerView: 3,
     
    },
    // when window width is >= 640px
    1024: {
      slidesPerView: 4,
    
    }
  }
});

/**
SLIDER IMAGES
 */
const swiper_images = new Swiper('.swiper-slide-images', {
  // Optional parameters
  direction: 'horizontal',

  spaceBetween: 32,
  slidesPerView: 1.25, // Default for mobile



  // Navigation arrows
  navigation: {
    nextEl: '.swiper-next',
    prevEl: '.swiper-prev',
  },
  on: {
    // When swiper reaches the first slide
    reachBeginning: function () {
      document.querySelector('#slider-images .swiper-prev').style.opacity = 0.5;
    },
    // When swiper reaches the last slide
    reachEnd: function () {
      document.querySelector('#slider-images  .swiper-next').style.opacity = 0.5;
    },
    // On slide change, reset the button opacity
    slideChange: function () {
      document.querySelector('#slider-images  .swiper-next').style.opacity = 1;
      document.querySelector('#slider-images  .swiper-prev').style.opacity = 1;
    }
  },
  breakpoints: {
    // when window width is >= 320px
    320: {
      slidesPerView: 1.25
    },
    // when window width is >= 768
    768: {
      slidesPerView: 2.25,
     
    },
    // when window width is >= 640px
    1024: {
      slidesPerView: 3,
    
    }
  }

});

/**
SLIDER IMAGES
 */
const swiper_images_text = new Swiper('.swiper-slide-images-text', {
  // Optional parameters
  direction: 'horizontal',

  spaceBetween: 32,
  slidesPerView: 1.25, // Default for mobile



  // Navigation arrows
  navigation: {
    nextEl: '.swiper-next',
    prevEl: '.swiper-prev',
  },
  on: {
    // When swiper reaches the first slide
    reachBeginning: function () {
      document.querySelector('#slider-images .swiper-prev').style.opacity = 0.5;
    },
    // When swiper reaches the last slide
    reachEnd: function () {
      document.querySelector('#slider-images  .swiper-next').style.opacity = 0.5;
    },
    // On slide change, reset the button opacity
    slideChange: function () {
      document.querySelector('#slider-images  .swiper-next').style.opacity = 1;
      document.querySelector('#slider-images  .swiper-prev').style.opacity = 1;
    }
  },
  breakpoints: {
    // when window width is >= 320px
    320: {
      slidesPerView: 1.25
    },
    // when window width is >= 768
    768: {
      slidesPerView: 2.25,
     
    },
    // when window width is >= 640px
    1024: {
      slidesPerView: 3,
    
    }
  }

});

function goToAnchor(link) {
  link.addEventListener('click', function(event) {
   
    event.preventDefault();

    // Get the target ID from the href attribute
    const targetId = this.getAttribute('href').substring(1);
    console.log('ok');
    const targetElement = document.getElementById(targetId);

    if (targetElement) {
      // Calculate the offset position
      const offset = 100; // Adjust this value to your needs
      const elementPosition = targetElement.getBoundingClientRect().top;
      const offsetPosition = elementPosition + window.scrollY - offset;

      // Scroll to the calculated position with smooth behavior
      window.scrollTo({
          top: offsetPosition,
          behavior: 'smooth'
      });
    }
  })
}

document.addEventListener("DOMContentLoaded", function() {
   // document.getElementById('cmplz-statistics-optin').checked = false;
   // Select all anchor links in the menu
   const menuLinks = document.querySelectorAll('.menu-menu-principal-container a[href^="#"]');
   if(menuLinks) {
    menuLinks.forEach(link => {
      goToAnchor(link);
    });
  } 

  const header = document.getElementById("header");
  const toggleClass = "is-sticky";

  window.addEventListener("scroll", () => {
    const currentScroll = window.scrollY;
    if (currentScroll > 150) {
      header.classList.add(toggleClass);
    } else {
      header.classList.remove(toggleClass);
    }
  });
  const menuMobile = document.querySelector('[data-component="MenuMobile"]');
  const btnOpen = document.querySelector('[data-ref="btnOpen"]');
  const btnClose = document.querySelectorAll('[data-ref="btnClose[]"]');
  const menuItems = menuMobile.querySelectorAll('.menu-mobile-ul li');

  function toggleMenu() {
      if (menuMobile.classList.contains('invisible')) {
          menuMobile.classList.remove('invisible', 'opacity-0');
          menuMobile.classList.add('visible', 'opacity-100', 'fade-in');

          // Trigger fade-in for menu items one by one with dynamic delay
          menuItems.forEach((item, index) => {
              item.style.animation = `fadeInItems 0.5s ease-in-out forwards`;
              item.style.animationDelay = `${index * 0.2}s`; // Delay each item
          });
      } else {
          menuMobile.classList.add('invisible', 'opacity-0');
          menuMobile.classList.remove('visible', 'opacity-100', 'fade-in');

          // Reset menu items to hidden state when closing
          menuItems.forEach(item => {
              item.style.animation = ''; // Remove animation to reset
          });
      }
  }

  btnOpen.addEventListener('click', toggleMenu);

  btnClose.forEach(button => {
      button.addEventListener('click', function() {
          menuMobile.classList.add('invisible', 'opacity-0');
          menuMobile.classList.remove('visible', 'opacity-100');

          // Reset menu items to hidden state when closing
          menuItems.forEach(item => {
              item.style.animation = ''; // Remove animation to reset
          });
      });
  });
});
