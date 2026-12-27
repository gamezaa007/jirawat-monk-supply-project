<?php
/**
 * เพิ่มสินค้าชุดที่ 2 (ราคาโดยประมาณ) และจัดหมวดใหม่เป็น 6 หมวดหลัก พร้อมหมวดย่อย ทั้งไทยและอังกฤษ
 * รัน: php add_products_2.php <โฟลเดอร์เว็บ jirawat>   (รันหลัง add_shop.php / รันซ้ำได้ สินค้าที่มีแล้วถูกข้าม)
 */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
kses_remove_filters();
wp_set_current_user( 1 );

function stop( $m ) {
	echo "หยุด: $m\n";
	exit( 1 );
}

/* ---------- 1) หมวดหลัก => ( ไทย, อังกฤษ, หมวดย่อย ) ---------- */
$tree = array(
	'sangkhathan'       => array( 'สังฆทาน', 'Sanghadana Sets', array() ),
	'robes-requisites'  => array( 'ไตรจีวรและอัฐบริขาร', 'Robes and Requisites', array(
		'robes'      => array( 'ผ้าไตรและผ้านุ่งห่มพระ', 'Robes and Cloths' ),
		'requisites' => array( 'บริขารและของใช้ส่วนตัวพระ', 'Requisites and Personal Items' ),
	) ),
	'ordination-kathin' => array( 'เครื่องบวชและเครื่องกฐิน', 'Ordination and Kathina', array(
		'ordination-sets' => array( 'ชุดเครื่องบวช', 'Ordination Sets' ),
		'kathin-sets'     => array( 'ชุดเครื่องกฐิน', 'Kathina Sets' ),
		'kathin'          => array( 'เครื่องกฐินและเครื่องพิธี', 'Kathina and Ceremony Items' ),
		'bedding'         => array( 'เครื่องนอนและผ้าเช็ดตัว', 'Bedding and Towels' ),
		'kitchen'         => array( 'เครื่องครัวและภาชนะ', 'Kitchenware and Containers' ),
		'tools'           => array( 'เครื่องมือและอุปกรณ์ทั่วไป', 'Tools and General Supplies' ),
	) ),
	'buddha-altar'      => array( 'พระพุทธรูปและโต๊ะหมู่บูชา', 'Buddha Images and Altar Tables', array(
		'buddha-statues' => array( 'พระพุทธรูป', 'Buddha Images' ),
		'altar-tables'   => array( 'โต๊ะหมู่บูชา', 'Altar Tables' ),
	) ),
	'incense-candle'    => array( 'ธูปเทียนและเทียนพรรษา', 'Incense and Lent Candles', array(
		'incense'     => array( 'ธูปและเทียนไหว้พระ', 'Incense and Candles' ),
		'lent-candle' => array( 'เทียนพรรษา', 'Buddhist Lent Candles' ),
	) ),
	'flowers-offerings' => array( 'ดอกไม้และของถวาย', 'Flowers and Offerings', array() ),
);
function ensure_cat( $slug, $th, $en, $parent, $order ) {
	$t = get_term_by( 'slug', $slug, 'jw_product_cat' );
	if ( $t ) {
		if ( (int) $t->parent !== $parent ) {
			wp_update_term( $t->term_id, 'jw_product_cat', array( 'parent' => $parent ) );
		}
		$id = $t->term_id;
	} else {
		$r = wp_insert_term( $th, 'jw_product_cat', array( 'slug' => $slug, 'parent' => $parent ) );
		if ( is_wp_error( $r ) ) {
			stop( "$slug: " . $r->get_error_message() );
		}
		$id = $r['term_id'];
		update_term_meta( $id, '_jw_en', $en );
	}
	update_term_meta( $id, '_jw_order', $order );
	return $id;
}
$ids = array();
$o   = 0;
foreach ( $tree as $slug => list( $th, $en, $subs ) ) {
	$ids[ $slug ] = ensure_cat( $slug, $th, $en, 0, ++$o );
	$k            = 0;
	foreach ( $subs as $s => list( $sth, $sen ) ) {
		$ids[ $s ] = ensure_cat( $s, $sth, $sen, $ids[ $slug ], ++$k );
	}
}
$moved = get_posts( array( 'post_type' => 'jw_product', 'post_status' => 'any', 'meta_key' => '_jw_key', 'meta_value' => 'kathin-7', 'lang' => '' ) );
if ( $moved ) { // ชุดไทยธรรมถวายพระ
	wp_set_object_terms( $moved[0]->ID, array( $ids['sangkhathan'] ), 'jw_product_cat' );
	wp_update_post( array( 'ID' => $moved[0]->ID, 'menu_order' => 50 ) );
}

/* ---------- 2) สินค้า: รูป, ชื่อไทย, ชื่ออังกฤษ, ราคา, รายละเอียดไทย, รายละเอียดอังกฤษ ---------- */
$data = array(
	'sangkhathan'       => array(
		array( 'sk-small', 'ชุดสังฆทานสำเร็จรูป ชุดเล็ก', 'Ready-made sanghadana set, small', '159-300' ),
		array( 'sk-medical', 'ชุดสังฆทานยาสามัญ ขนาดกลาง', 'Household medicine sanghadana set, medium', '179' ),
		array( 'sk-alms', 'ชุดสังฆทานตักบาตร', 'Almsgiving sanghadana set', '159-259' ),
		array( 'thaiyatham', 'ชุดสังฆทานชุดกลาง ของใช้และอาสนะ', 'Medium sanghadana set with daily items and sitting cloth', '259-550' ),
		array( 'sk-gold-box', 'ชุดสังฆทานเครื่องใช้ กล่องทอง', 'Personal care sanghadana set in a gold box', '259-308', 'มีแปรงสีฟัน ยาสีฟัน มีดโกน สบู่ เจลปลงผม และน้ำยาซักจีวร', 'Toothbrush, toothpaste, razor, soap, shaving gel and robe detergent' ),
		array( '', 'ชุดสังฆทานพร้อมอาสนะ', 'Sanghadana set with sitting cloth', '299-419', 'อาสนะลายหลุยส์ 26x26 นิ้ว พร้อมของกินและของใช้จำเป็น', '26x26 inch Louis-pattern sitting cloth with food and essentials' ),
		array( 'sk-gold-bag', 'ชุดสังฆทานถุงทอง', 'Sanghadana set in a gold bag', '489-499' ),
	),
	'robes'             => array(
		array( 'sabong', 'ไตรอาศัย 3 ชิ้น ผ้าโทเร', 'Everyday robe set, 3 pieces, Toray fabric', '700-1100', 'เหมาะสำหรับทำบุญทั่วไป ไม่ใช่ชุดบวชพระ', 'For general merit-making, not for ordination' ),
		array( 'trai-krong', 'ไตรครอง ไตรเต็ม 7 ชิ้น ผ้าโทเร', 'Full robe set, 7 pieces, Toray fabric', '300-2000', 'ราคาตามขนาดและเกรดผ้า', 'Price depends on size and fabric grade' ),
		array( 'robe-worn', 'ไตรครอง 7 ชิ้น ผ้ามัสลินหรือฝ้ายแท้', 'Full robe set, 7 pieces, muslin or pure cotton', "มัสลิน ขนาด 1.80–2.20 ม. / Muslin, 1.80–2.20 m = 2640-3360\nมัสลิน 9 ขันธ์ ฝ้ายแท้ 100% / Nine-panel muslin, 100% cotton = 4500" ),
		array( 'trai-krong', 'ผ้าไตรครองหรือไตรจีวร ซื้อแยกชิ้น', 'Robe set bought on its own', '1100-1700', 'ราคาตามเนื้อผ้าโทเรหรือมัสลิน และขนาด', 'Price depends on size and on Toray or muslin fabric' ),
		array( 'ab-nam', 'ผ้าอาบน้ำฝน', 'Rains bathing cloth', '80-150' ),
	),
	'requisites'        => array(
		array( 'bowl', 'ชุดอัฐบริขารพร้อมบาตร', 'Eight requisites set with alms bowl', '3500+', 'ราคาตามวัสดุบาตร เนื้อผ้าไตร และจำนวนชิ้นที่เลือก', 'Price depends on the bowl material, robe fabric and items chosen' ),
		array( 'iron-bowl', 'บาตรพระ เลือกตามวัสดุ', 'Alms bowl, choice of material', "บาตรเหล็ก / Iron = 500\nบาตรสแตนเลส / Stainless steel = 1200-1350\nบาตรถักถี่ / Closely woven = 2500" ),
		array( 'talapat', 'ย่าม ตาลปัตร หรือสัปทน ราคาต่อรายการ', 'Shoulder bag, ceremonial fan or parasol, price per item', '600-1500', 'ราคาเพิ่มหากปักชื่อหรือสั่งทำพิเศษ', 'Name embroidery and custom work cost extra' ),
	),
	'ordination-sets'   => array(
		array( 'ordain-set', 'ชุดเครื่องบวช ชุดประหยัด', 'Ordination set, economy', '3000-4000', 'เน้นรายการหลักที่ต้องใช้บวช', 'The main items needed for ordination' ),
		array( 'bowl', 'ชุดเครื่องบวช ชุดมาตรฐาน', 'Ordination set, standard', "ชุดเริ่มต้น / Starter set = 6999\nครบชุดทั่วไป / Complete set = 7000-12000", 'ชุดครบมีไตรครอง ไตรอาศัย บาตร สัปทน ตาลปัตร ย่าม และเครื่องใช้จำเป็น', 'The complete set has full and everyday robes, alms bowl, parasol, fan, shoulder bag and essentials' ),
		array( 'khrop-trai', 'ชุดเครื่องบวช ชุดใหญ่ งานประณีต', 'Ordination set, large with fine craftsmanship', "ชุด 14 รายการ / 14-item set = 16000-18000\nงานประณีตพิเศษ / Special craftsmanship = 30000-40000", 'ผ้ามัสลิน งานปัก ครอบไตร และกรวยพระคู่สวด', 'Muslin robes, embroidery, robe cover and cones for the chanting pair' ),
	),
	'kathin-sets'       => array(
		array( 'kathin-set', 'ชุดเครื่องกฐิน ชุดเริ่มต้น', 'Kathina set, starter', '8000', 'ประมาณ 30 รายการขึ้นไป', 'About 30 items or more' ),
		array( 'pillow', 'ชุดเครื่องกฐิน ครบชุด เลือกโทนสีได้', 'Kathina set, complete, choice of colour', '17900', 'มีผ้าไตร ผ้าอาบน้ำ ตาลปัตร ย่าม หมอนอิง เครื่องนอน และสัปทน', 'Robes, bathing cloth, fan, shoulder bag, cushion, bedding and parasol' ),
		array( 'khrop-trai', 'ชุดเครื่องกฐิน ชุดใหญ่จัดเต็ม', 'Kathina set, large', '25000+' ),
	),
	'buddha-statues'    => array(
		array( 'buddha-brass', 'พระพุทธรูปทองเหลืองขัดเงา', 'Polished brass Buddha image', '990', 'หน้าตัก 5 นิ้ว สูง 22 ซม.', '5-inch lap width, 22 cm tall' ),
		array( 'emerald', 'พระแก้ว เรซิ่นปิดทอง', 'Emerald Buddha replica, gilded resin', "หน้าตัก 5 นิ้ว / 5-inch lap width = 950\nหน้าตัก 9 นิ้ว / 9-inch lap width = 3500\nหน้าตัก 12 นิ้ว / 12-inch lap width = 5500\nหน้าตัก 20 นิ้ว / 20-inch lap width = 9500\nหน้าตัก 30 นิ้ว / 30-inch lap width = 19000\nหน้าตัก 40 นิ้ว / 40-inch lap width = 45000" ),
		array( 'buddha-gold', 'พระพุทธเมตตา ทองเหลืองพ่นทอง', 'Phra Phuttha Metta, gold-sprayed brass', '85000', 'หน้าตัก 30 นิ้ว', '30-inch lap width' ),
	),
	'altar-tables'      => array(
		array( 'altar', 'โต๊ะหมู่บูชา หมู่ 7 หน้า 5 กระจังทอง สีโอ๊ค', 'Altar table set of 7, 5-inch tops, gold trim, oak colour', '2700', 'พร้อมชุดด้านข้าง', 'With side pieces' ),
		array( 'altar', 'โต๊ะหมู่บูชา หมู่ 9 หน้า 6 กระจังทอง สีโอ๊คหรือสีไม้', 'Altar table set of 9, 6-inch tops, gold trim, oak or wood colour', '7500', 'พร้อมชุดเทพ', 'With side pieces for deity images' ),
		array( '', 'โต๊ะหมู่บูชา หมู่ 7 หน้า 8 แกะลายพิกุล', 'Altar table set of 7, 8-inch tops, carved phikun pattern', '12500', 'ไม้เบญจพรรณเนื้อแข็ง', 'Mixed hardwood' ),
		array( '', 'โต๊ะหมู่บูชาไม้สักแท้ สีสักน้ำผึ้ง', 'Solid teak altar table, honey teak colour', '21300', 'ขนาด 80-150-120 ซม. แท่นพระ 9x18 นิ้ว', '80-150-120 cm, 9x18 inch image base' ),
	),
	'incense'           => array(
		array( 'incense-set', 'ชุดธูปหอมพร้อมเทียนไข', 'Scented incense and candle set', '15', 'ธูป 9 ดอก เทียน 2 เล่ม', '9 incense sticks and 2 candles' ),
		array( 'incense-pack', 'ชุดธูปเทียน แพ็ก 3 กล่อง', 'Incense and candle set, pack of 3 boxes', '19' ),
		array( 'incense-bulk', 'ธูปถัง เทียนขี้ผึ้ง เทียนเต่ามังกร', 'Bulk incense, beeswax candles, turtle-dragon candles', '', 'ราคาตามความยาว น้ำหนัก และขนาด', 'Price depends on length, weight and size' ),
	),
	'lent-candle'       => array(
		array( 'lent-pair', 'เทียนพรรษาคู่ ขนาดเล็กถึงกลาง ราคาต่อคู่', 'Lent candles, small to medium, price per pair', "แบบทั่วไป / General = 120-300\nเทียนเรียบ เบอร์ 4 ขนาด 4x50 ซม. / Plain No. 4, 4x50 cm = 155\nคู่ขนาด 3, 4 หรือ 8 กก. / 3, 4 or 8 kg pair = 280" ),
		array( 'lent-big', 'เทียนพรรษาต้นใหญ่ หรือแกะสลักลวดลาย ราคาต่อต้น', 'Large or carved Lent candle, price each', '3500-4320+', 'ขนาดถึง 18x180 ซม. ขนาดเล็กลงมา เช่น 8x75 ซม. เริ่มที่หลักร้อยปลาย ราคาตามน้ำหนักและลวดลาย', 'Up to 18x180 cm. Smaller ones such as 8x75 cm start in the high hundreds of baht. Price depends on weight and pattern' ),
		array( 'led-candle', 'ชุดธูปเทียนพรรษาไฟฟ้า สูง 1 เมตร', 'Electric Lent candle and incense set, 1 metre tall', '7500', 'ต้นเทียนทำจากเนื้อเทียนจริง', 'Candle body made of real wax' ),
	),
	'flowers-offerings' => array(
		array( 'flower-tray', 'ดอกไม้ไหว้พระและของถวายทั่วไป', 'Offering flowers and general offerings', '10-2290', 'ดอกไม้สด ดอกไม้ประดิษฐ์ พวงมาลัย แจกัน หรือพานถวาย ราคาตามชนิด', 'Fresh or artificial flowers, garlands, vases or offering trays, priced by type' ),
		array( 'garland', 'พวงมาลัยดอกไม้สดถวายพระ ราคาต่อพวง', 'Fresh flower garland, price each', '250-350', 'ราคาเปลี่ยนตามฤดูกาลและรูปแบบการจัด', 'Price varies with the season and design' ),
		array( 'fresh-flowers', 'ชุดดอกไม้สดถวายพระ', 'Fresh flower offering set', '299', 'สำหรับงานบุญตามโอกาสต่าง ๆ', 'For merit-making on any occasion' ),
		array( '', 'ดอกไม้ธูปเทียน ดอกไม้ผ้า', 'Fabric flowers with incense and candle', '69', 'ดอกไม้ผ้า ธูป เทียน และริบบิ้นทอง ใช้ตักบาตรหรือประดับสังฆทาน', 'Fabric flower, incense, candle and gold ribbon, for almsgiving or decorating offering sets' ),
		array( 'flower-bundle', 'ธูปเทียนกำดอกไม้ 10 ชุด', 'Flower, incense and candle bundles, 10 sets', '50', 'สำหรับไหว้พระและถวายพระ', 'For paying respect and offering to monks' ),
		array( 'event-set', 'แพ็กเกจงานบุญครบวงจร สำหรับ 50 ท่าน', 'Complete merit-making package for 50 guests', '23999', 'พร้อมชุดดอกไม้ธูปเทียนและพานแจกัน', 'With flowers, incense, candles, trays and vases' ),
	),
);
$media = array(); // รูปหนึ่งไฟล์อัปโหลดครั้งเดียว ใช้ซ้ำได้หลายสินค้า
function product_image( $img, $title ) {
	global $media;
	if ( ! isset( $media[ $img ] ) ) {
		$old = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'name' => "product-$img", 'numberposts' => 1, 'lang' => '' ) );
		if ( ! $old ) {
			$old = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'lang' => '', 'meta_query' => array( array( 'key' => '_wp_attached_file', 'value' => "/product-$img.jpg", 'compare' => 'LIKE' ) ) ) );
		}
		if ( $old ) {
			$media[ $img ] = $old[0]->ID;
		} else {
			$tmp = wp_tempnam( $img );
			copy( JIRAWAT_DIR . "assets/products/$img.jpg", $tmp );
			$att = media_handle_sideload( array( 'name' => "product-$img.jpg", 'tmp_name' => $tmp ), 0, $title );
			if ( is_wp_error( $att ) ) {
				stop( "$img: " . $att->get_error_message() );
			}
			$media[ $img ] = $att;
		}
	}
	return $media[ $img ];
}
$n = 0;
foreach ( $data as $slug => $rows ) {
	foreach ( $rows as $i => $row ) {
		list( $img, $th, $en, $price, $note, $note_en ) = array_pad( $row, 6, '' );
		$key = "p2-$slug-" . ( $i + 1 );
		if ( get_posts( array( 'post_type' => 'jw_product', 'post_status' => 'any', 'meta_key' => '_jw_key', 'meta_value' => $key, 'lang' => '' ) ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'jw_product', 'post_status' => 'publish', 'post_author' => 1, 'post_title' => $th, 'menu_order' => 10 + $i, 'meta_input' => array( '_jw_key' => $key, '_jw_en' => $en, '_jw_prices' => $price, '_jw_approx' => '1', '_jw_note' => $note, '_jw_note_en' => $note_en ) ), true );
		if ( is_wp_error( $id ) ) {
			stop( $id->get_error_message() );
		}
		wp_set_object_terms( $id, array( $ids[ $slug ] ), 'jw_product_cat' );
		if ( $img ) {
			set_post_thumbnail( $id, product_image( $img, $th ) );
		}
		$n++;
	}
}
echo "เพิ่มสินค้า $n รายการ\n";

/* ---------- 3) เมนูย่อยสินค้า: ให้ตรงกับ 6 หมวดหลัก ---------- */
foreach ( array( 'navigation' => 'products', 'navigation-en' => 'our-products' ) as $nav => $page ) {
	$e    = 'our-products' === $page;
	$p    = get_posts( array( 'post_type' => 'wp_navigation', 'name' => $nav, 'numberposts' => 1 ) );
	$base = get_permalink( get_page_by_path( $page ) );
	$c    = $p[0]->post_content;
	if ( false !== strpos( $c, '#cat-sangkhathan"' ) ) {
		continue;
	}
	$links = '';
	foreach ( $tree as $slug => $cat ) {
		$links .= '<!-- wp:navigation-link ' . wp_json_encode( array( 'label' => $cat[ $e ? 1 : 0 ], 'url' => $base . '#cat-' . $slug, 'kind' => 'custom' ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " /-->\n";
	}
	$c = preg_replace( '/(?:<!-- wp:navigation-link \{[^\n]*#cat-[^\n]*\/-->\n)+/', str_replace( '$', '\$', $links ), $c, 1, $k );
	if ( 1 !== $k ) {
		stop( "หาเมนูย่อยสินค้าไม่พบ ($nav)" );
	}
	wp_update_post( wp_slash( array( 'ID' => $p[0]->ID, 'post_content' => $c ) ) );
	echo "บันทึกเมนู $nav\n";
}
echo "เสร็จ\n";
