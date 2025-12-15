<?php
/**
 * Plugin Name: Harry's Site Core
 * Description: Core functionality and feature flags for Harry's Site.
 * Version: 1.0.0
 * Author: Harry
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Require the settings page logic immediately
require_once plugin_dir_path( __FILE__ ) . 'admin/settings-page.php';

// Check options to conditionally load features
$options = get_option( 'harry_core_options' );

// 1. CRT Terminal Block
// Check if the 'enable_crt' key is set and truthy
if ( ! empty( $options['enable_crt'] ) ) {
	require_once plugin_dir_path( __FILE__ ) . 'inc/crt-terminal.php';
}



// 2. Dark Mode (Placeholder)
if ( ! empty( $options['enable_dark_mode'] ) ) {
	// Future implementation
}
