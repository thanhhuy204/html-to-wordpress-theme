<?php
/**
 * ACF / SCF local field group registration for the Home landing page template.
 * Works with both ACF Pro, ACF Free and Secure Custom Fields (SCF) – same API.
 *
 * @package ai-baotech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', function () {

	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( [
		'key'      => 'group_abt_home',
		'title'    => 'Home – AI BaoTech',
		'fields'   => [

			/* ═══════════════════════════════════════
			 * TAB: General
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_general',
				'label' => 'General',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_nav_cta_text',
				'label'         => 'Nav – CTA Text',
				'name'          => 'abt_nav_cta_text',
				'type'          => 'text',
				'default_value' => 'Liên hệ tư vấn →',
			],
			[
				'key'           => 'field_abt_nav_cta_url',
				'label'         => 'Nav – CTA URL',
				'name'          => 'abt_nav_cta_url',
				'type'          => 'url',
				'default_value' => '#cta',
			],

			/* ═══════════════════════════════════════
			 * TAB: Hero
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_hero',
				'label' => 'Hero',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_hero_badge',
				'label'         => 'Badge Text',
				'name'          => 'abt_hero_badge',
				'type'          => 'text',
				'default_value' => 'Insurance Operating System – Thế hệ mới',
			],
			[
				'key'           => 'field_abt_hero_h1_line1',
				'label'         => 'H1 – Dòng 1',
				'name'          => 'abt_hero_h1_line1',
				'type'          => 'text',
				'default_value' => 'Vận hành bảo hiểm',
				'instructions'  => 'Dòng đầu của tiêu đề H1 (không highlight)',
			],
			[
				'key'           => 'field_abt_hero_h1_highlight',
				'label'         => 'H1 – Highlight (gradient)',
				'name'          => 'abt_hero_h1_highlight',
				'type'          => 'text',
				'default_value' => 'AI BaoTech',
				'instructions'  => 'Phần chữ màu gradient xanh trong H1',
			],
			[
				'key'           => 'field_abt_hero_sub',
				'label'         => 'Sub Text',
				'name'          => 'abt_hero_sub',
				'type'          => 'textarea',
				'rows'          => 3,
				'default_value' => 'Nền tảng AI toàn diện cho doanh nghiệp bảo hiểm – tự động hóa thẩm định, phát hiện gian lận, định phí và báo cáo tuân thủ trong một hệ sinh thái duy nhất.',
			],
			[
				'key'           => 'field_abt_hero_btn1_text',
				'label'         => 'Button 1 – Text',
				'name'          => 'abt_hero_btn1_text',
				'type'          => 'text',
				'default_value' => 'Khám phá hệ thống ↓',
			],
			[
				'key'           => 'field_abt_hero_btn1_url',
				'label'         => 'Button 1 – URL',
				'name'          => 'abt_hero_btn1_url',
				'type'          => 'url',
				'default_value' => '#architecture',
			],
			[
				'key'           => 'field_abt_hero_btn2_text',
				'label'         => 'Button 2 – Text',
				'name'          => 'abt_hero_btn2_text',
				'type'          => 'text',
				'default_value' => 'Xem demo live',
			],
			[
				'key'           => 'field_abt_hero_btn2_url',
				'label'         => 'Button 2 – URL',
				'name'          => 'abt_hero_btn2_url',
				'type'          => 'url',
				'default_value' => '#cta',
			],
			[
				'key'          => 'field_abt_hero_stats',
				'label'        => 'Hero Stats',
				'name'         => 'abt_hero_stats',
				'type'         => 'repeater',
				'min'          => 3,
				'max'          => 3,
				'layout'       => 'table',
				'button_label' => 'Thêm stat',
				'sub_fields'   => [
					[
						'key'           => 'field_abt_hero_stat_num',
						'label'         => 'Số',
						'name'          => 'stat_num',
						'type'          => 'text',
						'default_value' => '',
						'column_width'  => '30',
					],
					[
						'key'           => 'field_abt_hero_stat_label',
						'label'         => 'Label',
						'name'          => 'stat_label',
						'type'          => 'text',
						'default_value' => '',
						'column_width'  => '70',
					],
				],
			],

			/* ═══════════════════════════════════════
			 * TAB: About
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_about',
				'label' => 'Tổng Quan',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_about_label',
				'label'         => 'Section Label',
				'name'          => 'abt_about_label',
				'type'          => 'text',
				'default_value' => 'Tổng quan',
			],
			[
				'key'           => 'field_abt_about_title',
				'label'         => 'Tiêu đề',
				'name'          => 'abt_about_title',
				'type'          => 'text',
				'default_value' => 'Tại sao chọn',
			],
			[
				'key'           => 'field_abt_about_title_hl',
				'label'         => 'Tiêu đề – Highlight',
				'name'          => 'abt_about_title_hl',
				'type'          => 'text',
				'default_value' => 'AI BaoTech?',
			],
			[
				'key'           => 'field_abt_about_desc',
				'label'         => 'Mô tả',
				'name'          => 'abt_about_desc',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Được thiết kế cho thị trường bảo hiểm Việt Nam và Đông Nam Á – đáp ứng chuẩn quản lý, tích hợp nhanh, vận hành minh bạch.',
			],
			[
				'key'          => 'field_abt_about_features',
				'label'        => 'Features (4 mục)',
				'name'         => 'abt_about_features',
				'type'         => 'repeater',
				'min'          => 1,
				'max'          => 6,
				'layout'       => 'block',
				'button_label' => 'Thêm feature',
				'sub_fields'   => [
					[
						'key'           => 'field_abt_about_feat_icon',
						'label'         => 'Icon (emoji)',
						'name'          => 'feat_icon',
						'type'          => 'text',
						'default_value' => '⚡',
						'column_width'  => '10',
					],
					[
						'key'           => 'field_abt_about_feat_icon_bg',
						'label'         => 'Icon BG (CSS)',
						'name'          => 'feat_icon_bg',
						'type'          => 'text',
						'default_value' => 'rgba(26,95,232,0.15)',
						'column_width'  => '20',
						'instructions'  => 'VD: rgba(26,95,232,0.15)',
					],
					[
						'key'           => 'field_abt_about_feat_title',
						'label'         => 'Tiêu đề',
						'name'          => 'feat_title',
						'type'          => 'text',
						'default_value' => '',
						'column_width'  => '30',
					],
					[
						'key'           => 'field_abt_about_feat_text',
						'label'         => 'Nội dung',
						'name'          => 'feat_text',
						'type'          => 'textarea',
						'rows'          => 2,
						'default_value' => '',
						'column_width'  => '40',
					],
				],
			],
			[
				'key'          => 'field_abt_about_value_cards',
				'label'        => 'Value Cards (4 thẻ)',
				'name'         => 'abt_about_value_cards',
				'type'         => 'repeater',
				'min'          => 1,
				'max'          => 4,
				'layout'       => 'table',
				'button_label' => 'Thêm card',
				'sub_fields'   => [
					[
						'key'          => 'field_abt_vc_num',
						'label'        => 'Số',
						'name'         => 'card_num',
						'type'         => 'text',
						'column_width' => '15',
					],
					[
						'key'          => 'field_abt_vc_color',
						'label'        => 'Màu CSS',
						'name'         => 'card_color',
						'type'         => 'text',
						'default_value'=> '#5B96FF',
						'column_width' => '20',
						'instructions' => 'VD: #5B96FF | var(--cyan)',
					],
					[
						'key'          => 'field_abt_vc_label',
						'label'        => 'Label',
						'name'         => 'card_label',
						'type'         => 'text',
						'column_width' => '35',
					],
					[
						'key'          => 'field_abt_vc_sub',
						'label'        => 'Sub-label',
						'name'         => 'card_sub',
						'type'         => 'text',
						'column_width' => '30',
					],
				],
			],

			/* ═══════════════════════════════════════
			 * TAB: Architecture
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_arch',
				'label' => 'Kiến Trúc',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_arch_label',
				'label'         => 'Section Label',
				'name'          => 'abt_arch_label',
				'type'          => 'text',
				'default_value' => 'Kiến trúc',
			],
			[
				'key'           => 'field_abt_arch_title',
				'label'         => 'Tiêu đề',
				'name'          => 'abt_arch_title',
				'type'          => 'text',
				'default_value' => 'Kiến trúc',
			],
			[
				'key'           => 'field_abt_arch_title_hl',
				'label'         => 'Tiêu đề – Highlight',
				'name'          => 'abt_arch_title_hl',
				'type'          => 'text',
				'default_value' => 'phân lớp chức năng',
			],
			[
				'key'           => 'field_abt_arch_desc',
				'label'         => 'Mô tả',
				'name'          => 'abt_arch_desc',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => '5 lớp kết hợp chặt chẽ đảm bảo dữ liệu chạy liên tục từ nguồn ngoài đến quyết định AI và báo cáo quản lý.',
			],
			[
				'key'          => 'field_abt_arch_layers',
				'label'        => 'Architecture Layers (5 lớp)',
				'name'         => 'abt_arch_layers',
				'type'         => 'repeater',
				'min'          => 5,
				'max'          => 5,
				'layout'       => 'block',
				'button_label' => 'Thêm layer',
				'instructions' => 'Mỗi row = 1 lớp. Các item bên trong lớp được render cố định theo thứ tự.',
				'sub_fields'   => [
					[
						'key'          => 'field_abt_layer_num',
						'label'        => 'Số thứ tự',
						'name'         => 'layer_num',
						'type'         => 'text',
						'default_value'=> '01',
						'column_width' => '10',
					],
					[
						'key'          => 'field_abt_layer_num_bg',
						'label'        => 'Num BG',
						'name'         => 'layer_num_bg',
						'type'         => 'text',
						'default_value'=> 'rgba(26,95,232,0.15)',
						'column_width' => '15',
					],
					[
						'key'          => 'field_abt_layer_num_color',
						'label'        => 'Num Color',
						'name'         => 'layer_num_color',
						'type'         => 'text',
						'default_value'=> '#5B96FF',
						'column_width' => '15',
					],
					[
						'key'          => 'field_abt_layer_title',
						'label'        => 'Tiêu đề lớp',
						'name'         => 'layer_title',
						'type'         => 'text',
						'column_width' => '30',
					],
					[
						'key'          => 'field_abt_layer_tag',
						'label'        => 'Tag text',
						'name'         => 'layer_tag',
						'type'         => 'text',
						'column_width' => '15',
					],
					[
						'key'          => 'field_abt_layer_tag_class',
						'label'        => 'Tag class',
						'name'         => 'layer_tag_class',
						'type'         => 'select',
						'choices'      => [
							'tag-blue'  => 'Blue',
							'tag-cyan'  => 'Cyan',
							'tag-green' => 'Green',
							'tag-amber' => 'Amber',
							'tag-red'   => 'Red',
						],
						'default_value'=> 'tag-blue',
						'column_width' => '15',
					],
					[
						'key'          => 'field_abt_layer_desc',
						'label'        => 'Mô tả lớp',
						'name'         => 'layer_desc',
						'type'         => 'textarea',
						'rows'         => 2,
						'column_width' => '100',
					],
				],
			],

			/* ═══════════════════════════════════════
			 * TAB: AI Agents
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_agents',
				'label' => 'AI Agents',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_agents_label',
				'label'         => 'Section Label',
				'name'          => 'abt_agents_label',
				'type'          => 'text',
				'default_value' => 'AI Agents',
			],
			[
				'key'           => 'field_abt_agents_title',
				'label'         => 'Tiêu đề',
				'name'          => 'abt_agents_title',
				'type'          => 'text',
				'default_value' => '6 AI Agents',
			],
			[
				'key'           => 'field_abt_agents_title_hl',
				'label'         => 'Tiêu đề – Highlight',
				'name'          => 'abt_agents_title_hl',
				'type'          => 'text',
				'default_value' => 'chuyên biệt',
			],
			[
				'key'           => 'field_abt_agents_desc',
				'label'         => 'Mô tả',
				'name'          => 'abt_agents_desc',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Mỗi Agent được huấn luyện chuyên sâu cho một nghiệp vụ bảo hiểm cụ thể, hoạt động song song và tự động trong thời gian thực.',
			],
			[
				'key'          => 'field_abt_agents',
				'label'        => 'Agent Cards (6 agents)',
				'name'         => 'abt_agents',
				'type'         => 'repeater',
				'min'          => 1,
				'max'          => 6,
				'layout'       => 'block',
				'button_label' => 'Thêm agent',
				'sub_fields'   => [
					[
						'key'          => 'field_abt_agent_icon',
						'label'        => 'Icon (emoji)',
						'name'         => 'agent_icon',
						'type'         => 'text',
						'column_width' => '8',
					],
					[
						'key'          => 'field_abt_agent_name',
						'label'        => 'Tên',
						'name'         => 'agent_name',
						'type'         => 'text',
						'column_width' => '20',
					],
					[
						'key'          => 'field_abt_agent_desc',
						'label'        => 'Mô tả',
						'name'         => 'agent_desc',
						'type'         => 'textarea',
						'rows'         => 2,
						'column_width' => '30',
					],
					[
						'key'          => 'field_abt_agent_border_color',
						'label'        => 'Màu viền top',
						'name'         => 'agent_border_color',
						'type'         => 'text',
						'default_value'=> '#FF4D4D',
						'instructions' => 'VD: #FF4D4D | var(--blue2)',
						'column_width' => '15',
					],
					[
						'key'          => 'field_abt_agent_icon_bg',
						'label'        => 'Icon BG',
						'name'         => 'agent_icon_bg',
						'type'         => 'text',
						'default_value'=> 'rgba(255,77,77,0.1)',
						'column_width' => '15',
					],
					[
						'key'          => 'field_abt_agent_metric_color',
						'label'        => 'Metric Color',
						'name'         => 'agent_metric_color',
						'type'         => 'text',
						'default_value'=> '#FF7070',
						'instructions' => 'Màu chữ cho cả 2 metric',
						'column_width' => '12',
					],
					[
						'key'          => 'field_abt_agent_m1_val',
						'label'        => 'Metric 1 – Giá trị',
						'name'         => 'metric1_val',
						'type'         => 'text',
						'column_width' => '20',
					],
					[
						'key'          => 'field_abt_agent_m1_key',
						'label'        => 'Metric 1 – Key',
						'name'         => 'metric1_key',
						'type'         => 'text',
						'column_width' => '20',
					],
					[
						'key'          => 'field_abt_agent_m2_val',
						'label'        => 'Metric 2 – Giá trị',
						'name'         => 'metric2_val',
						'type'         => 'text',
						'column_width' => '20',
					],
					[
						'key'          => 'field_abt_agent_m2_key',
						'label'        => 'Metric 2 – Key',
						'name'         => 'metric2_key',
						'type'         => 'text',
						'column_width' => '20',
					],
				],
			],

			/* ═══════════════════════════════════════
			 * TAB: Dashboard
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_dash',
				'label' => 'Dashboard',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_dash_label',
				'label'         => 'Section Label',
				'name'          => 'abt_dash_label',
				'type'          => 'text',
				'default_value' => 'Control Panel',
			],
			[
				'key'           => 'field_abt_dash_title',
				'label'         => 'Tiêu đề',
				'name'          => 'abt_dash_title',
				'type'          => 'text',
				'default_value' => 'Dashboard',
			],
			[
				'key'           => 'field_abt_dash_title_hl',
				'label'         => 'Tiêu đề – Highlight',
				'name'          => 'abt_dash_title_hl',
				'type'          => 'text',
				'default_value' => 'thời gian thực',
			],
			[
				'key'           => 'field_abt_dash_desc',
				'label'         => 'Mô tả',
				'name'          => 'abt_dash_desc',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Toàn bộ hoạt động vận hành trong một màn hình. Nghiệp vụ viên và quản lý theo dõi, ra quyết định và can thiệp ngay khi cần.',
			],

			/* ═══════════════════════════════════════
			 * TAB: Governance
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_gov',
				'label' => 'Governance',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_gov_label',
				'label'         => 'Section Label',
				'name'          => 'abt_gov_label',
				'type'          => 'text',
				'default_value' => 'Quản Trị',
			],
			[
				'key'           => 'field_abt_gov_title',
				'label'         => 'Tiêu đề',
				'name'          => 'abt_gov_title',
				'type'          => 'text',
				'default_value' => 'Human-in-the-loop &',
			],
			[
				'key'           => 'field_abt_gov_title_hl',
				'label'         => 'Tiêu đề – Highlight',
				'name'          => 'abt_gov_title_hl',
				'type'          => 'text',
				'default_value' => 'Governance',
			],
			[
				'key'           => 'field_abt_gov_desc',
				'label'         => 'Mô tả',
				'name'          => 'abt_gov_desc',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'AI hoạt động – con người kiểm soát. Hệ thống đảm bảo mọi quyết định quan trọng đều có thể can thiệp, ghi vết và giải thích.',
			],
			[
				'key'          => 'field_abt_gov_cards',
				'label'        => 'Governance Cards (4 thẻ)',
				'name'         => 'abt_gov_cards',
				'type'         => 'repeater',
				'min'          => 1,
				'max'          => 4,
				'layout'       => 'block',
				'button_label' => 'Thêm card',
				'sub_fields'   => [
					[
						'key'          => 'field_abt_gov_card_icon',
						'label'        => 'Icon (emoji)',
						'name'         => 'card_icon',
						'type'         => 'text',
						'column_width' => '10',
					],
					[
						'key'          => 'field_abt_gov_card_title',
						'label'        => 'Tiêu đề',
						'name'         => 'card_title',
						'type'         => 'text',
						'column_width' => '30',
					],
					[
						'key'          => 'field_abt_gov_card_desc',
						'label'        => 'Mô tả',
						'name'         => 'card_desc',
						'type'         => 'textarea',
						'rows'         => 2,
						'column_width' => '60',
					],
					[
						'key'          => 'field_abt_gov_card_features',
						'label'        => 'Features (mỗi dòng 1 mục)',
						'name'         => 'card_features',
						'type'         => 'textarea',
						'rows'         => 4,
						'instructions' => 'Mỗi dòng = 1 feature. VD: "Override quyết định tức thì"',
						'column_width' => '100',
					],
				],
			],

			/* ═══════════════════════════════════════
			 * TAB: Workflow
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_wf',
				'label' => 'Workflow',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_wf_label',
				'label'         => 'Section Label',
				'name'          => 'abt_wf_label',
				'type'          => 'text',
				'default_value' => 'Quy Trình',
			],
			[
				'key'           => 'field_abt_wf_title',
				'label'         => 'Tiêu đề',
				'name'          => 'abt_wf_title',
				'type'          => 'text',
				'default_value' => 'Luồng xử lý',
			],
			[
				'key'           => 'field_abt_wf_title_hl',
				'label'         => 'Tiêu đề – Highlight',
				'name'          => 'abt_wf_title_hl',
				'type'          => 'text',
				'default_value' => 'từ đầu đến cuối',
			],
			[
				'key'           => 'field_abt_wf_desc',
				'label'         => 'Mô tả',
				'name'          => 'abt_wf_desc',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Từ khi khách hàng nộp hồ sơ đến khi nhận quyết định – toàn bộ quy trình được tự động hóa với sự kiểm soát của con người ở các điểm quan trọng.',
			],
			[
				'key'          => 'field_abt_wf_steps',
				'label'        => 'Workflow Steps (5 bước)',
				'name'         => 'abt_wf_steps',
				'type'         => 'repeater',
				'min'          => 1,
				'max'          => 5,
				'layout'       => 'table',
				'button_label' => 'Thêm bước',
				'sub_fields'   => [
					[
						'key'          => 'field_abt_wf_step_icon',
						'label'        => 'Icon',
						'name'         => 'step_icon',
						'type'         => 'text',
						'column_width' => '10',
					],
					[
						'key'          => 'field_abt_wf_step_label',
						'label'        => 'Tên bước',
						'name'         => 'step_label',
						'type'         => 'text',
						'column_width' => '35',
					],
					[
						'key'          => 'field_abt_wf_step_desc',
						'label'        => 'Mô tả ngắn',
						'name'         => 'step_desc',
						'type'         => 'text',
						'column_width' => '55',
					],
				],
			],

			/* ═══════════════════════════════════════
			 * TAB: Integration
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_int',
				'label' => 'Tích Hợp',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_int_label',
				'label'         => 'Section Label',
				'name'          => 'abt_int_label',
				'type'          => 'text',
				'default_value' => 'Tích hợp',
			],
			[
				'key'           => 'field_abt_int_title',
				'label'         => 'Tiêu đề',
				'name'          => 'abt_int_title',
				'type'          => 'text',
				'default_value' => 'Kết nối',
			],
			[
				'key'           => 'field_abt_int_title_hl',
				'label'         => 'Tiêu đề – Highlight',
				'name'          => 'abt_int_title_hl',
				'type'          => 'text',
				'default_value' => 'mọi hệ thống',
			],
			[
				'key'           => 'field_abt_int_desc',
				'label'         => 'Mô tả',
				'name'          => 'abt_int_desc',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Tích hợp linh hoạt qua REST API và ETL Pipeline – không cần thay thế hạ tầng hiện có.',
			],
			[
				'key'          => 'field_abt_int_badges',
				'label'        => 'Integration Badges',
				'name'         => 'abt_int_badges',
				'type'         => 'repeater',
				'min'          => 1,
				'max'          => 20,
				'layout'       => 'table',
				'button_label' => 'Thêm badge',
				'sub_fields'   => [
					[
						'key'          => 'field_abt_int_badge_icon',
						'label'        => 'Icon',
						'name'         => 'badge_icon',
						'type'         => 'text',
						'column_width' => '10',
					],
					[
						'key'          => 'field_abt_int_badge_label',
						'label'        => 'Tên',
						'name'         => 'badge_label',
						'type'         => 'text',
						'column_width' => '45',
					],
					[
						'key'          => 'field_abt_int_badge_type',
						'label'        => 'Loại',
						'name'         => 'badge_type',
						'type'         => 'text',
						'column_width' => '45',
					],
				],
			],

			/* ═══════════════════════════════════════
			 * TAB: CTA
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_cta',
				'label' => 'CTA',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_cta_label',
				'label'         => 'Section Label',
				'name'          => 'abt_cta_label',
				'type'          => 'text',
				'default_value' => 'Bắt đầu',
			],
			[
				'key'           => 'field_abt_cta_title',
				'label'         => 'Tiêu đề',
				'name'          => 'abt_cta_title',
				'type'          => 'text',
				'default_value' => 'Sẵn sàng chuyển đổi vận hành bảo hiểm',
			],
			[
				'key'           => 'field_abt_cta_title_hl',
				'label'         => 'Tiêu đề – Highlight',
				'name'          => 'abt_cta_title_hl',
				'type'          => 'text',
				'default_value' => 'của bạn?',
			],
			[
				'key'           => 'field_abt_cta_desc',
				'label'         => 'Mô tả',
				'name'          => 'abt_cta_desc',
				'type'          => 'textarea',
				'rows'          => 2,
				'default_value' => 'Liên hệ đội ngũ AI BaoTech để được tư vấn giải pháp phù hợp với quy mô và đặc thù của doanh nghiệp bảo hiểm của bạn.',
			],
			[
				'key'           => 'field_abt_cta_btn1_text',
				'label'         => 'Button 1 – Text',
				'name'          => 'abt_cta_btn1_text',
				'type'          => 'text',
				'default_value' => 'Liên hệ tư vấn ngay →',
			],
			[
				'key'           => 'field_abt_cta_btn1_url',
				'label'         => 'Button 1 – URL',
				'name'          => 'abt_cta_btn1_url',
				'type'          => 'url',
				'default_value' => '#',
			],
			[
				'key'           => 'field_abt_cta_btn2_text',
				'label'         => 'Button 2 – Text',
				'name'          => 'abt_cta_btn2_text',
				'type'          => 'text',
				'default_value' => 'Xem tài liệu kiến trúc',
			],
			[
				'key'           => 'field_abt_cta_btn2_url',
				'label'         => 'Button 2 – URL',
				'name'          => 'abt_cta_btn2_url',
				'type'          => 'url',
				'default_value' => '#architecture',
			],
			[
				'key'          => 'field_abt_cta_offer_stats',
				'label'        => 'Offer Stats (3 mục)',
				'name'         => 'abt_cta_offer_stats',
				'type'         => 'repeater',
				'min'          => 3,
				'max'          => 3,
				'layout'       => 'table',
				'button_label' => 'Thêm stat',
				'sub_fields'   => [
					[
						'key'          => 'field_abt_offer_stat_val',
						'label'        => 'Giá trị',
						'name'         => 'stat_val',
						'type'         => 'text',
						'column_width' => '40',
					],
					[
						'key'          => 'field_abt_offer_stat_label',
						'label'        => 'Label',
						'name'         => 'stat_label',
						'type'         => 'text',
						'column_width' => '60',
					],
				],
			],

			/* ═══════════════════════════════════════
			 * TAB: Footer
			 * ═══════════════════════════════════════ */
			[
				'key'   => 'field_abt_tab_footer',
				'label' => 'Footer',
				'name'  => '',
				'type'  => 'tab',
			],
			[
				'key'           => 'field_abt_footer_brand_desc',
				'label'         => 'Brand Description',
				'name'          => 'abt_footer_brand_desc',
				'type'          => 'textarea',
				'rows'          => 3,
				'default_value' => 'Insurance Operating System thế hệ mới – tự động hóa toàn diện nghiệp vụ bảo hiểm với sức mạnh AI, đảm bảo tuân thủ và minh bạch.',
			],
			[
				'key'           => 'field_abt_footer_col1_title',
				'label'         => 'Cột 1 – Tiêu đề',
				'name'          => 'abt_footer_col1_title',
				'type'          => 'text',
				'default_value' => 'Sản phẩm',
			],
			[
				'key'           => 'field_abt_footer_col1_links',
				'label'         => 'Cột 1 – Links (HTML)',
				'name'          => 'abt_footer_col1_links',
				'type'          => 'wysiwyg',
				'tabs'          => 'text',
				'toolbar'       => 'basic',
				'media_upload'  => 0,
				'default_value' => '<ul><li><a href="#architecture">Kiến trúc hệ thống</a></li><li><a href="#agents">AI Agents</a></li><li><a href="#dashboard">Control Panel</a></li><li><a href="#governance">Governance</a></li></ul>',
			],
			[
				'key'           => 'field_abt_footer_col2_title',
				'label'         => 'Cột 2 – Tiêu đề',
				'name'          => 'abt_footer_col2_title',
				'type'          => 'text',
				'default_value' => 'Giải pháp',
			],
			[
				'key'           => 'field_abt_footer_col2_links',
				'label'         => 'Cột 2 – Links (HTML)',
				'name'          => 'abt_footer_col2_links',
				'type'          => 'wysiwyg',
				'tabs'          => 'text',
				'toolbar'       => 'basic',
				'media_upload'  => 0,
				'default_value' => '<ul><li><a href="#">Bảo hiểm nhân thọ</a></li><li><a href="#">Bảo hiểm phi nhân thọ</a></li><li><a href="#">Bảo hiểm y tế</a></li><li><a href="#">InsurTech Startup</a></li></ul>',
			],
			[
				'key'           => 'field_abt_footer_col3_title',
				'label'         => 'Cột 3 – Tiêu đề',
				'name'          => 'abt_footer_col3_title',
				'type'          => 'text',
				'default_value' => 'Liên hệ',
			],
			[
				'key'           => 'field_abt_footer_col3_links',
				'label'         => 'Cột 3 – Links (HTML)',
				'name'          => 'abt_footer_col3_links',
				'type'          => 'wysiwyg',
				'tabs'          => 'text',
				'toolbar'       => 'basic',
				'media_upload'  => 0,
				'default_value' => '<ul><li><a href="#">info@aibaotech.vn</a></li><li><a href="#">Tài liệu kỹ thuật</a></li><li><a href="#">Blog &amp; Case studies</a></li><li><a href="#">Về chúng tôi</a></li></ul>',
			],
			[
				'key'           => 'field_abt_footer_copyright',
				'label'         => 'Copyright Text',
				'name'          => 'abt_footer_copyright',
				'type'          => 'text',
				'default_value' => '© 2024 AI BaoTech. Bảo lưu mọi quyền.',
			],
			[
				'key'           => 'field_abt_footer_bottom_links',
				'label'         => 'Footer Bottom Links (HTML)',
				'name'          => 'abt_footer_bottom_links',
				'type'          => 'wysiwyg',
				'tabs'          => 'text',
				'toolbar'       => 'basic',
				'media_upload'  => 0,
				'default_value' => '<a href="#">Chính sách bảo mật</a> <a href="#">Điều khoản sử dụng</a> <a href="#">ISMS Policy</a>',
			],

		], // end fields

		'location' => [
			[
				[
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-home.php',
				],
			],
		],

		'menu_order'            => 0,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	] );
} );
