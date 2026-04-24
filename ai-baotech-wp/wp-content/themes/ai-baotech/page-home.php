<?php
/**
 * Template Name: Home – AI BaoTech
 *
 * @package ai-baotech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ─────────────────────────────────────────────
 * Helper: get ACF field with fallback.
 * Works with ACF Pro, ACF Free, and SCF.
 * ───────────────────────────────────────────── */
function abt_field( $name, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$val = get_field( $name );
	return ( $val !== null && $val !== '' && $val !== false ) ? $val : $default;
}

/* ─────────────────────────────────────────────
 * Helper: render arch-items-grid per layer index.
 * Items are kept hardcoded; only layer header is ACF-editable.
 * ───────────────────────────────────────────── */
function abt_arch_items( $idx ) {
	$layers = [
		1 => [
			['📋', 'Policy Core System',  'Quản lý đơn bảo hiểm'],
			['⚖️', 'Claims Engine',        'Xử lý bồi thường'],
			['👥', 'CRM System',           'Quản lý khách hàng'],
			['💳', 'Billing System',       'Thanh toán & phí'],
			['📈', 'Credit Bureau',        'Dữ liệu tín dụng'],
			['🔄', 'ETL Pipeline',         'Extract–Transform–Load'],
		],
		2 => [
			['🗃️', 'Unified Dataset', 'Dữ liệu hội tụ'],
			['🧹', 'Data Cleansing',  'Làm sạch dữ liệu'],
			['🏷️', 'Schema Mapping',  'Chuẩn hóa schema'],
		],
		3 => [
			['🕵️', 'Fraud Agent',      'Phát hiện gian lận'],
			['💰', 'Pricing Agent',    'Định phí tự động'],
			['📝', 'UW Agent',         'Thẩm định bảo lãnh'],
			['🧾', 'Billing Agent',    'Xử lý hóa đơn'],
			['📐', 'Actuarial Agent',  'Tính toán định phí'],
			['📊', 'Reporting Agent',  'Lập báo cáo tự động'],
		],
		4 => [
			['📉', 'Dashboard',        'KPI thời gian thực'],
			['🔎', 'Decision Explorer','Giải thích AI'],
			['🛡️', 'Fraud Detection',  'Kiểm soát gian lận'],
			['🏷️', 'Pricing & UW',     'Phí & thẩm định'],
		],
		5 => [
			['🖐️', 'Override Control', 'Ghi đè quyết định AI'],
			['📋', 'Audit Log',        'Nhật ký kiểm soát'],
			['🔍', 'Audit Trail',      'Lưu vết toàn bộ'],
			['🔔', 'Alerts & Reports', 'Báo cáo tự động'],
		],
	];
	$items = isset( $layers[ $idx ] ) ? $layers[ $idx ] : [];
	if ( empty( $items ) ) return;
	echo '<div class="arch-items-grid">';
	foreach ( $items as $item ) {
		echo '<div class="arch-item">';
		echo '<div class="arch-item-icon">' . esc_html( $item[0] ) . '</div>';
		echo '<div class="arch-item-label">' . esc_html( $item[1] ) . '</div>';
		echo '<div class="arch-item-sub">' . esc_html( $item[2] ) . '</div>';
		echo '</div>';
	}
	echo '</div>';
}

/* ─────────────────────────────────────────────
 * Pre-fetch all scalar ACF fields up-front
 * so templates stay clean.
 * ───────────────────────────────────────────── */

// Nav
$nav_cta_text = abt_field( 'abt_nav_cta_text', 'Liên hệ tư vấn →' );
$nav_cta_url  = abt_field( 'abt_nav_cta_url',  home_url( '/lien-he/' ) );

// Hero
$hero_badge     = abt_field( 'abt_hero_badge',         'Insurance Operating System – Thế hệ mới' );
$hero_h1_line1  = abt_field( 'abt_hero_h1_line1',      'Vận hành bảo hiểm' );
$hero_h1_hl     = abt_field( 'abt_hero_h1_highlight',  'AI BaoTech' );
$hero_sub       = abt_field( 'abt_hero_sub',            'Nền tảng AI toàn diện cho doanh nghiệp bảo hiểm – tự động hóa thẩm định, phát hiện gian lận, định phí và báo cáo tuân thủ trong một hệ sinh thái duy nhất.' );
$hero_btn1_text = abt_field( 'abt_hero_btn1_text',      'Khám phá hệ thống ↓' );
$hero_btn1_url  = abt_field( 'abt_hero_btn1_url',       '#architecture' );
$hero_btn2_text = abt_field( 'abt_hero_btn2_text',      'Xem demo live' );
$hero_btn2_url  = abt_field( 'abt_hero_btn2_url',       '#cta' );

// About
$about_label = abt_field( 'abt_about_label',     'Tổng quan' );
$about_title = abt_field( 'abt_about_title',     'Tại sao chọn' );
$about_hl    = abt_field( 'abt_about_title_hl',  'AI BaoTech?' );
$about_desc  = abt_field( 'abt_about_desc',      'Được thiết kế cho thị trường bảo hiểm Việt Nam và Đông Nam Á – đáp ứng chuẩn quản lý, tích hợp nhanh, vận hành minh bạch.' );

// Architecture
$arch_label = abt_field( 'abt_arch_label',     'Kiến trúc' );
$arch_title = abt_field( 'abt_arch_title',     'Kiến trúc' );
$arch_hl    = abt_field( 'abt_arch_title_hl',  'phân lớp chức năng' );
$arch_desc  = abt_field( 'abt_arch_desc',      '5 lớp kết hợp chặt chẽ đảm bảo dữ liệu chạy liên tục từ nguồn ngoài đến quyết định AI và báo cáo quản lý.' );

// Agents
$agents_label = abt_field( 'abt_agents_label',     'AI Agents' );
$agents_title = abt_field( 'abt_agents_title',     '6 AI Agents' );
$agents_hl    = abt_field( 'abt_agents_title_hl',  'chuyên biệt' );
$agents_desc  = abt_field( 'abt_agents_desc',      'Mỗi Agent được huấn luyện chuyên sâu cho một nghiệp vụ bảo hiểm cụ thể, hoạt động song song và tự động trong thời gian thực.' );

// Dashboard
$dash_label = abt_field( 'abt_dash_label',     'Control Panel' );
$dash_title = abt_field( 'abt_dash_title',     'Dashboard' );
$dash_hl    = abt_field( 'abt_dash_title_hl',  'thời gian thực' );
$dash_desc  = abt_field( 'abt_dash_desc',      'Toàn bộ hoạt động vận hành trong một màn hình. Nghiệp vụ viên và quản lý theo dõi, ra quyết định và can thiệp ngay khi cần.' );

// Governance
$gov_label = abt_field( 'abt_gov_label',     'Quản Trị' );
$gov_title = abt_field( 'abt_gov_title',     'Human-in-the-loop &' );
$gov_hl    = abt_field( 'abt_gov_title_hl',  'Governance' );
$gov_desc  = abt_field( 'abt_gov_desc',      'AI hoạt động – con người kiểm soát. Hệ thống đảm bảo mọi quyết định quan trọng đều có thể can thiệp, ghi vết và giải thích.' );

// Workflow
$wf_label = abt_field( 'abt_wf_label',     'Quy Trình' );
$wf_title = abt_field( 'abt_wf_title',     'Luồng xử lý' );
$wf_hl    = abt_field( 'abt_wf_title_hl',  'từ đầu đến cuối' );
$wf_desc  = abt_field( 'abt_wf_desc',      'Từ khi khách hàng nộp hồ sơ đến khi nhận quyết định – toàn bộ quy trình được tự động hóa với sự kiểm soát của con người ở các điểm quan trọng.' );

// Integration
$int_label = abt_field( 'abt_int_label',     'Tích hợp' );
$int_title = abt_field( 'abt_int_title',     'Kết nối' );
$int_hl    = abt_field( 'abt_int_title_hl',  'mọi hệ thống' );
$int_desc  = abt_field( 'abt_int_desc',      'Tích hợp linh hoạt qua REST API và ETL Pipeline – không cần thay thế hạ tầng hiện có.' );

// CTA
$cta_label     = abt_field( 'abt_cta_label',     'Bắt đầu' );
$cta_title     = abt_field( 'abt_cta_title',     'Sẵn sàng chuyển đổi vận hành bảo hiểm' );
$cta_hl        = abt_field( 'abt_cta_title_hl',  'của bạn?' );
$cta_desc      = abt_field( 'abt_cta_desc',      'Liên hệ đội ngũ AI BaoTech để được tư vấn giải pháp phù hợp với quy mô và đặc thù của doanh nghiệp bảo hiểm của bạn.' );
$cta_btn1_text = abt_field( 'abt_cta_btn1_text', 'Liên hệ tư vấn ngay →' );
$cta_btn1_url  = abt_field( 'abt_cta_btn1_url',  '#' );
$cta_btn2_text = abt_field( 'abt_cta_btn2_text', 'Xem tài liệu kiến trúc' );
$cta_btn2_url  = abt_field( 'abt_cta_btn2_url',  '#architecture' );

// Footer
$footer_brand_desc = abt_field( 'abt_footer_brand_desc', 'Insurance Operating System thế hệ mới – tự động hóa toàn diện nghiệp vụ bảo hiểm với sức mạnh AI, đảm bảo tuân thủ và minh bạch.' );
$footer_col1_title = abt_field( 'abt_footer_col1_title', 'Sản phẩm' );
$footer_col2_title = abt_field( 'abt_footer_col2_title', 'Giải pháp' );
$footer_col3_title = abt_field( 'abt_footer_col3_title', 'Liên hệ' );
$footer_copyright  = abt_field( 'abt_footer_copyright',  '© 2024 AI BaoTech. Bảo lưu mọi quyền.' );
$footer_col1_links   = abt_field( 'abt_footer_col1_links',   '<ul><li><a href="' . home_url('/kien-truc/') . '">Kiến trúc hệ thống</a></li><li><a href="' . home_url('/tinh-nang/') . '">Tính năng</a></li><li><a href="' . home_url('/san-pham/') . '">Sản phẩm</a></li><li><a href="' . home_url('/bao-gia/') . '">Bảng giá</a></li></ul>' );
$footer_col2_links   = abt_field( 'abt_footer_col2_links',   '<ul><li><a href="' . home_url('/giai-phap/') . '">Theo ngành</a></li><li><a href="' . home_url('/tich-hop/') . '">Tích hợp &amp; API</a></li><li><a href="' . home_url('/bao-mat/') . '">Bảo mật</a></li><li><a href="' . home_url('/ve-chung-toi/') . '">Về chúng tôi</a></li></ul>' );
$footer_col3_links   = abt_field( 'abt_footer_col3_links',   '<ul><li><a href="mailto:info@aibaotech.vn">info@aibaotech.vn</a></li><li><a href="' . home_url('/lien-he/') . '">Liên hệ tư vấn</a></li><li><a href="' . home_url('/ve-chung-toi/') . '">Về chúng tôi</a></li></ul>' );
$footer_bottom_links = abt_field( 'abt_footer_bottom_links', '<a href="' . home_url('/bao-mat/') . '">Chính sách bảo mật</a> <a href="#">Điều khoản sử dụng</a> <a href="#">ISMS Policy</a>' );

?><!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="dark">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style><?php ob_start(); ?>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --navy:#050D1E;
  --navy2:#0A1628;
  --navy3:#0F1F3D;
  --blue:#1A5FE8;
  --blue2:#1E6FFF;
  --cyan:#00C4E8;
  --cyan2:#00E5FF;
  --surface:#0D1E3C;
  --surface2:#112448;
  --border:#1E3460;
  --border2:#253D6B;
  --text:#E4ECFF;
  --text2:#8BA3CC;
  --text3:#5A7399;
  --accent:#FF6B35;
  --green:#00D68F;
  --amber:#F5A623;
  --font-head:'Sora',sans-serif;
  --font-body:'Plus Jakarta Sans',sans-serif;
}
html{scroll-behavior:smooth;background:#050D1E!important}
body{background:#050D1E!important;color:#E4ECFF!important;font-family:var(--font-body);line-height:1.6;overflow-x:hidden}
nav{position:fixed;top:0;left:0;right:0;z-index:100;background:rgba(5,13,30,0.85);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);padding:0 5%;height:68px;display:flex;align-items:center;justify-content:space-between}
.nav-logo{display:flex;align-items:center;gap:10px;text-decoration:none}
.nav-logo-icon{width:36px;height:36px;background:linear-gradient(135deg,var(--blue),var(--cyan));border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:var(--font-head);font-weight:800;font-size:14px;color:#fff;letter-spacing:-0.5px}
.nav-logo-text{font-family:var(--font-head);font-weight:700;font-size:17px;color:var(--text)}
.nav-logo-text span{color:var(--cyan)}
.nav-links{display:flex;gap:32px;list-style:none}
.nav-links a{color:var(--text2);text-decoration:none;font-size:14px;font-weight:500;transition:color .2s}
.nav-links a:hover{color:var(--cyan)}
.nav-cta{background:var(--blue2);color:#fff;padding:9px 22px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;transition:all .2s;border:1px solid rgba(255,255,255,0.1)}
.nav-cta:hover{background:#2478FF;transform:translateY(-1px)}
.hero{min-height:100vh;display:flex;align-items:center;padding:100px 5% 60px;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;top:-200px;right:-100px;width:700px;height:700px;background:radial-gradient(circle,rgba(26,95,232,0.12) 0%,transparent 70%);pointer-events:none}
.hero::after{content:'';position:absolute;bottom:-100px;left:-100px;width:500px;height:500px;background:radial-gradient(circle,rgba(0,196,232,0.08) 0%,transparent 70%);pointer-events:none}
.hero-grid{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;max-width:1240px;margin:0 auto;width:100%;position:relative;z-index:1}
.hero-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(26,95,232,0.15);border:1px solid rgba(26,95,232,0.35);padding:6px 14px;border-radius:20px;font-size:12px;font-weight:600;color:var(--cyan);margin-bottom:24px;letter-spacing:0.5px}
.hero-badge-dot{width:7px;height:7px;border-radius:50%;background:var(--cyan);animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.5;transform:scale(1.3)}}
.hero h1{font-family:var(--font-head);font-size:clamp(36px,5vw,58px);font-weight:800;line-height:1.1;letter-spacing:-1px;margin-bottom:20px}
.hero h1 span{background:linear-gradient(90deg,var(--blue2),var(--cyan));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.hero-sub{font-size:17px;color:var(--text2);line-height:1.7;margin-bottom:36px;max-width:520px}
.hero-actions{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:48px}
.btn-primary{background:linear-gradient(90deg,var(--blue),var(--blue2));color:#fff;padding:14px 28px;border-radius:10px;text-decoration:none;font-weight:600;font-size:15px;border:none;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:8px}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(26,111,255,0.35)}
.btn-outline{background:transparent;color:var(--text);padding:13px 28px;border-radius:10px;text-decoration:none;font-weight:500;font-size:15px;border:1px solid var(--border2);cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:8px}
.btn-outline:hover{border-color:var(--cyan);color:var(--cyan)}
.hero-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:var(--border);border:1px solid var(--border);border-radius:12px;overflow:hidden}
.hero-stat{background:var(--surface);padding:20px;text-align:center}
.hero-stat-num{font-family:var(--font-head);font-size:28px;font-weight:800;color:var(--cyan);display:block}
.hero-stat-label{font-size:12px;color:var(--text3);margin-top:2px}
.hero-visual{position:relative}
.arch-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:24px;position:relative;overflow:hidden}
.arch-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--blue),var(--cyan))}
.arch-header{display:flex;align-items:center;gap:10px;margin-bottom:20px}
.arch-title{font-family:var(--font-head);font-weight:700;font-size:15px}
.arch-badge{background:rgba(0,196,232,0.12);color:var(--cyan);padding:3px 10px;border-radius:12px;font-size:11px;font-weight:600}
.layer-list{display:flex;flex-direction:column;gap:10px}
.layer-item{display:flex;align-items:center;gap:12px;padding:12px 14px;background:var(--navy3);border-radius:10px;border:1px solid var(--border)}
.layer-icon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
.layer-info{flex:1}
.layer-name{font-size:13px;font-weight:600;color:var(--text)}
.layer-desc{font-size:11px;color:var(--text3);margin-top:1px}
.layer-count{font-size:11px;color:var(--cyan);font-weight:600}
section{padding:90px 5%}
.section-inner{max-width:1240px;margin:0 auto;width:100%}
.section-label{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--cyan);margin-bottom:14px}
.section-label::before{content:'';width:20px;height:2px;background:var(--cyan);border-radius:2px}
h2.section-title{font-family:var(--font-head);font-size:clamp(28px,4vw,42px);font-weight:800;line-height:1.15;letter-spacing:-0.5px;margin-bottom:16px}
h2.section-title span{background:linear-gradient(90deg,var(--blue2),var(--cyan));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.section-desc{font-size:16px;color:var(--text2);max-width:600px;line-height:1.7}
#about{background:var(--navy2)}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;margin-top:50px}
.about-features{display:flex;flex-direction:column;gap:20px}
.about-feat{display:flex;gap:16px;align-items:flex-start}
.about-feat-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.about-feat-title{font-weight:700;font-size:15px;margin-bottom:4px;font-family:var(--font-head)}
.about-feat-text{font-size:14px;color:var(--text2);line-height:1.6}
.value-cards{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.value-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:24px}
.value-card-num{font-family:var(--font-head);font-size:36px;font-weight:800;color:var(--cyan);line-height:1}
.value-card-label{font-size:13px;color:var(--text2);margin-top:6px}
.value-card-sub{font-size:11px;color:var(--text3);margin-top:2px}
#architecture{background:var(--navy)}
.arch-layers{display:flex;flex-direction:column;gap:16px;margin-top:50px}
.arch-layer{background:var(--surface);border:1px solid var(--border);border-radius:14px;overflow:hidden;transition:border-color .2s}
.arch-layer:hover{border-color:var(--border2)}
.arch-layer-header{display:flex;align-items:center;gap:16px;padding:20px 24px}
.arch-layer-num{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:var(--font-head);font-size:13px;font-weight:700;flex-shrink:0}
.arch-layer-title{font-family:var(--font-head);font-weight:700;font-size:16px;flex:1}
.arch-layer-tag{font-size:11px;padding:4px 12px;border-radius:20px;font-weight:600}
.arch-layer-body{padding:0 24px 24px;border-top:1px solid var(--border)}
.arch-items-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:10px;margin-top:16px}
.arch-item{background:var(--navy3);border:1px solid var(--border);border-radius:8px;padding:12px;text-align:center}
.arch-item-icon{font-size:20px;margin-bottom:6px}
.arch-item-label{font-size:12px;color:var(--text);font-weight:500}
.arch-item-sub{font-size:10px;color:var(--text3);margin-top:2px}
#agents{background:var(--navy2)}
.agents-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:50px}
.agent-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:28px;transition:all .25s;position:relative;overflow:hidden}
.agent-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:16px 16px 0 0}
.agent-card:hover{border-color:var(--border2);transform:translateY(-4px)}
.agent-icon-wrap{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:16px}
.agent-name{font-family:var(--font-head);font-size:17px;font-weight:700;margin-bottom:8px}
.agent-desc{font-size:14px;color:var(--text2);line-height:1.6;margin-bottom:16px}
.agent-metrics{display:flex;gap:12px}
.agent-metric{background:var(--navy3);border-radius:8px;padding:8px 12px;flex:1;text-align:center}
.agent-metric-val{font-family:var(--font-head);font-size:18px;font-weight:700}
.agent-metric-key{font-size:10px;color:var(--text3);margin-top:2px}
.agent-status{position:absolute;top:20px;right:20px;display:flex;align-items:center;gap:5px;font-size:11px;color:var(--green)}
.agent-status::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--green);animation:pulse 2s infinite}
#dashboard{background:var(--navy)}
.dash-preview{background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;margin-top:50px}
.dash-topbar{background:var(--navy3);border-bottom:1px solid var(--border);padding:14px 24px;display:flex;align-items:center;gap:16px}
.dash-topbar-title{font-family:var(--font-head);font-weight:700;font-size:14px}
.dash-tabs{display:flex;gap:4px;background:var(--navy);border-radius:8px;padding:3px}
.dash-tab{padding:6px 14px;border-radius:6px;font-size:12px;font-weight:500;color:var(--text3);cursor:pointer}
.dash-tab.active{background:var(--surface);color:var(--text)}
.dash-body{padding:24px}
.dash-kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
.kpi-card{background:var(--navy3);border:1px solid var(--border);border-radius:12px;padding:18px}
.kpi-label{font-size:11px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px}
.kpi-val{font-family:var(--font-head);font-size:26px;font-weight:800;line-height:1}
.kpi-change{font-size:11px;margin-top:6px}
.kpi-up{color:var(--green)}
.kpi-down{color:#FF4D4D}
.dash-row{display:grid;grid-template-columns:1.6fr 1fr;gap:16px;margin-top:16px}
.chart-box{background:var(--navy3);border:1px solid var(--border);border-radius:12px;padding:20px}
.chart-box-title{font-size:13px;font-weight:600;margin-bottom:16px;color:var(--text2)}
.bar-chart{display:flex;align-items:flex-end;gap:8px;height:100px}
.bar{border-radius:4px 4px 0 0;flex:1;position:relative;cursor:pointer;transition:opacity .2s}
.bar:hover{opacity:0.8}
.bar-label{position:absolute;bottom:-20px;left:50%;transform:translateX(-50%);font-size:9px;color:var(--text3);white-space:nowrap}
.bar-val{position:absolute;top:-18px;left:50%;transform:translateX(-50%);font-size:9px;color:var(--text2);white-space:nowrap}
.mini-list{display:flex;flex-direction:column;gap:10px}
.mini-row{display:flex;align-items:center;gap:10px}
.mini-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
.mini-label{font-size:13px;color:var(--text2);flex:1}
.mini-val{font-size:13px;font-weight:600}
.mini-bar-wrap{height:4px;background:var(--border);border-radius:2px;flex:1;margin-left:6px}
.mini-bar-fill{height:4px;border-radius:2px}
#governance{background:var(--navy2)}
.gov-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;margin-top:50px}
.gov-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:28px}
.gov-card-icon{font-size:28px;margin-bottom:16px}
.gov-card-title{font-family:var(--font-head);font-size:18px;font-weight:700;margin-bottom:10px}
.gov-card-desc{font-size:14px;color:var(--text2);line-height:1.65;margin-bottom:18px}
.gov-features{display:flex;flex-direction:column;gap:8px}
.gov-feat{display:flex;align-items:center;gap:10px;font-size:13px;color:var(--text2)}
.gov-feat::before{content:'✓';color:var(--green);font-weight:700;flex-shrink:0}
#workflow{background:var(--navy)}
.workflow-steps{display:grid;grid-template-columns:repeat(5,1fr);gap:0;margin-top:50px;position:relative}
.workflow-steps::before{content:'';position:absolute;top:28px;left:10%;right:10%;height:2px;background:linear-gradient(90deg,var(--blue) 0%,var(--cyan) 100%);z-index:0}
.wf-step{display:flex;flex-direction:column;align-items:center;text-align:center;position:relative;z-index:1}
.wf-circle{width:56px;height:56px;border-radius:50%;background:var(--surface);border:2px solid var(--blue);display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:16px;transition:all .2s}
.wf-step:hover .wf-circle{background:var(--blue);border-color:var(--cyan)}
.wf-label{font-size:13px;font-weight:600;font-family:var(--font-head);color:var(--text);margin-bottom:4px}
.wf-desc{font-size:11px;color:var(--text3);line-height:1.5;max-width:100px}
#integration{background:var(--navy2)}
.integrations-row{display:flex;flex-wrap:wrap;gap:14px;margin-top:40px}
.int-badge{display:flex;align-items:center;gap:8px;background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:12px 18px;transition:all .2s}
.int-badge:hover{border-color:var(--border2)}
.int-badge-icon{font-size:18px}
.int-badge-label{font-size:13px;font-weight:500}
.int-badge-type{font-size:10px;color:var(--text3)}
#cta{background:var(--navy);position:relative;overflow:hidden;text-align:center}
#cta::before{content:'';position:absolute;top:-200px;left:50%;transform:translateX(-50%);width:800px;height:800px;background:radial-gradient(circle,rgba(26,95,232,0.14) 0%,transparent 65%);pointer-events:none}
.cta-inner{max-width:640px;margin:0 auto;width:100%;position:relative;z-index:1}
.cta-inner h2{font-family:var(--font-head);font-size:clamp(28px,4vw,46px);font-weight:800;margin-bottom:16px;line-height:1.1}
.cta-inner p{font-size:16px;color:var(--text2);margin-bottom:36px}
.cta-actions{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}
footer{background:var(--navy2);border-top:1px solid var(--border);padding:60px 5% 36px}
.footer-inner{max-width:1240px;margin:0 auto;width:100%}
.footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:48px}
.footer-brand p{font-size:14px;color:var(--text3);margin-top:12px;line-height:1.65;max-width:280px}
.footer-col h4{font-family:var(--font-head);font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text3);margin-bottom:16px}
.footer-col ul{list-style:none;display:flex;flex-direction:column;gap:10px}
.footer-col ul a{color:var(--text2);text-decoration:none;font-size:14px;transition:color .2s}
.footer-col ul a:hover{color:var(--cyan)}
.footer-bottom{border-top:1px solid var(--border);padding-top:24px;display:flex;align-items:center;justify-content:space-between}
.footer-copy{font-size:13px;color:var(--text3)}
.footer-links{display:flex;gap:20px}
.footer-links a{color:var(--text3);text-decoration:none;font-size:13px;transition:color .2s}
.footer-links a:hover{color:var(--text)}
.tag{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}
.tag-blue{background:rgba(26,95,232,0.15);color:#5B96FF;border:1px solid rgba(26,95,232,0.25)}
.tag-cyan{background:rgba(0,196,232,0.12);color:var(--cyan);border:1px solid rgba(0,196,232,0.2)}
.tag-green{background:rgba(0,214,143,0.12);color:var(--green);border:1px solid rgba(0,214,143,0.2)}
.tag-amber{background:rgba(245,166,35,0.12);color:var(--amber);border:1px solid rgba(245,166,35,0.2)}
.tag-red{background:rgba(255,77,77,0.12);color:#FF7070;border:1px solid rgba(255,77,77,0.2)}
.divider{height:1px;background:var(--border);margin:0}
@media(max-width:900px){
  .hero-grid,.about-grid{grid-template-columns:1fr}
  .hero-visual{display:none}
  .agents-grid{grid-template-columns:1fr 1fr}
  .dash-kpis{grid-template-columns:1fr 1fr}
  .dash-row{grid-template-columns:1fr}
  .workflow-steps{grid-template-columns:1fr;gap:20px}
  .workflow-steps::before{display:none}
  .footer-top{grid-template-columns:1fr 1fr}
  .gov-grid{grid-template-columns:1fr}
  .nav-links{display:none}
}
@media(max-width:600px){
  .agents-grid,.gov-grid,.value-cards,.dash-kpis{grid-template-columns:1fr}
  .footer-top{grid-template-columns:1fr}
}
<?php
$css = ob_get_clean();
$css = preg_replace( '!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css );
$css = preg_replace( '/\s+/', ' ', $css );
$css = preg_replace( '/\s*([{}:;,])\s*/', '$1', $css );
$css = str_replace( ';}', '}', $css );
echo trim( $css );
?></style>
<?php wp_head(); ?>
<style>
/* ── Reset mọi thứ WP theme có thể inject ── */
html{margin-top:0!important;padding:0!important;background:#050D1E!important}
body{display:block!important;background:#050D1E!important;color:#E4ECFF!important;margin:0!important;padding:0!important;width:100%!important;max-width:100%!important;min-width:0!important;float:none!important;box-sizing:border-box!important}
/* Reset layout wrappers từ block theme / classic theme */
.wp-site-blocks,#page,.site,.site-content,.site-main,#main,#primary,
.entry,.entry-content,.post,.page,.hentry,
.container,.container-fluid,.content-area,.content-wrapper,
.wp-block-group,.wp-block-group__inner-container,
.is-layout-constrained,.is-layout-flow{
  display:block!important;max-width:100%!important;width:100%!important;
  padding:0!important;margin:0!important;float:none!important;
  background:transparent!important;box-sizing:border-box!important
}
/* Bảo vệ các section của theme khỏi bị WP override */
section{
  display:block!important;
  width:100%!important;
  max-width:100%!important;
  box-sizing:border-box!important;
  margin-left:0!important;
  margin-right:0!important;
}
.section-inner{
  box-sizing:border-box!important;
}
/* Override constrained-layout children nếu WP inject */
.is-layout-constrained > *,
.is-layout-constrained > :where(:not(.alignleft):not(.alignright):not(.alignfull)){
  max-width:100%!important;
  margin-left:0!important;
  margin-right:0!important;
}
/* Ẩn admin bar */
#wpadminbar{display:none!important}
</style>
<style>
/* ─── Design tokens navbar ───────────────────────────── */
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
/* ─── Navbar shell ───────────────────────────────────── */
#navbar{
  position:fixed;top:0;left:0;right:0;z-index:100;
  background:var(--navbar-bg);
  backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
  border-bottom:1px solid var(--navbar-border);
  transition:background .2s;
  /* reset WP override */
  display:block!important;padding:0!important;margin:0!important;
  width:100%!important;max-width:100%!important;
}
#navbar.scrolled{background:var(--navbar-bg-scrolled)}
.nav-inner{
  max-width:1240px;margin:0 auto;padding:0 5%;height:68px;
  display:flex!important;align-items:center;justify-content:space-between;gap:16px;
  box-sizing:border-box;
}
/* ─── Logo ───────────────────────────────────────────── */
.nav-logo{display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0}
.nav-logo-icon{
  width:36px;height:36px;border-radius:8px;
  background:linear-gradient(135deg,#1A6FFF,#00C6FF);
  display:flex;align-items:center;justify-content:center;
  font-family:'Sora',sans-serif;font-weight:800;font-size:14px;color:#fff;letter-spacing:-.5px
}
.nav-logo-text{font-family:'Sora',sans-serif;font-weight:700;font-size:17px;color:var(--ins-text);white-space:nowrap}
.nav-logo-text .dot{color:var(--ins-cyan)}
/* ─── Center links ───────────────────────────────────── */
.nav-links{
  display:flex!important;align-items:center;gap:2px;
  flex:1;justify-content:center;flex-wrap:nowrap;list-style:none;
}
.nav-link{
  color:var(--ins-text2);text-decoration:none;font-size:14px;font-weight:500;
  padding:8px 12px;border-radius:6px;transition:color .2s;white-space:nowrap;flex-shrink:0
}
.nav-link:hover{color:var(--ins-cyan)}
/* ─── Dropdown ───────────────────────────────────────── */
.nav-dropdown{position:relative;flex-shrink:0;padding-bottom:8px}
.nav-dropdown-btn{
  background:none;border:none;cursor:pointer;color:var(--ins-text2);
  font-size:14px;font-weight:500;padding:8px 12px;
  display:flex;align-items:center;gap:4px;transition:color .2s;
  font-family:'Plus Jakarta Sans',sans-serif;white-space:nowrap;border-radius:6px
}
.nav-dropdown:hover .nav-dropdown-btn,
.nav-dropdown-btn[aria-expanded="true"]{color:var(--ins-cyan)}
.nav-dropdown-btn svg{opacity:.55;transition:transform .2s}
.nav-dropdown:hover .nav-dropdown-btn svg{transform:rotate(180deg)}
.nav-dropdown-panel{
  display:none;position:absolute;top:100%;left:50%;transform:translateX(-50%);
  background:var(--ins-surface2);border:1px solid var(--ins-border);
  border-radius:12px;padding:8px;min-width:230px;
  box-shadow:0 8px 32px rgba(0,0,0,.35);z-index:200;
}
.nav-dropdown:hover .nav-dropdown-panel{display:block;animation:nbFadeDown .15s ease}
@keyframes nbFadeDown{
  from{opacity:0;transform:translateX(-50%) translateY(-6px)}
  to  {opacity:1;transform:translateX(-50%) translateY(0)}
}
.dropdown-item{display:block;padding:10px 14px;border-radius:8px;text-decoration:none;transition:background .15s}
.dropdown-item:hover{background:var(--ins-navy3)}
.dropdown-item-label{font-size:13px;font-weight:600;color:var(--ins-text)}
.dropdown-item-desc{font-size:11px;color:var(--ins-text3);margin-top:2px}
/* ─── Right side ─────────────────────────────────────── */
.nav-right{display:flex;align-items:center;gap:10px;flex-shrink:0}
.nav-login{color:var(--ins-text2);font-size:14px;font-weight:500;text-decoration:none;white-space:nowrap;transition:color .2s}
.nav-login:hover{color:var(--ins-cyan)}
/* User menu */
.user-menu-wrap{position:relative}
.user-avatar-btn{
  display:flex;align-items:center;gap:8px;
  background:var(--ins-surface);border:1px solid var(--ins-border);
  border-radius:8px;padding:6px 12px;cursor:pointer;color:var(--ins-text2);
  font-size:13px;font-family:'Plus Jakarta Sans',sans-serif;transition:border-color .2s
}
.user-avatar-btn:hover{border-color:var(--ins-cyan)}
.user-avatar-icon{
  width:24px;height:24px;border-radius:50%;background:var(--ins-navy3);
  display:flex;align-items:center;justify-content:center;
  font-size:11px;font-weight:700;color:var(--ins-cyan)
}
.user-panel{
  display:none;position:absolute;top:100%;right:0;margin-top:8px;
  background:var(--ins-surface2);border:1px solid var(--ins-border);
  border-radius:12px;padding:8px;min-width:160px;
  box-shadow:0 8px 32px rgba(0,0,0,.35);z-index:200
}
.user-panel.open{display:block;animation:nbFadeDown .15s ease}
.user-panel a{
  display:block;padding:8px 12px;font-size:13px;color:var(--ins-text2);
  text-decoration:none;border-radius:8px;transition:background .15s
}
.user-panel a:hover{background:var(--ins-navy3)}
.user-panel a.highlight{color:var(--ins-cyan)}
.user-panel-divider{height:1px;background:var(--ins-border);margin:4px 0}
.user-panel-logout{
  display:block;width:100%;text-align:left;padding:8px 12px;font-size:13px;
  color:var(--ins-red2);background:none;border:none;cursor:pointer;
  border-radius:8px;font-family:'Plus Jakarta Sans',sans-serif;transition:background .15s
}
.user-panel-logout:hover{background:var(--ins-navy3)}
/* CTA */
.nav-cta{
  background:var(--ins-blue2);color:#fff;padding:9px 20px;border-radius:8px;
  text-decoration:none;font-size:14px;font-weight:600;
  border:1px solid rgba(255,255,255,.1);transition:background .2s,transform .2s;white-space:nowrap
}
.nav-cta:hover{background:#2478FF;transform:translateY(-1px)}
/* Icon buttons */
.nav-icon-btn{
  background:none;border:1px solid var(--ins-border);border-radius:8px;
  padding:6px 10px;cursor:pointer;font-size:16px;color:var(--ins-text2);
  display:flex;align-items:center;justify-content:center;
  transition:border-color .2s,color .2s;font-family:'Plus Jakarta Sans',sans-serif
}
.nav-icon-btn:hover{border-color:var(--ins-cyan);color:var(--ins-cyan)}
#theme-btn{width:36px;height:34px}
#locale-btn{font-size:12px;white-space:nowrap}
/* ─── Mobile: ẩn nav-links khi nhỏ ──────────────────── */
@media(max-width:900px){
  .nav-links{display:none!important}
  .nav-login{display:none}
}
</style>
</head>
<body <?php body_class( 'abt-landing' ); ?>>
<?php wp_body_open(); ?>

<!-- ══ NAVBAR ══ -->
<nav id="navbar">
  <div class="nav-inner">

    <!-- Logo -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo" aria-label="AI BaoTech – Trang chủ">
      <div class="nav-logo-icon" aria-hidden="true">AI</div>
      <span class="nav-logo-text">BaoTech<span class="dot">.</span></span>
    </a>

    <!-- Center nav links -->
    <div class="nav-links" role="navigation" aria-label="Điều hướng chính">

      <!-- Sản phẩm dropdown -->
      <div class="nav-dropdown">
        <button class="nav-dropdown-btn" aria-haspopup="true" aria-expanded="false">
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
        <button class="nav-dropdown-btn" aria-haspopup="true" aria-expanded="false">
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

      <!-- Bảng giá -->
      <a href="<?php echo esc_url( home_url( '/bao-gia/' ) ); ?>" class="nav-link">Bảng giá</a>

      <!-- Về chúng tôi -->
      <a href="<?php echo esc_url( home_url( '/ve-chung-toi/' ) ); ?>" class="nav-link">Về chúng tôi</a>
    </div>

    <!-- Right side -->
    <div class="nav-right">

      <!-- Login link -->
      <a href="<?php echo esc_url( home_url( '/lien-he/' ) ); ?>" class="nav-login" id="login-link">Đăng nhập</a>

      <!-- User menu (hidden by default – shown via JS when logged in) -->
      <div class="user-menu-wrap" id="user-menu-wrap" style="display:none">
        <button class="user-avatar-btn" id="user-avatar-btn" aria-expanded="false" aria-label="Tài khoản">
          <span class="user-avatar-icon" aria-hidden="true" id="user-initial">U</span>
          <span id="user-email-display">user@example.com</span>
        </button>
        <div class="user-panel" id="user-panel" role="menu">
          <a href="#" role="menuitem">Tài khoản</a>
          <a href="#dashboard" class="highlight" role="menuitem">Control Panel</a>
          <div class="user-panel-divider"></div>
          <button class="user-panel-logout" id="logout-btn">Đăng xuất</button>
        </div>
      </div>

      <!-- CTA -->
      <a class="nav-cta" href="<?php echo esc_url( $nav_cta_url ); ?>"><?php echo esc_html( $nav_cta_text ); ?></a>

      <!-- Theme toggle -->
      <button class="nav-icon-btn" id="theme-btn" aria-label="Chuyển sang giao diện sáng">
        <svg id="icon-moon" width="14" height="14" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
        <svg id="icon-sun" width="15" height="15" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true" style="display:none">
          <circle cx="12" cy="12" r="5"/>
          <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
          <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
        </svg>
      </button>

      <!-- Locale toggle -->
      <button class="nav-icon-btn" id="locale-btn" aria-label="Switch to English">🇺🇸 EN</button>
    </div>

  </div>
</nav>

<!-- ══ HERO ══ -->
<section class="hero">
  <div class="hero-grid">
    <div>
      <div class="hero-badge">
        <span class="hero-badge-dot"></span>
        <?php echo esc_html( $hero_badge ); ?>
      </div>
      <h1><?php echo esc_html( $hero_h1_line1 ); ?><br>thông minh với <span><?php echo esc_html( $hero_h1_hl ); ?></span></h1>
      <p class="hero-sub"><?php echo esc_html( $hero_sub ); ?></p>
      <div class="hero-actions">
        <a class="btn-primary" href="<?php echo esc_url( $hero_btn1_url ); ?>"><?php echo esc_html( $hero_btn1_text ); ?></a>
        <a class="btn-outline"  href="<?php echo esc_url( $hero_btn2_url ); ?>"><?php echo esc_html( $hero_btn2_text ); ?></a>
      </div>
      <div class="hero-stats">
        <?php if ( function_exists( 'have_rows' ) && have_rows( 'abt_hero_stats' ) ) : ?>
          <?php while ( have_rows( 'abt_hero_stats' ) ) : the_row(); ?>
            <div class="hero-stat">
              <span class="hero-stat-num"><?php echo esc_html( get_sub_field( 'stat_num' ) ); ?></span>
              <span class="hero-stat-label"><?php echo esc_html( get_sub_field( 'stat_label' ) ); ?></span>
            </div>
          <?php endwhile; ?>
        <?php else : ?>
          <div class="hero-stat"><span class="hero-stat-num">6+</span><span class="hero-stat-label">AI Agents chuyên biệt</span></div>
          <div class="hero-stat"><span class="hero-stat-num">98%</span><span class="hero-stat-label">Độ chính xác fraud</span></div>
          <div class="hero-stat"><span class="hero-stat-num">10×</span><span class="hero-stat-label">Tốc độ xử lý đơn</span></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="hero-visual">
      <div class="arch-card">
        <div class="arch-header">
          <div class="arch-title">Insurance Operating System</div>
          <div class="arch-badge">LIVE</div>
        </div>
        <div class="layer-list">
          <div class="layer-item">
            <div class="layer-icon" style="background:rgba(26,95,232,0.15)">🔗</div>
            <div class="layer-info"><div class="layer-name">Data Ingestion Layer</div><div class="layer-desc">Policy Core · Claims · CRM · Billing · Credit</div></div>
            <div class="layer-count">5 nguồn</div>
          </div>
          <div class="layer-item">
            <div class="layer-icon" style="background:rgba(0,196,232,0.12)">🗄️</div>
            <div class="layer-info"><div class="layer-name">Canonical Data Platform</div><div class="layer-desc">Unified Insurance Dataset</div></div>
            <div class="layer-count">Chuẩn hóa</div>
          </div>
          <div class="layer-item">
            <div class="layer-icon" style="background:rgba(0,214,143,0.12)">🤖</div>
            <div class="layer-info"><div class="layer-name">AI Agents Layer</div><div class="layer-desc">Fraud · Pricing · UW · Billing · Actuarial</div></div>
            <div class="layer-count">6 agents</div>
          </div>
          <div class="layer-item">
            <div class="layer-icon" style="background:rgba(245,166,35,0.12)">🖥️</div>
            <div class="layer-info"><div class="layer-name">Control Panel UI</div><div class="layer-desc">Dashboard · Decision Explorer · Tools</div></div>
            <div class="layer-count">Real-time</div>
          </div>
          <div class="layer-item">
            <div class="layer-icon" style="background:rgba(255,77,77,0.1)">🛡️</div>
            <div class="layer-info"><div class="layer-name">Governance & Monitoring</div><div class="layer-desc">Audit Trail · Compliance · Alerts</div></div>
            <div class="layer-count">Auto</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ ABOUT ══ -->
<section id="about">
  <div class="section-inner">
    <div class="section-label"><?php echo esc_html( $about_label ); ?></div>
    <h2 class="section-title"><?php echo esc_html( $about_title ); ?> <span><?php echo esc_html( $about_hl ); ?></span></h2>
    <p class="section-desc"><?php echo esc_html( $about_desc ); ?></p>
    <div class="about-grid">
      <div class="about-features">
        <?php if ( function_exists( 'have_rows' ) && have_rows( 'abt_about_features' ) ) : ?>
          <?php while ( have_rows( 'abt_about_features' ) ) : the_row(); ?>
            <div class="about-feat">
              <div class="about-feat-icon" style="background:<?php echo esc_attr( get_sub_field( 'feat_icon_bg' ) ); ?>"><?php echo esc_html( get_sub_field( 'feat_icon' ) ); ?></div>
              <div>
                <div class="about-feat-title"><?php echo esc_html( get_sub_field( 'feat_title' ) ); ?></div>
                <div class="about-feat-text"><?php echo esc_html( get_sub_field( 'feat_text' ) ); ?></div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else : ?>
          <div class="about-feat"><div class="about-feat-icon" style="background:rgba(26,95,232,0.15)">⚡</div><div><div class="about-feat-title">Tự động hóa nghiệp vụ cốt lõi</div><div class="about-feat-text">AI xử lý thẩm định, định phí và bồi thường tự động. Giảm 80% tác vụ thủ công, tăng tốc độ phê duyệt từ ngày xuống giờ.</div></div></div>
          <div class="about-feat"><div class="about-feat-icon" style="background:rgba(0,196,232,0.12)">🔍</div><div><div class="about-feat-title">Phát hiện gian lận thời gian thực</div><div class="about-feat-text">Fraud Agent phân tích đa chiều dữ liệu, phát hiện bất thường ngay khi phát sinh – trước khi xử lý bồi thường.</div></div></div>
          <div class="about-feat"><div class="about-feat-icon" style="background:rgba(0,214,143,0.12)">📊</div><div><div class="about-feat-title">Tuân thủ & Báo cáo tự động</div><div class="about-feat-text">Hệ thống tự tạo báo cáo theo IFRS 17, Solvency II và yêu cầu của Cục QLBH Việt Nam. Audit trail đầy đủ cho mọi quyết định.</div></div></div>
          <div class="about-feat"><div class="about-feat-icon" style="background:rgba(245,166,35,0.12)">🔗</div><div><div class="about-feat-title">Tích hợp hệ thống hiện có</div><div class="about-feat-text">ETL Pipeline kết nối với Policy Core, Claims Engine, CRM, Billing System hiện có mà không cần thay thế hạ tầng.</div></div></div>
        <?php endif; ?>
      </div>
      <div class="value-cards">
        <?php if ( function_exists( 'have_rows' ) && have_rows( 'abt_about_value_cards' ) ) : ?>
          <?php while ( have_rows( 'abt_about_value_cards' ) ) : the_row(); ?>
            <div class="value-card">
              <div class="value-card-num" style="color:<?php echo esc_attr( get_sub_field( 'card_color' ) ); ?>"><?php echo esc_html( get_sub_field( 'card_num' ) ); ?></div>
              <div class="value-card-label"><?php echo esc_html( get_sub_field( 'card_label' ) ); ?></div>
              <div class="value-card-sub"><?php echo esc_html( get_sub_field( 'card_sub' ) ); ?></div>
            </div>
          <?php endwhile; ?>
        <?php else : ?>
          <div class="value-card"><div class="value-card-num" style="color:#5B96FF">80%</div><div class="value-card-label">Giảm thời gian thẩm định</div><div class="value-card-sub">Từ 3 ngày → 4 giờ</div></div>
          <div class="value-card"><div class="value-card-num" style="color:var(--cyan)">98.2%</div><div class="value-card-label">Độ chính xác phát hiện fraud</div><div class="value-card-sub">Precision rate</div></div>
          <div class="value-card"><div class="value-card-num" style="color:var(--green)">35%</div><div class="value-card-label">Giảm chi phí bồi thường</div><div class="value-card-sub">Nhờ phát hiện sớm rủi ro</div></div>
          <div class="value-card"><div class="value-card-num" style="color:var(--amber)">100%</div><div class="value-card-label">Tự động báo cáo tuân thủ</div><div class="value-card-sub">Zero manual reporting</div></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ══ ARCHITECTURE ══ -->
<section id="architecture">
  <div class="section-inner">
    <div class="section-label"><?php echo esc_html( $arch_label ); ?></div>
    <h2 class="section-title"><?php echo esc_html( $arch_title ); ?> <span><?php echo esc_html( $arch_hl ); ?></span></h2>
    <p class="section-desc"><?php echo esc_html( $arch_desc ); ?></p>
    <div class="arch-layers">
      <?php if ( function_exists( 'have_rows' ) && have_rows( 'abt_arch_layers' ) ) : ?>
        <?php $arch_idx = 0; while ( have_rows( 'abt_arch_layers' ) ) : the_row(); $arch_idx++; ?>
          <div class="arch-layer">
            <div class="arch-layer-header">
              <div class="arch-layer-num" style="background:<?php echo esc_attr( get_sub_field( 'layer_num_bg' ) ); ?>;color:<?php echo esc_attr( get_sub_field( 'layer_num_color' ) ); ?>"><?php echo esc_html( get_sub_field( 'layer_num' ) ); ?></div>
              <div class="arch-layer-title"><?php echo esc_html( get_sub_field( 'layer_title' ) ); ?></div>
              <span class="tag <?php echo esc_attr( get_sub_field( 'layer_tag_class' ) ); ?>"><?php echo esc_html( get_sub_field( 'layer_tag' ) ); ?></span>
            </div>
            <div class="arch-layer-body">
              <p style="font-size:14px;color:var(--text2);margin-bottom:12px"><?php echo esc_html( get_sub_field( 'layer_desc' ) ); ?></p>
              <?php abt_arch_items( $arch_idx ); ?>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else : ?>
        <div class="arch-layer"><div class="arch-layer-header"><div class="arch-layer-num" style="background:rgba(26,95,232,0.15);color:#5B96FF">01</div><div class="arch-layer-title">Lớp Nguồn Dữ Liệu & Kết Nối</div><span class="tag tag-blue">Data Ingestion</span></div><div class="arch-layer-body"><p style="font-size:14px;color:var(--text2);margin-bottom:12px">Điểm khởi đầu – thu thập, trích xuất và chuẩn hóa dữ liệu từ mọi hệ thống hiện có qua ETL Pipeline thông minh.</p><?php abt_arch_items(1); ?></div></div>
        <div class="arch-layer"><div class="arch-layer-header"><div class="arch-layer-num" style="background:rgba(0,196,232,0.12);color:var(--cyan)">02</div><div class="arch-layer-title">Nền Tảng Dữ Liệu Hội Tụ</div><span class="tag tag-cyan">Canonical Data Platform</span></div><div class="arch-layer-body"><p style="font-size:14px;color:var(--text2);margin-bottom:12px">"Trái tim" dữ liệu – hợp nhất toàn bộ thông tin phân tán thành một Unified Insurance Dataset đồng nhất.</p><?php abt_arch_items(2); ?></div></div>
        <div class="arch-layer"><div class="arch-layer-header"><div class="arch-layer-num" style="background:rgba(0,214,143,0.12);color:var(--green)">03</div><div class="arch-layer-title">Lớp Tác Vụ AI Agents</div><span class="tag tag-green">AI Processing</span></div><div class="arch-layer-body"><p style="font-size:14px;color:var(--text2);margin-bottom:12px">6 AI Agents chuyên biệt xử lý song song các nghiệp vụ bảo hiểm cốt lõi, đưa ra quyết định theo thời gian thực.</p><?php abt_arch_items(3); ?></div></div>
        <div class="arch-layer"><div class="arch-layer-header"><div class="arch-layer-num" style="background:rgba(245,166,35,0.12);color:var(--amber)">04</div><div class="arch-layer-title">Giao Diện Điều Khiển – Control Panel UI</div><span class="tag tag-amber">Frontend Dashboard</span></div><div class="arch-layer-body"><p style="font-size:14px;color:var(--text2);margin-bottom:12px">Giao diện tương tác cho nghiệp vụ viên và quản lý – xem quyết định AI, can thiệp và giám sát toàn hệ thống.</p><?php abt_arch_items(4); ?></div></div>
        <div class="arch-layer"><div class="arch-layer-header"><div class="arch-layer-num" style="background:rgba(255,77,77,0.1);color:#FF7070">05</div><div class="arch-layer-title">Quản Trị & Kiểm Soát</div><span class="tag tag-red">Governance</span></div><div class="arch-layer-body"><p style="font-size:14px;color:var(--text2);margin-bottom:12px">Đảm bảo mọi quyết định AI đều có thể kiểm soát, ghi vết và báo cáo đúng yêu cầu cơ quan quản lý.</p><?php abt_arch_items(5); ?></div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ══ AI AGENTS ══ -->
<section id="agents">
  <div class="section-inner">
    <div class="section-label"><?php echo esc_html( $agents_label ); ?></div>
    <h2 class="section-title"><?php echo esc_html( $agents_title ); ?> <span><?php echo esc_html( $agents_hl ); ?></span></h2>
    <p class="section-desc"><?php echo esc_html( $agents_desc ); ?></p>
    <div class="agents-grid">
      <?php if ( function_exists( 'have_rows' ) && have_rows( 'abt_agents' ) ) : ?>
        <?php while ( have_rows( 'abt_agents' ) ) : the_row(); ?>
          <div class="agent-card" style="border-top:3px solid <?php echo esc_attr( get_sub_field( 'agent_border_color' ) ); ?>">
            <div class="agent-status">Active</div>
            <div class="agent-icon-wrap" style="background:<?php echo esc_attr( get_sub_field( 'agent_icon_bg' ) ); ?>"><?php echo esc_html( get_sub_field( 'agent_icon' ) ); ?></div>
            <div class="agent-name"><?php echo esc_html( get_sub_field( 'agent_name' ) ); ?></div>
            <div class="agent-desc"><?php echo esc_html( get_sub_field( 'agent_desc' ) ); ?></div>
            <div class="agent-metrics">
              <div class="agent-metric"><div class="agent-metric-val" style="color:<?php echo esc_attr( get_sub_field( 'agent_metric_color' ) ); ?>"><?php echo esc_html( get_sub_field( 'metric1_val' ) ); ?></div><div class="agent-metric-key"><?php echo esc_html( get_sub_field( 'metric1_key' ) ); ?></div></div>
              <div class="agent-metric"><div class="agent-metric-val" style="color:<?php echo esc_attr( get_sub_field( 'agent_metric_color' ) ); ?>"><?php echo esc_html( get_sub_field( 'metric2_val' ) ); ?></div><div class="agent-metric-key"><?php echo esc_html( get_sub_field( 'metric2_key' ) ); ?></div></div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else : ?>
        <div class="agent-card" style="border-top:3px solid #FF4D4D"><div class="agent-status">Active</div><div class="agent-icon-wrap" style="background:rgba(255,77,77,0.1)">🕵️</div><div class="agent-name">Fraud Agent</div><div class="agent-desc">Phân tích đa chiều để phát hiện gian lận ngay khi phát sinh – trước khi thanh toán bồi thường. Sử dụng mô hình ML kết hợp rule-based.</div><div class="agent-metrics"><div class="agent-metric"><div class="agent-metric-val" style="color:#FF7070">98.2%</div><div class="agent-metric-key">Precision</div></div><div class="agent-metric"><div class="agent-metric-val" style="color:#FF7070">&lt;2s</div><div class="agent-metric-key">Thời gian</div></div></div></div>
        <div class="agent-card" style="border-top:3px solid var(--blue2)"><div class="agent-status">Active</div><div class="agent-icon-wrap" style="background:rgba(26,111,255,0.12)">💰</div><div class="agent-name">Pricing Agent</div><div class="agent-desc">Tính toán phí bảo hiểm theo rủi ro cá nhân dựa trên 50+ yếu tố. Cập nhật bảng phí tự động theo dữ liệu thị trường.</div><div class="agent-metrics"><div class="agent-metric"><div class="agent-metric-val" style="color:#5B96FF">50+</div><div class="agent-metric-key">Risk factors</div></div><div class="agent-metric"><div class="agent-metric-val" style="color:#5B96FF">Real-time</div><div class="agent-metric-key">Pricing</div></div></div></div>
        <div class="agent-card" style="border-top:3px solid var(--cyan)"><div class="agent-status">Active</div><div class="agent-icon-wrap" style="background:rgba(0,196,232,0.12)">📝</div><div class="agent-name">Underwriting Agent</div><div class="agent-desc">Tự động thẩm định hồ sơ bảo hiểm, phân loại rủi ro và đề xuất phê duyệt / từ chối có giải thích rõ ràng.</div><div class="agent-metrics"><div class="agent-metric"><div class="agent-metric-val" style="color:var(--cyan)">4h</div><div class="agent-metric-key">Chu kỳ UW</div></div><div class="agent-metric"><div class="agent-metric-val" style="color:var(--cyan)">94%</div><div class="agent-metric-key">Auto-approve</div></div></div></div>
        <div class="agent-card" style="border-top:3px solid var(--green)"><div class="agent-status">Active</div><div class="agent-icon-wrap" style="background:rgba(0,214,143,0.1)">🧾</div><div class="agent-name">Billing Agent</div><div class="agent-desc">Tự động hóa toàn bộ quy trình hóa đơn, thu phí, nhắc gia hạn và xử lý các trường hợp chậm thanh toán.</div><div class="agent-metrics"><div class="agent-metric"><div class="agent-metric-val" style="color:var(--green)">100%</div><div class="agent-metric-key">Automation</div></div><div class="agent-metric"><div class="agent-metric-val" style="color:var(--green)">-40%</div><div class="agent-metric-key">Churn risk</div></div></div></div>
        <div class="agent-card" style="border-top:3px solid var(--amber)"><div class="agent-status">Active</div><div class="agent-icon-wrap" style="background:rgba(245,166,35,0.1)">📐</div><div class="agent-name">Actuarial Agent</div><div class="agent-desc">Mô hình hóa rủi ro dài hạn, tính toán dự phòng kỹ thuật và phân tích mortality/morbidity table theo chuẩn quốc tế.</div><div class="agent-metrics"><div class="agent-metric"><div class="agent-metric-val" style="color:var(--amber)">IFRS17</div><div class="agent-metric-key">Chuẩn mực</div></div><div class="agent-metric"><div class="agent-metric-val" style="color:var(--amber)">Auto</div><div class="agent-metric-key">Reserving</div></div></div></div>
        <div class="agent-card" style="border-top:3px solid #A78BFA"><div class="agent-status">Active</div><div class="agent-icon-wrap" style="background:rgba(167,139,250,0.1)">📊</div><div class="agent-name">Reporting Agent</div><div class="agent-desc">Tự động lập báo cáo định kỳ cho Cục QLBH, Board và nội bộ. Hỗ trợ xuất PDF, Excel và API push đến hệ thống quản lý.</div><div class="agent-metrics"><div class="agent-metric"><div class="agent-metric-val" style="color:#A78BFA">15+</div><div class="agent-metric-key">Loại báo cáo</div></div><div class="agent-metric"><div class="agent-metric-val" style="color:#A78BFA">0</div><div class="agent-metric-key">Manual effort</div></div></div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ══ DASHBOARD PREVIEW (static demo UI) ══ -->
<section id="dashboard">
  <div class="section-inner">
    <div class="section-label"><?php echo esc_html( $dash_label ); ?></div>
    <h2 class="section-title"><?php echo esc_html( $dash_title ); ?> <span><?php echo esc_html( $dash_hl ); ?></span></h2>
    <p class="section-desc"><?php echo esc_html( $dash_desc ); ?></p>
    <div class="dash-preview">
      <div class="dash-topbar">
        <div class="dash-topbar-title">AI BaoTech – Control Panel</div>
        <div class="dash-tabs">
          <div class="dash-tab active">Dashboard</div>
          <div class="dash-tab">Decision Explorer</div>
          <div class="dash-tab">Fraud Tools</div>
          <div class="dash-tab">Pricing & UW</div>
        </div>
        <div style="margin-left:auto;display:flex;align-items:center;gap:8px;font-size:12px;color:var(--green)">
          <span style="width:7px;height:7px;border-radius:50%;background:var(--green);display:inline-block"></span>
          All systems operational
        </div>
      </div>
      <div class="dash-body">
        <div class="dash-kpis">
          <div class="kpi-card"><div class="kpi-label">Đơn xử lý hôm nay</div><div class="kpi-val" style="color:var(--text)">2,847</div><div class="kpi-change kpi-up">↑ 12.4% so hôm qua</div></div>
          <div class="kpi-card"><div class="kpi-label">Phát hiện gian lận</div><div class="kpi-val" style="color:#FF7070">34</div><div class="kpi-change kpi-down">↑ 3 ca cần review</div></div>
          <div class="kpi-card"><div class="kpi-label">Tỷ lệ tự động hoá</div><div class="kpi-val" style="color:var(--green)">94.2%</div><div class="kpi-change kpi-up">↑ 1.8% tháng này</div></div>
          <div class="kpi-card"><div class="kpi-label">SLA tuân thủ</div><div class="kpi-val" style="color:var(--amber)">99.1%</div><div class="kpi-change" style="color:var(--text3)">Mục tiêu: 99%</div></div>
        </div>
        <div class="dash-row">
          <div class="chart-box">
            <div class="chart-box-title">Đơn xử lý theo tháng (2024)</div>
            <div class="bar-chart" style="margin-bottom:28px">
              <div class="bar" style="height:55%;background:rgba(26,111,255,0.6)"><span class="bar-val">1.8k</span><span class="bar-label">T1</span></div>
              <div class="bar" style="height:62%;background:rgba(26,111,255,0.65)"><span class="bar-val">2.0k</span><span class="bar-label">T2</span></div>
              <div class="bar" style="height:70%;background:rgba(26,111,255,0.7)"><span class="bar-val">2.3k</span><span class="bar-label">T3</span></div>
              <div class="bar" style="height:75%;background:rgba(26,111,255,0.75)"><span class="bar-val">2.5k</span><span class="bar-label">T4</span></div>
              <div class="bar" style="height:68%;background:rgba(26,111,255,0.7)"><span class="bar-val">2.2k</span><span class="bar-label">T5</span></div>
              <div class="bar" style="height:80%;background:rgba(26,111,255,0.8)"><span class="bar-val">2.6k</span><span class="bar-label">T6</span></div>
              <div class="bar" style="height:85%;background:rgba(26,111,255,0.85)"><span class="bar-val">2.8k</span><span class="bar-label">T7</span></div>
              <div class="bar" style="height:90%;background:linear-gradient(180deg,var(--cyan),var(--blue))"><span class="bar-val" style="color:var(--cyan)">2.85k</span><span class="bar-label">T8</span></div>
              <div class="bar" style="height:78%;background:rgba(26,111,255,0.75)"><span class="bar-val">2.6k</span><span class="bar-label">T9</span></div>
              <div class="bar" style="height:88%;background:rgba(26,111,255,0.85)"><span class="bar-val">2.9k</span><span class="bar-label">T10</span></div>
              <div class="bar" style="height:95%;background:rgba(26,111,255,0.9)"><span class="bar-val">3.1k</span><span class="bar-label">T11</span></div>
              <div class="bar" style="height:100%;background:linear-gradient(180deg,var(--cyan),var(--blue2))"><span class="bar-val" style="color:var(--cyan)">3.3k</span><span class="bar-label">T12</span></div>
            </div>
          </div>
          <div class="chart-box">
            <div class="chart-box-title">Phân bổ quyết định AI – tháng này</div>
            <div class="mini-list">
              <div class="mini-row"><div class="mini-dot" style="background:#5B96FF"></div><div class="mini-label">Tự động phê duyệt</div><div class="mini-bar-wrap"><div class="mini-bar-fill" style="width:72%;background:#5B96FF"></div></div><div class="mini-val">72%</div></div>
              <div class="mini-row"><div class="mini-dot" style="background:var(--green)"></div><div class="mini-label">Phê duyệt điều kiện</div><div class="mini-bar-wrap"><div class="mini-bar-fill" style="width:18%;background:var(--green)"></div></div><div class="mini-val">18%</div></div>
              <div class="mini-row"><div class="mini-dot" style="background:var(--amber)"></div><div class="mini-label">Cần review thủ công</div><div class="mini-bar-wrap"><div class="mini-bar-fill" style="width:7%;background:var(--amber)"></div></div><div class="mini-val">7%</div></div>
              <div class="mini-row"><div class="mini-dot" style="background:#FF7070"></div><div class="mini-label">Tự động từ chối</div><div class="mini-bar-wrap"><div class="mini-bar-fill" style="width:3%;background:#FF7070"></div></div><div class="mini-val">3%</div></div>
            </div>
            <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border)">
              <div class="chart-box-title">Cảnh báo cần xử lý</div>
              <div style="display:flex;flex-direction:column;gap:8px;margin-top:10px">
                <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;background:rgba(255,77,77,0.08);border:1px solid rgba(255,77,77,0.15);border-radius:8px"><span style="font-size:13px">🔴</span><span style="font-size:12px;color:#FF9090;flex:1">Fraud cao – Hồ sơ #BH-2024-0847</span><span style="font-size:11px;color:var(--text3)">2 phút</span></div>
                <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;background:rgba(245,166,35,0.08);border:1px solid rgba(245,166,35,0.15);border-radius:8px"><span style="font-size:13px">🟡</span><span style="font-size:12px;color:#F5C87A;flex:1">UW exception – KH đặc biệt cần manual</span><span style="font-size:11px;color:var(--text3)">15 phút</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ GOVERNANCE ══ -->
<section id="governance">
  <div class="section-inner">
    <div class="section-label"><?php echo esc_html( $gov_label ); ?></div>
    <h2 class="section-title"><?php echo esc_html( $gov_title ); ?> <span><?php echo esc_html( $gov_hl ); ?></span></h2>
    <p class="section-desc"><?php echo esc_html( $gov_desc ); ?></p>
    <div class="gov-grid">
      <?php if ( function_exists( 'have_rows' ) && have_rows( 'abt_gov_cards' ) ) : ?>
        <?php while ( have_rows( 'abt_gov_cards' ) ) : the_row(); ?>
          <div class="gov-card">
            <div class="gov-card-icon"><?php echo esc_html( get_sub_field( 'card_icon' ) ); ?></div>
            <div class="gov-card-title"><?php echo esc_html( get_sub_field( 'card_title' ) ); ?></div>
            <div class="gov-card-desc"><?php echo esc_html( get_sub_field( 'card_desc' ) ); ?></div>
            <div class="gov-features">
              <?php
              $features_raw = get_sub_field( 'card_features' );
              if ( $features_raw ) {
                foreach ( explode( "\n", $features_raw ) as $feat ) {
                  $feat = trim( $feat );
                  if ( $feat ) {
                    echo '<div class="gov-feat">' . esc_html( $feat ) . '</div>';
                  }
                }
              }
              ?>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else : ?>
        <div class="gov-card"><div class="gov-card-icon">🖐️</div><div class="gov-card-title">Kiểm Soát Quyết Định</div><div class="gov-card-desc">Nghiệp vụ viên có thể ghi đè (override) bất kỳ quyết định AI nào với lý do ghi nhận đầy đủ.</div><div class="gov-features"><div class="gov-feat">Override quyết định tức thì với ghi chú</div><div class="gov-feat">Escalation workflow tự động</div><div class="gov-feat">Phân quyền theo vai trò (RBAC)</div><div class="gov-feat">So sánh quyết định AI vs human</div></div></div>
        <div class="gov-card"><div class="gov-card-icon">🔍</div><div class="gov-card-title">Giám Sát Tác Vụ AI</div><div class="gov-card-desc">Monitor toàn bộ hoạt động của các Agent theo thời gian thực. Phát hiện drift mô hình và cảnh báo khi AI hoạt động ngoài ngưỡng.</div><div class="gov-features"><div class="gov-feat">Model performance monitoring real-time</div><div class="gov-feat">Drift detection tự động</div><div class="gov-feat">Audit Log mọi inference</div><div class="gov-feat">Alert khi độ chính xác giảm</div></div></div>
        <div class="gov-card"><div class="gov-card-icon">📁</div><div class="gov-card-title">Quản Lý Dữ Liệu</div><div class="gov-card-desc">Audit Trail đầy đủ cho mọi thay đổi dữ liệu. Hỗ trợ data lineage tracing từ nguồn đến quyết định cuối cùng.</div><div class="gov-features"><div class="gov-feat">Immutable audit trail</div><div class="gov-feat">Data lineage visualization</div><div class="gov-feat">GDPR-ready data handling</div><div class="gov-feat">Retention policy tự động</div></div></div>
        <div class="gov-card"><div class="gov-card-icon">📑</div><div class="gov-card-title">Báo Cáo Tuân Thủ</div><div class="gov-card-desc">Tự động tạo và gửi báo cáo đến Cục Quản lý Bảo hiểm, Bộ Tài chính và cơ quan kiểm toán theo đúng kỳ hạn.</div><div class="gov-features"><div class="gov-feat">Báo cáo tháng / quý / năm tự động</div><div class="gov-feat">Chuẩn IFRS 17 & Solvency II</div><div class="gov-feat">Alerts trước deadline nộp báo cáo</div><div class="gov-feat">Digital signature & encryption</div></div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ══ WORKFLOW ══ -->
<section id="workflow">
  <div class="section-inner">
    <div class="section-label"><?php echo esc_html( $wf_label ); ?></div>
    <h2 class="section-title"><?php echo esc_html( $wf_title ); ?> <span><?php echo esc_html( $wf_hl ); ?></span></h2>
    <p class="section-desc"><?php echo esc_html( $wf_desc ); ?></p>
    <div class="workflow-steps">
      <?php if ( function_exists( 'have_rows' ) && have_rows( 'abt_wf_steps' ) ) : ?>
        <?php while ( have_rows( 'abt_wf_steps' ) ) : the_row(); ?>
          <div class="wf-step">
            <div class="wf-circle"><?php echo esc_html( get_sub_field( 'step_icon' ) ); ?></div>
            <div class="wf-label"><?php echo esc_html( get_sub_field( 'step_label' ) ); ?></div>
            <div class="wf-desc"><?php echo esc_html( get_sub_field( 'step_desc' ) ); ?></div>
          </div>
        <?php endwhile; ?>
      <?php else : ?>
        <div class="wf-step"><div class="wf-circle">📥</div><div class="wf-label">Tiếp nhận hồ sơ</div><div class="wf-desc">Dữ liệu từ web, app, đại lý qua API</div></div>
        <div class="wf-step"><div class="wf-circle">🔄</div><div class="wf-label">ETL & Chuẩn hóa</div><div class="wf-desc">Làm sạch và nạp vào Unified Dataset</div></div>
        <div class="wf-step"><div class="wf-circle">🤖</div><div class="wf-label">AI Phân tích</div><div class="wf-desc">6 Agents xử lý song song</div></div>
        <div class="wf-step"><div class="wf-circle">🖐️</div><div class="wf-label">Human Review</div><div class="wf-desc">Cases đặc biệt được escalate</div></div>
        <div class="wf-step"><div class="wf-circle">✅</div><div class="wf-label">Quyết định & Thông báo</div><div class="wf-desc">Email, SMS, Slack tự động</div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ══ INTEGRATION ══ -->
<section id="integration" style="padding:70px 5%">
  <div class="section-inner">
    <div class="section-label"><?php echo esc_html( $int_label ); ?></div>
    <h2 class="section-title"><?php echo esc_html( $int_title ); ?> <span><?php echo esc_html( $int_hl ); ?></span></h2>
    <p class="section-desc"><?php echo esc_html( $int_desc ); ?></p>
    <div class="integrations-row">
      <?php if ( function_exists( 'have_rows' ) && have_rows( 'abt_int_badges' ) ) : ?>
        <?php while ( have_rows( 'abt_int_badges' ) ) : the_row(); ?>
          <div class="int-badge">
            <span class="int-badge-icon"><?php echo esc_html( get_sub_field( 'badge_icon' ) ); ?></span>
            <div>
              <div class="int-badge-label"><?php echo esc_html( get_sub_field( 'badge_label' ) ); ?></div>
              <div class="int-badge-type"><?php echo esc_html( get_sub_field( 'badge_type' ) ); ?></div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else : ?>
        <div class="int-badge"><span class="int-badge-icon">📋</span><div><div class="int-badge-label">Policy Core</div><div class="int-badge-type">Core Insurance System</div></div></div>
        <div class="int-badge"><span class="int-badge-icon">⚖️</span><div><div class="int-badge-label">Claims Engine</div><div class="int-badge-type">Bồi thường</div></div></div>
        <div class="int-badge"><span class="int-badge-icon">👥</span><div><div class="int-badge-label">CRM System</div><div class="int-badge-type">Khách hàng</div></div></div>
        <div class="int-badge"><span class="int-badge-icon">💳</span><div><div class="int-badge-label">Billing System</div><div class="int-badge-type">Thanh toán</div></div></div>
        <div class="int-badge"><span class="int-badge-icon">📈</span><div><div class="int-badge-label">Credit Bureau</div><div class="int-badge-type">Tín dụng</div></div></div>
        <div class="int-badge"><span class="int-badge-icon">📧</span><div><div class="int-badge-label">Email / SMTP</div><div class="int-badge-type">Thông báo</div></div></div>
        <div class="int-badge"><span class="int-badge-icon">💬</span><div><div class="int-badge-label">Slack</div><div class="int-badge-type">Team alerts</div></div></div>
        <div class="int-badge"><span class="int-badge-icon">📱</span><div><div class="int-badge-label">SMS Gateway</div><div class="int-badge-type">Thông báo KH</div></div></div>
        <div class="int-badge"><span class="int-badge-icon">🏛️</span><div><div class="int-badge-label">Cục QLBH</div><div class="int-badge-type">Regulatory reporting</div></div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ══ CTA ══ -->
<section id="cta">
  <div class="cta-inner">
    <div class="section-label" style="justify-content:center;margin-bottom:20px"><?php echo esc_html( $cta_label ); ?></div>
    <h2 class="section-title" style="text-align:center"><?php echo esc_html( $cta_title ); ?><br><span><?php echo esc_html( $cta_hl ); ?></span></h2>
    <p><?php echo esc_html( $cta_desc ); ?></p>
    <div class="cta-actions">
      <a class="btn-primary" href="<?php echo esc_url( $cta_btn1_url ); ?>"><?php echo esc_html( $cta_btn1_text ); ?></a>
      <a class="btn-outline"  href="<?php echo esc_url( $cta_btn2_url ); ?>"><?php echo esc_html( $cta_btn2_text ); ?></a>
    </div>
    <div style="margin-top:40px;display:flex;justify-content:center;gap:40px;flex-wrap:wrap">
      <?php if ( function_exists( 'have_rows' ) && have_rows( 'abt_cta_offer_stats' ) ) : ?>
        <?php while ( have_rows( 'abt_cta_offer_stats' ) ) : the_row(); ?>
          <div style="text-align:center">
            <div style="font-family:var(--font-head);font-size:28px;font-weight:800;color:var(--cyan)"><?php echo esc_html( get_sub_field( 'stat_val' ) ); ?></div>
            <div style="font-size:13px;color:var(--text3);margin-top:4px"><?php echo esc_html( get_sub_field( 'stat_label' ) ); ?></div>
          </div>
        <?php endwhile; ?>
      <?php else : ?>
        <div style="text-align:center"><div style="font-family:var(--font-head);font-size:28px;font-weight:800;color:var(--cyan)">30 ngày</div><div style="font-size:13px;color:var(--text3);margin-top:4px">POC miễn phí</div></div>
        <div style="text-align:center"><div style="font-family:var(--font-head);font-size:28px;font-weight:800;color:var(--cyan)">3 tháng</div><div style="font-size:13px;color:var(--text3);margin-top:4px">Triển khai đầy đủ</div></div>
        <div style="text-align:center"><div style="font-family:var(--font-head);font-size:28px;font-weight:800;color:var(--cyan)">24/7</div><div style="font-size:13px;color:var(--text3);margin-top:4px">Hỗ trợ kỹ thuật</div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ══ FOOTER ══ -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="nav-logo" style="display:inline-flex">
          <div class="nav-logo-icon">AI</div>
          <span class="nav-logo-text" style="font-size:18px">BaoTech<span style="color:var(--cyan)">.</span></span>
        </div>
        <p><?php echo esc_html( $footer_brand_desc ); ?></p>
      </div>
      <div class="footer-col">
        <h4><?php echo esc_html( $footer_col1_title ); ?></h4>
        <?php echo wp_kses_post( $footer_col1_links ); ?>
      </div>
      <div class="footer-col">
        <h4><?php echo esc_html( $footer_col2_title ); ?></h4>
        <?php echo wp_kses_post( $footer_col2_links ); ?>
      </div>
      <div class="footer-col">
        <h4><?php echo esc_html( $footer_col3_title ); ?></h4>
        <?php echo wp_kses_post( $footer_col3_links ); ?>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="footer-copy"><?php echo esc_html( $footer_copyright ); ?></div>
      <div class="footer-links"><?php echo wp_kses_post( $footer_bottom_links ); ?></div>
    </div>
  </div>
</footer>

<script>
/* ── Scroll: thêm class .scrolled khi cuộn ── */
(function(){
  var nb=document.getElementById('navbar');
  if(!nb)return;
  window.addEventListener('scroll',function(){
    nb.classList.toggle('scrolled',window.scrollY>10);
  },{passive:true});
})();

/* ── Theme toggle ── */
(function(){
  var btn=document.getElementById('theme-btn');
  var moon=document.getElementById('icon-moon');
  var sun=document.getElementById('icon-sun');
  if(!btn)return;
  var saved=localStorage.getItem('abt-theme')||'dark';
  document.documentElement.setAttribute('data-theme',saved);
  if(saved==='light'){moon.style.display='none';sun.style.display='';}
  btn.addEventListener('click',function(){
    var cur=document.documentElement.getAttribute('data-theme');
    var next=cur==='dark'?'light':'dark';
    document.documentElement.setAttribute('data-theme',next);
    localStorage.setItem('abt-theme',next);
    if(next==='dark'){moon.style.display='';sun.style.display='none';btn.setAttribute('aria-label','Chuyển sang giao diện sáng');}
    else{moon.style.display='none';sun.style.display='';btn.setAttribute('aria-label','Chuyển sang giao diện tối');}
  });
})();

/* ── User menu toggle ── */
(function(){
  var avatarBtn=document.getElementById('user-avatar-btn');
  var panel=document.getElementById('user-panel');
  if(!avatarBtn||!panel)return;
  avatarBtn.addEventListener('click',function(e){
    e.stopPropagation();
    var open=panel.classList.toggle('open');
    avatarBtn.setAttribute('aria-expanded',open);
  });
  document.addEventListener('click',function(){
    panel.classList.remove('open');
    avatarBtn.setAttribute('aria-expanded','false');
  });
})();

/* ── Dropdown: đóng khi click ra ngoài ── */
document.addEventListener('click',function(e){
  document.querySelectorAll('.nav-dropdown-btn').forEach(function(btn){
    btn.setAttribute('aria-expanded','false');
  });
});

/* ── Smooth scroll cho internal links ── */
document.querySelectorAll('a[href^="#"]').forEach(function(a){
  a.addEventListener('click',function(e){
    var t=document.querySelector(a.getAttribute('href'));
    if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth'});}
  });
});
var observer=new IntersectionObserver(function(entries){
  entries.forEach(function(e){if(e.isIntersecting)e.target.style.opacity='1';});
},{threshold:0.3});
document.querySelectorAll('.kpi-val,.hero-stat-num').forEach(function(el){
  el.style.opacity='0';el.style.transition='opacity .5s';observer.observe(el);
});
</script>

<?php
ob_start();
wp_footer();
$wp_footer_output = ob_get_clean();
// Strip stylesheets injected by wp_footer.
$wp_footer_output = preg_replace( '/<link[^>]*rel=[\'"]stylesheet[\'"][^>]*>/i', '', $wp_footer_output );
// Keep only whitelisted scripts (form plugins, performance plugins).
$keep_js = [ 'rocket', 'lazyload', 'contact-form-7', 'wpcf7', 'swv', 'wp-i18n', 'wp-hooks', 'wp-polyfill' ];
$wp_footer_output = preg_replace_callback(
	'/<script\b[^>]*>.*?<\/script>/si',
	function ( $m ) use ( $keep_js ) {
		foreach ( $keep_js as $k ) {
			if ( stripos( $m[0], $k ) !== false ) {
				return $m[0];
			}
		}
		return '';
	},
	$wp_footer_output
);
echo $wp_footer_output;
?>
</body>
</html>
