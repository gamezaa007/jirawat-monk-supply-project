<?php
/**
 * เพิ่ม "การติดต่อสถานประกอบการ" ใน dropdown ของเมนู "เกี่ยวกับร้าน" ทั้งไทยและอังกฤษ (รันซ้ำได้)
 * รัน: php add_business_contact_menu.php <โฟลเดอร์เว็บ>
 */
$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
kses_remove_filters();

foreach ( array(
	'navigation'    => array( 'การติดต่อสถานประกอบการ', 'about' ),
	'navigation-en' => array( 'Business Contact', 'about-us' ),
) as $slug => list( $label, $page_slug ) ) {
	$nav  = get_posts( array( 'post_type' => 'wp_navigation', 'name' => $slug, 'post_status' => 'publish', 'numberposts' => 1, 'lang' => '' ) );
	$page = get_page_by_path( $page_slug );
	if ( ! $nav || ! $page || false === strpos( $page->post_content, 'id="business-contact"' ) ) {
		echo "ไม่พบเมนูหรือหัวข้อ: $slug\n";
		continue;
	}
	// ลบของเดิมก่อน แล้วใส่ใหม่ก่อนรายการสุดท้าย (ผู้จัดทำเว็บไซต์) ของเมนูย่อยชุดแรก
	$c    = preg_replace( '/<!-- wp:navigation-link \{[^\n]*#business-contact[^\n]*\/-->\n+/', '', $nav[0]->post_content );
	$end  = strpos( $c, '<!-- /wp:navigation-submenu -->' );
	$pos  = strrpos( substr( $c, 0, $end ), '<!-- wp:navigation-link ' );
	$link = '<!-- wp:navigation-link ' . wp_json_encode( array( 'label' => $label, 'url' => get_permalink( $page ) . '#business-contact', 'kind' => 'custom' ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " /-->\n";
	$c    = substr( $c, 0, $pos ) . $link . substr( $c, $pos );
	$r   = wp_update_post( wp_slash( array( 'ID' => $nav[0]->ID, 'post_content' => $c ) ), true );
	echo is_wp_error( $r ) ? $r->get_error_message() : "เพิ่มแล้ว: $slug", "\n";
}
