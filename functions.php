<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'ANI_THEME_VER', '1.0.0' );

/* Safe fallback so the theme never fatals if the companion plugin is inactive. */
if ( ! function_exists( 'ani_opt' ) ) {
	function ani_opt( $key ) { return ''; }
}
function ani_plugin_active() { return function_exists( 'ani_seed' ); }

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/setup-content.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array(
		'primary' => 'Main menu (top of every page)',
		'footer'  => 'Footer menu',
	) );
	add_image_size( 'ani-card', 800, 600, true );
	add_image_size( 'ani-wide', 1280, 720, true );
	add_image_size( 'ani-hero', 1920, 1200, true );
	add_post_type_support( 'page', 'excerpt' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ani-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500&display=swap', array(), null );
	wp_enqueue_style( 'ani-main', get_template_directory_uri() . '/assets/css/main.css', array( 'ani-fonts' ), ANI_THEME_VER );
	wp_enqueue_style( 'ani-style', get_stylesheet_uri(), array( 'ani-main' ), ANI_THEME_VER );
	wp_enqueue_script( 'ani-main', get_template_directory_uri() . '/assets/js/main.js', array(), ANI_THEME_VER, true );
} );

add_filter( 'wp_resource_hints', function ( $urls, $rel ) {
	if ( 'preconnect' === $rel ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/* Apply the saved theme before first paint (no flash). Same storage key as the original design. */
add_action( 'wp_head', function () {
	echo "<script>try{var t=localStorage.getItem('ani-theme')||(matchMedia('(prefers-color-scheme:dark)').matches?'dark':'light');document.documentElement.dataset.theme=t}catch(e){}</script>\n";
	echo '<noscript><style>.rv{opacity:1!important;transform:none!important}</style></noscript>' . "\n";
}, 0 );

/* Main menu: add the design's link classes and the active state. */
add_filter( 'nav_menu_link_attributes', function ( $a, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$on = array_intersect( (array) $item->classes, array( 'current-menu-item', 'current-menu-ancestor', 'current_page_item' ) );
		$a['class'] = 'l' . ( $on ? ' on' : '' );
		if ( $on ) { $a['aria-current'] = 'page'; }
	}
	return $a;
}, 10, 3 );

function ani_menu_fallback() {
	echo '<ul id="mn">';
	echo '<li><a class="l" href="' . esc_url( home_url( '/' ) ) . '">Ana Sayfa</a></li>';
	if ( post_type_exists( 'ani_room' ) ) { echo '<li><a class="l" href="' . esc_url( get_post_type_archive_link( 'ani_room' ) ) . '">Odalarımız</a></li>'; }
	echo '</ul>';
}

/* Short search-engine description, Open Graph and hotel structured data (skipped if an SEO plugin is active). */
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) { return; }
	$desc = '';
	if ( is_singular() ) {
		$desc = has_excerpt() ? get_the_excerpt() : '';
		if ( ! $desc && 'ani_room' === get_post_type() ) { $desc = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ), 28, '…' ); }
	}
	if ( ! $desc ) { $desc = ani_opt( 'meta_description' ); }
	$img = '';
	if ( is_singular() && has_post_thumbnail() ) { $img = get_the_post_thumbnail_url( null, 'large' ); }
	elseif ( ani_opt( 'hero_image' ) ) { $img = wp_get_attachment_image_url( (int) ani_opt( 'hero_image' ), 'large' ); }
	if ( $desc ) { echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n"; }
	echo '<meta property="og:type" content="website"><meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
	if ( $desc ) { echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . '">' . "\n"; }
	if ( $img ) { echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n"; }
	if ( is_front_page() ) {
		$ld = array( '@context' => 'https://schema.org', '@type' => 'LodgingBusiness', 'name' => ani_opt( 'logo_title' ) ? ani_opt( 'logo_title' ) : get_bloginfo( 'name' ), 'url' => home_url( '/' ) );
		if ( ani_opt( 'phone1' ) ) { $ld['telephone'] = ani_tel( ani_opt( 'phone1' ) ); }
		if ( ani_opt( 'email' ) ) { $ld['email'] = ani_opt( 'email' ); }
		if ( ani_opt( 'address' ) ) { $ld['address'] = ani_opt( 'address' ); }
		if ( $img ) { $ld['image'] = $img; }
		echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
	}
}, 5 );

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	if ( ! ani_plugin_active() ) {
		echo '<div class="notice notice-error"><p><strong>Anı Apart Otel theme:</strong> please install and activate the companion plugin “Anı Apart Otel – Content”. Rooms, gallery and settings come from it.</p></div>';
	}
} );
