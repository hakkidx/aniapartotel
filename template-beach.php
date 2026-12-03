<?php
/* Template Name: Plaj & Olanaklar (Beach & Facilities) */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$has = has_post_thumbnail(); ?>
<section class="pg sec"><div class="w<?php echo $has ? ' g2' : ''; ?>"<?php echo $has ? '' : ' style="max-width:820px"'; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="rv"><?php echo ani_eyebrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?><h1><?php the_title(); ?></h1><div class="entry" style="margin-top:22px"><?php the_content(); ?></div></div>
	<?php if ( $has ) : ?><div class="rv"><?php echo ani_img( get_post_thumbnail_id(), 'large', 'ph', array(), get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
</div></section>
<section class="sec alt"><div class="w">
	<h2 class="rv" style="margin-bottom:36px"><?php echo esc_html( ani_opt( 'amen_eyebrow' ) ? ani_opt( 'amen_eyebrow' ) : 'Olanaklar' ); ?></h2>
	<?php get_template_part( 'template-parts/amenities-grid' ); ?>
	<?php if ( ani_opt( 'amenities_note' ) ) : ?><p class="mu" style="margin-top:26px"><?php echo esc_html( ani_opt( 'amenities_note' ) ); ?></p><?php endif; ?>
</div></section>
<?php endwhile;
ani_cta();
get_footer();
