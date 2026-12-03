<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$src = ani_opt( 'map_embed' );
if ( ! $src ) { return; }
$h = isset( $args['height'] ) ? absint( $args['height'] ) : 380; ?>
<iframe src="<?php echo esc_url( $src ); ?>" title="<?php esc_attr_e( 'Harita', 'ani-apart' ); ?>" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" style="height:<?php echo (int) $h; ?>px"></iframe>
