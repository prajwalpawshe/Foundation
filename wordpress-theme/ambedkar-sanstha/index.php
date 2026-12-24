<?php get_header(); ?>
<main id="main">
  <?php
  if ( is_category() ) { $c = get_queried_object(); sanstha_page_head( $c->name, sanstha_cat_mr( $c->slug ), '', '', array( 'icon' => sanstha_cat_icon( $c->slug ) ) ); }
  elseif ( is_search() ) { sanstha_page_head( 'Search results', 'शोध निकाल' ); }
  elseif ( is_archive() ) { sanstha_page_head( wp_strip_all_tags( get_the_archive_title() ) ); }
  else { sanstha_page_head( 'Blog and updates', 'ब्लॉग आणि घडामोडी', 'News from the Sanstha and what is happening in Mumbai.', 'संस्थेच्या बातम्या आणि मुंबईतील घडामोडी.', array( 'img' => 'students.jpg' ) ); }
  $cats = get_categories( array( 'hide_empty' => true ) );
  ?>
  <section class="band"><div class="wrap">
    <?php if ( count( $cats ) > 1 ) : ?>
    <nav class="chips" aria-label="Categories" data-mr-aria-label="विभाग">
      <a href="<?php echo esc_url( sanstha_blog_url() ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?> data-mr="सर्व">All</a>
      <?php foreach ( $cats as $c ) { $m = sanstha_cat_mr( $c->slug ); printf( '<a href="%s"%s%s>%s</a>', esc_url( get_category_link( $c ) ), is_category( $c->term_id ) ? ' aria-current="page"' : '', $m ? ' data-mr="' . esc_attr( $m ) . '"' : '', esc_html( $c->name ) ); } ?>
    </nav>
    <?php endif; ?>
    <?php if ( have_posts() ) : ?>
    <ul class="cards"><?php while ( have_posts() ) { the_post(); get_template_part( 'parts/post-card', null, array( 'lead' => is_home() && ! is_paged() && 0 === $wp_query->current_post ) ); } ?></ul>
    <?php the_posts_pagination( array( 'prev_text' => '<span data-mr="मागे">Previous</span>', 'next_text' => '<span data-mr="पुढे">Next</span>' ) ); ?>
    <?php else : sanstha_t( 'p', 'The first post will appear here soon.', 'पहिला लेख लवकरच इथे दिसेल.', 'empty' ); endif; ?>
  </div></section>
</main>
<?php get_footer(); ?>
