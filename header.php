<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#app"><?php esc_html_e( 'İçeriğe geç', 'ani-apart' ); ?></a>
<?php
$logo  = ani_opt( 'logo_title' ) ? ani_opt( 'logo_title' ) : get_bloginfo( 'name' );
$btn_l = ani_opt( 'header_btn_label' );
?>
<header id="hd"><div class="w nav">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo"><?php echo esc_html( $logo ); ?><?php if ( ani_opt( 'logo_sub' ) ) : ?><small><?php echo esc_html( ani_opt( 'logo_sub' ) ); ?></small><?php endif; ?></a>
	<nav aria-label="<?php esc_attr_e( 'Ana menü', 'ani-apart' ); ?>">
		<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'items_wrap' => '<ul id="mn">%3$s</ul>', 'fallback_cb' => 'ani_menu_fallback', 'depth' => 1 ) ); ?>
	</nav>
	<div style="display:flex;gap:10px;align-items:center">
		<?php if ( $btn_l ) : ?><a class="btn" href="<?php echo esc_url( ani_link( 'header_btn_url', ani_contact_url() ) ); ?>" style="padding:10px 20px"><?php echo esc_html( $btn_l ); ?></a><?php endif; ?>
		<button class="tg" id="tg" type="button" aria-label="<?php esc_attr_e( 'Temayı değiştir', 'ani-apart' ); ?>">◐</button>
		<button class="bg" id="bg" type="button" aria-label="<?php esc_attr_e( 'Menü', 'ani-apart' ); ?>" aria-expanded="false" aria-controls="mn">☰</button>
	</div>
</div></header>
<main id="app"><div class="fade">
