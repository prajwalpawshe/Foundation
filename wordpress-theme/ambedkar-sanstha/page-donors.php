<?php get_header(); $donors = sanstha_donors(); ?>
<main id="main">
  <?php sanstha_page_head( 'Our donors', 'आमचे देणगीदार', 'Thank you to everyone who has helped the Sanstha with money or materials.', 'संस्थेला आर्थिक किंवा साहित्य स्वरूपात मदत करणाऱ्या प्रत्येकाचे मनःपूर्वक आभार.', array( 'icon' => 'heart' ) ); ?>
  <section class="band"><div class="wrap">
    <?php if ( $donors ) : ?>
    <div class="slider" id="donors" role="region" aria-roledescription="carousel" aria-label="Donors" data-mr-aria-label="देणगीदार">
      <ul class="track" tabindex="0"><?php array_map( 'sanstha_donor_card', $donors ); ?></ul>
      <div class="slide-nav" hidden>
        <?php foreach ( $donors as $i => $p ) { printf( '<button type="button" class="dot" aria-label="Donor %1$d" data-mr-aria-label="देणगीदार %2$s"></button>', $i + 1, esc_attr( sanstha_digits( (string) ( $i + 1 ) ) ) ); } ?>
        <button type="button" class="hold" aria-pressed="false" aria-label="Pause the slides" data-mr-aria-label="स्लाइड थांबवा"></button>
      </div>
    </div>
    <?php if ( count( $donors ) > 1 ) : ?>
    <div class="thanks">
      <h2 data-mr="मनःपूर्वक आभार">With thanks to</h2>
      <ul><?php foreach ( $donors as $i => $p ) { $ok = '1' === get_post_meta( $p->ID, '_sanstha_agreed', true ); echo '<li><button type="button" data-donor="' . (int) $i . '">'; sanstha_t( 'span', $ok ? get_the_title( $p ) : 'A well-wisher', $ok ? sanstha_mr( $p->ID, 'title' ) : 'एक हितचिंतक' ); echo '</button></li>'; } ?></ul>
    </div>
    <?php endif; ?>
    <?php else : sanstha_t( 'p', 'The names of our donors will appear here soon.', 'देणगीदारांची नावे लवकरच इथे दिसतील.', 'empty' ); endif; ?>
  </div></section>
  <section class="band join"><div class="wrap">
    <h2 data-mr="तुम्हीही मदत करू शकता">You can help too</h2>
    <p class="help" data-mr="वह्या, पुस्तके किंवा इतर मदत द्यायची असल्यास संस्थेशी संपर्क साधा.">To give notebooks, books or other help, please contact the Sanstha.</p>
    <a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>#contact" data-mr="संपर्क साधा">Contact us</a>
  </div></section>
</main>
<?php get_footer(); ?>
