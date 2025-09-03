<?php
/**
 * @package Extra Add-ons SP Page Builder
 * @author WarpTheme https://warptheme.com
 * @copyright Copyright (c) 2015 - 2024 WarpTheme
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or later
 */

use Joomla\CMS\Language\Text;

//no direct accees
defined('_JEXEC') or die('Restricted access');

SpAddonsConfig::addonConfig(
	[
		'type' => 'content',
		'addon_name' => 'uinotification',
		'title' => Text::_('UI Notification'),
		'desc' => Text::_('Create toggleable notifications that fade out automatically.'),
		'icon' => '<svg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="1.1" d="M17,15.5 L3,15.5 C2.99,14.61 3.79,13.34 4.1,12.51 C4.58,11.3 4.72,10.35 5.19,7.01 C5.54,4.53 5.89,3.2 7.28,2.16 C8.13,1.56 9.37,1.5 9.81,1.5 L9.96,1.5 C9.96,1.5 11.62,1.41 12.67,2.17 C14.08,3.2 14.42,4.54 14.77,7.02 C15.26,10.35 15.4,11.31 15.87,12.52 C16.2,13.34 17.01,14.61 17,15.5 L17,15.5 Z"></path><path fill="none" stroke="#000" d="M12.39,16 C12.39,17.37 11.35,18.43 9.91,18.43 C8.48,18.43 7.42,17.37 7.42,16"></path></svg>',
		'category' => 'WarpTheme',
		'settings' => [
			'general' => [
				'fields' => [
					'notification_styles' => [
						'type' => 'select',
						'title' => Text::_('Style'),
						'desc' => Text::_('A notification can be styled by adding a status to the message to indicate a primary, success, warning or a danger status.'),
						'values' => [
							'' => Text::_('Default'),
							'primary' => Text::_('Primary'),
							'success' => Text::_('Success'),
							'warning' => Text::_('Warning'),
							'danger' => Text::_('Danger'),
						],
						'std' => 'primary',
						'inline' => true,
					],
	
					'notification_positions' => [
						'type' => 'select',
						'title' => Text::_('Position'),
						'desc' => Text::_('Select one of the following parameters to adjust the notification\'s position to different corners.'),
						'values' => [
							'top-left' => Text::_('Top Left'),
							'top-center' => Text::_('Top Center'),
							'top-right' => Text::_('Top Right'),
							'bottom-left' => Text::_('Bottom Left'),
							'bottom-center' => Text::_('Bottom Center'),
							'bottom-right' => Text::_('Bottom Right'),
						],
						'std' => 'bottom-left',
						'inline' => true,
					],
					'alignment_separator_above' => [
						'type'   => 'separator',
					],
					'notification_content' => [
						'type' => 'textarea',
						'title' => Text::_('Content'),
						'std' => 'You can turn your popup into a notification that can easily server as a banner to inform your visitors.',
					],
	
					'title_link' => array(
						'type' => 'link',
						'title' => Text::_('Link'),
					),
			
					'button_title' => [
						'type' => 'text',
						'title' => Text::_('Link Text'),
						'std' => 'Read more',
					],

					'alignment_separator_below' => [
						'type'   => 'separator',
					],

					'btn_style' => [
						'type' => 'select',
						'title' => Text::_('Button Style'),
						'values' => [
							'' => Text::_('Button Default'),
							'primary' => Text::_('Button Primary'),
							'secondary' => Text::_('Button Secondary'),
							'text' => Text::_('Button Text')
						],
						'std' => '',
						'inline' => true,
						'depends' => [['button_title', '!=', '']],
					],
					'close_btn' => array(
						'type' => 'checkbox',
						'title' => Text::_('Show close icon'),
						'values' => [
							1 => Text::_('JYES'),
							0 => Text::_('JNO'),
						],
						'std' => 0,
					),
					'expires' => [
						'type' => 'text',
						'title' => Text::_('Expires'),
						'desc' => Text::_('Create a cookie that expires 7 days from now, you can change the value to suites your need.'),
						'std' => '7',
						'placeholder' => '7',
						'depends' => [['close_btn', '=', 1]],
					],
				],
			],
		],
	],
);
