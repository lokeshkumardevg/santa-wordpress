<?php get_header(); ?>

<div class="standard-page-wrap">
  <!-- PAGE HEADER -->
  <div class="page-banner" style="background: linear-gradient(rgba(10, 22, 40, 0.8), rgba(10, 22, 40, 0.8)), url('https://images.unsplash.com/photo-1595428774223-ef52624120d2?auto=format&fit=crop&q=80&w=1920'); background-size: cover; background-position: center; padding: 100px 0; text-align: center; color: #fff;">
    <div class="container">
      <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 56px; font-weight: 300; margin-bottom: 10px;"><?php the_title(); ?></h1>
      <div style="width: 60px; height: 1px; background: var(--gold); margin: 0 auto;"></div>
    </div>
  </div>

  <!-- PAGE CONTENT -->
  <div class="container" style="padding: 80px 0; max-width: 900px; line-height: 2; font-size: 16px; color: rgba(255,255,255,0.8);">
    <?php while (have_posts()): the_post(); ?>
      <article class="prose">
        <?php the_content(); ?>
      </article>
    <?php endwhile; ?>
  </div>
</div>

<?php get_footer(); ?>
