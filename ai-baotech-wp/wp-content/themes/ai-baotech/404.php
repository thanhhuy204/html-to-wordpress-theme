<?php
/**
 * 404 Template – HTML Page Router
 *
 * Khi WordPress không tìm thấy trang trong DB, template này kiểm tra
 * xem URL slug có trùng với file {slug}.html trong theme không.
 * Nếu có → serve đúng trang, trả 200. Không cần rewrite rules, không cần flush.
 *
 * @package ai-baotech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Lấy slug từ request URI ── */
$request_path = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );

// Bỏ base path nếu WordPress cài trong thư mục con (vd: /wp/)
$home_path = trim( parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
if ( $home_path && str_starts_with( $request_path, $home_path ) ) {
	$request_path = ltrim( substr( $request_path, strlen( $home_path ) ), '/' );
}

// Chỉ lấy segment đầu tiên (slug, bỏ query string và trailing slash)
$slug = sanitize_key( strtok( $request_path, '/' ) );

/* ── Kiểm tra HTML file tương ứng ── */
if ( $slug && $slug !== 'index' ) {
	$html_file = get_theme_file_path( $slug . '.html' );
	if ( file_exists( $html_file ) ) {
		// Báo cho abt_is_static_html_page() biết để asset stripping hoạt động đúng.
		$GLOBALS['abt_serving_html_page'] = true;

		// Ghi đè HTTP status từ 404 → 200.
		status_header( 200 );
		header_remove( 'X-Redirect-By' );

		// Truyền slug cho page.php.
		if ( ! defined( 'ABT_HTML_SLUG' ) ) {
			define( 'ABT_HTML_SLUG', $slug );
		}

		include get_theme_file_path( 'page.php' );
		exit;
	}
}

/* ── Real 404 ── */
status_header( 404 );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>404 – Trang không tìm thấy | <?php bloginfo( 'name' ); ?></title>
<?php wp_head(); ?>
<style>
html,body{background:#050D1E!important;color:#E4ECFF!important;margin:0;padding:0;font-family:'Plus Jakarta Sans',sans-serif}
#wpadminbar{display:none!important}
</style>
</head>
<body>
<?php wp_body_open(); ?>
<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:100vh;text-align:center;padding:40px 20px">
	<div style="font-size:80px;font-weight:800;background:linear-gradient(90deg,#1E6FFF,#00C4E8);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1">404</div>
	<h1 style="font-size:22px;margin:16px 0 10px;font-family:Sora,sans-serif;color:#E4ECFF">Trang không tìm thấy</h1>
	<p style="color:#8BA3CC;margin-bottom:28px;font-size:15px;max-width:400px">Trang bạn tìm kiếm không tồn tại hoặc đã được di chuyển.</p>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"
	   style="background:linear-gradient(90deg,#1A5FE8,#1E6FFF);color:#fff;padding:12px 28px;border-radius:10px;text-decoration:none;font-weight:600;font-size:14px">
		← Về trang chủ
	</a>
</div>
<?php wp_footer(); ?>
</body>
</html>
