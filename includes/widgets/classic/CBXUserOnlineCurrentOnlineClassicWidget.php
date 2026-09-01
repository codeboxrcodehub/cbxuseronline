<?php


// Prevent direct file access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CBXUserOnlineCurrentOnlineClassicWidget extends WP_Widget {
	public function __construct() {
		parent::__construct(
			$this->get_widget_slug(),
			esc_html__( 'CBX Online: Current Online User', 'cbxuseronline' ),
			[
				'classname'                   => $this->get_widget_slug() . '-class',
				'description'                 => esc_html__( 'This widget shows current online users based on widget setting.', 'cbxuseronline' ),
				'customize_selective_refresh' => true,
				'show_instance_in_rest'       => true,
			]
		);
	}//end constructor


	/**
	 * Return the widget slug.
	 *
	 * @return string
	 */
	private function get_widget_slug() {
		return 'cbxuseronlinecurrentonline';
	}//end method get_widget_slug

	/**
	 * Widget method
	 *
	 * @param $args
	 * @param $instance
	 *
	 * @return void
	 */
	public function widget( $args, $instance ) {
		if ( ! isset ( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		extract( $args, EXTR_SKIP );

		$widget_string = $before_widget;

		$title = apply_filters( 'widget_title', empty( $instance['title'] ) ? esc_html__( 'Online Users', 'cbxuseronline' ) : $instance['title'], $instance, $this->id_base );
		// Defining the Widget Title
		if ( $title ) {
			$widget_string .= $args['before_title'] . $title . $args['after_title'];
		} else {
			$widget_string .= $args['before_title'] . $args['after_title'];
		}

		$checked_fields = [
			'count'            => 1, //show user count
			'count_individual' => 1, //show individual count as per user type  member, guest and bot
			'member_count'     => 1, //show member user type count
			'guest_count'      => 1, //show guest user type count
			'bot_count'        => 1, //show bot user type count
			'page'             => 0, //show count for this page
			'mobile'           => 1, //show user mobile or desktop login information
			'memberlist'       => 1, //show member list
			'mostuseronline'   => 1, //most user online date and count
			'linkusername'     => 1  //link author page
		];


		foreach ( $checked_fields as $field => $val ) {
			if ( isset( $instance[ $field ] ) ) {
				$instance[ $field ] = intval( $instance[ $field ] );
			} else {
				$instance[ $field ] = $val;
			}
		}


		$instance = apply_filters( 'cbxuseronline_currentonline_widget_widget', $instance, $checked_fields );


		$instance['page'] = ( isset( $instance['page'] ) && intval( $instance['page'] ) ) ? sanitize_text_field( wp_unslash($_SERVER['REQUEST_URI']) ) : ''; //phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotValidated
		$scope            = 'widget';


		$widget_string .= CBXUseronlineHelper::cbxuseronline_display( $instance, $scope );


		$widget_string .= $after_widget;

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		print $widget_string;
	}//end widget


	/**
	 * Processes the widget's options to be saved.
	 *
	 * @param  array new_instance The new instance of values to be generated via the update.
	 * @param  array old_instance The previous instance of values before the update.
	 *
	 * @return array|mixed|void
	 */
	public function update( $new_instance, $old_instance ) {
		$instance          = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );

		$checked_fields = [
			'count'            => 1, //show user count
			'count_individual' => 1, //show individual count as per user type  member, guest and bot
			'member_count'     => 1, //show member user type count
			'guest_count'      => 1, //show guest user type count
			'bot_count'        => 1, //show bot user type count
			'page'             => 0, //show count for this page
			'mobile'           => 1, //show user mobile or desktop login information
			'memberlist'       => 1, //show member list
			'mostuseronline'   => 1, //most user online date and count
			'linkusername'     => 1  //link author page
		];

		foreach ( $checked_fields as $field => $val ) {
			if ( isset( $new_instance[ $field ] ) ) {
				$instance[ $field ] = intval( $new_instance[ $field ] ); //either te
			} else {
				$instance[ $field ] = $val;
			}
		}

		$instance = apply_filters( 'cbxuseronline_currentonline_widget_update', $instance, $new_instance, $old_instance );

		return $instance;

	}//end widget

	/**
	 * Generates the administration form for the widget.
	 *
	 * @param  array instance The array of keys and values for the widget.
	 */
	public function form( $instance ) {

		$fields = [
			'title'            => esc_html__( 'Online Users', 'cbxuseronline' ),
			'count'            => 1, //show user count
			'count_individual' => 1, //show individual count as per user type  member, guest and bot
			'member_count'     => 1, //show member user type count
			'guest_count'      => 1, //show guest user type count
			'bot_count'        => 1, //show bot user type count
			'page'             => 0, //show count for this page
			'mobile'           => 1, //show user mobile or desktop login information
			'memberlist'       => 1, //show member list
			'mostuseronline'   => 1, //most user online date and count
			'linkusername'     => 1  //link author page
		];

		$fields = apply_filters( 'cbxuseronline_currentonline_widget_form_fields', $fields );

		$instance = wp_parse_args(
			(array) $instance,
			$fields
		);

		extract( $instance, EXTR_SKIP );

		// Display the admin form
		include( plugin_dir_path( __FILE__ ) . 'views/admin.php' );
	}//end form
}//end class CBXUserOnlineCurrentOnlineClassicWidget