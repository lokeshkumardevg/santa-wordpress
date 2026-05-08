<?php get_header(); ?>

<!-- HERO SLIDER -->
<section class="hero-slider" id="hero-slider">

  <?php
  // Slides data - replace images with actual ACF or hardcoded images
  $slides = [
    [
      'tag'   => 'NEW ARRIVALS',
      'title' => 'NICHE & DESIGNER',
      'desc'  => 'Discover the most exclusive fragrances from around the world.',
      'btn1'  => ['text' => 'SHOP NOW', 'url' => home_url('/shop')],
      'btn2'  => ['text' => 'VIEW OFFERS', 'url' => home_url('/shop')],
      'bg'    => get_template_directory_uri() . '/assets/images/hero-1.jpg',
    ],
    [
      'tag'   => 'LATEST COLLECTION',
      'title' => 'SUMMER ESSENTIALS',
      'desc'  => 'Fresh, citrusy and aquatic scents for the perfect summer day.',
      'btn1'  => ['text' => 'SHOP MEN', 'url' => home_url('/product-category/men')],
      'btn2'  => ['text' => 'SHOP WOMEN', 'url' => home_url('/product-category/women')],
      'bg'    => get_template_directory_uri() . '/assets/images/hero-2.jpg',
    ],
  ];
  ?>

  <?php foreach ($slides as $i => $slide): ?>
  <div class="hero-slide <?php echo $i === 0 ? 'active' : ''; ?>" style="background: #f4f4f4;">
    <?php if (file_exists(get_template_directory() . '/assets/images/hero-' . ($i+1) . '.jpg')): ?>
      <img src="<?php echo esc_url($slide['bg']); ?>" alt="Hero <?php echo $i+1; ?>" style="object-fit: cover; width: 100%; height: 100%;">
    <?php else: ?>
      <div style="width: 100%; height: 100%; background: #eee;"></div>
    <?php endif; ?>
    <div class="hero-overlay" style="background: rgba(0,0,0,0.3);">
      <div class="hero-content">
        <span class="hero-tag" style="font-family: 'Montserrat', sans-serif; font-size: 14px; font-weight: 600; letter-spacing: 2px;"><?php echo $slide['tag']; ?></span>
        <h1 class="hero-title" style="font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 50px; text-transform: uppercase;"><?php echo $slide['title']; ?></h1>
        <p class="hero-desc"><?php echo $slide['desc']; ?></p>
        <a href="<?php echo esc_url($slide['btn1']['url']); ?>" class="btn-primary" style="border-radius: 0; padding: 15px 30px; font-weight: 700;"><?php echo $slide['btn1']['text']; ?></a>
        <a href="<?php echo esc_url($slide['btn2']['url']); ?>" class="btn-outline" style="border-radius: 0; padding: 15px 30px; font-weight: 700;"><?php echo $slide['btn2']['text']; ?></a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>

  <div class="slider-dots">
    <?php for ($i = 0; $i < count($slides); $i++): ?>
    <span class="slider-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>"></span>
    <?php endfor; ?>
  </div>

  <!-- Slider Arrows -->
  <button class="slider-arrow prev" id="slider-prev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
  <button class="slider-arrow next" id="slider-next" aria-label="Next"><i class="fas fa-chevron-right"></i></button>

</section>

<!-- TRUST BAR (loaded from footer.php partial) -->
<?php get_template_part('template-parts/trust-bar'); ?>

<!-- FEATURED PRODUCTS -->
<section class="section" style="background: #fff;">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title" style="color: #222; font-family: 'Montserrat', sans-serif; font-weight: 700;">NEW ARRIVALS</h2>
      <div class="section-divider" style="background: var(--gold); height: 2px; width: 60px; margin: 15px auto;"></div>
    </div>

    <?php if (class_exists('WooCommerce')):
      $featured = wc_get_products(['limit' => 10, 'featured' => true, 'status' => 'publish']);
      if (empty($featured)) {
        $featured = wc_get_products(['limit' => 10, 'orderby' => 'date', 'order' => 'DESC', 'status' => 'publish']);
      }
    ?>
    <div class="products-grid">
      <?php foreach ($featured as $product): ?>
        <?php get_template_part('template-parts/product-card', null, ['product' => $product]); ?>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div style="text-align:center;margin-top:50px;">
      <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn-outline" style="color: #222; border-color: #222; border-radius: 0;">VIEW ALL PRODUCTS</a>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section" style="background: #f9f9f9;">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title" style="color: #222; font-family: 'Montserrat', sans-serif; font-weight: 700;">SHOP BY CATEGORY</h2>
      <div class="section-divider" style="background: var(--gold); height: 2px; width: 60px; margin: 15px auto;"></div>
    </div>

    <?php if (class_exists('WooCommerce')):
      $cats = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 6, 'exclude' => [get_option('default_product_cat')]]);
    ?>
    <div class="category-grid">
      <?php foreach ($cats as $cat):
        $thumb_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
        $thumb    = $thumb_id ? wp_get_attachment_image_src($thumb_id, 'category-card') : false;
      ?>
      <div class="category-card" style="border: 1px solid #eee; background: #fff;">
        <?php if ($thumb): ?>
          <img src="<?php echo esc_url($thumb[0]); ?>" alt="<?php echo esc_attr($cat->name); ?>">
        <?php else: ?>
          <div style="width:100%;height:100%;background:#f4f4f4;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-spray-can" style="font-size:60px;color:#ccc;"></i>
          </div>
        <?php endif; ?>
        <div class="category-overlay">
          <h3 class="category-title" style="font-family: 'Montserrat', sans-serif; text-transform: uppercase;"><?php echo esc_html($cat->name); ?></h3>
          <a href="<?php echo esc_url(get_term_link($cat)); ?>" class="btn-primary" style="border-radius: 0;">Shop Now</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<!-- PROMO BANNER -->
<section class="section" style="background: #e67e22; color: #fff;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; text-align: center; color: #fff;">
      <h2 class="promo-title" style="font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 800; text-transform: uppercase; margin-bottom: 20px;">Join The Santé Fragrances Circle</h2>
      <p style="font-size: 16px; opacity: 0.8; margin-bottom: 35px; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.8;">Get exclusive access to new arrivals, private sales, and fragrance workshops. Your journey into niche perfumery starts here.</p>
      <a href="/my-account" class="btn-primary" style="background: var(--gold); color: var(--navy); padding: 18px 45px; border: none; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; text-decoration: none;">Join Now</a>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section" style="background: #fff;">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title" style="color: #222; font-family: 'Montserrat', sans-serif; font-weight: 700;">CUSTOMER REVIEWS</h2>
      <div class="section-divider" style="background: var(--gold); height: 2px; width: 60px; margin: 15px auto;"></div>
    </div>
    <div class="testimonials-grid">
      <?php
      $reviews = [
        ['name' => 'Priya S.', 'loc' => 'Mumbai', 'stars' => 5, 'text' => 'Absolutely love the collection! Got a bottle of Maison Margiela Replica and it arrived beautifully packaged. Totally authentic and amazing quality.'],
        ['name' => 'Rahul M.', 'loc' => 'Delhi', 'stars' => 5, 'text' => 'Best place to buy niche perfumes in India. Fast delivery, genuine products and great customer service. Highly recommended!'],
        ['name' => 'Sneha K.', 'loc' => 'Bangalore', 'stars' => 5, 'text' => 'I was skeptical at first but the fragrance I received was 100% authentic. The packaging was premium and the scent is divine. Will order again!'],
      ];
      foreach ($reviews as $r):
      ?>
      <div class="testimonial-card" style="background: #f9f9f9; border: 1px solid #eee; padding: 30px;">
        <div class="testimonial-stars" style="color: var(--gold); margin-bottom: 15px; font-size: 20px;">
          <?php for ($s = 0; $s < $r['stars']; $s++) echo '★'; ?>
        </div>
        <p class="testimonial-text" style="color: #555; font-style: italic; line-height: 1.8; margin-bottom: 20px; font-size: 14px;">"<?php echo $r['text']; ?>"</p>
        <div class="testimonial-author" style="color: #222;">
          <strong style="text-transform: uppercase; font-size: 14px;"><?php echo $r['name']; ?></strong>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- BRANDS -->
<div class="brands-strip" style="background:#f4f4f4; padding: 40px 0; border-top: 1px solid #ddd;">
  <div class="brands-grid" style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; opacity: 0.7;">
    <?php
    $brands = ['Creed', 'Tom Ford', 'Jo Malone', 'Maison Margiela', 'Initio', 'Montale', 'Nishane', 'Xerjoff'];
    foreach ($brands as $brand) echo '<span class="brand-logo" style="font-family: \'Montserrat\', sans-serif; font-size: 20px; font-weight: 700; color: #222; text-transform: uppercase;">' . $brand . '</span>';
    ?>
  </div>
</div>

<?php get_footer(); ?>
