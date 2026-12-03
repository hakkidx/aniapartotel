<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$has = has_post_thumbnail(); ?>
<section class="pg sec"><div class="w<?php echo $has ? ' g2' : ''; ?>"<?php echo $has ? '' : ' style="max-width:820px"'; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="rv"><?php echo ani_eyebrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?><h1><?php the_title(); ?></h1><div class="entry" style="margin-top:22px"><?php the_content(); ?></div></div>
	<?php if ( $has ) : ?><div class="rv"><?php echo ani_img( get_post_thumbnail_id(), 'large', 'ph', array(), get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
</div></section>
<?php endwhile;
get_footer();
