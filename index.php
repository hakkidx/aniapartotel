<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="pg sec"><div class="w">
	<h1><?php echo is_home() && ! is_front_page() ? esc_html( single_post_title( '', false ) ) : esc_html__( 'Haberler', 'ani-apart' ); ?></h1>
	<div class="g3" style="margin-top:40px">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content' ); endwhile;
		else : ?><p class="mu"><?php esc_html_e( 'Burada henüz içerik yok.', 'ani-apart' ); ?></p><?php endif; ?>
	</div>
	<div class="entry" style="margin-top:40px"><?php the_posts_pagination(); ?></div>
</div></section>
<?php get_footer();
