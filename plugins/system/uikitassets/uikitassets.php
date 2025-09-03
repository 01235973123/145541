<?php

/**
 * @package Uikit Assets for Extra Add-Ons
 * @author WarpTheme http://www.warptheme.com
 * @copyright Copyright (c) 2015 - 2024 WarpTheme
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or later
 */

defined('_JEXEC') or die();
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Plugin\CMSPlugin;

class PlgSystemUikitassets extends CMSPlugin
{
	/**
	 * Is autoload language.
	 *
	 * @var		boolean		$autoloadLanguage
	 * @since	1.0.0
	 */
	protected $autoloadLanguage = true;

	/**
	 * Joomla! app instance.
	 *
	 * @var		CMSApplication		$app	The CMS application instance.
	 * @since	1.0.0
	 */
	protected $app;

	function onBeforeRender()
	{
		
		$doc = Factory::getDocument();
		$app = Factory::getApplication();
		$input = $app->input;
		$option = $input->get('option', '', 'STRING');

		$lang = Factory::getLanguage();
		$dir = $lang->get('rtl');

		$url = Uri::root(true) . '/media/plg_system_uikitassets';
		
		
		if ($this->app->isClient('administrator')) {
			return;
		}

		if ($this->params->get('uikit_assets', 0)) {
			if (JVERSION < 4 ) {
				if ($this->params->get('uikit_assets_globally', 0)) {
					$doc->addScript($url . '/js/uikit.min.js');
					if ($this->params->get('uikit_icon')) {
						$doc->addScript($url . '/js/uikit-icons.min.js');
					}
					$doc->addStylesheet($url . '/css/uikit'. ($dir == 0 ? '' : '-rtl') .'.min.css');
				} elseif ($option == 'com_sppagebuilder') {
					$doc->addScript($url . '/js/uikit.min.js');
					if ($this->params->get('uikit_icon')) {
						$doc->addScript($url . '/js/uikit-icons.min.js');
					}
					$doc->addStylesheet($url . '/css/uikit'. ($dir == 0 ? '' : '-rtl') .'.min.css');
				}
			} else {
				$wa  = $this->app->getDocument()->getWebAssetManager();
				if ($this->params->get('uikit_assets_globally', 0)) {
					$wa->registerAndUseScript('plg_system_uikitassets', 'plg_system_uikitassets/uikit.min.js', [], []);
					if ($this->params->get('uikit_icon')) {
						$wa->registerAndUseScript('plg_system_uikitassets_icon', 'plg_system_uikitassets/uikit-icons.min.js', [], []);
					}
					if ($dir == 0) {
						$wa->registerAndUseStyle('plg_system_uikitassets', 'plg_system_uikitassets/uikit.min.css');
					} else {
						$wa->registerAndUseStyle('plg_system_uikitassets', 'plg_system_uikitassets/uikit-rtl.min.css');
					}
				} elseif ($option == 'com_sppagebuilder') {
					$wa->registerAndUseScript('plg_system_uikitassets', 'plg_system_uikitassets/uikit.min.js', [], []);
					if ($this->params->get('uikit_icon')) {
						$wa->registerAndUseScript('plg_system_uikitassets_icon', 'plg_system_uikitassets/uikit-icons.min.js', [], []);
					}
					$wa->registerAndUseStyle('plg_system_uikitassets', 'plg_system_uikitassets/uikit' . ($dir == 0 ? '' : '-rtl').'.min.css');
				}
			}
		}
	}
}
