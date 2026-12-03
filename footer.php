<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$logo = ani_opt( 'logo_title' ) ? ani_opt( 'logo_title' ) : get_bloginfo( 'name' );
$tel1 = ani_tel( ani_opt( 'phone1' ) );
$tel2 = ani_tel( ani_opt( 'phone2' ) );
$soc  = ani_socials();
?>
</div></main>
<?php if ( $tel1 ) : ?>
<div class="bar"><a href="tel:<?php echo esc_attr( $tel1 ); ?>"><?php esc_html_e( 'Ara', 'ani-apart' ); ?></a><a href="<?php echo esc_url( ani_rooms_url() ); ?>"><?php esc_html_e( 'Odalar', 'ani-apart' ); ?></a></div>
<?php endif; ?>
<footer><div class="w fg">
	<div>
		<div class="logo"><?php echo esc_html( $logo ); ?></div>
		<?php if ( ani_opt( 'footer_text' ) ) : ?><p class="mu" style="margin-top:12px;max-width:340px"><?php echo esc_html( ani_opt( 'footer_text' ) ); ?></p><?php endif; ?>
		<?php if ( $soc ) : ?><p style="margin-top:18px"><?php
			$out = array();
			foreach ( $soc as $label => $url ) { $out[] = '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>'; }
			echo implode( ' · ', $out ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above
		?></p><?php endif; ?>
	</div>
	<?php
	$extra = '';
	if ( ani_opt( 'footer_extra_label' ) && ani_opt( 'footer_extra_url' ) ) {
		$extra = str_replace( '%', '%%', '<li><a href="' . esc_url( ani_opt( 'footer_extra_url' ) ) . '" target="_blank" rel="noopener">' . esc_html( ani_opt( 'footer_extra_label' ) ) . '</a></li>' );
	}
	wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'items_wrap' => '<ul>%3$s' . $extra . '</ul>', 'fallback_cb' => false, 'depth' => 1 ) );
	?>
	<ul class="mu">
		<?php if ( ani_opt( 'phone1' ) ) : ?><li><a href="tel:<?php echo esc_attr( $tel1 ); ?>"><?php echo esc_html( ani_opt( 'phone1' ) ); ?></a></li><?php endif; ?>
		<?php if ( ani_opt( 'phone2' ) ) : ?><li><a href="tel:<?php echo esc_attr( $tel2 ); ?>"><?php echo esc_html( ani_opt( 'phone2' ) ); ?></a></li><?php endif; ?>
		<?php if ( ani_opt( 'email' ) ) : ?><li><a href="mailto:<?php echo esc_attr( antispambot( ani_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( ani_opt( 'email' ) ) ); ?></a></li><?php endif; ?>
		<?php if ( ani_opt( 'address' ) ) : ?><li><?php echo esc_html( ani_opt( 'address' ) ); ?></li><?php endif; ?>
	</ul>
</div>
<div class="w mu" style="margin-top:40px;font-size:.8rem"><?php echo esc_html( ani_opt( 'footer_copyright' ) ); ?></div></footer>
<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Fotoğraf', 'ani-apart' ); ?>">
	<button id="lx" type="button" style="top:0;right:0" aria-label="<?php esc_attr_e( 'Kapat', 'ani-apart' ); ?>">×</button>
	<button id="lp" type="button" style="left:0" aria-label="<?php esc_attr_e( 'Önceki', 'ani-apart' ); ?>">‹</button>
	<img id="li" alt="">
	<button id="ln" type="button" style="right:0" aria-label="<?php esc_attr_e( 'Sonraki', 'ani-apart' ); ?>">›</button>
</div>
<?php wp_footer(); ?>
</body></html>
