<?php
/* Template Name: Hakkımızda (About) */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$has = has_post_thumbnail(); ?>
<section class="pg sec"><div class="w<?php echo $has ? ' g2' : ''; ?>"<?php echo $has ? '' : ' style="max-width:820px"'; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="rv"><?php echo ani_eyebrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?><h1><?php the_title(); ?></h1><div class="entry" style="margin-top:22px"><?php the_content(); ?></div></div>
	<?php if ( $has ) : ?><div class="rv"><?php echo ani_img( get_post_thumbnail_id(), 'large', 'ph', array(), get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
</div></section>
<?php if ( ani_opt( 'hygiene_text' ) ) : ?>
<section class="sec alt"><div class="w rv" style="max-width:760px">
	<?php if ( ani_opt( 'hygiene_title' ) ) : ?><h2><?php echo esc_html( ani_opt( 'hygiene_title' ) ); ?></h2><?php endif; ?>
	<p class="mu" style="margin-top:20px"><?php echo esc_html( ani_opt( 'hygiene_text' ) ); ?></p>
</div></section>
<?php endif;
endwhile;
ani_cta();
get_footer();
