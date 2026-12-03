<?php
/**
 * On theme activation: create the standard pages and menus (only if missing).
 * Pages and menus are normal WordPress content and stay editable under Pages / Appearance → Menus.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ani_default_pages() {
	return array(
		'about'    => array( 'hakkimizda', 'İşte Ocaklar’daki Eviniz', 'template-about.php', 'Hakkımızda',
			"<p>Erdek’in gözde turizm merkezi Ocaklar’da denize sıfır konumda olan otelimiz, 1996 – 2017 yılları arasında Çınar Apart Otel B (Ahmet YAŞAR – Gözde YAŞAR ÇİL) olarak hizmet vermiştir. Sizlerden aldığımız memnuniyet ve güçle, kaliteden ödün vermeden, “önce insan” diyerek, hijyenin önemini ilke kıldık.</p>\n<p>Bizi tercih eden değerli misafirlerimize “huzurlu mutlu bir tatil” anlayışıyla yaklaşıyoruz. 2017 yılından itibaren Anı Apart Otel ismini alarak, aynı güler yüz, temizlik ve kalitede, aile işletmesi olarak hizmetimize devam ediyoruz.</p>\n<p>Anı Apart Otel; deniz veya Kapıdağ manzaralı 4 kişilik tek odalara, 5 kişinin kalabileceği 1+1 odalara ve 8 kişinin kalabileceği süit dairelere sahiptir.</p>" ),
		'beach'    => array( 'plaj-olanaklar', 'Denize sıfır konum', 'template-beach.php', 'Plaj ve Deniz',
			"<p>Denize sıfır otelimizde, her odaya ait ücretsiz kumsalda şezlong ve şemsiye bulunmaktadır. Her sabah günün çok erken saatlerinde plajda kumlar temizlenerek misafirlerimizin kullanımına sunulur. Anı Apart Otel’in denizi sığ ve kumdur, bu sebeple çocuklar için güvenlidir. Su sıcaklığı da Ege Bölgesindeki gibi soğuk değildir.</p>\n<p>Ayrıca otelimize ait kablosuz internetten plajımızda da yararlanabilirsiniz.</p>" ),
		'gallery'  => array( 'galeri', 'Anılarınız için', 'template-gallery.php', 'Galeri', '' ),
		'location' => array( 'konum', 'Ocaklar’a nasıl gelirsiniz?', 'template-location.php', 'Ulaşım & Konum',
			"<p>İstanbul Yenikapı’dan Hızlı Feribotla 2 saatte Bandırma’ya gelebilirsiniz. Bandırma–Erdek Karayolu 22 km uzaklıkta olup Erdek’e 18–20 dakikada ulaşabilirsiniz. Erdek’ten yaklaşık 9 km kamplar istikametine giderken Ocaklar yol ayrımından 10 dk gibi bir sürede Ocaklar’a gelebilirsiniz. İstanbul’dan gelirken Hızlı Feribotla aracınızı da getirme imkânı bulabilirsiniz. Bursa, Çanakkale ve Ankara’dan düzenli otobüs seferleriyle ulaşabilirsiniz. Erdek’ten Ocaklar dolmuşları yaz–kış düzenli tarifelerle çalışmaktadır.</p>" ),
		'contact'  => array( 'iletisim', 'Rezervasyon & Bilgi', 'template-contact.php', 'İletişim', '' ),
	);
}

function ani_find_page_by_template( $tpl ) {
	$p = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => $tpl, 'number' => 1, 'post_status' => array( 'publish', 'draft', 'private' ) ) );
	return $p ? $p[0]->ID : 0;
}

add_action( 'after_switch_theme', function () {
	$ids = array();
	foreach ( ani_default_pages() as $k => $d ) {
		$id = ani_find_page_by_template( $d[2] );
		if ( ! $id ) {
			$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $d[0], 'post_title' => $d[1], 'post_excerpt' => $d[3], 'post_content' => $d[4], 'page_template' => $d[2] ) );
		}
		$ids[ $k ] = (int) $id;
	}
	// Homepage
	$home = (int) get_option( 'page_on_front' );
	if ( 'page' !== get_option( 'show_on_front' ) || ! $home ) {
		$home = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'ana-sayfa', 'post_title' => 'Ana Sayfa' ) );
		if ( $home && ! is_wp_error( $home ) ) { update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', $home ); }
	}
	$locs = get_theme_mod( 'nav_menu_locations', array() );
	$page = function ( $id, $title ) { return array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $id, 'menu-item-title' => $title, 'menu-item-status' => 'publish' ); };
	$rooms = array( 'menu-item-type' => 'post_type_archive', 'menu-item-object' => 'ani_room', 'menu-item-title' => 'Odalarımız', 'menu-item-status' => 'publish' );
	if ( empty( $locs['primary'] ) ) {
		$m = wp_create_nav_menu( 'Ana menü' );
		if ( ! is_wp_error( $m ) ) {
			if ( $home ) { wp_update_nav_menu_item( $m, 0, $page( $home, 'Ana Sayfa' ) ); }
			wp_update_nav_menu_item( $m, 0, $page( $ids['about'], 'Hakkımızda' ) );
			wp_update_nav_menu_item( $m, 0, $rooms );
			wp_update_nav_menu_item( $m, 0, $page( $ids['beach'], 'Plaj & Olanaklar' ) );
			wp_update_nav_menu_item( $m, 0, $page( $ids['gallery'], 'Galeri' ) );
			wp_update_nav_menu_item( $m, 0, $page( $ids['location'], 'Konum' ) );
			wp_update_nav_menu_item( $m, 0, $page( $ids['contact'], 'İletişim' ) );
			$locs['primary'] = $m;
		}
	}
	if ( empty( $locs['footer'] ) ) {
		$f = wp_create_nav_menu( 'Alt menü' );
		if ( ! is_wp_error( $f ) ) {
			wp_update_nav_menu_item( $f, 0, $rooms );
			wp_update_nav_menu_item( $f, 0, $page( $ids['beach'], 'Plaj & Olanaklar' ) );
			wp_update_nav_menu_item( $f, 0, $page( $ids['gallery'], 'Galeri' ) );
			wp_update_nav_menu_item( $f, 0, $page( $ids['location'], 'Ulaşım & Konum' ) );
			$locs['footer'] = $f;
		}
	}
	set_theme_mod( 'nav_menu_locations', $locs );
	flush_rewrite_rules();
} );
