<?php
if (!defined('ABSPATH')) exit;

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-lightbox');
    register_nav_menus(['primary' => 'Primary menu']);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('afzoneh-font', 'https://fonts.googleapis.com/css2?family=Lexend:wght@400;700;900&display=swap', [], null);
    wp_enqueue_style('afzoneh', get_stylesheet_uri(), [], '1.0.0');
    wp_enqueue_script('afzoneh', get_template_directory_uri() . '/assets/main.js', ['jquery'], '1.0.0', true);
    if (class_exists('WooCommerce')) wp_enqueue_script('wc-cart-fragments');
});

function afzoneh_count() {
    $n = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
    return '<span class="count">' . esc_html($n) . '</span>';
}
add_filter('woocommerce_add_to_cart_fragments', function ($f) {
    $f['span.count'] = afzoneh_count();
    return $f;
});

/* Product version and demo fields */
add_action('woocommerce_product_options_general_product_data', function () {
    woocommerce_wp_text_input(['id' => '_afz_version', 'label' => 'Version']);
    woocommerce_wp_text_input(['id' => '_afz_demo', 'label' => 'Demo URL', 'type' => 'url']);
});
add_action('woocommerce_admin_process_product_object', function ($p) {
    if (isset($_POST['_afz_version'])) $p->update_meta_data('_afz_version', sanitize_text_field(wp_unslash($_POST['_afz_version'])));
    if (isset($_POST['_afz_demo'])) $p->update_meta_data('_afz_demo', esc_url_raw(wp_unslash($_POST['_afz_demo'])));
});
add_action('woocommerce_single_product_summary', function () {
    global $product;
    $v = $product->get_meta('_afz_version');
    $d = $product->get_meta('_afz_demo');
    if ($v) echo '<p>Version: ' . esc_html($v) . '</p>';
    if ($d) echo '<p><a class="btn" target="_blank" rel="noopener" href="' . esc_url($d) . '">Live preview</a></p>';
}, 25);
