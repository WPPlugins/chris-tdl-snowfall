<?php
/**
 * Plugin Name:       Chris TDL Snowfall
 * Description:       Ultra-lightweight, 60 FPS HTML5 Canvas snowfall animation effect for WordPress with customizable admin controls.
 * Version:           1.0.9
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Chris TDL
 * Author URI:        https://christdl.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       chris-tdl-snowfall
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CHRIS_TDL_SNOWFALL_VERSION', '1.0.9' );

/**
 * Add admin menu page with a custom monochrome snowflake SVG icon.
 */
function chris_tdl_snowfall_add_admin_menu() {
	$icon_svg = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxMDAgMTAwIiBmaWxsPSJub25lIiBzdHJva2U9IiNhN2FhYWQiIHN0cm9rZS13aWR0aD0iNy41IiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiPgogIDxnIHRyYW5zZm9ybT0idHJhbnNsYXRlKDUwLDUwKSI+CiAgICA8Zz48bGluZSB4MT0iMCIgeTE9IjAiIHgyPSIwIiB5Mj0iLTQwIi8+PHBhdGggZD0iTS0xMywtMjYgTDAsLTE0IEwxMywtMjYiLz48L2c+CiAgICA8ZyB0cmFuc2Zvcm09InJvdGF0ZSg2MCkiPjxsaW5lIHgxPSIwIiB5MT0iMCIgeDI9IjAiIHkyPSItNDAiLz48cGF0aCBkPSJNLTEzLC0yNiBMMCwtMTQgTDEzLC0yNiIvPjwvZz4KICAgIDxnIHRyYW5zZm9ybT0icm90YXRlKDEyMCkiPjxsaW5lIHgxPSIwIiB5MT0iMCIgeDI9IjAiIHkyPSItNDAiLz48cGF0aCBkPSJNLTEzLC0yNiBMMCwtMTQgTDEzLC0yNiIvPjwvZz4KICAgIDxnIHRyYW5zZm9ybT0icm90YXRlKDE4MCkiPjxsaW5lIHgxPSIwIiB5MT0iMCIgeDI9IjAiIHkyPSItNDAiLz48cGF0aCBkPSJNLTEzLC0yNiBMMCwtMTQgTDEzLC0yNiIvPjwvZz4KICAgIDxnIHRyYW5zZm9ybT0icm90YXRlKDI0MCkiPjxsaW5lIHgxPSIwIiB5MT0iMCIgeDI9IjAiIHkyPSItNDAiLz48cGF0aCBkPSJNLTEzLC0yNiBMMCwtMTQgTDEzLC0yNiIvPjwvZz4KICAgIDxnIHRyYW5zZm9ybT0icm90YXRlKDMwMCkiPjxsaW5lIHgxPSIwIiB5MT0iMCIgeDI9IjAiIHkyPSItNDAiLz48cGF0aCBkPSJNLTEzLC0yNiBMMCwtMTQgTDEzLC0yNiIvPjwvZz4KICA8L2c+Cjwvc3ZnPg==';

	add_menu_page(
		__( 'Snowfall', 'chris-tdl-snowfall' ),
		__( 'Snowfall', 'chris-tdl-snowfall' ),
		'manage_options',
		'chris-tdl-snowfall',
		'chris_tdl_snowfall_render_settings_page',
		$icon_svg,
		80
	);
}
add_action( 'admin_menu', 'chris_tdl_snowfall_add_admin_menu' );

/**
 * Add direct Settings link on the Plugins screen.
 *
 * @param array $links Existing plugin action links.
 * @return array
 */
function chris_tdl_snowfall_plugin_action_links( $links ) {
	$settings_url  = admin_url( 'admin.php?page=chris-tdl-snowfall' );
	$settings_link = '<a href="' . esc_url( $settings_url ) . '">' . esc_html__( 'Settings', 'chris-tdl-snowfall' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'chris_tdl_snowfall_plugin_action_links' );

/**
 * Register plugin settings.
 */
function chris_tdl_snowfall_register_settings() {
	register_setting(
		'chris_tdl_snowfall_options_group',
		'chris_tdl_snowfall_enabled',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'chris_tdl_snowfall_sanitize_checkbox',
			'default'           => '1',
		)
	);

	register_setting(
		'chris_tdl_snowfall_options_group',
		'chris_tdl_snowfall_flake_count',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'chris_tdl_snowfall_sanitize_flake_count',
			'default'           => 120,
		)
	);

	register_setting(
		'chris_tdl_snowfall_options_group',
		'chris_tdl_snowfall_speed',
		array(
			'type'              => 'number',
			'sanitize_callback' => 'chris_tdl_snowfall_sanitize_float',
			'default'           => 1.0,
		)
	);

	register_setting(
		'chris_tdl_snowfall_options_group',
		'chris_tdl_snowfall_reduced_motion',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'chris_tdl_snowfall_sanitize_checkbox',
			'default'           => '1',
		)
	);
}
add_action( 'admin_init', 'chris_tdl_snowfall_register_settings' );

/**
 * Sanitize checkbox values ('1' or '0').
 *
 * @param mixed $input Raw input value.
 * @return string
 */
function chris_tdl_snowfall_sanitize_checkbox( $input ) {
	return ( '1' === (string) $input ) ? '1' : '0';
}

/**
 * Sanitize and clamp snowflake density between 10 and 500.
 *
 * @param mixed $input Raw input value.
 * @return int
 */
function chris_tdl_snowfall_sanitize_flake_count( $input ) {
	$val = absint( $input );
	if ( $val < 10 ) {
		return 10;
	}
	if ( $val > 500 ) {
		return 500;
	}
	return $val;
}

/**
 * Sanitize and clamp fall speed multiplier between 0.1 and 5.0.
 *
 * @param mixed $input Raw input value.
 * @return float
 */
function chris_tdl_snowfall_sanitize_float( $input ) {
	$val = floatval( $input );
	if ( $val < 0.1 ) {
		return 0.1;
	}
	if ( $val > 5.0 ) {
		return 5.0;
	}
	return round( $val, 2 );
}

/**
 * Render the plugin settings page.
 */
function chris_tdl_snowfall_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$enabled        = get_option( 'chris_tdl_snowfall_enabled', '1' );
	$flake_count    = chris_tdl_snowfall_sanitize_flake_count( get_option( 'chris_tdl_snowfall_flake_count', 120 ) );
	$speed          = chris_tdl_snowfall_sanitize_float( get_option( 'chris_tdl_snowfall_speed', 1.0 ) );
	$reduced_motion = get_option( 'chris_tdl_snowfall_reduced_motion', '1' );
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Chris TDL Snowfall Settings', 'chris-tdl-snowfall' ); ?></h1>
		<p><?php echo esc_html__( 'Configure high-performance snowfall animation settings for your WordPress website.', 'chris-tdl-snowfall' ); ?></p>

		<form method="post" action="options.php">
			<?php
			settings_fields( 'chris_tdl_snowfall_options_group' );
			do_settings_sections( 'chris_tdl_snowfall_options_group' );
			?>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row">
							<label for="chris_tdl_snowfall_enabled"><?php echo esc_html__( 'Enable Snowfall', 'chris-tdl-snowfall' ); ?></label>
						</th>
						<td>
							<input type="checkbox" id="chris_tdl_snowfall_enabled" name="chris_tdl_snowfall_enabled" value="1" <?php checked( '1', $enabled ); ?> />
							<span class="description"><?php echo esc_html__( 'Display snow animation on front-end pages.', 'chris-tdl-snowfall' ); ?></span>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="chris_tdl_snowfall_flake_count"><?php echo esc_html__( 'Flake Density', 'chris-tdl-snowfall' ); ?></label>
						</th>
						<td>
							<input type="number" id="chris_tdl_snowfall_flake_count" name="chris_tdl_snowfall_flake_count" value="<?php echo esc_attr( $flake_count ); ?>" min="10" max="500" class="small-text" />
							<p class="description"><?php echo esc_html__( 'Maximum number of active snowflakes (range: 10 - 500, default: 120).', 'chris-tdl-snowfall' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="chris_tdl_snowfall_speed"><?php echo esc_html__( 'Fall Speed', 'chris-tdl-snowfall' ); ?></label>
						</th>
						<td>
							<input type="number" step="0.1" id="chris_tdl_snowfall_speed" name="chris_tdl_snowfall_speed" value="<?php echo esc_attr( $speed ); ?>" min="0.1" max="5.0" class="small-text" />
							<p class="description"><?php echo esc_html__( 'Speed multiplier for falling snow (range: 0.1 - 5.0, default: 1.0).', 'chris-tdl-snowfall' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="chris_tdl_snowfall_reduced_motion"><?php echo esc_html__( 'Respect Reduced Motion', 'chris-tdl-snowfall' ); ?></label>
						</th>
						<td>
							<input type="checkbox" id="chris_tdl_snowfall_reduced_motion" name="chris_tdl_snowfall_reduced_motion" value="1" <?php checked( '1', $reduced_motion ); ?> />
							<span class="description"><?php echo esc_html__( 'Automatically disable snow animation for visitors with OS/browser reduced-motion accessibility preferences enabled.', 'chris-tdl-snowfall' ); ?></span>
						</td>
					</tr>
				</tbody>
			</table>
			<?php submit_button( __( 'Save Changes', 'chris-tdl-snowfall' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Enqueue front-end snowfall script and pass sanitized settings.
 */
function chris_tdl_snowfall_enqueue_assets() {
	if ( '1' !== get_option( 'chris_tdl_snowfall_enabled', '1' ) ) {
		return;
	}

	wp_enqueue_script(
		'chris-tdl-snowfall-script',
		plugin_dir_url( __FILE__ ) . 'assets/js/snowfall.js',
		array(),
		CHRIS_TDL_SNOWFALL_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$flake_count    = chris_tdl_snowfall_sanitize_flake_count( get_option( 'chris_tdl_snowfall_flake_count', 120 ) );
	$speed          = chris_tdl_snowfall_sanitize_float( get_option( 'chris_tdl_snowfall_speed', 1.0 ) );
	$reduced_motion = ( '1' === get_option( 'chris_tdl_snowfall_reduced_motion', '1' ) );

	wp_localize_script(
		'chris-tdl-snowfall-script',
		'ChrisTDLSnowfallSettings',
		array(
			'maxFlakes'            => $flake_count,
			'speedFactor'          => $speed,
			'respectReducedMotion' => $reduced_motion,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'chris_tdl_snowfall_enqueue_assets' );
