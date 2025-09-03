<?php
/**
 * @package Extra Addons SP Page Builder
 * @author WarpTheme https://warptheme.com
 * @copyright Copyright (c) 2023 WarpTheme
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or later
 */
// No direct access.
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Uri\Uri;

class SppagebuilderAddonUicookie extends SppagebuilderAddons {

	public function render() {
		$settings                 = $this->addon->settings;
		$position = ( isset( $settings->position ) && $settings->position ) ? $settings->position : '';
		$style = ( isset( $settings->style ) && $settings->style ) ? ' uk-notification-message-' . $settings->style : '';
		$content = ( isset( $settings->message ) && $settings->message ) ? $settings->message : '';
		$btn = ( isset( $settings->btn ) && $settings->btn ) ? $settings->btn : '';
		$dismiss = ( isset( $settings->dismiss ) && $settings->dismiss ) ? $settings->dismiss : '';
		$output = '';

		$output .= '<div class="uk-notification uk-notification-bottom-'. $position .'">';
		$output .= '<div class="uk-notification-message'. $style .' uk-panel">';
		if ($content) {
			$output .= '<div>';
			$output .= $content;
			$output .= '</div>';
		}
		if (empty($btn)) {
			$output .= '<button type="button" class="el-accept uk-notification-close uk-close uk-icon" uk-close="" uk-toggle="target: !.uk-notification; animation: uk-animation-fade" aria-expanded="true"></button>';
		} else {
			$output .= '<p class="uk-margin"><button type="button" class="el-accept uk-button uk-button-'. $btn .' uk-width-1-1" uk-toggle="target: !.uk-notification; animation: uk-animation-fade">'. $dismiss .'</button></p>';
		}
		
		$output .= '</div>';
		$output .= '</div>';
		return $output;
	}

	public function scripts() {
		return array(
			Uri::base( true ) . '/media/plg_system_uikitassets/js/js.cookie.min.js',
		);
	}

	/**
	 * Generate the CSS string for the frontend page.
	 *
	 * @return 	string 	The CSS string for the page.
	 * @since 	1.0.0
	 */
	public function css()
	{
		$settings = $this->addon->settings;
		$addon_id = '#sppb-addon-' . $this->addon->id;
		$css = '';
		$css .= $addon_id . '.tm-cookie-banner {';
		$css .= 'z-index: 1040;';
		$css .= '}';
		return $css;
	}

	/**
	 * Attach inline JavaScript.
	 *
	 * @return 	void
	 * @since 	1.0.0
	 */
	public function js() {
		$settings  = $this->addon->settings;
		$addon_id    = '#sppb-addon-' . $this->addon->id;
		$expires          = ( isset( $settings->expires ) && $settings->expires ) ? $settings->expires : '7';
		$js    = '
		jQuery(function($){
			if (Cookies.get(\'' . $addon_id . '_cookieAllowed\') == \'true\') {
				var el = \'' . $addon_id . '\';
				$(el).hide();
			}
			function cookieNotification () {
				var elAccept = $(\'' . $addon_id . ' .el-accept\');
				$(elAccept).on(\'click\', function () {
					Cookies.set(\'' . $addon_id . '_cookieAllowed\', true, { expires: ' . $expires . ' });
				});
			}
			cookieNotification();
		})';
		$js   .= "\n";
		return $js;
	}
	
	public static function getTemplate()
	{
		$output = '
		<#
		let positions  = data.position ? data.position : "";
		let style  = data.style ? " uk-notification-message-"+data.style : "";
		let btn  = data.btn ? data.btn : "";
		let message = ( data.message ) ? data.message : "";
		let dismiss = ( data.dismiss ) ? data.dismiss : "";
		#>
		<div class="uk-notification uk-notification-bottom-{{ positions }}">
		<div class="uk-notification-message{{ style }} uk-panel" role="alert">
			<div>{{{ message }}}</div>
			<# if (_.isEmpty(btn)) {#>
				<button type="button" class="el-accept uk-notification-close uk-close uk-icon" uk-close="" uk-toggle="target: !.uk-notification; animation: uk-animation-fade"></button>
			<# } else { #>
				<p class="uk-margin"><button type="button" class="el-accept uk-button uk-button-{{{ btn }}} uk-width-1-1" uk-toggle="target: !.uk-notification; animation: uk-animation-fade">{{{ dismiss }}}</button></p>
			<# } #>
		</div>
		</div>';

		return $output;
	}
}
