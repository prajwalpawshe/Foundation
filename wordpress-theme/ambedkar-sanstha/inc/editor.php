<?php
/** Simple writing screens for the Sanstha team. */
defined( 'ABSPATH' ) || exit;

// One plain writing box, like Word, for blog posts.
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) {
	return in_array( $type, array( 'post', 'sanstha_event' ), true ) ? false : $use;
}, 10, 2 );
add_filter( 'enter_title_here', function ( $t, $p ) {
	return 'sanstha_event' === $p->post_type ? 'कार्यक्रमाचे नाव (Event name)' : ( 'post' === $p->post_type ? 'ब्लॉगचे शीर्षक (Blog title)' : $t );
}, 10, 2 );

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'sanstha_event_box', 'कार्यक्रमाची माहिती (Event details)', 'sanstha_event_box', 'sanstha_event', 'side', 'high' );
	add_meta_box( 'sanstha_mr_box', 'मराठी आवृत्ती, ऐच्छिक (Marathi version, optional)', 'sanstha_mr_box', array( 'post', 'sanstha_event' ), 'normal', 'high' );
} );
function sanstha_event_box( $post ) {
	$e = sanstha_event( $post->ID );
	$f = array( 'date' => array( 'दिनांक (Date)', 'date' ), 'time' => array( 'वेळ (Time)', 'time' ), 'place' => array( 'स्थळ, इंग्रजीत (Venue in English)', 'text' ), 'place_mr' => array( 'स्थळ, मराठीत (Venue in Marathi)', 'text' ) );
	foreach ( $f as $k => $x ) {
		printf( '<p><label for="s-%1$s"><strong>%2$s</strong></label><br><input class="widefat" id="s-%1$s" name="sanstha_%1$s" type="%3$s" value="%4$s"></p>', esc_attr( $k ), esc_html( $x[0] ), esc_attr( $x[1] ), esc_attr( $e[ $k ] ) );
	}
	echo '<p>दिनांक येण्यापूर्वी "Coming soon" आणि नंतर "Past event" आपोआप दिसते. दिनांक ठरली नसेल तर रिकामी ठेवा.</p>';
}
function sanstha_mr_box( $post ) {
	wp_nonce_field( 'sanstha_save', 'sanstha_nonce' );
	echo '<p>वर इंग्रजीत आणि इथे मराठीत लिहिल्यास भाषा बदलल्यावर योग्य मजकूर दिसेल. एकाच भाषेत लिहायचे असेल तर फक्त वर लिहा आणि हा भाग रिकामा ठेवा.</p>';
	printf( '<p><label for="s-title-mr"><strong>मराठी शीर्षक (Marathi title)</strong></label><br><input class="widefat" id="s-title-mr" name="sanstha_title_mr" type="text" value="%s"></p><p><strong>मराठी मजकूर (Marathi text)</strong></p>', esc_attr( sanstha_mr( $post->ID, 'title' ) ) );
	wp_editor( sanstha_mr( $post->ID, 'body' ), 'sanstha_body_mr', array( 'textarea_rows' => 10 ) );
}
add_action( 'save_post', function ( $id, $post ) {
	if ( ! isset( $_POST['sanstha_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sanstha_nonce'] ), 'sanstha_save' ) ) { return; }
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	if ( ! in_array( $post->post_type, array( 'post', 'sanstha_event' ), true ) ) { return; }
	$get = function ( $k ) { return isset( $_POST[ "sanstha_$k" ] ) ? wp_unslash( $_POST[ "sanstha_$k" ] ) : ''; }; // phpcs:ignore
	update_post_meta( $id, '_sanstha_title_mr', wp_slash( sanitize_text_field( $get( 'title_mr' ) ) ) );
	update_post_meta( $id, '_sanstha_body_mr', wp_slash( wp_kses_post( $get( 'body_mr' ) ) ) );
	if ( 'sanstha_event' === $post->post_type ) {
		$d = $get( 'date' ); $t = $get( 'time' );
		$ok = preg_match( '/^(\d{4})-(\d\d)-(\d\d)$/', $d, $x ) && checkdate( (int) $x[2], (int) $x[3], (int) $x[1] );
		update_post_meta( $id, '_sanstha_date', $ok ? $d : '' );
		update_post_meta( $id, '_sanstha_time', preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $t ) ? $t : '' );
		update_post_meta( $id, '_sanstha_place', wp_slash( sanitize_text_field( $get( 'place' ) ) ) );
		update_post_meta( $id, '_sanstha_place_mr', wp_slash( sanitize_text_field( $get( 'place_mr' ) ) ) );
	}
}, 10, 2 );

// Welcome box with the two jobs the team does most.
add_action( 'wp_dashboard_setup', function () {
	if ( ! current_user_can( 'edit_posts' ) ) { return; }
	if ( ! current_user_can( 'manage_options' ) ) {
		foreach ( array( array( 'dashboard_primary', 'side' ), array( 'dashboard_quick_press', 'side' ), array( 'dashboard_activity', 'normal' ), array( 'dashboard_right_now', 'normal' ) ) as $w ) { remove_meta_box( $w[0], 'dashboard', $w[1] ); }
	}
	add_meta_box( 'sanstha_start', 'नमस्कार! आज काय करायचे आहे?', function () {
		printf( '<p><a class="button button-primary button-hero" href="%s">नवीन ब्लॉग लिहा</a> <a class="button button-primary button-hero" href="%s">नवीन कार्यक्रम जोडा</a> <a class="button button-primary button-hero" href="%s">नवीन देणगीदार जोडा</a> <a class="button button-hero" href="%s" target="_blank">वेबसाइट पाहा</a></p>', esc_url( admin_url( 'post-new.php' ) ), esc_url( admin_url( 'post-new.php?post_type=sanstha_event' ) ), esc_url( admin_url( 'post-new.php?post_type=sanstha_donor' ) ), esc_url( home_url( '/' ) ) );
		echo '<ol><li>शीर्षक आणि मजकूर लिहा.</li><li>उजवीकडे फोटो निवडा.</li><li>ब्लॉगसाठी विभाग निवडा, जसे Mumbai updates. कार्यक्रमासाठी दिनांक, वेळ आणि स्थळ भरा. देणगीदारासाठी काय मदत केली ते लिहा आणि संमतीची खूण करा.</li><li>निळे "Publish / प्रकाशित करा" बटण दाबा.</li></ol>';
	}, 'dashboard', 'normal', 'high' );
} );
add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
	if ( ! current_user_can( 'manage_options' ) ) { remove_menu_page( 'tools.php' ); remove_menu_page( 'edit.php?post_type=page' ); }
} );
add_action( 'admin_head', function () {
	echo '<style>.badge{display:inline-block;padding:2px 10px;border-radius:20px;background:#ffd21f;color:#0b1358;font-weight:600}.badge.past{background:#e3e6f5}.badge.today{background:#c81e1e;color:#fff}#sanstha_start .button-hero{margin:0 6px 8px 0}</style>';
} );
