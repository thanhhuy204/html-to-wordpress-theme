<?php
/**
 * Generic Page Template
 *
 * Loads the matching {slug}.html file from the theme directory and serves it
 * as a proper WordPress page — with wp_head/wp_footer integration, WordPress
 * URL rewriting, CSS minification, and WP style-interference reset.
 *
 * Usage: create a WordPress Page whose slug exactly matches the HTML filename
 * (without extension), e.g. slug "lien-he" → loads "lien-he.html".
 *
 * @package ai-baotech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ── Resolve slug → HTML file ──
 * Nguồn 1: constant ABT_HTML_SLUG (set bởi template_redirect trong functions.php,
 *           dùng khi URL được route qua rewrite rule – không cần WP page trong DB).
 * Nguồn 2: post_name của WP page hiện tại (fallback khi đã tạo WP page).
 * ── */
$slug      = defined( 'ABT_HTML_SLUG' ) ? ABT_HTML_SLUG : get_post_field( 'post_name', get_the_ID() );
$html_file = $slug ? get_theme_file_path( $slug . '.html' ) : '';

/* ── Fallback if no matching HTML file ── */
if ( ! $slug || ! file_exists( $html_file ) ) {
	?>
	<!DOCTYPE html>
	<html <?php language_attributes(); ?>>
	<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width,initial-scale=1.0">
	<?php wp_head(); ?>
	<style>html{background:#050D1E!important}body{background:#050D1E!important;color:#E4ECFF!important;font-family:sans-serif}#wpadminbar{display:none!important}</style>
	</head>
	<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div style="padding:120px 5%;text-align:center">
		<p style="font-size:18px;color:#8BA3CC">Trang đang được cập nhật.</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#00C4E8;text-decoration:none;font-size:14px">← Về trang chủ</a>
	</div>
	<?php wp_footer(); ?>
	</body>
	</html>
	<?php
	return;
}

/* ── Read HTML source ── */
$html = file_get_contents( $html_file );

/* ── 1. Extract <title> ── */
preg_match( '/<title[^>]*>(.*?)<\/title>/is', $html, $title_m );
$page_title = isset( $title_m[1] ) ? wp_strip_all_tags( $title_m[1] ) : get_the_title();

/* ── 2. Extract Google Fonts <link> tags ── */
$fonts_html = '';
if ( preg_match_all( '/<link[^>]+fonts\.googleapis\.com[^>]+>/i', $html, $font_m ) ) {
	$fonts_html = implode( "\n", $font_m[0] );
}

/* ── 3. Extract & minify inline <style> blocks ── */
$styles_html = '';
if ( preg_match_all( '/<style[^>]*>(.*?)<\/style>/is', $html, $style_m ) ) {
	$raw_css = implode( ' ', $style_m[1] );
	$raw_css = preg_replace( '!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $raw_css );
	$raw_css = preg_replace( '/\s+/', ' ', $raw_css );
	$raw_css = preg_replace( '/\s*([{}:;,>~+])\s*/', '$1', $raw_css );
	$raw_css = str_replace( ';}', '}', $raw_css );
	$styles_html = '<style>' . trim( $raw_css ) . '</style>';
}

/* ── 4. Extract <body> content ── */
if ( preg_match( '/<body[^>]*>(.*?)<\/body>/is', $html, $body_m ) ) {
	$body = $body_m[1];
} else {
	// Fallback: everything below </head>
	$body = preg_replace( '/^.*?<\/head>/is', '', $html );
	$body = preg_replace( '/<\/?html[^>]*>/i', '', $body );
}

/* ── 5. Rewrite .html links → WordPress URLs ── */
// index.html → home URL
$body = preg_replace(
	'/href=["\']index\.html["\']/i',
	'href="' . esc_url( home_url( '/' ) ) . '"',
	$body
);
// {slug}.html → /{slug}/
$body = preg_replace_callback(
	'/href=["\']([a-z0-9][a-z0-9\-]*)\.html["\']/i',
	function ( $m ) {
		return 'href="' . esc_url( home_url( '/' . $m[1] . '/' ) ) . '"';
	},
	$body
);

/* ── 6. Strip external tracking/CDN scripts we don't want ── */
$body = preg_replace( '/<script[^>]+src=["\'][^"\']*(?:cloudflare|google-analytics|gtag|gtm)[^"\']*["\'][^>]*><\/script>/i', '', $body );

/* ── 7. Strip <nav> & <footer> — replaced by shared PHP nav/footer below ── */
$body = preg_replace( '/<nav\b[^>]*>.*?<\/nav>/is', '', $body, 1 );
$body = preg_replace( '/<footer\b[^>]*>.*?<\/footer>/is', '', $body, 1 );

/* ── 8. Active nav detection ── */
$nav_active_map = [
	'san-pham'     => 'san-pham',
	'tinh-nang'    => 'san-pham',
	'kien-truc'    => 'san-pham',
	'giai-phap'    => 'giai-phap',
	'tich-hop'     => 'tich-hop',
	'bao-gia'      => 'bao-gia',
	've-chung-toi' => 've-chung-toi',
	'lien-he'      => 'lien-he',
];
$nav_active = isset( $nav_active_map[ $slug ] ) ? $nav_active_map[ $slug ] : '';

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php echo esc_html( $page_title ); ?></title>
<!-- set theme before render to avoid FOUC -->
<script>document.documentElement.setAttribute('data-theme',localStorage.getItem('abt-theme')||'dark')</script>
<?php echo $fonts_html; ?>
<?php echo $styles_html; ?>
<?php wp_head(); ?>
<style>
/* ── Reset WordPress style interference ── */
html{margin-top:0!important;padding:0!important;background:#050D1E!important}
body{display:block!important;background:#050D1E!important;color:#E4ECFF!important;margin:0!important;padding:0!important;width:100%!important;max-width:100%!important;min-width:0!important;float:none!important;box-sizing:border-box!important}
.wp-site-blocks,#page,.site,.site-content,.site-main,#main,#primary,
.entry,.entry-content,.post,.page,.hentry,
.container,.container-fluid,.content-area,.content-wrapper,
.wp-block-group,.wp-block-group__inner-container,
.is-layout-constrained,.is-layout-flow{
  display:block!important;max-width:100%!important;width:100%!important;
  padding:0!important;margin:0!important;float:none!important;
  background:transparent!important;box-sizing:border-box!important
}
.is-layout-constrained > *,
.is-layout-constrained > :where(:not(.alignleft):not(.alignright):not(.alignfull)){
  max-width:100%!important;margin-left:0!important;margin-right:0!important;
}
#wpadminbar{display:none!important}
/* ── Navbar tokens & styles (matches page-home.php) ── */
[data-theme="dark"]{
  --ins-text:#F0F4FF;--ins-text2:#8DA0C0;--ins-text3:#566B8A;
  --ins-surface:rgba(255,255,255,.06);--ins-surface2:#0F1B2D;
  --ins-border:rgba(255,255,255,.08);--ins-navy3:rgba(255,255,255,.07);
  --ins-red2:#FF4D6D;--ins-blue2:#1A6FFF;--ins-cyan:#00C6FF;
  --navbar-bg:rgba(8,14,28,.75);--navbar-bg-scrolled:rgba(8,14,28,.96);
  --navbar-border:rgba(255,255,255,.07);
}
[data-theme="light"]{
  --ins-text:#0D1B2A;--ins-text2:#445566;--ins-text3:#889AAB;
  --ins-surface:rgba(0,0,0,.04);--ins-surface2:#FFFFFF;
  --ins-border:rgba(0,0,0,.09);--ins-navy3:rgba(0,0,0,.05);
  --ins-red2:#FF4D6D;--ins-blue2:#1A6FFF;--ins-cyan:#00C6FF;
  --navbar-bg:rgba(255,255,255,.75);--navbar-bg-scrolled:rgba(255,255,255,.97);
  --navbar-border:rgba(0,0,0,.08);
}
#navbar{position:fixed;top:0;left:0;right:0;z-index:100;background:var(--navbar-bg);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:1px solid var(--navbar-border);transition:background .2s;display:block!important;padding:0!important;margin:0!important;width:100%!important;max-width:100%!important}
#navbar.scrolled{background:var(--navbar-bg-scrolled)}
.nav-inner{max-width:1240px;margin:0 auto;padding:0 5%;height:68px;display:flex!important;align-items:center;justify-content:space-between;gap:16px;box-sizing:border-box}
.nav-logo{display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0}
.nav-logo-icon{width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,#1A6FFF,#00C6FF);display:flex;align-items:center;justify-content:center;font-family:'Sora',sans-serif;font-weight:800;font-size:14px;color:#fff;letter-spacing:-.5px}
.nav-logo-text{font-family:'Sora',sans-serif;font-weight:700;font-size:17px;color:var(--ins-text);white-space:nowrap}
.nav-logo-text .dot{color:var(--ins-cyan)}
.nav-links{display:flex!important;align-items:center;gap:2px;flex:1;justify-content:center;flex-wrap:nowrap;list-style:none}
.nav-link{color:var(--ins-text2);text-decoration:none;font-size:14px;font-weight:500;padding:8px 12px;border-radius:6px;transition:color .2s;white-space:nowrap;flex-shrink:0}
.nav-link:hover,.nav-link.active{color:var(--ins-cyan)}
.nav-dropdown{position:relative;flex-shrink:0;padding-bottom:8px}
.nav-dropdown-btn{background:none;border:none;cursor:pointer;color:var(--ins-text2);font-size:14px;font-weight:500;padding:8px 12px;display:flex;align-items:center;gap:4px;transition:color .2s;font-family:'Plus Jakarta Sans',sans-serif;white-space:nowrap;border-radius:6px}
.nav-dropdown:hover .nav-dropdown-btn,.nav-dropdown-btn[aria-expanded="true"]{color:var(--ins-cyan)}
.nav-dropdown-btn svg{opacity:.55;transition:transform .2s}
.nav-dropdown:hover .nav-dropdown-btn svg{transform:rotate(180deg)}
.nav-dropdown-panel{display:none;position:absolute;top:100%;left:50%;transform:translateX(-50%);background:var(--ins-surface2);border:1px solid var(--ins-border);border-radius:12px;padding:8px;min-width:230px;box-shadow:0 8px 32px rgba(0,0,0,.35);z-index:200}
.nav-dropdown:hover .nav-dropdown-panel{display:block;animation:nbFadeDown .15s ease}
@keyframes nbFadeDown{from{opacity:0;transform:translateX(-50%) translateY(-6px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}
.dropdown-item{display:block;padding:10px 14px;border-radius:8px;text-decoration:none;transition:background .15s}
.dropdown-item:hover{background:var(--ins-navy3)}
.dropdown-item-label{font-size:13px;font-weight:600;color:var(--ins-text)}
.dropdown-item-desc{font-size:11px;color:var(--ins-text3);margin-top:2px}
.nav-right{display:flex;align-items:center;gap:10px;flex-shrink:0}
.nav-login{color:var(--ins-text2);font-size:14px;font-weight:500;text-decoration:none;white-space:nowrap;transition:color .2s}
.nav-login:hover{color:var(--ins-cyan)}
.nav-cta{background:var(--ins-blue2);color:#fff;padding:9px 20px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;border:1px solid rgba(255,255,255,.1);transition:background .2s,transform .2s;white-space:nowrap}
.nav-cta:hover{background:#2478FF;transform:translateY(-1px)}
.nav-icon-btn{background:none;border:1px solid var(--ins-border);border-radius:8px;padding:6px 10px;cursor:pointer;font-size:16px;color:var(--ins-text2);display:flex;align-items:center;justify-content:center;transition:border-color .2s,color .2s;font-family:'Plus Jakarta Sans',sans-serif}
.nav-icon-btn:hover{border-color:var(--ins-cyan);color:var(--ins-cyan)}
#theme-btn{width:36px;height:34px}
#locale-btn{font-size:12px;white-space:nowrap}
@media(max-width:900px){.nav-links{display:none!important}.nav-login{display:none}}
</style>
</head>
<body <?php body_class( 'abt-page' ); ?>>
<?php wp_body_open(); ?>

<!-- ── Shared Navbar (matches page-home.php) ── -->
<nav id="navbar">
  <div class="nav-inner">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo" aria-label="AI BaoTech – Trang chủ">
      <div class="nav-logo-icon" aria-hidden="true">AI</div>
      <span class="nav-logo-text">BaoTech<span class="dot">.</span></span>
    </a>
    <div class="nav-links" role="navigation" aria-label="Điều hướng chính">
      <!-- Sản phẩm dropdown -->
      <div class="nav-dropdown">
        <button class="nav-dropdown-btn<?php echo in_array($nav_active,['san-pham']) ? ' active' : ''; ?>" aria-haspopup="true" aria-expanded="false">
          Sản phẩm
          <svg width="11" height="11" viewBox="0 0 12 12" fill="currentColor" aria-hidden="true"><path d="M6 8L1 3h10z"/></svg>
        </button>
        <div class="nav-dropdown-panel" role="menu">
          <a href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>" class="dropdown-item" role="menuitem">
            <div class="dropdown-item-label">Tổng quan sản phẩm</div>
            <div class="dropdown-item-desc">6 AI Agents chuyên biệt</div>
          </a>
          <a href="<?php echo esc_url( home_url( '/tinh-nang/' ) ); ?>" class="dropdown-item" role="menuitem">
            <div class="dropdown-item-label">Tính năng chi tiết</div>
            <div class="dropdown-item-desc">Fraud, Pricing, UW, Compliance...</div>
          </a>
          <a href="<?php echo esc_url( home_url( '/kien-truc/' ) ); ?>" class="dropdown-item" role="menuitem">
            <div class="dropdown-item-label">Kiến trúc hệ thống</div>
            <div class="dropdown-item-desc">5-layer Insurance OS</div>
          </a>
        </div>
      </div>
      <!-- Giải pháp dropdown -->
      <div class="nav-dropdown">
        <button class="nav-dropdown-btn<?php echo $nav_active === 'giai-phap' ? ' active' : ''; ?>" aria-haspopup="true" aria-expanded="false">
          Giải pháp
          <svg width="11" height="11" viewBox="0 0 12 12" fill="currentColor" aria-hidden="true"><path d="M6 8L1 3h10z"/></svg>
        </button>
        <div class="nav-dropdown-panel" role="menu">
          <a href="<?php echo esc_url( home_url( '/giai-phap/' ) ); ?>" class="dropdown-item" role="menuitem">
            <div class="dropdown-item-label">Theo ngành</div>
            <div class="dropdown-item-desc">Motor, Health, Property, Agriculture...</div>
          </a>
          <a href="<?php echo esc_url( home_url( '/tich-hop/' ) ); ?>" class="dropdown-item" role="menuitem">
            <div class="dropdown-item-label">Tích hợp &amp; API</div>
            <div class="dropdown-item-desc">REST API, Webhook, SDK</div>
          </a>
          <a href="<?php echo esc_url( home_url( '/bao-mat/' ) ); ?>" class="dropdown-item" role="menuitem">
            <div class="dropdown-item-label">Bảo mật</div>
            <div class="dropdown-item-desc">ISO 27001 · SOC 2 · IFRS 17</div>
          </a>
        </div>
      </div>
      <a href="<?php echo esc_url( home_url( '/bao-gia/' ) ); ?>" class="nav-link<?php echo $nav_active === 'bao-gia' ? ' active' : ''; ?>">Bảng giá</a>
      <a href="<?php echo esc_url( home_url( '/ve-chung-toi/' ) ); ?>" class="nav-link<?php echo $nav_active === 've-chung-toi' ? ' active' : ''; ?>">Về chúng tôi</a>
    </div>
    <div class="nav-right">
      <a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>" class="nav-login">Đăng nhập</a>
      <a class="nav-cta" href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>">Liên hệ tư vấn →</a>
      <button class="nav-icon-btn" id="theme-btn" aria-label="Chuyển sang giao diện sáng">
        <svg id="icon-moon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        <svg id="icon-sun" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
      </button>
    </div>
  </div>
</nav>
<script>
(function(){
  var nb=document.getElementById('navbar');
  if(nb)window.addEventListener('scroll',function(){nb.classList.toggle('scrolled',window.scrollY>10);},{passive:true});
  var btn=document.getElementById('theme-btn'),moon=document.getElementById('icon-moon'),sun=document.getElementById('icon-sun');
  if(btn){
    var saved=localStorage.getItem('abt-theme')||'dark';
    document.documentElement.setAttribute('data-theme',saved);
    if(saved==='light'){moon.style.display='none';sun.style.display='';}
    btn.addEventListener('click',function(){
      var next=document.documentElement.getAttribute('data-theme')==='dark'?'light':'dark';
      document.documentElement.setAttribute('data-theme',next);
      localStorage.setItem('abt-theme',next);
      if(next==='dark'){moon.style.display='';sun.style.display='none';}else{moon.style.display='none';sun.style.display='';}
    });
  }
  document.addEventListener('click',function(e){
    document.querySelectorAll('.nav-dropdown-btn').forEach(function(b){b.setAttribute('aria-expanded','false');});
  });
})();
</script>

<?php echo $body; ?>

<!-- ── Shared Footer ── -->
<footer style="background:var(--navy2);border-top:1px solid var(--border);padding:60px 5% 36px;font-family:var(--font-ui)">
  <div style="max-width:1240px;margin:0 auto">
    <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:48px">
      <div>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none;margin-bottom:16px">
          <div style="width:36px;height:36px;background:linear-gradient(135deg,var(--blue),var(--cyan));border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:var(--font-head);font-weight:800;font-size:14px;color:#fff">AI</div>
          <span style="font-family:var(--font-head);font-weight:700;font-size:18px;color:var(--text)">BaoTech<span style="color:var(--cyan)">.</span></span>
        </a>
        <p style="font-size:14px;color:var(--text3);line-height:1.65;max-width:280px">Insurance Operating System thế hệ mới — tự động hóa toàn diện nghiệp vụ bảo hiểm với sức mạnh AI, đảm bảo tuân thủ và minh bạch.</p>
      </div>
      <div>
        <h4 style="font-family:var(--font-head);font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text3);margin-bottom:16px">Sản phẩm</h4>
        <ul style="list-style:none;padding:0;margin:0">
          <li><a href="<?php echo esc_url( home_url( '/kien-truc/' ) ); ?>" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">Kiến trúc hệ thống</a></li>
          <li><a href="<?php echo esc_url( home_url( '/san-pham/' ) ); ?>"  style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">AI Agents</a></li>
          <li><a href="<?php echo esc_url( home_url( '/tinh-nang/' ) ); ?>" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">Control Panel</a></li>
          <li><a href="#" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">Governance</a></li>
        </ul>
      </div>
      <div>
        <h4 style="font-family:var(--font-head);font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text3);margin-bottom:16px">Giải pháp</h4>
        <ul style="list-style:none;padding:0;margin:0">
          <li><a href="<?php echo esc_url( home_url( '/giai-phap/' ) ); ?>" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">Bảo hiểm nhân thọ</a></li>
          <li><a href="<?php echo esc_url( home_url( '/giai-phap/' ) ); ?>" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">Bảo hiểm phi nhân thọ</a></li>
          <li><a href="<?php echo esc_url( home_url( '/giai-phap/' ) ); ?>" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">Bảo hiểm y tế</a></li>
          <li><a href="#" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">InsurTech Startup</a></li>
        </ul>
      </div>
      <div>
        <h4 style="font-family:var(--font-head);font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text3);margin-bottom:16px">Liên hệ</h4>
        <ul style="list-style:none;padding:0;margin:0">
          <li><a href="mailto:contact@baotech.vn" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">contact@baotech.vn</a></li>
          <li><a href="<?php echo esc_url( home_url( '/tich-hop/' ) ); ?>" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">Tài liệu kỹ thuật</a></li>
          <li><a href="#" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">Blog &amp; Case studies</a></li>
          <li><a href="<?php echo esc_url( home_url( '/ve-chung-toi/' ) ); ?>" style="color:var(--text2);text-decoration:none;font-size:14px;display:block;padding-bottom:10px;transition:color .2s" onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text2)'">Về chúng tôi</a></li>
        </ul>
      </div>
    </div>
    <div style="border-top:1px solid var(--border);padding-top:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
      <span style="font-size:13px;color:var(--text3)">© 2024 AI BaoTech. Bảo lưu mọi quyền.</span>
      <div style="display:flex;gap:20px">
        <a href="<?php echo esc_url( home_url( '/bao-mat/' ) ); ?>" style="color:var(--text3);font-size:13px;text-decoration:none;transition:color .2s" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--text3)'">Chính sách bảo mật</a>
        <a href="#" style="color:var(--text3);font-size:13px;text-decoration:none;transition:color .2s" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--text3)'">Điều khoản sử dụng</a>
        <a href="#" style="color:var(--text3);font-size:13px;text-decoration:none;transition:color .2s" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--text3)'">ISMS Policy</a>
      </div>
    </div>
  </div>
</footer>

<?php
/* ── Filtered wp_footer: strip injected stylesheets ── */
ob_start();
wp_footer();
$wf = ob_get_clean();
// Remove any <link rel="stylesheet"> injected by plugins/WP.
$wf = preg_replace( '/<link[^>]*rel=[\'"]stylesheet[\'"][^>]*>/i', '', $wf );
// Remove inline <style> blocks injected after wp_footer (rare but possible).
$wf = preg_replace( '/<style\b[^>]*id=["\'](?:global-styles|classic-theme-styles|wp-block-library)[^"\']*["\'][^>]*>.*?<\/style>/is', '', $wf );
echo $wf;
?>
</body>
</html>
