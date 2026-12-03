<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="pg sec"><div class="w" style="text-align:center;max-width:640px">
	<p class="eye">404</p><h1><?php esc_html_e( 'Sayfa bulunamadı', 'ani-apart' ); ?></h1>
	<p class="mu" style="margin:20px 0 30px"><?php esc_html_e( 'Aradığınız sayfa taşınmış ya da kaldırılmış olabilir.', 'ani-apart' ); ?></p>
	<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ana Sayfa', 'ani-apart' ); ?></a>
</div></section>
<?php get_footer();
