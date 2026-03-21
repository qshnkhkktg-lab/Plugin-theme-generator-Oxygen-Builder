<?php
defined( 'ABSPATH' ) || exit;

/**
 * Generates the CSS custom-properties output from plugin settings.
 */
class TGO_Generator {

	/** @var array */
	private $settings;

	public function __construct( array $settings = [] ) {
		$this->settings = $settings ?: TGO_Settings::get();
	}

	/**
	 * Build and return the full CSS string.
	 */
	public function generate() {
		$selector = isset( $this->settings['output']['selector'] )
			? sanitize_text_field( $this->settings['output']['selector'] )
			: ':root';

		$vars = array_merge(
			$this->color_vars(),
			$this->typography_vars(),
			$this->spacing_vars(),
			$this->radius_vars(),
			$this->shadow_vars(),
			$this->breakpoint_vars()
		);

		if ( empty( $vars ) ) {
			return '';
		}

		$lines = [];
		foreach ( $vars as $prop => $val ) {
			$lines[] = "\t" . esc_attr( $prop ) . ': ' . $val . ';';
		}

		$css = $selector . " {\n" . implode( "\n", $lines ) . "\n}\n";

		if ( ! empty( $this->settings['output']['minify'] ) ) {
			$css = $this->minify( $css );
		}

		return $css;
	}

	// ── Generators ────────────────────────────────────────────────────────

	private function color_vars() {
		$vars   = [];
		$colors = $this->settings['colors'] ?? [];
		foreach ( $colors as $color ) {
			if ( empty( $color['id'] ) || empty( $color['value'] ) ) {
				continue;
			}
			$id    = sanitize_key( $color['id'] );
			$value = sanitize_hex_color( $color['value'] ) ?: sanitize_text_field( $color['value'] );
			$vars[ "--tgo-color-{$id}" ] = $value;

			// Also expose RGB components for rgba() usage
			$rgb = $this->hex_to_rgb( $value );
			if ( $rgb ) {
				$vars[ "--tgo-color-{$id}-rgb" ] = implode( ', ', $rgb );
			}
		}
		return $vars;
	}

	private function typography_vars() {
		$vars = [];
		$t    = $this->settings['typography'] ?? [];

		$map = [
			'--tgo-font-primary'   => $t['font_primary']   ?? '',
			'--tgo-font-secondary' => $t['font_secondary']  ?? '',
			'--tgo-font-mono'      => $t['font_mono']       ?? '',
			'--tgo-font-base-size' => ( $t['base_size'] ?? '16' ) . 'px',
			'--tgo-line-height'    => $t['line_height']     ?? '1.6',
			'--tgo-letter-spacing' => ( $t['letter_spacing'] ?? '0' ) . 'em',
		];

		foreach ( $map as $prop => $val ) {
			if ( $val !== '' ) {
				$vars[ $prop ] = $val;
			}
		}

		// Type scale
		$sizes = $t['sizes'] ?? [];
		foreach ( $sizes as $key => $rem ) {
			$vars[ "--tgo-text-{$key}" ] = floatval( $rem ) . 'rem';
		}

		return $vars;
	}

	private function spacing_vars() {
		$vars  = [];
		$scale = $this->settings['spacing']['scale'] ?? [];
		foreach ( $scale as $key => $rem ) {
			$vars[ "--tgo-space-{$key}" ] = $rem === '0' ? '0' : floatval( $rem ) . 'rem';
		}
		return $vars;
	}

	private function radius_vars() {
		$vars   = [];
		$radii  = $this->settings['border_radius'] ?? [];
		foreach ( $radii as $key => $val ) {
			$vars[ "--tgo-radius-{$key}" ] = sanitize_text_field( $val );
		}
		return $vars;
	}

	private function shadow_vars() {
		$vars    = [];
		$shadows = $this->settings['shadows'] ?? [];
		foreach ( $shadows as $key => $val ) {
			$vars[ "--tgo-shadow-{$key}" ] = sanitize_text_field( $val );
		}
		return $vars;
	}

	private function breakpoint_vars() {
		$vars        = [];
		$breakpoints = $this->settings['breakpoints'] ?? [];
		foreach ( $breakpoints as $key => $px ) {
			$vars[ "--tgo-breakpoint-{$key}" ] = intval( $px ) . 'px';
		}
		return $vars;
	}

	// ── Helpers ──────────────────────────────────────────────────────────

	/**
	 * Convert #rrggbb / #rgb to [r, g, b].
	 */
	private function hex_to_rgb( $hex ) {
		$hex = ltrim( $hex, '#' );
		if ( strlen( $hex ) === 3 ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		if ( strlen( $hex ) !== 6 ) {
			return null;
		}
		return [
			hexdec( substr( $hex, 0, 2 ) ),
			hexdec( substr( $hex, 2, 2 ) ),
			hexdec( substr( $hex, 4, 2 ) ),
		];
	}

	/**
	 * Basic CSS minification.
	 */
	private function minify( $css ) {
		$css = preg_replace( '/\s+/', ' ', $css );
		$css = preg_replace( '/\s*([:;{},])\s*/', '$1', $css );
		return trim( $css );
	}

	/**
	 * Export settings as JSON.
	 */
	public function export_json() {
		return wp_json_encode( $this->settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );
	}

	/**
	 * Generate Oxygen Builder compatible color palette array.
	 */
	public function oxygen_palette() {
		$palette = [];
		foreach ( $this->settings['colors'] ?? [] as $color ) {
			if ( empty( $color['id'] ) || empty( $color['value'] ) ) {
				continue;
			}
			$palette[] = [
				'name'  => $color['label'] ?? $color['id'],
				'value' => $color['value'],
				'slug'  => $color['id'],
			];
		}
		return $palette;
	}
}
