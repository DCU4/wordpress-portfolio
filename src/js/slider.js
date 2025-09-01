(function($) {
  'use strict';

  $('.logo-carousel').slick({
    slidesToShow: 6,
    arrows: true,
    infinite: true,
    speed: 500,
    autoplay: false,
    accessibility: true,
    responsive: [
      {
        breakpoint: 720,
        settings: {
          slidesToShow: 3
        }
      }
    ]
  });

  $('.cards-slider').slick({
    slidesToShow: 2.5,
    arrows: true,
    infinite: false,
    speed: 500,
    autoplay: false,
    accessibility: true,
    responsive: [
      {
        breakpoint: 720,
        settings: {
          slidesToShow: 1.25
        }
      }
    ]
  });

  $('.related-news-posts').slick({
    slidesToShow: 3.25,
    arrows: true,
    infinite: false,
    speed: 500,
    autoplay: false,
    accessibility: true,
    responsive: [
      {
        breakpoint: 720,
        settings: {
          slidesToShow: 1.25
        }
      }
    ]
  });

})(jQuery);