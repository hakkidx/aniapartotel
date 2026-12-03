<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$id  = get_the_ID();
	$gal = ani_ids( get_post_meta( $id, '_ani_gallery', true ) );
	if ( ! $gal && has_post_thumbnail() ) { $gal = array( get_post_thumbnail_id() ); }
	$cap = (int) get_post_meta( $id, '_ani_capacity', true );
	$typ = get_post_meta( $id, '_ani_type', true );
	$flr = get_post_meta( $id, '_ani_floor', true );
	$vw  = get_post_meta( $id, '_ani_view', true );
	$am  = array_merge( ani_lines( ani_opt( 'std_amenities' ) ), ani_lines( get_post_meta( $id, '_ani_extras', true ) ) );
	$tel = ani_tel( ani_opt( 'phone1' ) );
?>
<section class="pg sec"><div class="w">
	<a class="mu" href="<?php echo esc_url( ani_rooms_url() ); ?>">← Tüm odalar</a>
	<div class="g2" style="align-items:start;margin-top:26px">
		<div>
			<?php if ( $gal ) : ?>
				<?php echo ani_img( $gal[0], 'ani-wide', 'main', array( 'id' => 'mi', 'loading' => 'eager', 'data-full' => wp_get_attachment_image_url( $gal[0], 'large' ) ), get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php if ( count( $gal ) > 1 ) : ?>
				<div class="th">
					<?php foreach ( $gal as $i => $gid ) { echo ani_img( $gid, 'thumbnail', $i ? '' : 'on', array( 'data-full' => wp_get_attachment_image_url( $gid, 'large' ) ), get_the_title() ); } // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<div>
			<?php if ( $typ ) : ?><span class="tag"><?php echo esc_html( $typ ); ?></span><?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<div class="chips">
				<?php if ( $cap ) : ?><span><?php echo esc_html( $cap . ' kişilik' ); ?></span><?php endif; ?>
				<?php if ( $flr ) : ?><span><?php echo esc_html( $flr ); ?></span><?php endif; ?>
				<?php if ( $vw ) : ?><span><?php echo esc_html( $vw ); ?></span><?php endif; ?>
			</div>
			<div class="entry room-desc"><?php the_content(); ?></div>
			<?php if ( $am ) : ?>
			<h2 style="font-size:1.6rem;margin:26px 0 10px">Olanaklar</h2>
			<div class="chips"><?php foreach ( $am as $a ) { echo '<span>' . esc_html( $a ) . '</span>'; } // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
			<p style="margin-top:28px">
				<?php if ( $tel ) : ?><a class="btn" href="tel:<?php echo esc_attr( $tel ); ?>">Rezervasyon için Ara</a><?php endif; ?>
				<a class="btn o" href="<?php echo esc_url( ani_contact_url() ); ?>">İletişim</a>
			</p>
		</div>
	</div>
</div></section>
<?php endwhile;
get_footer();
