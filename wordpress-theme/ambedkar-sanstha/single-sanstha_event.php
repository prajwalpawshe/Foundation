<?php get_header(); the_post(); $e = sanstha_event( get_the_ID() ); ?>
<main id="main">
  <?php sanstha_page_head( get_the_title(), sanstha_mr( get_the_ID(), 'title' ) ); ?>
  <section class="band"><div class="wrap ev-page">
    <?php if ( has_post_thumbnail() ) : ?><a data-poster href="<?php echo esc_url( get_the_post_thumbnail_url( null, 'full' ) ); ?>" aria-label="View larger" data-mr-aria-label="मोठे पाहा"><?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?></a><?php endif; ?>
    <div>
      <?php sanstha_badge( $e['state'] ); sanstha_event_facts( $e ); sanstha_body(); ?>
      <div class="actions"><?php sanstha_share(); ?><a class="btn line" href="<?php echo esc_url( get_post_type_archive_link( 'sanstha_event' ) ); ?>" data-mr="सर्व कार्यक्रम पाहा">See all events</a></div>
    </div>
  </div></section>
</main>
<?php get_footer(); ?>
