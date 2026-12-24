<?php
/** Shared look of the inner pages: the ribbon and chakra medallion from the Sanstha's logo, date leaves, countdown. */
defined( 'ABSPATH' ) || exit;

function sanstha_wheel( $class = 'wheel' ) {
	echo '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 200 200" aria-hidden="true"><g fill="none" stroke="currentColor"><circle cx="100" cy="100" r="97" stroke-width="3"/><circle cx="100" cy="100" r="56" stroke-width="80" pathLength="240" stroke-dasharray=".8 9.2"/><circle cx="100" cy="100" r="15" stroke-width="3"/></g></svg>';
}
/** $medal: array( 'img' => theme image ), array( 'icon' => name ) or array( 'date' => Y-m-d ). */
function sanstha_page_head( $en, $mr = '', $sub_en = '', $sub_mr = '', $medal = array( 'icon' => 'book' ) ) {
	echo '<section class="page-head">'; sanstha_wheel();
	echo '<div class="wrap"><div class="head-text">';
	sanstha_t( 'h1', $en, $mr );
	if ( $sub_en ) { sanstha_t( 'p', $sub_en, $sub_mr ); }
	echo '</div><div class="medal" aria-hidden="true"><div class="stripes"></div><div class="disc"><svg viewBox="0 0 200 200"><circle cx="100" cy="100" r="100" fill="#7cc4c6"/><circle cx="100" cy="100" r="94" fill="#fff"/><circle cx="100" cy="100" r="90" fill="none" stroke="#14208c" stroke-width="4"/><circle class="spin" cx="100" cy="100" r="80" fill="none" stroke="#14208c" stroke-width="18" pathLength="240" stroke-dasharray="2.4 7.6"/><circle cx="100" cy="100" r="71" fill="#14208c"/></svg>';
	if ( ! empty( $medal['img'] ) ) { printf( '<img src="%s" alt="">', esc_url( get_theme_file_uri( 'images/' . $medal['img'] ) ) ); }
	elseif ( ! empty( $medal['date'] ) ) { sanstha_leaf( $medal['date'], 'in-disc' ); }
	else { echo '<span class="in-disc">'; sanstha_icon( isset( $medal['icon'] ) ? $medal['icon'] : 'book' ); echo '</span>'; }
	echo '</div></div></div></section>';
}
/** Day and month, like a page of a wall calendar. */
function sanstha_leaf( $ymd, $class = 'leaf' ) {
	$d = DateTimeImmutable::createFromFormat( '!Y-m-d', $ymd );
	if ( ! $d ) { return; }
	$mr = explode( ' ', sanstha_date( $ymd )[1] );
	echo '<span class="' . esc_attr( $class ) . '">'; sanstha_t( 'b', $d->format( 'j' ), $mr[0] ); sanstha_t( 'span', $d->format( 'M' ), $mr[1] ); echo '</span>';
}
/** Picture area for cards without a photo. */
function sanstha_nopic( $icon, $seed = 0 ) {
	echo '<span class="nopic tone' . (int) ( $seed % 4 ) . '">'; sanstha_wheel( 'bg-wheel' ); sanstha_icon( $icon ); echo '</span>';
}
/** Live countdown to a coming event. site.js keeps it moving. */
function sanstha_countdown( $e ) {
	if ( 'soon' !== $e['state'] || ! $e['date'] ) { return; }
	$days = (int) ( new DateTimeImmutable( current_time( 'Y-m-d' ) ) )->diff( new DateTimeImmutable( $e['date'] ) )->days;
	$zone = wp_date( 'P', strtotime( $e['date'] ) );
	printf( '<div class="count" data-to="%s">', esc_attr( $e['date'] . 'T' . ( $e['time'] ?: '00:00' ) . ':00' . $zone ) );
	$u = array( 'd' => array( 'days', 'दिवस', $days ) );
	if ( $e['time'] ) { $u += array( 'h' => array( 'hours', 'तास', 0 ), 'm' => array( 'minutes', 'मिनिटे', 0 ) ); }
	foreach ( $u as $k => $x ) { printf( '<div%s><b data-u="%s">%d</b>', 'd' === $k ? '' : ' hidden', esc_attr( $k ), (int) $x[2] ); sanstha_t( 'span', $x[0], $x[1] ); echo '</div>'; }
	sanstha_t( 'p', 'to go', 'बाकी' );
	echo '</div>';
}
/** Buttons a visitor needs before an event. */
function sanstha_event_tools( $e ) {
	$place = $e['place'] ?: $e['place_mr'];
	if ( 'past' === $e['state'] ) { return; }
	if ( $e['date'] ) {
		$a = new DateTimeImmutable( $e['date'] . ' ' . ( $e['time'] ?: '00:00' ) );
		$f = $e['time'] ? 'Ymd\THis' : 'Ymd';
		$b = $a->modify( $e['time'] ? '+1 hour' : '+1 day' );
		$q = array( 'action' => 'TEMPLATE', 'text' => html_entity_decode( get_the_title( $e['id'] ), ENT_QUOTES ), 'dates' => $a->format( $f ) . '/' . $b->format( $f ), 'ctz' => wp_timezone_string(), 'location' => $place );
		printf( '<a class="tool" href="%s" target="_blank" rel="noopener">', esc_url( 'https://calendar.google.com/calendar/render?' . http_build_query( $q ) ) ); sanstha_icon( 'cal' ); sanstha_t( 'span', 'Add to calendar', 'कॅलेंडरमध्ये जोडा' ); echo '</a>';
	}
	if ( $place ) { printf( '<a class="tool" href="%s" target="_blank" rel="noopener">', esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $place ) ) ); sanstha_icon( 'pin' ); sanstha_t( 'span', 'Get directions', 'रस्ता पाहा' ); echo '</a>'; }
}
function sanstha_minutes( $html ) {
	return max( 1, (int) round( count( preg_split( '/\s+/u', trim( wp_strip_all_tags( $html ) ) ) ) / 200 ) );
}
/** Category, date and reading time. */
function sanstha_post_meta() {
	$date = sanstha_date( get_the_date( 'Y-m-d' ) );
	$cats = get_the_category();
	$en   = sanstha_minutes( get_the_content() );
	$mr   = sanstha_minutes( sanstha_mr( get_the_ID(), 'body' ) ?: get_the_content() );
	echo '<p class="meta">';
	if ( $cats ) { sanstha_t( 'span', $cats[0]->name, sanstha_cat_mr( $cats[0]->slug ), 'cat' ); }
	sanstha_t( 'span', $date[0], $date[1] );
	sanstha_t( 'span', $en . ' min read', sanstha_digits( (string) $mr ) . ( 1 === $mr ? ' मिनिटाचे वाचन' : ' मिनिटांचे वाचन' ) );
	echo '</p>';
}
