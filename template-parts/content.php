<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<a class="card rv" href="<?php the_permalink(); ?>">
	<?php if ( has_post_thumbnail() ) : ?><div class="im"><?php echo ani_img( get_post_thumbnail_id(), 'ani-card', '', array(), get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
	<div class="b"><span class="tag"><?php echo esc_html( get_the_date() ); ?></span><h3><?php the_title(); ?></h3><p class="mu"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p></div>
</a>
