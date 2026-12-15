<?php
/**
 * เพิ่มส่วนที่ข้อกำหนดรายวิชาต้องการ ทั้งไทยและอังกฤษ
 *   เมนู 2 ระดับ · banner สไลด์ (MetaSlider) · ข่าวสาร · โซเชียล (WPZOOM) · ราคา/บริการ · หน้าเครดิต
 * รัน:  php build_course_requirements.php <โฟลเดอร์เว็บ jirawat>
 * ต้องรัน create_english_pages.php และเปิดปลั๊กอินครบก่อน / รันซ้ำได้ ส่วนที่มีแล้วจะถูกข้าม
 */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
$_SERVER['HTTP_HOST']   = 'localhost';
$_SERVER['REQUEST_URI'] = '/jirawat/';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
kses_remove_filters();
wp_set_current_user( 1 );

const JW_FB = 'https://www.facebook.com/profile.php?id=100057257358453';
$BASE = 'http://localhost/jirawat/';
require __DIR__ . '/content_news.php';

/* ---------- ตัวช่วยสร้างบล็อก ---------- */
function p( $t, $c = '' ) {
	return '<!-- wp:paragraph' . ( $c ? ' {"className":"' . $c . '"}' : '' ) . " -->\n<p" . ( $c ? ' class="' . $c . '"' : '' ) . ">$t</p>\n<!-- /wp:paragraph -->\n\n";
}
function h( $t, $l = 2 ) {
	return '<!-- wp:heading' . ( 2 !== $l ? ' {"level":' . $l . '}' : '' ) . " -->\n<h$l class=\"wp-block-heading\">$t</h$l>\n<!-- /wp:heading -->\n\n";
}
function ul( $items, $ordered = false ) {
	$t = $ordered ? 'ol' : 'ul';
	$o = '<!-- wp:list' . ( $ordered ? ' {"ordered":true}' : '' ) . " -->\n<$t class=\"wp-block-list\">";
	foreach ( $items as $i ) {
		$o .= "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->\n\n";
	}
	return rtrim( $o ) . "</$t>\n<!-- /wp:list -->\n\n";
}
function group( $inner, $class, $align = 'wide', $id = '' ) {
	return '<!-- wp:group {"align":"' . $align . '","className":"' . $class . '","layout":{"type":"constrained"}} -->' . "\n<div" . ( $id ? " id=\"$id\"" : '' ) . " class=\"wp-block-group align$align $class\">" . rtrim( $inner ) . "</div>\n<!-- /wp:group -->\n\n";
}
function button( $label, $url ) {
	return "<!-- wp:buttons {\"layout\":{\"type\":\"flex\",\"justifyContent\":\"center\"}} -->\n<div class=\"wp-block-buttons\"><!-- wp:button {\"className\":\"is-style-outline\"} -->\n<div class=\"wp-block-button is-style-outline\"><a class=\"wp-block-button__link wp-element-button\" href=\"$url\">$label</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->\n\n";
}
function table( $head, $rows ) {
	$o = "<!-- wp:table {\"className\":\"jw-price\"} -->\n<figure class=\"wp-block-table jw-price\"><table class=\"has-fixed-layout\"><thead><tr>";
	foreach ( $head as $c ) {
		$o .= "<th>$c</th>";
	}
	$o .= '</tr></thead><tbody>';
	foreach ( $rows as $r ) {
		$o .= '<tr><td>' . implode( '</td><td>', $r ) . '</td></tr>';
	}
	return $o . "</tbody></table></figure>\n<!-- /wp:table -->\n\n";
}
function news_cards( $count, $inherit = false ) {
	$q  = array( 'perPage' => $count, 'pages' => 0, 'offset' => 0, 'postType' => 'post', 'order' => 'desc', 'orderBy' => 'date', 'author' => '', 'search' => '', 'exclude' => array(), 'sticky' => '', 'inherit' => $inherit );
	$o  = '<!-- wp:query {"queryId":' . ( $inherit ? 21 : 10 + $count ) . ',"query":' . wp_json_encode( $q ) . ",\"align\":\"wide\",\"className\":\"jw-news\"} -->\n<div class=\"wp-block-query alignwide jw-news\"><!-- wp:post-template {\"layout\":{\"type\":\"grid\",\"columnCount\":3}} -->\n";
	$o .= "<!-- wp:group {\"className\":\"jw-news-card\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group jw-news-card\"><!-- wp:post-featured-image {\"isLink\":true,\"aspectRatio\":\"3/2\",\"sizeSlug\":\"large\"} /-->\n\n";
	$o .= "<!-- wp:group {\"className\":\"jw-news-meta\",\"layout\":{\"type\":\"flex\",\"flexWrap\":\"wrap\"}} -->\n<div class=\"wp-block-group jw-news-meta\"><!-- wp:post-terms {\"term\":\"category\"} /-->\n\n<!-- wp:post-date {\"format\":\"j F Y\"} /--></div>\n<!-- /wp:group -->\n\n";
	$o .= "<!-- wp:post-title {\"isLink\":true,\"level\":3,\"className\":\"jw-news-title\"} /-->\n\n<!-- wp:post-excerpt {\"excerptLength\":100} /--></div>\n<!-- /wp:group -->\n<!-- /wp:post-template -->";
	if ( $count > 3 ) {
		$o .= "\n\n<!-- wp:query-pagination {\"layout\":{\"type\":\"flex\",\"justifyContent\":\"center\"}} -->\n<!-- wp:query-pagination-previous /-->\n\n<!-- wp:query-pagination-numbers /-->\n\n<!-- wp:query-pagination-next /-->\n<!-- /wp:query-pagination -->";
	}
	return $o . "</div>\n<!-- /wp:query -->\n\n";
}

/* ---------- ตัวช่วยบันทึก ---------- */
function stop( $msg ) {
	echo "หยุด: $msg\n";
	exit( 1 );
}
function save_content( $id, $content, $extra = array() ) {
	$r = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $content ) + $extra ), true );
	if ( is_wp_error( $r ) ) {
		stop( "บันทึก $id ไม่ได้: " . $r->get_error_message() );
	}
}
function swap( $html, $find, $new, $what ) {
	if ( 1 !== substr_count( $html, $find ) ) {
		stop( "หาตำแหน่ง '$what' ไม่พบหรือมีหลายที่" );
	}
	return str_replace( $find, $new, $html );
}
function lit( $s ) { // ข้อความสำหรับใช้เป็นตัวแทนที่ใน preg_replace
	return str_replace( array( '\\', '$' ), array( '\\\\', '\$' ), $s );
}
/** สร้างหน้า/ข่าวคู่ไทย-อังกฤษ คืนค่า array( th => id, en => id ) */
function pair( $type, $slugs, $titles, $bodies, $args = array() ) {
	$ids = array();
	foreach ( array( 'th', 'en' ) as $l ) {
		$old = get_page_by_path( $slugs[ $l ], OBJECT, $type );
		if ( $old ) {
			$ids[ $l ] = $old->ID;
			continue;
		}
		$data = array( 'post_type' => $type, 'post_status' => 'publish', 'post_author' => 1, 'post_name' => $slugs[ $l ], 'post_title' => $titles[ $l ], 'post_content' => $bodies[ $l ], 'comment_status' => 'closed', 'ping_status' => 'closed' );
		if ( isset( $args['excerpt'] ) ) {
			$data['post_excerpt'] = $args['excerpt'][ $l ];
			$data['post_date']    = $args['date'];
		}
		$id = wp_insert_post( wp_slash( $data ), true );
		if ( is_wp_error( $id ) ) {
			stop( $id->get_error_message() );
		}
		pll_set_post_language( $id, $l );
		if ( isset( $args['cat'] ) ) {
			wp_set_post_categories( $id, array( $args['cat'][ $l ] ) );
			set_post_thumbnail( $id, $args['thumb'] );
		}
		$ids[ $l ] = $id;
		echo "สร้าง $type {$slugs[$l]} -> $id\n";
	}
	pll_save_post_translations( $ids );
	if ( 'page' === $type ) {
		update_post_meta( $ids['en'], '_jirawat_th_page', $ids['th'] );
	}
	return $ids;
}
function media( $file, $title ) {
	jirawat_import_asset( $file, $title );
	$a = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_jirawat_asset', 'meta_value' => $file, 'numberposts' => 1, 'lang' => '' ) );
	if ( ! $a ) {
		stop( "ไม่พบรูป $file" );
	}
	return $a[0]->ID;
}

$PG = array();
foreach ( array( 'home', 'about', 'products', 'video', 'report', 'contact' ) as $s ) {
	$th       = get_page_by_path( $s );
	$PG[ $s ] = array( 'th' => $th->ID, 'en' => (int) pll_get_post( $th->ID, 'en' ) );
	if ( ! $PG[ $s ]['en'] ) {
		stop( "หน้า $s ไม่มีคู่ภาษาอังกฤษ" );
	}
}
$url = function ( $s, $l ) use ( &$PG, $BASE ) {
	$b = $BASE . ( 'en' === $l ? 'en/' : '' );
	return 'home' === $s ? $b : $b . get_post( $PG[ $s ][ $l ] )->post_name . '/';
};
$img = array(
	'b1'     => media( 'banner_1.jpg', 'Banner หน้าร้าน' ),
	'b2'     => media( 'banner_2.jpg', 'Banner ชุดสังฆทาน' ),
	'b3'     => media( 'banner_3.jpg', 'Banner พระพุทธรูป' ),
	'b4'     => media( 'banner_4.jpg', 'Banner ภายในร้าน' ),
	'robes'  => media( 'photo_07.jpg', 'photo_07' ),
	'kathin' => media( 'photo_04.jpg', 'photo_04' ),
);

/* ---------- 1) หมวดข่าว + ข่าว ---------- */
$CAT = array();
foreach ( jw_categories() as $k => $v ) {
	foreach ( $v as $l => $c ) {
		$t = get_term_by( 'slug', $c[1], 'category' );
		if ( $t ) {
			$CAT[ $k ][ $l ] = $t->term_id;
			continue;
		}
		$r = wp_insert_term( $c[0], 'category', array( 'slug' => $c[1] ) );
		if ( is_wp_error( $r ) ) {
			stop( $r->get_error_message() );
		}
		pll_set_term_language( $r['term_id'], $l );
		$CAT[ $k ][ $l ] = $r['term_id'];
	}
	pll_save_term_translations( $CAT[ $k ] );
}
$now = current_time( 'timestamp' );
foreach ( jw_news( $url ) as $i => $n ) {
	pair( 'post', $n['slug'], $n['title'], $n['body'], array( 'cat' => $CAT[ $n['cat'] ], 'thumb' => $img[ $n['img'] ], 'excerpt' => $n['excerpt'], 'date' => gmdate( 'Y-m-d H:i:s', $now - 600 - $i * 60 ) ) );
}

/* ---------- 2) หน้าข่าวสาร และหน้าเครดิต ---------- */
$PG['news'] = pair( 'page', array( 'th' => 'news', 'en' => 'latest-news' ), array( 'th' => 'ข่าวสาร', 'en' => 'News' ), array(
	'th' => group( p( 'ข่าวประชาสัมพันธ์ กำหนดการวันสำคัญ และสาระน่ารู้สำหรับคนเตรียมงานบุญ', 'jw-lead' ) . news_cards( 9 ), 'jw-page-intro' ),
	'en' => group( p( 'Announcements, important dates and useful guides for merit-making', 'jw-lead' ) . news_cards( 9 ), 'jw-page-intro' ),
) );
$PG['credits'] = pair( 'page', array( 'th' => 'credits', 'en' => 'website-credits' ), array( 'th' => 'ผู้จัดทำเว็บไซต์', 'en' => 'Website Credits' ), array( 'th' => group( jw_credits( 'th' ), 'jw-page-intro jw-prose' ), 'en' => group( jw_credits( 'en' ), 'jw-page-intro jw-prose' ) ) );

/* ---------- 3) Banner ---------- */
$SL = get_option( 'jirawat_sliders', array() );
foreach ( jw_slides( $url ) as $l => $list ) {
	if ( ! empty( $SL[ $l ] ) && get_post( $SL[ $l ] ) ) {
		continue;
	}
	$e  = 'en' === $l;
	$id = wp_insert_post( array( 'post_type' => 'ml-slider', 'post_status' => 'publish', 'post_title' => $e ? 'Home banner (English)' : 'Banner หน้าแรก (ไทย)' ) );
	update_post_meta( $id, 'ml-slider_settings', array_merge( MetaSlider_Slideshow_Settings::defaults(), array(
		'title' => get_the_title( $id ), 'type' => 'flex', 'width' => 2000, 'height' => 1000, 'effect' => 'fade', 'delay' => 6500, 'animationSpeed' => 900,
		'fullWidth' => 'true', 'links' => 'true', 'navigation' => 'true', 'autoPlay' => 'true', 'hoverPause' => 'true', 'smartCrop' => 'false', 'pausePlay' => 'true',
		'prevText' => $e ? 'Previous' : 'ก่อนหน้า', 'nextText' => $e ? 'Next' : 'ถัดไป', 'playText' => $e ? 'Play' : 'เล่น', 'pauseText' => $e ? 'Pause' : 'หยุด',
	) ) );
	$maker = new MetaImageSlide();
	foreach ( $list as $i => $s ) {
		$r = $maker->add_slide( $id, array( 'id' => $img[ $s[0] ], 'type' => 'image' ) );
		if ( is_wp_error( $r ) ) {
			stop( $r->get_error_message() );
		}
		$sid = $r['slide_id'];
		$tag = 0 === $i ? 'h1' : 'h2';
		wp_update_post( wp_slash( array( 'ID' => $sid, 'menu_order' => $i, 'post_excerpt' => "<$tag class=\"jw-slide-title\">{$s[1]}</$tag><p class=\"jw-slide-lead\">{$s[2]}</p><p><a class=\"jw-slide-btn\" href=\"{$s[4]}\">{$s[3]}</a></p>" ) ) );
		update_post_meta( $sid, 'ml-slider_caption_source', 'override' );
		update_post_meta( $sid, '_wp_attachment_image_alt', $s[5] );
		foreach ( array( 'title', 'alt', 'caption' ) as $f ) {
			delete_post_meta( $sid, "ml-slider_inherit_image_$f" );
		}
	}
	$SL[ $l ] = $id;
	echo "banner $l -> $id\n";
}
update_option( 'jirawat_sliders', $SL );

/* ---------- 4) หน้าแรก: banner + ข่าวล่าสุด ---------- */
foreach ( array( 'th', 'en' ) as $l ) {
	$id = $PG['home'][ $l ];
	$o  = get_post( $id )->post_content;
	$c  = $o;
	if ( false === strpos( $c, 'jw-banner' ) ) {
		$b = "<!-- wp:group {\"align\":\"full\",\"className\":\"jw-banner\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group alignfull jw-banner\"><!-- wp:shortcode -->\n[metaslider id=\"{$SL[$l]}\"]\n<!-- /wp:shortcode --></div>\n<!-- /wp:group -->";
		$c = preg_replace( '/<!-- wp:cover \{.*?<!-- \/wp:cover -->/s', lit( $b ), $c, 1, $n );
		if ( 1 !== $n ) {
			stop( "ไม่พบ banner เดิมในหน้าแรก $l" );
		}
	}
	if ( false === strpos( $c, 'jw-home-news' ) ) {
		$pos = strpos( $c, '<!-- wp:media-text' );
		if ( ! $pos ) {
			stop( 'หาตำแหน่งข่าวในหน้าแรกไม่พบ' );
		}
		$news = group( h( 'th' === $l ? 'ข่าวสารล่าสุด' : 'Latest News' ) . news_cards( 3 ) . button( 'th' === $l ? 'ดูข่าวทั้งหมด' : 'View all news', $url( 'news', $l ) ), 'jw-home-news' );
		$c    = substr( $c, 0, $pos ) . $news . substr( $c, $pos );
	}
	if ( $c !== $o ) {
		save_content( $id, $c );
		echo "หน้าแรก $l\n";
	}
}

/* ---------- 5) สินค้าและบริการ ---------- */
$anchors = array( 'photo_06' => 'sangkhathan', 'photo_07' => 'robes', 'photo_04' => 'ordination-kathin', 'photo_09' => 'buddha-images', 'photo_11' => 'incense-candles', 'photo_13' => 'flowers' );
foreach ( array( 'th', 'en' ) as $l ) {
	$e  = 'en' === $l;
	$id = $PG['products'][ $l ];
	$c  = get_post( $id )->post_content;
	if ( false !== strpos( $c, 'id="price-list"' ) ) {
		continue;
	}
	foreach ( $anchors as $ph => $a ) {
		$c = preg_replace( '/(<!-- wp:media-text [^\n]*-->\s*<div) (class="wp-block-media-text(?:(?!<!-- \/wp:media-text).)*?' . $ph . '\.jpg)/s', '$1 id="' . $a . '" $2', $c, 1, $n );
		if ( 1 !== $n ) {
			stop( "ไม่พบสินค้า $ph ($l)" );
		}
	}
	$rows = array();
	foreach ( jw_prices() as $r ) {
		$rows[] = array( $r[ $e ? 1 : 0 ], $r[2] );
	}
	$add = group( h( $e ? 'Kathina Items and Starting Prices' : 'รายการเครื่องกฐินและราคาเริ่มต้น' ) . table( $e ? array( 'Item', 'From (baht)' ) : array( 'รายการ', 'ราคาเริ่มต้น (บาท)' ), $rows ) . p( $e ? 'Prices vary by model and size. Please confirm the latest price with the shop before ordering.' : 'ราคาขึ้นอยู่กับรุ่นและขนาด โปรดยืนยันราคาล่าสุดกับทางร้านก่อนสั่งซื้อ', 'jw-note' ), 'jw-band-paper jw-prices', 'full', 'price-list' );
	$f   = '<div class="jw-features alignwide">';
	foreach ( jw_services( $l ) as $s ) {
		$f .= '<div class="jw-feature">' . jirawat_icon( $s[0] ) . "<h3>{$s[1]}</h3><p>{$s[2]}</p></div>";
	}
	$add .= group( h( $e ? 'Our Services' : 'บริการของร้าน' ) . "<!-- wp:html -->\n$f</div>\n<!-- /wp:html -->\n", 'jw-services', 'wide', 'services' );
	$mark = '<!-- wp:group {"align":"full","className":"jw-band-dark jw-cta"';
	save_content( $id, swap( $c, $mark, $add . $mark, 'ปุ่มติดต่อท้ายหน้าสินค้า' ), array( 'post_title' => $e ? 'Products and Services' : 'สินค้าและบริการ' ) );
	echo "สินค้า $l\n";
}

/* ---------- 6) เกี่ยวกับร้าน + ติดต่อเรา ---------- */
$flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
$share = '<!-- wp:wpzoom-blocks/social-sharing {"platforms":[{"id":"facebook","name":"Facebook","enabled":true,"color":"#0866FF"},{"id":"x","name":"X","enabled":true,"color":"#000000"},{"id":"threads","name":"Threads","enabled":true,"color":"#000000"},{"id":"email","name":"Email","enabled":true,"color":"#7A2416"}],"align":"center"} /-->' . "\n\n";
$prof  = function ( $l ) use ( $flags ) {
	return '<!-- wp:wpzoom-blocks/social-profiles ' . wp_json_encode( array(
		'items'      => array( array( 'url' => JW_FB, 'iconKit' => 'socicon', 'icon' => 'facebook', 'network' => 'Facebook', 'text' => 'en' === $l ? 'Chirawat Monk Supply' : 'ร้านจิรวัสสังฆภัณฑ์', 'color' => '#0866FF' ) ),
		'ctaText'    => 'en' === $l ? 'Follow' : 'ติดตาม',
		'showCounts' => false,
	), $flags ) . " /-->\n\n";
};
foreach ( array( 'th', 'en' ) as $l ) {
	$e = 'en' === $l;
	$c = get_post( $PG['about'][ $l ] )->post_content;
	if ( false === strpos( $c, 'id="interview"' ) ) {
		$c = swap( $c, '<div class="wp-block-group alignfull jw-band-paper">', '<div id="interview" class="wp-block-group alignfull jw-band-paper">', 'บทสัมภาษณ์' );
		$c = preg_replace( '/<div class="wp-block-media-text/', '<div id="story" class="wp-block-media-text', $c, 1 );
		save_content( $PG['about'][ $l ], $c );
	}
	$c = get_post( $PG['contact'][ $l ] )->post_content;
	if ( false === strpos( $c, 'id="social"' ) ) {
		$c = swap( $c, '<iframe class="jw-map"', '<iframe id="map" class="jw-map"', 'แผนที่' );
		$c = rtrim( $c ) . "\n\n" . group( h( $e ? 'Social Media' : 'โซเชียลมีเดีย' ) . $prof( $l ) . h( $e ? 'Share This Website' : 'แชร์เว็บไซต์นี้', 3 ) . $share, 'jw-band-paper jw-social', 'full', 'social' );
		save_content( $PG['contact'][ $l ], $c );
		echo "ติดต่อ $l\n";
	}
}
if ( ! get_posts( array( 'post_type' => 'wpzoom-sharing', 'numberposts' => 1 ) ) ) {
	$sid = wp_insert_post( wp_slash( array( 'post_type' => 'wpzoom-sharing', 'post_status' => 'publish', 'post_title' => 'ปุ่มแชร์ท้ายข่าว', 'post_content' => $share ) ) );
	update_post_meta( $sid, '_wpzoom_sharing_position', 'bottom' );
	update_post_meta( $sid, '_wpzoom_sharing_post_types', array( 'post' ) );
}

/* ---------- 7) เมนู 2 ระดับ (ไทย = navigation เดิม, อังกฤษ = navigation-en) ---------- */
$nav = function ( $l ) use ( $url, &$PG, $CAT, $flags ) {
	$i    = 'en' === $l ? 1 : 0;
	$item = function ( $m ) use ( $url, $PG, $CAT, $l, $i ) {
		$label = $m[ $i ];
		if ( isset( $CAT[ $m[2] ] ) ) {
			$id = $CAT[ $m[2] ][ $l ];
			return array( 'label' => $label, 'type' => 'category', 'id' => $id, 'url' => get_term_link( $id, 'category' ), 'kind' => 'taxonomy' );
		}
		if ( ! empty( $m[3] ) ) {
			return array( 'label' => $label, 'url' => $url( $m[2], $l ) . $m[3], 'kind' => 'custom' );
		}
		$a = array( 'label' => $label, 'type' => 'page', 'id' => $PG[ $m[2] ][ $l ], 'url' => $url( $m[2], $l ), 'kind' => 'post-type' );
		return 'report' === $m[2] ? $a + array( 'className' => 'jw-nav-report' ) : $a;
	};
	$o = '';
	foreach ( jw_menu() as $n ) {
		$j = wp_json_encode( $item( $n ), $flags );
		if ( empty( $n['sub'] ) ) {
			$o .= "<!-- wp:navigation-link $j /-->\n\n";
			continue;
		}
		$o .= "<!-- wp:navigation-submenu $j -->\n";
		foreach ( $n['sub'] as $s ) {
			$o .= '<!-- wp:navigation-link ' . wp_json_encode( $item( $s ), $flags ) . " /-->\n";
		}
		$o .= "<!-- /wp:navigation-submenu -->\n\n";
	}
	return $o;
};
$navs = get_posts( array( 'post_type' => 'wp_navigation', 'name' => 'navigation', 'numberposts' => 1 ) );
if ( false === strpos( $navs[0]->post_content, 'navigation-submenu' ) ) {
	save_content( $navs[0]->ID, $nav( 'th' ), array( 'post_title' => 'เมนูหลัก (ไทย)' ) );
}
if ( ! get_posts( array( 'post_type' => 'wp_navigation', 'name' => 'navigation-en', 'numberposts' => 1 ) ) ) {
	wp_insert_post( wp_slash( array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'post_name' => 'navigation-en', 'post_title' => 'Main menu (English)', 'post_content' => $nav( 'en' ) ) ) );
}

/* ---------- 8) footer: โซเชียล + ลิงก์เครดิต ---------- */
foreach ( array( 'th' => 'footer', 'en' => 'footer-en' ) as $l => $slug ) {
	$f = get_block_template( get_stylesheet() . '//' . $slug, 'wp_template_part' );
	$c = $f->content;
	if ( false !== strpos( $c, 'social-profiles' ) ) {
		continue;
	}
	$c = preg_replace( '/<li><svg(?:(?!<\/li>).)*facebook\.com(?:(?!<\/li>).)*<\/li>/s', '', $c, 1 );
	$c = preg_replace( '/(<!-- \/wp:paragraph -->)(<\/div>\s*<!-- \/wp:column -->)/', "$1\n\n" . lit( rtrim( $prof( $l ) ) ) . '$2', $c, 1, $n );
	if ( 1 !== $n ) {
		stop( "หาตำแหน่งโซเชียลใน $slug ไม่พบ" );
	}
	$c = preg_replace( '/(<p class="jw-footer-note">(?:(?!<\/p>).)*)(<\/p>)/s', '$1 · <a href="' . $url( 'credits', $l ) . '">' . ( 'en' === $l ? 'Website credits' : 'ผู้จัดทำเว็บไซต์' ) . '</a>$2', $c, 1 );
	save_content( $f->wp_id, $c );
	echo "$slug\n";
}

/* ---------- 9) แม่แบบหน้าข่าว และหน้าหมวดข่าว ---------- */
$wrap = function ( $inner ) {
	return "<!-- wp:template-part {\"slug\":\"header\",\"area\":\"header\",\"tagName\":\"header\"} /-->\n\n<!-- wp:group {\"tagName\":\"main\",\"align\":\"full\",\"className\":\"jw-archive\",\"layout\":{\"type\":\"constrained\"}} -->\n<main class=\"wp-block-group alignfull jw-archive\">" . rtrim( $inner ) . "</main>\n<!-- /wp:group -->\n\n<!-- wp:template-part {\"slug\":\"footer\",\"area\":\"footer\",\"tagName\":\"footer\"} /-->";
};
$single  = "<!-- wp:post-title {\"textAlign\":\"center\",\"level\":1} /-->\n\n<!-- wp:group {\"className\":\"jw-news-meta\",\"layout\":{\"type\":\"flex\",\"justifyContent\":\"center\"}} -->\n<div class=\"wp-block-group jw-news-meta\"><!-- wp:post-terms {\"term\":\"category\"} /-->\n\n<!-- wp:post-date {\"format\":\"j F Y\"} /--></div>\n<!-- /wp:group -->\n\n";
$single .= "<!-- wp:post-featured-image {\"align\":\"wide\",\"aspectRatio\":\"2/1\",\"sizeSlug\":\"full\",\"className\":\"jw-news-cover\"} /-->\n\n<!-- wp:post-content {\"className\":\"jw-prose\",\"layout\":{\"type\":\"constrained\"}} /-->\n\n";
$single .= "<!-- wp:group {\"className\":\"jw-post-nav\",\"layout\":{\"type\":\"flex\",\"justifyContent\":\"space-between\",\"flexWrap\":\"wrap\"}} -->\n<div class=\"wp-block-group jw-post-nav\"><!-- wp:post-navigation-link {\"type\":\"previous\",\"label\":\" \",\"showTitle\":true,\"arrow\":\"arrow\"} /-->\n\n<!-- wp:post-navigation-link {\"label\":\" \",\"showTitle\":true,\"arrow\":\"arrow\"} /--></div>\n<!-- /wp:group -->";
foreach ( array(
	'archive' => array( 'หมวดข่าว', "<!-- wp:query-title {\"type\":\"archive\",\"textAlign\":\"center\",\"showPrefix\":false} /-->\n\n" . news_cards( 9, true ) ),
	'single'  => array( 'หน้าอ่านข่าว', $single ),
) as $slug => $t ) {
	$x = get_block_template( get_stylesheet() . '//' . $slug );
	if ( $x && $x->wp_id ) {
		continue;
	}
	$id = wp_insert_post( wp_slash( array( 'post_type' => 'wp_template', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $t[0], 'post_content' => $wrap( $t[1] ) ) ) );
	wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );
	echo "template $slug -> $id\n";
}
flush_rewrite_rules();
echo "เสร็จ\n";
