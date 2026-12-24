<?php
get_header();
$ev   = sanstha_events();
$main = $ev['next'] && $ev['next'][0]['date'] ? array_shift( $ev['next'] ) : null; // the nearest event with a date gets the big panel
?>
<main id="main">
  <?php sanstha_page_head( 'Events', 'कार्यक्रम', 'Upcoming and past events.', 'येणारे आणि मागील कार्यक्रम.', array( 'img' => 'tree-plantation.jpg' ) ); ?>
  <section class="band"><div class="wrap">
    <h2 data-mr="येणारे कार्यक्रम">Coming soon</h2>
    <?php if ( $main ) : $id = $main['id']; $mr = sanstha_mr( $id, 'title' ); ?>
    <article class="next-event">
      <div class="pic"><?php if ( has_post_thumbnail( $id ) ) { echo get_the_post_thumbnail( $id, 'large', array( 'alt' => '' ) ); } else { sanstha_nopic( 'cal' ); } sanstha_leaf( $main['date'] ); ?></div>
      <div class="next-text">
        <?php sanstha_badge( $main['state'] ); sanstha_t( 'h3', get_the_title( $id ), $mr ); sanstha_event_facts( $main ); sanstha_countdown( $main ); ?>
        <div class="actions"><a class="btn" href="<?php echo esc_url( get_permalink( $id ) ); ?>" data-mr="कार्यक्रमाची माहिती">Event details</a><?php sanstha_event_tools( $main ); ?></div>
      </div>
    </article>
    <?php endif; ?>
    <?php if ( $ev['next'] ) { echo '<ul class="cards">'; array_map( 'sanstha_event_card', $ev['next'] ); echo '</ul>'; } elseif ( ! $main ) { sanstha_t( 'p', 'New events will be announced here soon.', 'नवीन कार्यक्रम लवकरच इथे जाहीर होतील.', 'empty' ); } ?>
  </div></section>
  <?php if ( $ev['past'] ) : ?>
  <section class="band past-band"><div class="wrap">
    <h2 data-mr="मागील कार्यक्रम">Past events</h2>
    <ol class="timeline">
      <?php $year = ''; foreach ( $ev['past'] as $e ) : $id = $e['id']; $y = substr( $e['date'], 0, 4 ); ?>
      <?php if ( $y !== $year ) { $year = $y; echo '<li class="year">'; sanstha_t( 'span', $y, sanstha_digits( $y ) ); echo '</li>'; } ?>
      <li class="moment">
        <?php sanstha_leaf( $e['date'] ); ?>
        <div class="moment-card">
          <div class="pic"><?php if ( has_post_thumbnail( $id ) ) { echo get_the_post_thumbnail( $id, 'sanstha-card', array( 'alt' => '' ) ); } else { sanstha_nopic( 'cal', $id ); } ?></div>
          <div class="txt"><h3><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"<?php echo ( $m = sanstha_mr( $id, 'title' ) ) ? ' data-mr="' . esc_attr( $m ) . '"' : ''; ?>><?php echo esc_html( get_the_title( $id ) ); ?></a></h3><?php sanstha_event_facts( $e ); ?></div>
        </div>
      </li>
      <?php endforeach; ?>
    </ol>
  </div></section>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
