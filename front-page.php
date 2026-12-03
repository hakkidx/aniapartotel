<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$hero_id  = (int) ani_opt( 'hero_image' );
$hero_url = $hero_id ? wp_get_attachment_image_url( $hero_id, 'ani-hero' ) : '';
$btn1     = ani_opt( 'hero_btn1_label' );
$btn2     = ani_opt( 'hero_btn2_label' );

// Featured rooms
$featured = new WP_Query( array(
	'post_type' => 'ani_room', 'posts_per_page' => 6, 'no_found_rows' => true,
	'meta_query' => array( array( 'key' => '_ani_home', 'value' => '1' ) ),
	'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
) );
if ( ! $featured->have_posts() ) {
	$featured = new WP_Query( array( 'post_type' => 'ani_room', 'posts_per_page' => 3, 'no_found_rows' => true, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
}
// Gallery preview
$photos = new WP_Query( array( 'post_type' => 'ani_photo', 'posts_per_page' => 6, 'no_found_rows' => true, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
?>
<section class="hero">
	<div class="bgi" id="px"<?php echo $hero_url ? ' style="background-image:url(\'' . esc_url( $hero_url ) . '\')"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>></div>
	<div class="w">
		<?php if ( ani_opt( 'hero_eyebrow' ) ) : ?><p class="eye" style="color:#ddd"><?php echo esc_html( ani_opt( 'hero_eyebrow' ) ); ?></p><?php endif; ?>
		<h1><?php echo nl2br( esc_html( ani_opt( 'hero_title' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
		<?php if ( ani_opt( 'hero_text' ) ) : ?><p><?php echo esc_html( ani_opt( 'hero_text' ) ); ?></p><?php endif; ?>
		<?php if ( $btn1 ) : ?><a class="btn" href="<?php echo esc_url( ani_link( 'hero_btn1_url', ani_rooms_url() ) ); ?>"><?php echo esc_html( $btn1 ); ?></a><?php endif; ?>
		<?php if ( $btn2 ) : ?> <a class="btn o" href="<?php echo esc_url( ani_link( 'hero_btn2_url', ani_contact_url() ) ); ?>"><?php echo esc_html( $btn2 ); ?></a><?php endif; ?>
	</div>
</section>

<section class="sec"><div class="w g2">
	<div class="rv">
		<?php if ( ani_opt( 'intro_eyebrow' ) ) : ?><p class="eye"><?php echo esc_html( ani_opt( 'intro_eyebrow' ) ); ?></p><?php endif; ?>
		<h2><?php echo esc_html( ani_opt( 'intro_title' ) ); ?></h2>
		<p class="mu" style="margin:22px 0"><?php echo esc_html( ani_opt( 'intro_text' ) ); ?></p>
		<?php if ( ani_opt( 'intro_btn_label' ) ) : ?><a class="btn o" href="<?php echo esc_url( ani_link( 'intro_btn_url', ani_page_url_by_template( 'template-about.php' ) ) ); ?>"><?php echo esc_html( ani_opt( 'intro_btn_label' ) ); ?></a><?php endif; ?>
	</div>
	<div class="rv"><?php echo ani_img( ani_opt( 'intro_image' ), 'large', 'ph', array(), 'Anı Apart Otel' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
</div></section>

<section class="sec alt"><div class="w">
	<div class="rv" style="max-width:640px;margin-bottom:44px">
		<?php if ( ani_opt( 'why_eyebrow' ) ) : ?><p class="eye"><?php echo esc_html( ani_opt( 'why_eyebrow' ) ); ?></p><?php endif; ?>
		<h2><?php echo esc_html( ani_opt( 'why_title' ) ); ?></h2>
	</div>
	<div class="g3">
		<?php for ( $n = 1; $n <= 3; $n++ ) : if ( ! ani_opt( "why{$n}_title" ) ) { continue; } ?>
			<div class="rv"><h3><?php echo esc_html( ani_opt( "why{$n}_title" ) ); ?></h3><p class="mu"><?php echo esc_html( ani_opt( "why{$n}_text" ) ); ?></p></div>
		<?php endfor; ?>
	</div>
</div></section>

<section class="sec"><div class="w">
	<div class="rv" style="display:flex;justify-content:space-between;align-items:end;flex-wrap:wrap;gap:16px;margin-bottom:44px">
		<div>
			<?php if ( ani_opt( 'rooms_eyebrow' ) ) : ?><p class="eye"><?php echo esc_html( ani_opt( 'rooms_eyebrow' ) ); ?></p><?php endif; ?>
			<h2><?php echo esc_html( ani_opt( 'rooms_title' ) ); ?></h2>
		</div>
		<?php if ( ani_opt( 'rooms_btn_label' ) ) : ?><a class="btn o" href="<?php echo esc_url( ani_rooms_url() ); ?>"><?php echo esc_html( ani_opt( 'rooms_btn_label' ) ); ?></a><?php endif; ?>
	</div>
	<div class="g3">
		<?php if ( $featured->have_posts() ) : while ( $featured->have_posts() ) : $featured->the_post(); get_template_part( 'template-parts/card', 'room' ); endwhile; wp_reset_postdata();
		elseif ( current_user_can( 'manage_options' ) ) : ?>
			<p class="mu"><?php esc_html_e( 'Henüz oda yok. Yönetim panelinde Rooms → Add Room ile ekleyin veya Tools → Import Original Content ile mevcut odaları içe aktarın.', 'ani-apart' ); ?></p>
		<?php endif; ?>
	</div>
</div></section>

<section class="sec alt"><div class="w g2">
	<div class="rv"><?php echo ani_img( ani_opt( 'beach_image' ), 'large', 'ph', array(), 'Plaj' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	<div class="rv">
		<?php if ( ani_opt( 'beach_eyebrow' ) ) : ?><p class="eye"><?php echo esc_html( ani_opt( 'beach_eyebrow' ) ); ?></p><?php endif; ?>
		<h2><?php echo esc_html( ani_opt( 'beach_title' ) ); ?></h2>
		<p class="mu" style="margin:22px 0"><?php echo esc_html( ani_opt( 'beach_text' ) ); ?></p>
		<?php if ( ani_opt( 'beach_btn_label' ) ) : ?><a class="btn o" href="<?php echo esc_url( ani_page_url_by_template( 'template-beach.php' ) ); ?>"><?php echo esc_html( ani_opt( 'beach_btn_label' ) ); ?></a><?php endif; ?>
	</div>
</div></section>

<section class="sec"><div class="w">
	<div class="rv" style="margin-bottom:40px">
		<?php if ( ani_opt( 'amen_eyebrow' ) ) : ?><p class="eye"><?php echo esc_html( ani_opt( 'amen_eyebrow' ) ); ?></p><?php endif; ?>
		<h2><?php echo esc_html( ani_opt( 'amen_title' ) ); ?></h2>
	</div>
	<?php get_template_part( 'template-parts/amenities-grid' ); ?>
</div></section>

<section class="sec alt"><div class="w g2">
	<div class="rv">
		<?php if ( ani_opt( 'loc_eyebrow' ) ) : ?><p class="eye"><?php echo esc_html( ani_opt( 'loc_eyebrow' ) ); ?></p><?php endif; ?>
		<h2><?php echo esc_html( ani_opt( 'loc_title' ) ); ?></h2>
		<p class="mu" style="margin:22px 0"><?php echo esc_html( ani_opt( 'loc_text' ) ); ?></p>
		<?php if ( ani_opt( 'loc_btn_label' ) ) : ?><a class="btn o" href="<?php echo esc_url( ani_page_url_by_template( 'template-location.php' ) ); ?>"><?php echo esc_html( ani_opt( 'loc_btn_label' ) ); ?></a><?php endif; ?>
	</div>
	<div class="rv"><?php get_template_part( 'template-parts/map' ); ?></div>
</div></section>

<?php if ( $photos->have_posts() ) : ?>
<section class="sec"><div class="w">
	<div class="rv" style="display:flex;justify-content:space-between;align-items:end;margin-bottom:36px;flex-wrap:wrap;gap:16px">
		<h2><?php echo esc_html( ani_opt( 'gal_title' ) ); ?></h2>
		<?php if ( ani_opt( 'gal_btn_label' ) ) : ?><a class="btn o" href="<?php echo esc_url( ani_page_url_by_template( 'template-gallery.php' ) ); ?>"><?php echo esc_html( ani_opt( 'gal_btn_label' ) ); ?></a><?php endif; ?>
	</div>
	<div class="mas rv">
		<?php while ( $photos->have_posts() ) : $photos->the_post();
			$tid = get_post_thumbnail_id();
			$cap = get_post_meta( get_the_ID(), '_ani_caption', true );
			echo ani_img( $tid, 'medium_large', 'gi', array( 'data-full' => wp_get_attachment_image_url( $tid, 'large' ), 'data-cap' => $cap ), $cap ? $cap : get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput
		endwhile; wp_reset_postdata(); ?>
	</div>
</div></section>
<?php endif; ?>

<?php ani_cta(); ?>
<?php get_footer();
