<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- TOPBAR -->
<div class="topbar">
  <div class="container">
    <span>✨ Free Shipping on Orders Above ₹999 | Use Code: SANTE10 for 10% Off</span>
  </div>
</div>

<!-- HEADER -->
<header class="site-header">
  <div class="header-inner container">

    <!-- Logo -->
    <div class="site-logo">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-link">
        <div class="sante-brand">
          <span class="sante-main">SANTÉ</span>
          <span class="sante-tagline">WEAR WHAT YOU FEEL</span>
        </div>
      </a>
    </div>

    <!-- Navigation (Desktop) -->
    <nav class="main-nav" id="main-nav">
      <?php wp_nav_menu([
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'nav-list',
        'fallback_cb'    => function() {
          echo '<ul class="nav-list">
            <li><a href="/">Home</a></li>
            <li><a href="/shop">All Fragrances</a></li>
            <li><a href="/product-category/men">Men</a></li>
            <li><a href="/product-category/women">Women</a></li>
            <li><a href="/product-category/unisex">Unisex</a></li>
            <li><a href="/about">About</a></li>
          </ul>';
        }
      ]); ?>
    </nav>

    <!-- Header Actions -->
    <div class="header-icons">
      <div class="icon-item search-wrap">
        <a href="#" id="search-trigger" aria-label="Search">
          <i class="fas fa-search"></i>
        </a>
      </div>

      <div class="icon-item account-wrap">
        <?php if (is_user_logged_in()): ?>
          <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="account-link">
            <i class="far fa-user"></i>
            <span class="icon-label">Account</span>
          </a>
          <div class="account-dropdown">
            <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>">Dashboard</a>
            <a href="<?php echo esc_url(wc_get_endpoint_url('orders', '', get_permalink(get_option('woocommerce_myaccount_page_id')))); ?>">Orders</a>
            <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>">Logout</a>
          </div>
        <?php else: ?>
          <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="account-link">
            <i class="far fa-user"></i>
            <span class="icon-label">Login</span>
          </a>
        <?php endif; ?>
      </div>

      <div class="icon-item wishlist-wrap">
        <a href="#" aria-label="Wishlist">
          <i class="far fa-heart"></i>
          <span class="cart-count">0</span>
        </a>
      </div>

      <div class="icon-item cart-wrap">
        <?php if (function_exists('WC')): ?>
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="Cart" class="cart-icon-wrap">
          <i class="fas fa-shopping-bag"></i>
          <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
        </a>
        <?php endif; ?>
      </div>

      <button class="mobile-menu-toggle" id="mobile-toggle" aria-label="Menu">
        <i class="fas fa-bars"></i>
      </button>
    </div>

  </div>
</header>

<!-- SEARCH OVERLAY -->
<div class="search-overlay" id="search-overlay">
  <div class="search-form-wrap">
    <label>What are you looking for?</label>
    <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
      <input type="search" name="s" placeholder="Search fragrances, brands..." autocomplete="off" id="search-input">
      <input type="hidden" name="post_type" value="product">
      <button type="submit"><i class="fas fa-search"></i></button>
    </form>
  </div>
  <button class="search-close" id="search-close" aria-label="Close">✕</button>
</div>

<!-- MOBILE MENU -->
<div class="mobile-nav" id="mobile-nav">
  <div class="mobile-nav-header">
    <span class="logo-text">Santé</span>
    <button id="mobile-close"><i class="fas fa-times"></i></button>
  </div>
  <?php wp_nav_menu([
    'theme_location' => 'primary',
    'container'      => false,
    'fallback_cb'    => function() {
      echo '<ul>
        <li><a href="/">Home</a></li>
        <li><a href="/shop">Shop</a></li>
        <li><a href="/contact">Contact</a></li>
      </ul>';
    }
  ]); ?>
  <div class="mobile-nav-footer">
    <?php if (is_user_logged_in()): ?>
      <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>" class="btn-outline">Logout</a>
    <?php else: ?>
      <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="btn-primary">Login / Register</a>
    <?php endif; ?>
  </div>
</div>
