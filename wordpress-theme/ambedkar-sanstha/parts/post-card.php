<?php
$mr = sanstha_mr( get_the_ID(), 'title' ); $body_mr = sanstha_mr( get_the_ID(), 'body' ); $cats = get_the_category();
$lead = ! empty( $args['lead'] ); // the newest post on the Blog page is shown large
?>
<li class="card<?php echo $lead ? ' lead-card' : ''; ?>">
  <div class="pic"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( $lead ? 'large' : 'sanstha-card', array( 'alt' => '' ) ); } else { sanstha_nopic( $cats ? sanstha_cat_icon( $cats[0]->slug ) : 'book', get_the_ID() ); } ?></div>
  <div class="txt">
    <?php sanstha_post_meta(); ?>
    <h3><a href="<?php the_permalink(); ?>"<?php echo $mr ? ' data-mr="' . esc_attr( $mr ) . '"' : ''; ?>><?php echo esc_html( get_the_title() ); ?></a></h3>
    <?php $n = $lead ? 45 : 22; sanstha_t( 'p', has_excerpt() ? get_the_excerpt() : sanstha_excerpt( get_the_content(), $n ), $body_mr ? sanstha_excerpt( $body_mr, $n ) : '' ); ?>
  </div>
</li>
