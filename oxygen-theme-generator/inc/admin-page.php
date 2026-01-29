<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'otg_register_admin_page' );

function otg_register_admin_page() {
	add_menu_page(
		'Oxygen Theme Generator',
		'Oxygen Generator',
		'manage_options',
		'oxygen-theme-generator',
		'otg_render_admin_page',
		'dashicons-download',
		100
	);
}

function otg_render_admin_page() {
	?>
	<style>
		.otg-wrap {
			max-width: 900px;
			margin: 20px 0;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
		}
		.otg-header {
			margin-bottom: 30px;
		}
		.otg-header h1 {
			font-size: 28px;
			font-weight: 700;
			color: #1d2327;
			margin: 0 0 10px 0;
		}
		.otg-header p {
			font-size: 16px;
			color: #646970;
			margin: 0;
		}
		.otg-card {
			background: #fff;
			border: 1px solid #dcdcde;
			border-radius: 8px;
			box-shadow: 0 2px 4px rgba(0,0,0,0.05);
			padding: 30px;
		}
		.otg-form-group {
			margin-bottom: 25px;
		}
		.otg-form-group:last-child {
			margin-bottom: 0;
		}
		.otg-label {
			display: block;
			font-weight: 600;
			margin-bottom: 8px;
			color: #1d2327;
		}
		.otg-input {
			width: 100%;
			padding: 10px 12px;
			border: 1px solid #8c8f94;
			border-radius: 4px;
			font-size: 14px;
			transition: border-color 0.2s;
		}
		.otg-input:focus {
			border-color: #2271b1;
			box-shadow: 0 0 0 1px #2271b1;
			outline: none;
		}
		.otg-textarea {
			min-height: 100px;
			resize: vertical;
		}
		.otg-description {
			font-size: 13px;
			font-style: italic;
			color: #646970;
			margin-top: 5px;
		}
		.otg-submit-wrap {
			margin-top: 30px;
			padding-top: 20px;
			border-top: 1px solid #dcdcde;
		}
		.otg-button {
			background: #2271b1;
			color: #fff;
			border: none;
			padding: 12px 30px;
			border-radius: 4px;
			font-size: 15px;
			font-weight: 600;
			cursor: pointer;
			transition: background 0.2s;
		}
		.otg-button:hover {
			background: #135e96;
		}
		.otg-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 20px;
		}
		@media (max-width: 600px) {
			.otg-grid {
				grid-template-columns: 1fr;
			}
		}
	</style>

	<div class="wrap">
		<div class="otg-wrap">
			<div class="otg-header">
				<h1>Oxygen Zero Impact Theme Generator</h1>
				<p>Crea un tema WordPress ultra-leggero e personalizzato per il tuo progetto Oxygen Builder.</p>
			</div>

			<div class="otg-card">
				<form method="post" action="" enctype="multipart/form-data">
					<?php wp_nonce_field( 'otg_generate_theme', 'otg_nonce' ); ?>
					<input type="hidden" name="otg_action" value="generate">

					<div class="otg-grid">
						<div class="otg-form-group">
							<label class="otg-label" for="theme_name">Nome del Tema</label>
							<input name="theme_name" type="text" id="theme_name" value="Oxygen Zero Theme" class="otg-input" required>
							<p class="otg-description">Il nome che apparirà nei detector di temi.</p>
						</div>
						<div class="otg-form-group">
							<label class="otg-label" for="version">Versione</label>
							<input name="version" type="text" id="version" value="1.0.0" class="otg-input">
						</div>
					</div>

					<div class="otg-grid">
						<div class="otg-form-group">
							<label class="otg-label" for="theme_uri">URI del Tema</label>
							<input name="theme_uri" type="url" id="theme_uri" value="https://example.com" class="otg-input">
						</div>
						<div class="otg-form-group">
							<label class="otg-label" for="author">Autore</label>
							<input name="author" type="text" id="author" value="Francesco Russo" class="otg-input">
						</div>
					</div>

					<div class="otg-form-group">
						<label class="otg-label" for="author_uri">URI Autore</label>
						<input name="author_uri" type="url" id="author_uri" value="https://francescorusso.work" class="otg-input">
					</div>

					<div class="otg-form-group">
						<label class="otg-label" for="description">Descrizione del Tema</label>
						<textarea name="description" id="description" class="otg-input otg-textarea">Un tema a impatto zero per Oxygen Builder.</textarea>
					</div>

					<div class="otg-form-group">
						<label class="otg-label" for="screenshot">Screenshot (Immagine per Detector)</label>
						<input name="screenshot" type="file" id="screenshot" accept="image/*">
						<p class="otg-description">L'immagine di anteprima del tema (Consigliato 1200x900px).</p>
					</div>

					<div class="otg-submit-wrap">
						<button type="submit" class="otg-button">Genera e Scarica Tema</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<?php
}
