<?php
defined( 'ABSPATH' ) || exit;

/**
 * Admin panel – menus, settings pages, AJAX handlers.
 */
class TGO_Admin {

	public function __construct() {
		add_action( 'admin_menu',            [ $this, 'register_menus' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_action( 'admin_post_tgo_save',   [ $this, 'handle_save' ] );
		add_action( 'admin_post_tgo_reset',  [ $this, 'handle_reset' ] );
		add_action( 'admin_post_tgo_import', [ $this, 'handle_import' ] );
		add_action( 'admin_notices',         [ $this, 'admin_notices' ] );

		// AJAX: live CSS preview
		add_action( 'wp_ajax_tgo_preview_css', [ $this, 'ajax_preview_css' ] );
		// AJAX: export JSON
		add_action( 'wp_ajax_tgo_export_json', [ $this, 'ajax_export_json' ] );
	}

	// ── Menu ──────────────────────────────────────────────────────────────

	public function register_menus() {
		add_menu_page(
			__( 'Theme Generator', 'tgo' ),
			__( 'Theme Generator', 'tgo' ),
			'manage_options',
			'tgo-settings',
			[ $this, 'page_main' ],
			'dashicons-art',
			60
		);

		add_submenu_page(
			'tgo-settings',
			__( 'Colors', 'tgo' ),
			__( 'Colors', 'tgo' ),
			'manage_options',
			'tgo-settings',
			[ $this, 'page_main' ]
		);

		add_submenu_page(
			'tgo-settings',
			__( 'Typography', 'tgo' ),
			__( 'Typography', 'tgo' ),
			'manage_options',
			'tgo-typography',
			[ $this, 'page_typography' ]
		);

		add_submenu_page(
			'tgo-settings',
			__( 'Spacing & Radius', 'tgo' ),
			__( 'Spacing & Radius', 'tgo' ),
			'manage_options',
			'tgo-spacing',
			[ $this, 'page_spacing' ]
		);

		add_submenu_page(
			'tgo-settings',
			__( 'Shadows', 'tgo' ),
			__( 'Shadows', 'tgo' ),
			'manage_options',
			'tgo-shadows',
			[ $this, 'page_shadows' ]
		);

		add_submenu_page(
			'tgo-settings',
			__( 'Output & Export', 'tgo' ),
			__( 'Output & Export', 'tgo' ),
			'manage_options',
			'tgo-output',
			[ $this, 'page_output' ]
		);

		add_submenu_page(
			'tgo-settings',
			__( 'Theme Identity', 'tgo' ),
			'&#x1F576; ' . __( 'Theme Identity', 'tgo' ),
			'manage_options',
			'tgo-disguise',
			[ $this, 'page_disguise' ]
		);
	}

	// ── Assets ─────────────────────────────────────────────────────────────

	public function enqueue_assets( $hook ) {
		if ( strpos( $hook, 'tgo-' ) === false && $hook !== 'toplevel_page_tgo-settings' ) {
			return;
		}

		wp_enqueue_style(
			'tgo-admin',
			TGO_ASSETS . 'css/admin.css',
			[],
			TGO_VERSION
		);

		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_style( 'wp-color-picker' );

		wp_enqueue_script(
			'tgo-admin',
			TGO_ASSETS . 'js/admin.js',
			[ 'jquery', 'wp-color-picker' ],
			TGO_VERSION,
			true
		);

		wp_localize_script( 'tgo-admin', 'tgoData', [
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'tgo_nonce' ),
			'i18n'    => [
				'copied'     => __( 'Copied!', 'tgo' ),
				'addColor'   => __( 'Add Color', 'tgo' ),
				'confirmDel' => __( 'Delete this color?', 'tgo' ),
			],
		] );
	}

	// ── Pages ──────────────────────────────────────────────────────────────

	public function page_main() {
		$settings = TGO_Settings::get();
		include TGO_DIR . 'templates/page-colors.php';
	}

	public function page_typography() {
		$settings = TGO_Settings::get();
		include TGO_DIR . 'templates/page-typography.php';
	}

	public function page_spacing() {
		$settings = TGO_Settings::get();
		include TGO_DIR . 'templates/page-spacing.php';
	}

	public function page_shadows() {
		$settings = TGO_Settings::get();
		include TGO_DIR . 'templates/page-shadows.php';
	}

	public function page_output() {
		$settings = TGO_Settings::get();
		include TGO_DIR . 'templates/page-output.php';
	}

	public function page_disguise() {
		$settings = TGO_Settings::get();
		include TGO_DIR . 'templates/page-disguise.php';
	}

	// ── Save / Reset / Import ──────────────────────────────────────────────

	public function handle_save() {
		check_admin_referer( 'tgo_save' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'tgo' ) );
		}

		$current  = TGO_Settings::get();
		$section  = isset( $_POST['tgo_section'] ) ? sanitize_key( $_POST['tgo_section'] ) : '';
		$new_data = $current;

		switch ( $section ) {

			case 'colors':
				$colors    = [];
				$ids       = $_POST['color_id']    ?? [];
				$labels    = $_POST['color_label']  ?? [];
				$values    = $_POST['color_value']  ?? [];
				$count     = count( $ids );
				for ( $i = 0; $i < $count; $i++ ) {
					$id = sanitize_key( $ids[ $i ] ?? '' );
					if ( $id === '' ) {
						continue;
					}
					$colors[] = [
						'id'    => $id,
						'label' => sanitize_text_field( $labels[ $i ] ?? $id ),
						'value' => sanitize_hex_color( $values[ $i ] ?? '#000000' ) ?: '#000000',
					];
				}
				$new_data['colors'] = $colors;
				break;

			case 'typography':
				$t = $_POST['typography'] ?? [];
				$new_data['typography'] = [
					'font_primary'   => sanitize_text_field( $t['font_primary']   ?? '' ),
					'font_secondary' => sanitize_text_field( $t['font_secondary']  ?? '' ),
					'font_mono'      => sanitize_text_field( $t['font_mono']       ?? '' ),
					'base_size'      => absint( $t['base_size']      ?? 16 ),
					'scale_ratio'    => floatval( $t['scale_ratio']   ?? 1.25 ),
					'line_height'    => floatval( $t['line_height']   ?? 1.6 ),
					'letter_spacing' => floatval( $t['letter_spacing'] ?? 0 ),
					'sizes'          => array_map( 'floatval', (array) ( $t['sizes'] ?? [] ) ),
				];
				break;

			case 'spacing':
				$s    = $_POST['spacing'] ?? [];
				$scale = [];
				$keys  = $s['keys']   ?? [];
				$vals  = $s['values'] ?? [];
				for ( $i = 0; $i < count( $keys ); $i++ ) {
					$k = sanitize_key( $keys[ $i ] ?? '' );
					if ( $k !== '' ) {
						$scale[ $k ] = sanitize_text_field( $vals[ $i ] ?? '0' );
					}
				}
				$new_data['spacing'] = [
					'base'  => absint( $s['base'] ?? 4 ),
					'scale' => $scale,
				];

				// Border Radius
				$r     = $_POST['border_radius'] ?? [];
				$radii = [];
				$rkeys = $r['keys']   ?? [];
				$rvals = $r['values'] ?? [];
				for ( $i = 0; $i < count( $rkeys ); $i++ ) {
					$k = sanitize_key( $rkeys[ $i ] ?? '' );
					if ( $k !== '' ) {
						$radii[ $k ] = sanitize_text_field( $rvals[ $i ] ?? '0' );
					}
				}
				$new_data['border_radius'] = $radii;
				break;

			case 'shadows':
				$sh    = $_POST['shadows'] ?? [];
				$sdata = [];
				$skeys = $sh['keys']   ?? [];
				$svals = $sh['values'] ?? [];
				for ( $i = 0; $i < count( $skeys ); $i++ ) {
					$k = sanitize_key( $skeys[ $i ] ?? '' );
					if ( $k !== '' ) {
						$sdata[ $k ] = sanitize_text_field( $svals[ $i ] ?? '' );
					}
				}
				$new_data['shadows'] = $sdata;
				break;

			case 'output':
				$o = $_POST['output'] ?? [];
				$new_data['output'] = [
					'enabled'  => ! empty( $o['enabled'] ),
					'selector' => sanitize_text_field( $o['selector'] ?? ':root' ),
					'priority' => absint( $o['priority'] ?? 20 ),
					'minify'   => ! empty( $o['minify'] ),
				];
				$bp    = $_POST['breakpoints'] ?? [];
				$bpout = [];
				foreach ( $bp as $k => $v ) {
					$bpout[ sanitize_key( $k ) ] = absint( $v );
				}
				$new_data['breakpoints'] = $bpout;
				break;

			case 'disguise':
				$d = $_POST['disguise'] ?? [];
				$new_data['disguise'] = [
					'enabled'               => ! empty( $d['enabled'] ),
					'fake_theme_name'       => sanitize_text_field( $d['fake_theme_name']   ?? '' ),
					'fake_theme_slug'       => sanitize_title( $d['fake_theme_slug']        ?? '' ),
					'fake_theme_uri'        => esc_url_raw( $d['fake_theme_uri']            ?? '' ),
					'fake_version'          => sanitize_text_field( $d['fake_version']      ?? '' ),
					'fake_author'           => sanitize_text_field( $d['fake_author']       ?? '' ),
					'fake_author_uri'       => esc_url_raw( $d['fake_author_uri']           ?? '' ),
					'fake_description'      => sanitize_textarea_field( $d['fake_description'] ?? '' ),
					'fake_license'          => sanitize_text_field( $d['fake_license']      ?? '' ),
					'fake_generator'        => sanitize_text_field( $d['fake_generator']    ?? '' ),
					'rewrite_paths'         => ! empty( $d['rewrite_paths'] ),
					'mask_wp_version'       => ! empty( $d['mask_wp_version'] ),
					'hide_rest_theme_route' => ! empty( $d['hide_rest_theme_route'] ),
					'remove_x_powered_by'   => ! empty( $d['remove_x_powered_by'] ),
					'custom_x_powered_by'   => sanitize_text_field( $d['custom_x_powered_by'] ?? '' ),
					'strip_extra_leaks'     => ! empty( $d['strip_extra_leaks'] ),
				];
				break;
		}

		TGO_Settings::save( $new_data );

		$redirect = isset( $_POST['_wp_http_referer'] )
			? wp_unslash( $_POST['_wp_http_referer'] )
			: admin_url( 'admin.php?page=tgo-settings' );

		wp_safe_redirect( add_query_arg( 'tgo_saved', '1', $redirect ) );
		exit;
	}

	public function handle_reset() {
		check_admin_referer( 'tgo_reset' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'tgo' ) );
		}
		TGO_Settings::save( TGO_Settings::defaults() );
		wp_safe_redirect( add_query_arg( 'tgo_reset', '1', admin_url( 'admin.php?page=tgo-settings' ) ) );
		exit;
	}

	public function handle_import() {
		check_admin_referer( 'tgo_import' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'tgo' ) );
		}

		$json    = wp_unslash( $_POST['tgo_import_json'] ?? '' );
		$decoded = json_decode( $json, true );

		if ( ! is_array( $decoded ) ) {
			wp_safe_redirect( add_query_arg( 'tgo_import_error', '1', admin_url( 'admin.php?page=tgo-output' ) ) );
			exit;
		}

		TGO_Settings::save( $decoded );
		wp_safe_redirect( add_query_arg( 'tgo_saved', '1', admin_url( 'admin.php?page=tgo-output' ) ) );
		exit;
	}

	// ── AJAX ──────────────────────────────────────────────────────────────

	public function ajax_preview_css() {
		check_ajax_referer( 'tgo_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Forbidden' );
		}
		$generator = new TGO_Generator();
		wp_send_json_success( [ 'css' => $generator->generate() ] );
	}

	public function ajax_export_json() {
		check_ajax_referer( 'tgo_nonce', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Forbidden' );
		}
		$generator = new TGO_Generator();
		wp_send_json_success( [ 'json' => $generator->export_json() ] );
	}

	// ── Admin Notices ──────────────────────────────────────────────────────

	public function admin_notices() {
		if ( isset( $_GET['tgo_saved'] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>' .
				esc_html__( 'Theme settings saved successfully.', 'tgo' ) .
				'</p></div>';
		}
		if ( isset( $_GET['tgo_reset'] ) ) {
			echo '<div class="notice notice-info is-dismissible"><p>' .
				esc_html__( 'Theme settings have been reset to defaults.', 'tgo' ) .
				'</p></div>';
		}
		if ( isset( $_GET['tgo_import_error'] ) ) {
			echo '<div class="notice notice-error is-dismissible"><p>' .
				esc_html__( 'Import failed: invalid JSON.', 'tgo' ) .
				'</p></div>';
		}
	}
}
