<?php
/** Donors: people who helped with money or materials. Shown as sliding cards on the Donors page (page-donors.php). */
defined( 'ABSPATH' ) || exit;

// Not public on purpose: a donor has no page, feed or sitemap entry of their own, so a name kept private stays private.
add_action( 'init', function () {
	register_post_type( 'sanstha_donor', array(
		'labels'        => array(
			'name' => 'देणगीदार (Donors)', 'singular_name' => 'देणगीदार (Donor)', 'add_new' => 'नवीन देणगीदार जोडा (Add donor)', 'add_new_item' => 'नवीन देणगीदार जोडा (Add new donor)',
			'edit_item' => 'देणगीदाराची माहिती बदला (Edit donor)', 'all_items' => 'सर्व देणगीदार (All donors)', 'not_found' => 'अजून देणगीदार नाहीत (No donors yet)',
			'featured_image' => 'देणगीदाराचा फोटो (Donor photo)', 'set_featured_image' => 'फोटो निवडा (Choose photo)', 'remove_featured_image' => 'फोटो काढा (Remove photo)',
		),
		'public'        => false,
		'show_ui'       => true,
		'menu_icon'     => 'dashicons-heart',
		'menu_position' => 4,
		'supports'      => array( 'title', 'thumbnail' ),
	) );
	add_image_size( 'sanstha-face', 560, 560, true );
} );

function sanstha_donor_kinds() {
	return array( 'money' => array( 'Financial help', 'आर्थिक मदत' ), 'goods' => array( 'Materials', 'साहित्य मदत' ), 'both' => array( 'Money and materials', 'आर्थिक व साहित्य मदत' ) );
}
function sanstha_donors() {
	return get_posts( array( 'post_type' => 'sanstha_donor', 'numberposts' => 60 ) );
}
/** The Donors page, or '' until the first donor is published. */
function sanstha_donors_url() {
	$n = wp_count_posts( 'sanstha_donor' );
	$p = empty( $n->publish ) ? null : get_page_by_path( 'donors' );
	return $p && 'publish' === $p->post_status ? get_permalink( $p ) : '';
}
function sanstha_donor_card( $p ) {
	$ok    = '1' === get_post_meta( $p->ID, '_sanstha_agreed', true );
	$kinds = sanstha_donor_kinds();
	$kind  = get_post_meta( $p->ID, '_sanstha_kind', true );
	$kind  = isset( $kinds[ $kind ] ) ? $kinds[ $kind ] : $kinds['money'];
	$name  = $ok ? array( get_the_title( $p ), sanstha_mr( $p->ID, 'title' ) ) : array( 'A well-wisher', 'एक हितचिंतक' );
	echo '<li class="donor"><div class="face-card"><div class="pic">';
	if ( $ok && has_post_thumbnail( $p ) ) { echo get_the_post_thumbnail( $p, 'sanstha-face', array( 'alt' => '', 'loading' => 'eager' ) ); } else { echo '<span class="nopic">'; sanstha_wheel( 'bg-wheel' ); echo '<svg class="ico person" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4.5"/><path d="M3 21a9 7.5 0 0 1 18 0z"/></svg></span>'; }
	echo '</div><div class="strip">';
	sanstha_t( 'h3', $name[0], $name[1] );
	sanstha_t( 'p', $kind[0], $kind[1] );
	echo '</div></div><div class="about-donor">'; sanstha_wheel( 'bg-wheel' );
	echo '<div class="again" aria-hidden="true">'; sanstha_t( 'p', $name[0], $name[1] ); echo '</div>';
	foreach ( array( 'gave', 'message' ) as $k ) {
		$en = (string) get_post_meta( $p->ID, "_sanstha_$k", true );
		$mr = sanstha_mr( $p->ID, $k );
		if ( $en || $mr ) { sanstha_t( 'p', $en ?: $mr, $mr, $k ); }
	}
	echo '</div></li>';
}

// Form
add_filter( 'enter_title_here', function ( $t, $p ) { return 'sanstha_donor' === $p->post_type ? 'देणगीदाराचे नाव (Donor name)' : $t; }, 10, 2 );
add_action( 'add_meta_boxes_sanstha_donor', function () {
	add_meta_box( 'sanstha_donor_box', 'मदतीची माहिती (How they helped)', 'sanstha_donor_box', 'sanstha_donor', 'normal', 'high' );
} );
function sanstha_donor_box( $post ) {
	wp_nonce_field( 'sanstha_donor', 'sanstha_donor_nonce' );
	$kind = get_post_meta( $post->ID, '_sanstha_kind', true );
	echo '<p><label for="d-kind"><strong>मदतीचा प्रकार (Type of help)</strong></label><br><select id="d-kind" name="sanstha_kind">';
	foreach ( sanstha_donor_kinds() as $k => $x ) { printf( '<option value="%s"%s>%s (%s)</option>', esc_attr( $k ), selected( $kind, $k, false ), esc_html( $x[1] ), esc_html( $x[0] ) ); }
	echo '</select></p>';
	$f = array( 'gave' => array( 'काय मदत केली, इंग्रजीत (What they gave, in English)', get_post_meta( $post->ID, '_sanstha_gave', true ), 'e.g. 200 notebooks for students' ), 'gave_mr' => array( 'काय मदत केली, मराठीत (What they gave, in Marathi)', sanstha_mr( $post->ID, 'gave' ), 'उदा. विद्यार्थ्यांसाठी २०० वह्या' ), 'title_mr' => array( 'देणगीदाराचे नाव, मराठीत (Name in Marathi)', sanstha_mr( $post->ID, 'title' ), '' ) );
	foreach ( $f as $k => $x ) { printf( '<p><label for="d-%1$s"><strong>%2$s</strong></label><br><input class="widefat" id="d-%1$s" name="sanstha_%1$s" type="text" maxlength="120" value="%3$s" placeholder="%4$s"></p>', esc_attr( $k ), esc_html( $x[0] ), esc_attr( $x[1] ), esc_attr( $x[2] ) ); }
	$m = array( 'message' => array( 'अधिक माहिती, इंग्रजीत, ऐच्छिक (More details in English, optional)', get_post_meta( $post->ID, '_sanstha_message', true ) ), 'message_mr' => array( 'अधिक माहिती, मराठीत, ऐच्छिक (More details in Marathi, optional)', sanstha_mr( $post->ID, 'message' ) ) );
	foreach ( $m as $k => $x ) { printf( '<p><label for="d-%1$s"><strong>%2$s</strong></label><br><textarea class="widefat" id="d-%1$s" name="sanstha_%1$s" rows="3" maxlength="400">%3$s</textarea></p>', esc_attr( $k ), esc_html( $x[0] ), esc_textarea( $x[1] ) ); }
	printf( '<p><label><input type="checkbox" id="d-agreed" name="sanstha_agreed" value="1"%s> <strong>नाव आणि फोटो वेबसाइटवर दाखवण्यास देणगीदाराने संमती दिली आहे (The donor agreed to show their name and photo)</strong></label></p>', checked( get_post_meta( $post->ID, '_sanstha_agreed', true ), '1', false ) );
	echo '<p>ही खूण नसेल तर नाव आणि फोटोऐवजी "एक हितचिंतक (A well-wisher)" असे दिसेल.</p>';
}
add_action( 'save_post_sanstha_donor', function ( $id ) {
	if ( ! isset( $_POST['sanstha_donor_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sanstha_donor_nonce'] ), 'sanstha_donor' ) ) { return; }
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	foreach ( array( 'gave', 'gave_mr', 'title_mr' ) as $k ) {
		update_post_meta( $id, "_sanstha_$k", isset( $_POST[ "sanstha_$k" ] ) ? sanitize_text_field( $_POST[ "sanstha_$k" ] ) : '' ); // phpcs:ignore
	}
	foreach ( array( 'message', 'message_mr' ) as $k ) {
		update_post_meta( $id, "_sanstha_$k", isset( $_POST[ "sanstha_$k" ] ) ? sanitize_textarea_field( $_POST[ "sanstha_$k" ] ) : '' ); // phpcs:ignore
	}
	$kind = isset( $_POST['sanstha_kind'] ) ? sanitize_key( $_POST['sanstha_kind'] ) : '';
	update_post_meta( $id, '_sanstha_kind', array_key_exists( $kind, sanstha_donor_kinds() ) ? $kind : 'money' );
	update_post_meta( $id, '_sanstha_agreed', isset( $_POST['sanstha_agreed'] ) ? '1' : '' );
} );
add_filter( 'manage_sanstha_donor_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'देणगीदार (Donor)', 'gave' => 'मदत (Help)', 'agreed' => 'नाव दिसते? (Name shown?)' );
} );
add_action( 'manage_sanstha_donor_posts_custom_column', function ( $col, $id ) {
	if ( 'gave' === $col ) { echo esc_html( get_post_meta( $id, '_sanstha_gave', true ) ?: sanstha_mr( $id, 'gave' ) ); }
	if ( 'agreed' === $col ) { echo '1' === get_post_meta( $id, '_sanstha_agreed', true ) ? 'होय (Yes)' : 'नाही (No)'; }
}, 10, 2 );

// Makes the Donors page once, also when the theme is updated on a running site.
function sanstha_make_donors_page() {
	if ( get_option( 'sanstha_donors_page' ) ) { return; }
	update_option( 'sanstha_donors_page', 1 );
	if ( get_page_by_path( 'donors' ) ) { return; }
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Donors', 'post_name' => 'donors' ) );
	if ( $id && ! is_wp_error( $id ) ) { update_post_meta( $id, '_sanstha_title_mr', 'देणगीदार' ); }
}
add_action( 'after_switch_theme', 'sanstha_make_donors_page', 20 );
add_action( 'admin_init', 'sanstha_make_donors_page' );
