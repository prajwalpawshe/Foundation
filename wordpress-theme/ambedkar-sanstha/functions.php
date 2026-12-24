<?php
/** Theme setup. Features live in /inc. */
defined( 'ABSPATH' ) || exit;
require get_theme_file_path( 'inc/helpers.php' );
require get_theme_file_path( 'inc/design.php' );
require get_theme_file_path( 'inc/events.php' );
require get_theme_file_path( 'inc/donors.php' );
require get_theme_file_path( 'inc/editor.php' );
require get_theme_file_path( 'inc/first-run.php' );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'gallery', 'caption', 'style', 'script' ) );
	add_image_size( 'sanstha-card', 720, 460, true );
} );

add_action( 'wp_enqueue_scripts', function () {
	foreach ( array( 'style', 'wp' ) as $f ) {
		wp_enqueue_style( "sanstha-$f", get_theme_file_uri( "css/$f.css" ), array(), filemtime( get_theme_file_path( "css/$f.css" ) ) );
	}
	wp_enqueue_script( 'sanstha', get_theme_file_uri( 'js/site.js' ), array(), filemtime( get_theme_file_path( 'js/site.js' ) ), true );
} );

// The page opens in English whatever language the dashboard uses.
add_filter( 'language_attributes', function ( $o ) {
	return is_admin() ? $o : 'lang="en"';
} );

add_filter( 'document_title_parts', function ( $t ) {
	if ( is_front_page() ) {
		return array( 'title' => 'Dr. Babasaheb Ambedkar Samajik Sanstha, Navi Mumbai' );
	}
	if ( is_post_type_archive( 'sanstha_event' ) ) { $t['title'] = 'Events'; }
	$t['site'] = 'Dr. Babasaheb Ambedkar Samajik Sanstha';
	return $t;
} );

// Link preview for WhatsApp and Facebook. Steps aside if an SEO plugin is active.
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'images/favicon.png' ) ) );
	}
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) { return; }
	$desc  = 'Dr. Babasaheb Ambedkar Samajik Sanstha, CBD Belapur, Navi Mumbai. Free notebooks for students and tree plantation.';
	$image = get_theme_file_uri( 'images/logo.png' );
	if ( is_singular() && ! is_front_page() ) {
		$post = get_queried_object();
		$desc = sanstha_excerpt( $post->post_content ) ?: $desc;
		$image = get_the_post_thumbnail_url( $post, 'large' ) ?: $image;
	}
	printf( '<meta name="description" content="%1$s"><meta property="og:description" content="%1$s"><meta property="og:title" content="%2$s"><meta property="og:image" content="%3$s">' . "\n", esc_attr( $desc ), esc_attr( wp_get_document_title() ), esc_url( $image ) );
}, 5 );

add_filter( 'comments_open', '__return_false' ); // no spam comments to manage
