<?php
/**
 * My Account Dashboard
 */
$current_user = wp_get_current_user();
?>

<?php get_header(); ?>

<div class="myaccount-page">

  <div class="page-banner">
    <div class="page-banner-overlay">
      <div class="container">
        <h1 class="page-banner-title">My Account</h1>
      </div>
    </div>
  </div>

  <div class="container account-layout">

    <!-- SIDEBAR NAV -->
    <aside class="account-sidebar">
      <div class="account-user-card">
        <div class="account-avatar">
          <i class="fas fa-user"></i>
        </div>
        <div class="account-user-info">
          <strong><?php echo esc_html( $current_user->display_name ); ?></strong>
          <span><?php echo esc_html( $current_user->user_email ); ?></span>
        </div>
      </div>

      <nav class="account-nav">
        <?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
        <a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>"
           class="account-nav-item <?php echo wc_is_current_account_menu_item( $endpoint ) ? 'active' : ''; ?>">
          <?php
          $icons = [
            'dashboard'       => 'fas fa-th-large',
            'orders'          => 'fas fa-box',
            'downloads'       => 'fas fa-download',
            'edit-address'    => 'fas fa-map-marker-alt',
            'payment-methods' => 'fas fa-credit-card',
            'edit-account'    => 'fas fa-user-edit',
            'customer-logout' => 'fas fa-sign-out-alt',
          ];
          $icon = $icons[$endpoint] ?? 'fas fa-circle';
          ?>
          <i class="<?php echo $icon; ?>"></i>
          <?php echo esc_html( $label ); ?>
        </a>
        <?php endforeach; ?>
      </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="account-main">

      <?php do_action( 'woocommerce_account_content' ); ?>

    </main>

  </div>
</div>

<?php get_footer(); ?>
