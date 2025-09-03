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
		'type' => 'general',
		'addon_name' => 'uicookie',
		'title' => Text::_('Cookie Banner'),
		'desc' => Text::_('Show a banner to inform your visitors of cookies used by your website.'),
		'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"> <circle fill="none" stroke="#000000" stroke-width="1.0006" stroke-miterlimit="10" cx="12.438" cy="6.42" r="1.974"/> <circle fill="none" stroke="#000000" stroke-width="1.0006" stroke-miterlimit="10" cx="12.249" cy="13.189" r="1.505"/> <circle cx="6.702" cy="11.592" r="1.128"/> <path fill="none" stroke="#000000" stroke-width="1.0006" stroke-linejoin="round" stroke-miterlimit="10" d="M9.991,1.117  c-0.26,0-0.516,0.017-0.77,0.039c-0.1,1.935-1.687,3.478-3.647,3.478c-0.25,0-0.49-0.033-0.725-0.081  C5.247,5.139,5.48,5.846,5.48,6.608c0,2.025-1.642,3.667-3.667,3.667c-0.205,0-0.402-0.028-0.597-0.06  c0.163,4.711,4.023,8.483,8.775,8.483c4.855,0,8.791-3.936,8.791-8.791S14.847,1.117,9.991,1.117z"/> </svg>',
		'category' => 'WarpTheme',
		'settings' => [
			'general' => [
				'title' => Text::_('Cookie Notification'),
				'fields' => [
					'message' => [
						'type' => 'editor',
						'title' => Text::_('Content'),
						'std' => 'By using this website, you agree to the use of cookies as described in our Privacy Policy.',
					],
					'position' => [
						'type' => 'select',
						'title' => Text::_('Position'),
						'values' => [
							'left' => Text::_('Bottom Left'),
							'center' => Text::_('Bottom Center'),
							'right' => Text::_('Bottom Right')
						],
						'std' => 'left',
					],
	
					'style' => [
						'type' => 'select',
						'title' => Text::_('Style'),
						'values' => [
							'' => Text::_('Default'),
							'primary' => Text::_('Primary'),
							'warning' => Text::_('Warning'),
							'danger' => Text::_('Danger')
						],
						'std' => '',
					],
					'btn' => [
						'type' => 'select',
						'title' => Text::_('Consent Button Style'),
						'values' => [
							'' => Text::_('Close Icon'),
							'default' => Text::_('Button Default'),
							'primary' => Text::_('Button Primary'),
							'secondary' => Text::_('Button Secondary'),
							'text' => Text::_('Button Text')
						],
						'std' => 'default',
					],
	
					'dismiss' => [
						'type' => 'text',
						'title' => Text::_('Dismiss'),
						'std' => 'Got it',
						'depends' => [['btn', '!=', '']]
					],
				],
				'expires' => [
					'type' => 'text',
					'title' => Text::_('Expires'),
					'desc' => Text::_('Create a cookie that expires 7 days from now, you can change the value to suites your need.'),
					'std' => '7',
					'depends' => [['btn', '!=', '']]
				],
			],
		],
	],
);
