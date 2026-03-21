<?php defined( 'ABSPATH' ) || exit;
$spacing = $settings['spacing'];
$radii   = $settings['border_radius'];
?>
<div class="wrap tgo-wrap">
	<h1><?php esc_html_e( 'Theme Generator – Spacing & Border Radius', 'tgo' ); ?></h1>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'tgo_save' ); ?>
		<input type="hidden" name="action"      value="tgo_save">
		<input type="hidden" name="tgo_section" value="spacing">
		<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( wp_unslash( $_SERVER['REQUEST_URI'] ) ); ?>">

		<div class="tgo-card">
			<h2><?php esc_html_e( 'Spacing Scale', 'tgo' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Values in rem. CSS variables: --tgo-space-{key}', 'tgo' ); ?></p>

			<table class="form-table tgo-form-table tgo-kv-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Key', 'tgo' ); ?></th>
						<th><?php esc_html_e( 'Value (rem)', 'tgo' ); ?></th>
						<th><?php esc_html_e( 'CSS Variable', 'tgo' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $spacing['scale'] as $key => $val ) : ?>
						<tr>
							<td><input type="text" name="spacing[keys][]" value="<?php echo esc_attr( $key ); ?>" class="small-text"></td>
							<td><input type="text" name="spacing[values][]" value="<?php echo esc_attr( $val ); ?>" class="small-text"></td>
							<td><code>--tgo-space-<?php echo esc_html( $key ); ?></code></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="tgo-card">
			<h2><?php esc_html_e( 'Border Radius', 'tgo' ); ?></h2>
			<p class="description"><?php esc_html_e( 'CSS variables: --tgo-radius-{key}', 'tgo' ); ?></p>

			<table class="form-table tgo-form-table tgo-kv-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Key', 'tgo' ); ?></th>
						<th><?php esc_html_e( 'Value', 'tgo' ); ?></th>
						<th><?php esc_html_e( 'CSS Variable', 'tgo' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $radii as $key => $val ) : ?>
						<tr>
							<td><input type="text" name="border_radius[keys][]" value="<?php echo esc_attr( $key ); ?>" class="small-text"></td>
							<td><input type="text" name="border_radius[values][]" value="<?php echo esc_attr( $val ); ?>" class="small-text regular-text"></td>
							<td><code>--tgo-radius-<?php echo esc_html( $key ); ?></code></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="tgo-actions">
			<?php submit_button( __( 'Save Spacing & Radius', 'tgo' ), 'primary', 'submit', false ); ?>
		</div>
	</form>
</div>
