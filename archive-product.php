<?php
/**
 * WooCommerce Shop & Archive Template
 * Replaces default WC archive-product.php
 */
get_header();
?>

<div class="woo-shop-page">

  <!-- PAGE BANNER -->
  <div class="page-banner">
    <div class="page-banner-overlay">
      <div class="container">
        <?php woocommerce_breadcrumb(); ?>
        <h1 class="page-banner-title">
          <?php
          if ( is_product_category() ) {
            single_cat_title();
          } elseif ( is_product_tag() ) {
            echo 'Tag: ' . single_tag_title( '', false );
          } elseif ( is_search() ) {
            echo 'Search: "' . get_search_query() . '"';
          } else {
            woocommerce_page_title();
          }
          ?>
        </h1>
        <?php if ( is_product_category() ) :
          $desc = term_description();
          if ( $desc ) : ?>
            <p class="banner-desc"><?php echo $desc; ?></p>
          <?php endif;
        endif; ?>
      </div>
    </div>
  </div>

  <!-- SHOP LAYOUT -->
  <div class="container" style="padding-top:60px;padding-bottom:100px;">
    <div class="shop-layout-grid">

      <!-- SIDEBAR -->
      <aside class="shop-sidebar">

        <!-- Search in shop -->
        <div class="sidebar-widget">
          <h4 class="widget-title">Search Fragrances</h4>
          <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="hidden" name="post_type" value="product">
            <div class="sidebar-search-box">
              <input type="search" name="s" placeholder="Search..." value="<?php echo get_search_query(); ?>">
              <button type="submit"><i class="fas fa-search"></i></button>
            </div>
          </form>
        </div>

        <!-- Categories -->
        <div class="sidebar-widget">
          <h4 class="widget-title">Categories</h4>
          <ul class="cat-list">
            <li>
              <a href="<?php echo get_permalink( wc_get_page_id('shop') ); ?>"
                 class="<?php echo ( is_shop() && ! is_product_category() ) ? 'active' : ''; ?>">
                All Fragrances
              </a>
            </li>
            <?php
            $cats = get_terms([
              'taxonomy'   => 'product_cat',
              'hide_empty' => true,
              'parent'     => 0,
              'exclude'    => [ get_option('default_product_cat') ],
              'orderby'    => 'name',
              'order'      => 'ASC',
            ]);
            foreach ( $cats as $cat ) :
              $is_active = is_product_category( $cat->slug );
            ?>
            <li class="<?php echo $is_active ? 'active' : ''; ?>">
              <a href="<?php echo esc_url( get_term_link($cat) ); ?>"
                 class="<?php echo $is_active ? 'active' : ''; ?>">
                <?php echo esc_html( $cat->name ); ?>
                <span class="cat-count">(<?php echo $cat->count; ?>)</span>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <?php dynamic_sidebar('shop-sidebar'); ?>

      </aside>

      <!-- PRODUCTS MAIN -->
      <main class="shop-main">

        <!-- Toolbar -->
        <div class="shop-toolbar">
          <div class="results-count">
            <?php woocommerce_result_count(); ?>
          </div>
          <div class="shop-sort">
            <?php woocommerce_catalog_ordering(); ?>
          </div>
        </div>

        <?php if ( have_posts() ) : ?>

          <div class="products-grid">
            <?php
            while ( have_posts() ) :
              the_post();
              $product = wc_get_product( get_the_ID() );
              if ( $product ) {
                get_template_part( 'template-parts/product-card', null, ['product' => $product] );
              }
            endwhile;
            ?>
          </div>

          <!-- Pagination -->
          <div class="shop-pagination">
            <?php woocommerce_pagination(); ?>
          </div>

        <?php else : ?>

          <!-- No products found -->
          <div class="no-products-found">
            <i class="fas fa-search"></i>
            <h3>No Fragrances Found</h3>
            <p>Try adjusting your filters or browse all our products.</p>
            <a href="<?php echo get_permalink( wc_get_page_id('shop') ); ?>" class="btn-primary">
              Browse All Products
            </a>
          </div>

        <?php endif; ?>

      </main>

    </div><!-- .shop-layout-grid -->
  </div>

</div>

<?php get_footer(); ?>
