<?php
/**
 * เพิ่มอีเมลร้านในข้อมูลติดต่อ: หน้าติดต่อเรา ท้ายเว็บ และหน้าเกี่ยวกับร้าน ทั้งไทยและอังกฤษ (รันซ้ำได้ ไม่เพิ่มซ้ำ)
 * รัน: php add_shop_email.php <โฟลเดอร์เว็บ>
 */
if ( 'cli' !== PHP_SAPI ) {
	exit;
}
$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
kses_remove_filters();
wp_set_current_user( 1 );

$EMAIL = 'jira76312@gmail.com';
$link  = '<a href="mailto:' . $EMAIL . '">' . $EMAIL . '</a>';
$icon  = '<svg class="jw-ico" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>';

$targets = array();
foreach ( array( 'page' => array( 'contact', 'contact-us', 'about', 'about-us' ), 'wp_template_part' => array() ) as $type => $slugs ) {
	$q = array( 'post_type' => $type, 'post_status' => 'publish', 'numberposts' => -1, 'lang' => '' );
	foreach ( get_posts( $q ) as $p ) {
		if ( 'page' === $type && ! in_array( $p->post_name, $slugs, true ) ) {
			continue;
		}
		$targets[] = $p;
	}
}
$n = 0;
foreach ( $targets as $p ) {
	$c = $p->post_content;
	if ( false !== strpos( $c, 'mailto:' . $EMAIL ) || false === strpos( $c, '0884797541' ) ) {
		continue;
	}
	// รายการติดต่อแบบไอคอน: ใส่ต่อจากแถว LINE
	$c = preg_replace( '#(<ul class="jw-contact">.*?line\.me/ti/p/[^<]*</a></li>)#s', '$1<li>' . $icon . $link . '</li>', $c, 1 );
	// หน้าเกี่ยวกับร้าน: ย่อหน้าต่อจากเบอร์โทร
	$c = preg_replace( '#(<!-- wp:paragraph -->\s*<p>(เบอร์โทร :|Phone:) <a href="tel:0884797541">088-479-7541</a></p>\s*<!-- /wp:paragraph -->)#u', "\$1\n\n<!-- wp:paragraph -->\n<p>" . ( false !== strpos( $c, 'เบอร์โทร :' ) ? 'อีเมล : ' : 'Email: ' ) . $link . "</p>\n<!-- /wp:paragraph -->", $c, 1 );
	if ( $c !== $p->post_content ) {
		wp_update_post( array( 'ID' => $p->ID, 'post_content' => wp_slash( $c ) ) );
		echo "เพิ่มอีเมล: {$p->ID} {$p->post_name}\n";
		++$n;
	}
}
echo "รวม $n หน้า\n";
