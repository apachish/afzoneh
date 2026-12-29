<?php get_header(); ?>
<section class="hero">
  <div>
    <h1>Themes and plugins for WordPress</h1>
    <p>Preview it, buy it, and download the files from your account.</p>
    <?php if (class_exists('WooCommerce')) : get_product_search_form(); ?>
      <a class="btn" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">Browse products</a>
    <?php endif; ?>
    <div class="tabs" aria-label="Change preview color">
      <button data-color="#f7bd92" aria-pressed="true">Store</button>
      <button data-color="#a9d3ee" aria-pressed="false">Business</button>
      <button data-color="#f6c6cf" aria-pressed="false">Personal</button>
      <button data-color="#f7dc92" aria-pressed="false">Plugin</button>
    </div>
  </div>
  <div class="mock" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
</section>
<?php if (class_exists('WooCommerce')) : ?>
  <h2 class="section-title">Latest products</h2>
  <div class="woocommerce"><?php echo do_shortcode('[products limit="8" columns="4" orderby="date" order="DESC"]'); ?></div>
<?php endif; ?>
<?php get_footer(); ?>
