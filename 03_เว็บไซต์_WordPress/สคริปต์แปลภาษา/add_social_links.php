<?php
/**
 * เพิ่ม Instagram และ X แบบเดียวกับ Facebook (หน้าติดต่อเรา และส่วนท้าย ทั้งไทยและอังกฤษ)
 * และเอาหน้าโซเชียลมีเดียจำลองออก (ย้ายไปถังขยะ กู้คืนได้) พร้อมเมนูและปุ่มที่ลิงก์ไปหน้านั้น
 * ตอนนี้ร้านยังไม่มีบัญชี IG และ X จึงลิงก์ไปหน้าแรกของแต่ละแพลตฟอร์ม ได้บัญชีจริงแล้วแก้ 2 บรรทัดนี้แล้วรันใหม่
 * รันซ้ำได้  รัน: php add_social_links.php <โฟลเดอร์เว็บ>
 */
$IG_URL = 'https://www.instagram.com/';
$X_URL  = 'https://x.com/';

$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
kses_remove_filters();
wp_set_current_user( 1 );

/* 1) เอาหน้าจำลองออก */
$demo = array();
foreach ( array( 'social-demo', 'social-media-demo' ) as $slug ) {
	$p = get_page_by_path( $slug );
	if ( $p ) {
		$demo[] = $p->ID;
		wp_trash_post( $p->ID );
		echo "ย้ายไปถังขยะ: $slug\n";
	}
}
foreach ( get_posts( array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'numberposts' => -1, 'lang' => '' ) ) as $nav ) {
	$c = preg_replace( '/<!-- wp:navigation-link \{[^\n]*"url":"[^"]*\/(social-demo|social-media-demo)\/"[^\n]*\/-->\n?/', '', $nav->post_content );
	if ( $c !== $nav->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $nav->ID, 'post_content' => $c ) ) );
		echo "ลบเมนู: {$nav->post_name}\n";
	}
}

/* 2) Instagram และ X ทุกบล็อกโซเชียลที่มี Facebook */
$blocks = get_posts( array( 'post_type' => array( 'page', 'wp_template_part' ), 'post_status' => 'publish', 'numberposts' => -1, 'lang' => '', 's' => 'social-profiles' ) );
foreach ( $blocks as $p ) {
	$c = $p->post_content;
	// ปุ่มไปหน้าจำลอง
	$c = preg_replace( '/\n*<!-- wp:html -->\n<div class="jw-sd-links">.*?<\/div>\n<!-- \/wp:html -->/s', '', $c );
	$c = preg_replace_callback(
		'/<!-- wp:wpzoom-blocks\/social-profiles (\{.*?\}) \/-->/',
		function ( $m ) use ( $IG_URL, $X_URL ) {
			$a = json_decode( $m[1], true );
			if ( ! $a || empty( $a['items'] ) ) {
				return $m[0];
			}
			$fb = null;
			foreach ( $a['items'] as $it ) {
				if ( 'facebook' === ( $it['icon'] ?? '' ) ) {
					$fb = $it;
				}
			}
			if ( ! $fb ) {
				return $m[0];
			}
			$keep = array_values( array_filter( $a['items'], function ( $it ) { return ! in_array( $it['icon'] ?? '', array( 'instagram', 'x' ), true ); } ) );
			$keep[] = array_merge( $fb, array( 'url' => $IG_URL, 'icon' => 'instagram', 'network' => 'Instagram', 'color' => '#E4405F' ) );
			$keep[] = array_merge( $fb, array( 'url' => $X_URL, 'icon' => 'x', 'network' => 'X', 'color' => '#000000' ) );
			$a['items'] = $keep;
			return '<!-- wp:wpzoom-blocks/social-profiles ' . wp_json_encode( $a, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ' /-->';
		},
		$c
	);
	if ( $c !== $p->post_content ) {
		$r = wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $c ) ), true );
		echo is_wp_error( $r ) ? $r->get_error_message() : "แก้แล้ว: {$p->post_title}", "\n";
	} else {
		echo "ไม่เปลี่ยน: {$p->post_title}\n";
	}
}
