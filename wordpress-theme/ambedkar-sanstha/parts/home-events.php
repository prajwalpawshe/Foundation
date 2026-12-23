<?php
$ev   = sanstha_events();
$next = array_slice( $ev['next'], 0, $ev['past'] ? 2 : 3 ); // three cards, always with a past one if there is any
$list = array_merge( $next, array_slice( $ev['past'], 0, 3 - count( $next ) ) );
?>
<section class="band events" id="events">
  <div class="wrap">
    <div class="head-row"><h2 data-mr="कार्यक्रम">Events</h2><a class="btn" href="<?php echo esc_url( get_post_type_archive_link( 'sanstha_event' ) ); ?>" data-mr="सर्व कार्यक्रम पाहा">See all events</a></div>
    <?php if ( ! $ev['next'] ) { sanstha_t( 'p', 'New events will be announced here soon.', 'नवीन कार्यक्रम लवकरच इथे जाहीर होतील.', 'empty' ); } ?>
    <ul class="cards"><?php array_map( 'sanstha_event_card', $list ); ?></ul>
  </div>
</section>
