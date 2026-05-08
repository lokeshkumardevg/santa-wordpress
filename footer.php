<?php
// Trust Bar Items
$trust_items = [
    ['icon' => 'fas fa-truck',           'title' => 'Free Shipping',       'text' => 'On orders above ₹999'],
    ['icon' => 'fas fa-shield-alt',      'title' => '100% Authentic',      'text' => 'Genuine fragrances only'],
    ['icon' => 'fas fa-undo',            'title' => 'Easy Returns',        'text' => '7-day return policy'],
    ['icon' => 'fas fa-headset',         'title' => '24/7 Support',        'text' => 'Dedicated perfume experts'],
];
?>

<!-- TRUST BAR -->
<div class="trust-bar" style="background: #0b1222; padding: 40px 0; border-bottom: 1px solid rgba(255,255,255,0.1); color: #fff;">
  <div class="trust-bar-inner" style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-around; flex-wrap: wrap;">
    <?php foreach ($trust_items as $item): ?>
    <div class="trust-item" style="text-align: center; flex: 1; min-width: 200px; margin-bottom: 20px;">
      <span class="icon" style="font-size: 30px; color: #e67e22; margin-bottom: 15px; display: block;"><i class="<?php echo $item['icon']; ?>"></i></span>
      <div class="text">
        <strong style="font-family: 'Montserrat', sans-serif; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 5px; color: #fff;"><?php echo $item['title']; ?></strong>
        <span style="font-size: 13px; color: rgba(255,255,255,0.7);"><?php echo $item['text']; ?></span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- NEWSLETTER -->
<div class="newsletter-section" style="background: #0b1222; padding: 50px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
  <div class="container" style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; flex-wrap: wrap; gap: 20px;">
    <div class="newsletter-text" style="color: #fff;">
      <h3 class="section-title" style="font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; margin-bottom: 5px;">STAY CONNECTED</h3>
      <p style="color:rgba(255,255,255,0.7);font-size:14px;">Subscribe to our newsletter for exclusive offers and updates.</p>
    </div>
    <form class="newsletter-form" action="#" method="post" style="display: flex; flex: 1; max-width: 500px;">
      <input type="email" placeholder="Enter your email address" required style="flex: 1; padding: 15px; border: none; outline: none; font-family: 'Montserrat', sans-serif;">
      <button type="submit" style="background: #e67e22; color: #fff; border: none; padding: 15px 30px; font-weight: 700; text-transform: uppercase; cursor: pointer;">Subscribe</button>
    </form>
  </div>
</div>

<!-- FOOTER -->
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-top">

      <!-- Brand -->
      <div class="footer-brand">
        <div class="sante-brand">
          <span class="sante-main" style="color:#fff; font-size:28px;">SANTÉ</span>
          <span class="sante-tagline">WEAR WHAT YOU FEEL</span>
        </div>
        <p class="footer-desc">
          Curating the world's finest niche and luxury fragrances for Santé Fragrances. 
          Experience the art of perfumery with Santé.
        </p>
        <div class="footer-social">
          <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-link" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          <a href="#" class="social-link" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="footer-heading">Quick Links</h4>
        <ul class="footer-links">
          <li><a href="<?php echo home_url('/shop'); ?>">Shop All</a></li>
          <li><a href="<?php echo home_url('/shop/?filter_cat=men'); ?>">Men's Fragrances</a></li>
          <li><a href="<?php echo home_url('/shop/?filter_cat=women'); ?>">Women's Fragrances</a></li>
          <li><a href="<?php echo home_url('/shop/?filter_cat=unisex'); ?>">Unisex</a></li>
          <li><a href="<?php echo home_url('/shop/?filter_cat=sets'); ?>">Gift Sets</a></li>
          <li><a href="<?php echo home_url('/shop/?on_sale=1'); ?>">Sale</a></li>
          <li><a href="<?php echo home_url('/about'); ?>">About Us</a></li>
        </ul>
      </div>

      <!-- Help -->
      <div>
        <h4 class="footer-heading">Help & Info</h4>
        <ul class="footer-links">
          <li><a href="<?php echo home_url('/faq'); ?>">FAQ</a></li>
          <li><a href="<?php echo home_url('/shipping-policy'); ?>">Shipping Policy</a></li>
          <li><a href="<?php echo home_url('/returns'); ?>">Returns & Exchange</a></li>
          <li><a href="<?php echo home_url('/privacy-policy'); ?>">Privacy Policy</a></li>
          <li><a href="<?php echo home_url('/terms'); ?>">Terms & Conditions</a></li>
          <li><a href="<?php echo home_url('/track-order'); ?>">Track Order</a></li>
          <li><a href="<?php echo home_url('/contact'); ?>">Contact Us</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h4 class="footer-heading">Get In Touch</h4>
        <div class="footer-contact">
          <p>
            <span><i class="fas fa-map-marker-alt"></i></span>
            <span>India</span>
          </p>
          <p>
            <span><i class="fas fa-phone"></i></span>
            <span><?php echo get_option('woocommerce_store_phone', '+91 98765 43210'); ?></span>
          </p>
          <p>
            <span><i class="fas fa-envelope"></i></span>
            <span><?php echo antispambot(get_option('admin_email')); ?></span>
          </p>
          <p>
            <span><i class="fas fa-clock"></i></span>
            <span>Mon–Sat: 10am – 7pm</span>
          </p>
        </div>
      </div>

    </div><!-- .footer-top -->

    <div class="footer-bottom">
      <p class="footer-copy">
        &copy; <?php echo date('Y'); ?> <a href="<?php echo home_url('/'); ?>"><?php bloginfo('name'); ?></a>. All rights reserved.
      </p>
      <div class="payment-icons">
        <span class="payment-icon">VISA</span>
        <span class="payment-icon">MC</span>
        <span class="payment-icon">UPI</span>
        <span class="payment-icon">PAYTM</span>
        <span class="payment-icon">RAZORPAY</span>
      </div>
    </div>

  </div>
</footer>

<!-- MINI CART DRAWER -->
<div class="cart-drawer-overlay" id="cart-drawer-overlay"></div>
<div class="cart-drawer" id="cart-drawer">
  <div class="cart-drawer-header">
    <h3>Shopping Cart</h3>
    <button class="cart-drawer-close" id="cart-drawer-close">✕</button>
  </div>
  
  <div class="cart-drawer-content widget_shopping_cart">
    <div class="widget_shopping_cart_content">
      <?php if (function_exists('woocommerce_mini_cart')) woocommerce_mini_cart(); ?>
    </div>
  </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
