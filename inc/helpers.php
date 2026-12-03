<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Phone number → tel: value (+90… for Turkish numbers written with a leading 0). */
function ani_tel( $n ) {
	$d = preg_replace( '/\D+/', '', (string) $n );
	if ( '' === $d ) { return ''; }
	if ( 0 === strpos( $d, '00' ) ) { $d = substr( $d, 2 ); }
	elseif ( '0' === $d[0] ) { $d = '90' . substr( $d, 1 ); }
	return '+' . $d;
}

/** Split a textarea into non-empty lines. */
function ani_lines( $s ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $s ) ), 'strlen' ) );
}

/** Responsive <img> from an attachment ID (srcset, lazy loading, alt text). */
function ani_img( $id, $size = 'ani-card', $class = '', $extra = array(), $fallback_alt = '' ) {
	$id = (int) $id;
	if ( ! $id ) { return ''; }
	$alt  = get_post_meta( $id, '_wp_attachment_image_alt', true );
	$attr = array_merge( array( 'class' => $class, 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $alt ? $alt : $fallback_alt ), $extra );
	return wp_get_attachment_image( $id, $size, false, $attr );
}

/** First page that uses a given page template. */
function ani_page_url_by_template( $tpl ) {
	static $cache = array();
	if ( ! isset( $cache[ $tpl ] ) ) {
		$p = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => $tpl, 'number' => 1, 'post_status' => 'publish' ) );
		$cache[ $tpl ] = $p ? get_permalink( $p[0] ) : home_url( '/' );
	}
	return $cache[ $tpl ];
}

function ani_rooms_url() {
	return post_type_exists( 'ani_room' ) ? get_post_type_archive_link( 'ani_room' ) : home_url( '/' );
}

/** A saved link, or a fallback when the field is empty. */
function ani_link( $key, $fallback ) {
	$u = ani_opt( $key );
	return $u ? $u : $fallback;
}

function ani_contact_url() { return ani_page_url_by_template( 'template-contact.php' ); }

/** Social links that have been filled in. */
function ani_socials() {
	$out = array();
	foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube' ) as $k => $l ) {
		if ( ani_opt( $k ) ) { $out[ $l ] = ani_opt( $k ); }
	}
	return $out;
}

/** Hero/section reservation call-to-action block. */
function ani_cta() { get_template_part( 'template-parts/cta' ); }

/** Page eyebrow = the page's Excerpt field. */
function ani_eyebrow() {
	$e = has_excerpt() ? get_the_excerpt() : '';
	return $e ? '<p class="eye">' . esc_html( $e ) . '</p>' : '';
}
