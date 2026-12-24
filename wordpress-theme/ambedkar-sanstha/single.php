<?php
get_header(); the_post();
$cats = get_the_category();
$others = new WP_Query( array( 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
?>
<main id="main">
  <?php sanstha_page_head( get_the_title(), sanstha_mr( get_the_ID(), 'title' ), '', '', array( 'icon' => $cats ? sanstha_cat_icon( $cats[0]->slug ) : 'book' ) ); ?>
  <article class="band"><div class="wrap article">
    <?php sanstha_post_meta(); the_post_thumbnail( 'large', array( 'alt' => '' ) ); sanstha_body(); ?>
    <div class="actions"><?php sanstha_share(); ?><a class="btn line" href="<?php echo esc_url( sanstha_blog_url() ); ?>" data-mr="सर्व लेख वाचा">Read all posts</a></div>
  </div></article>
  <?php if ( $others->have_posts() ) : ?>
  <section class="band events"><div class="wrap"><h2 data-mr="आणखी वाचा">More to read</h2><ul class="cards"><?php while ( $others->have_posts() ) { $others->the_post(); get_template_part( 'parts/post-card' ); } wp_reset_postdata(); ?></ul></div></section>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
