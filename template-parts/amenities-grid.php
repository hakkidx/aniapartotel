<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$rows = ani_lines( ani_opt( 'amenities_list' ) );
if ( ! $rows ) { return; } ?>
<div class="ft rv">
<?php foreach ( $rows as $row ) :
	$p = explode( '|', $row, 2 );
	$icon = count( $p ) > 1 ? trim( $p[0] ) : '';
	$label = count( $p ) > 1 ? trim( $p[1] ) : trim( $p[0] ); ?>
	<div><i aria-hidden="true"><?php echo esc_html( $icon ); ?></i><?php echo esc_html( $label ); ?></div>
<?php endforeach; ?>
</div>
