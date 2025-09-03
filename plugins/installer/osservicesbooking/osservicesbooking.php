<?php
/**
 * @package            Joomla
 * @subpackage         OS Services Booking
 * @author             Tuan Pham Ngoc
 * @copyright          Copyright (C) 2014 - 2024 Ossolution Team
 * @license            GNU/GPL, see LICENSE.php
 */

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;

class plgInstallerOsservicesbooking extends CMSPlugin
{
	public function onInstallerBeforePackageDownload(&$url, &$headers)
	{
		$uri		= Uri::getInstance($url);
		$host       = $uri->getHost();
		$validHosts = array('joomdonation.com','www.joomdonation.com');
		if (!in_array($host, $validHosts))
		{
			return true;
		}
		$documentId = $uri->getVar('document_id');
		if ($documentId != 131)
		{
			return true;
		}
		// Get Download ID and append it to the URL
		require_once JPATH_ROOT . '/administrator/components/com_osservicesbooking/helpers/helper.php';
		$config = OSBHelper::loadConfig();
		// Append the Download ID to the download URL
		if (!empty($config['download_id']))
		{
			$uri->setVar('download_id', $config['download_id']);
			$url = $uri->toString();
			// Append domain to URL for logging
			$siteUri = JUri::getInstance();
			$uri->setVar('domain', $siteUri->getHost());
			$uri->setVar('php_version', PHP_VERSION);
            $uri->setVar('joomla_version', JVERSION);
			$uri->setVar('version', OSBHelper::getInstalledVersion());
			$url = $uri->toString();
		}
		return true;
	}
}
?>