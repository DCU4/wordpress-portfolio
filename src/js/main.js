(function ($) {
  'use strict';

  // FAQ functionality
  $('button.question').on('click', function () {
    $(this).toggleClass('open');
    $(this).parent().next('dd').find('.answer').slideToggle(300);
    if ($(this).hasClass('open')) {
      $(this).attr('aria-expanded', 'true');
    } else {
      $(this).attr('aria-expanded', 'false');
    }
  });

  $('#share-video').on('click', function(e) {
    e.preventDefault();
    if (navigator.clipboard) {
      var url = $(this).find('.copy-link').attr('href');
      navigator.clipboard.writeText(url);
      $(this).find('span').addClass('copied');
    }
    setTimeout(function () {
      $('.copy-link').find('span').removeClass('copied')
    }, 2000);
  });



  // =============================
  // Mobile
  // =============================
  const mobile = window.innerWidth < 1080;

  $('#mobile-menu-button').on('click', function () {
    $(this).toggleClass('open');
    $('#menu-header-menu').toggleClass('open');
    $('body').toggleClass('lock');
  });


  $('#mobile-open-search').on('click', function () {
    $(this).toggleClass('open');
    $('#search').toggleClass('open');
    $('#search input').focus(); 
    // $('body').toggleClass('lock');
  });

  $('#close-search').on('click', function () {
    $('#mobile-open-search').removeClass('open');
    $('#search').removeClass('open');
    $('#search input').blur();
  });


  if (mobile) {
    $(window).scroll(function () {
      $('body header.top-header').toggleClass(
        'scrolled',
        $(window).scrollTop() >= 300
      );
    }).scroll();
  }


})(jQuery);



// animations

function animateThis() {
  const options = {
    rootMargin: '0px',
    threshold: 0.15
  };

  const handleIntersection = (entries, observer) => {
    entries.forEach(entry => {
      if (entry.intersectionRatio > 0.15) {
        entry.target.classList.add('animated');
        observer.unobserve(entry.target);
      }
    });
  };

  const observer = new IntersectionObserver(handleIntersection, options);

  const elementsToAnimate = document.querySelectorAll('.animate-this-up:not(.animated), .animate-this-left:not(.animated), .animate-this-right:not(.animated), .animate-this-down:not(.animated), .animate-this-in:not(.animated)');
  elementsToAnimate.forEach(el => {
    observer.observe(el);
  });
}
animateThis();

document.querySelectorAll("a:not(.page-numbers):not([target='_blank'])").forEach((link) => {
  link.addEventListener("click", (e) => {
    if (e.currentTarget.getAttribute("href") !== "" && !e.currentTarget.getAttribute("href").includes("#")) {
      document.body.classList.add("fade-out");
    }

    // handle swipe back gesture
    window.addEventListener("pageshow", (event) => {
      if (event.persisted) {
        document.body.classList.remove("fade-out");
      }
    });
  });
});
