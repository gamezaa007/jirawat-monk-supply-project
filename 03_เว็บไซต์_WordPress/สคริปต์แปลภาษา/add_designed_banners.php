<?php
/**
 * เพิ่มแบนเนอร์ที่ออกแบบเอง (มีข้อความในภาพแล้ว) เป็นสไลด์แรกของ banner หน้าแรก
 * ไทย: assets/banner_th.jpg  อังกฤษ: assets/banner_en.jpg  (รันซ้ำได้ ไม่สร้างซ้ำ)
 * สไลด์นี้ไม่มีข้อความทับ และไม่มีเงาทับภาพ (ดู "แบนเนอร์ที่ออกแบบเอง" ใน site.css)
 * รัน: php add_designed_banners.php <โฟลเดอร์เว็บ>
 */
$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
kses_remove_filters();
wp_set_current_user( 1 );

$sliders = get_option( 'jirawat_sliders' );
$assets  = WP_PLUGIN_DIR . '/jirawat-site-setup/assets/';
$list    = array(
	'th' => array( 'banner_th.jpg', 'แบนเนอร์ร้านจิรวัสสังฆภัณฑ์ โคราช จำหน่ายผ้าไตรจีวร อัฐบริขาร เครื่องบวช เครื่องกฐิน โต๊ะหมู่ และพระพุทธรูป' ),
	'en' => array( 'banner_en.jpg', 'Chirawat Monk Supply banner: robes, the eight requisites, ordination and Kathina supplies, altar tables and Buddha images' ),
);
foreach ( $list as $l => list( $file, $alt ) ) {
	$slider = (int) ( $sliders[ $l ] ?? 0 );
	if ( ! $slider || ! get_post( $slider ) ) {
		echo "ไม่พบ banner $l\n";
		continue;
	}
	// รูป: นำเข้าครั้งเดียว
	$a = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_jirawat_asset', 'meta_value' => $file, 'numberposts' => 1, 'lang' => '' ) );
	if ( $a ) {
		$att = $a[0]->ID;
	} else {
		$tmp = wp_tempnam( $file );
		copy( $assets . $file, $tmp );
		$att = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $alt );
		if ( is_wp_error( $att ) ) {
			echo $att->get_error_message(), "\n";
			continue;
		}
		update_post_meta( $att, '_jirawat_asset', $file );
		update_post_meta( $att, '_wp_attachment_image_alt', $alt );
	}
	// สไลด์: มีอยู่แล้วก็ข้าม
	$slides = get_posts( array( 'post_type' => 'ml-slide', 'numberposts' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC', 'lang' => '', 'tax_query' => array( array( 'taxonomy' => 'ml-slider', 'field' => 'slug', 'terms' => (string) $slider ) ) ) );
	foreach ( $slides as $s ) {
		if ( (int) get_post_thumbnail_id( $s->ID ) === (int) $att ) {
			echo "มีอยู่แล้ว: $l\n";
			continue 2;
		}
	}
	$maker = new MetaImageSlide();
	$r     = $maker->add_slide( $slider, array( 'id' => $att, 'type' => 'image' ) );
	if ( is_wp_error( $r ) ) {
		echo $r->get_error_message(), "\n";
		continue;
	}
	$sid = $r['slide_id'];
	wp_update_post( array( 'ID' => $sid, 'menu_order' => 0, 'post_excerpt' => '' ) );
	update_post_meta( $sid, 'ml-slider_caption_source', 'override' );
	update_post_meta( $sid, '_wp_attachment_image_alt', $alt );
	foreach ( array( 'title', 'alt', 'caption' ) as $f ) {
		delete_post_meta( $sid, "ml-slider_inherit_image_$f" );
	}
	// เลื่อนสไลด์เดิมไปต่อท้าย
	foreach ( $slides as $i => $s ) {
		wp_update_post( array( 'ID' => $s->ID, 'menu_order' => $i + 1 ) );
	}
	echo "เพิ่มแล้ว: $l slide $sid\n";
}
