<?php
/** Events. "Coming soon" and "Past" are worked out from the date, so nobody has to move them. */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'sanstha_event', array(
		'labels'        => array(
			'name' => 'कार्यक्रम (Events)', 'singular_name' => 'कार्यक्रम (Event)', 'add_new' => 'नवीन कार्यक्रम जोडा (Add event)', 'add_new_item' => 'नवीन कार्यक्रम जोडा (Add new event)',
			'edit_item' => 'कार्यक्रम बदला (Edit event)', 'all_items' => 'सर्व कार्यक्रम (All events)', 'not_found' => 'अजून कार्यक्रम नाहीत (No events yet)',
			'featured_image' => 'कार्यक्रमाचा फोटो किंवा पोस्टर (Photo or poster)', 'set_featured_image' => 'फोटो निवडा (Choose photo)', 'remove_featured_image' => 'फोटो काढा (Remove photo)',
		),
		'public'        => true,
		'has_archive'   => 'events',
		'rewrite'       => array( 'slug' => 'events', 'with_front' => false ),
		'menu_icon'     => 'dashicons-calendar-alt',
		'menu_position' => 4,
		'supports'      => array( 'title', 'editor', 'thumbnail' ),
	) );
} );

function sanstha_event( $id ) {
	$e = array( 'id' => $id );
	foreach ( array( 'date', 'time', 'place', 'place_mr' ) as $k ) { $e[ $k ] = (string) get_post_meta( $id, "_sanstha_$k", true ); }
	$today      = current_time( 'Y-m-d' );
	$e['state'] = '' === $e['date'] || $e['date'] > $today ? 'soon' : ( $e['date'] === $today ? 'today' : 'past' );
	return $e;
}
/** array( 'next' => soonest first with undated last, 'past' => latest first ) */
function sanstha_events() {
	$next = $past = array();
	foreach ( get_posts( array( 'post_type' => 'sanstha_event', 'numberposts' => 300 ) ) as $p ) {
		$e = sanstha_event( $p->ID );
		if ( 'past' === $e['state'] ) { $past[] = $e; } else { $next[] = $e; }
	}
	usort( $next, function ( $a, $b ) { return strcmp( $a['date'] ?: '9999', $b['date'] ?: '9999' ); } );
	usort( $past, function ( $a, $b ) { return strcmp( $b['date'], $a['date'] ); } );
	return array( 'next' => $next, 'past' => $past );
}
function sanstha_badge( $state ) {
	$b = array( 'soon' => array( 'Coming soon', 'लवकरच' ), 'today' => array( 'Today', 'आज' ), 'past' => array( 'Past event', 'मागील कार्यक्रम' ) );
	sanstha_t( 'span', $b[ $state ][0], $b[ $state ][1], "badge $state" );
}
function sanstha_event_facts( $e ) {
	$date = $e['date'] ? sanstha_date( $e['date'], true ) : array( 'Date to be announced', 'दिनांक लवकरच जाहीर होईल' );
	$time = sanstha_time( $e['time'] );
	echo '<ul class="ev-facts"><li>'; sanstha_icon( 'cal' ); sanstha_t( 'span', $date[0], $date[1] ); echo '</li>';
	if ( $time[0] ) { echo '<li>'; sanstha_icon( 'clock' ); sanstha_t( 'span', $time[0], $time[1] ); echo '</li>'; }
	if ( $e['place'] || $e['place_mr'] ) { echo '<li>'; sanstha_icon( 'pin' ); sanstha_t( 'span', $e['place'] ?: $e['place_mr'], $e['place_mr'] ); echo '</li>'; }
	echo '</ul>';
}
function sanstha_event_card( $e ) {
	$id = $e['id'];
	echo '<li class="card"><div class="pic">';
	if ( has_post_thumbnail( $id ) ) { echo get_the_post_thumbnail( $id, 'sanstha-card', array( 'alt' => '' ) ); } else { echo '<span class="nopic">'; sanstha_icon( 'cal' ); echo '</span>'; }
	sanstha_badge( $e['state'] );
	echo '</div><div class="txt"><h3><a href="' . esc_url( get_permalink( $id ) ) . '"' . ( ( $m = sanstha_mr( $id, 'title' ) ) ? ' data-mr="' . esc_attr( $m ) . '"' : '' ) . '>' . esc_html( get_the_title( $id ) ) . '</a></h3>';
	sanstha_event_facts( $e );
	echo '</div></li>';
}

add_filter( 'manage_sanstha_event_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'कार्यक्रम (Event)', 'when' => 'दिनांक (Date)', 'state' => 'स्थिती (Shows as)' );
} );
add_action( 'manage_sanstha_event_posts_custom_column', function ( $col, $id ) {
	$e = sanstha_event( $id );
	if ( 'when' === $col ) { echo esc_html( $e['date'] ? implode( ' / ', sanstha_date( $e['date'] ) ) : 'ठरलेली नाही (Not decided)' ); }
	if ( 'state' === $col ) { sanstha_badge( $e['state'] ); }
}, 10, 2 );
