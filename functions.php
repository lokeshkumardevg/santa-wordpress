<?php
// ============================================================
// THEME SETUP
// ============================================================
function sante_fragrance_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
    register_nav_menus([
        'primary' => __('Primary Menu', 'sante-fragrance'),
        'footer'  => __('Footer Menu', 'sante-fragrance'),
    ]);
}
add_action('after_setup_theme', 'sante_fragrance_setup');

// ============================================================
// ENQUEUE STYLES & SCRIPTS
// ============================================================
function sante_fragrance_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'sante-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap',
        [],
        null
    );

    // Font Awesome
    wp_enqueue_style(
        'sante-font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        [],
        '6.4.0'
    );

    // Main theme style (style.css)
    wp_enqueue_style(
        'sante-style',
        get_stylesheet_uri(),
        ['sante-google-fonts', 'sante-font-awesome'],
        '1.0.3'
    );

    // Shop CSS
    wp_enqueue_style(
        'sante-shop',
        get_template_directory_uri() . '/assets/css/shop.css',
        ['sante-style'],
        '1.0.4'
    );

    // Account CSS
    wp_enqueue_style(
        'sante-account',
        get_template_directory_uri() . '/assets/css/account.css',
        ['sante-style'],
        '1.0.4'
    );

    // Checkout CSS
    wp_enqueue_style(
        'sante-checkout',
        get_template_directory_uri() . '/assets/css/checkout.css',
        ['sante-style'],
        '1.0.4'
    );

    // Main JS (in footer)
    wp_enqueue_script('jquery'); // ensure jquery loaded
    wp_enqueue_script(
        'sante-main',
        get_template_directory_uri() . '/assets/js/main.js',
        ['jquery'],
        '1.0.3',
        true
    );

    // Pass AJAX url to JS
    wp_localize_script('sante-main', 'santeAjax', [
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('sante_nonce'),
        'cartUrl' => function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart'),
    ]);
}
add_action('wp_enqueue_scripts', 'sante_fragrance_scripts');

// ============================================================
// WIDGET AREAS
// ============================================================
function sante_fragrance_widgets() {
    register_sidebar([
        'name'          => 'Shop Sidebar',
        'id'            => 'shop-sidebar',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'sante_fragrance_widgets');

// ============================================================
// WOOCOMMERCE - Keep some default styles but override rest
// ============================================================

// Only remove layout-related WC styles, keep small device / inline ones
add_filter('woocommerce_enqueue_styles', function($styles) {
    // Remove WC's default layout styles - we provide our own
    unset($styles['woocommerce-general']);
    unset($styles['woocommerce-layout']);
    unset($styles['woocommerce-smallscreen']);
    return $styles;
});

// WooCommerce loop columns
add_filter('loop_shop_columns', function() { return 4; });
add_filter('loop_shop_per_page', function() { return 12; });

// WooCommerce breadcrumbs
add_filter('woocommerce_breadcrumb_defaults', function($defaults) {
    $defaults['delimiter'] = ' <span>&rsaquo;</span> ';
    return $defaults;
});

// Remove WC default wrappers (we handle layout ourselves)
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10);
remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);

// Add our own wrappers
add_action('woocommerce_before_main_content', function() {
    echo '<div class="wc-main-wrap container">';
});
add_action('woocommerce_after_main_content', function() {
    echo '</div>';
});

// ============================================================
// AJAX ADD TO CART
// ============================================================
function sante_add_to_cart_ajax() {
    // Verify nonce
    $nonce = $_POST['nonce'] ?? '';
    if (!wp_verify_nonce($nonce, 'sante_nonce')) {
        wp_send_json_error(['message' => 'Security check failed', 'debug_nonce' => $nonce]);
    }

    if (!function_exists('WC')) wp_send_json_error('WooCommerce not active');

    $product_id = intval($_POST['product_id'] ?? 0);
    if (!$product_id) wp_send_json_error('Invalid product ID');

    // Add to cart
    $added = WC()->cart->add_to_cart($product_id);

    if ($added) {
        wp_send_json_success([
            'count'   => WC()->cart->get_cart_contents_count(),
            'message' => 'Product added to cart!',
        ]);
    } else {
        wp_send_json_error('Could not add product to cart');
    }
}
add_action('wp_ajax_sante_add_to_cart',        'sante_add_to_cart_ajax');
add_action('wp_ajax_nopriv_sante_add_to_cart', 'sante_add_to_cart_ajax');

// ============================================================
// CUSTOM IMAGE SIZES
// ============================================================
add_image_size('product-card',   400, 400, true);
add_image_size('category-card',  600, 700, true);
add_image_size('hero-banner',   1920, 900, true);

// ============================================================
// EXCERPT LENGTH
// ============================================================
add_filter('excerpt_length', function() { return 20; });

// ============================================================
// BODY CLASSES
// ============================================================
add_filter('body_class', function($classes) {
    $classes[] = 'sante-dark-theme'; // FORCE DARK THEME GLOBALLY
    if (is_front_page())  $classes[] = 'is-homepage';
    if (is_shop())        $classes[] = 'is-shop-page';
    if (is_product())     $classes[] = 'is-product-page';
    return $classes;
});

// ============================================================
// WOOCOMMERCE SETTINGS & REGISTRATION
// ============================================================
// Enable Registration on My Account page
add_filter('pre_option_woocommerce_enable_myaccount_registration', function() { return 'yes'; });

// ============================================================
// AJAX CART FRAGMENTS
// ============================================================
add_filter('woocommerce_add_to_cart_fragments', function($fragments) {
    if (!WC()->cart) return $fragments;
    
    // Update Cart Count
    ob_start();
    echo '<span class="cart-count">' . WC()->cart->get_cart_contents_count() . '</span>';
    $fragments['.cart-count'] = ob_get_clean();
    
    // Update Mini Cart Content (Drawer)
    ob_start();
    ?>
    <div class="widget_shopping_cart_content">
        <?php woocommerce_mini_cart(); ?>
    </div>
    <?php
    $fragments['div.widget_shopping_cart_content'] = ob_get_clean();
    
    return $fragments;
});
// ============================================================
// FAQ TEMPLATE FALLBACK
// ============================================================
add_filter('template_include', function($template) {
    if (is_page('faq') || is_page('frequently-asked-questions')) {
        $new_template = locate_template(['page-faq.php']);
        if ($new_template) return $new_template;
    }
    return $template;
});
// ============================================================
// FAILSAFE GLOBAL VISIBILITY FIX (INJECTED IN HEAD)
// ============================================================
add_action('wp_head', function() {
    ?>
    <style id="sante-failsafe-visibility">
        body.sante-dark-theme, 
        body.sante-dark-theme * {
            border-color: rgba(255,255,255,0.1) !important;
        }
    </style>
    <?php
}, 9999);
// ============================================================
   SURGICAL VISIBILITY FIX (REPLACES AGGRESSIVE RESET)
   ============================================================ */
add_action('wp_footer', function() {
    ?>
    <style id="sante-surgical-visibility">
        /* Target ONLY text elements, excluding buttons and specific containers */
        body.sante-dark-theme p, 
        body.sante-dark-theme span:not(.btn-text), 
        body.sante-dark-theme li,
        body.sante-dark-theme label,
        body.sante-dark-theme strong,
        body.sante-dark-theme b,
        body.sante-dark-theme i,
        body.sante-dark-theme td,
        body.sante-dark-theme th,
        body.sante-dark-theme .amount,
        body.sante-dark-theme .woocommerce-Price-amount,
        body.sante-dark-theme .woocommerce-loop-product__title,
        body.sante-dark-theme .product-name a {
            color: #ffffff !important;
        }

        /* Ensure links are gold on hover */
        body.sante-dark-theme a:hover {
            color: var(--gold) !important;
        }

        /* FAILSAFE GRID */
        .products-grid, ul.products {
            display: flex !important;
            flex-wrap: wrap !important;
        }
        
        .products-grid .product-card, 
        ul.products li.product {
            width: 25% !important;
        }

        @media (max-width: 768px) {
            .products-grid .product-card, 
            ul.products li.product {
                width: 50% !important;
            }
        }
    </style>
    <?php
}, 9999);
