<?php get_header(); ?>
<div class="container" style="padding:80px 30px;min-height:60vh;">
  <?php if (have_posts()): ?>
  <?php while (have_posts()): the_post(); ?>
  <article style="margin-bottom:50px;border-bottom:1px solid var(--border);padding-bottom:40px;">
    <h2 style="font-family:'Cormorant Garamond',serif;font-size:32px;margin-bottom:10px;">
      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>
    <div style="font-size:12px;color:var(--gray);margin-bottom:15px;"><?php the_date(); ?></div>
    <div style="font-size:14px;line-height:1.8;color:rgba(255,255,255,0.6);"><?php the_excerpt(); ?></div>
    <a href="<?php the_permalink(); ?>" class="btn-outline" style="margin-top:20px;display:inline-block;">Read More</a>
  </article>
  <?php endwhile; ?>
  <?php else: ?>
  <p style="color:var(--gray);">No posts found.</p>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
