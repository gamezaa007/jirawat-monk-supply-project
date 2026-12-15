<?php
/**
 * เพิ่มสินค้า 32 รายการ 6 หมวด (จาก รายการสินค้า_แยกประเภท.xlsx) + รถเข็น + LINE ของร้าน ทั้งไทยและอังกฤษ
 * รัน: php add_shop.php <โฟลเดอร์เว็บ jirawat>   (รันหลัง build_course_requirements.php / รันซ้ำได้ ส่วนที่มีแล้วถูกข้าม)
 */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
kses_remove_filters(); // ถ้าไม่ปิด WordPress จะตัดไอคอน SVG และแผนที่ออกจากหน้า
wp_set_current_user( 1 );

function stop( $m ) {
	echo "หยุด: $m\n";
	exit( 1 );
}
function save_post_content( $id, $c, $what ) {
	$r = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $c ) ), true );
	if ( is_wp_error( $r ) ) {
		stop( $what . ': ' . $r->get_error_message() );
	}
	echo "บันทึก $what\n";
}

/* ---------- 1) สินค้า: รูป | ชื่อไทย | ชื่ออังกฤษ | ราคา ---------- */
$data = array(
	'robes'    => array( 'ผ้าไตรและผ้านุ่งห่มพระ', 'Robes and Cloths', array(
		'trai-krong|ผ้าไตรครอง (กฐิน) ไตรเต็ม|Full triple robe set for Kathina|1300 1400 1899 4200 5300',
		'|ผ้าไตรองค์คู่สวด ไตรเต็ม ไตรแบ่ง|Robe set for the chanting pair, full or partial|780',
		'sabong|ผ้าไตรหรือสบง สำหรับพระอันดับและเณร|Robe or under-robe for attending monks and novices|150 599',
		'ab-nam|ผ้ากลางสงฆ์ (ผ้าอาบน้ำ)|Bathing cloth for monks|70',
	) ),
	'requisites' => array( 'บริขารและของใช้ส่วนตัวพระ', 'Requisites and Personal Items', array(
		'bowl|บาตรครบชุด|Alms bowl, complete set|599 1650',
		'bowl-kit|เครื่องในบาตร (หม้อกรองน้ำ เข็ม ด้าย มีดโกน)|Alms bowl kit (water strainer, needle, thread, razor)|',
		'|ถุงย่าม|Monk\'s shoulder bag|130 299 699',
		'|ร่ม|Umbrella|130',
		'sandals|รองเท้า|Sandals|79 129',
		'sapathon|สัปทน|Ceremonial parasol|1699',
		'|ยาตำราหลวง สีย้อมผ้า|Traditional household medicine, robe dye|',
	) ),
	'bedding'  => array( 'เครื่องนอนและผ้าเช็ดตัว', 'Bedding and Towels', array(
		'mat|เสื่อ ที่นอนพระ อาสนะ|Mat, monk\'s mattress, sitting cloth|550',
		'pillow|หมอนหนุน|Pillow|990',
		'mosquito-net|มุ้ง|Mosquito net|',
		'blanket|ผ้าห่มนอน|Blanket|490',
		'towel|ผ้าเช็ดตัว ผ้าเช็ดหน้า|Bath towel, face towel|180',
	) ),
	'kathin'   => array( 'เครื่องกฐินและเครื่องพิธี', 'Kathina and Ceremony Items', array(
		'talapat|ตาลปัตร ขาตั้งตาลปัตร|Ceremonial fan, fan stand|150 499 1399',
		'|เพดานกฐิน|Kathina canopy|700 900 1300',
		'|ธงกฐิน|Kathina flags|500 650',
		'buddha-cloth|ผ้าห่มพระประธาน ผ้าห่มต้นโพธิ์|Cloth for the main Buddha image or Bodhi tree|',
		'khrop-trai|ครอบไตร พานแว่นฟ้า|Robe cover with tiered pedestal tray|899 1399 1600 1700 1800 2200',
		'phan|พานแว่นฟ้า|Tiered pedestal tray|599',
		'thaiyatham|ชุดไทยธรรมถวายพระ|Offering set for monks|',
		'flags|ธงชาติ ธงธรรมจักร|Thai national flag, Dhamma wheel flag|',
		'flagpole|เสาธง|Flagpole|',
	) ),
	'kitchen'  => array( 'เครื่องครัวและภาชนะ', 'Kitchenware and Containers', array(
		'kettle|กาน้ำ ขันน้ำ กระโถน|Kettle, water bowl, spittoon|',
		'plates|จานข้าว ช้อนส้อม ผ้าห่อช้อน|Plates, cutlery, cutlery wrap|',
		'pinto|ปิ่นโต ชุดสำรับ ป้านน้ำชา|Tiffin carrier, meal set, teapot|',
		'bucket|ถังตักน้ำ ไฟฉาย|Water bucket, flashlight|',
		'|ถังน้ำคูลเลอร์|Insulated water cooler|',
	) ),
	'tools'    => array( 'เครื่องมือและอุปกรณ์ทั่วไป', 'Tools and General Supplies', array(
		'clothesline|สายระเดียง|Clothesline|',
		'broom|ไม้กราด ไม้กวาด|Yard broom, house broom|',
		'tools|เครื่องมือโยธา (เลื่อย ขวาน เสียม ค้อน สิ่ว กบ)|Hand tools (saw, axe, spade, hammer, chisel, plane)|',
	) ),
);
$n = 0;
foreach ( $data as $slug => $cat ) {
	$term = get_term_by( 'slug', $slug, 'jw_product_cat' );
	if ( ! $term ) {
		$r = wp_insert_term( $cat[0], 'jw_product_cat', array( 'slug' => $slug ) );
		if ( is_wp_error( $r ) ) {
			stop( $r->get_error_message() );
		}
		$tid = $r['term_id'];
		update_term_meta( $tid, '_jw_en', $cat[1] );
	} else {
		$tid = $term->term_id;
	}
	foreach ( $cat[2] as $i => $row ) {
		list( $img, $th, $en, $price ) = explode( '|', $row );
		$key = $slug . '-' . ( $i + 1 );
		if ( get_posts( array( 'post_type' => 'jw_product', 'post_status' => 'any', 'meta_key' => '_jw_key', 'meta_value' => $key, 'lang' => '' ) ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'jw_product', 'post_status' => 'publish', 'post_author' => 1, 'post_title' => $th, 'menu_order' => $i + 1, 'meta_input' => array( '_jw_key' => $key, '_jw_en' => $en, '_jw_prices' => $price ) ), true );
		if ( is_wp_error( $id ) ) {
			stop( $id->get_error_message() );
		}
		wp_set_object_terms( $id, array( $tid ), 'jw_product_cat' );
		if ( $img ) {
			$tmp = wp_tempnam( $img );
			copy( JIRAWAT_DIR . "assets/products/$img.jpg", $tmp );
			$att = media_handle_sideload( array( 'name' => "product-$img.jpg", 'tmp_name' => $tmp ), $id, $th );
			if ( is_wp_error( $att ) ) {
				stop( $att->get_error_message() );
			}
			set_post_thumbnail( $id, $att );
		}
		$n++;
	}
}
echo "เพิ่มสินค้า $n รายการ\n";

/* ---------- 2) หน้าเว็บ เมนู footer ---------- */
const JW_CHAT = '<svg class="jw-ico" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>';
$qr = JIRAWAT_URL . 'assets/line_qr.jpg';
foreach ( array( 'th', 'en' ) as $l ) {
	$e    = 'en' === $l;
	$li   = '<li>' . JW_CHAT . '<a href="' . JIRAWAT_LINE . '" target="_blank" rel="noreferrer noopener">' . ( $e ? 'Chat with the shop on LINE' : 'LINE ของร้าน' ) . '</a></li>';
	$page = function ( $slug ) {
		$p = get_page_by_path( $slug );
		return $p ? $p : stop( "ไม่พบหน้า $slug" );
	};

	// สินค้า: แทนตารางราคาเดิมด้วยรายการสินค้า และย้ายขึ้นบนสุด
	$p = $page( $e ? 'our-products' : 'products' );
	$c = $p->post_content;
	if ( false === strpos( $c, '[jirawat_shop]' ) ) {
		$c = preg_replace( '/<!-- wp:group \{"align":"full","className":"jw-band-paper jw-prices".*?<!-- \/wp:group -->\s*/s', '', $c, 1, $k );
		if ( 1 !== $k ) {
			stop( "หาตารางราคาเดิมไม่พบ ($l)" );
		}
		$shop = "<!-- wp:group {\"align\":\"full\",\"className\":\"jw-band-paper jw-shop-band\",\"layout\":{\"type\":\"constrained\"}} -->\n<div id=\"price-list\" class=\"wp-block-group alignfull jw-band-paper jw-shop-band\"><!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . ( $e ? 'Choose by Category' : 'เลือกสินค้าตามหมวด' ) . "</h2>\n<!-- /wp:heading -->\n\n<!-- wp:shortcode -->\n[jirawat_shop]\n<!-- /wp:shortcode --></div>\n<!-- /wp:group -->\n\n";
		$c    = $shop . $c;
		$c    = preg_replace( '/(<div class="wp-block-button is-style-outline"><a [^>]*href=")[^"]*facebook[^"]*("[^>]*>)[^<]*/', '${1}' . JIRAWAT_LINE . '${2}' . ( $e ? 'Chat on LINE' : 'ทักทาง LINE' ), $c, 1 );
		save_post_content( $p->ID, $c, "สินค้า $l" );
	}

	// ติดต่อเรา: LINE ในรายการติดต่อ + QR ในโซเชียล
	$p = $page( $e ? 'contact-us' : 'contact' );
	$c = $p->post_content;
	if ( false === strpos( $c, JIRAWAT_LINE ) ) {
		$c  = preg_replace( '/(<li><svg(?:(?!<\/li>).)*facebook\.com(?:(?!<\/li>).)*<\/li>)/s', '$1' . $li, $c, 1, $k );
		$qb = "<!-- wp:html -->\n<div class=\"jw-line\"><img src=\"$qr\" width=\"160\" height=\"160\" loading=\"lazy\" alt=\"" . ( $e ? 'QR code for the shop LINE account' : 'QR code LINE ของร้าน' ) . '"><div><p>' . ( $e ? 'Scan the QR code or tap the button<br>to add the shop on LINE' : 'สแกน QR หรือกดปุ่ม<br>เพื่อเพิ่มเพื่อนทาง LINE' ) . '</p><a href="' . JIRAWAT_LINE . '" target="_blank" rel="noreferrer noopener">' . ( $e ? 'Add on LINE' : 'เพิ่มเพื่อนใน LINE' ) . "</a></div></div>\n<!-- /wp:html -->\n\n";
		$c  = preg_replace_callback( '/<!-- wp:wpzoom-blocks\/social-profiles .*?\/-->\s*/s', function ( $m ) use ( $qb ) {
			return rtrim( $m[0] ) . "\n\n" . $qb;
		}, $c, 1, $k2 );
		if ( 1 !== $k || 1 !== $k2 ) {
			stop( "หาตำแหน่ง LINE ในหน้าติดต่อไม่พบ ($l)" );
		}
		save_post_content( $p->ID, $c, "ติดต่อ $l" );
	}

	// footer
	$f = get_block_template( get_stylesheet() . '//' . ( $e ? 'footer-en' : 'footer' ), 'wp_template_part' );
	if ( false === strpos( $f->content, JIRAWAT_LINE ) ) {
		$c = preg_replace( '/(<li><svg(?:(?!<\/li>).)*tel:(?:(?!<\/li>).)*<\/li>)/s', '$1' . $li, $f->content, 1, $k );
		if ( 1 !== $k ) {
			stop( "หาตำแหน่ง LINE ใน footer ไม่พบ ($l)" );
		}
		save_post_content( $f->wp_id, $c, "footer $l" );
	}

	// เมนูย่อยสินค้า: ให้ตรงกับ 6 หมวด
	$nav = get_posts( array( 'post_type' => 'wp_navigation', 'name' => $e ? 'navigation-en' : 'navigation', 'numberposts' => 1 ) );
	$c   = $nav[0]->post_content;
	if ( false === strpos( $c, '#cat-' ) ) {
		$base  = get_permalink( $page( $e ? 'our-products' : 'products' ) );
		$links = '';
		foreach ( $data as $slug => $cat ) {
			$links .= '<!-- wp:navigation-link ' . wp_json_encode( array( 'label' => $cat[ $e ? 1 : 0 ], 'url' => $base . '#cat-' . $slug, 'kind' => 'custom' ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " /-->\n";
		}
		$c = preg_replace( '/(?:<!-- wp:navigation-link \{[^\n]*#(?:sangkhathan|robes|ordination-kathin|buddha-images|incense-candles|flowers|price-list)"[^\n]*\/-->\n)+/', str_replace( '$', '\$', $links ), $c, 1, $k );
		if ( 1 !== $k ) {
			stop( "หาเมนูย่อยสินค้าไม่พบ ($l)" );
		}
		save_post_content( $nav[0]->ID, $c, "เมนู $l" );
	}

	// ที่มาของภาพ ในหน้าผู้จัดทำ
	$p = $page( $e ? 'website-credits' : 'credits' );
	if ( false === strpos( $p->post_content, '[jirawat_photo_credits]' ) ) {
		$add = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . ( $e ? 'Product Photo Sources' : 'ที่มาของภาพประกอบสินค้า' ) . "</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>" . ( $e ? 'Photos not taken at the shop come from the sources below under open licences. They were cropped and resized.' : 'ภาพที่ไม่ได้ถ่ายในร้านมาจากแหล่งที่เปิดให้ใช้ตามสัญญาอนุญาตด้านล่าง ภาพถูกตัดและย่อขนาด' ) . "</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[jirawat_photo_credits]\n<!-- /wp:shortcode -->";
		$c   = rtrim( $p->post_content );
		// ใส่ในกลุ่มเดิมเพื่อให้ความกว้างเท่ากับเนื้อหา
		$c = preg_replace( '/<\/div>\s*<!-- \/wp:group -->$/', "\n\n" . str_replace( '$', '\$', $add ) . "</div>\n<!-- /wp:group -->", $c, 1, $k );
		save_post_content( $p->ID, $k ? $c : "$c\n\n$add", "ผู้จัดทำ $l" );
	}
}
echo "เสร็จ\n";
