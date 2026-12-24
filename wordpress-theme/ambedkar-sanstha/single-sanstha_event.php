<?php
get_header(); the_post();
$e    = sanstha_event( get_the_ID() );
$all  = sanstha_events();
$others = array_slice( array_filter( array_merge( $all['next'], $all['past'] ), function ( $x ) { return get_the_ID() !== $x['id']; } ), 0, 3 );
?>
<main id="main">
  <?php sanstha_page_head( get_the_title(), sanstha_mr( get_the_ID(), 'title' ), '', '', $e['date'] ? array( 'date' => $e['date'] ) : array( 'icon' => 'cal' ) ); ?>
  <section class="band"><div class="wrap ev-page">
    <?php if ( has_post_thumbnail() ) : ?><a data-poster href="<?php echo esc_url( get_the_post_thumbnail_url( null, 'full' ) ); ?>" aria-label="View larger" data-mr-aria-label="मोठे पाहा"><?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?></a><?php endif; ?>
    <div>
      <?php sanstha_badge( $e['state'] ); sanstha_event_facts( $e ); sanstha_countdown( $e ); ?>
      <div class="tools"><?php sanstha_event_tools( $e ); ?></div>
      <?php sanstha_body(); ?>
      <div class="actions"><?php sanstha_share(); ?><a class="btn line" href="<?php echo esc_url( get_post_type_archive_link( 'sanstha_event' ) ); ?>" data-mr="सर्व कार्यक्रम पाहा">See all events</a></div>
    </div>
  </div></section>
  <?php if ( $others ) : ?>
  <section class="band events"><div class="wrap"><h2 data-mr="इतर कार्यक्रम">Other events</h2><ul class="cards"><?php array_map( 'sanstha_event_card', $others ); ?></ul></div></section>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
