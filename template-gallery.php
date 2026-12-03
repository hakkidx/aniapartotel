<?php
/* Template Name: Galeri (Gallery) */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$terms  = get_terms( array( 'taxonomy' => 'ani_photo_cat', 'hide_empty' => true, 'orderby' => 'term_id' ) );
$photos = new WP_Query( array( 'post_type' => 'ani_photo', 'posts_per_page' => -1, 'no_found_rows' => true, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
while ( have_posts() ) : the_post(); ?>
<section class="pg sec"><div class="w">
	<?php echo ani_eyebrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?><h1><?php the_title(); ?></h1>
	<?php if ( trim( get_the_content() ) ) : ?><div class="entry"><?php the_content(); ?></div><?php endif; ?>
	<?php if ( ! is_wp_error( $terms ) && count( $terms ) > 1 ) : ?>
	<div class="fl" id="fl"><button type="button" class="on" data-k="all">Tümü</button>
		<?php foreach ( $terms as $t ) : ?><button type="button" data-k="<?php echo esc_attr( $t->slug ); ?>"><?php echo esc_html( $t->name ); ?></button><?php endforeach; ?>
	</div>
	<?php else : ?><div style="height:30px"></div><?php endif; ?>
	<div class="mas" id="gm">
		<?php if ( $photos->have_posts() ) : while ( $photos->have_posts() ) : $photos->the_post();
			$tid = get_post_thumbnail_id();
			if ( ! $tid ) { continue; }
			$ts  = get_the_terms( get_the_ID(), 'ani_photo_cat' );
			$k   = ( $ts && ! is_wp_error( $ts ) ) ? $ts[0]->slug : '';
			$cap = get_post_meta( get_the_ID(), '_ani_caption', true );
			echo ani_img( $tid, 'medium_large', 'gi', array( 'data-k' => $k, 'data-cap' => $cap, 'data-full' => wp_get_attachment_image_url( $tid, 'large' ) ), $cap ? $cap : get_the_title() ); // phpcs:ignore WordPress.Security.EscapeOutput
		endwhile; wp_reset_postdata();
		elseif ( current_user_can( 'manage_options' ) ) : ?><p class="mu">Henüz fotoğraf yok. Gallery → Add Photo veya Add Many Photos ile ekleyin.</p><?php endif; ?>
	</div>
</div></section>
<?php endwhile;
get_footer();
