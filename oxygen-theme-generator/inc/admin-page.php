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
	<div class="wrap">
		<h1>Oxygen Zero Impact Theme Generator</h1>
		<p>Genera un tema WordPress minimalista per Oxygen Builder.</p>

		<form method="post" action="" enctype="multipart/form-data">
			<?php wp_nonce_field( 'otg_generate_theme', 'otg_nonce' ); ?>
			<input type="hidden" name="otg_action" value="generate">
			<table class="form-table">
				<tr>
					<th scope="row"><label for="theme_name">Nome del Tema</label></th>
					<td><input name="theme_name" type="text" id="theme_name" value="Oxygen Zero Theme" class="regular-text" required></td>
				</tr>
				<tr>
					<th scope="row"><label for="theme_uri">URI del Tema</label></th>
					<td><input name="theme_uri" type="url" id="theme_uri" value="https://example.com" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="author">Autore</label></th>
					<td><input name="author" type="text" id="author" value="Your Name" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="author_uri">URI Autore</label></th>
					<td><input name="author_uri" type="url" id="author_uri" value="https://example.com" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="description">Descrizione</label></th>
					<td><textarea name="description" id="description" rows="3" class="large-text">Un tema a impatto zero per Oxygen Builder.</textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="version">Versione</label></th>
					<td><input name="version" type="text" id="version" value="1.0.0" class="small-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="screenshot">Screenshot (Immagine per Detector)</label></th>
					<td>
						<input name="screenshot" type="file" id="screenshot" accept="image/*">
						<p class="description">Carica l'immagine che i detector di temi visualizzeranno (Consigliato 1200x900px).</p>
					</td>
				</tr>
			</table>
			<?php submit_button( 'Genera e Scarica Tema' ); ?>
		</form>
	</div>
	<?php
}
