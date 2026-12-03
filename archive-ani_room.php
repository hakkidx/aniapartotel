<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$std = ani_lines( ani_opt( 'std_amenities' ) );
$intro = str_replace( '{amenities}', implode( ', ', $std ), ani_opt( 'rooms_intro' ) );
?>
<section class="pg sec"><div class="w">
	<p class="eye"><?php echo esc_html( ani_opt( 'rooms_eyebrow' ) ? ani_opt( 'rooms_eyebrow' ) : 'Odalarımız' ); ?></p>
	<h1>Odalar &amp; Daireler</h1>
	<?php if ( $intro ) : ?><p class="mu" style="max-width:640px;margin:20px 0 40px"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
	<div class="g3">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/card', 'room' ); endwhile;
		else : ?><p class="mu"><?php esc_html_e( 'Henüz oda eklenmedi.', 'ani-apart' ); ?></p><?php endif; ?>
	</div>
</div></section>
<?php ani_cta(); ?>
<?php get_footer();
