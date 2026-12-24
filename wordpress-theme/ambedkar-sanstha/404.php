<?php get_header(); ?>
<main id="main">
  <?php sanstha_page_head( 'Page not found', 'पान सापडले नाही', 'This page may have been moved or removed.', 'हे पान हलवले किंवा काढले असावे.', array( 'icon' => 'help' ) ); ?>
  <section class="band"><div class="wrap"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-mr="मुख्य पानावर जा">Go to the home page</a></div></section>
</main>
<?php get_footer(); ?>
