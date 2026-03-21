<?php
defined( 'ABSPATH' ) || exit;

/**
 * Handles CSS output on the frontend (and in the Oxygen Builder editor).
 */
class TGO_Frontend {

	public function __construct() {
		$settings = TGO_Settings::get();

		if ( empty( $settings['output']['enabled'] ) ) {
			return;
		}

		$priority = isset( $settings['output']['priority'] ) ? intval( $settings['output']['priority'] ) : 20;

		add_action( 'wp_head',    [ $this, 'output_css' ], $priority );
		add_action( 'admin_head', [ $this, 'output_css' ], $priority ); // Oxygen editor runs in admin

		// Integrate with Oxygen Builder global color palette
		add_filter( 'oxygen_vsb_global_colors', [ $this, 'add_oxygen_colors' ] );
	}

	/**
	 * Print the CSS custom properties as an inline <style> block.
	 */
	public function output_css() {
		$generator = new TGO_Generator();
		$css       = $generator->generate();

		if ( empty( $css ) ) {
			return;
		}

		echo "\n<!-- Theme Generator for Oxygen Builder -->\n";
		echo '<style id="tgo-theme-vars">' . "\n";
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $css;
		echo '</style>' . "\n";
	}

	/**
	 * Inject plugin colors into the Oxygen Builder global color palette.
	 *
	 * @param array $colors Existing Oxygen colors.
	 * @return array
	 */
	public function add_oxygen_colors( $colors ) {
		if ( ! is_array( $colors ) ) {
			$colors = [];
		}
		$generator = new TGO_Generator();
		$palette   = $generator->oxygen_palette();

		foreach ( $palette as $color ) {
			// Avoid duplicates by slug
			$exists = false;
			foreach ( $colors as $existing ) {
				if ( isset( $existing['slug'] ) && $existing['slug'] === $color['slug'] ) {
					$exists = true;
					break;
				}
			}
			if ( ! $exists ) {
				$colors[] = $color;
			}
		}

		return $colors;
	}
}
