/* Theme Generator for Oxygen Builder – Admin JS */
/* global jQuery, tgoData, wp */

(function ( $ ) {
	'use strict';

	// ── Color Picker ────────────────────────────────────────────────────────
	function initColorPickers() {
		$( '.tgo-color-picker' ).each( function () {
			if ( $( this ).hasClass( 'wp-color-picker-initialized' ) ) {
				return;
			}
			var $input   = $( this );
			var $row     = $input.closest( '.tgo-color-row' );
			var $preview = $row.find( '.tgo-color-preview' );

			$input.wpColorPicker( {
				change: function ( event, ui ) {
					$preview.css( 'background-color', ui.color.toString() );
					updateVarName( $row );
				},
				clear: function () {
					$preview.css( 'background-color', '' );
				},
			} );

			$input.addClass( 'wp-color-picker-initialized' );
		} );
	}

	function updateVarName( $row ) {
		var id = $row.find( '.tgo-color-id' ).val().trim().toLowerCase().replace( /[^a-z0-9-]+/g, '-' );
		$row.find( '.tgo-var-name' ).text( '--tgo-color-' + id );
		$row.find( '.tgo-copy-var' ).attr( 'data-var', '--tgo-color-' + id );
	}

	// ── Add Color Row ───────────────────────────────────────────────────────
	$( '#tgo-add-color' ).on( 'click', function () {
		var template = $( '.tgo-color-row' ).first().clone( false );

		template.find( 'input[type="text"]' ).val( '' );
		template.find( '.tgo-color-preview' ).css( 'background', '#000000' );
		template.find( '.tgo-var-name' ).text( '--tgo-color-' );
		template.find( '.wp-picker-container' ).replaceWith(
			'<input type="text" name="color_value[]" value="#000000" class="tgo-color-picker" data-default-color="#000000">'
		);

		$( '#tgo-color-rows' ).append( template );
		initColorPickers();
	} );

	// ── Remove Color Row ────────────────────────────────────────────────────
	$( '#tgo-color-rows' ).on( 'click', '.tgo-remove-row', function () {
		if ( ! confirm( tgoData.i18n.confirmDel ) ) {
			return;
		}
		var $rows = $( '#tgo-color-rows .tgo-color-row' );
		if ( $rows.length <= 1 ) {
			alert( 'You need at least one color.' );
			return;
		}
		$( this ).closest( '.tgo-color-row' ).remove();
	} );

	// ── Update slug → var name in real time ─────────────────────────────────
	$( '#tgo-color-rows' ).on( 'input', '.tgo-color-id', function () {
		updateVarName( $( this ).closest( '.tgo-color-row' ) );
	} );

	// ── Copy to clipboard ───────────────────────────────────────────────────
	function copyText( text, $btn ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( text ).then( function () {
				flashCopied( $btn );
			} );
		} else {
			var $ta = $( '<textarea>' ).val( text ).appendTo( 'body' ).select();
			document.execCommand( 'copy' );
			$ta.remove();
			flashCopied( $btn );
		}
	}

	function flashCopied( $btn ) {
		var original = $btn.text();
		$btn.text( tgoData.i18n.copied );
		setTimeout( function () { $btn.text( original ); }, 1500 );
	}

	// Copy CSS variable name
	$( document ).on( 'click', '.tgo-copy-var', function () {
		var varName = $( this ).data( 'var' );
		if ( varName ) {
			copyText( varName, $( this ) );
		}
	} );

	// Copy pre/textarea contents
	$( document ).on( 'click', '.tgo-copy-target', function () {
		var target  = $( this ).data( 'target' );
		var content = $( target ).text() || $( target ).val() || '';
		copyText( content.trim(), $( this ) );
	} );

	// ── Download JSON ────────────────────────────────────────────────────────
	$( '#tgo-download-json' ).on( 'click', function () {
		var json     = $( '#tgo-export-json' ).val();
		var blob     = new Blob( [ json ], { type: 'application/json' } );
		var url      = URL.createObjectURL( blob );
		var $a       = $( '<a>' ).attr( { href: url, download: 'tgo-theme-settings.json' } );
		$( 'body' ).append( $a );
		$a[0].click();
		$a.remove();
		URL.revokeObjectURL( url );
	} );

	// ── Live CSS Preview ─────────────────────────────────────────────────────
	$( '#tgo-preview-css' ).on( 'click', function () {
		var $btn = $( this );
		$btn.prop( 'disabled', true ).text( '…' );

		$.post( tgoData.ajaxUrl, {
			action: 'tgo_preview_css',
			nonce:  tgoData.nonce,
		} )
		.done( function ( response ) {
			if ( response.success ) {
				$( '#tgo-css-output' ).text( response.data.css );
			}
		} )
		.always( function () {
			$btn.prop( 'disabled', false ).text( 'Refresh Preview' );
		} );
	} );

	// ── Shadow live preview ──────────────────────────────────────────────────
	$( document ).on( 'input', '.tgo-shadow-input', function () {
		$( this ).closest( 'tr' ).find( '.tgo-shadow-preview' )
			.css( 'box-shadow', $( this ).val() );
	} );

	// ── Disguise Presets ────────────────────────────────────────────────────
	$( document ).on( 'click', '.tgo-preset', function () {
		var $btn = $( this );
		$( '[name="disguise[fake_theme_name]"]' ).val( $btn.data( 'name' ) );
		$( '[name="disguise[fake_theme_slug]"]' ).val( $btn.data( 'slug' ) );
		$( '[name="disguise[fake_version]"]' ).val( $btn.data( 'version' ) );
		$( '[name="disguise[fake_author]"]' ).val( $btn.data( 'author' ) );
		$( '[name="disguise[fake_theme_uri]"]' ).val( $btn.data( 'uri' ) );
		// Visual feedback
		$btn.addClass( 'button-primary' );
		setTimeout( function () { $btn.removeClass( 'button-primary' ); }, 800 );
	} );

	// Auto-generate slug from name if slug is empty
	$( document ).on( 'input', '[name="disguise[fake_theme_name]"]', function () {
		var $slug = $( '[name="disguise[fake_theme_slug]"]' );
		if ( $slug.val() === '' ) {
			var slug = $( this ).val()
				.toLowerCase()
				.replace( /[^a-z0-9]+/g, '-' )
				.replace( /(^-|-$)/g, '' );
			$slug.val( slug );
		}
	} );

	// ── Init ─────────────────────────────────────────────────────────────────
	$( function () {
		initColorPickers();
	} );

} )( jQuery );
