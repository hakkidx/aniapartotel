<?php
/* Template Name: İletişim (Contact) */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$t1 = ani_tel( ani_opt( 'phone1' ) ); $t2 = ani_tel( ani_opt( 'phone2' ) );
	$wa = preg_replace( '/\D+/', '', ani_tel( ani_opt( 'whatsapp' ) ) );
	$em = antispambot( ani_opt( 'email' ) );
	$bank = ani_lines( ani_opt( 'bank_info' ) ); ?>
<section class="pg sec"><div class="w g2">
	<div class="rv"><?php echo ani_eyebrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?><h1><?php the_title(); ?></h1>
		<?php if ( trim( get_the_content() ) ) : ?><div class="entry" style="margin-top:22px"><?php the_content(); ?></div><?php endif; ?>
		<div class="sp" style="grid-template-columns:1fr">
			<?php if ( $t1 || $t2 ) : ?><div><b>Telefon</b>
				<?php if ( $t1 ) : ?><a href="tel:<?php echo esc_attr( $t1 ); ?>"><?php echo esc_html( ani_opt( 'phone1' ) ); ?></a><?php endif; ?>
				<?php if ( $t1 && $t2 ) : ?> · <?php endif; ?>
				<?php if ( $t2 ) : ?><a href="tel:<?php echo esc_attr( $t2 ); ?>"><?php echo esc_html( ani_opt( 'phone2' ) ); ?></a><?php endif; ?>
			</div><?php endif; ?>
			<?php if ( $wa ) : ?><div><b>WhatsApp</b><a href="https://wa.me/<?php echo esc_attr( $wa ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ani_opt( 'whatsapp' ) ); ?></a></div><?php endif; ?>
			<?php if ( $em ) : ?><div><b>E-posta</b><a href="mailto:<?php echo esc_attr( $em ); ?>"><?php echo esc_html( $em ); ?></a></div><?php endif; ?>
			<?php if ( ani_opt( 'address' ) ) : ?><div><b>Adres</b><?php echo esc_html( ani_opt( 'address' ) ); ?></div><?php endif; ?>
			<?php if ( $bank ) : ?><div><b>Rezervasyon Hesabı</b><?php echo implode( '<br>', array_map( 'esc_html', $bank ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
		</div>
		<?php if ( $t1 ) : ?><a class="btn" href="tel:<?php echo esc_attr( $t1 ); ?>">Hemen Ara</a><?php endif; ?>
		<?php if ( $em ) : ?> <a class="btn o" href="mailto:<?php echo esc_attr( $em ); ?>">E-posta Gönder</a><?php endif; ?>
	</div>
	<div class="rv"><?php get_template_part( 'template-parts/map', null, array( 'height' => 520 ) ); ?></div>
</div></section>
<?php endwhile;
get_footer();
