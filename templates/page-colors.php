<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wrap tgo-wrap">
	<h1><?php esc_html_e( 'Theme Generator – Colors', 'tgo' ); ?></h1>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'tgo_save' ); ?>
		<input type="hidden" name="action"      value="tgo_save">
		<input type="hidden" name="tgo_section" value="colors">
		<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( wp_unslash( $_SERVER['REQUEST_URI'] ) ); ?>">

		<div class="tgo-card">
			<h2><?php esc_html_e( 'Color Palette', 'tgo' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Define your design system colors. Each color is available as a CSS variable (e.g., --tgo-color-primary) and is injected into the Oxygen Builder palette.', 'tgo' ); ?></p>

			<div id="tgo-color-rows">
				<?php foreach ( $settings['colors'] as $index => $color ) : ?>
					<div class="tgo-color-row">
						<div class="tgo-color-preview" style="background:<?php echo esc_attr( $color['value'] ); ?>"></div>
						<div class="tgo-color-field">
							<label><?php esc_html_e( 'ID / Slug', 'tgo' ); ?></label>
							<input type="text" name="color_id[]"
								value="<?php echo esc_attr( $color['id'] ); ?>"
								placeholder="primary"
								class="regular-text tgo-color-id">
						</div>
						<div class="tgo-color-field">
							<label><?php esc_html_e( 'Label', 'tgo' ); ?></label>
							<input type="text" name="color_label[]"
								value="<?php echo esc_attr( $color['label'] ); ?>"
								placeholder="Primary"
								class="regular-text">
						</div>
						<div class="tgo-color-field">
							<label><?php esc_html_e( 'Value', 'tgo' ); ?></label>
							<input type="text" name="color_value[]"
								value="<?php echo esc_attr( $color['value'] ); ?>"
								class="tgo-color-picker"
								data-default-color="<?php echo esc_attr( $color['value'] ); ?>">
						</div>
						<div class="tgo-color-field tgo-var-display">
							<label><?php esc_html_e( 'CSS Variable', 'tgo' ); ?></label>
							<code class="tgo-var-name">--tgo-color-<?php echo esc_html( $color['id'] ); ?></code>
							<button type="button" class="button button-small tgo-copy-var"
								data-var="--tgo-color-<?php echo esc_attr( $color['id'] ); ?>">
								<?php esc_html_e( 'Copy', 'tgo' ); ?>
							</button>
						</div>
						<button type="button" class="tgo-remove-row button-link-delete"
							title="<?php esc_attr_e( 'Remove color', 'tgo' ); ?>">&#x2715;</button>
					</div>
				<?php endforeach; ?>
			</div>

			<button type="button" id="tgo-add-color" class="button">
				+ <?php esc_html_e( 'Add Color', 'tgo' ); ?>
			</button>
		</div>

		<div class="tgo-actions">
			<?php submit_button( __( 'Save Colors', 'tgo' ), 'primary', 'submit', false ); ?>
			<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=tgo_reset' ), 'tgo_reset' ) ); ?>"
				class="button tgo-reset-btn"
				onclick="return confirm('<?php esc_attr_e( 'Reset ALL settings to defaults?', 'tgo' ); ?>');">
				<?php esc_html_e( 'Reset Defaults', 'tgo' ); ?>
			</a>
		</div>
	</form>

	<div class="tgo-card tgo-preview-card">
		<h2><?php esc_html_e( 'Live CSS Preview', 'tgo' ); ?></h2>
		<button type="button" id="tgo-preview-css" class="button button-secondary">
			<?php esc_html_e( 'Refresh Preview', 'tgo' ); ?>
		</button>
		<pre id="tgo-css-output" class="tgo-css-pre"><?php
			$gen = new TGO_Generator( $settings );
			echo esc_html( $gen->generate() );
		?></pre>
		<button type="button" class="button tgo-copy-var" data-target="#tgo-css-output">
			<?php esc_html_e( 'Copy CSS', 'tgo' ); ?>
		</button>
	</div>
</div>
