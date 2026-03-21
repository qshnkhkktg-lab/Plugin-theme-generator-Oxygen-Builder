<?php
defined( 'ABSPATH' ) || exit;

/**
 * Theme Identity / Disguise module.
 *
 * Makes the site appear to scanners (WPScan, WhatIsMyWordPressTheme, etc.)
 * as any theme the user wants, by intercepting every signal they rely on.
 *
 * Signals handled:
 *  1. style.css Theme header (virtual file response)
 *  2. WordPress generator <meta> tag
 *  3. wp_head theme class hints
 *  4. body_class() theme slug
 *  5. HTML source: wp-content/themes/{real-slug}/ path rewriting
 *  6. REST API /wp-json/wp/v2/themes endpoint
 *  7. HTTP X-Powered-By / X-Generator headers
 *  8. readme.txt / license.txt requests for the fake theme
 *  9. WordPress version masking (optional)
 * 10. Emoji / oEmbed / XML-RPC / feeds disclosure (optional)
 */
class TGO_Disguise {

	/** @var array */
	private $cfg;

	public function __construct() {
		$settings  = TGO_Settings::get();
		$this->cfg = $settings['disguise'] ?? [];

		if ( empty( $this->cfg['enabled'] ) ) {
			return;
		}

		// ── Output-layer hooks ──────────────────────────────────────────────
		add_filter( 'body_class',                    [ $this, 'filter_body_class' ], 99 );
		add_filter( 'stylesheet',                    [ $this, 'spoof_stylesheet' ], 99 );
		add_filter( 'template',                      [ $this, 'spoof_template' ],   99 );
		add_filter( 'stylesheet_directory',          [ $this, 'spoof_stylesheet_dir' ], 99 );
		add_filter( 'template_directory',            [ $this, 'spoof_template_dir' ],   99 );
		add_filter( 'stylesheet_directory_uri',      [ $this, 'spoof_stylesheet_uri' ], 99 );
		add_filter( 'template_directory_uri',        [ $this, 'spoof_template_uri' ],   99 );

		// Generator meta + version
		remove_action( 'wp_head', 'wp_generator' );
		if ( ! empty( $this->cfg['fake_generator'] ) ) {
			add_action( 'wp_head', [ $this, 'fake_generator_tag' ], 1 );
		}

		// HTML source path rewrite (output buffer)
		add_action( 'template_redirect', [ $this, 'start_output_buffer' ] );

		// REST API – hide real theme, expose fake one
		add_filter( 'rest_prepare_theme', [ $this, 'filter_rest_theme' ], 99, 3 );
		add_filter( 'rest_index',         [ $this, 'filter_rest_index' ], 99 );

		// HTTP headers
		add_action( 'send_headers', [ $this, 'send_spoof_headers' ] );

		// Virtual style.css / readme.txt for fake theme
		add_action( 'init', [ $this, 'intercept_virtual_files' ], 1 );

		// Optional: remove wp-embed, xmlrpc, feed generator tags
		if ( ! empty( $this->cfg['strip_extra_leaks'] ) ) {
			$this->strip_extra_leaks();
		}
	}

	// ── 1. body_class ────────────────────────────────────────────────────────

	public function filter_body_class( $classes ) {
		$real_slug = get_stylesheet();
		$fake_slug = $this->fake_slug();

		$filtered = [];
		foreach ( $classes as $class ) {
			// Replace real theme slug in class names (e.g. theme-hello-elementor)
			$filtered[] = str_replace( $real_slug, $fake_slug, $class );
		}
		return $filtered;
	}

	// ── 2-3. Stylesheet / Template filters (affect WP internals) ───────────

	public function spoof_stylesheet( $s )        { return $this->fake_slug(); }
	public function spoof_template( $t )           { return $this->fake_slug(); }

	public function spoof_stylesheet_dir( $dir ) {
		return str_replace( get_stylesheet(), $this->fake_slug(), $dir );
	}
	public function spoof_template_dir( $dir ) {
		return str_replace( get_template(), $this->fake_slug(), $dir );
	}
	public function spoof_stylesheet_uri( $uri ) {
		return str_replace( get_stylesheet(), $this->fake_slug(), $uri );
	}
	public function spoof_template_uri( $uri ) {
		return str_replace( get_template(), $this->fake_slug(), $uri );
	}

	// ── 4. Generator tag ────────────────────────────────────────────────────

	public function fake_generator_tag() {
		$gen = $this->cfg['fake_generator'] ?? '';
		if ( $gen === '' ) {
			return;
		}
		// Allow full custom string or just output a blank/fake one
		echo '<meta name="generator" content="' . esc_attr( $gen ) . '">' . "\n";
	}

	// ── 5. HTML output buffer – rewrite paths ───────────────────────────────

	public function start_output_buffer() {
		if ( is_admin() ) {
			return;
		}
		ob_start( [ $this, 'rewrite_html_paths' ] );
	}

	public function rewrite_html_paths( $html ) {
		if ( empty( $html ) ) {
			return $html;
		}

		$real_stylesheet = get_stylesheet();   // original before our filter
		$real_template   = get_template();
		$fake_slug       = $this->cfg['fake_theme_slug'] ?? 'custom-theme';

		// Rewrite /wp-content/themes/real-slug/ → /wp-content/themes/fake-slug/
		$content_url = content_url();
		$patterns = [
			$content_url . '/themes/' . $real_stylesheet . '/',
			$content_url . '/themes/' . $real_template . '/',
			// Also relative paths
			'/wp-content/themes/' . $real_stylesheet . '/',
			'/wp-content/themes/' . $real_template . '/',
		];
		$replacements = [
			$content_url . '/themes/' . $fake_slug . '/',
			$content_url . '/themes/' . $fake_slug . '/',
			'/wp-content/themes/' . $fake_slug . '/',
			'/wp-content/themes/' . $fake_slug . '/',
		];

		$html = str_replace( $patterns, $replacements, $html );

		// Rewrite theme class in <html> or <body>: e.g. class="... theme-helloelementor ..."
		$real_no_dash = str_replace( '-', '', $real_stylesheet );
		$fake_no_dash = str_replace( '-', '', $fake_slug );
		$html = str_replace(
			[ 'theme-' . $real_stylesheet, 'theme-' . $real_no_dash ],
			[ 'theme-' . $fake_slug,       'theme-' . $fake_no_dash ],
			$html
		);

		// Remove WordPress version from asset URLs (?ver=X.X.X on core files)
		if ( ! empty( $this->cfg['mask_wp_version'] ) ) {
			$html = preg_replace( '/(\?|&)ver=[\d.]+/', '', $html );
		}

		return $html;
	}

	// ── 6. REST API ─────────────────────────────────────────────────────────

	public function filter_rest_theme( $response, $theme, $request ) {
		$data = $response->get_data();

		$data['stylesheet'] = $this->fake_slug();
		$data['template']   = $this->fake_slug();

		if ( ! empty( $this->cfg['fake_theme_name'] ) ) {
			$data['name'] = [ 'raw' => $this->cfg['fake_theme_name'], 'rendered' => $this->cfg['fake_theme_name'] ];
		}
		if ( ! empty( $this->cfg['fake_version'] ) ) {
			$data['version'] = $this->cfg['fake_version'];
		}
		if ( ! empty( $this->cfg['fake_author'] ) ) {
			$data['author'] = $this->cfg['fake_author'];
		}
		if ( ! empty( $this->cfg['fake_author_uri'] ) ) {
			$data['author_uri'] = $this->cfg['fake_author_uri'];
		}
		if ( ! empty( $this->cfg['fake_description'] ) ) {
			$data['description'] = [ 'raw' => $this->cfg['fake_description'], 'rendered' => $this->cfg['fake_description'] ];
		}

		$response->set_data( $data );
		return $response;
	}

	public function filter_rest_index( $response ) {
		// Remove theme route from the REST index to avoid discovery
		$data = $response->get_data();
		if ( ! empty( $this->cfg['hide_rest_theme_route'] ) && isset( $data['routes'] ) ) {
			unset( $data['routes']['/wp/v2/themes'] );
			$response->set_data( $data );
		}
		return $response;
	}

	// ── 7. HTTP Headers ─────────────────────────────────────────────────────

	public function send_spoof_headers() {
		if ( ! empty( $this->cfg['remove_x_powered_by'] ) ) {
			header_remove( 'X-Powered-By' );
		}
		if ( ! empty( $this->cfg['custom_x_powered_by'] ) ) {
			header( 'X-Powered-By: ' . sanitize_text_field( $this->cfg['custom_x_powered_by'] ) );
		}
	}

	// ── 8. Virtual style.css / readme.txt ───────────────────────────────────

	public function intercept_virtual_files() {
		$request_uri = $_SERVER['REQUEST_URI'] ?? '';
		$fake_slug   = $this->cfg['fake_theme_slug'] ?? '';

		if ( $fake_slug === '' ) {
			return;
		}

		$base    = '/wp-content/themes/' . $fake_slug . '/';
		$decoded = urldecode( strtok( $request_uri, '?' ) );

		if ( strpos( $decoded, $base . 'style.css' ) !== false ) {
			$this->serve_fake_style_css();
		}

		if ( strpos( $decoded, $base . 'readme.txt' ) !== false ) {
			$this->serve_fake_readme();
		}

		if ( strpos( $decoded, $base . 'license.txt' ) !== false ) {
			$this->serve_fake_license();
		}
	}

	private function serve_fake_style_css() {
		$name        = $this->cfg['fake_theme_name']   ?? 'Custom Theme';
		$uri         = $this->cfg['fake_theme_uri']    ?? home_url();
		$author      = $this->cfg['fake_author']       ?? '';
		$author_uri  = $this->cfg['fake_author_uri']   ?? '';
		$description = $this->cfg['fake_description']  ?? '';
		$version     = $this->cfg['fake_version']      ?? '1.0.0';
		$license     = $this->cfg['fake_license']      ?? 'GPL-2.0+';
		$text_domain = $this->cfg['fake_theme_slug']   ?? 'custom-theme';

		$css = "/*\n";
		$css .= "Theme Name: {$name}\n";
		if ( $uri )         { $css .= "Theme URI: {$uri}\n"; }
		if ( $author )      { $css .= "Author: {$author}\n"; }
		if ( $author_uri )  { $css .= "Author URI: {$author_uri}\n"; }
		if ( $description ) { $css .= "Description: {$description}\n"; }
		$css .= "Version: {$version}\n";
		$css .= "License: {$license}\n";
		$css .= "Text Domain: {$text_domain}\n";
		$css .= "*/\n";

		status_header( 200 );
		header( 'Content-Type: text/css; charset=UTF-8' );
		header( 'Cache-Control: public, max-age=86400' );
		echo $css; // phpcs:ignore
		exit;
	}

	private function serve_fake_readme() {
		$name    = $this->cfg['fake_theme_name'] ?? 'Custom Theme';
		$version = $this->cfg['fake_version']    ?? '1.0.0';

		status_header( 200 );
		header( 'Content-Type: text/plain; charset=UTF-8' );
		echo "=== {$name} ===\n\nVersion: {$version}\n\nA WordPress theme.\n"; // phpcs:ignore
		exit;
	}

	private function serve_fake_license() {
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=UTF-8' );
		echo "GNU GENERAL PUBLIC LICENSE\nVersion 2, June 1991\n"; // phpcs:ignore
		exit;
	}

	// ── 9. Extra leak removal ────────────────────────────────────────────────

	private function strip_extra_leaks() {
		// oEmbed
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		// RSD / wlw
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		// Shortlink
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		// Feed links
		remove_action( 'wp_head', 'feed_links',       2 );
		remove_action( 'wp_head', 'feed_links_extra',  3 );
		// Adjacent posts
		remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
		// Disable XML-RPC
		add_filter( 'xmlrpc_enabled', '__return_false' );
		// Disable wp-embed
		wp_deregister_script( 'wp-embed' );
	}

	// ── Helpers ──────────────────────────────────────────────────────────────

	private function fake_slug() {
		return sanitize_title( $this->cfg['fake_theme_slug'] ?? get_stylesheet() );
	}
}
