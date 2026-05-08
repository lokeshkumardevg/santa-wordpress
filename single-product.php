<?php get_header(); ?>

<?php while (have_posts()): the_post();
  global $product;
  $product = wc_get_product(get_the_ID());
  if (!$product) continue;

  $gallery_ids    = $product->get_gallery_image_ids();
  $main_image_id  = $product->get_image_id();
  $all_images     = array_merge([$main_image_id], $gallery_ids);
  $price          = $product->get_price();
  $reg_price      = $product->get_regular_price();
  $sale_price     = $product->get_sale_price();
  $on_sale        = $product->is_on_sale();
  $discount       = ($on_sale && $reg_price > 0) ? round((($reg_price - $sale_price) / $reg_price) * 100) : 0;
  $rating         = $product->get_average_rating();
  $rev_count      = $product->get_review_count();
  $sku            = $product->get_sku();
  $cats           = wc_get_product_category_list($product->get_id(), ', ');
  $brands         = get_the_terms(get_the_ID(), 'product_brand');
  $brand_name     = ($brands && !is_wp_error($brands)) ? $brands[0]->name : get_bloginfo('name');
?>

<div class="woo-single-page" style="background: #fff; color: #111;">

  <div class="container" style="padding-top:60px; padding-bottom:120px;">
    
    <div style="margin-bottom: 40px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #888;">
        <?php woocommerce_breadcrumb(); ?>
    </div>

    <div class="single-product-layout" style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;">

      <!-- GALLERY -->
      <div class="single-product-gallery">
        <div class="product-gallery-main" style="background: #fdfdfd; border: 1px solid #eee; padding: 40px; margin-bottom: 20px;">
          <?php if ($main_image_id): ?>
            <img src="<?php echo wp_get_attachment_image_src($main_image_id, 'large')[0]; ?>" alt="<?php the_title(); ?>" id="main-img" style="width: 100%; aspect-ratio: 1; object-fit: contain;">
          <?php else: ?>
            <img src="<?php echo wc_placeholder_img_src('large'); ?>" alt="<?php the_title(); ?>" style="width: 100%; aspect-ratio: 1; object-fit: contain;">
          <?php endif; ?>
        </div>
        <?php if (count($all_images) > 1): ?>
        <div class="product-gallery-thumbs" style="display: flex; gap: 15px;">
          <?php foreach ($all_images as $i => $img_id):
            $src = wp_get_attachment_image_src($img_id, 'thumbnail')[0];
            $large = wp_get_attachment_image_src($img_id, 'large')[0];
          ?>
          <img src="<?php echo esc_url($src); ?>" alt="Thumb <?php echo $i+1; ?>"
               style="width: 80px; height: 80px; object-fit: contain; border: 1px solid #eee; cursor: pointer; transition: 0.3s; padding: 5px; background: #fff;"
               class="<?php echo $i === 0 ? 'active' : ''; ?>"
               data-large="<?php echo esc_url($large); ?>"
               onclick="document.getElementById('main-img').src=this.dataset.large;document.querySelectorAll('.product-gallery-thumbs img').forEach(el=>el.style.borderColor='#eee');this.style.borderColor='var(--gold)';">
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- PRODUCT INFO -->
      <div class="single-product-info" style="position: sticky; top: 120px;">

        <div style="color: var(--gold); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 15px;">
            <?php echo esc_html($brand_name); ?>
        </div>

        <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 42px; font-weight: 400; line-height: 1.1; margin-bottom: 20px; color: #111;"><?php the_title(); ?></h1>

        <?php if ($rating > 0): ?>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 25px;">
          <span style="color:var(--gold); font-size: 14px; letter-spacing: 2px;">
            <?php for ($s = 1; $s <= 5; $s++) echo $s <= round($rating) ? '★' : '☆'; ?>
          </span>
          <span style="font-size:12px; color:#888; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;"><?php echo $rev_count; ?> REVIEWS</span>
        </div>
        <?php endif; ?>

        <!-- PRICE -->
        <div style="margin-bottom: 35px; display: flex; align-items: baseline; gap: 20px;">
          <span style="font-size: 32px; font-weight: 700; color: #111;">₹<?php echo number_format($on_sale ? $sale_price : $price, 0, '.', ','); ?></span>
          <?php if ($on_sale && $reg_price): ?>
            <span style="font-size: 18px; text-decoration: line-through; color: #aaa;">₹<?php echo number_format($reg_price, 0, '.', ','); ?></span>
            <span style="font-size: 11px; font-weight: 800; background: var(--red); color: #fff; padding: 4px 10px; text-transform: uppercase; letter-spacing: 1px;"><?php echo $discount; ?>% OFF</span>
          <?php endif; ?>
        </div>

        <!-- SHORT DESC -->
        <div style="font-size: 15px; line-height: 1.8; color: #555; margin-bottom: 40px; border-top: 1px solid #eee; padding-top: 30px;">
            <?php echo $product->get_short_description() ?: get_the_excerpt(); ?>
        </div>

        <!-- ADD TO CART -->
        <div style="margin-bottom: 40px;">
            <?php if ($product->is_type('variable')): ?>
                <?php woocommerce_variable_add_to_cart(); ?>
            <?php else: ?>
                <form class="cart" method="post" style="display: flex; gap: 20px; align-items: stretch;">
                    <div class="qty-wrapper" style="display: flex; border: 1px solid #ddd; height: 60px; background: #fff;">
                        <button type="button" class="qty-btn minus" style="width: 50px; background: transparent; border: none; cursor: pointer; font-size: 18px;">−</button>
                        <input type="number" name="quantity" value="1" min="1" style="width: 50px; text-align: center; border: none; font-weight: 700; font-family: 'Montserrat'; outline: none;">
                        <button type="button" class="qty-btn plus" style="width: 50px; background: transparent; border: none; cursor: pointer; font-size: 18px;">+</button>
                    </div>
                    <button type="submit" name="add-to-cart" value="<?php echo $product->get_id(); ?>" style="flex: 1; background: #111; color: #fff; border: none; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='var(--gold)'" onmouseout="this.style.background='#111'">
                        <i class="fas fa-shopping-bag" style="margin-right:12px;"></i>Add To Cart
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- META -->
        <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: #999; display: grid; gap: 10px;">
          <?php if ($sku): ?><div>SKU: <span style="color: #111; font-weight: 600;"><?php echo esc_html($sku); ?></span></div><?php endif; ?>
          <div>Category: <span style="color: #111; font-weight: 600;"><?php echo strip_tags($cats); ?></span></div>
          <div>Stock: <span style="color:<?php echo $product->is_in_stock() ? '#27ae60' : 'var(--red)'; ?>; font-weight: 700;">
            <?php echo $product->is_in_stock() ? 'AVAILABLE' : 'OUT OF STOCK'; ?>
          </span></div>
        </div>

        <!-- TRUST -->
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 50px; padding-top: 40px; border-top: 1px solid #eee;">
          <div style="display: flex; align-items: center; gap: 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #555;">
            <i class="fas fa-certificate" style="font-size: 20px; color: var(--gold);"></i>
            100% Authentic
          </div>
          <div style="display: flex; align-items: center; gap: 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #555;">
            <i class="fas fa-shipping-fast" style="font-size: 20px; color: var(--gold);"></i>
            Insured Shipping
          </div>
        </div>

      </div><!-- .single-product-info -->

    </div><!-- .single-product-layout -->

    <!-- TABS SECTION -->
    <div style="margin-top: 100px; border-top: 1px solid #eee;">
        <div style="display: flex; justify-content: center; gap: 60px; margin-top: -1px;">
            <button class="tab-btn active" data-tab="details" style="background: transparent; border: none; padding: 25px 0; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: #999; border-top: 2px solid transparent; cursor: pointer;">Details</button>
            <button class="tab-btn" data-tab="reviews" style="background: transparent; border: none; padding: 25px 0; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: #999; border-top: 2px solid transparent; cursor: pointer;">Reviews (<?php echo $rev_count; ?>)</button>
        </div>

        <div id="details-content" class="tab-pane active" style="padding: 60px 0; max-width: 800px; margin: 0 auto; line-height: 2; font-size: 16px; color: #555; text-align: center;">
            <?php the_content(); ?>
        </div>
        
        <div id="reviews-content" class="tab-pane" style="display: none; padding: 60px 0;">
            <?php comments_template(); ?>
        </div>
    </div>

    <!-- RELATED -->
    <div style="margin-top: 100px;">
      <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 32px; text-align: center; margin-bottom: 50px;">You May Also Like</h2>
      <?php
      $related_ids = wc_get_related_products($product->get_id(), 4);
      if ($related_ids):
      ?>
      <div class="product-grid">
        <?php foreach ($related_ids as $related_id):
          $related_product = wc_get_product($related_id);
          get_template_part('template-parts/product-card', null, ['product' => $related_product]);
        endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<?php endwhile; ?>

<script>
// Tab Logic
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('active');
            b.style.color = '#999';
            b.style.borderTopColor = 'transparent';
        });
        document.querySelectorAll('.tab-pane').forEach(p => p.style.display = 'none');
        
        this.classList.add('active');
        this.style.color = '#111';
        this.style.borderTopColor = '#111';
        document.getElementById(this.dataset.tab + '-content').style.display = 'block';
    });
});
// Initial state
document.querySelector('.tab-btn.active').click();
</script>

<?php get_footer(); ?>
