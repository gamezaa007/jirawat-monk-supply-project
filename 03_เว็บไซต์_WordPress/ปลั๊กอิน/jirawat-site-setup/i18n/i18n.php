<?php
/**
 * ระบบสองภาษา TH/EN (ทำงานร่วมกับปลั๊กอิน Polylang)
 * - ปุ่มสลับภาษาใน header ทุกหน้า
 * - เมนูเดียวใช้ได้ทั้งสองภาษา: หน้าอังกฤษจะใช้ชื่อและลิงก์ของหน้าแปลให้อัตโนมัติ
 * - footer ภาษาอังกฤษใช้ template part ชื่อ footer-en
 * - Dashboard แปลด้วยคำแปลใน dashboard-en.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jirawat_is_en() {
	return function_exists( 'pll_current_language' ) && 'en' === pll_current_language();
}

/** คำแปลของ Dashboard: ไทย => อังกฤษ */
function jirawat_dashboard_dict() {
	static $dict = null;
	if ( null === $dict ) {
		$dict = require __DIR__ . '/dashboard-en.php';
	}
	return $dict;
}

/* ---------- ปุ่มสลับภาษา ---------- */
function jirawat_lang_switcher() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return '';
	}
	$langs = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) );
	if ( ! is_array( $langs ) || count( $langs ) < 2 ) {
		return '';
	}
	uksort( $langs, function ( $a, $b ) {
		return ( 'th' === $b ) <=> ( 'th' === $a );
	} );
	$items = '';
	foreach ( $langs as $l ) {
		$items .= sprintf(
			'<a href="%s" lang="%s" hreflang="%s" aria-label="%s"%s>%s</a>',
			esc_url( $l['url'] ),
			esc_attr( $l['slug'] ),
			esc_attr( $l['slug'] ),
			esc_attr( $l['name'] ),
			$l['current_lang'] ? ' aria-current="true"' : '',
			esc_html( strtoupper( $l['slug'] ) )
		);
	}
	return '<div class="jw-lang" role="group" aria-label="' . ( jirawat_is_en() ? 'Language' : 'เลือกภาษา' ) . '">' . $items . '</div>';
}

add_filter( 'render_block_core/navigation', function ( $html, $block ) {
	$class = $block['attrs']['className'] ?? '';
	return false !== strpos( $class, 'jw-nav' ) ? $html . jirawat_lang_switcher() : $html;
}, 10, 2 );

/* ---------- เมนู: สลับเป็นหน้าแปลเมื่ออยู่ในภาษาอังกฤษ ---------- */
function jirawat_translate_nav( $blocks ) {
	foreach ( $blocks as $b ) {
		$attrs = $b->parsed_block['attrs'] ?? array();
		$id    = (int) ( $attrs['id'] ?? 0 );
		$tr    = $id && 'post-type' === ( $attrs['kind'] ?? '' ) ? (int) pll_get_post( $id, 'en' ) : 0;
		if ( $tr && 'publish' === get_post_status( $tr ) ) {
			$attrs['id']    = $tr;
			$attrs['url']   = get_permalink( $tr );
			$attrs['label'] = get_the_title( $tr );

			$b->parsed_block['attrs'] = $attrs;
			$b->attributes            = array_merge( $b->attributes, $attrs );
		}
		if ( ! empty( $b->inner_blocks ) ) {
			jirawat_translate_nav( $b->inner_blocks );
		}
	}
}
add_filter( 'block_core_navigation_render_inner_blocks', function ( $blocks ) {
	if ( jirawat_is_en() ) {
		jirawat_translate_nav( $blocks );
	}
	return $blocks;
} );

/* ---------- footer อังกฤษ ---------- */
add_filter( 'render_block_data', function ( $block ) {
	if ( 'core/template-part' === $block['blockName'] && 'footer' === ( $block['attrs']['slug'] ?? '' ) && jirawat_is_en() ) {
		$theme = $block['attrs']['theme'] ?? get_stylesheet();
		if ( get_block_template( $theme . '//footer-en', 'wp_template_part' ) ) {
			$block['attrs']['slug'] = 'footer-en';
			$block['attrs']['tagName'] = $block['attrs']['tagName'] ?? 'footer';
		}
	}
	return $block;
} );

/* ---------- ชื่อร้านใน header ลิงก์ไปหน้าแรกของภาษานั้น ---------- */
add_filter( 'render_block_core/site-title', function ( $html ) {
	if ( ! jirawat_is_en() ) {
		return $html;
	}
	return preg_replace( '/href="[^"]*"/', 'href="' . esc_url( pll_home_url( 'en' ) ) . '"', $html, 1 );
} );

/* ---------- กันคู่แปลหลุด ----------
 * ถ้าบันทึกหน้าไทยจากแท็บแก้ไขที่เปิดค้างไว้ก่อนจับคู่ Polylang จะล้างคู่แปลทิ้ง จึงจับคู่คืนให้
 * (หน้าอังกฤษเก็บ ID หน้าไทยไว้ใน meta _jirawat_th_page ถ้าต้องการเลิกจับคู่จริง ๆ ให้ลบ meta นี้) */
add_action( 'save_post_page', function ( $post_id ) {
	if ( ! function_exists( 'pll_get_post_language' ) || wp_is_post_revision( $post_id ) || 'th' !== pll_get_post_language( $post_id ) || pll_get_post( $post_id, 'en' ) ) {
		return;
	}
	$en = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'meta_key' => '_jirawat_th_page', 'meta_value' => $post_id, 'numberposts' => 1, 'fields' => 'ids', 'lang' => '' ) );
	if ( $en ) {
		pll_save_post_translations( array( 'th' => $post_id, 'en' => $en[0] ) );
	}
}, 999 );
