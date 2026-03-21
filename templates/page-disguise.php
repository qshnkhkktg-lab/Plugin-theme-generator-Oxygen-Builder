<?php
defined( 'ABSPATH' ) || exit;
$d           = $settings['disguise'];
$real_theme  = wp_get_theme();
$real_name   = $real_theme->get( 'Name' );
$real_slug   = get_stylesheet();
$real_ver    = $real_theme->get( 'Version' );
$real_author = $real_theme->get( 'Author' );
?>
<div class="wrap tgo-wrap">
	<h1><?php esc_html_e( 'Theme Identity', 'tgo' ); ?></h1>

	<div class="tgo-card tgo-notice-card" style="border-left:4px solid #f59e0b; background:#fffbeb;">
		<h3 style="margin-top:0; color:#92400e;"><?php esc_html_e( 'How it works', 'tgo' ); ?></h3>
		<p><?php esc_html_e( 'Theme scanner tools (WPScan, WhatIsMyWordPressTheme, BuiltWith, etc.) detect your theme by reading several signals from your site. This module intercepts all of them and replaces them with the fake identity you configure here.', 'tgo' ); ?></p>
		<ul style="margin-left:1.5em; list-style:disc;">
			<li><?php esc_html_e( 'style.css header (served as a virtual file for the fake theme slug)', 'tgo' ); ?></li>
			<li><?php esc_html_e( 'HTML source paths: /wp-content/themes/real-slug/ → /wp-content/themes/fake-slug/', 'tgo' ); ?></li>
			<li><?php esc_html_e( '<body> CSS classes: theme-real-slug → theme-fake-slug', 'tgo' ); ?></li>
			<li><?php esc_html_e( 'WordPress <meta name="generator"> tag', 'tgo' ); ?></li>
			<li><?php esc_html_e( 'REST API /wp-json/wp/v2/themes response', 'tgo' ); ?></li>
			<li><?php esc_html_e( 'HTTP headers (X-Powered-By)', 'tgo' ); ?></li>
			<li><?php esc_html_e( 'Asset version query strings (?ver=)', 'tgo' ); ?></li>
		</ul>
		<p style="margin-bottom:0;">
			<strong><?php esc_html_e( 'Current real theme:', 'tgo' ); ?></strong>
			<code><?php echo esc_html( $real_name ); ?></code>
			(slug: <code><?php echo esc_html( $real_slug ); ?></code>,
			v<code><?php echo esc_html( $real_ver ); ?></code>,
			<?php echo esc_html( $real_author ); ?>)
		</p>
	</div>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'tgo_save' ); ?>
		<input type="hidden" name="action"      value="tgo_save">
		<input type="hidden" name="tgo_section" value="disguise">
		<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( wp_unslash( $_SERVER['REQUEST_URI'] ) ); ?>">

		<!-- ── Master toggle ──────────────────────────────────────────────── -->
		<div class="tgo-card">
			<h2><?php esc_html_e( 'Enable Theme Identity Disguise', 'tgo' ); ?></h2>
			<label class="tgo-toggle-label">
				<input type="checkbox" name="disguise[enabled]" value="1"
					id="tgo-disguise-toggle"
					<?php checked( $d['enabled'] ); ?>>
				<span><?php esc_html_e( 'Activate disguise – replace all theme identity signals with the fake theme below', 'tgo' ); ?></span>
			</label>
		</div>

		<!-- ── Fake Theme Identity ────────────────────────────────────────── -->
		<div class="tgo-card tgo-disguise-section">
			<h2><?php esc_html_e( 'Fake Theme Identity', 'tgo' ); ?></h2>
			<p class="description"><?php esc_html_e( 'These values will replace all scanner-visible theme data. You can impersonate any public or custom theme.', 'tgo' ); ?></p>

			<table class="form-table tgo-form-table">
				<tr>
					<th><label for="d_name"><?php esc_html_e( 'Theme Name', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="d_name" name="disguise[fake_theme_name]"
							value="<?php echo esc_attr( $d['fake_theme_name'] ); ?>"
							class="regular-text" placeholder="Twenty Twenty-Four">
						<p class="description"><?php esc_html_e( 'Appears in style.css header and REST API.', 'tgo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="d_slug"><?php esc_html_e( 'Theme Slug', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="d_slug" name="disguise[fake_theme_slug]"
							value="<?php echo esc_attr( $d['fake_theme_slug'] ); ?>"
							class="regular-text" placeholder="twentytwentyfour">
						<p class="description"><?php esc_html_e( 'Used in path rewriting and style.css. Use lowercase-with-dashes.', 'tgo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="d_uri"><?php esc_html_e( 'Theme URI', 'tgo' ); ?></label></th>
					<td>
						<input type="url" id="d_uri" name="disguise[fake_theme_uri]"
							value="<?php echo esc_attr( $d['fake_theme_uri'] ); ?>"
							class="large-text" placeholder="https://wordpress.org/themes/twentytwentyfour/">
					</td>
				</tr>
				<tr>
					<th><label for="d_version"><?php esc_html_e( 'Version', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="d_version" name="disguise[fake_version]"
							value="<?php echo esc_attr( $d['fake_version'] ); ?>"
							class="small-text" placeholder="1.3">
					</td>
				</tr>
				<tr>
					<th><label for="d_author"><?php esc_html_e( 'Author', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="d_author" name="disguise[fake_author]"
							value="<?php echo esc_attr( $d['fake_author'] ); ?>"
							class="regular-text" placeholder="the WordPress team">
					</td>
				</tr>
				<tr>
					<th><label for="d_author_uri"><?php esc_html_e( 'Author URI', 'tgo' ); ?></label></th>
					<td>
						<input type="url" id="d_author_uri" name="disguise[fake_author_uri]"
							value="<?php echo esc_attr( $d['fake_author_uri'] ); ?>"
							class="large-text" placeholder="https://wordpress.org">
					</td>
				</tr>
				<tr>
					<th><label for="d_desc"><?php esc_html_e( 'Description', 'tgo' ); ?></label></th>
					<td>
						<textarea id="d_desc" name="disguise[fake_description]"
							rows="3" class="large-text"><?php echo esc_textarea( $d['fake_description'] ); ?></textarea>
					</td>
				</tr>
				<tr>
					<th><label for="d_license"><?php esc_html_e( 'License', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="d_license" name="disguise[fake_license]"
							value="<?php echo esc_attr( $d['fake_license'] ); ?>"
							class="regular-text" placeholder="GPL-2.0+">
					</td>
				</tr>
			</table>

			<!-- Quick presets -->
			<div class="tgo-presets">
				<strong><?php esc_html_e( 'Quick Presets:', 'tgo' ); ?></strong>
				<?php
				$presets = [
					[ 'label' => 'Twenty Twenty-Four',  'slug' => 'twentytwentyfour',  'version' => '1.3',   'author' => 'the WordPress team', 'uri' => 'https://wordpress.org/themes/twentytwentyfour/' ],
					[ 'label' => 'Twenty Twenty-Three', 'slug' => 'twentytwentythree', 'version' => '1.4',   'author' => 'the WordPress team', 'uri' => 'https://wordpress.org/themes/twentytwentythree/' ],
					[ 'label' => 'Astra',               'slug' => 'astra',             'version' => '4.6.4', 'author' => 'Brainstorm Force',   'uri' => 'https://wpastra.com/' ],
					[ 'label' => 'GeneratePress',       'slug' => 'generatepress',     'version' => '3.4.0', 'author' => 'Tom Usborne',        'uri' => 'https://generatepress.com' ],
					[ 'label' => 'OceanWP',             'slug' => 'oceanwp',           'version' => '3.5.4', 'author' => 'OceanWP',            'uri' => 'https://oceanwp.org' ],
					[ 'label' => 'Custom',              'slug' => '',                  'version' => '1.0.0', 'author' => '',                   'uri' => '' ],
				];
				foreach ( $presets as $p ) :
				?>
					<button type="button" class="button button-small tgo-preset"
						data-name="<?php echo esc_attr( $p['label'] ); ?>"
						data-slug="<?php echo esc_attr( $p['slug'] ); ?>"
						data-version="<?php echo esc_attr( $p['version'] ); ?>"
						data-author="<?php echo esc_attr( $p['author'] ); ?>"
						data-uri="<?php echo esc_attr( $p['uri'] ); ?>">
						<?php echo esc_html( $p['label'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- ── Generator Tag ──────────────────────────────────────────────── -->
		<div class="tgo-card tgo-disguise-section">
			<h2><?php esc_html_e( 'Generator Meta Tag', 'tgo' ); ?></h2>
			<table class="form-table tgo-form-table">
				<tr>
					<th><label for="d_gen"><?php esc_html_e( 'Custom Generator Content', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="d_gen" name="disguise[fake_generator]"
							value="<?php echo esc_attr( $d['fake_generator'] ); ?>"
							class="regular-text" placeholder="WordPress 6.4.3">
						<p class="description">
							<?php esc_html_e( 'Replaces the WordPress generator tag. Leave empty to remove it completely (more private).', 'tgo' ); ?>
							<br>
							<strong><?php esc_html_e( 'Examples:', 'tgo' ); ?></strong>
							<code>WordPress 6.4.3</code> &bull;
							<code>Joomla! 4.3</code> &bull;
							<code>Drupal 10</code> &bull;
							<em><?php esc_html_e( '(empty = removed)', 'tgo' ); ?></em>
						</p>
					</td>
				</tr>
			</table>
		</div>

		<!-- ── Path & Source Rewriting ────────────────────────────────────── -->
		<div class="tgo-card tgo-disguise-section">
			<h2><?php esc_html_e( 'HTML Source Rewriting', 'tgo' ); ?></h2>
			<table class="form-table tgo-form-table">
				<tr>
					<th><?php esc_html_e( 'Rewrite Theme Paths', 'tgo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="disguise[rewrite_paths]" value="1"
								<?php checked( $d['rewrite_paths'] ); ?>>
							<?php esc_html_e( 'Replace /wp-content/themes/real-slug/ with /wp-content/themes/fake-slug/ in HTML output', 'tgo' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'Also renames theme-* CSS body classes.', 'tgo' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Mask Asset Versions', 'tgo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="disguise[mask_wp_version]" value="1"
								<?php checked( $d['mask_wp_version'] ); ?>>
							<?php esc_html_e( 'Remove ?ver=X.X.X query string from scripts/styles (hides WordPress version)', 'tgo' ); ?>
						</label>
					</td>
				</tr>
			</table>
		</div>

		<!-- ── REST API ───────────────────────────────────────────────────── -->
		<div class="tgo-card tgo-disguise-section">
			<h2><?php esc_html_e( 'REST API', 'tgo' ); ?></h2>
			<table class="form-table tgo-form-table">
				<tr>
					<th><?php esc_html_e( 'Spoof Theme Endpoint', 'tgo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="disguise[hide_rest_theme_route]" value="1"
								<?php checked( $d['hide_rest_theme_route'] ); ?>>
							<?php esc_html_e( 'Remove /wp/v2/themes from the REST API index (reduces discoverability)', 'tgo' ); ?>
						</label>
						<p class="description"><?php
							/* translators: URL example */
							esc_html_e( 'The fake theme data is always returned on direct calls to /wp-json/wp/v2/themes.', 'tgo' );
						?></p>
					</td>
				</tr>
			</table>
		</div>

		<!-- ── HTTP Headers ───────────────────────────────────────────────── -->
		<div class="tgo-card tgo-disguise-section">
			<h2><?php esc_html_e( 'HTTP Headers', 'tgo' ); ?></h2>
			<table class="form-table tgo-form-table">
				<tr>
					<th><?php esc_html_e( 'Remove X-Powered-By', 'tgo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="disguise[remove_x_powered_by]" value="1"
								<?php checked( $d['remove_x_powered_by'] ); ?>>
							<?php esc_html_e( 'Remove the X-Powered-By header (PHP/version disclosure)', 'tgo' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th><label for="d_xpb"><?php esc_html_e( 'Custom X-Powered-By', 'tgo' ); ?></label></th>
					<td>
						<input type="text" id="d_xpb" name="disguise[custom_x_powered_by]"
							value="<?php echo esc_attr( $d['custom_x_powered_by'] ); ?>"
							class="regular-text" placeholder="e.g. ASP.NET">
						<p class="description"><?php esc_html_e( 'Set a fake X-Powered-By value. Leave empty to just remove it.', 'tgo' ); ?></p>
					</td>
				</tr>
			</table>
		</div>

		<!-- ── Extra Leak Removal ─────────────────────────────────────────── -->
		<div class="tgo-card tgo-disguise-section">
			<h2><?php esc_html_e( 'Extra Disclosure Removal', 'tgo' ); ?></h2>
			<table class="form-table tgo-form-table">
				<tr>
					<th><?php esc_html_e( 'Remove Leak Tags', 'tgo' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="disguise[strip_extra_leaks]" value="1"
								<?php checked( $d['strip_extra_leaks'] ); ?>>
							<?php esc_html_e( 'Remove oEmbed, RSD, WLW Manifest, XML-RPC, feed link tags and wp-embed script from &lt;head&gt;', 'tgo' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'These tags reveal the site is WordPress. Removing them reduces fingerprinting surface.', 'tgo' ); ?></p>
					</td>
				</tr>
			</table>
		</div>

		<div class="tgo-actions">
			<?php submit_button( __( 'Save Identity Settings', 'tgo' ), 'primary', 'submit', false ); ?>
		</div>
	</form>

	<!-- ── Scan Simulator ─────────────────────────────────────────────────── -->
	<div class="tgo-card">
		<h2><?php esc_html_e( 'Scan Simulator', 'tgo' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Preview what an external scanner would find on your site.', 'tgo' ); ?></p>

		<table class="widefat striped tgo-scan-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Signal', 'tgo' ); ?></th>
					<th><?php esc_html_e( 'Real Value', 'tgo' ); ?></th>
					<th><?php esc_html_e( 'What Scanners See', 'tgo' ); ?></th>
					<th><?php esc_html_e( 'Status', 'tgo' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php
				$active  = ! empty( $d['enabled'] );
				$fake    = $d['fake_theme_name'] ?: '(not set)';
				$fakeslug= $d['fake_theme_slug'] ?: '(not set)';
				$rows = [
					[
						'signal' => __( 'style.css → Theme Name', 'tgo' ),
						'real'   => esc_html( $real_name ),
						'fake'   => esc_html( $fake ),
						'active' => $active && $d['fake_theme_name'] !== '',
					],
					[
						'signal' => __( 'HTML path /wp-content/themes/{slug}/', 'tgo' ),
						'real'   => '<code>' . esc_html( $real_slug ) . '</code>',
						'fake'   => '<code>' . esc_html( $fakeslug ) . '</code>',
						'active' => $active && ! empty( $d['rewrite_paths'] ),
					],
					[
						'signal' => __( 'body class: theme-{slug}', 'tgo' ),
						'real'   => '<code>theme-' . esc_html( $real_slug ) . '</code>',
						'fake'   => '<code>theme-' . esc_html( $fakeslug ) . '</code>',
						'active' => $active,
					],
					[
						'signal' => __( '&lt;meta name="generator"&gt;', 'tgo' ),
						'real'   => 'WordPress ' . get_bloginfo( 'version' ),
						'fake'   => $d['fake_generator'] !== '' ? esc_html( $d['fake_generator'] ) : '<em>' . esc_html__( 'removed', 'tgo' ) . '</em>',
						'active' => $active,
					],
					[
						'signal' => __( 'REST API /wp/v2/themes', 'tgo' ),
						'real'   => esc_html( $real_slug ),
						'fake'   => esc_html( $fakeslug ),
						'active' => $active,
					],
					[
						'signal' => __( '?ver= asset version', 'tgo' ),
						'real'   => get_bloginfo( 'version' ),
						'fake'   => '<em>' . esc_html__( 'removed', 'tgo' ) . '</em>',
						'active' => $active && ! empty( $d['mask_wp_version'] ),
					],
					[
						'signal' => __( 'X-Powered-By header', 'tgo' ),
						'real'   => 'PHP/' . PHP_VERSION,
						'fake'   => $d['custom_x_powered_by'] ?: '<em>' . esc_html__( 'removed', 'tgo' ) . '</em>',
						'active' => $active && ! empty( $d['remove_x_powered_by'] ),
					],
				];
				foreach ( $rows as $row ) :
				?>
					<tr>
						<td><?php echo esc_html( $row['signal'] ); ?></td>
						<td><?php echo $row['real']; // phpcs:ignore ?></td>
						<td><?php echo $row['fake']; // phpcs:ignore ?></td>
						<td>
							<?php if ( $row['active'] ) : ?>
								<span class="tgo-badge tgo-badge-ok"><?php esc_html_e( 'Protected', 'tgo' ); ?></span>
							<?php else : ?>
								<span class="tgo-badge tgo-badge-off"><?php esc_html_e( 'Exposed', 'tgo' ); ?></span>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
