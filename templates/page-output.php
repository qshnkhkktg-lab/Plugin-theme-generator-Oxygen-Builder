<?php defined( 'ABSPATH' ) || exit;
$output      = $settings['output'];
$breakpoints = $settings['breakpoints'];
$generator   = new TGO_Generator( $settings );
$css_preview = $generator->generate();
$json_export = $generator->export_json();
?>
<div class="wrap tgo-wrap">
	<h1><?php esc_html_e( 'Theme Generator – Output & Export', 'tgo' ); ?></h1>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'tgo_save' ); ?>
		<input type="hidden" name="action"      value="tgo_save">
		<input type="hidden" name="tgo_section" value="output">
		<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( wp_unslash( $_SERVER['REQUEST_URI'] ) ); ?>">

		<div class="tgo-card">
			<h2><?php esc_html_e( 'CSS Output Settings', 'tgo' ); ?></h2>

			<table class="form-table tgo-form-table">
				<tr>
					<th><?php esc_html_e( 'Enable Output', 'tgo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="output[enabled]" value="1"
								<?php checked( $output['enabled'] ); ?>>
							<?php esc_html_e( 'Output CSS variables to frontend and Oxygen Builder editor', 'tgo' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th><label for="tgo_selector"><?php esc_html_e( 'CSS Selector', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="tgo_selector" name="output[selector]"
							value="<?php echo esc_attr( $output['selector'] ); ?>" class="regular-text">
						<p class="description"><?php esc_html_e( 'Default: :root (recommended)', 'tgo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="tgo_priority"><?php esc_html_e( 'Hook Priority', 'tgo' ); ?></label></th>
					<td>
						<input type="number" id="tgo_priority" name="output[priority]"
							value="<?php echo esc_attr( $output['priority'] ); ?>"
							min="1" max="999" class="small-text">
						<p class="description"><?php esc_html_e( 'wp_head priority for the style output.', 'tgo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Minify Output', 'tgo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="output[minify]" value="1"
								<?php checked( $output['minify'] ); ?>>
							<?php esc_html_e( 'Remove whitespace from CSS output', 'tgo' ); ?>
						</label>
					</td>
				</tr>
			</table>
		</div>

		<div class="tgo-card">
			<h2><?php esc_html_e( 'Breakpoints', 'tgo' ); ?></h2>
			<p class="description"><?php esc_html_e( 'CSS variables: --tgo-breakpoint-{key} (in px)', 'tgo' ); ?></p>

			<table class="form-table tgo-form-table tgo-kv-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Key', 'tgo' ); ?></th>
						<th><?php esc_html_e( 'Value (px)', 'tgo' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $breakpoints as $key => $val ) : ?>
						<tr>
							<td><code><?php echo esc_html( $key ); ?></code>
								<input type="hidden" name="breakpoints[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $val ); ?>"></td>
							<td><input type="number" name="breakpoints[<?php echo esc_attr( $key ); ?>]"
								value="<?php echo esc_attr( $val ); ?>" class="small-text" min="0" max="3840"></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="tgo-actions">
			<?php submit_button( __( 'Save Output Settings', 'tgo' ), 'primary', 'submit', false ); ?>
		</div>
	</form>

	<!-- ── Generated CSS Preview ─────────────────────────────────────────── -->
	<div class="tgo-card tgo-preview-card">
		<h2><?php esc_html_e( 'Generated CSS', 'tgo' ); ?></h2>
		<p class="description"><?php esc_html_e( 'This is the exact CSS that is output on your site.', 'tgo' ); ?></p>
		<pre id="tgo-css-output" class="tgo-css-pre"><?php echo esc_html( $css_preview ); ?></pre>
		<button type="button" class="button tgo-copy-target" data-target="#tgo-css-output">
			<?php esc_html_e( 'Copy CSS', 'tgo' ); ?>
		</button>
	</div>

	<!-- ── Export ────────────────────────────────────────────────────────── -->
	<div class="tgo-card">
		<h2><?php esc_html_e( 'Export Settings (JSON)', 'tgo' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Download all settings as JSON to import on another site.', 'tgo' ); ?></p>
		<textarea id="tgo-export-json" class="tgo-json-area" rows="8" readonly><?php echo esc_textarea( $json_export ); ?></textarea>
		<br>
		<button type="button" class="button tgo-copy-target" data-target="#tgo-export-json">
			<?php esc_html_e( 'Copy JSON', 'tgo' ); ?>
		</button>
		<button type="button" class="button button-secondary" id="tgo-download-json">
			<?php esc_html_e( 'Download JSON', 'tgo' ); ?>
		</button>
	</div>

	<!-- ── Import ────────────────────────────────────────────────────────── -->
	<div class="tgo-card">
		<h2><?php esc_html_e( 'Import Settings (JSON)', 'tgo' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Paste a previously exported JSON to restore settings.', 'tgo' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'tgo_import' ); ?>
			<input type="hidden" name="action" value="tgo_import">
			<textarea name="tgo_import_json" class="tgo-json-area" rows="8"
				placeholder='{ "colors": [...] }'></textarea>
			<br>
			<?php submit_button( __( 'Import Settings', 'tgo' ), 'secondary', 'submit', false ); ?>
		</form>
	</div>
</div>
