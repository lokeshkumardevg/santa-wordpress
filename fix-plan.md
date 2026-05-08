# Splash Fragrance Theme - Full Fix Plan

## Issues Found:
1. ❌ Mobile nav showing on desktop (vertical list on left side)
2. ❌ Shop page empty - WooCommerce loop not working
3. ❌ My Account - missing registration form, order history
4. ❌ Checkout page unstyled
5. ❌ Color: Orange (#f36c21) vs Gold (#c9a84c) mismatch
6. ❌ No products visible on homepage

## Files to Fix/Create:
- style.css - mobile nav fix, orange accent
- functions.php - WC hooks fix
- woocommerce/myaccount/form-login.php - dual column login+register
- woocommerce/myaccount/dashboard.php - account dashboard
- woocommerce/myaccount/orders.php - order history
- woocommerce/myaccount/view-order.php - order details
- woocommerce/checkout/form-checkout.php - checkout
- install-demo-products.php - demo product installer
