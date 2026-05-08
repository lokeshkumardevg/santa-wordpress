<?php
/**
 * WooCommerce Checkout Template
 */
get_header();
?>

<div class="checkout-page-wrap">
  <div class="container">

    <div class="checkout-header" style="text-align: center; margin-bottom: 80px;">
        <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 48px; font-weight: 300; margin-bottom: 15px;">Checkout</h1>
        <div style="width: 50px; height: 1px; background: var(--gold); margin: 0 auto 15px;"></div>
        <p style="font-size: 13px; text-transform: uppercase; letter-spacing: 2px; color: #888;">Complete your selection</p>
    </div>

    <?php
    if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
        echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
        return;
    }

    // This hook is essential for Login notices, Coupon forms, and Shiprocket/Razorpay notices
    do_action( 'woocommerce_before_checkout_form', $checkout );
    ?>

    <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

        <div class="checkout-grid">

            <!-- LEFT SIDE: BILLING & SHIPPING -->
            <div class="checkout-left">
                
                <div class="checkout-section">
                    <h3 class="checkout-section-title">Billing Details</h3>
                    <div class="section-content">
                        <?php do_action( 'woocommerce_checkout_billing' ); ?>
                    </div>
                </div>

                <div class="checkout-section">
                    <h3 class="checkout-section-title">Shipping Details</h3>
                    <div class="section-content">
                        <?php do_action( 'woocommerce_checkout_shipping' ); ?>
                    </div>
                </div>

                <div class="checkout-section">
                    <h3 class="checkout-section-title">Additional Information</h3>
                    <div class="section-content">
                        <?php do_action( 'woocommerce_checkout_order_notes' ); ?>
                    </div>
                </div>

            </div>

            <!-- RIGHT SIDE: ORDER REVIEW -->
            <div class="checkout-right">
                <div class="order-review-wrap">
                    <h3 class="order-review-title">Order Summary</h3>
                    
                    <div id="order_review" class="woocommerce-checkout-review-order">
                        <?php do_action( 'woocommerce_checkout_order_review' ); ?>
                    </div>
                </div>
            </div>

        </div>

    </form>

    <?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

  </div>
</div>

<?php get_footer(); ?>
