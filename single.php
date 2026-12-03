<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
<section class="pg sec"><div class="w" style="max-width:820px">
	<p class="eye"><?php echo esc_html( get_the_date() ); ?></p>
	<h1><?php the_title(); ?></h1>
	<?php if ( has_post_thumbnail() ) : ?><div style="margin:28px 0"><?php echo ani_img( get_post_thumbnail_id(), 'ani-wide', 'main', array( 'loading' => 'eager' ), get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
	<div class="entry"><?php the_content(); ?></div>
</div></section>
<?php endwhile;
get_footer();
