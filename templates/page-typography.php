<?php defined( 'ABSPATH' ) || exit;
$t = $settings['typography'];
?>
<div class="wrap tgo-wrap">
	<h1><?php esc_html_e( 'Theme Generator – Typography', 'tgo' ); ?></h1>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'tgo_save' ); ?>
		<input type="hidden" name="action"      value="tgo_save">
		<input type="hidden" name="tgo_section" value="typography">
		<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( wp_unslash( $_SERVER['REQUEST_URI'] ) ); ?>">

		<div class="tgo-card">
			<h2><?php esc_html_e( 'Font Families', 'tgo' ); ?></h2>

			<table class="form-table tgo-form-table">
				<tr>
					<th><label for="tgo_font_primary"><?php esc_html_e( 'Primary Font', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="tgo_font_primary" name="typography[font_primary]"
							value="<?php echo esc_attr( $t['font_primary'] ); ?>" class="large-text">
						<p class="description"><?php esc_html_e( 'CSS variable: --tgo-font-primary', 'tgo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="tgo_font_secondary"><?php esc_html_e( 'Secondary Font', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="tgo_font_secondary" name="typography[font_secondary]"
							value="<?php echo esc_attr( $t['font_secondary'] ); ?>" class="large-text">
						<p class="description"><?php esc_html_e( 'CSS variable: --tgo-font-secondary', 'tgo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="tgo_font_mono"><?php esc_html_e( 'Monospace Font', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="tgo_font_mono" name="typography[font_mono]"
							value="<?php echo esc_attr( $t['font_mono'] ); ?>" class="large-text">
						<p class="description"><?php esc_html_e( 'CSS variable: --tgo-font-mono', 'tgo' ); ?></p>
					</td>
				</tr>
			</table>
		</div>

		<div class="tgo-card">
			<h2><?php esc_html_e( 'Base Settings', 'tgo' ); ?></h2>

			<table class="form-table tgo-form-table">
				<tr>
					<th><label for="tgo_base_size"><?php esc_html_e( 'Base Font Size (px)', 'tgo' ); ?></label></th>
					<td>
						<input type="number" id="tgo_base_size" name="typography[base_size]"
							value="<?php echo esc_attr( $t['base_size'] ); ?>"
							min="10" max="30" step="1" class="small-text">
						<p class="description"><?php esc_html_e( 'CSS variable: --tgo-font-base-size', 'tgo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="tgo_line_height"><?php esc_html_e( 'Base Line Height', 'tgo' ); ?></label></th>
					<td>
						<input type="number" id="tgo_line_height" name="typography[line_height]"
							value="<?php echo esc_attr( $t['line_height'] ); ?>"
							min="1" max="3" step="0.1" class="small-text">
						<p class="description"><?php esc_html_e( 'CSS variable: --tgo-line-height', 'tgo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="tgo_letter_spacing"><?php esc_html_e( 'Letter Spacing (em)', 'tgo' ); ?></label></th>
					<td>
						<input type="number" id="tgo_letter_spacing" name="typography[letter_spacing]"
							value="<?php echo esc_attr( $t['letter_spacing'] ); ?>"
							min="-0.1" max="0.5" step="0.01" class="small-text">
						<p class="description"><?php esc_html_e( 'CSS variable: --tgo-letter-spacing', 'tgo' ); ?></p>
					</td>
				</tr>
			</table>
		</div>

		<div class="tgo-card">
			<h2><?php esc_html_e( 'Type Scale', 'tgo' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Font sizes in rem. CSS variables: --tgo-text-{key}', 'tgo' ); ?></p>

			<table class="form-table tgo-form-table">
				<?php foreach ( $t['sizes'] as $key => $rem ) : ?>
					<tr>
						<th>
							<label>
								<code>--tgo-text-<?php echo esc_html( $key ); ?></code>
							</label>
						</th>
						<td>
							<input type="number"
								name="typography[sizes][<?php echo esc_attr( $key ); ?>]"
								value="<?php echo esc_attr( $rem ); ?>"
								min="0.1" max="10" step="0.001" class="small-text">
							<span class="description">rem
								(<?php echo esc_html( round( floatval( $rem ) * intval( $t['base_size'] ), 2 ) ); ?>px)</span>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
		</div>

		<div class="tgo-actions">
			<?php submit_button( __( 'Save Typography', 'tgo' ), 'primary', 'submit', false ); ?>
		</div>
	</form>
</div>
