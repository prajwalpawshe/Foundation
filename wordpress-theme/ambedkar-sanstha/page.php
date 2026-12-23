<?php get_header(); the_post(); ?>
<main id="main">
  <?php sanstha_page_head( get_the_title() ); ?>
  <section class="band"><div class="wrap article"><?php sanstha_body(); ?></div></section>
</main>
<?php get_footer(); ?>
