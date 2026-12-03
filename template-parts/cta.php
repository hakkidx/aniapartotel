<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$tel = ani_tel( ani_opt( 'phone1' ) ); ?>
<section class="sec"><div class="w rv" style="text-align:center">
	<?php if ( ani_opt( 'cta_eyebrow' ) ) : ?><p class="eye"><?php echo esc_html( ani_opt( 'cta_eyebrow' ) ); ?></p><?php endif; ?>
	<h2><?php echo esc_html( ani_opt( 'cta_title' ) ); ?></h2>
	<?php if ( ani_opt( 'cta_text' ) ) : ?><p class="mu" style="margin:18px auto 30px;max-width:520px"><?php echo esc_html( ani_opt( 'cta_text' ) ); ?></p><?php endif; ?>
	<?php if ( $tel ) : ?><a class="btn" href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( ani_opt( 'phone1' ) ); ?></a><?php endif; ?>
	<?php if ( ani_opt( 'cta_btn2_label' ) ) : ?> <a class="btn o" href="<?php echo esc_url( ani_contact_url() ); ?>"><?php echo esc_html( ani_opt( 'cta_btn2_label' ) ); ?></a><?php endif; ?>
</div></section>
