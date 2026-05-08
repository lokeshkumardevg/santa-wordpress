<?php
// Template Part: Product Card
// Usage: get_template_part('template-parts/product-card', null, ['product' => $product]);
$product = $args['product'] ?? null;
if (!$product || !($product instanceof WC_Product)) return;

$id         = $product->get_id();
$name       = $product->get_name();
$price      = $product->get_price();
$reg_price  = $product->get_regular_price();
$sale_price = $product->get_sale_price();
$url        = get_permalink($id);
$img_id     = $product->get_image_id();
$img_src    = $img_id ? wp_get_attachment_image_src($img_id, 'product-card')[0] : wc_placeholder_img_src('product-card');
$on_sale    = $product->is_on_sale();
$is_new     = (strtotime($product->get_date_created()) > strtotime('-30 days'));
$rating     = $product->get_average_rating();
$rev_count  = $product->get_review_count();
$discount   = ($on_sale && $reg_price > 0) ? round((($reg_price - $sale_price) / $reg_price) * 100) : 0;
$sku        = $product->get_sku();
$attrs      = $product->get_attributes();
$size_attr  = '';
foreach ($attrs as $attr) {
  if (strpos(strtolower($attr->get_name()), 'size') !== false || strpos(strtolower($attr->get_name()), 'ml') !== false) {
    $size_attr = implode(', ', $attr->get_terms() ? wp_list_pluck($attr->get_terms(), 'name') : []);
    break;
  }
}
?>

<div class="product-card" data-product-id="<?php echo $id; ?>" style="background: #fff; border: 1px solid #eee; text-align: center; position: relative;">

  <div class="product-image" style="position: relative;">
    <a href="<?php echo esc_url($url); ?>">
      <?php if ($img_id): ?>
        <?php echo wp_get_attachment_image($img_id, 'product-card', false, ['loading' => 'lazy', 'style' => 'width: 100%; aspect-ratio: 1/1; object-fit: contain; padding: 20px;']); ?>
      <?php else: ?>
        <img src="<?php echo esc_url($img_src); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy" style="width: 100%; aspect-ratio: 1/1; object-fit: contain; padding: 20px;">
      <?php endif; ?>
    </a>

    <!-- Badges -->
    <div class="product-badges" style="position: absolute; top: 10px; left: 10px; display: flex; flex-direction: column; gap: 5px;">
      <?php if ($on_sale && $discount > 0): ?>
        <span class="badge badge-sale" style="background: #e74c3c; color: #fff; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700;">-<?php echo $discount; ?>%</span>
      <?php endif; ?>
      <?php if ($is_new): ?>
        <span class="badge badge-new" style="background: #222; color: #fff; padding: 4px 8px; font-size: 10px; text-transform: uppercase;">New</span>
      <?php endif; ?>
    </div>

    <!-- Action Buttons -->
    <div class="product-actions" style="position: absolute; top: 15px; right: 15px; display: flex; flex-direction: column; gap: 10px; transition: all 0.3s;">
      <button class="action-btn wishlist-btn" title="Add to Wishlist" data-product-id="<?php echo $id; ?>" style="background: #111; border: none; width: 42px; height: 42px; border-radius: 50%; color: #fff; cursor: pointer; box-shadow: 0 5px 15px rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: center;">
        <i class="far fa-heart"></i>
      </button>
      <button class="action-btn atc-btn" title="Add to Cart" data-product-id="<?php echo $id; ?>" style="background: var(--gold); border: none; width: 42px; height: 42px; border-radius: 50%; color: #fff; cursor: pointer; box-shadow: 0 5px 15px rgba(0,0,0,0.2); display: flex; align-items: center; justify-content: center;">
        <i class="fas fa-shopping-bag"></i>
      </button>
    </div>
  </div>

  <div class="product-info" style="padding: 15px;">
    <div class="product-brand" style="font-size: 11px; text-transform: uppercase; color: #888; letter-spacing: 1px; margin-bottom: 5px;">
      <?php
      $brands = get_the_terms($id, 'product_brand');
      if ($brands && !is_wp_error($brands)) echo esc_html($brands[0]->name);
      else echo get_bloginfo('name');
      ?>
    </div>
    <h3 class="product-name" style="font-family: 'Montserrat', sans-serif; font-size: 13px; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">
      <a href="<?php echo esc_url($url); ?>" style="color: #222;"><?php echo esc_html($name); ?></a>
    </h3>
    <div class="product-price" style="font-family: 'Montserrat', sans-serif; font-size: 14px; font-weight: 700; margin-bottom: 10px;">
      <?php if ($on_sale && $reg_price): ?>
        <span class="price-original" style="text-decoration: line-through; color: #aaa; margin-right: 5px; font-size: 12px;">₹<?php echo number_format($reg_price, 0, '.', ','); ?></span>
        <span class="price-current" style="color: #e74c3c;">₹<?php echo number_format($sale_price, 0, '.', ','); ?></span>
      <?php else: ?>
        <span class="price-current" style="color: #222;">₹<?php echo number_format($price, 0, '.', ','); ?></span>
      <?php endif; ?>
    </div>
  </div>

</div>
