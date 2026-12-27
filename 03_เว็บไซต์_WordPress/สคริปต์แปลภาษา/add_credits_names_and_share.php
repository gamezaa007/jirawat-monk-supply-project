<?php
/**
 * 1) (ย้ายไป add_member_cards.php)
 * 2) ใส่ปุ่มแชร์เว็บไซต์ในหน้าติดต่อเรา (ไทย) ให้ตรงกับหน้าอังกฤษ
 * รันซ้ำได้  รัน: php add_credits_names_and_share.php <โฟลเดอร์เว็บ>
 */
$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
kses_remove_filters();
wp_set_current_user( 1 );

function jw_save( $id, $c, $label ) {
	$r = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $c ) ), true );
	echo is_wp_error( $r ) ? $r->get_error_message() : "แก้แล้ว: $label", "\n";
}

/* ---------- 1) ชื่อสมาชิก: ย้ายไปทำใน add_member_cards.php (การ์ดสมาชิกพร้อมรูป ทั้งไทยและอังกฤษ) ---------- */

/* ---------- 2) ปุ่มแชร์ หน้าติดต่อเรา ไทย ---------- */
$th_contact = get_page_by_path( 'contact' );
if ( $th_contact && false === strpos( $th_contact->post_content, 'social-sharing' ) ) {
	$share = "\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">แชร์เว็บไซต์นี้</h3>\n<!-- /wp:heading -->\n\n<!-- wp:wpzoom-blocks/social-sharing {\"platforms\":[{\"id\":\"facebook\",\"name\":\"Facebook\",\"enabled\":true,\"color\":\"#0866FF\"},{\"id\":\"x\",\"name\":\"X\",\"enabled\":true,\"color\":\"#000000\"},{\"id\":\"threads\",\"name\":\"Threads\",\"enabled\":true,\"color\":\"#000000\"},{\"id\":\"email\",\"name\":\"Email\",\"enabled\":true,\"color\":\"#7A2416\"}],\"align\":\"center\"} /-->";
	$c   = $th_contact->post_content;
	$s   = strpos( $c, 'id="social"' );
	$end = strpos( $c, '</div>' . "\n" . '<!-- /wp:group -->', $s );
	if ( false === $s || false === $end ) {
		echo "ไม่พบส่วนโซเชียลในหน้าติดต่อเรา\n";
	} else {
		jw_save( $th_contact->ID, substr( $c, 0, $end ) . $share . substr( $c, $end ), 'ปุ่มแชร์ หน้าติดต่อเรา' );
	}
} else {
	echo "ข้าม: ปุ่มแชร์\n";
}
