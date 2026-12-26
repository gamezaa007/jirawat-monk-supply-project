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
		echo '<p><label><strong>ราคา (บาท)</strong> หลายราคาคั่นด้วยเว้นวรรค เช่น <code>130 299 699</code> ช่วงราคาใช้ขีด เช่น <code>159-300</code> ราคาเริ่มต้นใช้บวก เช่น <code>25000+</code> เว้นว่างไว้ถ้ายังไม่มีราคา<br>ถ้ามีหลายขนาด ให้ใส่บรรทัดละขนาด เช่น <code>หน้าตัก 5 นิ้ว / 5-inch lap = 950</code><br><textarea class="widefat" rows="4" name="jw_prices">' . esc_textarea( get_post_meta( $post->ID, '_jw_prices', true ) ) . '</textarea></label></p>';
		echo '<p><label><input type="checkbox" name="jw_approx" value="1"' . checked( '1', get_post_meta( $post->ID, '_jw_approx', true ), false ) . '> เป็นราคาโดยประมาณ (แสดงคำว่า "ประมาณ" หน้าราคา)</label></p>';
		echo '<p><label><strong>รายละเอียดสั้น ๆ (ไทย)</strong> ไม่ใส่ก็ได้<br><input type="text" class="widefat" name="jw_note" value="' . esc_attr( get_post_meta( $post->ID, '_jw_note', true ) ) . '"></label></p>';
		echo '<p><label><strong>รายละเอียดสั้น ๆ (อังกฤษ)</strong><br><input type="text" class="widefat" name="jw_note_en" value="' . esc_attr( get_post_meta( $post->ID, '_jw_note_en', true ) ) . '"></label></p>';
	}, 'jw_product', 'normal', 'high' );
} );
add_action( 'save_post_jw_product', function ( $id ) {
	if ( ! isset( $_POST['jw_product_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['jw_product_nonce'] ), 'jw_product' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	update_post_meta( $id, '_jw_en', sanitize_text_field( wp_unslash( $_POST['jw_en'] ?? '' ) ) );
	update_post_meta( $id, '_jw_prices', sanitize_textarea_field( wp_unslash( $_POST['jw_prices'] ?? '' ) ) );
	update_post_meta( $id, '_jw_approx', empty( $_POST['jw_approx'] ) ? '' : '1' );
	update_post_meta( $id, '_jw_note', sanitize_text_field( wp_unslash( $_POST['jw_note'] ?? '' ) ) );
	update_post_meta( $id, '_jw_note_en', sanitize_text_field( wp_unslash( $_POST['jw_note_en'] ?? '' ) ) );
} );
add_action( 'jw_product_cat_edit_form_fields', function ( $term ) {
	echo '<tr class="form-field"><th><label for="jw_cat_en">ชื่อภาษาอังกฤษ</label></th><td><input id="jw_cat_en" name="jw_cat_en" value="' . esc_attr( get_term_meta( $term->term_id, '_jw_en', true ) ) . '"></td></tr>';
	echo '<tr class="form-field"><th><label for="jw_cat_order">ลำดับที่แสดง</label></th><td><input type="number" id="jw_cat_order" name="jw_cat_order" value="' . esc_attr( get_term_meta( $term->term_id, '_jw_order', true ) ) . '"></td></tr>';
} );
add_action( 'jw_product_cat_add_form_fields', function () {
	echo '<div class="form-field"><label for="jw_cat_en">ชื่อภาษาอังกฤษ</label><input id="jw_cat_en" name="jw_cat_en"></div>';
} );
function jirawat_save_product_cat( $id ) {
	if ( isset( $_POST['jw_cat_en'] ) && current_user_can( 'manage_categories' ) ) {
		update_term_meta( $id, '_jw_en', sanitize_text_field( wp_unslash( $_POST['jw_cat_en'] ) ) );
		if ( isset( $_POST['jw_cat_order'] ) ) {
			update_term_meta( $id, '_jw_order', absint( $_POST['jw_cat_order'] ) );
		}
	}
}
add_action( 'edited_jw_product_cat', 'jirawat_save_product_cat' );
add_action( 'created_jw_product_cat', 'jirawat_save_product_cat' );

/**
 * แปลงช่องราคาเป็นตัวเลือก: [ [ 'l' => ชื่อขนาด, 'min' => ต่ำสุด, 'max' => สูงสุด, 'up' => ขึ้นไป ], ... ]
 * รับ "130 299 699", "159-300", "25000+" และแบบหลายบรรทัด "ขนาดไทย / English = 950"
 */
function jirawat_price_options( $id ) {
	$out = array();
	foreach ( preg_split( '/\R/u', (string) get_post_meta( $id, '_jw_prices', true ) ) as $line ) {
		$label = '';
		$eq    = strrpos( $line, '=' );
		if ( false !== $eq ) {
			$names = array_map( 'trim', explode( ' / ', substr( $line, 0, $eq ), 2 ) );
			$label = jirawat_is_en() && ! empty( $names[1] ) ? $names[1] : $names[0];
			$line  = substr( $line, $eq + 1 );
		}
		$line = preg_replace( '/(?<=\d),(?=\d{3}(?!\d))/', '', $line ); // 1,300 คือเลขหลักพัน
		preg_match_all( '/(\d+)(?:\s*[-–]\s*(\d+))?\s*(\+)?/u', $line, $m, PREG_SET_ORDER );
		foreach ( $m as $x ) {
			$a = (int) $x[1];
			$b = empty( $x[2] ) ? $a : (int) $x[2];
			if ( $a ) {
				$out[] = array( 'l' => $label, 'min' => min( $a, $b ), 'max' => max( $a, $b ), 'up' => ! empty( $x[3] ) );
			}
		}
	}
	return $out;
}
function jirawat_price_text( $min, $max, $up ) {
	$en = jirawat_is_en();
	$n  = number_format( $min ) . ( $max > $min ? '–' . number_format( $max ) : '' );
	return $up ? ( $en ? "from $n baht" : "$n บาทขึ้นไป" ) : $n . ( $en ? ' baht' : ' บาท' );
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
	$card = function ( $p, $h ) use ( $t, $en, $noimg ) {
		$title = jirawat_product_name( $p );
		$opts  = jirawat_price_options( $p->ID );
		$note  = get_post_meta( $p->ID, $en ? '_jw_note_en' : '_jw_note', true );
		$img   = has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'medium_large', array( 'alt' => $title, 'loading' => 'lazy' ) ) : $noimg;
		$price = $t( 'สอบถามราคา', 'Ask for price' );
		if ( $opts ) {
			$price = jirawat_price_text( min( array_column( $opts, 'min' ) ), max( array_column( $opts, 'max' ) ), 1 === count( $opts ) && $opts[0]['up'] );
			if ( get_post_meta( $p->ID, '_jw_approx', true ) ) {
				$price = '<small>' . $t( 'ประมาณ', 'approx.' ) . '</small> ' . $price;
			}
		}
		$select = '';
		if ( count( $opts ) > 1 ) {
			$select = '<select aria-label="' . esc_attr( $t( 'เลือกขนาดหรือราคา', 'Choose a size or price' ) . ' ' . $title ) . '">';
			foreach ( $opts as $i => $o ) {
				$select .= '<option value="' . $i . '">' . esc_html( ( $o['l'] ? $o['l'] . ': ' : '' ) . jirawat_price_text( $o['min'], $o['max'], $o['up'] ) ) . '</option>';
			}
			$select .= '</select>';
		}
		return '<li class="jw-item" data-id="' . $p->ID . '"><div class="jw-item-img">' . $img . '</div><div class="jw-item-body"><h' . $h . ' class="jw-item-name">' . esc_html( $title ) . '</h' . $h . '>' . ( $note ? '<p class="jw-item-note">' . esc_html( $note ) . '</p>' : '' ) . '<p class="jw-item-price' . ( $opts ? '' : ' is-ask' ) . '">' . $price . '</p>' . $select . '<button type="button" class="jw-add">' . $t( 'ใส่รถเข็น', 'Add to cart' ) . '</button></div></li>';
	};
	$items = function ( $term ) {
		return get_posts( array( 'post_type' => 'jw_product', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'lang' => '', 'tax_query' => array( array( 'taxonomy' => 'jw_product_cat', 'terms' => $term->term_id, 'include_children' => false ) ) ) );
	};
	$label = function ( $term ) use ( $en ) {
		return $en ? ( get_term_meta( $term->term_id, '_jw_en', true ) ?: $term->name ) : $term->name;
	};
	// เรียงตามช่อง "ลำดับ" ของหมวด ถ้าไม่ได้ใส่ให้อยู่ท้ายตามลำดับที่สร้าง
	$order = function ( $term ) {
		return ( (int) get_term_meta( $term->term_id, '_jw_order', true ) ) ?: 1000 + $term->term_id;
	};
	usort( $terms, function ( $a, $b ) use ( $order ) {
		return $order( $a ) - $order( $b );
	} );
	$tabs = '';
	$body = '';
	foreach ( $terms as $term ) {
		if ( $term->parent ) {
			continue;
		}
		$groups = array( array( '', $items( $term ) ) );
		foreach ( $terms as $sub ) {
			if ( $sub->parent === $term->term_id ) {
				$groups[] = array( $label( $sub ), $items( $sub ) );
			}
		}
		$n    = 0;
		$list = '';
		foreach ( $groups as list( $head, $posts ) ) {
			if ( ! $posts ) {
				continue;
			}
			$n    += count( $posts );
			$list .= ( $head ? '<h4 class="jw-shop-sub">' . esc_html( $head ) . '</h4>' : '' ) . '<ul class="jw-items">';
			foreach ( $posts as $p ) {
				$list .= $card( $p, $head ? 5 : 4 );
			}
			$list .= '</ul>';
		}
		if ( ! $n ) {
			continue;
		}
		$slug  = esc_attr( $term->slug );
		$name  = esc_html( $label( $term ) );
		$tabs .= '<button type="button" class="jw-chip" data-cat="' . $slug . '" aria-pressed="false">' . $name . ' <span>' . $n . '</span></button>';
		$body .= '<section class="jw-shop-cat" id="cat-' . $slug . '" data-cat="' . $slug . '"><h3>' . $name . ' <small>' . $n . $t( ' รายการ', $n > 1 ? ' items' : ' item' ) . '</small></h3>' . $list . '</section>';
	}
	$tabs .= '<button type="button" class="jw-chip" data-cat="" aria-pressed="true">' . $t( 'ดูทั้งหมด', 'Show all' ) . '</button>';
	$photo_note = '<p class="jw-photo-note">' . $t( 'รูปสินค้าในหน้านี้ใช้เพื่อประกอบการทำเว็บไซต์เท่านั้น หากต้องการดูสินค้าจริง สอบถามได้ที่หน้าร้านหรือทางโซเชียลมีเดียของร้านได้เลย', 'The product photos on this page are used only for building this website. To see the actual products, please ask at the shop or contact us on social media.' ) . '</p>';
	return '<div class="jw-shop alignwide">' . $photo_note . '<div class="jw-chips" role="group" aria-label="' . $t( 'เลือกหมวดสินค้า', 'Choose a category' ) . '">' . $tabs . '</div>' . $body . '<p class="jw-note">' . $t( 'ราคาที่มีคำว่า "ประมาณ" เป็นราคาอ้างอิง ราคาจริงขึ้นอยู่กับรุ่นและขนาด โปรดยืนยันกับทางร้านก่อนสั่งซื้อ รูปสินค้าเป็นภาพประกอบ สินค้าจริงอาจต่างจากในภาพ', 'Prices marked "approx." are a guide. The final price depends on model and size, so please confirm with the shop before ordering. Product photos are for illustration and the actual item may differ.' ) . '</p></div>';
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
	$opts  = array();
	foreach ( get_posts( array( 'post_type' => 'jw_product', 'numberposts' => -1, 'lang' => '' ) ) as $p ) {
		$names[ $p->ID ] = jirawat_product_name( $p );
		$opts[ $p->ID ]  = jirawat_price_options( $p->ID );
	}
	$text = $en ? array(
		'cart' => 'Cart', 'empty' => 'Your cart is empty', 'browse' => 'Browse products', 'close' => 'Close', 'remove' => 'Remove', 'less' => 'Decrease', 'more' => 'Increase', 'baht' => 'baht', 'ask' => 'Ask for price',
		'total' => 'Estimated total', 'from' => 'from', 'up' => '', 'plusAsk' => 'Items without a price are not included', 'send' => 'Copy list and open LINE', 'copy' => 'Copy list', 'call' => 'Call the shop', 'clear' => 'Empty cart',
		'copied' => 'List copied. Paste it in your LINE chat with the shop.', 'copyFail' => 'Could not copy automatically. Please copy the text below.', 'added' => 'Added to cart', 'hello' => 'Hello, I would like to order from Chirawat Monk Supply:',
		'how' => 'No payment is taken on this site. Send your list to the shop to confirm stock and prices.',
	) : array(
		'cart' => 'รถเข็น', 'empty' => 'ยังไม่มีสินค้าในรถเข็น', 'browse' => 'เลือกดูสินค้า', 'close' => 'ปิด', 'remove' => 'ลบ', 'less' => 'ลดจำนวน', 'more' => 'เพิ่มจำนวน', 'baht' => 'บาท', 'ask' => 'สอบถามราคา',
		'total' => 'รวมโดยประมาณ', 'from' => '', 'up' => 'ขึ้นไป', 'plusAsk' => 'ยังไม่รวมรายการที่ต้องสอบถามราคา', 'send' => 'คัดลอกรายการและเปิด LINE', 'copy' => 'คัดลอกรายการ', 'call' => 'โทรหาร้าน', 'clear' => 'ล้างรถเข็น',
		'copied' => 'คัดลอกรายการแล้ว วางในแชต LINE ของร้านได้เลย', 'copyFail' => 'คัดลอกอัตโนมัติไม่ได้ กรุณาคัดลอกข้อความด้านล่าง', 'added' => 'ใส่รถเข็นแล้ว', 'hello' => 'สวัสดี ขอสั่งสินค้าจากร้านจิรวัสสังฆภัณฑ์',
		'how' => 'เว็บนี้ไม่รับชำระเงิน ส่งรายการให้ร้านเพื่อยืนยันสินค้าและราคาก่อน',
	);
	$page = get_page_by_path( $en ? 'our-products' : 'products' );
	wp_add_inline_script( 'jirawat-shop', 'window.JW_SHOP = ' . wp_json_encode( array( 't' => $text, 'names' => (object) $names, 'opts' => (object) $opts, 'line' => JIRAWAT_LINE, 'phone' => JIRAWAT_PHONE, 'shop' => $page ? get_permalink( $page ) . '#price-list' : '' ) ) . ';', 'before' );
}, 30 );
