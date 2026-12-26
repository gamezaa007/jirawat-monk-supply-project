<?php
/**
 * 1) ใส่ชื่อสมาชิกในหน้า Website Credits (อังกฤษ)
 * 2) ใส่ปุ่มแชร์เว็บไซต์ในหน้าติดต่อเรา (ไทย) ให้ตรงกับหน้าอังกฤษ
 * 3) สร้างหน้าโซเชียลมีเดียจำลอง (Instagram, TikTok, X) ไทยและอังกฤษ ลิงก์จากหน้าติดต่อเราและเมนู
 *    เป็นตัวอย่างในเว็บเท่านั้น ไม่ได้สร้างบัญชีจริง และไม่ลิงก์ไปบัญชีจริงของใคร
 * รันซ้ำได้  รัน: php add_social_demo.php <โฟลเดอร์เว็บ>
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

/* ---------- 3) หน้าโซเชียลมีเดียจำลอง ---------- */
$photos = array();
foreach ( array( 5, 7, 9, 11, 13, 15, 6, 8, 10 ) as $id ) {
	$u = wp_get_attachment_image_url( $id, 'medium_large' );
	if ( $u ) {
		$photos[] = $u;
	}
}
$T = array(
	'th' => array(
		'slug' => 'social-demo', 'title' => 'โซเชียลมีเดียจำลอง',
		'note' => '<strong>ข้อมูลจำลองสำหรับรายวิชา</strong> ร้านยังไม่มีบัญชี Instagram, TikTok และ X จริง หน้านี้แสดงตัวอย่างว่าถ้าร้านเปิดบัญชี จะนำเสนอแบบไหน ชื่อบัญชีและโพสต์ทั้งหมดเป็นตัวอย่าง ช่องทางที่ใช้ได้จริงตอนนี้คือ Facebook และ LINE ในหน้า <a href="%s">ติดต่อเรา</a>',
		'name' => 'จิรวัสสังฆภัณฑ์ โคราช', 'bio' => 'ร้านสังฆภัณฑ์ย่านหัวทะเล โคราช<br>ชุดสังฆทาน ไตรจีวร เครื่องบวช เครื่องกฐิน<br>เปิด 9:00–20:30 น. โทร 088-479-7541',
		'demo' => 'บัญชีตัวอย่าง', 'posts' => 'โพสต์', 'videos' => 'คลิป',
		'ig' => array( 'ชุดสังฆทานจัดใหม่ พร้อมถวาย', 'มุมพระพุทธรูปในร้าน', 'เตรียมของงานบวชให้ครบ', 'ธูปเทียนสำหรับวันพระ', 'บรรยากาศหน้าร้าน', 'ของถวายตามงบ' ),
		'tt' => array( 'จัดชุดสังฆทานใน 60 วินาที', 'อัฐบริขาร 8 อย่างมีอะไรบ้าง', 'พาชมร้านจิรวัสสังฆภัณฑ์' ),
		'x'  => array( 'วันพระนี้ ร้านเปิด 9:00–20:30 น. แวะมาเลือกชุดสังฆทานได้เลยครับ', 'เจ้าภาพงานกฐินส่งรายการของมาทาง LINE ได้ ร้านช่วยจัดให้ครบตามงบ', 'บทความใหม่: กฐินกับผ้าป่าต่างกันอย่างไร อ่านได้ในหน้าข่าวสารของเว็บไซต์' ),
		'time' => array( '2 ชม.', '1 วัน', '3 วัน' ),
	),
	'en' => array(
		'slug' => 'social-media-demo', 'title' => 'Social Media (Demo)',
		'note' => '<strong>Simulated for coursework.</strong> The shop does not have Instagram, TikTok or X accounts yet. This page shows how the shop could present itself there. All account names and posts are examples. The channels that work today are Facebook and LINE on the <a href="%s">Contact Us</a> page.',
		'name' => 'Chirawat Monk Supply, Korat', 'bio' => 'Monk supply shop in Hua Thale, Korat<br>Sanghadana sets, robes, ordination and Kathina supplies<br>Open 9:00 a.m. to 8:30 p.m. Tel 088-479-7541',
		'demo' => 'Example account', 'posts' => 'posts', 'videos' => 'videos',
		'ig' => array( 'Fresh Sanghadana sets, ready to offer', 'Buddha images in the shop', 'Everything for an ordination', 'Incense and candles for holy days', 'Our shop front', 'Offerings for any budget' ),
		'tt' => array( 'Packing a Sanghadana set in 60 seconds', 'The eight requisites of a monk', 'A walk through our shop' ),
		'x'  => array( 'Open 9:00 a.m. to 8:30 p.m. this holy day. Drop by to choose a Sanghadana set.', 'Hosting a Kathina? Send your list on LINE and we will prepare everything within your budget.', 'New article: Kathina and Pha Pa, what is the difference? Read it in the News section.' ),
		'time' => array( '2h', '1d', '3d' ),
	),
);
$handle = 'chirawat.korat';
$ids    = array();
foreach ( $T as $l => $t ) {
	$contact = get_permalink( get_page_by_path( 'th' === $l ? 'contact' : 'contact-us' ) );
	$av      = '<span class="jw-sd-avatar" aria-hidden="true">จ</span>';
	$h       = '<div class="jw-sd-note">' . sprintf( $t['note'], esc_url( $contact ) ) . '</div>';
	// Instagram
	$grid = '';
	foreach ( $t['ig'] as $i => $cap ) {
		$grid .= '<figure><img src="' . esc_url( $photos[ $i ] ?? '' ) . '" alt="' . esc_attr( $cap ) . '" loading="lazy"><figcaption>' . esc_html( $cap ) . '</figcaption></figure>';
	}
	$h .= '<section id="instagram" class="jw-sd jw-sd-ig"><h2>Instagram</h2><div class="jw-sd-head">' . $av . '<div><p class="jw-sd-handle">@' . $handle . ' <span class="jw-sd-badge">' . esc_html( $t['demo'] ) . '</span></p><p class="jw-sd-name">' . esc_html( $t['name'] ) . '</p><p class="jw-sd-bio">' . $t['bio'] . '</p></div></div><div class="jw-sd-grid">' . $grid . '</div></section>';
	// TikTok
	$vids = '';
	foreach ( $t['tt'] as $i => $cap ) {
		$vids .= '<figure><img src="' . esc_url( $photos[ 6 + $i ] ?? $photos[ $i ] ) . '" alt="" loading="lazy"><span class="jw-sd-play" aria-hidden="true"></span><figcaption>' . esc_html( $cap ) . '</figcaption></figure>';
	}
	$h .= '<section id="tiktok" class="jw-sd jw-sd-tt"><h2>TikTok</h2><div class="jw-sd-head">' . $av . '<div><p class="jw-sd-handle">@' . $handle . ' <span class="jw-sd-badge">' . esc_html( $t['demo'] ) . '</span></p><p class="jw-sd-name">' . esc_html( $t['name'] ) . '</p></div></div><div class="jw-sd-videos">' . $vids . '</div></section>';
	// X
	$tw = '';
	foreach ( $t['x'] as $i => $txt ) {
		$tw .= '<article class="jw-sd-post">' . $av . '<div><p class="jw-sd-meta"><strong>' . esc_html( $t['name'] ) . '</strong> @' . $handle . ' · ' . esc_html( $t['time'][ $i ] ) . '</p><p>' . esc_html( $txt ) . '</p></div></article>';
	}
	$h .= '<section id="x" class="jw-sd jw-sd-x"><h2>X</h2><div class="jw-sd-feed">' . $tw . '</div></section>';

	$content = "<!-- wp:group {\"align\":\"wide\",\"className\":\"jw-page-intro\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group alignwide jw-page-intro\"><!-- wp:html -->\n<div class=\"jw-sd-wrap\">$h</div>\n<!-- /wp:html --></div>\n<!-- /wp:group -->";
	$page    = get_page_by_path( $t['slug'] );
	$data    = array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $t['title'], 'post_name' => $t['slug'], 'post_content' => $content );
	if ( $page ) {
		$data['ID'] = $page->ID;
		wp_update_post( wp_slash( $data ) );
		$ids[ $l ] = $page->ID;
	} else {
		$ids[ $l ] = wp_insert_post( wp_slash( $data ) );
	}
	pll_set_post_language( $ids[ $l ], $l );
	echo "หน้าจำลอง $l: {$ids[$l]}\n";
}
pll_save_post_translations( $ids );

/* ลิงก์จากหน้าติดต่อเรา: ต่อท้ายบล็อก Facebook */
foreach ( array( 'th' => array( 'contact', 'บัญชีตัวอย่าง (จำลอง)', 'ดูตัวอย่าง' ), 'en' => array( 'contact-us', 'Example accounts (simulated)', 'See example' ) ) as $l => $x ) {
	$p = get_page_by_path( $x[0] );
	if ( ! $p || false !== strpos( $p->post_content, 'jw-sd-links' ) ) {
		echo "ข้าม: ลิงก์ในหน้า {$x[0]}\n";
		continue;
	}
	$u    = get_permalink( $ids[ $l ] );
	$html = "\n\n<!-- wp:html -->\n<div class=\"jw-sd-links\"><p>" . esc_html( $x[1] ) . '</p><a href="' . esc_url( $u . '#instagram' ) . '">Instagram</a><a href="' . esc_url( $u . '#tiktok' ) . '">TikTok</a><a href="' . esc_url( $u . '#x' ) . "\">X</a></div>\n<!-- /wp:html -->";
	$c    = $p->post_content;
	$k    = strpos( $c, '<!-- wp:wpzoom-blocks/social-profiles' );
	$k    = strpos( $c, '/-->', $k ) + 4;
	jw_save( $p->ID, substr( $c, 0, $k ) . $html . substr( $c, $k ), "ลิงก์ในหน้า {$x[0]}" );
}

/* เมนู: เพิ่มในเมนูย่อย ติดต่อเรา / Contact */
foreach ( array( 'navigation' => array( 'โซเชียลมีเดียจำลอง', 'th' ), 'navigation-en' => array( 'Social Media (Demo)', 'en' ) ) as $slug => $x ) {
	$nav = get_posts( array( 'post_type' => 'wp_navigation', 'name' => $slug, 'post_status' => 'publish', 'numberposts' => 1, 'lang' => '' ) );
	if ( ! $nav || false !== strpos( $nav[0]->post_content, '"id":' . $ids[ $x[1] ] . ',' ) ) {
		echo "ข้าม: เมนู $slug\n";
		continue;
	}
	$c    = $nav[0]->post_content;
	$end  = strrpos( $c, '<!-- /wp:navigation-submenu -->' );
	$link = '<!-- wp:navigation-link ' . wp_json_encode( array( 'label' => $x[0], 'type' => 'page', 'id' => $ids[ $x[1] ], 'url' => get_permalink( $ids[ $x[1] ] ), 'kind' => 'post-type' ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " /-->\n";
	jw_save( $nav[0]->ID, substr( $c, 0, $end ) . $link . substr( $c, $end ), "เมนู $slug" );
}
