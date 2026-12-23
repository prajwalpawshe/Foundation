<?php get_header(); $ev = sanstha_events(); ?>
<main id="main">
  <?php sanstha_page_head( 'Events', 'कार्यक्रम', 'Upcoming and past events.', 'येणारे आणि मागील कार्यक्रम.' ); ?>
  <section class="band"><div class="wrap">
    <h2 data-mr="येणारे कार्यक्रम">Coming soon</h2>
    <?php if ( $ev['next'] ) { echo '<ul class="cards">'; array_map( 'sanstha_event_card', $ev['next'] ); echo '</ul>'; } else { sanstha_t( 'p', 'New events will be announced here soon.', 'नवीन कार्यक्रम लवकरच इथे जाहीर होतील.', 'empty' ); } ?>
  </div></section>
  <?php if ( $ev['past'] ) : ?>
  <section class="band events"><div class="wrap">
    <h2 data-mr="मागील कार्यक्रम">Past events</h2>
    <ul class="cards"><?php array_map( 'sanstha_event_card', $ev['past'] ); ?></ul>
  </div></section>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
