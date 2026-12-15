<?php
/**
 * Plugin Name: Jirawat share link
 * Description: ให้เว็บใช้ลิงก์ตามโดเมนที่ผู้ชมเปิดเข้ามา (เช่นลิงก์ Cloudflare Tunnel) ในเครื่องยังใช้ http://localhost/jirawat ตามเดิม ลบไฟล์นี้ได้ถ้าไม่ใช้แชร์แล้ว
 */
// อย่าให้ Polylang จำโดเมนของลิงก์แชร์ ไม่งั้นเปิดในเครื่องแล้วจะเด้งไปลิงก์แชร์เก่าที่ปิดไปแล้ว
if ( ! defined( 'PLL_CACHE_HOME_URL' ) ) {
	define( 'PLL_CACHE_HOME_URL', false );
}
if ( empty( $_SERVER['HTTP_HOST'] ) ) {
	return;
}
$jw_host = strtolower( $_SERVER['HTTP_HOST'] );
if ( in_array( $jw_host, array( 'localhost', '127.0.0.1', 'localhost:80' ), true ) ) {
	return;
}
if ( ! preg_match( '/^[a-z0-9.-]+(:\d+)?$/', $jw_host ) ) {
	return;
}
$jw_https = ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === $_SERVER['HTTP_X_FORWARDED_PROTO'] ) || is_ssl();
if ( $jw_https ) {
	$_SERVER['HTTPS'] = 'on';
}
$GLOBALS['jw_share_base'] = ( $jw_https ? 'https://' : 'http://' ) . $jw_host . '/jirawat';

$jw_url = function () {
	return $GLOBALS['jw_share_base'];
};
add_filter( 'option_home', $jw_url, 1 );
add_filter( 'option_siteurl', $jw_url, 1 );

// ตอนเพื่อนแก้ผ่าน Tailscale/ลิงก์แชร์ ให้บันทึกลิงก์ลงฐานข้อมูลเป็น http://localhost/jirawat เสมอ
add_filter(
	'wp_insert_post_data',
	function ( $data ) {
		$base = $GLOBALS['jw_share_base'];
		foreach ( array( 'post_content', 'post_excerpt', 'guid' ) as $k ) {
			if ( isset( $data[ $k ] ) ) {
				$data[ $k ] = str_replace(
					array( $base, str_replace( '/', '\\\\/', $base ) ),
					array( 'http://localhost/jirawat', 'http:\\\\/\\\\/localhost\\\\/jirawat' ),
					$data[ $k ]
				);
			}
		}
		return $data;
	},
	99
);

if ( ! defined( 'WP_CLI' ) ) {
	ob_start(
		function ( $html ) {
			$base = $GLOBALS['jw_share_base'];
			return str_replace(
				array( 'https://localhost/jirawat', 'http://localhost/jirawat', 'https:\/\/localhost\/jirawat', 'http:\/\/localhost\/jirawat' ),
				array( $base, $base, str_replace( '/', '\/', $base ), str_replace( '/', '\/', $base ) ),
				$html
			);
		}
	);
}
