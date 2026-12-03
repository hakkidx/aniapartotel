<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$id  = get_the_ID();
$cap = (int) get_post_meta( $id, '_ani_capacity', true );
$typ = get_post_meta( $id, '_ani_type', true ); ?>
<a class="card rv" href="<?php the_permalink(); ?>">
	<div class="im"><?php echo ani_img( get_post_thumbnail_id( $id ), 'ani-card', '', array(), get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<div class="b">
		<?php if ( $typ ) : ?><span class="tag"><?php echo esc_html( $typ ); ?></span><?php endif; ?>
		<h3><?php the_title(); ?></h3>
		<div class="cap"><span><?php echo $cap ? esc_html( $cap . ' kişilik' ) : ''; ?></span><span><?php esc_html_e( 'Detaylar →', 'ani-apart' ); ?></span></div>
	</div>
</a>
