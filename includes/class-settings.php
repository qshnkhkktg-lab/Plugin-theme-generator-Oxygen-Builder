<?php
defined( 'ABSPATH' ) || exit;

/**
 * Manages plugin settings and default values.
 */
class TGO_Settings {

	/**
	 * Return the full default settings array.
	 */
	public static function defaults() {
		return [
			// ── Colors ──────────────────────────────────────────────────
			'colors' => [
				[
					'id'    => 'primary',
					'label' => 'Primary',
					'value' => '#1e40af',
				],
				[
					'id'    => 'primary-light',
					'label' => 'Primary Light',
					'value' => '#3b82f6',
				],
				[
					'id'    => 'primary-dark',
					'label' => 'Primary Dark',
					'value' => '#1e3a8a',
				],
				[
					'id'    => 'secondary',
					'label' => 'Secondary',
					'value' => '#7c3aed',
				],
				[
					'id'    => 'secondary-light',
					'label' => 'Secondary Light',
					'value' => '#a78bfa',
				],
				[
					'id'    => 'secondary-dark',
					'label' => 'Secondary Dark',
					'value' => '#5b21b6',
				],
				[
					'id'    => 'accent',
					'label' => 'Accent',
					'value' => '#f59e0b',
				],
				[
					'id'    => 'success',
					'label' => 'Success',
					'value' => '#16a34a',
				],
				[
					'id'    => 'warning',
					'label' => 'Warning',
					'value' => '#d97706',
				],
				[
					'id'    => 'danger',
					'label' => 'Danger',
					'value' => '#dc2626',
				],
				[
					'id'    => 'text',
					'label' => 'Text',
					'value' => '#111827',
				],
				[
					'id'    => 'text-muted',
					'label' => 'Text Muted',
					'value' => '#6b7280',
				],
				[
					'id'    => 'background',
					'label' => 'Background',
					'value' => '#ffffff',
				],
				[
					'id'    => 'surface',
					'label' => 'Surface',
					'value' => '#f9fafb',
				],
				[
					'id'    => 'border',
					'label' => 'Border',
					'value' => '#e5e7eb',
				],
			],

			// ── Typography ───────────────────────────────────────────────
			'typography' => [
				'font_primary'   => 'Inter, sans-serif',
				'font_secondary' => 'Georgia, serif',
				'font_mono'      => "'Fira Code', monospace",
				'base_size'      => '16',   // px
				'scale_ratio'    => '1.250', // Major Third
				'line_height'    => '1.6',
				'letter_spacing' => '0',
				'sizes'          => [
					'xs'   => '0.75',
					'sm'   => '0.875',
					'base' => '1',
					'lg'   => '1.125',
					'xl'   => '1.25',
					'2xl'  => '1.5',
					'3xl'  => '1.875',
					'4xl'  => '2.25',
					'5xl'  => '3',
					'6xl'  => '3.75',
				],
			],

			// ── Spacing ──────────────────────────────────────────────────
			'spacing' => [
				'base' => '4', // px – spacing unit
				'scale' => [
					'0'    => '0',
					'1'    => '0.25',
					'2'    => '0.5',
					'3'    => '0.75',
					'4'    => '1',
					'5'    => '1.25',
					'6'    => '1.5',
					'8'    => '2',
					'10'   => '2.5',
					'12'   => '3',
					'16'   => '4',
					'20'   => '5',
					'24'   => '6',
					'32'   => '8',
					'40'   => '10',
					'48'   => '12',
					'64'   => '16',
				],
			],

			// ── Border Radius ────────────────────────────────────────────
			'border_radius' => [
				'none'  => '0',
				'sm'    => '0.125rem',
				'base'  => '0.25rem',
				'md'    => '0.375rem',
				'lg'    => '0.5rem',
				'xl'    => '0.75rem',
				'2xl'   => '1rem',
				'3xl'   => '1.5rem',
				'full'  => '9999px',
			],

			// ── Shadows ──────────────────────────────────────────────────
			'shadows' => [
				'sm'   => '0 1px 2px 0 rgb(0 0 0 / 0.05)',
				'base' => '0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1)',
				'md'   => '0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1)',
				'lg'   => '0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)',
				'xl'   => '0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)',
				'none' => 'none',
			],

			// ── Breakpoints ──────────────────────────────────────────────
			'breakpoints' => [
				'sm'  => '640',
				'md'  => '768',
				'lg'  => '1024',
				'xl'  => '1280',
				'2xl' => '1536',
			],

			// ── Output ───────────────────────────────────────────────────
			'output' => [
				'enabled'   => true,
				'selector'  => ':root',
				'priority'  => 20,
				'minify'    => false,
			],

			// ── Disguise / Theme Identity ─────────────────────────────
			'disguise' => [
				'enabled'              => false,

				// Fake theme identity shown to scanners
				'fake_theme_name'      => 'Twenty Twenty-Four',
				'fake_theme_slug'      => 'twentytwentyfour',
				'fake_theme_uri'       => 'https://wordpress.org/themes/twentytwentyfour/',
				'fake_version'         => '1.3',
				'fake_author'          => 'the WordPress team',
				'fake_author_uri'      => 'https://wordpress.org',
				'fake_description'     => 'Twenty Twenty-Four is designed to be flexible, versatile and applicable to any website.',
				'fake_license'         => 'GPL-2.0+',

				// Generator tag (leave empty to remove it entirely)
				'fake_generator'       => 'WordPress 6.4.3',

				// Rewrite wp-content/themes paths in HTML source
				'rewrite_paths'        => true,

				// WordPress version string in asset ?ver= params
				'mask_wp_version'      => true,

				// REST API
				'hide_rest_theme_route' => false,

				// HTTP headers
				'remove_x_powered_by'  => true,
				'custom_x_powered_by'  => '',

				// Remove oEmbed, RSD, wlw, XML-RPC, feed links from <head>
				'strip_extra_leaks'    => false,
			],
		];
	}

	/**
	 * Get saved settings (merged with defaults so new keys are always present).
	 */
	public static function get() {
		$saved = get_option( TGO_OPTION, [] );
		return self::merge_recursive( self::defaults(), $saved );
	}

	/**
	 * Save settings.
	 */
	public static function save( array $data ) {
		update_option( TGO_OPTION, $data );
	}

	/**
	 * Recursive merge that preserves saved values over defaults.
	 */
	private static function merge_recursive( array $defaults, array $saved ) {
		$result = $defaults;
		foreach ( $saved as $key => $value ) {
			if ( is_array( $value ) && isset( $result[ $key ] ) && is_array( $result[ $key ] ) ) {
				$result[ $key ] = self::merge_recursive( $result[ $key ], $value );
			} else {
				$result[ $key ] = $value;
			}
		}
		return $result;
	}
}
