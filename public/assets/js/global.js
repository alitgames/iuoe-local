$(document).ready(function () {

  function hideHeader() {
    if ($(window).scrollTop() > 100) {
      $('.b-head').slideUp();
      $("#gallery__b-filter-btn ").css("position", "fixed");
      $("#gallery__b-filter-btn ").css("top", "40px");
      $("#gallery__b-filter-img").css("position", "fixed");
    } else {
      $('.b-head').slideDown();
      $("#gallery__b-filter-btn ").css("position", "absolute");
      $("#gallery__b-filter-btn ").css("top", "0");
      $("#gallery__b-filter-img").css("position", "absolute");
    }
  }

  $.fn.isInViewport = function () {
    var elementTop = $(this).offset().top;
    var elementBottom = elementTop + $(this).outerHeight;
    var viewportTop = $(document).scrollTop();
    var viewportBottom = viewportTop + $(window).height();
    return elementTop - 300 < viewportTop;
  };

  $(window).on('resize scroll', function (e) {
    hideHeader();
  });
});

