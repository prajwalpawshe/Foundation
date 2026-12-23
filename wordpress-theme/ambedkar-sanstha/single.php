<?php get_header(); the_post(); $date = sanstha_date( get_the_date( 'Y-m-d' ) ); $cats = get_the_category(); ?>
<main id="main">
  <?php sanstha_page_head( get_the_title(), sanstha_mr( get_the_ID(), 'title' ) ); ?>
  <article class="band"><div class="wrap article">
    <p class="meta"><?php if ( $cats ) { sanstha_t( 'span', $cats[0]->name, sanstha_cat_mr( $cats[0]->slug ), 'cat' ); } sanstha_t( 'span', $date[0], $date[1] ); ?></p>
    <?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); sanstha_body(); ?>
    <div class="actions"><?php sanstha_share(); ?><a class="btn line" href="<?php echo esc_url( sanstha_blog_url() ); ?>" data-mr="सर्व लेख वाचा">Read all posts</a></div>
  </div></article>
</main>
<?php get_footer(); ?>
