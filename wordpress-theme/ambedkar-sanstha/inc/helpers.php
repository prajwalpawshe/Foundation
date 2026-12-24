<?php
defined( 'ABSPATH' ) || exit;

/** Prints text with its Marathi version for the language switch. No Marathi given: same text in both. */
function sanstha_t( $tag, $en, $mr = '', $class = '' ) {
	printf( '<%1$s%2$s%3$s>%4$s</%1$s>', tag_escape( $tag ), $class ? ' class="' . esc_attr( $class ) . '"' : '', '' !== $mr ? ' data-mr="' . esc_attr( $mr ) . '"' : '', esc_html( $en ) );
}
function sanstha_icon( $name ) {
	echo '<svg class="ico" aria-hidden="true"><use href="#i-' . esc_attr( $name ) . '"/></svg>';
}
function sanstha_digits( $s ) {
	return strtr( $s, array( '0' => '०', '1' => '१', '2' => '२', '3' => '३', '4' => '४', '5' => '५', '6' => '६', '7' => '७', '8' => '८', '9' => '९' ) );
}
/** array( English, Marathi ) for a Y-m-d date. */
function sanstha_date( $ymd, $weekday = false ) {
	$d = DateTimeImmutable::createFromFormat( '!Y-m-d', $ymd );
	if ( ! $d ) { return array( '', '' ); }
	$m  = array( 'जानेवारी', 'फेब्रुवारी', 'मार्च', 'एप्रिल', 'मे', 'जून', 'जुलै', 'ऑगस्ट', 'सप्टेंबर', 'ऑक्टोबर', 'नोव्हेंबर', 'डिसेंबर' );
	$w  = array( 'रविवार', 'सोमवार', 'मंगळवार', 'बुधवार', 'गुरुवार', 'शुक्रवार', 'शनिवार' );
	$mr = sanstha_digits( $d->format( 'j' ) ) . ' ' . $m[ $d->format( 'n' ) - 1 ] . ' ' . sanstha_digits( $d->format( 'Y' ) );
	return array( $d->format( $weekday ? 'l, j F Y' : 'j F Y' ), $weekday ? $mr . ', ' . $w[ (int) $d->format( 'w' ) ] : $mr );
}
/** array( English, Marathi ) for a 24-hour H:i time. */
function sanstha_time( $hi ) {
	if ( ! preg_match( '/^(\d\d):(\d\d)$/', $hi, $x ) ) { return array( '', '' ); }
	$h    = (int) $x[1];
	$part = $h < 4 ? 'रात्री' : ( $h < 12 ? 'सकाळी' : ( $h < 16 ? 'दुपारी' : ( $h < 20 ? 'सायंकाळी' : 'रात्री' ) ) );
	$h12  = $h % 12 ? $h % 12 : 12;
	return array( $h12 . ':' . $x[2] . ( $h < 12 ? ' am' : ' pm' ), $part . ' ' . sanstha_digits( $h12 . ( '00' === $x[2] ? '' : ':' . $x[2] ) ) . ' वाजता' );
}
function sanstha_excerpt( $html, $words = 26 ) {
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $html ) ), $words, '…' );
}
function sanstha_mr( $id, $what ) {
	return (string) get_post_meta( $id, "_sanstha_{$what}_mr", true );
}
function sanstha_blog_url() {
	$p = (int) get_option( 'page_for_posts' );
	return $p ? get_permalink( $p ) : home_url( '/' );
}
function sanstha_current( $where ) {
	if ( 'donors' === $where ) { echo is_page( 'donors' ) ? ' aria-current="page"' : ''; return; }
	$on = 'events' === $where ? ( is_post_type_archive( 'sanstha_event' ) || is_singular( 'sanstha_event' ) ) : ( is_home() || is_singular( 'post' ) || is_category() );
	echo $on ? ' aria-current="page"' : '';
}
function sanstha_title_mr() {
	$site = 'डॉ. बाबासाहेब आंबेडकर सामाजिक संस्था';
	if ( is_front_page() ) { return $site . ', नवी मुंबई'; }
	if ( is_post_type_archive( 'sanstha_event' ) ) { return 'कार्यक्रम - ' . $site; }
	if ( is_home() ) { return 'ब्लॉग आणि घडामोडी - ' . $site; }
	if ( is_singular() ) { return ( sanstha_mr( get_queried_object_id(), 'title' ) ?: get_the_title( get_queried_object_id() ) ) . ' - ' . $site; }
	return $site;
}
/** Marathi names of the categories created with the theme. Any new category shows as typed. */
function sanstha_cat_mr( $slug ) {
	$n = array( 'mumbai-updates' => 'मुंबई घडामोडी', 'sanstha-news' => 'संस्थेच्या बातम्या', 'education' => 'शिक्षण' );
	return isset( $n[ $slug ] ) ? $n[ $slug ] : '';
}
/** Post body, plus the Marathi body when one was written. */
function sanstha_body() {
	$mr = sanstha_mr( get_the_ID(), 'body' );
	echo '<div class="prose"' . ( $mr ? ' data-only="en"' : '' ) . '>';
	the_content();
	echo '</div>';
	if ( $mr ) { echo '<div class="prose" data-only="mr" lang="mr">' . apply_filters( 'the_content', wp_kses_post( $mr ) ) . '</div>'; } // phpcs:ignore
}
function sanstha_page_head( $en, $mr = '', $sub_en = '', $sub_mr = '' ) {
	echo '<section class="page-head"><svg class="wheel" viewBox="0 0 200 200" aria-hidden="true"><g fill="none" stroke="#fff"><circle cx="100" cy="100" r="97" stroke-width="3"/><circle cx="100" cy="100" r="56" stroke-width="80" pathLength="240" stroke-dasharray=".8 9.2"/><circle cx="100" cy="100" r="15" stroke-width="3"/></g></svg><div class="wrap">';
	sanstha_t( 'h1', $en, $mr );
	if ( $sub_en ) { sanstha_t( 'p', $sub_en, $sub_mr ); }
	echo '</div></section>';
}
function sanstha_share() {
	$u = 'https://wa.me/?text=' . rawurlencode( html_entity_decode( get_the_title(), ENT_QUOTES ) . "\n" . get_permalink() );
	echo '<a class="btn" href="' . esc_url( $u ) . '" target="_blank" rel="noopener" data-mr="व्हॉट्सॲपवर शेअर करा">Share on WhatsApp</a>';
}
