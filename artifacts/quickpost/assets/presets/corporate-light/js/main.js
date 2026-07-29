(function ($) {
  'use strict';

  //============================ Scroll To Top Js Start ========================
  var btn = $('.scroll-top');

  $(window).on('scroll', function () {
    if ($(window).scrollTop() > 300) {
      btn.addClass('show');
    } else {
      btn.removeClass('show');
    }
  });

  btn.on('click', function (e) {
    e.preventDefault();
    $('html, body').animate({
      scrollTop: 0
    }, '300');
  });
  //============================ Scroll To Top Js End ========================


  // ========================= Header Sticky Js Start ==============
  $(window).on('scroll', function () {
    if ($(window).scrollTop() >= 300) {
      $('.header__area').addClass('fixed-header');
    } else {
      $('.header__area').removeClass('fixed-header');
    }
  });
  // ========================= Header Sticky Js End===================


  //============================ Offcanvas Js Start ============================
  $(document).on('click', '.menu__open', function () {
    $('.offcanvas__area, .overlay').addClass('active');
  });

  $(document).on('click', '.menu__close, .overlay', function () {
    $('.offcanvas__area, .overlay').removeClass('active');
  });

  //============================ Offcanvas Js End ==============================


  //============================ Sidebar Js Start ============================
  $(document).on('click', '.sidebar__open', function () {
    $('.dashboard__sidebar, .overlay').addClass('active');
  });

  $(document).on('click', '.sidebar__close, .overlay', function () {
    $('.dashboard__sidebar, .overlay').removeClass('active');
  });

  //============================ Sidebar Js End ==============================


  //============================ Filter Js Start ============================
  $(document).on('click', '.filter__btn', function () {
    $('.filter__main, .overlay').addClass('active');
  });

  $(document).on('click', '.filter__close, .overlay', function () {
    $('.filter__main, .overlay').removeClass('active');
  });

  //============================ Filter Js End ==============================


  // ========================== Add Attribute For Bg Image Js Start =====================
  $('.bg--img').css('background-image', function () {
    var bg = 'url(' + $(this).data('background-image') + ')';
    return bg;
  });
  // ========================== Add Attribute For Bg Image Js End =====================


  // ========================= FullCalendar Popup Js End ===================
  if ($('#calendar').length) {
    document.addEventListener('DOMContentLoaded', function () {
      var calendarEl = document.getElementById('calendar');

      var calendar = new window.FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        themeSystem: 'bootstrap5',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        events: [{
            title: 'Meeting',
            start: '2025-09-20T10:30:00',
            end: '2025-09-20T12:30:00',
            color: '#0d6efd'
          },
          {
            title: 'Conference',
            start: '2025-09-22',
            end: '2025-09-24',
            color: '#198754'
          },
          {
            title: 'Lunch',
            start: '2025-09-23T13:00:00',
            color: '#dc3545'
          }
        ]
      });

      calendar.render();
    });
  }
  // ========================= FullCalendar Popup Js End ===================


  // ========================= Testimonial Swiper Js Start =====================
  const swiperTestimonials = new Swiper('.testimonial__slider', {
    loop: true,
    speed: 1000,
    spaceBeteen: 32,
    effect: 'creative',
    creativeEffect: {
      prev: {
        scale: ['0.9'],
        opacity: 0,
      },
      next: {
        scale: ['0.9'],
        opacity: 0,
      },
    },
    autoplay: {
      delay: 2000,
      disableOnInteraction: false,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
  });
  // ========================= Testimonial Swiper Js End =====================


  // ========================= Auth Swiper Js Start =====================
  const swiperAuth = new Swiper('.auth__slider', {
    loop: true,
    speed: 1000,
    spaceBeteen: 32,
    autoplay: {
      delay: 2000,
      disableOnInteraction: false,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
  });
  // ========================= Auth Swiper Js End =====================


  // ========================= Mobile Hero Carousel Js Start =====================
  if ($('.hero__mc__swiper').length) {
    const heroMobileCarousel = new Swiper('.hero__mc__swiper', {
      loop: true,
      effect: 'fade',
      fadeEffect: { crossFade: true },
      speed: 600,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      pagination: {
        el: '.hero__mc__pagination',
        clickable: true,
      },
    });

  }
  // ========================= Mobile Hero Carousel Js End =====================




  // ========================= Select2 Js Start =====================
  if ($('.select2').length) {
    $('.select2').select2();
  }
  // ========================= Select2 Js End =====================


  // ========================= Show Hide Password Js Start ===================
  if ($('.password-show-hide').length) {
    $('.password-show-hide').each(function () {
      $(this).on('click', function () {
        let inputField = $(this).closest('.password__field').find('input');
        let openEye = $(this).find('.open-eye-icon');
        let closeEye = $(this).find('.close-eye-icon');

        if (inputField.attr('type') === "password") {
          inputField.attr('type', 'text');
          openEye.hide();
          closeEye.show();
        } else {
          inputField.attr('type', 'password');
          openEye.show();
          closeEye.hide();
        }
      });
    });
  }
  // ========================= Show Hide Password Js End ===================


  // ========================= Scroll Reveal Js Start ===================
  // Guard: ScrollReveal is a vendor optional dependency — skip gracefully if absent.
  if (typeof ScrollReveal === 'function') {
    var sr = ScrollReveal({
      origin: 'top',
      distance: '60px',
      duration: 1500,
      delay: 100,
      reset: false,
    });

    if (sr && typeof sr.reveal === 'function') {
      sr.reveal('.hero__wrapper, .section__heading', {
        delay: 60,
        origin: 'top',
      });

      sr.reveal('.hero__main, .pricing__wrap, .testimonial__wrap, .contact__wrap', {
        delay: 60,
        origin: 'bottom',
      });

      sr.reveal('.key__feature__single, .feature__single, .accordion-item, .blog__card, .about__single, .contact__card', {
        delay: 60,
        interval: 100,
        origin: 'bottom',
      });
    }
  }
  // ========================= Scroll Reveal Js End ===================
  // Homepage section reveals are handled by the .reveal IntersectionObserver below.


  // ========================= Trust Bar Count-Up Start ===================
  (function () {
    var nums = document.querySelectorAll('.home__trust__num');
    if (!nums.length) return;

    // Honour prefers-reduced-motion
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    nums.forEach(function (el) {
      var raw = el.textContent.trim(); // e.g. "500+", "10M+", "8"
      var match = raw.match(/^(\d+)(M)?(\+)?$/);
      if (!match) return;

      var target = parseInt(match[1], 10);
      var midfix = match[2] || '';   // "M" if present
      var suffix = match[3] || '';   // "+" if present

      var started = false;

      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting && !started) {
            started = true;
            observer.disconnect();
            var startTime = null;
            var duration = 1300;

            function step(timestamp) {
              if (!startTime) startTime = timestamp;
              var progress = Math.min((timestamp - startTime) / duration, 1);
              // Ease-out cubic
              var eased = 1 - Math.pow(1 - progress, 3);
              var current = Math.round(eased * target);
              el.textContent = current + midfix + suffix;
              if (progress < 1) {
                requestAnimationFrame(step);
              } else {
                el.textContent = raw; // restore original exactly
              }
            }

            requestAnimationFrame(step);
          }
        });
      }, { threshold: 0.6 });

      observer.observe(el);
    });
  })();
  // ========================= Trust Bar Count-Up End ===================


  // ========================== Table Data Label Js Start =====================
  Array.from(document.querySelectorAll('table')).forEach(table => {
    let heading = table.querySelectorAll('thead tr th');
    Array.from(table.querySelectorAll('tbody tr')).forEach((row) => {
      let columArray = Array.from(row.querySelectorAll('td'));
      if (columArray.length <= 1) return;
      columArray.forEach((colum, i) => {
        colum.setAttribute('data-label', heading[i].innerText)
      });
    });
  });
  // ========================== Table Data Label Js End =====================


  // ========================== Label Required Js Start =====================
  $.each($('input, select, textarea'), function (i, element) {
    if (element.hasAttribute('required')) {
      $(element).closest('.form-group').find('label').first().addClass('required');
    }
  });
  // ========================== Label Required Js End =====================


  // ========================= Preloader Js Start =====================
  $(window).on("load", function () {
    setTimeout(function () {
      $(".preloader").fadeOut(700);
    }, 500);
  });
  // ========================= Preloader Js End=====================


  // ========================= .reveal IntersectionObserver Start ===================
  ;(function () {
    var revealEls = document.querySelectorAll('.reveal');
    if (!revealEls.length) return;

    // If reduced-motion is preferred, snap everything visible immediately
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      revealEls.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }

    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    revealEls.forEach(function (el) { revealObserver.observe(el); });
  })();
  // ========================= .reveal IntersectionObserver End ===================


  // ========================= Sticky Floating CTA Start ===================
  (function () {
    var pill        = document.querySelector('.home__sticky-cta');
    var heroCarousel = document.querySelector('.hero__mobile-carousel');
    var finalCta    = document.querySelector('.home__finalcta');
    if (!pill || !heroCarousel) return;

    function syncPill() {
      var heroBottom     = heroCarousel.getBoundingClientRect().bottom;
      var finalCtaTop    = finalCta ? finalCta.getBoundingClientRect().top : Infinity;
      var viewportHeight = window.innerHeight;

      // Show once the carousel has fully scrolled off screen;
      // hide again as soon as the final-CTA section top edge enters the viewport
      var shouldShow = (heroBottom <= 0) && (finalCtaTop > viewportHeight);
      pill.classList.toggle('is-visible', shouldShow);
    }

    window.addEventListener('scroll', syncPill, { passive: true });
    syncPill(); // run once on load in case user landed mid-page
  })();
  // ========================= Sticky Floating CTA End ===================


})(jQuery);