<?php
/**
 * สร้างหน้าอังกฤษ + footer อังกฤษ จากเนื้อหาไทยปัจจุบัน และจับคู่ใน Polylang
 * รัน:  php create_english_pages.php <โฟลเดอร์เว็บ jirawat> [--force]
 * หน้าที่มีเนื้อหาอังกฤษอยู่แล้วจะไม่ถูกทับ เว้นแต่ใส่ --force
 */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
$_SERVER['HTTP_HOST']   = 'localhost';
$_SERVER['REQUEST_URI'] = '/jirawat/';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
$force = in_array( '--force', $argv, true );
kses_remove_filters();

$dict = array(
	// ใช้ร่วมกันหลายหน้า
	'ร้านจิรวัส สังฆภัณฑ์ โคราช' => 'Chirawat Monk Supply, Korat',
	'ร้านจิรวัสสังฆภัณฑ์ โคราช' => 'Chirawat Monk Supply, Korat',
	'943 ต.หัวทะเล อ.เมืองนครราชสีมา<br>จ.นครราชสีมา 30000' => '943 Hua Thale Subdistrict, Mueang Nakhon Ratchasima District<br>Nakhon Ratchasima 30000, Thailand',
	'Facebook ร้านจิรวัสสังฆภัณฑ์' => 'Chirawat Monk Supply on Facebook',
	'9:00 น. - 20:30 น. (สามารถโทรติดต่อทางร้านได้เลย)' => 'Open 9:00 a.m. to 8:30 p.m. (feel free to call the shop)',
	'เปิดใน Google Maps' => 'Open in Google Maps',
	'แผนที่ร้านจิรวัสสังฆภัณฑ์' => 'Map to Chirawat Monk Supply',
	'บรรยากาศภายในร้านจิรวัสสังฆภัณฑ์' => 'Inside Chirawat Monk Supply',
	'พระพุทธรูปและโต๊ะหมู่บูชา' => 'Buddha Images and Altar Table Sets',

	// footer
	'จำหน่ายสินค้าสังฆภัณฑ์ผ้าไตรจีวร อัฐบริขาร เครื่องบวช เครื่องกฐินไทยธรรม <br>โต๊ะหมู่บูชา พระประธาน รูปหล่อ' => 'Monastic supplies: triple robe sets, the eight requisites, ordination sets, Kathina sets and offerings for monks, <br>altar table sets, principal Buddha images and cast statues',
	'เว็บไซต์นี้จัดทำเพื่อใช้ในการทำโครงงาน รายวิชา 1101023 และ 1101033 ของ สาขาวิทยาการคอมพิวเตอร์ สำนักวิทยาศาสตร์ มหาวิทยาลัยเทคโนโลยีสุรนารี' => 'This website was created as a project for courses 1101023 and 1101033, School of Computer Science, Institute of Science, Suranaree University of Technology',

	// หน้าแรก
	'หน้าร้านจิรวัสสังฆภัณฑ์ โคราช' => 'Storefront of Chirawat Monk Supply, Korat',
	'ครบทุกงานบุญ<br>ในร้านเดียว' => 'Everything for merit-making,<br>all in one shop',
	'ชุดสังฆทาน ไตรจีวร เครื่องบวช เครื่องกฐิน และของบูชา คัดของที่พระใช้ได้จริง พร้อมคนช่วยจัดให้ตรงพิธีและงบของท่าน' => 'Sanghadana offering sets, triple robe sets, ordination and Kathina supplies, and items for worship. We choose things monks can really use, and help you put together the right set for your ceremony and budget.',
	'ดูคลิปแนะนำร้าน' => 'Watch our shop video',
	'นำทางไปร้าน' => 'Get directions',
	'ร้านสังฆภัณฑ์ย่านหัวทะเล ที่ลูกค้าแวะก่อนไปวัด เพราะรู้ว่าจะได้ของครบ และได้คำแนะนำที่ถูกต้อง' => 'The monastic supply shop in Hua Thale where customers stop on their way to the temple, knowing they will find everything they need and get the right advice',
	'สินค้าครบทุกหมวด' => 'A complete range',
	'ตั้งแต่ธูปเทียน ชุดสังฆทาน ไปจนถึงไตรจีวร อัฐบริขาร ชุดบวช และชุดกฐิน-ผ้าป่า' => 'From incense, candles and Sanghadana offering sets to triple robe sets, the eight requisites, ordination sets, and Kathina and Pha Pa sets',
	'แนะนำด้วยใจ' => 'Heartfelt advice',
	'ไม่แน่ใจว่าต้องเตรียมอะไร ทางร้านช่วยจัดชุดให้ตรงกับพิธีและงบประมาณ' => 'Not sure what to prepare? We will help you put together a set that suits your ceremony and budget',
	'แวะง่าย ใกล้เมือง' => 'Easy to reach, close to town',
	'อยู่ ต.หัวทะเล อ.เมืองนครราชสีมา ซื้อของแล้วไปวัดต่อได้ทันที' => 'Located in Hua Thale, Mueang Nakhon Ratchasima District, so you can shop and go straight on to the temple',
	'ชุดสังฆทานในถังเหลือง' => 'Sanghadana offering sets in yellow buckets',
	'ชุดสังฆทาน จัดตามงบ' => 'Sanghadana Sets for Every Budget',
	'ชุดเล็กสำหรับทำบุญทั่วไป จนถึงชุดใหญ่สำหรับงานพิธี ทุกชุดเลือกของที่พระสงฆ์นำไปใช้ได้จริง' => 'From small sets for everyday merit-making to large sets for ceremonies, every set is made up of items monks can really use',
	'ดูสินค้าทั้งหมด' => 'View all products',
	'พระพุทธรูปหลายปาง โต๊ะหมู่ เชิงเทียน และเครื่องบูชา สำหรับบ้านและสำนักงาน จัดแสดงในตู้ให้เลือกชมได้ใกล้ ๆ' => 'Buddha images in many postures, altar table sets, candle holders and items for worship, for homes and offices, displayed in cabinets so you can view them up close',
	'ติดต่อสอบถาม' => 'Contact us',
	'พระพุทธรูปในตู้กระจก' => 'Buddha images in a glass cabinet',
	'เดินชมร้าน ฟังเรื่องเล่าจากเจ้าของ' => 'Tour the shop and hear the owner’s story',
	'คลิปสั้น 3 นาที พาชมบรรยากาศภายในร้าน และฟังเจ้าของร้านเล่าถึงสินค้าขายดีและลูกค้าที่ผูกพันกันมา' => 'A short 3-minute video that takes you inside the shop, where the owner talks about the best sellers and the customers who have become close to the shop over the years',
	'บรรยากาศภายในร้าน' => 'Inside the Shop',
	'สังฆทานจัดดีมีคุณภาพ ของใช้ประโยชน์ได้จริง' => 'Well-arranged, good-quality Sanghadana sets, with items that are genuinely useful',
	'รีวิวจากลูกค้าบน Google Maps · คะแนนเฉลี่ย 5.0' => 'Customer review on Google Maps (translated from Thai) · Average rating 5.0',
	'แวะมาที่ร้าน' => 'Visit the Shop',

	// เกี่ยวกับร้าน
	'หน้าร้านจิรวัสสังฆภัณฑ์' => 'Storefront of Chirawat Monk Supply',
	'เรื่องของร้าน' => 'Our story',
	'ร้านสังฆภัณฑ์ที่ตั้งใจให้ทุกงานบุญสมบูรณ์' => 'A monastic supply shop dedicated to making every merit-making occasion complete',
	'<strong>ร้านจิรวัสสังฆภัณฑ์ โคราช</strong> (Chirawat Monk Supply) จำหน่ายสินค้าสังฆภัณฑ์และเครื่องใช้ในงานบุญครบวงจร ที่ตำบลหัวทะเล อำเภอเมืองนครราชสีมา ให้บริการทั้งประชาชนทั่วไป หน่วยงาน ชุมชน และพระภิกษุสงฆ์' => '<strong>Chirawat Monk Supply, Korat</strong> sells a full range of monastic supplies and merit-making items in Hua Thale Subdistrict, Mueang Nakhon Ratchasima District, serving the general public, organisations, communities and Buddhist monks',
	'ทางร้านคัดสรรสินค้าที่มีคุณภาพ ใช้ประโยชน์ได้จริงสำหรับพระสงฆ์ และช่วยลูกค้าเตรียมของสำหรับพิธีต่าง ๆ ทั้งถวายสังฆทาน งานบวช งานกฐิน งานผ้าป่า หรือจัดโต๊ะหมู่บูชาที่บ้าน' => 'We select quality products that are genuinely useful to monks, and help customers prepare for all kinds of ceremonies: Sanghadana offerings, ordinations, Kathina and Pha Pa robe-offering ceremonies, or setting up an altar at home',
	'จากบทสัมภาษณ์เจ้าของร้าน' => 'From Our Interview with the Owner',
	'ร้านเปิดให้บริการมาแล้ว' => 'Years in business',
	'เปิดตั้งแต่รุ่นแม่ ตอนนี้ก็ราวๆ 20ปี' => 'Open since the owner’s mother’s generation, about 20 years now',
	'สินค้าขายดีตลอดทั้งปี' => 'Best seller all year round',
	'ผ้าไตร' => 'Triple robe sets',
	'สินค้าที่ถามหาช่วงเทศกาล' => 'In demand during festivals',
	'ธูป เทียน ฯลฯ' => 'Incense, candles, etc.',
	'กลุ่มลูกค้าหลัก' => 'Main customer group',
	'ตั้งแต่ อายุ 20 ปี จนถึง อายุ 60 ปี ++' => 'Ages 20 to over 60',
	'ช่องทางออนไลน์' => 'Online channel',
	'Facebook ของร้าน' => 'The shop’s Facebook page',

	// สินค้า
	'ชุดสังฆทานสำเร็จรูป' => 'Ready-Made Sanghadana Sets',
	'จัดชุดตามงบประมาณ คัดของที่พระใช้ได้จริง ทั้งชุดเล็ก ชุดใหญ่ และชุดถังสังฆทาน' => 'Sets arranged to suit your budget with items monks can really use: small sets, large sets and Sanghadana bucket sets',
	'ไตรจีวรและอัฐบริขาร' => 'Triple Robe Sets and the Eight Requisites',
	'ชุดผ้าไตรเต็ม ไตรจีวร สบง อังสะ บาตร และเครื่องอัฐบริขารครบชุด' => 'Full robe sets, triple robes, lower robes (sabong), shoulder cloths (angsa), alms bowls and complete sets of the eight requisites',
	'เครื่องบวชและเครื่องกฐิน' => 'Ordination and Kathina Supplies',
	'ชุดนาค ชุดบวช ชุดกฐิน ผ้าป่า และของใช้ประกอบพิธี จัดให้ครบตามรายการ' => 'Outfits for ordination candidates (naga), ordination sets, Kathina sets, Pha Pa sets and ceremonial items, all prepared to your list',
	'พระพุทธรูป โต๊ะหมู่ แจกัน เชิงเทียน กระถางธูป สำหรับบ้านและสำนักงาน' => 'Buddha images, altar table sets, vases, candle holders and incense burners for homes and offices',
	'ธูป เทียน และเทียนพรรษา' => 'Incense, Candles and Buddhist Lent Candles',
	'ธูปหอม เทียนขาว เทียนหอม และเทียนพรรษาสำหรับเทศกาลเข้าพรรษา' => 'Scented incense, white candles, scented candles, and Lent candles for Khao Phansa, the start of Buddhist Lent',
	'ดอกไม้และของถวายอื่น ๆ' => 'Flowers and Other Offerings',
	'พวงมาลัย ดอกไม้ประดิษฐ์ ซองปัจจัย และของใช้เบ็ดเตล็ดในงานบุญ' => 'Garlands, artificial flowers, envelopes for monetary offerings, and other merit-making items',
	'ไม่แน่ใจว่าต้องใช้อะไร ให้ร้านช่วยจัด' => 'Not sure what you need? Let us help',
	'โทร 088-479-7541' => 'Call 088-479-7541',
	'ทักทาง Facebook' => 'Message us on Facebook',

	// วิดีโอ
	'ชมบรรยากาศภายในร้านจิรวัสสังฆภัณฑ์ โคราช และฟังเรื่องราวจากเจ้าของร้าน ถึงความตั้งใจในการคัดสรรสินค้าและการดูแลลูกค้าทุกคน' => 'See inside Chirawat Monk Supply, Korat, and hear the owner talk about the care that goes into selecting products and looking after every customer',
	'ภาพบรรยากาศเพิ่มเติม' => 'More Photos of the Shop',

	// รายงาน
	'Dashboard ผลการสำรวจพฤติกรรมและความพึงพอใจของลูกค้าร้านจิรวัสสังฆภัณฑ์ โคราช (รายวิชา 1101033) แบ่งเป็น 4 ส่วน คือ ข้อมูลทั่วไป พฤติกรรมลูกค้า ความพึงพอใจ และข้อเสนอแนะ' => 'Dashboard of the customer behaviour and satisfaction survey for Chirawat Monk Supply, Korat (course 1101033), in four parts: respondent profile, customer behaviour, satisfaction and suggestions',

	// ติดต่อ
	'โทรหาร้าน' => 'Call the shop',
);

// หน้าไทย => array( ชื่ออังกฤษ, slug )
$pages = array(
	'home'     => array( 'Home', 'home-en' ),
	'about'    => array( 'About Us', 'about-us' ),
	'products' => array( 'Our Products', 'our-products' ),
	'video'    => array( 'Shop Video', 'shop-video' ),
	'report'   => array( 'Survey Report', 'survey-report' ),
	'contact'  => array( 'Contact Us', 'contact-us' ),
);

function jw_translate( $html, $dict, $where ) {
	$out = strtr( $html, $dict );
	if ( preg_match_all( '/[\x{0E00}-\x{0E7F}][^<>"]*/u', $out, $m ) ) {
		echo "!! $where ยังมีข้อความไทยที่ไม่ได้แปล:\n   " . implode( "\n   ", array_unique( $m[0] ) ) . "\n";
		exit( 1 );
	}
	return $out;
}

// --only=products ทำเฉพาะหน้านั้น
foreach ( $argv as $arg ) {
	if ( 0 === strpos( $arg, '--only=' ) ) {
		$pages = array_intersect_key( $pages, array( substr( $arg, 7 ) => 1 ) );
	}
}

// 1) สร้างหน้าให้ครบก่อน เพื่อให้รู้ลิงก์ของทุกหน้า
$map = array();
foreach ( $pages as $slug => $p ) {
	$th = get_page_by_path( $slug );
	if ( ! $th ) {
		exit( "ไม่พบหน้า $slug\n" );
	}
	$body = jw_translate( $th->post_content, $dict, $slug );
	$en   = (int) pll_get_post( $th->ID, 'en' );
	$keep = $en && '' !== trim( get_post( $en )->post_content ) && ! $force;
	$map[ $slug ] = compact( 'th', 'en', 'body', 'keep' );
}
foreach ( $map as $slug => &$r ) {
	if ( $r['keep'] ) {
		update_post_meta( $r['en'], '_jirawat_th_page', $r['th']->ID );
		continue;
	}
	$data = array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_title'  => $pages[ $slug ][0],
		'post_name'   => $pages[ $slug ][1],
		'post_author' => $r['th']->post_author,
		'menu_order'  => $r['th']->menu_order,
	);
	if ( $r['en'] ) {
		$data['ID'] = $r['en'];
	}
	$id = wp_insert_post( wp_slash( $data ), true );
	if ( is_wp_error( $id ) ) {
		exit( $id->get_error_message() . "\n" );
	}
	$r['en'] = $id;
	pll_set_post_language( $id, 'en' );
	pll_save_post_translations( array( 'th' => $r['th']->ID, 'en' => $id ) );
	update_post_meta( $id, '_jirawat_th_page', $r['th']->ID );
	$tpl = get_post_meta( $r['th']->ID, '_wp_page_template', true );
	$tpl ? update_post_meta( $id, '_wp_page_template', $tpl ) : delete_post_meta( $id, '_wp_page_template' );
}
unset( $r );
PLL()->options->set( 'redirect_lang', true ); // หน้าแรกอังกฤษใช้ /en/ แทน /en/home-en/
PLL()->options->save();
PLL()->model->clean_languages_cache();
flush_rewrite_rules();

// 2) ใส่เนื้อหา พร้อมเปลี่ยนลิงก์ภายในให้ไปหน้าอังกฤษ
$links = array();
foreach ( $map as $slug => $r ) {
	if ( 'home' !== $slug ) {
		$links[ 'href="http://localhost/jirawat/' . $slug . '/"' ] = 'href="http://localhost/jirawat/en/' . get_post( $r['en'] )->post_name . '/"';
	}
}
foreach ( $map as $slug => $r ) {
	if ( $r['keep'] ) {
		echo "ข้าม $slug (มีเนื้อหาอังกฤษอยู่แล้ว)\n";
		continue;
	}
	wp_update_post( wp_slash( array( 'ID' => $r['en'], 'post_content' => strtr( $r['body'], $links ) ) ) );
	echo "$slug -> {$r['en']} " . get_permalink( $r['en'] ) . "\n";
}

// 3) footer อังกฤษ
$theme = get_stylesheet();
$src   = get_block_template( $theme . '//footer', 'wp_template_part' );
$old   = get_block_template( $theme . '//footer-en', 'wp_template_part' );
if ( ! $old || ( $force && count( $pages ) > 1 ) ) {
	$data = array(
		'post_type'    => 'wp_template_part',
		'post_status'  => 'publish',
		'post_name'    => 'footer-en',
		'post_title'   => 'Footer (English)',
		'post_content' => strtr( jw_translate( $src->content, $dict, 'footer' ), $links ),
	);
	if ( $old && $old->wp_id ) {
		$data['ID'] = $old->wp_id;
	}
	$id = wp_insert_post( wp_slash( $data ), true );
	wp_set_object_terms( $id, $theme, 'wp_theme' );
	wp_set_object_terms( $id, 'footer', 'wp_template_part_area' );
	echo "footer-en -> $id\n";
}

// 4) ชื่อเว็บและคำโปรยภาษาอังกฤษ (แก้ต่อได้ที่ ภาษา > Translations)
$en_lang = PLL()->model->get_language( 'en' );
$mo      = new PLL_MO();
$mo->import_from_db( $en_lang );
$raw = function ( $name ) {
	global $wpdb;
	return $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM $wpdb->options WHERE option_name = %s", $name ) );
};
$mo->add_entry( $mo->make_entry( $raw( 'blogname' ), 'Chirawat Monk Supply, Korat' ) );
$mo->add_entry( $mo->make_entry( $raw( 'blogdescription' ), 'Everything in monastic supplies: Sanghadana offering sets, ordination sets and Kathina sets in the heart of Korat' ) );
$mo->export_to_db( $en_lang );
echo "เสร็จ\n";
