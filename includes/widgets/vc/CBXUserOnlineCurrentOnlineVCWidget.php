<?php
// Prevent direct file access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WP Bakery widget
 */
class CBXUserOnlineCurrentOnlineVCWidget extends WPBakeryShortCode {

	/**
	 * CBXOnlineWPBWidget constructor.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'map_params' ], 12 );
	}// /end of constructor


	/**
	 * Element Mapping
	 */
	public function map_params() {
		// Map the block with vc_map()
		vc_map( [
			"name"        => esc_html__( "CBX Online: Current Online User", 'cbxuseronline' ),
			"description" => esc_html__( "This widget shows current online users based on widget setting.",
				'cbxuseronline' ),
			"base"        => "cbxuseronline",
			"icon"        => CBXUSERONLINE_PLUGIN_ROOT_URL . 'assets/images/widget_icons/useronline-icon.svg',
			"category"    => esc_html__( 'CBX User Online', 'cbxuseronline' ),
			"params"      => [
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Show Memberlist", 'cbxuseronline' ),
					"param_name"  => "memberlist",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Link user to author page", 'cbxuseronline' ),
					"param_name"  => "linkusername",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Show online count", 'cbxuseronline' ),
					"param_name"  => "count",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Show individual count", 'cbxuseronline' ),
					"param_name"  => "individual",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Show member count", 'cbxuseronline' ),
					"param_name"  => "member_count",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Show guest count", 'cbxuseronline' ),
					"param_name"  => "guest_count",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Show bot count", 'cbxuseronline' ),
					"param_name"  => "bot_count",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Show for current page", 'cbxuseronline' ),
					"param_name"  => "page",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Show most user online", 'cbxuseronline' ),
					"param_name"  => "mostuseronline",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
				[
					"type"        => "checkbox",
					'admin_label' => true,
					"heading"     => esc_html__( "Show mobile or desktop logged in status", 'cbxuseronline' ),
					"param_name"  => "mobile",
					'value'       => [
						'' => 1,
					],
					'std'         => 1,
				],
			]
		] );
	}
}// end class CBXUserOnlineCurrentOnlineVCWidget

new CBXUserOnlineCurrentOnlineVCWidget();