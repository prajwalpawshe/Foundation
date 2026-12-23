<?php
$latest = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
if ( ! $latest->have_posts() ) { return; } // nothing written yet: leave the section out
?>
<section class="band latest" id="latest">
  <div class="wrap">
    <div class="head-row"><h2 data-mr="ब्लॉग आणि घडामोडी">Blog and updates</h2><a class="btn" href="<?php echo esc_url( sanstha_blog_url() ); ?>" data-mr="सर्व लेख वाचा">Read all posts</a></div>
    <ul class="cards"><?php while ( $latest->have_posts() ) { $latest->the_post(); get_template_part( 'parts/post-card' ); } wp_reset_postdata(); ?></ul>
  </div>
</section>
