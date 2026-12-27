<?php
/**
 * การ์ดสมาชิกพร้อมรูป ในหน้าผู้จัดทำเว็บไซต์ (ไทย) และ Website Credits (อังกฤษ)
 * รายชื่ออ่านจากไฟล์ในเครื่อง สมาชิก_en.txt (บรรทัดละคน: รหัส|ชื่อไทย|ชื่ออังกฤษ) ไฟล์นี้ไม่อัปขึ้น GitHub
 * ทุกการ์ดเริ่มด้วยรูปแทน เปลี่ยนเป็นรูปจริงได้ใน wp-admin: แก้ไขหน้า > คลิกรูป > Replace (แทนที่)
 * ถ้าหน้ามีการ์ดแล้วจะข้าม (ไม่ทับรูปที่ใส่ไว้)  รัน: php add_member_cards.php <โฟลเดอร์เว็บ>
 */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
kses_remove_filters();
wp_set_current_user( 1 );

$mf = __DIR__ . '/สมาชิก_en.txt';
if ( ! file_exists( $mf ) ) {
	exit( "ไม่พบไฟล์ สมาชิก_en.txt\n" );
}
$members = array();
foreach ( array_filter( array_map( 'trim', file( $mf ) ) ) as $l ) {
	$m = array_map( 'trim', explode( '|', $l ) );
	if ( 3 === count( $m ) ) {
		$members[] = $m;
	}
}
if ( ! $members ) {
	exit( "สมาชิก_en.txt ต้องเป็นรูปแบบ รหัส|ชื่อไทย|ชื่ออังกฤษ\n" );
}

// รูปแทนสมาชิก นำเข้าครั้งเดียว
$a = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_jirawat_asset', 'meta_value' => 'member_placeholder.jpg', 'numberposts' => 1, 'lang' => '' ) );
if ( $a ) {
	$att = $a[0]->ID;
} else {
	$tmp = wp_tempnam( 'member' );
	copy( WP_PLUGIN_DIR . '/jirawat-site-setup/assets/member_placeholder.jpg', $tmp );
	$att = media_handle_sideload( array( 'name' => 'member-placeholder.jpg', 'tmp_name' => $tmp ), 0, 'รูปแทนสมาชิก' );
	if ( is_wp_error( $att ) ) {
		exit( $att->get_error_message() . "\n" );
	}
	update_post_meta( $att, '_jirawat_asset', 'member_placeholder.jpg' );
}
$src = wp_get_attachment_image_url( $att, 'medium' );

function jw_cards( $members, $att, $src, $en ) {
	$h     = $en ? 'Project Team' : 'คณะผู้จัดทำ';
	$out   = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$h</h2>\n<!-- /wp:heading -->\n\n<!-- wp:group {\"className\":\"jw-team\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group jw-team\">";
	foreach ( $members as list( $id, $th, $eng ) ) {
		$name = esc_html( $en ? $eng : $th );
		$meta = $en ? esc_html( $id ) : esc_html( $eng ) . '<br>' . esc_html( $id );
		$alt  = esc_attr( ( $en ? 'Photo of ' : 'รูป' ) . ( $en ? $eng : $th ) );
		$out .= "<!-- wp:group {\"className\":\"jw-member\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group jw-member\">"
			. "<!-- wp:image {\"id\":$att,\"sizeSlug\":\"medium\",\"linkDestination\":\"none\",\"className\":\"jw-member-photo\"} -->\n<figure class=\"wp-block-image size-medium jw-member-photo\"><img src=\"" . esc_url( $src ) . "\" alt=\"$alt\" class=\"wp-image-$att\"/></figure>\n<!-- /wp:image -->\n\n"
			. "<!-- wp:paragraph {\"className\":\"jw-member-name\"} -->\n<p class=\"jw-member-name\"><strong>$name</strong></p>\n<!-- /wp:paragraph -->\n\n"
			. "<!-- wp:paragraph {\"className\":\"jw-member-meta\"} -->\n<p class=\"jw-member-meta\">$meta</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->\n\n";
	}
	return $out . "</div>\n<!-- /wp:group -->\n\n";
}

foreach ( array( 'credits' => false, 'website-credits' => true ) as $slug => $en ) {
	$p = get_page_by_path( $slug );
	if ( ! $p ) {
		echo "ไม่พบหน้า $slug\n";
		continue;
	}
	$c = $p->post_content;
	if ( false !== strpos( $c, 'jw-team' ) ) {
		echo "ข้าม: $slug มีการ์ดสมาชิกแล้ว\n";
		continue;
	}
	$cards = jw_cards( $members, $att, $src, $en );
	// แทนย่อหน้ารายชื่อเดิม (ย่อหน้าที่มีรหัสนักศึกษาคนแรก) ถ้าไม่มี ใส่ก่อนหัวข้อแรก
	$first = preg_quote( $members[0][0], '#' );
	$n     = 0;
	$c2    = preg_replace( '#<!-- wp:paragraph [^>]*-->\s*<p[^>]*>(?:(?!</p>).)*' . $first . '(?:(?!</p>).)*</p>\s*<!-- /wp:paragraph -->\s*#s', $cards, $c, 1, $n );
	if ( ! $n ) {
		$pos = strpos( $c, '<!-- wp:heading -->' );
		$c2  = substr( $c, 0, $pos ) . $cards . substr( $c, $pos );
	}
	$r = wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $c2 ) ), true );
	echo is_wp_error( $r ) ? $r->get_error_message() : "ใส่การ์ดสมาชิกแล้ว: $slug", "\n";
}
