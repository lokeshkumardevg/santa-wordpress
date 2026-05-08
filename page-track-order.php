<?php
/**
 * Template Name: Track Order Page
 */
get_header(); ?>

<div class="track-order-page">
  <!-- PAGE HEADER -->
  <div class="page-banner" style="background: linear-gradient(rgba(10, 22, 40, 0.8), rgba(10, 22, 40, 0.8)), url('https://images.unsplash.com/photo-1566576721346-d4a3b4eaad5b?auto=format&fit=crop&q=80&w=1920'); background-size: cover; background-position: center; padding: 120px 0; text-align: center; color: #fff;">
    <div class="container">
      <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 64px; font-weight: 300; margin-bottom: 10px;">Track Your Order</h1>
      <div style="width: 60px; height: 1px; background: var(--gold); margin: 0 auto;"></div>
      <p style="margin-top: 20px; font-size: 14px; text-transform: uppercase; letter-spacing: 3px; color: rgba(255,255,255,0.7);">Trace your fragrance journey</p>
    </div>
  </div>

  <div class="container" style="padding: 100px 0; max-width: 600px; text-align: center;">
    <div style="background: #fff; border: 1px solid #eee; padding: 50px; box-shadow: 0 20px 50px rgba(0,0,0,0.03);">
      <div style="font-size: 40px; color: var(--gold); margin-bottom: 30px;">
        <i class="fas fa-shipping-fast"></i>
      </div>
      <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 32px; margin-bottom: 20px;">Where is your package?</h2>
      <p style="margin-bottom: 40px; color: #888; font-size: 14px;">Enter your Order ID and Billing Email to check the status of your shipment.</p>
      
      <!-- Standard WooCommerce Tracking or Custom Form -->
      <div class="tracking-form-wrap">
        <?php echo do_shortcode('[woocommerce_order_tracking]'); ?>
      </div>
    </div>
  </div>
</div>

<?php get_footer(); ?>
