jQuery(function ($) {
  $('.tabs button').on('click', function () {
    $('.tabs button').attr('aria-pressed', 'false');
    $(this).attr('aria-pressed', 'true');
    document.documentElement.style.setProperty('--bg', this.dataset.color);
  });
  // Fly to cart
  $(document.body).on('added_to_cart', function (e, fragments, hash, $button) {
    var cart = document.querySelector('.cart-link');
    if (!cart || !$button || !$button[0] || matchMedia('(prefers-reduced-motion:reduce)').matches) return;
    var a = $button[0].getBoundingClientRect(), b = cart.getBoundingClientRect();
    var dot = $('<div class="fly">').css({ left: a.left, top: a.top }).appendTo('body')[0];
    dot.animate([{ transform: 'none' }, { transform: 'translate(' + (b.left - a.left) + 'px,' + (b.top - a.top) + 'px) scale(.2)' }],
      { duration: 800, easing: 'ease-in' }).onfinish = function () { dot.remove(); };
  });
});
