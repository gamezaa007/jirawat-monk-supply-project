<?php
/**
 * 1) ใส่ชื่อสมาชิกในหน้า Website Credits (อังกฤษ)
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

/* ---------- 1) ชื่อสมาชิก หน้าอังกฤษ ---------- */
// รายชื่ออ่านจากไฟล์ในเครื่อง สมาชิก_en.txt (บรรทัดละคน: ชื่อ|รหัสนักศึกษา) ไฟล์นี้ไม่อัปขึ้น GitHub
$mf      = __DIR__ . '/สมาชิก_en.txt';
$members = file_exists( $mf ) ? array_map( function ( $l ) { return array_map( 'trim', explode( '|', $l ) ); }, array_filter( array_map( 'trim', file( $mf ) ) ) ) : array();
$en_credits = get_page_by_path( 'website-credits' );
if ( $en_credits && $members && false === strpos( $en_credits->post_content, 'jw-members' ) ) {
	$rows = array();
	foreach ( $members as $m ) {
		$rows[] = esc_html( $m[0] ) . ' &nbsp; ' . esc_html( $m[1] ?? '' );
	}
	$block = "<!-- wp:paragraph {\"className\":\"jw-lead jw-members\",\"style\":{\"typography\":{\"textAlign\":\"center\"}}} -->\n<p class=\"has-text-align-center jw-lead jw-members\"><strong>" . implode( '<br>', $rows ) . "</strong></p>\n<!-- /wp:paragraph -->\n\n";
	$c   = $en_credits->post_content;
	$pos = strpos( $c, '<!-- wp:heading -->' );
	jw_save( $en_credits->ID, substr( $c, 0, $pos ) . $block . substr( $c, $pos ), 'ชื่อสมาชิก Website Credits' );
} else {
	echo "ข้าม: ชื่อสมาชิก\n";
}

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
