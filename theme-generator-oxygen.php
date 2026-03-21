<?php
/**
 * Plugin Name: Theme Generator for Oxygen Builder
 * Plugin URI:  https://github.com/qshnkhkktg-lab/Plugin-theme-generator-Oxygen-Builder
 * Description: Generate and manage a complete design system (colors, typography, spacing) for Oxygen Builder with live CSS variable output.
 * Version:     1.0.0
 * Author:      qshnkhkktg-lab
 * License:     GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: tgo
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

// Plugin constants
define( 'TGO_VERSION',   '1.0.0' );
define( 'TGO_FILE',      __FILE__ );
define( 'TGO_DIR',       plugin_dir_path( __FILE__ ) );
define( 'TGO_URL',       plugin_dir_url( __FILE__ ) );
define( 'TGO_ASSETS',    TGO_URL . 'assets/' );
define( 'TGO_OPTION',    'tgo_settings' );

// Autoload classes
spl_autoload_register( function ( $class ) {
	if ( strpos( $class, 'TGO_' ) !== 0 ) {
		return;
	}
	$file = TGO_DIR . 'includes/class-' . strtolower( str_replace( '_', '-', substr( $class, 4 ) ) ) . '.php';
	if ( file_exists( $file ) ) {
		require_once $file;
	}
} );

/**
 * Main plugin class (singleton).
 */
final class Theme_Generator_Oxygen {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'plugins_loaded', [ $this, 'init' ] );
		register_activation_hook( TGO_FILE,   [ $this, 'activate' ] );
		register_deactivation_hook( TGO_FILE, [ $this, 'deactivate' ] );
	}

	public function init() {
		load_plugin_textdomain( 'tgo', false, dirname( plugin_basename( TGO_FILE ) ) . '/languages' );

		new TGO_Admin();
		new TGO_Frontend();
		new TGO_Disguise();
	}

	public function activate() {
		if ( ! get_option( TGO_OPTION ) ) {
			update_option( TGO_OPTION, TGO_Settings::defaults() );
		}
		flush_rewrite_rules();
	}

	public function deactivate() {
		flush_rewrite_rules();
	}
}

Theme_Generator_Oxygen::instance();
