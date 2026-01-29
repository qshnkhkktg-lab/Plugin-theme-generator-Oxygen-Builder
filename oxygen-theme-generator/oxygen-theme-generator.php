<?php
/**
 * Plugin Name: Oxygen Zero Impact Theme Generator
 * Plugin URI: https://example.com/
 * Description: Genera un tema WordPress a impatto zero ottimizzato per Oxygen Builder, personalizzabile per i detector di temi.
 * Version: 1.0.0
 * Author: Jules
 * Text Domain: oxygen-theme-generator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'OTG_PATH', plugin_dir_path( __FILE__ ) );
define( 'OTG_URL', plugin_dir_url( __FILE__ ) );

// Include files
require_once OTG_PATH . 'inc/admin-page.php';
require_once OTG_PATH . 'inc/generator.php';
