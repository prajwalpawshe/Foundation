<?php
/** Runs once, when the theme is first activated: pages, categories and the two known events. */
defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', function () {
	flush_rewrite_rules();
	if ( get_option( 'sanstha_ready' ) ) { return; }
	update_option( 'sanstha_ready', 1 );
	if ( ! get_option( 'timezone_string' ) && ! (float) get_option( 'gmt_offset' ) ) { update_option( 'timezone_string', 'Asia/Kolkata' ); }
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		$home = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Home' ) );
		$blog = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Blog', 'post_name' => 'blog' ) );
		update_option( 'page_on_front', $home );
		update_option( 'page_for_posts', $blog );
		update_option( 'show_on_front', 'page' );
	}
	foreach ( array( 'mumbai-updates' => 'Mumbai updates', 'sanstha-news' => 'Sanstha news', 'education' => 'Education' ) as $slug => $name ) {
		if ( ! term_exists( $slug, 'category' ) ) { wp_insert_term( $name, 'category', array( 'slug' => $slug ) ); }
	}
	$cat = get_term_by( 'slug', 'mumbai-updates', 'category' );
	if ( $cat ) { update_option( 'default_category', $cat->term_id ); }

	// WordPress's own untouched sample post goes to drafts, it is not deleted.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && $hello->post_date === $hello->post_modified ) { wp_update_post( array( 'ID' => $hello->ID, 'post_status' => 'draft' ) ); }

	// Details as printed on the Sanstha's two posters.
	sanstha_seed_event( 'Free notebooks for students', 'विद्यार्थ्यांसाठी मोफत वह्या वाटप', 'This programme provides school materials to poor, needy and promising students. Contact us for the date, time and venue.', 'गरीब, गरजू व होतकरू विद्यार्थ्यांना शैक्षणिक साहित्य उपलब्ध करून देण्यासाठी हा कार्यक्रम आहे. दिनांक, वेळ आणि स्थळ जाणून घेण्यासाठी संस्थेशी संपर्क साधा.', array( '', '', '', '' ), 'poster-notebooks.jpg' );
	sanstha_seed_event( 'Tree plantation', 'वृक्षारोपण', 'In memory of every student the system took from us. Organised by Dr. Babasaheb Ambedkar Samajik Sanstha and Microbiologist Society, India.', 'व्यवस्थेने हिरावून घेतलेल्या प्रत्येक विद्यार्थ्याच्या स्मृतीस. आयोजक: डॉ. बाबासाहेब आंबेडकर सामाजिक संस्था आणि Microbiologist Society, India.', array( '2026-07-26', '10:00', 'Belapur, Navi Mumbai', 'बेलापूर, नवी मुंबई' ), 'poster-tree-plantation.jpg' );
	flush_rewrite_rules();
} );

function sanstha_seed_event( $title, $title_mr, $body, $body_mr, $d, $poster ) {
	$id = wp_insert_post( array( 'post_type' => 'sanstha_event', 'post_status' => 'publish', 'post_title' => $title, 'post_content' => $body ) );
	if ( ! $id || is_wp_error( $id ) ) { return; }
	foreach ( array( 'title_mr' => $title_mr, 'body_mr' => $body_mr, 'date' => $d[0], 'time' => $d[1], 'place' => $d[2], 'place_mr' => $d[3] ) as $k => $v ) { update_post_meta( $id, "_sanstha_$k", $v ); }
	$up = wp_upload_bits( $poster, null, file_get_contents( get_theme_file_path( "images/$poster" ) ) ); // phpcs:ignore
	if ( ! empty( $up['error'] ) ) { return; }
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$att = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $title . ' poster', 'post_status' => 'inherit' ), $up['file'], $id );
	wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $up['file'] ) );
	set_post_thumbnail( $id, $att );
}
