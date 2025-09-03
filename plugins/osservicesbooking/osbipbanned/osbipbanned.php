<?php
/**
 * @version        1.10.0
 * @package        Joomla
 * @subpackage     OS Services Booking
 * @author         Ossolution
 * @copyright      Copyright (C) 2013 - 2024 Ossolution Team
 * @license        GNU/GPL, see LICENSE.php
 */

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die('Restricted access');
use Joomla\CMS\Plugin\CMSPlugin;

jimport('joomla.plugin.plugin');

class plgOsservicesbookingOsbipbanned extends CMSPlugin
{

	public function __construct(& $subject, $config)
	{
		parent::__construct($subject, $config);
	}
    /**
     * Method is called by the view
     *
     * @param    object        The article object.  Note $article->text is also available
     * @param    object        The article params
     * @param    int           The 'page' number
     */
    function onBeforeBookingFormGenerator()
    {
		global $mainframe;
        error_reporting(E_ERROR | E_PARSE | E_COMPILE_ERROR | E_CORE_ERROR | E_USER_ERROR);
        $mainframe					= JFactory::getApplication();
		$ip_addresses				= $this->params->get('ip_addresses','');
		if($ip_addresses != "")
		{
			$ip_addresses_array		= explode("\r\n", $ip_addresses);
			$user_ip_address		= self::get_client_ip();
			if(in_array($user_ip_address, $ip_addresses_array))
			{
				return false;
			}
			return true;
		}
		else
		{
			return true;
		}
    }

	public static function get_client_ip() 
	{
		$ipaddress = '';
		if (isset($_SERVER['HTTP_CLIENT_IP']))
			$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
		else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
		else if(isset($_SERVER['HTTP_X_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
		else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
		else if(isset($_SERVER['HTTP_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_FORWARDED'];
		else if(isset($_SERVER['REMOTE_ADDR']))
			$ipaddress = $_SERVER['REMOTE_ADDR'];
		else
			$ipaddress = '';
		return $ipaddress;
	}
}
