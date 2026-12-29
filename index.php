<?php get_header(); ?>
<div class="panel">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article <?php post_class(); ?>>
    <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
    <?php is_singular() ? the_content() : the_excerpt(); ?>
  </article>
<?php endwhile; the_posts_pagination(); else : ?>
  <p>Nothing found. Choose another page from the menu above.</p>
<?php endif; ?>
</div>
<?php get_footer(); ?>
