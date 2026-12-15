<?php
/**
 * ร้านค้า: รายการสินค้าแยกหมวด + รถเข็น (ไม่มีการชำระเงินบนเว็บ รถเข็นสรุปรายการให้ลูกค้าส่งทาง LINE)
 * - เพิ่ม/แก้สินค้า: wp-admin > สินค้า (ชื่อไทย ชื่ออังกฤษ ราคา รูป หมวด อยู่ในหน้าเดียว)
 * - แสดงรายการ: shortcode [jirawat_shop]   - ที่มาของภาพ: [jirawat_photo_credits]
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
const JIRAWAT_LINE  = 'https://line.me/ti/p/oGFP1lE956';
const JIRAWAT_PHONE = '088-479-7541';

add_action( 'init', function () {
	register_post_type( 'jw_product', array(
		'labels'        => array( 'name' => 'สินค้า', 'singular_name' => 'สินค้า', 'add_new' => 'เพิ่มสินค้า', 'add_new_item' => 'เพิ่มสินค้า', 'edit_item' => 'แก้ไขสินค้า', 'featured_image' => 'รูปสินค้า', 'set_featured_image' => 'เลือกรูปสินค้า' ),
		'public'        => false,
		'show_ui'       => true,
		'menu_icon'     => 'dashicons-cart',
		'menu_position' => 21,
		'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
	) );
	register_taxonomy( 'jw_product_cat', 'jw_product', array(
		'labels'            => array( 'name' => 'หมวดสินค้า', 'singular_name' => 'หมวดสินค้า', 'add_new_item' => 'เพิ่มหมวดสินค้า' ),
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
	) );
} );

/* ---------- ช่องกรอกในหน้าแก้ไขสินค้า ---------- */
add_action( 'add_meta_boxes_jw_product', function () {
	add_meta_box( 'jw_product_box', 'ข้อมูลสินค้า', function ( $post ) {
		wp_nonce_field( 'jw_product', 'jw_product_nonce' );
		echo '<p><label><strong>ชื่อภาษาอังกฤษ</strong><br><input type="text" class="widefat" name="jw_en" value="' . esc_attr( get_post_meta( $post->ID, '_jw_en', true ) ) . '"></label></p>';
		echo '<p><label><strong>ราคา (บาท)</strong> ถ้ามีหลายราคาให้คั่นด้วยเว้นวรรค เช่น 130 299 699 เว้นว่างไว้ถ้ายังไม่มีราคา<br><input type="text" class="widefat" name="jw_prices" value="' . esc_attr( get_post_meta( $post->ID, '_jw_prices', true ) ) . '"></label></p>';
	}, 'jw_product', 'normal', 'high' );
} );
add_action( 'save_post_jw_product', function ( $id ) {
	if ( ! isset( $_POST['jw_product_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['jw_product_nonce'] ), 'jw_product' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	update_post_meta( $id, '_jw_en', sanitize_text_field( wp_unslash( $_POST['jw_en'] ?? '' ) ) );
	update_post_meta( $id, '_jw_prices', implode( ' ', jirawat_parse_prices( wp_unslash( $_POST['jw_prices'] ?? '' ) ) ) );
} );
add_action( 'jw_product_cat_edit_form_fields', function ( $term ) {
	echo '<tr class="form-field"><th><label for="jw_cat_en">ชื่อภาษาอังกฤษ</label></th><td><input id="jw_cat_en" name="jw_cat_en" value="' . esc_attr( get_term_meta( $term->term_id, '_jw_en', true ) ) . '"></td></tr>';
} );
add_action( 'jw_product_cat_add_form_fields', function () {
	echo '<div class="form-field"><label for="jw_cat_en">ชื่อภาษาอังกฤษ</label><input id="jw_cat_en" name="jw_cat_en"></div>';
} );
function jirawat_save_product_cat( $id ) {
	if ( isset( $_POST['jw_cat_en'] ) && current_user_can( 'manage_categories' ) ) {
		update_term_meta( $id, '_jw_en', sanitize_text_field( wp_unslash( $_POST['jw_cat_en'] ) ) );
	}
}
add_action( 'edited_jw_product_cat', 'jirawat_save_product_cat' );
add_action( 'created_jw_product_cat', 'jirawat_save_product_cat' );

/** "1,300" คือเลขหลักพัน ส่วนราคาหลายราคาคั่นด้วยเว้นวรรค */
function jirawat_parse_prices( $s ) {
	$s = preg_replace( '/(?<=\d),(?=\d{3}(?!\d))/', '', (string) $s );
	preg_match_all( '/\d+/', $s, $m );
	$p = array_unique( array_filter( array_map( 'intval', $m[0] ) ) );
	sort( $p );
	return $p;
}
function jirawat_product_name( $p ) {
	return jirawat_is_en() ? ( get_post_meta( $p->ID, '_jw_en', true ) ?: $p->post_title ) : $p->post_title;
}

/* ---------- แสดงรายการสินค้า ---------- */
add_shortcode( 'jirawat_shop', function () {
	$en = jirawat_is_en();
	$t  = function ( $th, $e ) use ( $en ) {
		return $en ? $e : $th;
	};
	$terms = get_terms( array( 'taxonomy' => 'jw_product_cat', 'hide_empty' => true, 'orderby' => 'term_id' ) );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$noimg = '<span class="jw-noimg"><svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20c-4 0-8-2.5-9-6 3 0 5.5 1 7 3"/><path d="M12 20c4 0 8-2.5 9-6-3 0-5.5 1-7 3"/><path d="M12 20c-2.5-2.5-3.5-5.5-3-9 1.5 1 2.6 2.4 3 4 .4-1.6 1.5-3 3-4 .5 3.5-.5 6.5-3 9z"/></svg>' . $t( 'ขอดูรูปได้ที่ร้าน', 'Ask the shop for a photo' ) . '</span>';
	$tabs  = '<button type="button" class="jw-chip" data-cat="" aria-pressed="true">' . $t( 'ทั้งหมด', 'All' ) . '</button>';
	$body  = '';
	foreach ( $terms as $term ) {
		$name  = $en ? ( get_term_meta( $term->term_id, '_jw_en', true ) ?: $term->name ) : $term->name;
		$tabs .= '<button type="button" class="jw-chip" data-cat="' . esc_attr( $term->slug ) . '" aria-pressed="false">' . esc_html( $name ) . '</button>';
		$cards = '';
		$items = get_posts( array( 'post_type' => 'jw_product', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'lang' => '', 'tax_query' => array( array( 'taxonomy' => 'jw_product_cat', 'terms' => $term->term_id ) ) ) );
		foreach ( $items as $p ) {
			$title  = jirawat_product_name( $p );
			$prices = jirawat_parse_prices( get_post_meta( $p->ID, '_jw_prices', true ) );
			$img    = has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'medium_large', array( 'alt' => $title, 'loading' => 'lazy' ) ) : $noimg;
			$price  = $prices ? number_format( $prices[0] ) . ( count( $prices ) > 1 ? ' – ' . number_format( end( $prices ) ) : '' ) . $t( ' บาท', ' baht' ) : $t( 'สอบถามราคา', 'Ask for price' );
			$select = '';
			if ( count( $prices ) > 1 ) {
				$select = '<select aria-label="' . esc_attr( $t( 'เลือกราคา', 'Choose a price' ) . ' ' . $title ) . '">';
				foreach ( $prices as $n ) {
					$select .= '<option value="' . $n . '">' . number_format( $n ) . $t( ' บาท', ' baht' ) . '</option>';
				}
				$select .= '</select>';
			}
			$cards .= '<li class="jw-item" data-id="' . $p->ID . '" data-price="' . ( $prices ? $prices[0] : 0 ) . '"><div class="jw-item-img">' . $img . '</div><div class="jw-item-body"><h4>' . esc_html( $title ) . '</h4><p class="jw-item-price' . ( $prices ? '' : ' is-ask' ) . '">' . $price . '</p>' . $select . '<button type="button" class="jw-add">' . $t( 'ใส่รถเข็น', 'Add to cart' ) . '</button></div></li>';
		}
		$body .= '<section class="jw-shop-cat" id="cat-' . esc_attr( $term->slug ) . '" data-cat="' . esc_attr( $term->slug ) . '"><h3>' . esc_html( $name ) . ' <small>' . count( $items ) . $t( ' รายการ', count( $items ) > 1 ? ' items' : ' item' ) . '</small></h3><ul class="jw-items">' . $cards . '</ul></section>';
	}
	return '<div class="jw-shop alignwide"><div class="jw-chips" role="group" aria-label="' . $t( 'เลือกหมวดสินค้า', 'Choose a category' ) . '">' . $tabs . '</div>' . $body . '<p class="jw-note">' . $t( 'ราคาขึ้นอยู่กับรุ่นและขนาด โปรดยืนยันราคาล่าสุดกับทางร้านก่อนสั่งซื้อ บางรูปเป็นภาพประกอบ สินค้าจริงอาจต่างจากในภาพ', 'Prices depend on model and size. Please confirm the latest price with the shop before ordering. Some photos are for illustration and the actual item may differ.' ) . '</p></div>';
} );

/* ---------- ที่มาของภาพประกอบสินค้า ---------- */
add_shortcode( 'jirawat_photo_credits', function () {
	$list = json_decode( (string) file_get_contents( JIRAWAT_DIR . 'assets/products/credits.json' ), true );
	$o    = '';
	foreach ( (array) $list as $c ) {
		$o .= '<li lang="en"><a href="' . esc_url( $c['source'] ) . '" target="_blank" rel="noreferrer noopener">' . esc_html( $c['title'] ) . '</a>, ' . esc_html( $c['by'] ) . ', <a href="' . esc_url( $c['license_url'] ) . '" target="_blank" rel="noreferrer noopener license">' . esc_html( $c['license'] ) . '</a></li>';
	}
	return '<ul class="jw-photo-credits">' . $o . '</ul>';
} );

/* ---------- รถเข็น (ทุกหน้า) ---------- */
add_action( 'wp_enqueue_scripts', function () {
	$en = jirawat_is_en();
	wp_enqueue_style( 'jirawat-shop', JIRAWAT_URL . 'assets/shop.css', array( 'jirawat-site' ), (string) filemtime( JIRAWAT_DIR . 'assets/shop.css' ) );
	wp_enqueue_script( 'jirawat-shop', JIRAWAT_URL . 'assets/shop.js', array(), (string) filemtime( JIRAWAT_DIR . 'assets/shop.js' ), true );
	$names = array();
	foreach ( get_posts( array( 'post_type' => 'jw_product', 'numberposts' => -1, 'lang' => '' ) ) as $p ) {
		$names[ $p->ID ] = jirawat_product_name( $p );
	}
	$text = $en ? array(
		'cart' => 'Cart', 'empty' => 'Your cart is empty', 'browse' => 'Browse products', 'close' => 'Close', 'remove' => 'Remove', 'less' => 'Decrease', 'more' => 'Increase', 'baht' => 'baht', 'ask' => 'Ask for price',
		'total' => 'Estimated total', 'plusAsk' => 'Items without a price are not included', 'send' => 'Copy list and open LINE', 'copy' => 'Copy list', 'call' => 'Call the shop', 'clear' => 'Empty cart',
		'copied' => 'List copied. Paste it in your LINE chat with the shop.', 'copyFail' => 'Could not copy automatically. Please copy the text below.', 'added' => 'Added to cart', 'hello' => 'Hello, I would like to order from Chirawat Monk Supply:',
		'how' => 'No payment is taken on this site. Send your list to the shop to confirm stock and prices.',
	) : array(
		'cart' => 'รถเข็น', 'empty' => 'ยังไม่มีสินค้าในรถเข็น', 'browse' => 'เลือกดูสินค้า', 'close' => 'ปิด', 'remove' => 'ลบ', 'less' => 'ลดจำนวน', 'more' => 'เพิ่มจำนวน', 'baht' => 'บาท', 'ask' => 'สอบถามราคา',
		'total' => 'รวมโดยประมาณ', 'plusAsk' => 'ยังไม่รวมรายการที่ต้องสอบถามราคา', 'send' => 'คัดลอกรายการและเปิด LINE', 'copy' => 'คัดลอกรายการ', 'call' => 'โทรหาร้าน', 'clear' => 'ล้างรถเข็น',
		'copied' => 'คัดลอกรายการแล้ว วางในแชต LINE ของร้านได้เลย', 'copyFail' => 'คัดลอกอัตโนมัติไม่ได้ กรุณาคัดลอกข้อความด้านล่าง', 'added' => 'ใส่รถเข็นแล้ว', 'hello' => 'สวัสดี ขอสั่งสินค้าจากร้านจิรวัสสังฆภัณฑ์',
		'how' => 'เว็บนี้ไม่รับชำระเงิน ส่งรายการให้ร้านเพื่อยืนยันสินค้าและราคาก่อน',
	);
	$page = get_page_by_path( $en ? 'our-products' : 'products' );
	wp_add_inline_script( 'jirawat-shop', 'window.JW_SHOP = ' . wp_json_encode( array( 't' => $text, 'names' => (object) $names, 'line' => JIRAWAT_LINE, 'phone' => JIRAWAT_PHONE, 'shop' => $page ? get_permalink( $page ) . '#price-list' : '' ) ) . ';', 'before' );
}, 30 );
