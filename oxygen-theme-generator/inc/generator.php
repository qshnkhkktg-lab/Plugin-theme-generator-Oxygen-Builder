<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_init', 'otg_handle_generation' );

/**
 * Handles the theme generation and download.
 */
function otg_handle_generation() {
	if ( ! isset( $_POST['otg_action'] ) || $_POST['otg_action'] !== 'generate' ) {
		return;
	}

	if ( ! isset( $_POST['otg_nonce'] ) || ! wp_verify_nonce( $_POST['otg_nonce'], 'otg_generate_theme' ) ) {
		wp_die( 'Nonce verification failed.' );
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Unauthorized access.' );
	}

	$theme_name = sanitize_text_field( $_POST['theme_name'] );
	$theme_slug = sanitize_title( $theme_name );
	if ( empty( $theme_slug ) ) {
		$theme_slug = 'oxygen-zero-theme';
	}

	$theme_uri   = esc_url_raw( $_POST['theme_uri'] );
	$author      = sanitize_text_field( $_POST['author'] );
	$author_uri  = esc_url_raw( $_POST['author_uri'] );
	$description = sanitize_textarea_field( $_POST['description'] );
	$version     = sanitize_text_field( $_POST['version'] );

	$style_css = "/*
Theme Name: $theme_name
Theme URI: $theme_uri
Author: $author
Author URI: $author_uri
Description: $description
Version: $version
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: $theme_slug
*/";

	$index_php = "<?php
// Silence is golden. This theme is designed for Oxygen Builder.
";

	$functions_php = "<?php
// Empty functions.php for zero impact.
";

	$tmp_base = get_temp_dir();
	$unique_id = uniqid('otg-');
	$tmp_dir = $tmp_base . $unique_id . '/';

	if ( ! mkdir( $tmp_dir ) ) {
		wp_die( 'Could not create temporary directory.' );
	}

	$theme_dir = $tmp_dir . $theme_slug . '/';
	if ( ! mkdir( $theme_dir ) ) {
		wp_die( 'Could not create theme directory.' );
	}

	file_put_contents( $theme_dir . 'style.css', $style_css );
	file_put_contents( $theme_dir . 'index.php', $index_php );
	file_put_contents( $theme_dir . 'functions.php', $functions_php );

	// Handle screenshot
	if ( ! empty( $_FILES['screenshot']['tmp_name'] ) && is_uploaded_file( $_FILES['screenshot']['tmp_name'] ) ) {
		$file_ext = pathinfo( $_FILES['screenshot']['name'], PATHINFO_EXTENSION );
		// Limit extensions to image types
		$allowed_exts = array( 'png', 'jpg', 'jpeg', 'gif', 'webp' );
		if ( in_array( strtolower( $file_ext ), $allowed_exts ) ) {
			$target_file = $theme_dir . 'screenshot.' . $file_ext;
			move_uploaded_file( $_FILES['screenshot']['tmp_name'], $target_file );
		}
	}

	$zip_file = $tmp_base . $theme_slug . '-' . $unique_id . '.zip';
	$zip = new ZipArchive();

	if ( $zip->open( $zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE ) === TRUE ) {
		$files = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $theme_dir ),
			RecursiveIteratorIterator::LEAVES_ONLY
		);

		$theme_dir_real = realpath( $theme_dir );
		$theme_dir_len  = strlen( $theme_dir_real );

		foreach ( $files as $name => $file ) {
			if ( ! $file->isDir() ) {
				$filePath = $file->getRealPath();
				// Use the theme slug as the root folder inside the zip
				$relativePath = $theme_slug . '/' . ltrim( substr( $filePath, $theme_dir_len ), '/\\' );
				$zip->addFile( $filePath, $relativePath );
			}
		}
		$zip->close();
	}

	if ( file_exists( $zip_file ) ) {
		// Clear output buffer to avoid corrupted zip
		if ( ob_get_level() ) {
			ob_end_clean();
		}

		header( 'Content-Type: application/zip' );
		header( 'Content-Disposition: attachment; filename="' . $theme_slug . '.zip"' );
		header( 'Content-Length: ' . filesize( $zip_file ) );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );
		readfile( $zip_file );

		// Clean up
		unlink( $zip_file );
		otg_recursive_rmdir( $tmp_dir );
		exit;
	} else {
		otg_recursive_rmdir( $tmp_dir );
		wp_die( 'Failed to generate ZIP file.' );
	}
}

/**
 * Recursively deletes a directory.
 */
function otg_recursive_rmdir( $dir ) {
	if ( is_dir( $dir ) ) {
		$objects = scandir( $dir );
		foreach ( $objects as $object ) {
			if ( $object != "." && $object != ".." ) {
				if ( is_dir( $dir . "/" . $object ) && ! is_link( $dir . "/" . $object ) ) {
					otg_recursive_rmdir( $dir . "/" . $object );
				} else {
					unlink( $dir . "/" . $object );
				}
			}
		}
		rmdir( $dir );
	}
}
