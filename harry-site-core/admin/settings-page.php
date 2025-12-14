<?php
/**
 * Harry Site Core: Admin Settings Page
 */

// Register the menu and settings
add_action( 'admin_menu', 'harry_core_add_admin_menu' );
add_action( 'admin_init', 'harry_core_settings_init' );

function harry_core_add_admin_menu() {
	add_options_page(
		'Harry Core Settings',
		'Harry Core',
		'manage_options',
		'harry-core',
		'harry_core_options_page'
	);
}

function harry_core_settings_init() {
	// Register a new setting for "harry_core_options" page
	register_setting( 'harry_core', 'harry_core_options' );

	// Register a new section in the "harry_core" page
	add_settings_section(
		'harry_core_section_developers',
		__( 'Feature Flags', 'harry-core' ),
		'harry_core_section_developers_callback',
		'harry-core'
	);

	// Register fields
	add_settings_field(
		'harry_core_field_crt',
		__( 'Enable CRT Terminal', 'harry-core' ),
		'harry_core_field_crt_render',
		'harry-core',
		'harry_core_section_developers'
	);

	add_settings_field(
		'harry_core_field_dark_mode',
		__( 'Enable Dark Mode', 'harry-core' ),
		'harry_core_field_dark_mode_render',
		'harry-core',
		'harry_core_section_developers'
	);
}

function harry_core_section_developers_callback() {
	echo __( 'Toggle features on and off for the site.', 'harry-core' );
}

function harry_core_field_crt_render() {
	$options = get_option( 'harry_core_options' );
	?>
	<input type='checkbox' name='harry_core_options[enable_crt]' <?php checked( isset($options['enable_crt']) ? $options['enable_crt'] : 0, 1 ); ?> value='1'>
	<?php
}

function harry_core_field_dark_mode_render() {
	$options = get_option( 'harry_core_options' );
	?>
	<input type='checkbox' name='harry_core_options[enable_dark_mode]' <?php checked( isset($options['enable_dark_mode']) ? $options['enable_dark_mode'] : 0, 1 ); ?> value='1'>
	<?php
}

function harry_core_options_page() {
	?>
	<form action='options.php' method='post'>
		<h2>Harry's Site Core</h2>
		<?php
		settings_fields( 'harry_core' );
		do_settings_sections( 'harry-core' );
		submit_button();
		?>
	</form>
	<?php
}
