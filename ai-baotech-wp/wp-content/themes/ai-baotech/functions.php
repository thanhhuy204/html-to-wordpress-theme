<?php
/**
 * AI BaoTech Theme Functions
 *
 * @package ai-baotech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Theme Setup ── */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', [
		'style', 'script', 'search-form',
		'comment-form', 'comment-list', 'gallery', 'caption',
	] );
} );

/* ── ACF / SCF Field Registration ── */
require_once get_theme_file_path( 'acf-home-fields.php' );

/* ── Classic Editor cho tất cả trang tĩnh ── */
add_filter( 'use_block_editor_for_post', function ( $use, $post ) {
	if ( get_page_template_slug( $post ) === 'page-home.php' ) {
		return false;
	}
	// Tắt block editor cho trang có HTML file tương ứng.
	$slug = get_post_field( 'post_name', $post );
	if ( $slug && file_exists( get_theme_file_path( $slug . '.html' ) ) ) {
		return false;
	}
	return $use;
}, 10, 2 );

/* ── Disable admin bar on frontend ── */
add_filter( 'show_admin_bar', '__return_false' );

/* ── Xóa margin-top do admin bar để lại ── */
add_action( 'wp_head', function () {
	if ( abt_is_static_html_page() ) {
		echo '<style>html{margin-top:0!important}#wpadminbar{display:none!important}</style>';
	}
}, 99 );

/* ── Tắt Global Styles / Block Styles của WordPress core ── */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! abt_is_static_html_page() ) {
		return;
	}
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'wc-blocks-style' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles_css_custom_properties' );
	remove_action( 'wp_footer',          'wp_enqueue_global_styles', 1 );
	// Xóa inline global styles được inject trực tiếp vào wp_head.
	add_filter( 'wp_inline_styles_allowed_data_types', '__return_empty_array' );
}, 100 );

/**
 * Kiểm tra trang hiện tại có HTML file tương ứng không.
 */
function abt_is_static_html_page() {
	if ( is_page_template( 'page-home.php' ) ) {
		return true;
	}
	// Route qua rewrite rule (không cần WP page trong DB).
	if ( get_query_var( 'abt_html' ) ) {
		return true;
	}
	// Route qua 404.php fallback router.
	if ( ! empty( $GLOBALS['abt_serving_html_page'] ) ) {
		return true;
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_the_ID() );
		return $slug && file_exists( get_theme_file_path( $slug . '.html' ) );
	}
	return false;
}

/* ── HTML Page Rewrite Rules (không cần tạo WP Pages trong DB) ── */
add_action( 'init', function () {
	$html_dir   = get_theme_file_path( '' );
	$html_files = glob( $html_dir . '*.html' ) ?: [];
	$slugs      = [];

	foreach ( $html_files as $file ) {
		$slug = basename( $file, '.html' );
		if ( $slug === 'index' ) {
			continue; // index.html → page-home.php xử lý riêng.
		}
		$slugs[] = $slug;
		add_rewrite_rule(
			'^' . preg_quote( $slug, '#' ) . '/?$',
			'index.php?abt_html=' . $slug,
			'top'
		);
	}


	
	// Auto-flush khi danh sách HTML file thay đổi (chạy 1 lần, lưu vào DB).
	$sig = md5( implode( ',', $slugs ) );
	if ( get_option( 'abt_rewrite_sig' ) !== $sig ) {
		flush_rewrite_rules( false );
		update_option( 'abt_rewrite_sig', $sig );
	}
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'abt_html';
	return $vars;
} );

add_action( 'template_redirect', function () {
	$slug = get_query_var( 'abt_html' );
	if ( ! $slug ) {
		return;
	}
	$file = get_theme_file_path( $slug . '.html' );
	if ( ! file_exists( $file ) ) {
		return;
	}
	// Truyền slug cho page.php qua constant để tránh conflict với global $post.
	if ( ! defined( 'ABT_HTML_SLUG' ) ) {
		define( 'ABT_HTML_SLUG', $slug );
	}
	include get_theme_file_path( 'page.php' );
	exit;
} );

/* ── Asset stripping cho tất cả trang tĩnh ── */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! abt_is_static_html_page() ) {
		return;
	}

	// Dequeue all registered styles.
	global $wp_styles;
	if ( ! empty( $wp_styles->queue ) ) {
		foreach ( array_unique( $wp_styles->queue ) as $handle ) {
			wp_dequeue_style( $handle );
		}
	}

	// Resolve script dependencies recursively, then dequeue everything else.
	global $wp_scripts;
	$keep_roots = [
		// Add form plugin handles here if needed, e.g. 'contact-form-7', 'wpcf7', 'swv'.
	];

	$keep    = [];
	$resolve = function ( $handle ) use ( &$resolve, &$keep ) {
		global $wp_scripts;
		if ( in_array( $handle, $keep, true ) ) {
			return;
		}
		$keep[] = $handle;
		if ( isset( $wp_scripts->registered[ $handle ]->deps ) ) {
			foreach ( $wp_scripts->registered[ $handle ]->deps as $dep ) {
				$resolve( $dep );
			}
		}
	};

	foreach ( $keep_roots as $root ) {
		if ( isset( $wp_scripts->registered[ $root ] ) ) {
			$resolve( $root );
		}
	}

	if ( ! empty( $wp_scripts->queue ) ) {
		foreach ( array_unique( $wp_scripts->queue ) as $handle ) {
			if ( ! in_array( $handle, $keep, true ) ) {
				wp_dequeue_script( $handle );
			}
		}
	}
}, 9999 );
