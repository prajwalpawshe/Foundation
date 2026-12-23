<?php
$mr = sanstha_mr( get_the_ID(), 'title' ); $body_mr = sanstha_mr( get_the_ID(), 'body' ); $date = sanstha_date( get_the_date( 'Y-m-d' ) ); $cats = get_the_category();
?>
<li class="card">
  <div class="pic"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'sanstha-card', array( 'alt' => '' ) ); } else { echo '<span class="nopic">'; sanstha_icon( 'book' ); echo '</span>'; } ?></div>
  <div class="txt">
    <p class="meta"><?php if ( $cats ) { sanstha_t( 'span', $cats[0]->name, sanstha_cat_mr( $cats[0]->slug ), 'cat' ); } sanstha_t( 'span', $date[0], $date[1] ); ?></p>
    <h3><a href="<?php the_permalink(); ?>"<?php echo $mr ? ' data-mr="' . esc_attr( $mr ) . '"' : ''; ?>><?php echo esc_html( get_the_title() ); ?></a></h3>
    <?php sanstha_t( 'p', has_excerpt() ? get_the_excerpt() : sanstha_excerpt( get_the_content() ), $body_mr ? sanstha_excerpt( $body_mr ) : '' ); ?>
  </div>
</li>
