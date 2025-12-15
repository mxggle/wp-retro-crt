<?php
/**
 * WP Retro CRT: Admin Settings Page
 */

// Register the menu and settings
add_action( 'admin_menu', 'wp_retro_crt_add_admin_menu' );
add_action( 'admin_init', 'wp_retro_crt_settings_init' );

function wp_retro_crt_add_admin_menu() {
	add_options_page(
		'WP Retro CRT Settings',
		'Retro CRT',
		'manage_options',
		'wp-retro-crt',
		'wp_retro_crt_options_page'
	);
}

function wp_retro_crt_settings_init() {
	// Register a new setting for "wp_retro_crt_options" page
	register_setting( 'wp_retro_crt', 'wp_retro_crt_options', 'wp_retro_crt_options_sanitize' );

	// Register a new section in the "wp_retro_crt" page
	add_settings_section(
		'wp_retro_crt_section_developers',
		__( 'Feature Flags', 'wp-retro-crt' ),
		'wp_retro_crt_section_developers_callback',
		'wp_retro_crt'
	);

	// Register fields
	add_settings_field(
		'wp_retro_crt_field_crt',
		__( 'Enable CRT Terminal', 'wp-retro-crt' ),
		'wp_retro_crt_field_crt_render',
		'wp_retro_crt',
		'wp_retro_crt_section_developers'
	);

	add_settings_field(
		'wp_retro_crt_field_default_user',
		__( 'Default Terminal User', 'wp-retro-crt' ),
		'wp_retro_crt_field_default_user_render',
		'wp_retro_crt',
		'wp_retro_crt_section_developers'
	);
}

function wp_retro_crt_options_sanitize( $input ) {
    $new_input = array();
    if( isset( $input['enable_crt'] ) && $input['enable_crt'] == '1' ) {
        $new_input['enable_crt'] = 1;
    }
    if( isset( $input['default_user'] ) ) {
        $new_input['default_user'] = sanitize_text_field( $input['default_user'] );
    }
    return $new_input;
}

function wp_retro_crt_section_developers_callback() {
	echo __( 'Toggle features on and off for the site.', 'wp-retro-crt' );
}

function wp_retro_crt_field_crt_render() {
	$options = get_option( 'wp_retro_crt_options', array() );
    // Explicitly check if it is enabled (1)
    $is_enabled = ( isset( $options['enable_crt'] ) && $options['enable_crt'] == 1 );
	?>
	<input type='checkbox' name='wp_retro_crt_options[enable_crt]' value='1' <?php checked( $is_enabled, true ); ?>>
	<?php
}

function wp_retro_crt_field_default_user_render() {
	$options = get_option( 'wp_retro_crt_options', array() );
	$default_user = isset( $options['default_user'] ) ? $options['default_user'] : 'user';
	?>
	<input type='text' name='wp_retro_crt_options[default_user]' value='<?php echo esc_attr( $default_user ); ?>' placeholder='user'>
	<p class="description"><?php _e( 'Default username shown in terminal prompt when not specified.', 'wp-retro-crt' ); ?></p>
	<?php
}

function wp_retro_crt_options_page() {
	?>
	<form action='options.php' method='post'>
		<h2>WP Retro CRT Settings</h2>
		<?php
		settings_fields( 'wp_retro_crt' );
		do_settings_sections( 'wp_retro_crt' );
		submit_button();
		?>
	</form>
	<?php
}
