<?php
/**
 * Plugin Name:       UseAgentic Chat Widgets
 * Description:       Add your UseAgentic AI chat assistant widget to your WordPress site using your Assistant ID. No theme edits required.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            UseAgentic
 * Author URI:        https://www.useagentic.online
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       useagentic-chat-widgets
 */

if (!defined('ABSPATH')) {
	exit;
}

define('USEAGENTIC_OPTION_KEY', 'useagentic_assistant_id');
define('USEAGENTIC_SCRIPT_URL', 'https://www.useagentic.online/button.js');

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
	$settings_url  = admin_url('options-general.php?page=useagentic');
	$settings_link = '<a href="' . esc_url($settings_url) . '">' . esc_html__('Settings', 'useagentic-chat-widgets') . '</a>';
	array_unshift($links, $settings_link);
	return $links;
});

add_action('admin_menu', function () {
	add_options_page(
		__('UseAgentic Settings', 'useagentic-chat-widgets'),
		__('UseAgentic', 'useagentic-chat-widgets'),
		'manage_options',
		'useagentic',
		'useagentic_render_settings_page'
	);
});

add_action('admin_init', function () {
	register_setting(
		'useagentic_settings_group',
		USEAGENTIC_OPTION_KEY,
		[
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		]
	);
});

function useagentic_render_settings_page() {
	if (!current_user_can('manage_options')) {
		return;
	}

	$assistant_id = get_option(USEAGENTIC_OPTION_KEY, '');
	?>
	<div class="wrap">
		<h1><?php echo esc_html__('UseAgentic Chat Widgets', 'useagentic-chat-widgets'); ?></h1>
		<p><?php echo esc_html__('Paste your Assistant ID from your UseAgentic dashboard to display the chat widget on your site.', 'useagentic-chat-widgets'); ?></p>

		<form method="post" action="options.php">
			<?php settings_fields('useagentic_settings_group'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="useagentic_assistant_id"><?php echo esc_html__('Assistant ID', 'useagentic-chat-widgets'); ?></label>
					</th>
					<td>
						<input
							type="text"
							id="useagentic_assistant_id"
							name="<?php echo esc_attr(USEAGENTIC_OPTION_KEY); ?>"
							value="<?php echo esc_attr($assistant_id); ?>"
							class="regular-text"
							placeholder="ast_5WxiqcVuNpCDX7r3bJJT1A"
						/>
						<p class="description">
							<?php echo esc_html__('Find this in your UseAgentic dashboard under Widget -> WordPress.', 'useagentic-chat-widgets'); ?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(__('Save Changes', 'useagentic-chat-widgets')); ?>
		</form>
	</div>
	<?php
}

add_action('wp_enqueue_scripts', function () {
	if (is_admin()) {
		return;
	}

	$assistant_id = trim((string) get_option(USEAGENTIC_OPTION_KEY, ''));
	if ($assistant_id === '') {
		return;
	}

	wp_enqueue_script(
		'useagentic-chat-widgets',
		USEAGENTIC_SCRIPT_URL,
		[],
		'1.0.0',
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);
});

add_action('wp_footer', function () {
	if (is_admin()) {
		return;
	}

	$assistant_id = trim((string) get_option(USEAGENTIC_OPTION_KEY, ''));
	if ($assistant_id === '') {
		return;
	}

	printf(
		'<agentic-assistant assistant-id="%s"></agentic-assistant>' . "\n",
		esc_attr($assistant_id)
	);
}, 5);