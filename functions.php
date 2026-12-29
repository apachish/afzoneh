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
    wp_enqueue_style('afzoneh', get_stylesheet_uri(), [], '1.3.0');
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
    $d = $product->get_meta('_afz_demo');
    if ($d) echo '<p><a class="btn" target="_blank" rel="noopener" href="' . esc_url($d) . '">Live preview</a></p>';
}, 25);

/* Registration on the My account page */
add_filter('pre_option_woocommerce_enable_myaccount_registration', function () { return 'yes'; });

/* Product cards */
add_action('woocommerce_shop_loop_item_title', function () {
    global $product;
    $c = get_the_terms($product->get_id(), 'product_cat');
    if ($c && !is_wp_error($c)) echo '<span class="chip">' . esc_html($c[0]->name) . '</span>';
}, 5);
add_action('woocommerce_after_shop_loop_item', function () {
    global $product;
    $d = $product->get_meta('_afz_demo');
    if ($d) echo '<a class="demo" target="_blank" rel="noopener" href="' . esc_url($d) . '">Live preview</a>';
}, 15);

/* Category filter above the shop list */
add_action('woocommerce_before_shop_loop', function () {
    $terms = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true]);
    if (is_wp_error($terms) || !$terms) return;
    echo '<nav class="filters"><a href="' . esc_url(wc_get_page_permalink('shop')) . '"' . (is_shop() ? ' class="on"' : '') . '>All</a>';
    foreach ($terms as $t) {
        echo '<a href="' . esc_url(get_term_link($t)) . '"' . (is_product_category($t->slug) ? ' class="on"' : '') . '>' . esc_html($t->name) . '</a>';
    }
    echo '</nav>';
}, 5);

/* Product details table */
add_action('woocommerce_single_product_summary', function () {
    global $product;
    $rows = array_filter([
        'Version'      => esc_html($product->get_meta('_afz_version')),
        'Last updated' => $product->get_date_modified() ? esc_html($product->get_date_modified()->date_i18n('M j, Y')) : '',
        'Category'     => wc_get_product_category_list($product->get_id()),
    ]);
    echo '<dl class="facts">';
    foreach ($rows as $k => $v) echo '<div><dt>' . esc_html($k) . '</dt><dd>' . wp_kses_post($v) . '</dd></div>';
    echo '</dl>';
}, 35);

/* Use the classic checkout so checkout hooks run */
add_filter('the_content', function ($content) {
    if (function_exists('is_checkout') && is_checkout() && has_block('woocommerce/checkout')) {
        return '[woocommerce_checkout]';
    }
    return $content;
}, 1);

/* Extra checkout field */
add_action('woocommerce_after_order_notes', function ($checkout) {
    woocommerce_form_field('afz_site_url', [
        'type'  => 'url',
        'label' => 'Your website URL',
        'class' => ['form-row-wide'],
    ], $checkout->get_value('afz_site_url'));
});
add_action('woocommerce_checkout_create_order', function ($order) {
    if (!empty($_POST['afz_site_url'])) {
        $order->update_meta_data('_afz_site_url', esc_url_raw(wp_unslash($_POST['afz_site_url'])));
    }
});
add_action('woocommerce_admin_order_data_after_billing_address', function ($order) {
    $url = $order->get_meta('_afz_site_url');
    if ($url) echo '<p><strong>Website:</strong> ' . esc_html($url) . '</p>';
});
