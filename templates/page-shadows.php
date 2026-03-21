<?php defined( 'ABSPATH' ) || exit;
$shadows = $settings['shadows'];
?>
<div class="wrap tgo-wrap">
	<h1><?php esc_html_e( 'Theme Generator – Shadows', 'tgo' ); ?></h1>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'tgo_save' ); ?>
		<input type="hidden" name="action"      value="tgo_save">
		<input type="hidden" name="tgo_section" value="shadows">
		<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( wp_unslash( $_SERVER['REQUEST_URI'] ) ); ?>">

		<div class="tgo-card">
			<h2><?php esc_html_e( 'Box Shadow Scale', 'tgo' ); ?></h2>
			<p class="description"><?php esc_html_e( 'CSS variables: --tgo-shadow-{key}', 'tgo' ); ?></p>

			<table class="form-table tgo-form-table tgo-kv-table tgo-shadows-table">
				<thead>
					<tr>
						<th style="width:60px"><?php esc_html_e( 'Key', 'tgo' ); ?></th>
						<th><?php esc_html_e( 'Value (CSS box-shadow)', 'tgo' ); ?></th>
						<th style="width:100px"><?php esc_html_e( 'Preview', 'tgo' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $shadows as $key => $val ) : ?>
						<tr>
							<td><input type="text" name="shadows[keys][]" value="<?php echo esc_attr( $key ); ?>" class="small-text"></td>
							<td>
								<input type="text" name="shadows[values][]"
									value="<?php echo esc_attr( $val ); ?>"
									class="large-text tgo-shadow-input">
							</td>
							<td>
								<div class="tgo-shadow-preview"
									style="box-shadow:<?php echo esc_attr( $val ); ?>"></div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="tgo-actions">
			<?php submit_button( __( 'Save Shadows', 'tgo' ), 'primary', 'submit', false ); ?>
		</div>
	</form>
</div>
