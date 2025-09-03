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

class SppagebuilderAddonUinotification extends SppagebuilderAddons {

	public function render() {
		$settings                 = $this->addon->settings;
		$notification_positions = ( isset( $settings->notification_positions ) && $settings->notification_positions ) ? $settings->notification_positions : '';
		$style = ( isset( $settings->notification_styles ) && $settings->notification_styles ) ? ' uk-notification-message-' . $settings->notification_styles : '';
		$content = ( isset( $settings->notification_content ) && $settings->notification_content ) ? $settings->notification_content : '';
		$btn_style = ( isset( $settings->btn_style ) && $settings->btn_style ) ? $settings->btn_style : 'default';
		$button_title = ( isset( $settings->button_title ) && $settings->button_title ) ? $settings->button_title : '';

		$close_btn = ( isset( $settings->close_btn ) && $settings->close_btn ) ? 1 : 0;
		
		list($title_link, $link_target) = AddonHelper::parseLink($settings, 'title_link', ['title_link' => 'link', 'new_tab' => 'link_target']);

		$output = '';

		$output .= '<div class="uk-notification uk-notification-'. $notification_positions .'">';
		$output .= '<div class="uk-notification-message'. $style .' uk-panel">';
		if ($close_btn) {
			$output .= '<button type="button" class="el-accept uk-notification-close uk-close uk-icon" uk-close="" uk-toggle="target: !.uk-notification; animation: uk-animation-fade" aria-expanded="true"></button>';
		}
		if ($content) {
			$output .= '<div>';
			$output .= $content;
			$output .= '</div>';
		}
		$output .= $button_title ? '<p class="uk-margin"><a class="uk-button uk-button-'. $btn_style .' uk-width-1-1" href="' . $title_link . '"' . $link_target . '>' . $button_title . '</a></p>' : '';
		
		$output .= '</div>';
		$output .= '</div>';
		return $output;
	}

	public function scripts() {
		$close_btn = ( isset( $this->addon->settings->close_btn ) && $this->addon->settings->close_btn ) ? 1 : 0;
		if ($close_btn) {
			return array(
				Uri::base( true ) . '/plugins/sppagebuilder/extra/assets/js/js.cookie.min.js',
			);
		}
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
		$close_btn = ( isset( $settings->close_btn ) && $settings->close_btn ) ? 1 : 0;
		$addon_id    = '#sppb-addon-' . $this->addon->id;
		$expires          = ( isset( $settings->expires ) && $settings->expires ) ? $settings->expires : '7';
		if ($close_btn) {
			$js    = '
			jQuery(function($){
				if (Cookies.get(\'' . $addon_id . '_cookieAllowed\') == \'true\') {
					var el = \'' . $addon_id . '\';
					$(el).hide();
				}
				function elNotification () {
					var elAccept = $(\'' . $addon_id . ' .el-accept\');
					$(elAccept).on(\'click\', function () {
						Cookies.set(\'' . $addon_id . '_cookieAllowed\', true, { expires: ' . $expires . ' });
					});
				}
				elNotification();
			})';
			$js   .= "\n";
			return $js;
		}
	}

	public static function getTemplate()
	{
		$output = '
		<#
		let notification_positions  = data.notification_positions ? data.notification_positions : "";
		let styles  = data.notification_styles ? " uk-notification-message-"+data.notification_styles : "";
		let btn_style  = data.btn_style ? data.btn_style : "default";
		let message = ( data.notification_content ) ? data.notification_content : "";
		let button_title = ( data.button_title ) ? data.button_title : "";
		let close_btn = ( data.close_btn ) ? 1 : "";

		/*** link ***/
		const urlObj = _.isObject(data.title_link) ? data.title_link : window.getSiteUrl(data?.title_link || "", data?.link_target || "");
		const {url, menu, page, type, new_tab, nofollow} = urlObj;
		const target = new_tab ? "_blank" : "";
		const relValue = nofollow ? "noopener noreferrer" : "";
		let newUrl = "";
		if(type === "url" || !type) newUrl = url;
		if(type === "menu") newUrl = menu;
		if(type === "page") newUrl = page ? `index.php?option=com_sppagebuilder&view=page&id=${page}` : "";
		
		let render_link = newUrl;
		let link_target = (new_tab)? " target=\'"+ target +"\'": "";
		let relfollow = (nofollow)? relValue: "";

		#>
		<div class="uk-notification uk-notification-{{ notification_positions }}">
		<div class="uk-notification-message{{ styles }} uk-panel" role="alert">
			<# if( close_btn ) { #>
				<button type="button" class="el-accept uk-notification-close uk-close uk-icon" uk-close="" uk-toggle="target: !.uk-notification; animation: uk-animation-fade"></button>
			<# } #>
			<div>{{{ message }}}</div>
			<# if( render_link ) { #>
				<p class="uk-margin">
					<a class="uk-button uk-button-{{{ btn_style }}} uk-width-1-1" href=\'{{ render_link }}\'{{{ link_target }}} rel=\'{{ relfollow }}\'>
						{{{ button_title }}}
					</a>
				</p>
			<# } #>
		</div>
		</div>';

		return $output;
	}
}
