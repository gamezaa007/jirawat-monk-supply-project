<?php
/**
 * ใส่รูปสินค้าจากโฟลเดอร์ 09_รูปสินค้า_ต้นฉบับ (แปลงเป็น assets/products/shop-XX.jpg แล้ว) ให้สินค้าที่ชื่อตรงกัน
 * รูปเดิมของสินค้านั้นถูกแทนด้วยรูปใหม่ (ไฟล์รูปเดิมยังอยู่ในคลังสื่อ) / รันซ้ำได้ ไม่อัปโหลดซ้ำ
 * รัน: php add_product_photos.php <โฟลเดอร์เว็บ>   (รันหลัง add_products_2.php)
 */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
kses_remove_filters();
wp_set_current_user( 1 );

// ชื่อสินค้า => ไฟล์รูป
$map = array(
	'ชุดสังฆทานชุดกลาง ของใช้และอาสนะ' => 'shop-01',
	'ชุดสังฆทานตักบาตร' => 'shop-02',
	'ชุดสังฆทานถุงทอง' => 'shop-03',
	'ชุดสังฆทานพร้อมอาสนะ' => 'shop-04',
	'ชุดสังฆทานยาสามัญ ขนาดกลาง' => 'shop-05',
	'ชุดสังฆทานสำเร็จรูป ชุดเล็ก' => 'shop-06',
	'ชุดสังฆทานเครื่องใช้ กล่องทอง' => 'shop-07',
	'ชุดเครื่องบวช ชุดมาตรฐาน' => 'shop-08',
	'ชุดเครื่องบวช ชุดใหญ่ งานประณีต' => 'shop-09',
	'ชุดไทยธรรมถวายพระ' => 'shop-10',
	'ดอกไม้ธูปเทียน ดอกไม้ผ้า' => 'shop-11',
	'ถังน้ำคูลเลอร์' => 'shop-12',
	'ถุงย่าม' => 'shop-13',
	'ธงกฐิน' => 'shop-14',
	'ผ้ากลางสงฆ์ (ผ้าอาบน้ำ)' => 'shop-15',
	'ผ้าอาบน้ำฝน' => 'shop-16',
	'ผ้าไตรครอง (กฐิน) ไตรเต็ม' => 'shop-17',
	'ผ้าไตรครองหรือไตรจีวร ซื้อแยกชิ้น' => 'shop-18',
	'ผ้าไตรหรือสบง สำหรับพระอันดับและเณร' => 'shop-19',
	'ผ้าไตรองค์คู่สวด ไตรเต็ม ไตรแบ่ง' => 'shop-20',
	'ยาตำราหลวง สีย้อมผ้า' => 'shop-21',
	'ร่ม' => 'shop-22',
	'เพดานกฐิน' => 'shop-23',
	'โต๊ะหมู่บูชา หมู่ 7 หน้า 8 แกะลายพิกุล' => 'shop-24',
	'โต๊ะหมู่บูชาไม้สักแท้ สีสักน้ำผึ้ง' => 'shop-25',
	'ไตรครอง 7 ชิ้น ผ้ามัสลินหรือฝ้ายแท้' => 'shop-26',
	'ไตรครอง ไตรเต็ม 7 ชิ้น ผ้าโทเร' => 'shop-27',
	'ไตรอาศัย 3 ชิ้น ผ้าโทเร' => 'shop-28',
);
$assets = WP_PLUGIN_DIR . '/jirawat-site-setup/assets/products/';
$done   = 0;
foreach ( $map as $title => $img ) {
	$p = get_posts( array( 'post_type' => 'jw_product', 'title' => $title, 'post_status' => 'publish', 'numberposts' => 1, 'lang' => '' ) );
	if ( ! $p ) {
		echo "ไม่พบสินค้า: $title\n";
		continue;
	}
	$a = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_jirawat_asset', 'meta_value' => "$img.jpg", 'numberposts' => 1, 'lang' => '' ) );
	if ( $a ) {
		$att = $a[0]->ID;
	} else {
		$tmp = wp_tempnam( $img );
		copy( $assets . "$img.jpg", $tmp );
		$att = media_handle_sideload( array( 'name' => "product-$img.jpg", 'tmp_name' => $tmp ), 0, $title );
		if ( is_wp_error( $att ) ) {
			echo "$img: " . $att->get_error_message() . "\n";
			continue;
		}
		update_post_meta( $att, '_jirawat_asset', "$img.jpg" );
		update_post_meta( $att, '_wp_attachment_image_alt', $title );
	}
	if ( (int) get_post_thumbnail_id( $p[0] ) !== (int) $att ) {
		set_post_thumbnail( $p[0]->ID, $att );
		++$done;
	}
}
echo "ใส่รูปแล้ว $done รายการ\n";
