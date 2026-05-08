<?php
/**
 * My Account - Login & Registration Form
 * Dual column like splashfragrance.in
 */

if ( is_user_logged_in() ) {
    wp_redirect( wc_get_account_endpoint_url( 'dashboard' ) );
    exit;
}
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

  <div class="container account-forms-wrap">

    <div class="account-forms-grid">

      <!-- LOGIN COLUMN -->
      <div class="account-form-box">
        <h2 class="account-form-title">
          <i class="fas fa-sign-in-alt"></i> Login
        </h2>
        <p class="account-form-desc">Welcome back! Sign in to access your orders and wishlist.</p>

        <form method="post" class="woocommerce-form woocommerce-form-login login account-form" <?php do_action( 'woocommerce_login_form_tag' ); ?>>

          <?php do_action( 'woocommerce_login_form_start' ); ?>

          <div class="form-field">
            <label for="username">Email Address <span class="required">*</span></label>
            <input type="text" class="input-text" name="username" id="username"
              autocomplete="username email" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>"
              placeholder="Your email address" required>
          </div>

          <div class="form-field">
            <label for="password">Password <span class="required">*</span></label>
            <input type="password" class="input-text" name="password" id="password"
              autocomplete="current-password" placeholder="Your password" required>
          </div>

          <div class="form-field-row">
            <label class="remember-me">
              <input type="checkbox" name="rememberme" value="forever">
              Remember me
            </label>
            <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="forgot-link">Forgot Password?</a>
          </div>

          <?php do_action( 'woocommerce_login_form' ); ?>

          <div class="form-submit">
            <?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
            <input type="hidden" name="redirect" value="<?php echo esc_url( wc_get_account_endpoint_url( 'dashboard' ) ); ?>">
            <button type="submit" class="btn-primary btn-full" name="login" value="Login">
              <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
          </div>

          <?php do_action( 'woocommerce_login_form_end' ); ?>

        </form>
      </div>

      <!-- REGISTER COLUMN -->
      <div class="account-form-box">
        <h2 class="account-form-title">
          <i class="fas fa-user-plus"></i> Create Account
        </h2>
        <p class="account-form-desc">New here? Create an account to track your orders and enjoy exclusive offers.</p>

        <?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>

        <form method="post" class="woocommerce-form woocommerce-form-register register account-form" <?php do_action( 'woocommerce_register_form_tag' ); ?>>

          <?php do_action( 'woocommerce_register_form_start' ); ?>

          <?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
          <div class="form-field">
            <label for="reg_username">Username <span class="required">*</span></label>
            <input type="text" class="input-text" name="username" id="reg_username"
              autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>"
              placeholder="Choose a username" required>
          </div>
          <?php endif; ?>

          <div class="form-field">
            <label for="reg_email">Email Address <span class="required">*</span></label>
            <input type="email" class="input-text" name="email" id="reg_email"
              autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>"
              placeholder="Your email address" required>
          </div>

          <?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
          <div class="form-field">
            <label for="reg_password">Password <span class="required">*</span></label>
            <input type="password" class="input-text" name="password" id="reg_password"
              autocomplete="new-password" placeholder="Create a password" required>
          </div>
          <?php else : ?>
          <div class="form-field">
            <p style="font-size:13px;color:rgba(255,255,255,0.5);">
              <i class="fas fa-info-circle" style="color:#c9a84c;"></i>
              A password will be sent to your email.
            </p>
          </div>
          <?php endif; ?>

          <?php do_action( 'woocommerce_register_form' ); ?>

          <div class="form-submit">
            <?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
            <button type="submit" class="btn-primary btn-full" name="register" value="Register">
              <i class="fas fa-user-plus"></i> Create My Account
            </button>
          </div>

          <p style="font-size:12px; color:#777; margin-top:15px; line-height:1.4;">
            By creating an account, you agree to our Terms & Conditions and Privacy Policy.
          </p>

          <?php do_action( 'woocommerce_register_form_end' ); ?>

        </form>

        <?php else : ?>
        <div class="registration-disabled">
          <i class="fas fa-lock" style="font-size:40px;color:#c9a84c;margin-bottom:15px;display:block;opacity:0.4;"></i>
          <p>Registration is currently disabled. Please contact us to create an account.</p>
          <a href="<?php echo home_url('/contact'); ?>" class="btn-outline" style="margin-top:15px;display:inline-block;">Contact Us</a>
        </div>
        <?php endif; ?>

      </div>

    </div><!-- .account-forms-grid -->

    <!-- TRUST STRIP -->
    <div class="account-trust-strip">
      <div class="account-trust-item">
        <i class="fas fa-shield-alt"></i>
        <span>Secure Login</span>
      </div>
      <div class="account-trust-item">
        <i class="fas fa-lock"></i>
        <span>256-bit Encryption</span>
      </div>
      <div class="account-trust-item">
        <i class="fas fa-user-shield"></i>
        <span>Data Protected</span>
      </div>
    </div>

  </div><!-- .container -->

</div>

<?php get_footer(); ?>
