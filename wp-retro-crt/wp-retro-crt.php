<?php
/**
 * Plugin Name: WP Retro CRT
 * Description: Core functionality and feature flags for Retro CRT Terminal.
 * Version: 1.0.0
 * Author: WP Retro CRT Team
 * Text Domain: wp-retro-crt
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Require the settings page logic immediately
require_once plugin_dir_path( __FILE__ ) . 'admin/settings-page.php';

// Check options to conditionally load features
$wp_retro_crt_options = get_option( 'wp_retro_crt_options', array() );

// 1. CRT Terminal Block
// Check if the 'enable_crt' key is set and truthy
if ( ! empty( $wp_retro_crt_options['enable_crt'] ) ) {
	require_once plugin_dir_path( __FILE__ ) . 'inc/crt-terminal.php';
}

