<?php
/**
 * ทำให้รูปในแกลเลอรีทุกหน้า (ไทยและอังกฤษ) กดดูภาพเต็มได้ด้วยปลั๊กอิน Lightbox with PhotoSwipe
 * รันซ้ำได้ รูปที่มีลิงก์แล้วจะถูกข้าม
 * วิธีรัน: php link_gallery_images.php <path ของ WordPress>
 */
if ( 'cli' !== PHP_SAPI ) { exit; }
$_SERVER['HTTP_HOST'] = 'localhost';
require rtrim( $argv[1], '/\\' ) . '/wp-load.php';
kses_remove_filters(); // ถ้าไม่ปิด WordPress จะตัดไอคอน SVG และแผนที่ออกจากหน้า

foreach ( get_posts( array( 'post_type' => 'page', 'numberposts' => -1, 'lang' => '' ) ) as $page ) {
	$new = preg_replace_callback(
		'~<!-- wp:gallery .*?<!-- /wp:gallery -->~s',
		function ( $m ) {
			$html = str_replace( '"linkTo":"none"', '"linkTo":"media"', $m[0] );
			$html = str_replace( '<!-- wp:image {"sizeSlug":"large"} -->', '<!-- wp:image {"sizeSlug":"large","linkDestination":"media"} -->', $html );
			return preg_replace( '~(<figure class="wp-block-image[^>]*>)(<img src="([^"]+)"[^>]*/>)~', '$1<a href="$3">$2</a>', $html );
		},
		$page->post_content
	);
	if ( $new && $new !== $page->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $new ) ) );
		echo "updated {$page->post_name}\n";
	}
}
