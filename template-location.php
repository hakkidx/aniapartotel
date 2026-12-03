<?php
/* Template Name: Ulaşım & Konum (Location) */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$dir = ani_opt( 'directions_url' ); ?>
<section class="pg sec"><div class="w g2">
	<div class="rv"><?php echo ani_eyebrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?><h1><?php the_title(); ?></h1>
		<div class="entry" style="margin-top:22px"><?php the_content(); ?></div>
		<?php if ( $dir ) : ?><p style="margin-top:24px"><a class="btn" href="<?php echo esc_url( $dir ); ?>" target="_blank" rel="noopener">Yol Tarifi Al</a></p><?php endif; ?>
	</div>
	<div class="rv"><?php get_template_part( 'template-parts/map' ); ?></div>
</div></section>
<?php $acts = ani_lines( ani_opt( 'activities' ) ); if ( $acts ) : ?>
<section class="sec alt"><div class="w">
	<h2 class="rv" style="margin-bottom:30px"><?php echo esc_html( ani_opt( 'activities_title' ) ); ?></h2>
	<div class="g3"><?php foreach ( $acts as $a ) : ?><div class="rv card" style="padding:26px"><p class="mu"><?php echo esc_html( $a ); ?></p></div><?php endforeach; ?></div>
</div></section>
<?php endif;
endwhile;
ani_cta();
get_footer();
