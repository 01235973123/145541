<?php
/*------------------------------------------------------------------------
# helper.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2025 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/
defined('_JEXEC') or die();

use Joomla\CMS\Form\FormHelper;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Folder;
use Joomla\Filesystem\Path;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Registry\Registry;
use Joomla\CMS\Date\Date;


if (!defined('CAL_GREGORIAN')) 
{
	define('CAL_GREGORIAN', 1);
}

class OSBHelper
{
	static function getInstalledVersion()
	{
		return '4.0';
	}

	/**
	 * Display Copyright information
	 * 
	 */
	public static function displayCopyRight()
	{
		$currentYear = date('Y');
		$version = self::getInstalledVersion();
		
		$html = '<div class="copyright" style="text-align: center; margin-top: 5px; font-size: 12px; color: #666;">';
		$html .= '<strong>';
		$html .= '<a href="https://joomdonation.com/joomla-extensions/joomla-services-appointment-booking.html" target="_blank" rel="noopener noreferrer" style="text-decoration: none; color: #337ab7;">';
		$html .= 'OS Services Booking';
		$html .= '</a>';
		$html .= '</strong>';
		$html .= ' version <strong>' . htmlspecialchars($version) . '</strong> - ';
		$html .= 'Copyright &copy; ' . $currentYear . ' ';
		$html .= '<strong>';
		$html .= '<a href="https://joomdonation.com" target="_blank" rel="noopener noreferrer" style="text-decoration: none; color: #337ab7;">';
		$html .= 'Ossolution Team';
		$html .= '</a>';
		$html .= '</strong>';
		$html .= '</div>';
		
		echo $html;
	}



	public static function renderSubmenu($task = '', $view = '')
	{
		global $jinput;
		HTMLHelper::_('bootstrap.dropdown');
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$query->select('*')
			->from('#__app_sch_menus')
			->where('published = 1')
			->where('parent_id = 0')
			->order('ordering');
		$db->setQuery($query);
		$menus = $db->loadObjectList();
		$html = '';        
		$html .= '<ul id="mp-dropdown-menu" class="nav nav-tabs nav-hover osb-joomla4">';
		
		for ($i = 0; $n = count($menus), $i < $n; $i++)
		{
			$menu = $menus[$i];
			$query->clear();
			$query->select('*')
				->from('#__app_sch_menus')
				->where('published = 1')
				->where('parent_id = ' . intval($menu->id))
				->order('ordering');
			$db->setQuery($query);
			$subMenus = $db->loadObjectList();
			if (!count($subMenus))
			{
				$class = '';
				$extraClass = '';
				
				// Check for active menu based on view first, then task
				if (($view != "" && $menu->menu_view == $view) || 
					($task != "" && $menu->menu_task == $task && $menu->menu_view == ''))
				{
					$class = ' class="active"';
					$extraClass = 'active';
				}
				
				$html .= '<li' . $class . '>' ;
				
				// Generate URL prioritizing menu_view over menu_task
				$url = 'index.php?option=com_osservicesbooking';
				if (!empty($menu->menu_view)) {
					$url .= '&view=' . $menu->menu_view;
				} else if (!empty($menu->menu_task)) {
					$url .= '&task=' . $menu->menu_task;
				}
				
				$html .= '<a class="nav-link dropdown-item ' . $extraClass . '" href="' . $url . '">';
				if($menu->menu_icon != ""){
					$html .= '<i class="'.$menu->menu_icon.'"></i>&nbsp;';
				}
				$html .= '<span class="sub-menu-title">'.Text::_($menu->menu_name) . '</span></a></li>';
			}
			else
			{
				$class = ' class="dropdown"';
				for ($j = 0; $m = count($subMenus), $j < $m; $j++)
				{
					$subMenu = $subMenus[$j];
					$lName = $jinput->get('layout','','string');
					
					// Check for active submenu based on view first, then task
					if (($view != "" && $view == $subMenu->menu_view) || 
						($task != "" && $task == $subMenu->menu_task && $subMenu->menu_view == ''))
					{
						$class = ' class="dropdown active"';
						break;
					}
					else
					{
						if ($task != "" && $subMenu->menu_view == '') {
							$taskArr = explode("_", $task);
							$task1 = $taskArr[0];
							$taskArr = explode("_", $subMenu->menu_task);
							$task2 = $taskArr[0];
							$class = ' class="dropdown"';
							if ($task1 == $task2 && $task != "cpanel_list" && $task != "cpanel_optimizedatabase" && $task != "service_specialrates" && $task != "service_list")
							{
								$class = ' class="dropdown active"';
								break;
							}
						}
					}
				}
				$html .= '<li' . $class . '>';
				
				$dropdownToggle = 'data-bs-toggle="dropdown"';
				
				$html .= '<a id="drop_' . $menu->id . '" href="#" '.$dropdownToggle.' role="button" class="nav-link dropdown-toggle">' ;
				if($menu->menu_icon != ""){
					$html .= '<i class="'.$menu->menu_icon.'"></i>&nbsp;';
				}
				$html .= '<span class="sub-menu-title">'.Text::_($menu->menu_name) . '</span> <b class="caret"></b></a>';
				$html .= '<ul aria-labelledby="drop_' . $menu->id . '" role="menu" class="dropdown-menu" id="menu_' . $menu->id . '">';
				for ($j = 0; $m = count($subMenus), $j < $m; $j++)
				{
					$subMenu = $subMenus[$j];
					$layoutLink = '';
					$class = '';
					$extraClass = '';
					$lName = $jinput->get('layout','','string');
					
					// Check for active submenu item based on view first, then task
					if (($view != "" && $view == $subMenu->menu_view) || 
						($task != "" && !$subMenu->menu_layout && $task == $subMenu->menu_task && $subMenu->menu_view == '') || 
						($lName != '' && $lName == $subMenu->menu_layout))
					{
						$class = ' class="active"';
						$extraClass = 'active';
					}
					
					// Generate URL prioritizing menu_view over menu_task
					$url = 'index.php?option=com_osservicesbooking';
					if (!empty($subMenu->menu_view)) {
						$url .= '&view=' . $subMenu->menu_view;
					} else if (!empty($subMenu->menu_task)) {
						$url .= '&task=' . $subMenu->menu_task;
					}
					$url .= $layoutLink;
					
					$html .= '<li' . $class . '><a class="nav-link dropdown-item ' . $extraClass . '" href="' . $url . '" tabindex="-1">' . Text::_($subMenu->menu_name) . '</a></li>';
				}
				$html .= '</ul>';
				$html .= '</li>';
			}
		}
		$html .= '</ul></div></div>';
		
		echo $html;
	}


	public static function loadBootstrap($loadJs = true)
	{
		$document = Factory::getApplication()->getDocument();
		$configClass = self::loadConfig();
		if($configClass['load_bootstrap'])
		{
			if(self::isJoomla4() && $configClass['bootstrap_version'] > 0)
			{
				if ($loadJs)
				{
					HTMLHelper::_('jquery.framework');
					HTMLHelper::_('bootstrap.framework');
				}
				HTMLHelper::_('bootstrap.loadCss');
			}
			else
			{
				//joomla3
				if ($loadJs)
				{
					HTMLHelper::_('jquery.framework');
					//$document->addScript(JUri::root() . 'media/com_osservicesbooking/assets/css/bootstrap/js/jquery.min.js');
					//OSBHelper::addScript(Uri::root() . 'media/com_osservicesbooking/assets/css/bootstrap/js/jquery-noconflict.js');
					//OSBHelper::addScript(Uri::root() . 'media/com_osservicesbooking/assets/css/bootstrap/js/bootstrap.js');
					//HTMLHelper::_('bootstrap.framework');
				}
				//OSBHelper::addStyleSheet(Uri::root() . 'media/com_osservicesbooking/assets/css/bootstrap/css/bootstrap.css');
				//OSBHelper::addStyleSheet(Uri::root() . 'media/com_osservicesbooking/assets/css/bootstrap/css/bootstrap-responsive.css');
				//HTMLHelper::_('bootstrap.loadCss');
				
			}
		}
	}
	
	public static function loadBootstrapStylesheet(){
		$configClass = self::loadConfig();
		$document = Factory::getApplication()->getDocument();
		if(!Factory::getApplication()->isClient('administrator'))
		{
			if((int)$configClass['bootstrap_version'] == 0){
				//OSBHelper::addStyleSheet(Uri::root() . 'media/com_osservicesbooking/assets/css/bootstrap/css/bootstrap.css');
				//OSBHelper::addStyleSheet(Uri::root() . 'media/com_osservicesbooking/assets/css/bootstrap/css/bootstrap-responsive.css');
				//OSBHelper::addStyleSheet(Uri::root() . 'media/com_osservicesbooking/assets/css/bs2.css');
			}else{
				//OSBHelper::addStyleSheet(Uri::root() . 'media/com_osservicesbooking/assets/css/bs3.css');
			}
		}
	}

	public static function loadMedia($loadJs = true)
	{
	    $configClass 	= self::loadConfig();
	    $rootUrl 		= Uri::root();
		$document 		= Factory::getApplication()->getDocument();
		$wa        		= $document->getWebAssetManager();
		if($configClass['waiting_list'] && $configClass['waiting_window_type'] == 0)
		{
			require_once JPATH_ROOT .'/components/com_osservicesbooking/helpers/jquery.php';
			OSBHelperJquery::colorbox('osmodal');
			
        }
		
		HTMLHelper::_('jquery.framework');
		OSBHelper::addScript(Uri::root()."media/com_osservicesbooking/assets/js/ajax.js");
		OSBHelper::addScript(Uri::root()."media/com_osservicesbooking/assets/js/paymentmethods.js");
		OSBHelper::addScript(Uri::root()."media/com_osservicesbooking/assets/js/javascript.js");
		OSBHelper::addScript(Uri::root()."media/com_osservicesbooking/assets/js/osbjq.min.js");
		OSBHelper::addStyleSheet(Uri::root()."media/com_osservicesbooking/assets/css/style.css");
		
		if(self::isJoomla4())
		{
			OSBHelper::addStyleSheet(Uri::root()."media/com_osservicesbooking/assets/css/style4.css");
		}
		if (file_exists(JPATH_ROOT . '/media/com_osservicesbooking/assets/css/custom.css') && filesize(JPATH_ROOT . '/media/com_osservicesbooking/assets/css/custom.css') > 0)
		{
			OSBHelper::addStylesheet($rootUrl . 'media/com_osservicesbooking/assets/css/custom.css');
		}

		if ($configClass['load_bootstrap'] == 1
			&& in_array($configClass['bootstrap_version'], [4]))
		{
			$wa->useStyle('bootstrap.css');
		}

		// Load font-awesome
		if ($configClass['load_awesome'] == 1)
		{
			$wa->registerAndUseStyle('com_osservicesbooking.font-awesome', 'media/com_eventbooking/assets/css/font-awesome.min.css');
		}

		if($configClass['load_button_style'] == 1)
		{
			OSBHelper::addStylesheet($rootUrl . 'media/com_osservicesbooking/assets/css/button.css');
		}

		if ($loadJs && self::isJoomla4())
		{
			//HTMLHelper::_('bootstrap.framework');
		}
	}
	
	/**
	 * This static function is used to load Config and return the Configuration Variable
	 *
	 */
	public static function loadConfig(){
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_configuation");
		$configs = $db->loadObjectList();
		$configClass = [];
		foreach ($configs as $config) {
			$configClass[$config->config_key] = $config->config_value;
		}
		if($configClass['currency_format'] == "")
		{
			$configClass['currency_format'] = "USD";
		}
		$db->setQuery("Select currency_symbol from #__app_sch_currencies where currency_code like '".$configClass['currency_format']."'");
		$currency_symbol = $db->loadResult();
		
		$configClass['currency_symbol'] = $currency_symbol;

		/*
        if((Factory::getUser()->id > 0) && ($configClass['group_payment'] > 0)){
            $db->setQuery("Select count(user_id) from #__user_usergroup_map where user_id = '".Factory::getUser()->id."' and group_id = '".$configClass['group_payment']."'");
            $count = $db->loadResult();
            if($count > 0){
                $configClass['disable_payments'] = 0;
            }
        }
		*/
		return $configClass;
	}
	
/**
	 * Get field suffix used in sql query
	 *
	 * @return string
	 */
	public static function getFieldSuffix($activeLanguage = null)
	{
		$prefix = '';
		if (Multilanguage::isEnabled())
		{
			if (!$activeLanguage)
				$activeLanguage = Factory::getApplication()->getLanguage()->getTag();
			if ($activeLanguage != self::getDefaultLanguage())
			{
				$prefix = '_' . substr($activeLanguage, 0, 2);
			}
		}
		return $prefix;
	}
	
	
	/**
	 *
	 * static function to get all available languages except the default language
	 * @return languages object list
	 */
	public static function getAllLanguages()
	{
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$default = self::getDefaultLanguage();
		$query->select('lang_id, lang_code, title, `sef`')
			->from('#__languages')
			->where('published = 1')
			->order('ordering');
		$db->setQuery($query);
		$languages = $db->loadObjectList();
		return $languages;
	}

	/**
	 *
	 * static function to get all available languages except the default language
	 * @return languages object list
	 */
	public static function getLanguages()
	{
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$default = self::getDefaultLanguage();
		$query->select('lang_id, lang_code, title, `sef`')
			->from('#__languages')
			->where('published = 1')
			->where('lang_code != "' . $default . '"')
			->order('ordering');
		$db->setQuery($query);
		$languages = $db->loadObjectList();
		return $languages;
	}

	/**
	 * Get front-end default language
	 * @return string
	 */
	public static function getDefaultLanguage()
	{
		$params = ComponentHelper::getParams('com_languages');
		return $params->get('site', 'en-GB');
	}
	
	/**
	 * Get default language of user
	 *
	 */
	public static function getUserLanguage($user_id){
		$default_language = self::getDefaultLanguage();
		if($user_id > 0){
			$user = Factory::getUser($user_id);
			$default_language = $user->getParam('language',$default_language);
		}else{
			return $default_language;
		}
		return $default_language;
	}
	
	public static function getLanguageFieldValue($obj,$fieldname){
		global $languages;
		$lgs = self::getLanguages();
		$translatable = Multilanguage::isEnabled() && count($lgs);
		if($translatable){
			$suffix = self::getFieldSuffix();
			$returnValue = $obj->{$fieldname.$suffix};
			if($returnValue == ""){
				$returnValue = $obj->{$fieldname};
			}
		}else{
			$returnValue = $obj->{$fieldname};
		}
		return $returnValue;
	}
	
	public static function getLanguageFieldValueOrder($obj,$fieldname,$lang = ""){
		global $languages;
		$lgs = self::getLanguages();
		$translatable = Multilanguage::isEnabled() && count((array)$lgs);
		$default_language = self::getDefaultLanguage();
		if($lang == ""){
			$lang = $default_language;
		}
		if($translatable){
			//$suffix = self::getFieldSuffix();
			if($default_language != $lang){
				$langugeArr = explode("-",$lang);
				$suffix = "_".$langugeArr[0];
			}
			$returnValue = $obj->{$fieldname.$suffix};
			if($returnValue == ""){
				$returnValue = $obj->{$fieldname};
			}
		}else{
			$returnValue = $obj->{$fieldname};
		}
		return $returnValue;
	}
	
	public static function getLanguageFieldValueBackend($obj,$fieldname,$suffix){
		global $languages;
		$lgs = self::getLanguages();
		$translatable = Multilanguage::isEnabled() && count($lgs);
		if($translatable){
			$returnValue = $obj->{$fieldname.$suffix};
			if($returnValue == ""){
				$returnValue = $obj->{$fieldname};
			}
		}else{
			$returnValue = $obj->{$fieldname};
		}
		return $returnValue;
	}
	
	/**
	 * This static function is used to check to see whether we need to update the database to support multilingual or not
	 *
	 * @return boolean
	 */
	public static function isSyncronized()
	{
		$db = Factory::getContainer()->get('db');
		//#__osrs_tags
		$fields = array_keys($db->getTableColumns('#__app_sch_venues'));
		$extraLanguages = self::getLanguages();
		if (count((array)$extraLanguages))
		{
			foreach ($extraLanguages as $extraLanguage)
			{
				$prefix = $extraLanguage->sef;
				if (!in_array('address_' . $prefix, $fields))
				{
					return false;
				}
			}
		}
		
		//app_sch_emails
		$fields = array_keys($db->getTableColumns('#__app_sch_emails'));
		$extraLanguages = self::getLanguages();
		if (count($extraLanguages))
		{
			foreach ($extraLanguages as $extraLanguage)
			{
				$prefix = $extraLanguage->sef;
				if (!in_array('email_subject_' . $prefix, $fields))
				{
					return false;
				}
			}
		}
		
		//app_sch_services
		$fields = array_keys($db->getTableColumns('#__app_sch_services'));
		$extraLanguages = self::getLanguages();
		if (count((array)$extraLanguages))
		{
			foreach ($extraLanguages as $extraLanguage)
			{
				$prefix = $extraLanguage->sef;
				if (!in_array('service_name_' . $prefix, $fields))
				{
					return false;
				}
			}
		}
		
		//app_sch_categories
		$fields = array_keys($db->getTableColumns('#__app_sch_categories'));
		$extraLanguages = self::getLanguages();
		if (count($extraLanguages))
		{
			foreach ($extraLanguages as $extraLanguage)
			{
				$prefix = $extraLanguage->sef;
				if (!in_array('category_name_' . $prefix, $fields))
				{
					return false;
				}
			}
		}
		
		//app_sch_fields
		$fields = array_keys($db->getTableColumns('#__app_sch_fields'));
		$extraLanguages = self::getLanguages();
		if (count((array)$extraLanguages))
		{
			foreach ($extraLanguages as $extraLanguage)
			{
				$prefix = $extraLanguage->sef;
				if (!in_array('field_label_' . $prefix, $fields))
				{
					return false;
				}
				if (!in_array('message_' . $prefix, $fields))
				{
					return false;
				}
			}
		}
		
		return true;
	}
	
	/**
	 * Syncronize OS Services Booking database to support multilingual
	 */
	public static function setupMultilingual()
	{
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$languages = self::getLanguages();
		if (count((array)$languages))
		{
			//venue table
			$db->setQuery("SHOW COLUMNS FROM #__app_sch_venues");
			$fields = $db->loadObjectList();
			if(count($fields) > 0){
				$fieldArr = [];
				for($i=0;$i<count($fields);$i++){
					$field = $fields[$i];
					$fieldname = $field->Field;
					$fieldArr[$i] = $fieldname;
				}
			}
			foreach ($languages as $language)
			{
				#Process for #__osrs_states table
				$prefix = $language->sef;
				if (!in_array('address_' . $prefix, $fieldArr))
				{
					$fieldName = 'address_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_venues` ADD  `$fieldName` VARCHAR( 255 );";
					$db->setQuery($sql);
					$db->execute();
					
					$fieldName = 'city_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_venues` ADD  `$fieldName` VARCHAR( 50 );";
					$db->setQuery($sql);
					$db->execute();
					
					$fieldName = 'state_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_venues` ADD  `$fieldName` VARCHAR( 50 );";
					$db->setQuery($sql);
					$db->execute();
				}
			}
			
			$db->setQuery("SHOW COLUMNS FROM #__app_sch_emails");
			$fields = $db->loadObjectList();
			if(count($fields) > 0){
				$fieldArr = [];
				for($i=0;$i<count($fields);$i++){
					$field = $fields[$i];
					$fieldname = $field->Field;
					$fieldArr[$i] = $fieldname;
				}
			}
			foreach ($languages as $language)
			{
				#Process for #__osrs_states table
				$prefix = $language->sef;
				if (!in_array('email_subject_' . $prefix, $fieldArr))
				{
					$fieldName = 'email_subject_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_emails` ADD  `$fieldName` VARCHAR( 255 );";
					$db->setQuery($sql);
					$db->execute();
					
					$fieldName = 'email_content_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_emails` ADD  `$fieldName` TEXT;";
					$db->setQuery($sql);
					$db->execute();
				}
			}
			
			
			$db->setQuery("SHOW COLUMNS FROM #__app_sch_services");
			$fields = $db->loadObjectList();
			if(count($fields) > 0){
				$fieldArr = [];
				for($i=0;$i<count($fields);$i++){
					$field = $fields[$i];
					$fieldname = $field->Field;
					$fieldArr[$i] = $fieldname;
				}
			}
			foreach ($languages as $language)
			{
				#Process for #__osrs_states table
				$prefix = $language->sef;
				if (!in_array('service_name_' . $prefix, $fieldArr))
				{
					$fieldName = 'service_name_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_services` ADD  `$fieldName` VARCHAR( 255 );";
					$db->setQuery($sql);
					$db->execute();
					
					$fieldName = 'service_description_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_services` ADD  `$fieldName` TEXT;";
					$db->setQuery($sql);
					$db->execute();
				}
			}
			
			$db->setQuery("SHOW COLUMNS FROM #__app_sch_categories");
			$fields = $db->loadObjectList();
			if(count($fields) > 0){
				$fieldArr = [];
				for($i=0;$i<count($fields);$i++){
					$field = $fields[$i];
					$fieldname = $field->Field;
					$fieldArr[$i] = $fieldname;
				}
			}
			foreach ($languages as $language)
			{
				#Process for #__osrs_states table
				$prefix = $language->sef;
				if (!in_array('category_name_' . $prefix, $fieldArr))
				{
					$fieldName = 'category_name_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_categories` ADD  `$fieldName` VARCHAR( 255 );";
					$db->setQuery($sql);
					$db->execute();
					
					$fieldName = 'category_description_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_categories` ADD  `$fieldName` TEXT;";
					$db->setQuery($sql);
					$db->execute();
				}
			}
			
			
			$db->setQuery("SHOW COLUMNS FROM #__app_sch_fields");
			$fields = $db->loadObjectList();
			if(count($fields) > 0){
				$fieldArr = [];
				for($i=0;$i<count($fields);$i++){
					$field = $fields[$i];
					$fieldname = $field->Field;
					$fieldArr[$i] = $fieldname;
				}
			}
			foreach ($languages as $language)
			{
				#Process for #__osrs_states table
				$prefix = $language->sef;
				if (!in_array('field_label_' . $prefix, $fieldArr))
				{
					$fieldName = 'field_label_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_fields` ADD  `$fieldName` VARCHAR( 255 );";
					$db->setQuery($sql);
					$db->execute();
				}
				if (!in_array('message_' . $prefix, $fieldArr))
				{
					$fieldName = 'message_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_fields` ADD  `$fieldName` TEXT NULL;";
					$db->setQuery($sql);
					$db->execute();
				}
			}
			
			$db->setQuery("SHOW COLUMNS FROM #__app_sch_field_options");
			$fields = $db->loadObjectList();
			if(count($fields) > 0){
				$fieldArr = [];
				for($i=0;$i<count($fields);$i++){
					$field = $fields[$i];
					$fieldname = $field->Field;
					$fieldArr[$i] = $fieldname;
				}
			}
			foreach ($languages as $language)
			{
				#Process for #__osrs_states table
				$prefix = $language->sef;
				if (!in_array('field_option_' . $prefix, $fieldArr))
				{
					$fieldName = 'field_option_' . $prefix;
					$sql = "ALTER TABLE  `#__app_sch_field_options` ADD  `$fieldName` VARCHAR( 255 );";
					$db->setQuery($sql);
					$db->execute();
				}
			}
		}
	}
	
	public static function getCurrentDate(){
		$config = new JConfig();
		$offset = $config->offset;
		$ctoday = strtotime(Factory::getDate('now',$offset));
		return $ctoday;
	}
	
	public static function checkDate($date_type){
		$ctoday = self::getCurrentDate();
		$return = [];
		switch ($date_type){
			case "today":
				$start_time = strtotime(date("Y-m-d",$ctoday)." 00:00:01");
				$end_time   = strtotime(date("Y-m-d",$ctoday)." 23:59:59");
				$return[0]  = $start_time;
				$return[1]  = $end_time;
			break;
			case "yesterday":
				$yesterday  = $ctoday -  3600*24;
				$start_time = strtotime(date("Y-m-d",$yesterday)." 00:00:01");
				$end_time   = strtotime(date("Y-m-d",$yesterday)." 23:59:59");
				$return[0]  = $start_time;
				$return[1]  = $end_time;
			break;
			case "current_month": 
				$cmonth		= date("m",$ctoday);
				$start_time = strtotime(date("Y",$ctoday)."-".$cmonth."-01 00:00:01");
				$end_time   = $ctoday;
				$return[0]  = $start_time;
				$return[1]  = $end_time;
			break;
			case "last_month":
				$cmonth		= intval(date("m",$ctoday));
				$cyear		= date("Y",$ctoday);
				if($cmonth == 1){
					$lmonth = 12;
					$lyear  = $cyear-1;
				}else{
					$lmonth = $cmonth - 1;
					$lyear  = $cyear;
				}
				$start_time = strtotime($lyear."-".$lmonth."-01 00:00:01");
				$starttimethismonth = strtotime($cyear."-".$cmonth."-01 00:00:00");
				$end_time   = $starttimethismonth - 1;
				$return[0]  = $start_time;
				$return[1]  = $end_time;
			break;
			case "current_year":
				$cyear		= date("Y",$ctoday);
				$start_time = strtotime($cyear."-01-01 00:00:01");
				$end_time   = $ctoday;
				$return[0]  = $start_time;
				$return[1]  = $end_time;
			break;
			case "last_year":
				$cyear		= date("Y",$ctoday);
				$lyear		= $cyear - 1;
				$start_time = strtotime($lyear."-01-01 00:00:01");
				$starttimethisyear = strtotime($cyear."-01-01 00:00:00");
				$end_time   = strtotime($starttimethisyear-1);
				$return[0]  = $start_time;
				$return[1]  = $end_time;
			break;
		}
		return $return;
	}
	
	/**
	 * Init Availability calendar for Employee In Backend
	 *
	 * @param unknown_type $pid
	 * @param unknown_type $year
	 * @param unknown_type $month
	 */
	static function initCalendarInBackend($eid,$year,$month)
	{
		global $mainframe,$configClass;
		$db = Factory::getContainer()->get('db');
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);	
		include_once(JPATH_ROOT."/components/com_osservicesbooking/classes/ajax.php");
		$today						= self::getCurrentDate();
		$current_month 				= intval(date("m",$today));
		$current_year				= intval(date("Y",$today));
		$current_date				= intval(date("d",$today));
		//set up the first date
		$start_date_current_month 	= strtotime($year."-".$month."-01");
		if($configClass['start_day_in_week'] == "monday")
		{
			$start_date_in_week		= date("N",$start_date_current_month);
		}
		else
		{
			$start_date_in_week		= date("w",$start_date_current_month);	
		}
		
		$number_days_in_month		= self::cal_days_in_month(CAL_GREGORIAN,$month,$year);
		
		$monthArr = array( Text::_('OS_JANUARY'), Text::_('OS_FEBRUARY'), Text::_('OS_MARCH'), Text::_('OS_APRIL'), Text::_('OS_MAY'), Text::_('OS_JUNE'), Text::_('OS_JULY'), Text::_('OS_AUGUST'), Text::_('OS_SEPTEMBER'), Text::_('OS_OCTOBER'), Text::_('OS_NOVEMBER'), Text::_('OS_DECEMBER'));
		
		$suffix = "";
		if(!$mainframe->isClient('administrator')){
			$suffix = "_front";
		}
		?>
		<div id="cal<?php echo intval($month)?><?php echo $year?>" class="employee_calendar_backend <?php echo ($configClass['layout_type'] == '1') ? 'darklayout' : ''; ?>">
			<table  width="100%" class="apptable">
				<thead>
					<tr>
						<th width="40%" style="text-align:right;span-size:15px;">
							<a href="javascript:prevBigCal<?php echo $suffix;?>(2,'<?php echo $eid?>','<?php echo Uri::base();?>')" class="applink">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
								  <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
								</svg>
							</a>
						</th>
						<th width="20%" style="height:25px;text-align:center;">
							<?php
							echo $monthArr[$month-1];
							?>
							&nbsp;
							<?php echo $year;?>
						</th>
						<th width="40%" style="text-align:left;font-size:15px;">
							<a href="javascript:nextBigCal<?php echo $suffix;?>(2,'<?php echo $eid?>','<?php echo Uri::base();?>')" class="applink">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
								  <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
								</svg>
							</a>
						</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td width="100%" colspan="3" style="padding:3px;text-align:center;">
							<select name="ossm" class="input-small form-select ishort" id="ossm" onchange="javascript:updateMonth(this.value)">
								<?php							
								for($i=0;$i<count($monthArr);$i++)
								{
									if(intval($month) == $i + 1)
									{
										$selected = "selected";
									}
									else
									{
										$selected = "";
									}
									?>
									<option value="<?php echo $i + 1?>" <?php echo $selected?>><?php echo $monthArr[$i]?></option>
									<?php
								}
								?>
							</select>
							<select name="ossy" class="input-small form-select ishort" id="ossy" onchange="javascript:updateYear(this.value)">
								<?php
								for($i=date("Y",$today);$i<=date("Y",$today)+3;$i++){
									if(intval($year) == $i){
										$selected = "selected";
									}else{
										$selected = "";
									}
									?>
									<option value="<?php echo $i?>" <?php echo $selected?>><?php echo $i?></option>
									<?php
								}
								?>
							</select>
							<input type="button" class="goBtn btn btn-primary" value="<?php echo Text::_('OS_GO');?>" onclick="javascript:calendarMovingBigCal<?php echo $suffix;?>(2,'<?php echo $eid?>','<?php echo Uri::base();?>');">
						</td>
					</tr>
				</tbody>
			</table>
			<table width="100%" class="mainTable" id="backendCalendar">
				<thead>
					<tr>
						<?php
						if($configClass['start_day_in_week'] == "sunday")
						{
						?>
							<th width="14%">
								<span class="header_rounded">
									<?php echo Text::_('OS_SUN')?>
								</span>
							</th>
						<?php
						}			
						?>
						<th  width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_MON')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_TUE')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_WED')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_THU')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_FRI')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_SAT')?>
							</span>
						</th>
						<?php
						if($configClass['start_day_in_week'] == "monday")
						{
						?>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_SUN')?>
							</span>
						</th>
						<?php
						}
						?>
					</tr>
				</thead>
				<tr>
					<?php
					if($configClass['start_day_in_week'] == "sunday")
					{
						$start = 0;
					}
					else
					{
						$start = 1;
					}
					for($i=$start;$i<$start_date_in_week;$i++){
						//empty
						?>
						<td class='emptytd'>
						
						</td>
						<?php
					}
					$j = $start_date_in_week-1;
					
					$m = "";
					if(intval($month) < 10){
						$m = "0".$month;
					}else{
						$m = $month;
					}
					$month = $m;
					
					for($i=1;$i<=$number_days_in_month;$i++)
					{
						$j++;
						$nolink = 0;
						//check to see if today
						if($i == $current_date && $month == $current_month && $year == $current_year)
						{
							$bgcolor = "pink";
						}
						else
						{
							$bgcolor = "#F1F1F1";
						}
						
						if($i < 10)
						{
							$day = "0".$i;
						}
						else
						{
							$day = $i;
						}
						$tempdate1 = strtotime($year."-".$month."-".$day);
						$tempdate2 = strtotime($current_year."-".$current_month."-".$current_date);
						
						if($tempdate1 < $tempdate2){
							$bgcolor = "#ABAAB2";
							$nolink = 4;
						}
						
						if($i < 10)
						{
							$day = "0".$i;
						}
						else
						{
							$day = $i;
						}
						$date = $year."-".$month."-".$day;
						?>
						<td id="td_cal_<?php echo $i?>"  align="center" class="td_date" style="text-align:center;" valign="top">
							<div id="a<?php echo $i;?>" class="div-rounded">
								<?php
								self::calendarItemAjax($i,$eid,$date);
								?>
							</div>
						</td>
						<?php
						if($configClass['start_day_in_week'] == "sunday")
						{
							if($j >= 6)
							{
								$j = -1;
								echo "</tr><tr>";
							}
						}
						else
						{
							if($j >= 7)
							{
								$j = 0;
								echo "</tr><tr>";
							}
						}
					}
					?>
				</tr>
			</table>
			<input type="hidden" name="current_item_value" id="current_item_value" value="" />
		</div>
		<?php
	}
	
	/**
	 * Init Availability calendar for Employee In Backend
	 *
	 * @param unknown_type $pid
	 * @param unknown_type $year
	 * @param unknown_type $month
	 */
	static function initEmployeeCalendar($eid,$year,$month)
	{
		global $mainframe,$configClass,$jinput;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		//JHtml::_('behavior.modal','a.osmodal');
		
		OSBHelperJquery::colorbox('osmodal');
		
		$db = Factory::getContainer()->get('db');
		include_once(JPATH_ROOT."/components/com_osservicesbooking/classes/ajax.php");
		$today						= self::getCurrentDate();
		$current_month 				= intval(date("m",$today));
		$current_year				= intval(date("Y",$today));
		$current_date				= intval(date("d",$today));
		//set up the first date
		$start_date_current_month 	= strtotime($year."-".$month."-01");
		$start_date_in_week			= date("N",$start_date_current_month);
		
		$number_days_in_month		= self::cal_days_in_month(CAL_GREGORIAN,$month,$year);
		
		$monthArr = array( Text::_('OS_JANUARY'), Text::_('OS_FEBRUARY'), Text::_('OS_MARCH'), Text::_('OS_APRIL'), Text::_('OS_MAY'), Text::_('OS_JUNE'), Text::_('OS_JULY'), Text::_('OS_AUGUST'), Text::_('OS_SEPTEMBER'), Text::_('OS_OCTOBER'), Text::_('OS_NOVEMBER'), Text::_('OS_DECEMBER'));
		//$monthArr = array("January","February","March","April","May","June","July","August","September","October","November","December");
		?>
		<div id="cal<?php echo intval($month)?><?php echo $year?>">
			<table  width="100%" class="apptable">
				<tr>
					<td width="40%" align="right" style="font-weight:600;span-size:15px;">
						<a href="javascript:prevBigCal(1,'<?php echo $eid?>','<?php echo Uri::root();?>')" class="applink">

							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
							  <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
							</svg>

						</a>
					</td>
					<td width="20%" align="center" style="height:25px;font-weight:600;">
						<?php
						echo $monthArr[$month-1];
						?>
						&nbsp;
						<?php echo $year;?>
					</td>
					<td width="40%" align="left" style="font-weight:600;span-size:15px;">
						<a href="javascript:nextBigCal(1,'<?php echo $eid?>','<?php echo Uri::root();?>')" class="applink">

								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
								  <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
								</svg>

						</a>
					</td>
				</tr>
				<tr>
					<td width="100%" colspan="3" style="padding:3px;text-align:center;">
						<select name="ossm" class="input-small form-select imedium" id="ossm" onchange="javascript:updateMonth(this.value)">
							<?php							
							for($i=0;$i<count($monthArr);$i++){
								if(intval($month) == $i + 1){
									$selected = "selected";
								}else{
									$selected = "";
								}
								?>
								<option value="<?php echo $i + 1?>" <?php echo $selected?>><?php echo $monthArr[$i]?></option>
								<?php
							}
							?>
						</select>
						<select name="ossy" class="input-small form-select ishort" id="ossy" onchange="javascript:updateYear(this.value)">
							<?php
							for($i=date("Y",$today);$i<=date("Y",$today)+3;$i++){
								if(intval($year) == $i){
									$selected = "selected";
								}else{
									$selected = "";
								}
								?>
								<option value="<?php echo $i?>" <?php echo $selected?>><?php echo $i?></option>
								<?php
							}
							?>
						</select>
						<input type="button" class="button btn btn-primary" value="Go" onclick="javascript:calendarMovingBigCal(1,'<?php echo $eid?>','<?php echo Uri::root();?>');">
					</td>
				</tr>
			</table>
			<table width="100%" id="employeeWorkTable">
				<thead>
					<tr>
						<th >
							<span class="header_rounded">
								<?php echo Text::_('OS_MON')?>
							</span>
						</th>
						<th >
							<span class="header_rounded">
								<?php echo Text::_('OS_TUE')?>
							</span>
						</th>
						<th >
							<span class="header_rounded">
								<?php echo Text::_('OS_WED')?>
							</span>
						</th>
						<th >
							<span class="header_rounded">
								<?php echo Text::_('OS_THU')?>
							</span>
						</th>
						<th >
							<span class="header_rounded">
								<?php echo Text::_('OS_FRI')?>
							</span>
						</th>
						<th >
							<span class="header_rounded">
								<?php echo Text::_('OS_SAT')?>
							</span>
						</th>
						<th >
							<span class="header_rounded">
								<?php echo Text::_('OS_SUN')?>
							</span>
						</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<?php
						for($i=1;$i<$start_date_in_week;$i++){
							//empty
							?>
							<td class="emptytd">
							
							</td>
						<?php
						}
						$j = $start_date_in_week-1;
						
						$m = "";
						if(intval($month) < 10){
							$m = "0".$month;
						}else{
							$m = $month;
						}
						$month = $m;
						
						for($i=1;$i<=$number_days_in_month;$i++)
						{
							$j++;
							$nolink = 0;
							//check to see if today
							if($i == $current_date && $month == $current_month && $year == $current_year)
							{
								$bgcolor = "pink";
							}
							else
							{
								$bgcolor = "#F1F1F1";
							}
							
							if($i < 10){
								$day = "0".$i;
							}else{
								$day = $i;
							}
							$tempdate1 = strtotime($year."-".$month."-".$day);
							$tempdate2 = strtotime($current_year."-".$current_month."-".$current_date);
							
							if($tempdate1 < $tempdate2)
							{
								$bgcolor = "#ABAAB2";
								$nolink = 4;
							}
							
							if($i < 10)
							{
								$day = "0".$i;
							}
							else
							{
								$day = $i;
							}
							$date = $year."-".$month."-".$day;
							?>
							<td id="td_cal_<?php echo $i?>"  align="center" class="td_date" style="text-align:center;" valign="top">
								<?php
								$db->setQuery("SELECT COUNT(id) FROM #__app_sch_employee_rest_days WHERE eid = '$eid' AND rest_date <= '$date' AND rest_date_to >= '$date'");
								$rest = $db->loadResult();
								if($rest > 0){
									$divname = "div-rounded-rest";
								}else if($date == date("Y-m-d",OSBHelper::getCurrentDate())){
									$divname = "div-rounded-current";
								}else{
									$divname = "div-rounded";
								}
								?>
								<div id="a<?php echo $i;?>" style="border:1px solid #efefef;" class="<?php echo $divname?>">
									<?php
									self::calendarEmployeeItemAjax($i,$eid,$date);
									?>
								</div>
							</td>
							<?php
							if($j >= 7)
							{
								$j = 0;
								echo "</tr><tr>";
							}
							
						}
						?>
					</tr>
				</tbody>
			</table>
			<input type="hidden" name="current_item_value" id="current_item_value" value="" />
			<input type="hidden" name="current_td" id="current_td" value="" />
			<input type="hidden" name="date" id="date" value="" />
			<input type="hidden" name="month" id="month" value="<?php echo $jinput->getInt('month',intval(date("m",HelperOSappscheduleCommon::getRealTime())));?>" />
			<input type="hidden" name="year" id="year" value="<?php echo $jinput->getInt('year',intval(date("Y",HelperOSappscheduleCommon::getRealTime())));?>" />
			<input type="hidden" name="Itemid" id="Itemid" value="<?php echo $jinput->getInt('Itemid', 0); ?>" />
		</div>
	<?php
	}
	
	static function initCustomerCalendar($year,$month)
	{
		global $mainframe,$configClass,$jinput;
		$db = Factory::getContainer()->get('db');
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		include_once(JPATH_ROOT."/components/com_osservicesbooking/classes/ajax.php");
		$today						= self::getCurrentDate();
		$current_month 				= intval(date("m",$today));
		$current_year				= intval(date("Y",$today));
		$current_date				= intval(date("d",$today));
		//set up the first date
		$start_date_current_month 	= strtotime($year."-".$month."-01");
		$start_date_in_week			= date("N",$start_date_current_month);
		$number_days_in_month		= self::cal_days_in_month(CAL_GREGORIAN,$month,$year);
		$monthArr = array( Text::_('OS_JANUARY'), Text::_('OS_FEBRUARY'), Text::_('OS_MARCH'), Text::_('OS_APRIL'), Text::_('OS_MAY'), Text::_('OS_JUNE'), Text::_('OS_JULY'), Text::_('OS_AUGUST'), Text::_('OS_SEPTEMBER'), Text::_('OS_OCTOBER'), Text::_('OS_NOVEMBER'), Text::_('OS_DECEMBER'));
		//$monthArr = array("January","February","March","April","May","June","July","August","September","October","November","December");
		?>
		<div id="cal<?php echo intval($month)?><?php echo $year?>">
			<table  width="100%" class="apptable">
				<tr>
					<td width="40%" align="right" style="text-align:right;span-size:15px;">
						<a href="javascript:prevBigCal(0,'<?php echo $eid?>','<?php echo Uri::root();?>')" class="applink">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
								  <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
							</svg>
						</a>
					</td>
					<td width="20%" align="center" style="height:25px;font-weight:600;">
						<?php
						echo $monthArr[$month-1];
						?>
						&nbsp;
						<?php echo $year;?>
					</td>
					<td width="40%" style="text-align:left;span-size:15px;">
						<a href="javascript:nextBigCal(0,'<?php echo $eid?>','<?php echo Uri::root();?>')" class="applink">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
								  <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
							</svg>
						</a>
					</td>
				</tr>
				<tr>
					<td width="100%" colspan="3" style="padding:3px;text-align:center;">
						<select name="ossm" class="input-small form-select ishort" id="ossm" onchange="javascript:updateMonth(this.value)">
							<?php							
							for($i=0;$i<count($monthArr);$i++)
							{
								if(intval($month) == $i + 1)
								{
									$selected = "selected";
								}
								else
								{
									$selected = "";
								}
								?>
								<option value="<?php echo $i + 1?>" <?php echo $selected?>><?php echo $monthArr[$i]?></option>
								<?php
							}
							?>
						</select>
						<select name="ossy" class="input-small form-select ishort" id="ossy" onchange="javascript:updateYear(this.value)">
							<?php
							for($i=date("Y",$today);$i<=date("Y",$today)+3;$i++){
								if(intval($year) == $i){
									$selected = "selected";
								}else{
									$selected = "";
								}
								?>
								<option value="<?php echo $i?>" <?php echo $selected?>><?php echo $i?></option>
								<?php
							}
							?>
						</select>
						<input type="button" class="btn btn-primary" value="<?php echo Text::_('OS_GO');?>" onclick="javascript:calendarMovingBigCal(0,'<?php echo $eid?>','<?php echo Uri::root();?>');">
					</td>
				</tr>
			</table>
			<table width="100%" id="orderHistoryCalendar">
				<thead>
					<tr>
						<th  width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_MON')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_TUE')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_WED')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_THU')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_FRI')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_SAT')?>
							</span>
						</th>
						<th width="14%">
							<span class="header_rounded">
								<?php echo Text::_('OS_SUN')?>
							</span>
						</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<?php
						for($i=1;$i<$start_date_in_week;$i++)
						{
							//empty
							?>
							<td class="emptytd">
							
							</td>
						<?php
						}
						$j = $start_date_in_week-1;
						
						$m = "";
						if(intval($month) < 10)
						{
							$m = "0".$month;
						}
						else
						{
							$m = $month;
						}
						$month = $m;
						
						for($i=1;$i<=$number_days_in_month;$i++)
						{
							$j++;
							$nolink = 0;
							//check to see if today
							if($i == $current_date && $month == $current_month && $year == $current_year)
							{
								$bgcolor = "pink";
							}
							else
							{
								$bgcolor = "#F1F1F1";
							}
							
							if($i < 10)
							{
								$day = "0".$i;
							}
							else
							{
								$day = $i;
							}
							$tempdate1 = strtotime($year."-".$month."-".$day);
							$tempdate2 = strtotime($current_year."-".$current_month."-".$current_date);
							
							if($tempdate1 < $tempdate2){
								$bgcolor = "#ABAAB2";
								$nolink = 4;
							}
							
							if($i < 10)
							{
								$day = "0".$i;
							}
							else
							{
								$day = $i;
							}
							$date = $year."-".$month."-".$day;
							?>
							<td id="td_cal_<?php echo $i?>"  align="center" class="td_date" style="text-align:center;" valign="top">
								<div id="a<?php echo $i;?>" style="border:1px solid #efefef;" class="div-rounded">
									<?php
									self::calendarCustomerItemAjax($i,$date);
									?>
								</div>
							</td>
							<?php
							if($j >= 7){
								$j = 0;
								echo "</tr><tr>";
							}
							
						}
						?>
					</tr>
				</tbody>
			</table>
			<input type="hidden" name="current_item_value" id="current_item_value" value="" />
			<input type="hidden" name="current_td" id="current_td" value="" />
			<input type="hidden" name="date" id="date" value="" />
			<input type="hidden" name="month" id="month" value="<?php echo $jinput->getInt('month',intval(date("m",HelperOSappscheduleCommon::getRealTime())));?>" />
			<input type="hidden" name="year" id="year" value="<?php echo $jinput->getInt('year',intval(date("Y",HelperOSappscheduleCommon::getRealTime())));?>" />
			<input type="hidden" name="Itemid" id="Itemid" value="<?php echo $jinput->getInt('Itemid', 0); ?>" />
		</div>
	<?php	
	}
	
	public static function calendarCustomerItemAjax($i,$day)
	{
		global $mainframe,$configClass;
		$user = Factory::getApplication()->getIdentity();
		$db  = Factory::getContainer()->get('db');
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		$query = $db->getQuery(true)
			->select([
				'a.*',
				'c.service_name',
				'b.order_first_name',
				'b.order_name',
				'b.order_email'
			])
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->innerJoin($db->quoteName('#__app_sch_orders', 'b') . ' ON b.id = a.order_id')
			->innerJoin($db->quoteName('#__app_sch_services', 'c') . ' ON c.id = a.sid')
			->where($db->quoteName('b.user_id') . ' = ' . (int) $user->id)
			->where($db->quoteName('b.order_status') . ' IN ("P", "S", "A")')
			->where($db->quoteName('a.booking_date') . ' = ' . $db->quote($day));

		$db->setQuery($query);

		$rows = $db->loadObjectList();
		$class = "";
		?>
		<strong>
			<?php
			if($day == date("Y-m-d",OSBHelper::getCurrentDate())){
				echo "<span color='#E3462D'>";
				echo $i;
				echo "</span>";
			}else{
				echo $i;
			}
			?>
		</strong>
		<BR />
		<?php
		if(count($rows) > 0)
		{		
			?>
			<div class="div-schedule">
			<?php
			for($k=0;$k<count($rows);$k++)
			{
				$row = $rows[$k];
				?>
				<i class="icon-ok"></i>
				<span class="hasTip hasTooltip" title="<?php echo self::generateBookingItem($row,1);?>">
				<?php
				echo date($configClass['time_format'],$row->start_time);
				echo "-";
				echo date($configClass['time_format'],$row->end_time);
				echo "  [".$row->service_name."]";
				?>
				</span>
				<?php
				$cancel_before = $configClass['cancel_before'];
				$current_time = HelperOSappscheduleCommon::getRealTime();
				if($configClass['allow_remove_items'] == 1 && $current_time + $cancel_before*3600 < $row->start_time)
				{
				?>
					<a href="javascript:removeItemCalendar(<?php echo $row->order_id?>,<?php echo $row->id?>,<?php echo $row->sid?>,<?php echo $row->eid?>,<?php echo $i?>,'<?php echo $day?>','<?php echo Text::_('OS_DO_YOU_WANT_T0_REMOVE_ORDER_ITEM')?>','<?php echo Uri::root()?>');" title="<?php echo Text::_('OS_CLICK_HERE_TO_REMOVE_ITEM')?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
						  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
						</svg>
					</a>
				<BR />
				<?php
				}
			}
			?>
			</div>
			<?php
		}
	}
	
	public static function calendarItemAjax($i,$eid,$day)
	{
		global $mainframe,$configClass;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		$db = Factory::getContainer()->get('db');

		// Truy vấn để kiểm tra ngày nghỉ của nhân viên
		$query = $db->getQuery(true)
			->select('COUNT(id)')
			->from('#__app_sch_employee_rest_days')
			->where('eid = ' . (int)$eid)
			->where('rest_date <= ' . $db->quote($day))
			->where('rest_date_to >= ' . $db->quote($day));

		$db->setQuery($query);
		$rest = $db->loadResult();

		// Truy vấn để lấy thông tin đơn hàng và dịch vụ
		$query = $db->getQuery(true)
			->select('a.*, c.service_name, c.service_color')
			->from('#__app_sch_order_items AS a')
			->innerJoin('#__app_sch_orders AS b ON b.id = a.order_id')
			->innerJoin('#__app_sch_services AS c ON c.id = a.sid')
			->where('a.eid = ' . (int)$eid)
			->where('b.order_status IN ("P", "S", "A")')
			->where('a.booking_date = ' . $db->quote($day));

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		?>
		<strong>
			<?php
			echo date($configClass['date_format'], strtotime($day));
			?>
		</strong>
		<BR />
		<?php
		if($rest > 0)
		{ //is not avaiable
			?>
			<a href="javascript:removerestday(<?php echo $i?>,'<?php echo $day?>',<?php echo $eid?>,'<?php echo Uri::root()?>');" title="<?php echo Text::_('OS_CLICK_TO_REMOVE_THE_REST_DAY');?>">
			<img src="<?php echo Uri::base()?>components/com_osservicesbooking/asset/images/unpublish.png" />
			</a>
			<?php
			echo  "<span color='#7E1432'>[".Text::_('OS_UNAVAILABLE')."]</span>";
		}
		else
		{
			?>
			<a  href="javascript:addrestday(<?php echo $i?>,'<?php echo $day?>',<?php echo $eid?>,'<?php echo Uri::root()?>');" title="<?php echo Text::_('OS_CLICK_TO_ADD_THE_REST_DAY');?>">
				<img src="<?php echo Uri::base()?>components/com_osservicesbooking/asset/images/publish.png" />
			</a>
			<?php	
			echo  "<span color='#2BA396'>[".Text::_('OS_AVAILABLE')."]</span>";
		}
		if($mainframe->isClient('administrator'))
		{
			?>
			<div class="div-schedule">
			<?php
			if(count($rows) > 0)
			{
				for($k=0;$k<count($rows);$k++)
				{
					$row = $rows[$k];
					if($row->service_color != "")
					{
						$backgroundColor = "background-color:".$row->service_color.";";
					}
					?>
					<div style="width:100%;<?php echo $backgroundColor;?>">
						<?php
						echo $k + 1;
						?>
						<span class="hasTip" title="">
						<?php
						echo ". ";
						echo date($configClass['time_format'],$row->start_time);
						echo "-";
						echo date($configClass['time_format'],$row->end_time);
						echo "  [".$row->service_name."]";
						echo "<BR />";
						?>
						</span>
					</div>
					<?php
				}
			}
			else
			{
				echo Text::_('OS_NO_BOOKING_REQUEST');
			}
			?>
			</div>
			<?php
		}
		else
		{
			?>
			<style>
			.div-rounded{
				min-height:60px !important;
			}
			</style>
			<?php
		}
	}
	
	public static function calendarEmployeeItemAjax($i,$eid,$day)
	{
		global $mainframe,$configClass;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		$db = Factory::getContainer()->get('db');

		$query = $db->getQuery(true)
			->select('COUNT(' . $db->quoteName('id') . ')')
			->from($db->quoteName('#__app_sch_employee_rest_days'))
			->where([
				$db->quoteName('eid') . ' = ' . (int) $eid,
				$db->quoteName('rest_date') . ' = ' . $db->quote($day)
			]);

		$db->setQuery($query);
		$rest = $db->loadResult();

		$query->clear()->select([
				$db->quoteName('a') . '.*',
				$db->quoteName('c.service_name'),
				$db->quoteName('c.service_color'),
				$db->quoteName('b.order_status'),
				$db->quoteName('b.order_first_name'),
				$db->quoteName('b.order_name'),
				$db->quoteName('b.order_email')
			])
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->join(
				'INNER',
				$db->quoteName('#__app_sch_orders', 'b') . ' ON ' . $db->quoteName('b.id') . ' = ' . $db->quoteName('a.order_id')
			)
			->join(
				'INNER',
				$db->quoteName('#__app_sch_services', 'c') . ' ON ' . $db->quoteName('c.id') . ' = ' . $db->quoteName('a.sid')
			)
			->where([
				$db->quoteName('a.eid') . ' = ' . (int) $eid,
				$db->quoteName('a.booking_date') . ' = ' . $db->quote($day)
			])
			->where($db->quoteName('b.order_status') . ' IN (' . $db->quote('P') . ',' . $db->quote('S') . ',' . $db->quote('A') . ')')
			->order($db->quoteName('a.start_time'));

		$db->setQuery($query);
		//echo $db->getQuery();
		$rows = $db->loadObjectList();
		?>
		<div style="float:left;width:50%;">
		<strong>
			<?php
			echo date('d', strtotime($day));
			?>
		</strong>
		</div>
		<div style="float:left;width:50%;text-align:right;">
			<?php
			if($rest == 1)
			{
				
			}
			elseif(count($rows) == 0)
			{
				
			}else{
			?>
			<a href='<?php echo Uri::root()?>index.php?option=com_osservicesbooking&task=calendar_dateinfo&date=<?php echo $day?>' class='osmodal'  title="<?php echo Text::_('OS_CLICK_HERE_TO_VIEW_CALENDAR_DETAILS');?>" rel="{handler: 'iframe', size: {x: 600, y: 400}}">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-info-square" viewBox="0 0 16 16">
				  <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z"/>
				  <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
				</svg>
			</a>
			<?php
			}
			?>
		</div>
		<div style="clear: both;"></div>
		<?php
		if(count($rows) > 0)
		{		
		?>
			<div class="div-schedule">
			<?php
				for($k=0;$k<count($rows);$k++)
				{
					$config = new JConfig();
					$offset = $config->offset;
					date_default_timezone_set($offset);
					$row = $rows[$k];
					if($row->service_color != "")
					{
						$backgroundColor = "background-color:".$row->service_color.";";
					}
					?>
					<div style="width:100%;<?php echo $backgroundColor;?>">
						<?php
						echo $k + 1;
						?>
						<span class="hasTip hasTooltip" title="<?php echo self::generateBookingItem($row,0);?>">
						<?php
						echo ". ";
						//echo "<a href='".JUri::root()."index.php?option=com_osservicesbooking&task=calendar_dateinfo&date=$day' class='modal'>";
						echo date($configClass['time_format'],$row->start_time);
						echo "-";
						echo date($configClass['time_format'],$row->end_time);
						//echo "</a>";
						echo "  [".$row->service_name."]";
						echo '<span class="label" style="color:red;font-weight:600;">'.OSBHelper::orderStatus(0,$row->order_status).'</span>';
						echo "<BR />";
						?>
						</span>
					</div>
					<?php
				}
			?>
			</div>
		<?php
		}
		else
		{
			if($rest > 0)
			{
				echo Text::_('OS_REST_DAY');	
			}
		}

	}
	
	public static function generateBookingItem($row,$isEmployee)
	{
		global $mainframe,$configClass;
		$data = self::generateData($row);
		$return = $data[0]->service_name."::";
		$return.= "<br />".Text::_('OS_FROM').": ".date($configClass['time_format'],$data[5]);
		$return.= "  <br />".Text::_('OS_TO').": ".date($configClass['time_format'],$data[6]);
		$return.= "  <br />".Text::_('OS_ON').": ".date($configClass['date_format'],$data[5]);
		$order_name = "";
		if($row->order_salutation != "") {  $order_name		= Text::_($row->order_salutation)." "; }
		if($row->order_first_name != "") {  $order_name		.= $row->order_first_name." "; }
		$order_name		.= $row->order_name;

		$return.= "  <br />".Text::_('OS_NAME').": ".$order_name;
		$return.= "  <br />".Text::_('OS_EMAIL').": ".$row->order_email;
		if($row->order_phone != "")
		{
			$return.= "  <br />".Text::_('OS_PHONE').": ".$row->order_phone;
		}
		if($isEmployee == 1)
		{
			$return.= "  <br />".Text::_('OS_EMPLOYEE').": ".$data[1]->employee_name;
		}
		if($data[4] != "")
		{
			$return.= "  <br />".Text::_('OS_ADDITIONAL_INFORMATION').": ".$data[4];
		}
		return $return;
	}
	
	public static function generateData($row){
		global $mainframe,$configClass;
		$db = Factory::getContainer()->get('db');
		$sid = $row->sid;
		$db->setQuery("SELECT * FROM #__app_sch_services WHERE id = '$sid'");
		$service = $db->loadObject();
		if($service->service_time_type == 1){
			$nslots = $row->nslots;
		}else{
			$nslots = 0;
		}
		$order_item_id		= $row->id;
		$start_booking_date = $row->start_time;
		$week_date			= date("N",$start_booking_date);
		$end_booking_date   = $row->end_time;
		$eid				= $row->eid;
		$db->setQuery("SELECT field_id FROM #__app_sch_order_field_options WHERE order_item_id = '$order_item_id' GROUP BY field_id");
		$fields = $db->loadObjectList();
		//calculate option value and additional price
		if(count($fields) > 0)
		{
			//prepare the field array
			$fieldArr = [];
			for($i=0;$i<count($fields);$i++)
			{
				$field = $fields[$i];
				if(!in_array($field->field_id,$fieldArr)){
					$fieldArr[count($fieldArr)] = $field->field_id;
				}
			}
			$field_amount = 0;
			$field_data   = "";
			for($i=0;$i<count($fieldArr);$i++)
			{
				$fieldid = $fieldArr[$i];
				$db->setQuery("Select id,field_label,field_type from #__app_sch_fields where  id = '$fieldid'");
				$field = $db->loadObject();
				$field_type = $field->field_type;
				if($field_type == 1)
				{
					//get field value
					$db->setQuery("SELECT option_id FROM #__app_sch_order_field_options WHERE order_item_id= '$order_item_id'");
					$fieldvalue = $db->loadResult();
					$db->setQuery("Select * from #__app_sch_field_options where id = '$fieldvalue'");
					$fieldOption = $db->loadObject();
					if($fieldOption->additional_price > 0)
					{
						$field_amount += $fieldOption->additional_price;
					}
					
					$field_data .= "<strong>$field->field_label</strong>: ".$fieldOption->field_option;
					if($fieldOption->additional_price > 0){
						$field_data.= " - ".$fieldOption->additional_price." ".$configClass['currency_format'];
					}
					$field_data .= "<BR />";
				}
				elseif($field_type == 2)
				{
					$db->setQuery("SELECT option_id FROM #__app_sch_order_field_options WHERE order_item_id= '$order_item_id' and field_id = '$fieldid'");
					$fieldValueArr = $db->loadObjectList();
					if(count($fieldValueArr) > 0)
					{
						$fieldValue = [];
						for($j=0;$j<count($fieldValueArr);$j++)
						{
							$fieldValue[$j] = $fieldValueArr[$j]->option_id;
						}
					}
					if(count($fieldValue) > 0)
					{
						$field_data .= "<strong>$field->field_label</strong>: ";
						for($j=0;$j<count($fieldValue);$j++){
							$temp = $fieldValue[$j];
							$db->setQuery("Select * from #__app_sch_field_options where id = '$temp'");
							$fieldOption = $db->loadObject();
							if($fieldOption->additional_price > 0){
								$field_amount += $fieldOption->additional_price;
							}
							$field_data .= $fieldOption->field_option;
							if($fieldOption->additional_price > 0){
								$field_data.= " - ".$fieldOption->additional_price." ".$configClass['currency_format'];
							}
							$field_data .= ",";
						}
						$field_data = substr($field_data,0,strlen($field_data)-1);
						$field_data .= "<BR />";
					}
				}
			}
		}
		

		// Truy vấn lấy thông tin nhân viên và chi phí bổ sung của họ
		$query = $db->getQuery(true)
			->select('a.*, b.additional_price')
			->from('#__app_sch_employee AS a')
			->innerJoin('#__app_sch_employee_service AS b ON a.id = b.employee_id')
			->where('a.id = ' . (int)$eid)
			->where('b.service_id = ' . (int)$sid);

		$db->setQuery($query);
		$employee = $db->loadObject();

		// Truy vấn lấy chi phí bổ sung cho nhân viên
		$query->clear()->select('*')
			->from('#__app_sch_employee_extra_cost')
			->where('eid = ' . (int)$eid)
			->where('week_date = ' . $db->quote($week_date) . ' OR week_date = 0');

		$db->setQuery($query);
		$extras = $db->loadObjectList();

		$extra_cost = 0;
		if(count($extras) > 0){
			for($j=0;$j<count($extras);$j++){
				$extra = $extras[$j];
				$stime = $extra->start_time;
				$etime = $extra->end_time;
				$stime = date($configClass['date_format'],$start_booking_date)." ".$stime.":00";
				$etime = date($configClass['date_format'],$start_booking_date)." ".$etime.":00";
				$stime = strtotime($stime);
				$etime = strtotime($etime);
				if(($start_booking_date >= $stime) && ($start_booking_date <= $etime)){
					$extra_cost += $extra->extra_cost;
				}
			}
		}
		
		$return[0] = $service;
		$return[1] = $employee;
		$return[2] = $stime;
		$return[3] = $etime;
		$return[4] = $field_data;
		$return[5] = $start_booking_date;
		$return[6] = $end_booking_date;
		$return[7] = $nslots;
		return $return;
	}
	
	/**
	 * Show money with currency symbol and currency code
	 *
	 * @param unknown_type $amount
	 */
	public static function showMoney($amount,$showCode)
	{
		global $mainframe,$configClass;
		$decimal_separator			= $configClass['decimal_separator'];
		$thousands_separator		= $configClass['thousands_separator'];
		$number_of_decimal_digits	= (int) $configClass['number_of_decimal_digits'];
		$money = "";
		if($configClass['currency_symbol'] == '')
		{
			$db = Factory::getContainer()->get('db');
			$db->setQuery("Select currency_symbol from #__app_sch_currencies where currency_code = '".$configClass['currency_format']."'");
			$currency_symbol = $db->loadResult();
		}
		else
		{
			$currency_symbol = $configClass['currency_symbol'];
		}
		$currency = $configClass['currency_format'];

		if($configClass['currency_symbol_position'] == 0)
		{
			$money = $currency_symbol."";
		}
		$money .= number_format((float)$amount, $number_of_decimal_digits, $decimal_separator ,$thousands_separator)." ";
		if($configClass['currency_symbol_position'] == 1)
		{
			$money .= $currency_symbol."";
		}
		if($showCode == 1 && $currency != $currency_symbol && $currency != "CHF")
		{
			$money .= $currency;
		}
		return $money;
	}
	
	/**
	 * Generate Order PDF layout
	 *
	 * @param unknown_type $id
	 */
	static function generateOrderPdf($id)
	{
		global $configClass;
		$realtime		= HelperOSappscheduleCommon::getRealTime();
		$config			= new JConfig();
		$offset			= $config->offset;
		date_default_timezone_set($offset);
		$mainframe		= Factory::getApplication ();
		$sitename		= $configClass['business_name'];
		$db				= Factory::getContainer()->get('db');
		$query			= $db->getQuery(true);
		
		$query->select("*")->from("#__app_sch_orders")->where("id='$id'");
		$db->setQuery($query);
		$order			= $db->loadObject();
		$order_lang		= $order->order_lang;
		$query->clear();
		$default_lang	= self::getDefaultLanguage();
		if($order_lang == "")
		{
			$order_lang = $default_lang;
		}
		if($order_lang == $default_lang){
			$lang_suffix = "";
		}
		else
		{
			$order_lang_arr = explode("-",$order_lang);
			$lang_suffix = "_".$order_lang_arr[0];
		}
		
		require_once JPATH_ROOT . "/components/com_osservicesbooking/tcpdf/tcpdf.php";
		$row			= new OsAppTableOrder($db); 
		$row->load ( ( int ) $id );
		$query->select ( 'a.*, c.service_name'.$lang_suffix.' as service_name,c.service_time_type, b.employee_name' )->from ( '#__app_sch_order_items AS a' )->join ( 'INNER', '#__app_sch_employee AS b ON a.eid = b.id' )->join ( 'INNER', '#__app_sch_services AS c ON a.sid = c.id' )->where ( "a.order_id='" . $id ."'");
		
		$db->setQuery ( $query );
		$rows			= $db->loadObjectList ();

		//Filename
		$pdf_root		= JPATH_ROOT . '/media/com_osservicesbooking/invoices/';
		if((int) $order->invoice_number == 0)
		{
			$invoice_number = OsbInvoice::getInvoiceNumber($order);
			$db->setQuery("Update #__app_sch_orders set invoice_number = '$invoice_number' where id = '$order->id'");
			$db->execute();
			$order->invoice_number = $invoice_number;
		}
		$invoiceNumber = OsbInvoice::formatInvoiceNumber($order->invoice_number, $configClass, $order);
		$invoicePath = $pdf_root . $invoiceNumber . '.pdf';
		$fileName = $invoiceNumber . '.pdf';
		
		$pdf = new TCPDF ( PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false );
		$pdf->SetCreator ( PDF_CREATOR );
		$pdf->SetAuthor ( $sitename );
		$pdf->SetTitle ( 'Invoice' );
		$pdf->SetSubject ( 'Invoice' );
		$pdf->SetKeywords ( 'Invoice' );
		$pdf->setHeaderFont ( Array (PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN ) );
		$pdf->setFooterFont ( Array (PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA ) );
		$pdf->setPrintHeader ( false );
		$pdf->setPrintFooter ( false );
		$pdf->SetMargins ( PDF_MARGIN_LEFT, 0, PDF_MARGIN_RIGHT );
		$pdf->SetHeaderMargin ( PDF_MARGIN_HEADER );
		$pdf->SetFooterMargin ( PDF_MARGIN_FOOTER );
		
		//set auto page breaks
		$pdf->SetAutoPageBreak ( TRUE, PDF_MARGIN_BOTTOM );
		
		//set image scale factor
		$pdf->setImageScale ( PDF_IMAGE_SCALE_RATIO );
		$font = empty($configClass['pdf_font']) ? 'times' :$configClass['pdf_font'];
		// True type font
		if (substr($font, -4) == '.ttf')
		{
			$font = TCPDF_FONTS::addTTFfont(JPATH_ROOT . '/components/com_osservicesbooking/tcpdf/fonts/' . $font, 'TrueTypeUnicode', '', 96);
		}
		$pdf->SetFont ( $font , '', 10 );
		$pdf->AddPage ();
		
		//get html details
        $html  = '';
		$html .= '<style>
		.osb-invoice-table {
			border-collapse: collapse;
			width: 100%;
			font-size: 12px;
			margin-bottom: 10px;
		}
		.osb-invoice-table th, .osb-invoice-table td {
			border: 1px solid #bdbdbd;
			padding: 6px 4px;
			vertical-align: middle;
		}
		.osb-invoice-table th {
			background: #3a87ad;
			color: #fff;
			font-weight: bold;
			text-align: center;
			letter-spacing: 0.5px;
		}
		.osb-invoice-table tr:nth-child(even) td {
			background: #f7fbfc;
		}
		.osb-invoice-table tr:nth-child(odd) td {
			background: #ffffff;
		}
		.osb-invoice-table td {
			text-align: left;
		}
		.osb-invoice-table .osb-center {
			text-align: center;
		}
		.osb-invoice-table .osb-right {
			text-align: right;
		}
		.osb-invoice-table .osb-nowrap {
			white-space: nowrap;
		}
		</style>';

		$html .= '<table class="osb-invoice-table">';
		$html .= '<thead>';
		$html .= '<tr>';
		$html .= '<th width="5%">#</th>';
		if ($configClass['use_qrcode']) {
			$html .= '<th width="10%">QR code</th>';
			$nextPercent = 15;
		} else {
			$nextPercent = 25;
		}
		$html .= '<th width="'.$nextPercent.'%">Services</th>';
		$html .= '<th width="15%">Employee</th>';
		$html .= '<th width="20%">Time</th>';
		$html .= '<th width="25%">Other information</th>';
		$html .= '<th width="10%">Item cost</th>';
		$html .= '</tr>';
		$html .= '</thead>';
		$html .= '<tbody>';

		if (count($rows) > 0) {
			for ($i = 0; $i < count($rows); $i++) {
				$item = $rows[$i];
				$ordering = $i + 1;

				$startTime = self::showTimeBasedUserTimezone($item->start_time, $order->user_id, true);
				$endTime   = self::showTimeBasedUserTimezone($item->end_time, $order->user_id, true);
				$booking_date = self::showDateBasedUserTimezone($item->start_time, $order->user_id, true);
				$end_booking_date = self::showDateBasedUserTimezone($item->end_time, $order->user_id, true);

				if ($booking_date != $end_booking_date) {
					$booking_date .= " - " . $end_booking_date;
				}

				$html .= '<tr>';
				$html .= '<td class="osb-center">' . $ordering . '</td>';

				if ($configClass['use_qrcode']) {
					$html .= '<td class="osb-center">';
					if (!file_exists(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/item_' . $item->id . '.png')) {
						OSBHelper::generateQrcode($order->id);
					}
					$html .= '<img src="' . Uri::root(true) . '/media/com_osservicesbooking/qrcodes/item_' . $item->id . '.png" border="0" style="max-width:40px;max-height:40px;"/>';
					$html .= '</td>';
				}

				$html .= '<td>' . $item->service_name . '</td>';
				$html .= '<td>' . $item->employee_name . '</td>';

				// Cột thời gian: trình bày gọn, mỗi thông tin 1 dòng, căn trái
				$html .= '<td class="osb-nowrap">';
				$html .= '<span><strong>Start:</strong> ' . $startTime . '</span><br>';
				$html .= '<span><strong>End:</strong> ' . $endTime . '</span><br>';
				$html .= '<span><strong>Date:</strong> ' . $booking_date . '</span>';
				$html .= '</td>';

				// Other information
				$html .= '<td>';
				$otherInfo = '';
				if ($item->service_time_type == 1) {
					$otherInfo .= '<span><strong>Number of slots:</strong> ' . $item->nslots . '</span>';
				}
				$query->clear();
				ob_start();
				self::showOrderItemFields($row, $item);
				$field = ob_get_contents();
				ob_end_clean();
				if ($field) $otherInfo .= '<br>' . $field;
				$html .= $otherInfo;
				$html .= '</td>';

				$html .= '<td class="osb-right osb-nowrap">' . OSBHelper::showMoney($item->total_cost, 1) . '</td>';
				$html .= '</tr>';
			}
		}
		$html .= '</tbody>';
		$html .= '</table>';



		$replaces = [];
		$order_name = "";
		if($row->order_salutation != "") {  $order_name		= Text::_($row->order_salutation)." "; }
		if($row->order_first_name != "") {  $order_name		.= $row->order_first_name." "; }
		$order_name		.= $row->order_name;
		$replaces ['name']					= $order_name;
		if($row->dial_code != "")
		{
			$dial_code = $row->dial_code."-";
		}
		else
		{
			$dial_code = "";
		}
		$replaces ['phone']					= $dial_code.$row->order_phone;
		$replaces ['email']					= $row->order_email;
		$replaces ['address']				= $row->order_address;
		$replaces ['city']					= $row->order_city;
		$replaces ['zip']					= $row->order_zip;
		$replaces ['state']					= $row->order_state;
		$replaces ['country']				= $row->order_country;
		$replaces ['invoice_number']		= $invoiceNumber;
		$replaces ['invoice_date']			= date($configClass['date_format'], strtotime($row->order_date));
		$replaces ['date']					= $row->order_date;
		$replaces ['status']				= OSBHelper::orderStatus(0,$row->order_status);
		$replaces ['discount_amount']		= OSBHelper::showMoney( $row->order_discount,0);
		$replaces ['sub_total']				= OSBHelper::showMoney($row->order_total,0);
		$replaces ['total_amount']			= OSBHelper::showMoney( $row->order_final_cost,1);
		$replaces ['upfront']				= OSBHelper::showMoney( $row->order_upfront,0);
		$replaces ['tax_amount']			= OSBHelper::showMoney( $row->order_tax,0);
		if($row->deposit_paid == 1)
		{
			$replaces['paid_amount']		= OSBHelper::showMoney($row->order_upfront, 0);
		}
		else
		{
			$replaces['paid_amount']		= 0;
		}
		if($row->make_remain_payment == 1)
		{
			$replaces['remain_amount']		= 0;
		}
		else
		{
			$remain_amount					= (float) $order->order_final_cost - (float) $order->order_upfront;
			$replaces['remain_amount']		= OSBHelper::showMoney( $remain_amount,0);
		}

		$replaces ['details']				= $html;
		$order_payment = "";
		if($row->order_payment != "")
		{
			$db->setQuery("Select `title` from #__app_sch_plugins where `name` like '".$row->order_payment."'");
			$order_payment = $db->loadResult();
		}
		$replaces ['payment_method']		= $order_payment;

		$fieldSuffix						= '';
		$fieldSuffix                        = OSBHelper::getFieldSuffix($row->order_lang);

		if(OSBHelper::isValidMessage($configClass['invoice_format' . $fieldSuffix]))
		{
			$invoiceOutput = $configClass['invoice_format' . $fieldSuffix];
		}
		else
		{
			$invoiceOutput = $configClass['invoice_format'];
		}

		foreach ( $replaces as $key => $value ) 
		{
			$key = strtoupper ( $key );
			$invoiceOutput = str_replace ( "[$key]", $value, $invoiceOutput );
		}

		//for extra fields
        $replaces = HelperOSappscheduleCommon::buildReplaceTags($id);
        foreach ($replaces as $key => $value)
        {
            $key     = strtoupper($key);
            $invoiceOutput = str_replace ( "[$key]", $value, $invoiceOutput );
        }
		HelperOSappscheduleCommon::replaceCustomFields($invoiceOutput, $id);
		
		$invoiceOutput = self::convertImgTags ( $invoiceOutput );
		$pdf->writeHTML ( $invoiceOutput, true, false, false, false, '' );
		
		$pdf->Output ( $pdf_root . $fileName, 'F' );
		$returnArr = [];
		$returnArr[0] = $pdf_root . $fileName;
		$returnArr[1] = $fileName;
		return $returnArr;
	}

	/**
	 * Check if the given message entered via HTML editor has actual data
	 *
	 * @param $string
	 *
	 * @return bool
	 */
	public static function isValidMessage($string)
	{
		if (!is_string($string) || strlen($string) === 0)
		{
			return false;
		}

		$string = strip_tags($string, '<img>');

		// Remove none printable characters
		$string = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x80-\x9F]/u', '', $string);

		// Remove &nbsp; characters, usually added by editor by mistake
		$string = str_replace('&nbsp;', '', $string);

		$string = trim($string);

		if (strlen($string) > 10)
		{
			return true;
		}

		return false;
	}

	/**
	 * Kiểm tra xem một khoảng thời gian có thể được sử dụng hay không
	 * 
	 * @param int $sid ID của dịch vụ
	 * @param int $eid ID của nhân viên
	 * @param int $vid ID của địa điểm
	 * @param int $start_booking_time Thời gian bắt đầu
	 * @param int $end_booking_time Thời gian kết thúc
	 * @param string $bgcolor Biến tham chiếu cho màu nền
	 * @param bool $nolink Biến tham chiếu cho trạng thái có thể chọn
	 * @return array Mảng chứa [$bgcolor, $nolink]
	 */
	public static function checkSameTimeReUse($sid, $eid, $vid, $start_booking_time, $end_booking_time, &$bgcolor, &$nolink)
	{
		global $configClass;
		
		// Tạo cache key duy nhất cho bộ tham số này
		$cacheKey = 'timecheck_' . $sid . '_' . $eid . '_' . $vid . '_' . $start_booking_time . '_' . $end_booking_time;
		
		// Kiểm tra cache tĩnh trong phiên làm việc
		static $resultCache = [];
		if (isset($resultCache[$cacheKey])) {
			list($bgcolor, $nolink) = $resultCache[$cacheKey];
			return [$bgcolor, $nolink];
		}
		
		// Kiểm tra cache Joomla

		$cache = Factory::getContainer()->get(\Joomla\CMS\Cache\CacheControllerFactoryInterface::class)->createCacheController('output', ['defaultgroup' => 'com_osservicesbooking']);
		$cache->setCaching(true);
		$cache->setLifeTime(15); // Cache trong 15 phút
		
		$cachedResult = $cache->get($cacheKey);
		if ($cachedResult !== false) {
			list($bgcolor, $nolink) = $cachedResult;
			$resultCache[$cacheKey] = [$bgcolor, $nolink]; // Lưu vào cache tĩnh
			return [$bgcolor, $nolink];
		}
		
		// Kiểm tra nhanh các điều kiện cơ bản
		if ($end_booking_time <= $start_booking_time) {
			$bgcolor = $configClass['booked_timeslot_background'];
			$nolink = true;
			$resultCache[$cacheKey] = [$bgcolor, $nolink];
			$cache->store([$bgcolor, $nolink], $cacheKey);
			return [$bgcolor, $nolink];
		}
		
		// Thực hiện kiểm tra hợp nhất thay vì gọi nhiều hàm riêng biệt
		$isAvailable = self::isTimeSlotAvailable($sid, $eid, $vid, $start_booking_time, $end_booking_time);
		
		if (!$isAvailable) {
			$bgcolor = $configClass['booked_timeslot_background'];
			$nolink = true;
		}
		
		// Lưu kết quả vào cả hai cache
		$resultCache[$cacheKey] = [$bgcolor, $nolink];
		$cache->store([$bgcolor, $nolink], $cacheKey);
		
		return [$bgcolor, $nolink];
	}

	/**
	 * Kiểm tra tổng hợp xem khoảng thời gian có khả dụng không
	 * 
	 * @param int $sid ID của dịch vụ
	 * @param int $eid ID của nhân viên
	 * @param int $vid ID của địa điểm
	 * @param int $start_time Thời gian bắt đầu
	 * @param int $end_time Thời gian kết thúc
	 * @return bool true nếu khoảng thời gian khả dụng, false nếu không
	 */
	public static function isTimeSlotAvailable($sid, $eid, $vid, $start_time, $end_time)
	{
		global $configClass;
		
		// Tạo cache key duy nhất cho bộ tham số này
		$cacheKey = 'availability_' . $sid . '_' . $eid . '_' . $vid . '_' . $start_time . '_' . $end_time;
		
		// Kiểm tra cache tĩnh trong phiên làm việc
		static $availabilityCache = [];
		if (isset($availabilityCache[$cacheKey])) {
			return $availabilityCache[$cacheKey];
		}
		
		// Kiểm tra cache Joomla
		//$cache = Factory::getCache('com_osservicesbooking.availability', '');
		$cache = Factory::getContainer()->get(\Joomla\CMS\Cache\CacheControllerFactoryInterface::class)->createCacheController('output', ['defaultgroup' => 'com_osservicesbooking.availability']);
		$cache->setCaching(true);
		$cache->setLifeTime(15); // Cache trong 15 phút
		
		$cachedResult = $cache->get($cacheKey);
		if ($cachedResult !== false) {
			$availabilityCache[$cacheKey] = $cachedResult;
			return $cachedResult;
		}
		
		$db = Factory::getContainer()->get('db');
		$result = true; // Giả định ban đầu là có sẵn
		
		// Thực hiện tất cả các kiểm tra trong một truy vấn hợp nhất
		if ($configClass['multiple_work'] == 0 || $configClass['disable_timeslot'] == 1 || 
			$configClass['active_linked_service'] == 1 || $configClass['disable_venuetimeslot'] == 1) {
			
			// Chuẩn bị các tham số truy vấn
			$params = [
				'sid' => $sid,
				'eid' => $eid,
				'vid' => $vid,
				'start_time' => $start_time,
				'end_time' => $end_time
			];
			
			// Thực hiện truy vấn hợp nhất
			$conflicts = self::checkAllConflicts($params);
			
			if ($conflicts) {
				$result = false;
			}
		}
		
		// Lưu kết quả vào cả hai cache
		$availabilityCache[$cacheKey] = $result;
		$cache->store($result, $cacheKey);
		
		return $result;
	}

	/**
	 * Kiểm tra tất cả các xung đột có thể có trong một truy vấn hợp nhất
	 * 
	 * @param array $params Các tham số cần kiểm tra
	 * @return bool true nếu có xung đột, false nếu không
	 */
	public static function checkAllConflicts($params)
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');

		// Lấy phiên bản MySQL
		$db->setQuery("SELECT VERSION() as version");
		$result = $db->loadObject();
		$version = $result->version;

		// Hiển thị phiên bản
		//echo "<p>Phiên bản MySQL hiện tại: <strong>$version</strong></p>";

		// Phân tích phiên bản
		preg_match('/^(\d+)\.(\d+)/', $version, $matches);
		$major = (int)$matches[1];
		$minor = (int)$matches[2];

		// Kiểm tra phiên bản là mới hay cũ
		if ($major > 8 || ($major == 8 && $minor >= 0)) {
			return self::highMySqlChecking($params);
		} else {
			return self::oldMySqlChecking($params);
		}
	}
	public static function highMySqlChecking($params)
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');
		$sid = $params['sid'];
		$eid = $params['eid'];
		$vid = $params['vid'];
		$start_time = $params['start_time'];
		$end_time = $params['end_time'];
		
		// Lấy danh sách các dịch vụ liên kết (nếu cần)
		$linkedServices = [];
		if ($configClass['active_linked_service'] == 1) {
			$linkedServices = self::getLinkedServiceCached($sid);
		}
		
		// Chuẩn bị các truy vấn con
		$subQueries = [];
		
		// 1. Kiểm tra xung đột nhân viên (nếu cấu hình yêu cầu)
		if ($configClass['multiple_work'] == 0) {
			$subQueries[] = "EXISTS (
				SELECT 1 FROM #__app_sch_order_items a
				JOIN #__app_sch_orders b ON b.id = a.order_id
				WHERE b.order_status IN ('S', 'P')
				  AND a.sid <> " . $db->quote($sid) . "
				  AND a.eid = " . $db->quote($eid) . "
				  AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
				  AND (
					  (a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")
				  )
			)";
			
			// Kiểm tra cả trong bảng tạm
			$unique_cookie = self::getUniqueCookie();
			$subQueries[] = "EXISTS (
				SELECT 1 FROM #__app_sch_temp_order_items a
				JOIN #__app_sch_temp_orders b ON b.id = a.order_id
				WHERE b.unique_cookie = " . $db->quote($unique_cookie) . "
				  AND a.sid <> " . $db->quote($sid) . "
				  AND a.eid = " . $db->quote($eid) . "
				  AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
				  AND (
					  (a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")
				  )
			)";
		}
		
		// 2. Kiểm tra xung đột dịch vụ (nếu cấu hình yêu cầu)
		if ($configClass['disable_timeslot'] == 1) {
			$subQueries[] = "EXISTS (
				SELECT 1 FROM #__app_sch_order_items a
				JOIN #__app_sch_orders b ON b.id = a.order_id
				WHERE b.order_status IN ('S', 'P')
				  AND a.sid = " . $db->quote($sid) . "
				  AND a.eid <> " . $db->quote($eid) . "
				  AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
				  AND (
					  (a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")
				  )
			)";
			
			// Kiểm tra cả trong bảng tạm
			$unique_cookie = self::getUniqueCookie();
			$subQueries[] = "EXISTS (
				SELECT 1 FROM #__app_sch_temp_order_items a
				JOIN #__app_sch_temp_orders b ON b.id = a.order_id
				WHERE b.unique_cookie = " . $db->quote($unique_cookie) . "
				  AND a.sid = " . $db->quote($sid) . "
				  AND a.eid <> " . $db->quote($eid) . "
				  AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
				  AND (
					  (a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")
				  )
			)";
		}
		
		// 3. Kiểm tra xung đột dịch vụ liên kết (nếu cấu hình yêu cầu)
		if ($configClass['active_linked_service'] == 1 && !empty($linkedServices)) {
			$linkedServiceIds = implode(',', array_map(function($id) use ($db) {
				return (int)$id; // Đảm bảo an toàn SQL
			}, $linkedServices));
			
			if (!empty($linkedServiceIds)) {
				$subQueries[] = "EXISTS (
					SELECT 1 FROM #__app_sch_order_items a
					JOIN #__app_sch_orders b ON b.id = a.order_id
					WHERE b.order_status IN ('S', 'P')
					  AND a.sid IN (" . $linkedServiceIds . ")
					  AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
					  AND (
						  (a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
						  OR (a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
						  OR (a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")
					  )
				)";
				
				// Kiểm tra cả trong bảng tạm
				$unique_cookie = self::getUniqueCookie();
				$subQueries[] = "EXISTS (
					SELECT 1 FROM #__app_sch_temp_order_items a
					JOIN #__app_sch_temp_orders b ON b.id = a.order_id
					WHERE b.unique_cookie = " . $db->quote($unique_cookie) . "
					  AND a.sid IN (" . $linkedServiceIds . ")
					  AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
					  AND (
						  (a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
						  OR (a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
						  OR (a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")
					  )
				)";
			}
		}
		
		// 4. Kiểm tra xung đột địa điểm (nếu cấu hình yêu cầu)
		if ($configClass['disable_venuetimeslot'] == 1 && $vid > 0) {
			$subQueries[] = "EXISTS (
				SELECT 1 FROM #__app_sch_order_items a
				JOIN #__app_sch_orders b ON b.id = a.order_id
				WHERE b.order_status IN ('S', 'P')
				  AND a.vid = " . $db->quote($vid) . "
				  AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
				  AND (
					  (a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")
				  )
			)";
			
			// Kiểm tra cả trong bảng tạm
			$unique_cookie = self::getUniqueCookie();
			$subQueries[] = "EXISTS (
				SELECT 1 FROM #__app_sch_temp_order_items a
				JOIN #__app_sch_temp_orders b ON b.id = a.order_id
				WHERE b.unique_cookie = " . $db->quote($unique_cookie) . "
				  AND a.vid = " . $db->quote($vid) . "
				  AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
				  AND (
					  (a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . ")
					  OR (a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")
				  )
			)";
		}
		
		// Nếu không có truy vấn con nào, không có xung đột
		if (empty($subQueries)) {
			return false;
		}
		
		// Kết hợp tất cả các truy vấn con với OR
		$query = $db->getQuery(true)
			->select('1')
			->where('(' . implode(' OR ', $subQueries) . ')')
			->setLimit(1);
		
		$db->setQuery($query);
		return (bool) $db->loadResult();
	}

	public static function oldMySqlChecking($params)
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');
		
		// Validation input
		$required_params = ['sid', 'eid', 'vid', 'start_time', 'end_time'];
		foreach ($required_params as $param) {
			if (!isset($params[$param])) {
				throw new InvalidArgumentException("Missing required parameter: {$param}");
			}
		}
		
		$sid = (int) $params['sid'];
		$eid = (int) $params['eid'];
		$vid = (int) $params['vid'];
		$start_time = $params['start_time'];
		$end_time = $params['end_time'];
		
		// Gọi một lần duy nhất
		$unique_cookie = self::getUniqueCookie();
		
		// Lấy danh sách các dịch vụ liên kết (nếu cần)
		$linkedServices = [];
		if ($configClass['active_linked_service'] == 1) {
			$linkedServices = self::getLinkedServiceCached($sid);
		}
		
		// Thu thập tất cả conflict conditions
		$conflictConditions = [];
		
		// 1. Xung đột nhân viên (multiple_work = 0)
		if ($configClass['multiple_work'] == 0) {
			// Bảng chính
			$conflictConditions[] = [
				'table' => '#__app_sch_order_items',
				'join_table' => '#__app_sch_orders',
				'join_on' => 'b.id = a.order_id',
				'where' => "b.order_status IN ('S', 'P') AND a.sid <> {$sid} AND a.eid = {$eid}",
				'type' => 'employee_main'
			];
			
			// Bảng tạm
			$conflictConditions[] = [
				'table' => '#__app_sch_temp_order_items',
				'join_table' => '#__app_sch_temp_orders',
				'join_on' => 'b.id = a.order_id',
				'where' => "b.unique_cookie = " . $db->quote($unique_cookie) . " AND a.sid <> {$sid} AND a.eid = {$eid}",
				'type' => 'employee_temp'
			];
		}
		
		// 2. Xung đột dịch vụ (disable_timeslot = 1)
		if ($configClass['disable_timeslot'] == 1) {
			// Bảng chính
			$conflictConditions[] = [
				'table' => '#__app_sch_order_items',
				'join_table' => '#__app_sch_orders',
				'join_on' => 'b.id = a.order_id',
				'where' => "b.order_status IN ('S', 'P') AND a.sid = {$sid} AND a.eid <> {$eid}",
				'type' => 'service_main'
			];
			
			// Bảng tạm
			$conflictConditions[] = [
				'table' => '#__app_sch_temp_order_items',
				'join_table' => '#__app_sch_temp_orders',
				'join_on' => 'b.id = a.order_id',
				'where' => "b.unique_cookie = " . $db->quote($unique_cookie) . " AND a.sid = {$sid} AND a.eid <> {$eid}",
				'type' => 'service_temp'
			];
		}
		
		// 3. Xung đột dịch vụ liên kết
		if ($configClass['active_linked_service'] == 1 && !empty($linkedServices)) {
			// Cast về int để tránh SQL injection
			$linkedServiceIds = implode(',', array_map(function($id) {
				return (int)$id;
			}, $linkedServices));
			
			if (!empty($linkedServiceIds)) {
				// Bảng chính
				$conflictConditions[] = [
					'table' => '#__app_sch_order_items',
					'join_table' => '#__app_sch_orders',
					'join_on' => 'b.id = a.order_id',
					'where' => "b.order_status IN ('S', 'P') AND a.sid IN ({$linkedServiceIds})",
					'type' => 'linked_main'
				];
				
				// Bảng tạm
				$conflictConditions[] = [
					'table' => '#__app_sch_temp_order_items',
					'join_table' => '#__app_sch_temp_orders',
					'join_on' => 'b.id = a.order_id',
					'where' => "b.unique_cookie = " . $db->quote($unique_cookie) . " AND a.sid IN ({$linkedServiceIds})",
					'type' => 'linked_temp'
				];
			}
		}
		
		// 4. Xung đột địa điểm (disable_venuetimeslot = 1)
		if ($configClass['disable_venuetimeslot'] == 1 && $vid > 0) {
			// Bảng chính
			$conflictConditions[] = [
				'table' => '#__app_sch_order_items',
				'join_table' => '#__app_sch_orders',
				'join_on' => 'b.id = a.order_id',
				'where' => "b.order_status IN ('S', 'P') AND a.vid = {$vid}",
				'type' => 'venue_main'
			];
			
			// Bảng tạm
			$conflictConditions[] = [
				'table' => '#__app_sch_temp_order_items',
				'join_table' => '#__app_sch_temp_orders',
				'join_on' => 'b.id = a.order_id',
				'where' => "b.unique_cookie = " . $db->quote($unique_cookie) . " AND a.vid = {$vid}",
				'type' => 'venue_temp'
			];
		}
		
		// Nếu không có điều kiện conflict nào
		if (empty($conflictConditions)) {
			return false;
		}
		
		// Tạo time overlap condition (dùng chung cho tất cả)
		$timeOverlapCondition = "
			NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
			AND (
				(a.start_time < " . $db->quote($end_time) . " AND a.end_time > " . $db->quote($start_time) . ")
			)
		";
		
		// Tối ưu: Sử dụng UNION ALL thay vì nhiều EXISTS
		$unionQueries = [];
		foreach ($conflictConditions as $condition) {
			$unionQueries[] = "
				SELECT 1 as conflict_found
				FROM {$condition['table']} a
				INNER JOIN {$condition['join_table']} b ON {$condition['join_on']}
				WHERE {$condition['where']}
				AND {$timeOverlapCondition}
				LIMIT 1
			";
		}
		
		// Tạo query cuối cùng
		$finalQuery = "
			SELECT 1 as has_conflict
			FROM (
				" . implode(' UNION ALL ', $unionQueries) . "
			) conflicts
			LIMIT 1
		";
		
		try {
			$db->setQuery($finalQuery);
			$result = $db->loadResult();
			return (bool) $result;
			
		} catch (Exception $e) {
			// Log lỗi để debug
			error_log("SQL Error in checkAllConflicts: " . $e->getMessage());
			error_log("Query: " . $finalQuery);
			
			// Fallback: Sử dụng phương pháp cũ nếu UNION fail
			return self::checkAllConflictsFallback($params);
		}
	}

	private static function checkAllConflictsFallback($params)
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');
		
		$sid = (int) $params['sid'];
		$eid = (int) $params['eid'];
		$vid = (int) $params['vid'];
		$start_time = $params['start_time'];
		$end_time = $params['end_time'];
		$unique_cookie = self::getUniqueCookie();
		
		$subQueries = [];
		
		// Kiểm tra từng loại conflict một cách đơn giản
		if ($configClass['multiple_work'] == 0) {
			$query = "
				SELECT 1 
				FROM #__app_sch_order_items a
				INNER JOIN #__app_sch_orders b ON b.id = a.order_id
				WHERE b.order_status IN ('S', 'P')
				AND a.sid <> {$sid}
				AND a.eid = {$eid}
				AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
				AND (a.start_time < " . $db->quote($end_time) . " AND a.end_time > " . $db->quote($start_time) . ")
				LIMIT 1
			";
			
			$db->setQuery($query);
			if ($db->loadResult()) {
				return true;
			}
			
			// Kiểm tra bảng tạm
			$query = "
				SELECT 1 
				FROM #__app_sch_temp_order_items a
				INNER JOIN #__app_sch_temp_orders b ON b.id = a.order_id
				WHERE b.unique_cookie = " . $db->quote($unique_cookie) . "
				AND a.sid <> {$sid}
				AND a.eid = {$eid}
				AND NOT (a.end_time = " . $db->quote($start_time) . " OR a.start_time = " . $db->quote($end_time) . ")
				AND (a.start_time < " . $db->quote($end_time) . " AND a.end_time > " . $db->quote($start_time) . ")
				LIMIT 1
			";
			
			$db->setQuery($query);
			if ($db->loadResult()) {
				return true;
			}
		}
		
		// Tiếp tục kiểm tra các loại conflict khác...
		// (Tương tự như trên nhưng từng cái một)
		
		return false;
	}

	/**
	 * Tạo các index cần thiết cho MySQL 5.7
	 */
	public static function createOptimizedIndexes()
	{
		$db = Factory::getContainer()->get('db');
		
		$indexes = [
			// Index cho conflict detection
			"CREATE INDEX IF NOT EXISTS idx_order_items_conflict 
			ON #__app_sch_order_items (sid, eid, vid, start_time, end_time, order_id)",
			
			"CREATE INDEX IF NOT EXISTS idx_temp_order_items_conflict 
			ON #__app_sch_temp_order_items (sid, eid, vid, start_time, end_time, order_id)",
			
			// Index cho order status
			"CREATE INDEX IF NOT EXISTS idx_orders_status 
			ON #__app_sch_orders (order_status, id)",
			
			// Index cho unique cookie
			"CREATE INDEX IF NOT EXISTS idx_temp_orders_cookie 
			ON #__app_sch_temp_orders (unique_cookie, id)",
			
			// Composite index cho time overlap
			"CREATE INDEX IF NOT EXISTS idx_time_overlap 
			ON #__app_sch_order_items (start_time, end_time)",
			
			"CREATE INDEX IF NOT EXISTS idx_temp_time_overlap 
			ON #__app_sch_temp_order_items (start_time, end_time)"
		];
		
		foreach ($indexes as $indexQuery) {
			try {
				$db->setQuery($indexQuery);
				$db->execute();
			} catch (Exception $e) {
				error_log("Index creation failed: " . $e->getMessage());
			}
		}
	}

	/**
	 * Lấy danh sách các dịch vụ liên kết với cache
	 * 
	 * @param int $sid ID của dịch vụ
	 * @return array Mảng các ID dịch vụ liên kết
	 */
	public static function getLinkedServiceCached($sid)
	{
		static $linkedServiceCache = [];
		
		// Kiểm tra cache tĩnh
		if (isset($linkedServiceCache[$sid])) {
			return $linkedServiceCache[$sid];
		}
		
		// Kiểm tra cache Joomla
		//$cache = Factory::getCache('com_osservicesbooking.linkedservices', '');
		$cache = Factory::getContainer()
				->get(\Joomla\CMS\Cache\CacheControllerFactoryInterface::class)
    			->createCacheController('callback', ['defaultgroup' => 'com_osservicesbooking.linkedservices']);
		$cache->setCaching(true);
		$cache->setLifeTime(60); // Cache trong 60 phút
		
		$cacheKey = 'linked_services_' . $sid;
		$cachedResult = $cache->get($cacheKey);
		
		if ($cachedResult !== false) {
			$linkedServiceCache[$sid] = $cachedResult;
			return $cachedResult;
		}
		
		// Nếu không có trong cache, gọi hàm gốc
		$linkedServices = self::getLinkedService($sid);
		
		// Lưu kết quả vào cả hai cache
		$linkedServiceCache[$sid] = $linkedServices;
		$cache->store($linkedServices, $cacheKey);
		
		return $linkedServices;
	}

	/**
	 * Xóa cache khả dụng khi có thay đổi lịch trình
	 * 
	 * @param int $sid ID của dịch vụ (tùy chọn)
	 * @param int $eid ID của nhân viên (tùy chọn)
	 * @param int $vid ID của địa điểm (tùy chọn)
	 * @return void
	 */
	public static function clearAvailabilityCache($sid = null, $eid = null, $vid = null)
	{
		// Xóa cache Joomla
		//$cache = Factory::getCache('com_osservicesbooking.availability', '');

		$cache = Factory::getContainer()
				->get(\Joomla\CMS\Cache\CacheControllerFactoryInterface::class)
				->createCacheController('callback', ['defaultgroup' => 'com_osservicesbooking.availability']);
		$cache->clean();
		
		//$cache = Factory::getCache('com_osservicesbooking', '');
		$cache = Factory::getContainer()
				->get(\Joomla\CMS\Cache\CacheControllerFactoryInterface::class)
				->createCacheController('callback', ['defaultgroup' => 'com_osservicesbooking']);
		$cache->clean();
		
		// Xóa cache tĩnh bằng cách đặt lại các biến tĩnh
		// Điều này nên được gọi sau khi thêm/xóa/cập nhật đặt lịch
		self::$availabilityCache = [];
		self::$resultCache = [];
		self::$linkedServiceCache = [];
	}






	/*

	public static function checkSameTimeReUse($sid,$eid,$vid,$start_booking_time,$end_booking_time,& $bgcolor, & $nolink)
	{
		global $configClass;

		if($configClass['multiple_work'] == 0)
		{
			if(!OSBHelper::checkMultipleEmployees($sid,$eid,$start_booking_time,$end_booking_time))
			{
				$bgcolor = $configClass['booked_timeslot_background'];
				$nolink  = true;
			}
			if(!OSBHelper::checkMultipleEmployeesInTempOrderTable($sid,$eid,$start_booking_time,$end_booking_time))
			{
				$bgcolor = $configClass['booked_timeslot_background'];
				$nolink  = true;
			}
		}

		if($configClass['disable_timeslot'] == 1)
		{
			if(!OSBHelper::checkMultipleServices($sid,$eid,$start_booking_time,$end_booking_time))
			{
				$bgcolor = $configClass['booked_timeslot_background'];
				$nolink  = true;
			}
			if(!OSBHelper::checkMultipleServicesInTempOrderTable($sid,$eid,$start_booking_time,$end_booking_time))
			{
				$bgcolor = $configClass['booked_timeslot_background'];
				$nolink  = true;
			}
		}
		
		if($configClass['active_linked_service'] == 1)
		{
			if(!OSBHelper::checkLinkedServices($sid,$start_booking_time,$end_booking_time))
			{
				$bgcolor = $configClass['booked_timeslot_background'];
				$nolink  = true;
			}
			if(!OSBHelper::checkLinkedServicesInTempOrderTable($sid,$start_booking_time,$end_booking_time))
			{
				$bgcolor = $configClass['booked_timeslot_background'];
				$nolink  = true;
			}
		}

		if($configClass['disable_venuetimeslot'] == 1)
		{
			if(!OSBHelper::checkMultipleVenues($eid,$vid,$start_booking_time,$end_booking_time))
			{
				$bgcolor = $configClass['booked_timeslot_background'];
				$nolink  = true;
			}
			if(!OSBHelper::checkMultipleVenuesInTempOrderTable($eid,$vid,$start_booking_time,$end_booking_time))
			{
				$bgcolor = $configClass['booked_timeslot_background'];
				$nolink  = true;
			}
		}

		return [$bgcolor, $nolink];
	}

	*/

	
	//check multiple work list of one employee
	static function checkMultipleEmployees($sid, $eid, $start_time, $end_time)
	{
		$db = Factory::getContainer()->get('db');

		// Kiểm tra xem có nhân viên nào trùng lịch hay không
		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from('#__app_sch_order_items AS a')
			->join('INNER', '#__app_sch_orders AS b ON b.id = a.order_id')
			->where([
				'b.order_status IN ("S", "P")',
				'a.sid <> ' . (int) $sid,
				'a.eid = ' . (int) $eid,
				'(
					(a.start_time > ' . $db->quote($start_time) . ' AND a.end_time < ' . $db->quote($end_time) . ') OR
					(a.start_time < ' . $db->quote($start_time) . ' AND a.end_time > ' . $db->quote($end_time) . ') OR
					(a.start_time < ' . $db->quote($end_time) . ' AND a.start_time > ' . $db->quote($start_time) . ') OR
					(a.end_time < ' . $db->quote($end_time) . ' AND a.end_time > ' . $db->quote($start_time) . ') OR
					(a.start_time = ' . $db->quote($start_time) . ' AND a.end_time = ' . $db->quote($end_time) . ') OR
					(a.start_time = ' . $db->quote($start_time) . ' AND a.end_time < ' . $db->quote($end_time) . ') OR
					(a.start_time = ' . $db->quote($start_time) . ' AND a.end_time > ' . $db->quote($end_time) . ') OR
					(a.start_time > ' . $db->quote($start_time) . ' AND a.end_time = ' . $db->quote($end_time) . ') OR
					(a.start_time < ' . $db->quote($start_time) . ' AND a.end_time = ' . $db->quote($end_time) . ')
				)'
			]);

		$db->setQuery($query);
		$count = $db->loadResult();

		if ($count == 0) {
			return true;
		}

		// Kiểm tra nếu tất cả các nhân viên có thời gian kết thúc bằng thời gian bắt đầu của yêu cầu mới
		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from('#__app_sch_order_items AS a')
			->join('INNER', '#__app_sch_orders AS b ON b.id = a.order_id')
			->where([
				'b.order_status IN ("S", "P")',
				'a.sid <> ' . (int) $sid,
				'a.eid = ' . (int) $eid,
				'a.end_time = ' . $db->quote($start_time)
			]);

		$db->setQuery($query);
		$count1 = $db->loadResult();

		if ($count1 > 0 && $count1 == $count) {
			return true;
		}

		// Kiểm tra nếu tất cả các nhân viên có thời gian bắt đầu bằng thời gian kết thúc của yêu cầu mới
		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from('#__app_sch_order_items AS a')
			->join('INNER', '#__app_sch_orders AS b ON b.id = a.order_id')
			->where([
				'b.order_status IN ("S", "P")',
				'a.sid <> ' . (int) $sid,
				'a.eid = ' . (int) $eid,
				'a.start_time = ' . $db->quote($end_time)
			]);

		$db->setQuery($query);
		$count2 = $db->loadResult();

		return ($count2 > 0 && $count2 == $count);
	}

	
	//check multiple work list of one employee
	static function checkMultipleEmployeesInTempOrderTable($sid, $eid, $start_time, $end_time)
	{
		$db = Factory::getContainer()->get('db');
		$unique_cookie = self::getUniqueCookie();

		// Kiểm tra xem có nhân viên nào trùng lịch hay không
		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from('#__app_sch_temp_order_items AS a')
			->join('INNER', '#__app_sch_temp_orders AS b ON b.id = a.order_id')
			->where([
				'b.unique_cookie = ' . $db->quote($unique_cookie),
				'a.sid <> ' . (int) $sid,
				'a.eid = ' . (int) $eid,
				'(
					(a.start_time > ' . $db->quote($start_time) . ' AND a.end_time < ' . $db->quote($end_time) . ') OR
					(a.start_time < ' . $db->quote($start_time) . ' AND a.end_time > ' . $db->quote($end_time) . ') OR
					(a.start_time < ' . $db->quote($end_time) . ' AND a.start_time > ' . $db->quote($start_time) . ') OR
					(a.end_time < ' . $db->quote($end_time) . ' AND a.end_time > ' . $db->quote($start_time) . ') OR
					(a.start_time = ' . $db->quote($start_time) . ' AND a.end_time = ' . $db->quote($end_time) . ') OR
					(a.start_time = ' . $db->quote($start_time) . ' AND a.end_time < ' . $db->quote($end_time) . ') OR
					(a.start_time = ' . $db->quote($start_time) . ' AND a.end_time > ' . $db->quote($end_time) . ') OR
					(a.start_time > ' . $db->quote($start_time) . ' AND a.end_time = ' . $db->quote($end_time) . ') OR
					(a.start_time < ' . $db->quote($start_time) . ' AND a.end_time = ' . $db->quote($end_time) . ')
				)'
			]);

		$db->setQuery($query);
		$count = $db->loadResult();

		if ($count == 0) {
			return true;
		}

		// Kiểm tra nếu tất cả các nhân viên có thời gian kết thúc bằng thời gian bắt đầu của yêu cầu mới
		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from('#__app_sch_temp_order_items AS a')
			->join('INNER', '#__app_sch_temp_orders AS b ON b.id = a.order_id')
			->where([
				'b.unique_cookie = ' . $db->quote($unique_cookie),
				'a.sid = ' . (int) $sid,
				'a.eid <> ' . (int) $eid,
				'a.end_time = ' . $db->quote($start_time)
			]);

		$db->setQuery($query);
		$count1 = $db->loadResult();

		if ($count1 > 0 && $count1 == $count) {
			return true;
		}

		// Kiểm tra nếu tất cả các nhân viên có thời gian bắt đầu bằng thời gian kết thúc của yêu cầu mới
		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from('#__app_sch_temp_order_items AS a')
			->join('INNER', '#__app_sch_temp_orders AS b ON b.id = a.order_id')
			->where([
				'b.unique_cookie = ' . $db->quote($unique_cookie),
				'a.sid = ' . (int) $sid,
				'a.eid <> ' . (int) $eid,
				'a.start_time = ' . $db->quote($end_time)
			]);

		$db->setQuery($query);
		$count2 = $db->loadResult();

		return ($count2 > 0 && $count2 == $count);
	}


	//check multiple work list of one employee
	static function checkMultipleServices($sid, $eid, $start_time, $end_time)
	{
		$db = Factory::getContainer()->get('db');

		// Kiểm tra xem có dịch vụ nào trùng lịch không
		$query = $db->getQuery(true)
			->select('1')
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->innerJoin($db->quoteName('#__app_sch_orders', 'b') . ' ON b.id = a.order_id')
			->where([
				"b.order_status IN ('S', 'P')",
				"a.sid = " . (int) $sid,
				"a.eid <> " . (int) $eid,
				"(a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . "
				  OR a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . "
				  OR a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")"
			])
			->setLimit(1);
		
		$db->setQuery($query);
		if (!$db->loadResult()) {
			return true; // Không có dịch vụ nào trùng lịch
		}

		// Kiểm tra xem có dịch vụ nào kết thúc ngay trước khi dịch vụ mới bắt đầu không
		$query->clear('where')
			->where([
				"b.order_status IN ('S', 'P')",
				"a.sid = " . (int) $sid,
				"a.eid <> " . (int) $eid,
				"a.end_time = " . $db->quote($start_time)
			]);

		$db->setQuery($query);
		if ($db->loadResult()) {
			return true;
		}

		// Kiểm tra xem có dịch vụ nào bắt đầu ngay sau khi dịch vụ mới kết thúc không
		$query->clear('where')
			->where([
				"b.order_status IN ('S', 'P')",
				"a.sid = " . (int) $sid,
				"a.eid <> " . (int) $eid,
				"a.start_time = " . $db->quote($end_time)
			]);

		$db->setQuery($query);
		return (bool) $db->loadResult();
	}


    static function checkLinkedServices($sid, $start_time, $end_time)
	{
		$db = Factory::getContainer()->get('db');
		
		// Lấy danh sách các dịch vụ liên kết
		$linkedServices = self::getLinkedService($sid);
		
		// Nếu không có dịch vụ liên kết, trả về true (không có xung đột)
		if (empty($linkedServices)) {
			return true;
		}
		
		// Đảm bảo $linkedServices là một mảng các số nguyên an toàn để tránh SQL injection
		$linkedServiceIds = array_map(function($id) use ($db) {
			return (int)$id; // Ép kiểu về integer để đảm bảo an toàn
		}, $linkedServices);
		
		// Sử dụng prepared statements để tránh SQL injection
		$query = $db->getQuery(true)
			->select('a.id, a.start_time, a.end_time')
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->join('INNER', $db->quoteName('#__app_sch_orders', 'b') . ' ON b.id = a.order_id')
			->where([
				$db->quoteName('b.order_status') . ' IN (' . $db->quote('S') . ',' . $db->quote('P') . ')',
				$db->quoteName('a.sid') . ' IN (' . implode(',', $linkedServiceIds) . ')'
			]);
		
		$db->setQuery($query);
		$items = $db->loadObjectList();
		
		if (empty($items)) {
			return true; // Không có xung đột
		}
		
		$conflicts = [];
		$startTimeMatches = 0;
		$endTimeMatches = 0;
		
		foreach ($items as $item) {
			// Kiểm tra xem có xung đột về thời gian không
			if (
				// Trường hợp 1: item nằm hoàn toàn trong khoảng thời gian mới
				($item->start_time > $start_time && $item->end_time < $end_time) ||
				// Trường hợp 2: khoảng thời gian mới nằm hoàn toàn trong item
				($item->start_time < $start_time && $item->end_time > $end_time) ||
				// Trường hợp 3: item và khoảng thời gian mới chồng chéo một phần
				($item->start_time < $end_time && $item->start_time > $start_time) ||
				($item->end_time < $end_time && $item->end_time > $start_time) ||
				// Trường hợp 4: item và khoảng thời gian mới trùng khớp hoàn toàn
				($item->start_time == $start_time && $item->end_time == $end_time) ||
				// Trường hợp 5: item và khoảng thời gian mới có điểm bắt đầu giống nhau
				($item->start_time == $start_time && $item->end_time != $end_time) ||
				// Trường hợp 6: item và khoảng thời gian mới có điểm kết thúc giống nhau
				($item->start_time != $start_time && $item->end_time == $end_time)
			) {
				$conflicts[] = $item->id;
				
				// Đếm số lượng mục có end_time = start_time mới
				if ($item->end_time == $start_time) {
					$endTimeMatches++;
				}
				
				// Đếm số lượng mục có start_time = end_time mới
				if ($item->start_time == $end_time) {
					$startTimeMatches++;
				}
			}
		}
		
		// Nếu không có xung đột, trả về true
		if (empty($conflicts)) {
			return true;
		}
		
		// Nếu tất cả các xung đột đều là do end_time = start_time hoặc start_time = end_time
		// (nghĩa là các sự kiện kề nhau), trả về true
		if (($endTimeMatches > 0 && $endTimeMatches == count($conflicts)) || 
			($startTimeMatches > 0 && $startTimeMatches == count($conflicts))) {
			return true;
		}
		
		return false;
	}



    static function checkMultipleVenues($eid, $vid, $start_time, $end_time)
	{
		$db = Factory::getContainer()->get('db');
		
		// Sử dụng prepared statements để tránh SQL injection
		$query = $db->getQuery(true)
			->select('a.id, a.start_time, a.end_time')
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->join('INNER', $db->quoteName('#__app_sch_orders', 'b') . ' ON b.id = a.order_id')
			->where([
				$db->quoteName('b.order_status') . ' IN (' . $db->quote('S') . ',' . $db->quote('P') . ')',
				$db->quoteName('a.vid') . ' = ' . $db->quote($vid)
			]);
		
		$db->setQuery($query);
		$items = $db->loadObjectList();
		
		if (empty($items)) {
			return true; // Không có xung đột
		}
		
		$conflicts = [];
		$startTimeMatches = 0;
		$endTimeMatches = 0;
		
		foreach ($items as $item) {
			// Kiểm tra xem có xung đột về thời gian không
			if (
				// Trường hợp 1: item nằm hoàn toàn trong khoảng thời gian mới
				($item->start_time > $start_time && $item->end_time < $end_time) ||
				// Trường hợp 2: khoảng thời gian mới nằm hoàn toàn trong item
				($item->start_time < $start_time && $item->end_time > $end_time) ||
				// Trường hợp 3: item và khoảng thời gian mới chồng chéo một phần
				($item->start_time < $end_time && $item->start_time > $start_time) ||
				($item->end_time < $end_time && $item->end_time > $start_time) ||
				// Trường hợp 4: item và khoảng thời gian mới trùng khớp hoàn toàn
				($item->start_time == $start_time && $item->end_time == $end_time) ||
				// Trường hợp 5: item và khoảng thời gian mới có điểm bắt đầu giống nhau
				($item->start_time == $start_time && $item->end_time != $end_time) ||
				// Trường hợp 6: item và khoảng thời gian mới có điểm kết thúc giống nhau
				($item->start_time != $start_time && $item->end_time == $end_time)
			) {
				$conflicts[] = $item->id;
				
				// Đếm số lượng mục có end_time = start_time mới
				if ($item->end_time == $start_time) {
					$endTimeMatches++;
				}
				
				// Đếm số lượng mục có start_time = end_time mới
				if ($item->start_time == $end_time) {
					$startTimeMatches++;
				}
			}
		}
		
		// Nếu không có xung đột, trả về true
		if (empty($conflicts)) {
			return true;
		}
		
		// Nếu tất cả các xung đột đều là do end_time = start_time hoặc start_time = end_time
		// (nghĩa là các sự kiện kề nhau), trả về true
		if (($endTimeMatches > 0 && $endTimeMatches == count($conflicts)) || 
			($startTimeMatches > 0 && $startTimeMatches == count($conflicts))) {
			return true;
		}
		
		return false;
	}



    static function checkLinkedServicesInTempOrderTable($sid, $start_time, $end_time)
	{
		$db = Factory::getContainer()->get('db');
		$linkedServices = self::getLinkedService($sid);

		if (empty($linkedServices)) {
			return true;
		}

		$unique_cookie = $db->quote(self::getUniqueCookie());
		$linkedServicesList = implode(',', array_map([$db, 'quote'], $linkedServices));

		// Kiểm tra xem có dịch vụ nào trùng lịch không
		$query = $db->getQuery(true)
			->select('1')
			->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
			->innerJoin($db->quoteName('#__app_sch_temp_orders', 'b') . ' ON b.id = a.order_id')
			->where([
				"b.unique_cookie = $unique_cookie",
				"a.sid IN ($linkedServicesList)",
				"(a.start_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . "
				  OR a.end_time BETWEEN " . $db->quote($start_time) . " AND " . $db->quote($end_time) . "
				  OR a.start_time <= " . $db->quote($start_time) . " AND a.end_time >= " . $db->quote($end_time) . ")"
			])
			->setLimit(1);

		$db->setQuery($query);
		if (!$db->loadResult()) {
			return true; // Không có dịch vụ nào trùng lịch
		}

		// Kiểm tra nếu tất cả dịch vụ trùng đều kết thúc ngay trước khi dịch vụ mới bắt đầu
		$query->clear('where')
			->where([
				"b.unique_cookie = $unique_cookie",
				"a.sid IN ($linkedServicesList)",
				"a.end_time = " . $db->quote($start_time)
			]);

		$db->setQuery($query);
		if ($db->loadResult()) {
			return true;
		}

		// Kiểm tra nếu tất cả dịch vụ trùng đều bắt đầu ngay sau khi dịch vụ mới kết thúc
		$query->clear('where')
			->where([
				"b.unique_cookie = $unique_cookie",
				"a.sid IN ($linkedServicesList)",
				"a.start_time = " . $db->quote($end_time)
			]);

		$db->setQuery($query);
		return (bool) $db->loadResult();
	}


	//check multiple work list of one employee
	static function checkMultipleServicesInTempOrderTable($sid, $eid, $start_time, $end_time)
	{
		$db = Factory::getContainer()->get('db');
		$unique_cookie = $db->quote(self::getUniqueCookie());
		$sid = $db->quote($sid);
		$eid = $db->quote($eid);
		$start_time = $db->quote($start_time);
		$end_time = $db->quote($end_time);

		// Kiểm tra xem có dịch vụ nào trùng lịch không
		$query = $db->getQuery(true)
			->select('1')
			->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
			->innerJoin($db->quoteName('#__app_sch_temp_orders', 'b') . ' ON b.id = a.order_id')
			->where([
				"b.unique_cookie = $unique_cookie",
				"a.sid = $sid",
				"a.eid <> $eid",
				"(a.start_time BETWEEN $start_time AND $end_time 
				  OR a.end_time BETWEEN $start_time AND $end_time 
				  OR a.start_time <= $start_time AND a.end_time >= $end_time)"
			])
			->setLimit(1);

		$db->setQuery($query);
		if (!$db->loadResult()) {
			return true; // Không có dịch vụ nào trùng lịch
		}

		// Kiểm tra nếu tất cả dịch vụ trùng đều kết thúc ngay trước khi dịch vụ mới bắt đầu
		$query->clear('where')
			->where([
				"b.unique_cookie = $unique_cookie",
				"a.sid = $sid",
				"a.eid <> $eid",
				"a.end_time = $start_time"
			]);

		$db->setQuery($query);
		if ($db->loadResult()) {
			return true;
		}

		// Kiểm tra nếu tất cả dịch vụ trùng đều bắt đầu ngay sau khi dịch vụ mới kết thúc
		$query->clear('where')
			->where([
				"b.unique_cookie = $unique_cookie",
				"a.sid = $sid",
				"a.eid <> $eid",
				"a.start_time = $end_time"
			]);

		$db->setQuery($query);
		return (bool) $db->loadResult();
	}


    static function checkMultipleVenuesInTempOrderTable($eid, $vid, $start_time, $end_time)
	{
		$db = Factory::getContainer()->get('db');
		$unique_cookie = self::getUniqueCookie();
		
		// Sử dụng prepared statements để tránh SQL injection
		$query = $db->getQuery(true)
			->select('a.id, a.start_time, a.end_time')
			->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
			->join('INNER', $db->quoteName('#__app_sch_temp_orders', 'b') . ' ON b.id = a.order_id')
			->where([
				$db->quoteName('b.unique_cookie') . ' = ' . $db->quote($unique_cookie),
				$db->quoteName('a.vid') . ' = ' . $db->quote($vid)
			]);
		
		$db->setQuery($query);
		$items = $db->loadObjectList();
		
		if (empty($items)) {
			return true; // Không có xung đột
		}
		
		$conflicts = [];
		$startTimeMatches = 0;
		$endTimeMatches = 0;
		
		foreach ($items as $item) {
			// Kiểm tra xem có xung đột về thời gian không
			if (
				// Trường hợp 1: item nằm hoàn toàn trong khoảng thời gian mới
				($item->start_time > $start_time && $item->end_time < $end_time) ||
				// Trường hợp 2: khoảng thời gian mới nằm hoàn toàn trong item
				($item->start_time < $start_time && $item->end_time > $end_time) ||
				// Trường hợp 3: item và khoảng thời gian mới chồng chéo một phần
				($item->start_time < $end_time && $item->start_time > $start_time) ||
				($item->end_time < $end_time && $item->end_time > $start_time) ||
				// Trường hợp 4: item và khoảng thời gian mới trùng khớp hoàn toàn
				($item->start_time == $start_time && $item->end_time == $end_time) ||
				// Trường hợp 5: item và khoảng thời gian mới có điểm bắt đầu giống nhau
				($item->start_time == $start_time && $item->end_time != $end_time) ||
				// Trường hợp 6: item và khoảng thời gian mới có điểm kết thúc giống nhau
				($item->start_time != $start_time && $item->end_time == $end_time)
			) {
				$conflicts[] = $item->id;
				
				// Đếm số lượng mục có end_time = start_time mới
				if ($item->end_time == $start_time) {
					$endTimeMatches++;
				}
				
				// Đếm số lượng mục có start_time = end_time mới
				if ($item->start_time == $end_time) {
					$startTimeMatches++;
				}
			}
		}
		
		// Nếu không có xung đột, trả về true
		if (empty($conflicts)) {
			return true;
		}
		
		// Nếu tất cả các xung đột đều là do end_time = start_time hoặc start_time = end_time
		// (nghĩa là các sự kiện kề nhau), trả về true
		if (($endTimeMatches > 0 && $endTimeMatches == count($conflicts)) || 
			($startTimeMatches > 0 && $startTimeMatches == count($conflicts))) {
			return true;
		}
		
		return false;
	}


	
	/**
	 * Find Address
	 *
	 * @param unknown_type $option
	 * @param unknown_type $row
	 * @return unknown
	 */
	public static function findAddress($address)
    {
		global $mainframe;
		$address = trim($address);
		$url = "http://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($address)."&sensor=false";
		if(self::_iscurlinstalled())
		{
			$ch = curl_init();
		    curl_setopt ($ch, CURLOPT_URL, $url);
		    curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
		    curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, 0);
		    $return_data = curl_exec($ch);
		    curl_close($ch);
		}else{
			$return_data = file_get_contents($url) or die("url not loading");
		}
		$return_data = json_decode($return_data);
		$return_location = $return_data->results;
		$return = [];
		if($return_data->status == "OK")
		{
			$return[0] = $return_location[0]->geometry->location->lat;
			$return[1] = $return_location[0]->geometry->location->lng;
			$return[2] = $return_data->status;
		}
		return $return;
	}
	
	/**
	 * Check curl existing
	 *
	 * @return unknown
	 */
	static function _iscurlinstalled() {
		if  (in_array  ('curl', get_loaded_extensions())) {
			return true;
		}
		else{
			return false;
		}
	}

	/**
	 * Check if Google Calendar Library exists
	 *
	 * @return unknown
	 */
	public static function checkGCalendarLibraryExists()
	{
		if(is_dir(Path::clean(JPATH_ROOT."/libraries/osbgcalendar")))
		{
			return true;
		}
		elseif(is_dir(Path::clean(JPATH_ROOT."/libraries/osgcalendar")))
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	/**
	 * Function is used to load Google Calendar Library
	 */
	public static function loadGCalendarLibrary($p12_key_filename)
	{
		$keyType = self::returnKeyType($p12_key_filename);

		if(is_dir(Path::clean(JPATH_ROOT."/libraries/osbgcalendar")) && $keyType == 2)
		{
			require_once JPATH_ROOT . '/libraries/osbgcalendar/vendor/autoload.php';
		}
		elseif(is_dir(Path::clean(JPATH_ROOT."/libraries/osgcalendar")) && $keyType == 1)
		{
			require_once JPATH_ROOT . '/libraries/osgcalendar/autoload.php';
		}
	}
	
	/**
	 * Add event on Google Calendar
	 *
	 * @param unknown_type $orderId
	 */
	public static function updateGoogleCalendar($orderId)
    {
		global $mainframe,$configClass;
		if($configClass['integrate_gcalendar'] == 1 && self::checkGCalendarLibraryExists())
		{
			$db = Factory::getContainer()->get('db');
			$orderId = (int)$orderId;

			$query = $db->getQuery(true)
				->select([
					'a.id', 
					'a.eid', 
					'c.service_name', 
					'a.start_time', 
					'a.end_time', 
					'a.booking_date', 
					'e.client_id', 
					'e.app_name', 
					'e.app_email_address', 
					'e.p12_key_filename', 
					'e.gcalendarid'
				])
				->from($db->quoteName('#__app_sch_order_items', 'a'))
				->innerJoin($db->quoteName('#__app_sch_orders', 'b') . ' ON b.id = a.order_id')
				->innerJoin($db->quoteName('#__app_sch_services', 'c') . ' ON c.id = a.sid')
				->innerJoin($db->quoteName('#__app_sch_employee', 'e') . ' ON e.id = a.eid')
				->where([
					"a.gcalendar_event_id = ''",
					"b.id = $orderId",
					"b.order_status IN ('S', 'P')"
				]);

			$db->setQuery($query);
			$eids = $db->loadObjectList();

			
			if(count($eids) > 0)
			{
				for($i=0;$i<count($eids);$i++)
				{
					$item				= $eids[$i];
					$service_name		= $item->service_name;
					$start_time			= $item->start_time;
					$end_time			= $item->end_time;
					$booking_date		= $item->booking_date;
					$eid				= $item->eid;
					$client_id			= $item->client_id;
					$app_name			= $item->app_name;
					$app_email_address	= $item->app_email_address;
					$p12_key_filename	= $item->p12_key_filename;
					$gcalendarid		= $item->gcalendarid;
					if($client_id != "" && $app_name != "" && $app_email_address != "" && $gcalendarid != "" && $p12_key_filename != "" && is_file(Path::clean(JPATH_ROOT."/components/com_osservicesbooking/".$p12_key_filename)))
					{
						self::addEventonGCalendar(trim($client_id),trim($app_name),trim($app_email_address),trim($p12_key_filename),trim($gcalendarid),$service_name,$start_time,$end_time,$booking_date,$item->id,$orderId);
					}
				}
			}
		}
	}
	
	
	/**
	 * Add event into GCalendar
	 *
	 * @param unknown_type $gusername
	 * @param unknown_type $gpassword
	 * @param unknown_type $gcalendarid
	 * @param unknown_type $service_name
	 * @param unknown_type $start_time
	 * @param unknown_type $end_time
	 * @param unknown_type $booking_date
	 */
	public static function addEventonGCalendar($client_id,$app_name,$app_email_address,$p12_key_filename,$gcalendarid,$service_name,$start_time,$end_time,$booking_date,$order_item_id,$orderId)
	{
		global $mainframe,$configClass;
		$current = self::getCurrentDate();
		$gmttime =  strtotime(Factory::getDate('now'));
		$distance = round(($current - $gmttime)/3600);
		if($distance <= 0)
		{
			$distance = str_replace("-","",$distance);
			$distance = intval($distance);
			if($distance < 10)
			{
				$distance = "0".$distance;
			}
			$distance = "-".$distance;
		}
		if($distance > 0)
		{
			if($distance < 10)
			{
				$distance = "0".$distance;
			}
			$distance = "+".$distance;
		}
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__app_sch_orders'))
			->where($db->quoteName('id') . ' = ' . (int)$orderId);

		$db->setQuery($query);
		$order = $db->loadObject();

		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_order_items'))
			->where($db->quoteName('id') . ' = ' . (int)$order_item_id);

		$db->setQuery($query);
		$item = $db->loadObject();

		$query->clear()
			->select($db->quoteName('service_time_type'))
			->from($db->quoteName('#__app_sch_services'))
			->where($db->quoteName('id') . ' = ' . (int)$item->sid);

		$db->setQuery($query);
		$service_time_type = $db->loadResult();


		$desc = "";
		if($order->order_salutation != "")
		{
			$desc .= Text::_($order->order_salutation);
		}
		if($order->order_first_name != "")
		{
			$desc .= $order->order_first_name." ";
		}
		if($order->order_name != "")
		{
			$desc .= $order->order_name;
		}
		if($order->order_email != "")
		{
			$desc .= ", ".$order->order_email;
		}
		if($order->order_phone != "")
		{
			if($order->dial_code != "")
			{
				$dial_code = $order->dial_code;
				if($dial_code != "")
				{
					$dial_code = "(".$dial_code.")";
				}
			}
			$desc .= ", ".$dial_code.$order->order_phone;
		}

		$desc1 = "";

		if($service_time_type == 1 && $item->nslots > 0)
		{
			$desc .= Text::_('OS_NUMBER_SLOT').": ".$item->nslots;
		}

		//order custom fields
		$desc1 .= self::getOrderFields($order, "\n");
		
		//timeslot custom fields
		$desc1 .= self::getTimeslotFields($item, "\n ");
		
		$location = "";
		if($item->vid > 0)
		{
			$db->setQuery("Select * from #__app_sch_venues where id = '$item->vid'");
			$venue = $db->loadObject();
			if($venue->address != "")
			{
				$location .= $venue->address;
			}
			if($venue->city != "")
			{
				$location .= ", ".$venue->city;
			}
			if($venue->state != "")
			{
				$location .= ", ".$venue->state;
			}
			if($venue->country != "")
			{
				$location .= ", ".$venue->country;
			}
		}

		self::loadGCalendarLibrary($p12_key_filename);
		try {
	 	    $client = new Google_Client();
			$client->setApplicationName($app_name);

			$keyType = self::returnKeyType($p12_key_filename);
			if($keyType == 1)
			{
				$client->setClientId($client_id);
				$client->setAssertionCredentials( 
					new Google_Auth_AssertionCredentials(
						$app_email_address,
						array("https://www.googleapis.com/auth/calendar"),
						file_get_contents(JPATH_ROOT."/components/com_osservicesbooking/".$p12_key_filename),
						'notasecret','http://oauth.net/grant_type/jwt/1.0/bearer',false,false
					)
				);
			}
			elseif($keyType == 2)
			{
				$client->setAuthConfig(JPATH_ROOT . '/components/com_osservicesbooking/' . $p12_key_filename);
				$client->addScope(Google_Service_Calendar::CALENDAR);
			}
		}
		catch (RuntimeException $e) {
		    return 'Problem authenticating Google Calendar:'.$e->getMessage();
		}
		
		
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		
		$title 			= $service_name;
		$title		   .= " [".$desc."]";
		$date			= new DateTime('@'.$start_time);
		$date1			= new DateTime('@'.$end_time);

		  //get the exact GMT format
		//echo 'GMT '.$date_time->format('P');die();

		$start_date		= date("d",$start_time);
		$start_month 	= date("m",$start_time);
		$start_year 	= date("Y",$start_time);

		$end_date 		= $start_date;
		$end_month 		= $start_month;
		$end_year 		= $start_year;
		
		$start_hour 	= date("H",$start_time);
		$start_min		= date("i",$start_time);
		$end_hour		= date("H",$end_time);
		$end_min		= date("i",$end_time);

		$config         = new JConfig();
		$offset         = $config->offset;
		$target_time_zone = new DateTimeZone($offset);
		$date_time      = new DateTime($date->format("Y-m-d"), $target_time_zone);
		$distance       = $date_time->format('P');
		$start          =  $start_year."-".$start_month."-".$start_date."T".$start_hour.":".$start_min.":00".$distance.":00";
		//echo $start;die();
		$end            =  $start_year."-".$end_month."-".$end_date."T".$end_hour.":".$end_min.":00".$distance.":00";
		// construct event object
		// save to server    
		
		$service        = new Google_Service_Calendar($client);		
		$newEvent       = new Google_Service_Calendar_Event();
		$newEvent->setSummary($title);
		$newEvent->setLocation($location);
		$newEvent->setDescription($desc. $desc1);
		$event_start    = new Google_Service_Calendar_EventDateTime();
		$event_start->setDateTime($start);
		$newEvent->setStart($event_start);
		$event_end      = new Google_Service_Calendar_EventDateTime();
		$event_end->setDateTime($end);
		$newEvent->setEnd($event_end);
		
		$createdEvent = null;
		//if($this->cal_id != ""){
		try {
			$createdEvent = $service->events->insert($gcalendarid, $newEvent);
			$createdEvent_id= $createdEvent->getId();
			$db->setQuery("Update #__app_sch_order_items set gcalendar_event_id = '$createdEvent_id' where id = '$order_item_id'");
			$db->execute();
		} 
		catch (Google_ServiceException $e) 
		{
			echo $e->getMessage();
			exit;
		}	
	}


	public static function retrieveevents()
	{
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_employee where id = '1'");
		$employee			= $db->loadObject();
		$client_id			= $employee->client_id;
		$app_name			= $employee->app_name;
		$app_email_address	= $employee->app_email_address;
		$p12_key_filename	= $employee->p12_key_filename;
		$gcalendarid		= $employee->gcalendarid;
		
		self::loadGCalendarLibrary($p12_key_filename);
		try {
	 	    $client = new Google_Client();
			$client->setApplicationName($app_name);
			$keyType = self::returnKeyType($p12_key_filename);
			if($keyType == 1)
			{
				$client->setClientId($client_id);
				$client->setAssertionCredentials( 
					new Google_Auth_AssertionCredentials(
						$app_email_address,
						array("https://www.googleapis.com/auth/calendar"),
						file_get_contents(JPATH_ROOT."/components/com_osservicesbooking/".$p12_key_filename),
						'notasecret','http://oauth.net/grant_type/jwt/1.0/bearer',false,false
					)
				);
			}
			elseif($keyType == 2)
			{
				$client->setAuthConfig(JPATH_ROOT . '/components/com_osservicesbooking/' . $p12_key_filename);
				$client->addScope(Google_Service_Calendar::CALENDAR);
			}
		}
		catch (RuntimeException $e) {
		    return 'Problem authenticating Google Calendar:'.$e->getMessage();
		}


		$optParams = array(
			'maxResults' => 10,
			'orderBy' => 'startTime',
			'singleEvents' => TRUE,
			'timeMin' => date('c'),
		  );

		try {
			$service  = new Google_Service_Calendar($client);		
			$results  = $service->events->listEvents($gcalendarid, $optParams);
			$events	  = $results->getItems();
			foreach ($events as $event) 
			{
				$start  = $event->start->dateTime;
				if (empty($start)) 
				{
					$start = $event->start->date;
				}

				$end  = $event->end->dateTime;
				if (empty($end)) 
				{
					$end = $event->end->date;
				}

				$dateStart = new Date($start);
				
				$dateEnd = new Date($end); 

				//echo $dateStart->toSQL() . " - ". $dateEnd->toSQL();
				//echo "<BR />";

				echo $dateStart->format("Y-m-d");
				echo "<BR />";
			}
		} 
		catch (Google_ServiceException $e) 
		{
			echo $e->getMessage();
			exit;
		}	
	}


	static function returnKeyType($key)
	{
		$filePath  = JPATH_ROOT . '/components/com_osservicesbooking/' . $key;
		$extension = pathinfo($filePath, PATHINFO_EXTENSION);
		if ($extension === 'p12') 
		{
			return 1;
		} 
		elseif ($extension === 'json') 
		{
			return 2;
		}
	}

	public static function getOrderFields($order, $separator = ", ")
	{
		$db			= Factory::getContainer()->get('db');
		$orderId	= $order->id;
		$db->setQuery("Select * from #__app_sch_fields where field_area = '1' and show_in_calendar = '1' and published = '1'");
		$fields		= $db->loadObjectList();
		if(count($fields) > 0)
		{
			$field_content_array = [];
			for($i2=0;$i2<count($fields);$i2++)
			{
				$field = $fields[$i2];
				$field_value = self::orderFieldData($field,$orderId);
				if($field_value != "")
				{
					$desc1 .= $separator. OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order->order_lang).": ".$field_value;
				}
			}
		}
		return $desc1;
	}

	public static function getTimeslotFields($item,  $separator = ", ")
	{
		$db				= Factory::getContainer()->get('db');
		$orderId		= $item->order_id;
		$order_item_id	= $item->id;
		$db->setQuery("Select * from #__app_sch_orders where id = '$orderId'");
		$order			= $db->loadObject();

		$db->setQuery("Select * from #__app_sch_fields where field_area = '0' and published = '1' and show_in_calendar = '1' order by ordering");
		$fields = $db->loadObjectList();
		$item_content = "";
		if(count($fields) > 0)
		{
			for($i1=0;$i1<count($fields);$i1++)
			{
				$field = $fields[$i1];
				$db->setQuery("Select count(id) from #__app_sch_order_field_options where order_item_id = '$order_item_id' and field_id = '$field->id'");
				$count = $db->loadResult();
				if($count > 0)
				{
					if($field->field_type == 1)
					{
						$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$order_item_id' and field_id = '$field->id'");
						//echo $db->getQuery();
						$option_id		= $db->loadResult();
						$db->setQuery("Select * from #__app_sch_field_options where id = '$option_id'");
						$optionvalue	= $db->loadObject();
						$item_content  .= $separator.OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order->order_lang).": ";
						
						$field_data = OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order->order_lang);
						if($optionvalue->additional_price > 0 && $configClass['disable_payments'] == 1)
						{
							$field_data.= " - ".OSBHelper::showMoney($optionvalue->additional_price,0);
						}
						$item_content .= $field_data;
					}
					elseif($field->field_type == 2)
					{
						$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$order_item_id' and field_id = '$field->id'");
						$option_ids = $db->loadObjectList();
						$fieldArr = [];
						for($j1=0;$j1<count($option_ids);$j1++)
						{
							$oid = $option_ids[$j1];
							$db->setQuery("Select * from #__app_sch_field_options where id = '$oid->option_id'");
							$optionvalue	= $db->loadObject();
							$field_data		= OSBHelper::getLanguageFieldValueOrder($optionvalue,'field_option',$order->order_lang);
							if($optionvalue->additional_price > 0 && $configClass['disable_payments'] == 1)
							{
								$field_data.= " - ".OSBHelper::showMoney($optionvalue->additional_price,0);
							}
							$fieldArr[] = $field_data;
						}
						$item_content .= $separator.OSBHelper::getLanguageFieldValueOrder($field,'field_label',$order->order_lang).": ";
						$item_content .= implode(", ",$fieldArr);
					}
				}
			}
		}
		return $item_content;
	}
	
	/**
	 * Remove events of Order on Google calendar
	 *
	 * @param unknown_type $id
	 */
	static function removeEventOnGCalendar($id)
    {
		global $mainframe, $configClass;
		if($configClass['integrate_gcalendar'] == 1)
		{
			$db             = Factory::getContainer()->get('db');
			$db->setQuery("Select * from #__app_sch_order_items where order_id = '$id' and gcalendar_event_id <> ''");
			$items          = $db->loadObjectList();
			if(count($items) > 0)
			{
				for($i=0;$i<count($items);$i++)
				{
					$item   = $items[$i];
					self::removeOneEventOnGCalendar($item->id);
				}
			}
		}
	}

	static function removeOneEventOnGCalendar($id)
    {
		global $configClass;
		if($configClass['integrate_gcalendar'] == 1)
		{
			$db					= Factory::getContainer()->get('db');
			$db->setQuery("Select * from #__app_sch_order_items where id = '$id'");
			$item				= $db->loadObject();
			$db->setQuery("Select * from #__app_sch_employee where id = '$item->eid'");
			$employee			= $db->loadObject();
			$client_id			= $employee->client_id;
			$app_name			= $employee->app_name;
			$app_email_address	= $employee->app_email_address;
			$p12_key_filename	= $employee->p12_key_filename;
			$gcalendarid = $employee->gcalendarid;
			if( $item->gcalendar_event_id != "" && $client_id != "" && $app_name != "" && $app_email_address != "" && $gcalendarid != "" && $p12_key_filename != "" && is_file(Path::clean(JPATH_ROOT."/components/com_osservicesbooking/".$p12_key_filename)))
			{
				self::removeEventsonGCalendar(trim($client_id),trim($app_name),trim($app_email_address),trim($p12_key_filename),trim($gcalendarid),$item->id,$item->gcalendar_event_id);
			}
		}
	}
	
	/**
	 * Remove Event on Google calendar
	 *
	 * @param unknown_type $gusername
	 * @param unknown_type $gpassword
	 * @param unknown_type $gcalendarid
	 * @param unknown_type $id
	 * @param unknown_type $gcalendar_event_id
	 */
	public static function removeEventsonGCalendar($client_id,$app_name,$app_email_address,$p12_key_filename,$gcalendarid,$id,$gcalendar_event_id)
    {
		global $mainframe,$configClass;

		if($gcalendar_event_id != "")
		{
			self::loadGCalendarLibrary($p12_key_filename);
			try {
				$client = new Google_Client();
				$client->setApplicationName($app_name);
				$keyType = self::returnKeyType($p12_key_filename);
				if($keyType == 1)
				{
					$client->setClientId($client_id);
					$client->setAssertionCredentials( 
						new Google_Auth_AssertionCredentials(
							$app_email_address,
							array("https://www.googleapis.com/auth/calendar"),
							file_get_contents(JPATH_ROOT."/components/com_osservicesbooking/".$p12_key_filename),
							'notasecret','http://oauth.net/grant_type/jwt/1.0/bearer',false,false
						)
					);
				}
				elseif($keyType == 2)
				{
					$client->setAuthConfig(JPATH_ROOT . '/components/com_osservicesbooking/' . $p12_key_filename);
					$client->addScope(Google_Service_Calendar::CALENDAR);
				}
			}
			catch (RuntimeException $e) {
				return 'Problem authenticating Google Calendar:'.$e->getMessage();
			}
			
			
			$service = new Google_Service_Calendar($client);
		
			//try {
			$service->events->delete($gcalendarid, $gcalendar_event_id);
			$db = Factory::getContainer()->get('db');
			$query = $db->getQuery(true)
				->update($db->quoteName('#__app_sch_order_items'))
				->set($db->quoteName('gcalendar_event_id') . ' = ' . $db->quote(''))
				->where($db->quoteName('id') . ' = ' . (int) $id);

			$db->setQuery($query);
			$db->execute();

		}
	}
	
	/**
	 * Check available date
	 *
	 * @param unknown_type $sid
	 * @param unknown_type $eid
	 * @param unknown_type $date
	 * @return unknown
	 */

	public static function checkAvailableDate($sid, $eid, $date)
	{
		$db       = Factory::getContainer()->get('db');
		$date_int = strtotime($date);
		$date     = date("Y-m-d", $date_int);
		$date_we  = date("N", $date_int);

		$db->setQuery("SELECT `is_day_off` FROM `#__app_sch_working_time` WHERE id = '$date_we'");
		$is_day_off = $db->loadResult();

		$db->setQuery("SELECT `is_day_off` FROM `#__app_sch_working_time_custom` 
					   WHERE `worktime_date` <= '$date' AND `worktime_date_to` >= '$date'");
		$custom_day_off = $db->loadResult();

		if ($custom_day_off !== null) {
			return $custom_day_off == 1;
		}

		return $is_day_off == 1;
	}

	
	public static function isEmployeeAvailableInSpecificDate($sid,$eid,$date)
	{
		$db = Factory::getContainer()->get('db');
		$date_int	  = strtotime($date);
		$date_in_week = date("D",$date_int);
		$date		  = date("Y-m-d", $date_int);
		$date_in_week = strtolower($date_in_week);
		$date_in_week = substr($date_in_week,0,2);
		
		$query = $db->getQuery(true);
		$query->select('count(id)')->from('#__app_sch_employee_service')->where('employee_id = "'.$eid.'" and service_id = "'.$sid.'" and `'.$date_in_week.'` = 1');
		$db->setQuery($query);
		$count = $db->loadResult();
		
		if($count == 0){
			return false;
		}else{
			return true;
		}
	}

	public static function checkTimeSlotsAvailable($sid,$eid,$date,$vid = 0)
    {
        global $mainframe;

        $config         = new JConfig();
        $offset         = $config->offset;
        date_default_timezone_set($offset);
        $db             = Factory::getContainer()->get('db');
        //check to see if employee work on this day
        $date_int       = strtotime($date);
		$date			= date("Y-m-d", $date_int);
        $date_in_week   = date("D",$date_int);
        $date_in_week   = strtolower($date_in_week);
        $date_in_week   = substr($date_in_week,0,2);

		if($vid > 0)
		{
			$vidSql = " and employee_id IN (Select employee_id from #__app_sch_employee_service where service_id = '$sid' and vid = '$vid')";
		}
		else
		{
			$vidSql = "";
		}

        $query          = $db->getQuery(true);
        $query->select('count(id)')->from('#__app_sch_employee_service')->where('employee_id = "'.$eid.'" and service_id = "'.$sid.'" and `'.$date_in_week.'` = 1 '.$vidSql.' and employee_id NOT IN (Select eid from #__app_sch_employee_rest_days where rest_date <= '.$date.' and rest_date_to >= '.$date.')' );

        $db->setQuery($query);
        $count          = $db->loadResult();
        if($count > 0)
        {
            $query      = $db->getQuery(true);
            $query->select("service_time_type");
            $query->from("#__app_sch_services");
            $query->where("id = '$sid'");
            $db->setQuery($query);
            $service_time_type = $db->loadResult();
            if($service_time_type == 0)
            {
                return self::checkNormalTimeSlots($sid,$eid,$date,$vid);
            }
            else
            {
                return self::checkCustomTimeSlots($sid,$eid,$date,$vid);
            }

        }
		else
		{
            return false;
        }
    }

	public static function checkTimeSlotsAvailables($services, $employees, $date, $vid = 0)
	{
		global $mainframe;
        $config         = new JConfig();
        $offset         = $config->offset;
        date_default_timezone_set($offset);
        $db             = Factory::getContainer()->get('db');
        //check to see if employee work on this day
        $date_int       = strtotime($date);
		$date			= date("Y-m-d", $date_int);
        $date_in_week   = date("D",$date_int);
        $date_in_week   = strtolower($date_in_week);
        $date_in_week   = substr($date_in_week,0,2);
		
		$db = Factory::getContainer()->get('db');
		$serviceIds = array_map(fn($service) => $db->quote($service->id), $services);
		if (empty($serviceIds)) {
			return false;
		}

		$vidSql = "";
		if ($vid > 0) {
			$vidSql = "AND a.employee_id IN (
				SELECT employee_id FROM `#__app_sch_employee_service` 
				WHERE service_id IN (" . implode(',', $serviceIds) . ") 
				AND vid = " . (int)$vid . ")";
		}

		
		$query = "SELECT a.employee_id, a.service_id 
			FROM `#__app_sch_employee_service` AS a
			INNER JOIN `#__app_sch_employee` AS b ON b.id = a.employee_id
			WHERE a.service_id IN (" . implode(',', $serviceIds) . ")
			AND a.$date_in_week = 1
			AND b.published = '1'
			AND a.employee_id NOT IN (
				SELECT eid FROM #__app_sch_employee_rest_days 
				WHERE rest_date <= " . $db->quote($date) . " 
				AND rest_date_to >= " . $db->quote($date) . "
			) $vidSql";

		$db->setQuery($query);
		$employees = $db->loadObjectList();

		foreach ($employees as $employee) {
			if (self::checkTimeSlotsAvailable($employee->service_id, $employee->employee_id, $date, $vid)) {
				return true;
			}
		}

		return false;

		return false;
	}
	/**
	 * Load time slots
	 *
	 * @param unknown_type $sid
	 * @param unknown_type $eid
	 * @param unknown_type $date
	 */
	public static function loadTimeSlots($sid,$eid,$date, $vid = 0, $id = 0)
	{
		global $mainframe;
		$config         = new JConfig();
		$offset         = $config->offset;
		date_default_timezone_set($offset);
		$db             = Factory::getContainer()->get('db');
		//check to see if employee work on this day
		$date_int       = strtotime($date);
		$date			= date("Y-m-d", $date_int);
		$date_in_week   = date("D",$date_int);
		$date_in_week   = strtolower($date_in_week);
		$date_in_week   = substr($date_in_week,0,2);
		
		if($vid > 0)
		{
			$vidSql = ' and vid = '.$vid;
		}
		else
		{
			$vidSql = '';
		}

		$query          = $db->getQuery(true);
		$query->select('count(id)')->from('#__app_sch_employee_service')->where('employee_id = "'.$eid.'" '.$vidSql.' and service_id = "'.$sid.'" and `'.$date_in_week.'` = 1');
		$db->setQuery($query);
		$count          = $db->loadResult();
		
		if($count > 0)
		{
			$query      = $db->getQuery(true);
			$query->select("service_time_type");
			$query->from("#__app_sch_services");
			$query->where("id = '$sid'");
			$db->setQuery($query);
			$service_time_type = $db->loadResult();
			//echo $service_time_type;
			if($service_time_type == 0)
			{
				self::loadNormalTimeSlots($sid,$eid,$date, $vid, $id);
			}
			else
			{
				self::loadCustomTimeSlots($sid,$eid,$date, $vid, $id);
			}
			
		}else{
			echo "<h3>".Text::_('OS_UNAVAILABLE')."</h3>";
		}
	}

    /**
     * Load Normal time slots
     *
     * @param unknown_type $sid
     * @param unknown_type $eid
     * @param unknown_type $date
    */

	//correct function//

	// Tạo hàm xử lý chung cho các loại break time
	public static function processBreakTime($db, $table, $fields, $conditions, $dateField, & $tempEmployee, & $breakTime) 
	{
		$query = $db->getQuery(true)
			->select($fields)
			->from($db->quoteName($table))
			->where($conditions);
		
		$db->setQuery($query);
		$results = $db->loadObjectList();
		
		foreach ($results as $result) {
			$start = strtotime($dateField . ' ' . $result->{$fields[0]});
			$end = strtotime($dateField . ' ' . $result->{$fields[1]});
			
			
			$temp = new stdClass();
			$temp->start_time = $start;
			$temp->end_time = $end;
			$temp->show = 0;
			$tempEmployee[] = $temp;
			
			
			$break = new stdClass();
			$break->start_time = $start;
			$break->end_time = $end;
			$breakTime[] = $break;
		}
		
		return [$tempEmployee, $breakTime];
	}

	public static function checkTimeslotReUse($employee, $service, $inctime, $end_booking_time, & $arr1, & $arr2, & $arr3)
	{
		global $configClass;
		if($employee->start_time < $inctime && $inctime < $employee->end_time && $inctime + $service->service_total*60 == $employee->end_time)
		{
			//echo "1";
			//echo date("H:i:s",$inctime)." - ".date("H:i:s",$employee->end_time);
			//echo "=> 1";
			//echo "<BR />";
			$arr1[] = $inctime;
			$bgcolor = $configClass['booked_timeslot_background'];
			$nolink = true;
		}
		elseif($employee->start_time > $inctime && $employee->start_time < $end_booking_time)
		{

			//echo "4";
			//echo date("H:i:s",$inctime)." - ".date("H:i:s",$employee->end_time);
			//echo "=> 2";
			//echo "<BR />";
			$arr2[] = $inctime;
			$bgcolor = $configClass['booked_timeslot_background'];
			$nolink = true;
		}
		elseif($employee->end_time > $inctime && $employee->end_time < $end_booking_time)
		{
			//echo "5";
			//echo date("H:i:s",$inctime)." - ".date("H:i:s",$employee->end_time);
			//echo "=> 3";
			//echo "<BR />";
			$arr2[] = $inctime;
			$bgcolor = $configClass['booked_timeslot_background'];
			$nolink = true;
		}
		elseif($employee->start_time > $inctime && $employee->end_time < $end_booking_time)
		{

			//echo "6";
			//echo date("H:i:s",$inctime)." - ".date("H:i:s",$employee->end_time);
			//echo "=> 4";
			//echo "<BR />";
			$arr2[] = $inctime;
			$bgcolor = $configClass['booked_timeslot_background'];
			$nolink = true;
		}
		elseif($employee->start_time < $inctime && $employee->end_time > $end_booking_time)
		{
			//echo "7";
			//echo date("H:i:s",$inctime)." - ".date("H:i:s",$employee->end_time);
			//echo "=> 5";
			//echo "<BR />";
			$arr2[] = $inctime;
			$bgcolor = $configClass['booked_timeslot_background'];
			$nolink = true;
		}
		elseif($employee->start_time == $inctime || $employee->end_time == $end_booking_time)
		{
			//echo "7";
			//echo date("H:i:s",$inctime)." - ".date("H:i:s",$employee->end_time);
			//echo "=> 6";
			//echo "<BR />";
			$arr2[] = $inctime;
			$bgcolor = $configClass['booked_timeslot_background'];
			$nolink = true;
		}
		
		else
			
		{
			//echo "8";
			$arr3[] = $inctime;
			$bgcolor = $configClass['timeslot_background'];
			$nolink = false;
		}

		return [$bgcolor, $nolink];
	}

    public static function checkNormalTimeSlots($sid,$eid,$date,$vid)
	{
        global $mainframe,$configClass,$mapClass;
        $option = "com_osservicesbooking";
        $realtime = HelperOSappscheduleCommon::getRealTime();
        $config = new JConfig();
        $offset = $config->offset;
        date_default_timezone_set($offset);

        $date_int		= strtotime($date);
        $date_in_week	= date("N",$date_int);
		$date			= date("Y-m-d", $date_int);
		$dateformat		= $date;
		$checkdate		= $date;
        $db = Factory::getContainer()->get('db');

		if($vid > 0)
		{
			$db->setQuery("Select * from #__app_sch_venues where id = '$vid'");
			$venue = $db->loadObject();
			$disable_booking_before = $venue->disable_booking_before;
			$number_date_before = $venue->number_date_before;
			$number_hour_before = $venue->number_hour_before;
			$disable_date_before = $venue->disable_date_before;
			if($disable_booking_before == 1)
			{
				$disable_time = strtotime(date("Y",$realtime)."-".date("m",$realtime)."-".date("d",$realtime)." 23:59:59");
			}
			elseif($disable_booking_before == 2)
            {
				$disable_time = $realtime + ($number_date_before-1)*24*3600 + $remain_time;
			}
			elseif($disable_booking_before  == 3)
            {
				$disable_time = strtotime($disable_date_before);
			}
			elseif($disable_booking_before == 4)
            {
				$disable_time = $realtime + $number_hour_before*3600;

			}

            if($disable_time > (int) strtotime($dateformat))
            {
                $dateformat  = date("Y-m-d", $disable_time);
            }

			$disable_booking_after = $venue->disable_booking_after;
			$number_date_after = $venue->number_date_after;
			$disable_date_after = $venue->disable_date_after ;
			if($disable_booking_after == 2)
			{
				$disable_time_after = $realtime + $number_date_after*24*3600;
			}
			elseif($disable_booking_after  == 3)
			{
				$disable_time_after = strtotime($disable_date_after);
			}
		}
		else
		{
			$disable_booking_after = 1;
			$disable_booking_before = 1;
		}
        
		$query = $db->getQuery(true)
			->select('a.start_time, a.end_time')
			->from('#__app_sch_order_items AS a')
			->join('INNER', '#__app_sch_orders AS b ON a.order_id = b.id')
			->where([
				'a.eid = ' . (int) $eid,
				'a.booking_date = ' . $db->quote($date),
				'b.order_status IN ("P","S","A")'
			]);
		if ($configClass['multiple_work'] == 1) {
			$query->where('a.sid = ' . (int) $sid);
		}
		$db->setQuery($query);
        $employees = $db->loadObjectList();
        $tempEmployee = [];
        if(count($employees) > 0){
            for($i=0;$i<count($employees);$i++)
            {
                $employee = $employees[$i];
				$tmp			  = new \stdClass();
                $tmp->start_time  = $employees[$i]->start_time;
                $tmp->end_time    = $employees[$i]->end_time;
				$tmp->show		  = 1;
				$tempEmployee[$i] = $tmp;
            }
        }

		$breakConfigs = [
			[
				'table' => '#__app_sch_employee_service_breaktime',
				'fields' => ['break_from', 'break_to'],
				'conditions' => [
					'sid = ' . (int) $sid,
					'eid = ' . (int) $eid,
					'date_in_week = ' . $db->quote($date_in_week)
				],
				'dateField' => $date
			],
			[
				'table' => '#__app_sch_custom_breaktime',
				'fields' => ['bstart', 'bend'],
				'conditions' => [
					'sid = ' . (int) $sid,
					'eid = ' . (int) $eid,
					'bdate = ' . $db->quote($checkdate)
				],
				'dateField' => $checkdate
			],
			[
				'table' => '#__app_sch_service_availability',
				'fields' => ['start_time', 'end_time'],
				'conditions' => [
					'sid = ' . (int) $sid,
					'avail_date = ' . $db->quote($checkdate)
				],
				'dateField' => $date,
				'fullDayField' => 'full_day'
			],
			[
				'table' => '#__app_sch_employee_busy_time',
				'fields' => ['busy_from', 'busy_to'],
				'conditions' => [
					'eid = ' . (int) $eid,
					'busy_date = ' . $db->quote($checkdate)
				],
				'dateField' => $date
			]
		];

		foreach ($breakConfigs as $config) {
			list($tempEmployee, $breakTime) = self::processBreakTime(
				$db,
				$config['table'],
				$config['fields'],
				$config['conditions'],
				$config['dateField'],
				$tempEmployee,
				$breakTime
			);
			
			if (isset($config['fullDayField'])) {
				foreach ($tempEmployee as $item) {
					if ($item->full_day == 1) {
						$item->start_time = strtotime($date . ' 00:00:01');
						$item->end_time = strtotime($date . ' 23:59:59');
					}
				}
			}
		}

        //print_r($tempEmployee);

        $db->setQuery("SELECT * FROM `#__app_sch_services` WHERE id = '$sid'");
        $service = $db->loadObject();
        $service_length  = $service->service_total;
        $service_total   = $service->service_total;
        $service_total_int = $service_total*60;

        $dateArr = explode("-",$date);
        $dateArr1[0] = $dateArr[2];
        $dateArr1[1] = $dateArr[1];
        $dateArr1[2] = $dateArr[0];
        $time = HelperOSappscheduleCalendar::getAvailableTime($option,$dateArr1);
        $starttimetoday  = strtotime($date." ".$time->start_time);
        $endtimetoday    = strtotime($date." ".$time->end_time);
        $cannotbookstart = $endtimetoday - $service_total_int;

        //$amount	 = $configClass['step_format']*60;

        $step_in_minutes = $service->step_in_minutes;
        if($step_in_minutes == 0)
		{
            $amount	 = $configClass['step_format']*60;
        }
		elseif($step_in_minutes == 1)
		{
            $amount  = $service_total_int;
        }
		else
		{
            $amount  = $step_in_minutes*60;
        }

        $j = 0;

        $str = "";

        for($inctime = $starttimetoday;$inctime<=$endtimetoday;$inctime = $inctime + $amount)
        {

            $start_booking_time = $inctime;
			//echo date("Y-m-d H:i", $start_booking_time);
			//echo "<BR />";
            $end_booking_time	= $inctime + $service_length*60;
            //Modify on 1st May to add the start time from break time
            foreach ($breakTime as $break)
            {
                if(($inctime >= $break->start_time) && ($inctime <= $break->end_time))
                {
                    $inctime = $break->end_time;
                    $start_booking_time = $inctime;
                    $end_booking_time	= $inctime + $service_length*60;
                }
            }

            $arr1 = [];
            $arr2 = [];
            $arr3 = [];

            if(count($tempEmployee) > 0)
            {
				foreach ($tempEmployee as $employee) 
				{
					$before_service = $employee->start_time - $service->service_total * 60;
					$after_service  = $employee->end_time + $service->service_total * 60;

					$isBooked = false;

					if (
						($employee->start_time < $inctime && $inctime < $employee->end_time && $inctime + $service->service_total * 60 == $employee->end_time) ||
						($employee->start_time > $inctime && $employee->start_time < $end_booking_time) ||
						($employee->end_time > $inctime && $employee->end_time < $end_booking_time) ||
						($employee->start_time > $inctime && $employee->end_time < $end_booking_time) ||
						($employee->start_time < $inctime && $employee->end_time > $end_booking_time) ||
						($employee->start_time == $inctime || $employee->end_time == $end_booking_time)
					) {
						$arr2[] = $inctime;
						$isBooked = true;
					} elseif ($inctime + $service->service_total * 60 == $employee->end_time) {
						$arr1[] = $inctime;
						$isBooked = true;
					} else {
						$arr3[] = $inctime;
					}

					$bgcolor = $isBooked ? $configClass['booked_timeslot_background'] : $configClass['timeslot_background'];
					$nolink  = $isBooked;
}

            }
            else
            {
                $arr3[] = $inctime;
                $bgcolor = $configClass['timeslot_background'];
                $nolink = false;
            }

            $bgcolor = "#7BA1EB"; // Màu mặc định
			$nolink = false;

			if ($inctime + $service->service_total * 60 > $endtimetoday) {
				$bgcolor = "gray";
				$nolink = true;
			} 

			elseif ($configClass['multiple_work'] == 0 && !OSBHelper::checkMultipleEmployees($sid, $eid, $start_booking_time, $end_booking_time)) {
				$bgcolor = "gray";
				$nolink = true;
			} 			
			elseif ($date[2] == date("Y", $realtime) && $date[1] == intval(date("m", $realtime)) && $date[0] == intval(date("d", $realtime)) && $inctime <= $realtime) {
				$bgcolor = "gray";
				$nolink = true;
			} 
			
			elseif (in_array($inctime, $arr2)) {
				$bgcolor = "gray";
				$nolink = true;
			} 
			elseif (in_array($inctime, $arr1)) {
				$bgcolor = "#FA4876";
				$nolink = true;
			}

			
			//echo $bgcolor;

			if($disable_booking_before >= 1)
			{
				if($inctime < $disable_time)
				{
					$bgcolor = $configClass['booked_timeslot_background'];
					$nolink  = true;
				}
			}
			//echo date("H:i", $inctime). " - ".$bgcolor;
			if($disable_booking_after > 1)
			{
				if($inctime > $disable_time_after){
					$bgcolor = $configClass['booked_timeslot_background'];
					$nolink  = true;
				}
			}
            
            if($end_booking_time <= $endtimetoday)
            {
                if(!$nolink)
				{
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Load Custom time slots
     *
     * @param unknown_type $sid
     * @param unknown_type $eid
     * @param unknown_type $date
     */
    public static function checkCustomTimeSlots($sid,$eid,$date)
	{
        global $mainframe,$configClass;
        $option			= "com_osservicesbooking";
        $config			= new JConfig();
        $offset			= $config->offset;
        date_default_timezone_set($offset);
        $realtime		= HelperOSappscheduleCommon::getRealTime();
        $db				= Factory::getContainer()->get('db');

        $date_int		= strtotime($date);
		$date			= date("Y-m-d", $date_int);
        $date_in_week	= date("N",$date_int);
		$checkdate		= $date;
		$breakTime		= [];
	
		if($vid > 0)
		{
			$db->setQuery("Select * from #__app_sch_venues where id = '$vid'");
			$venue = $db->loadObject();
			$disable_booking_before = $venue->disable_booking_before;
			$number_date_before = $venue->number_date_before;
			$number_hour_before = $venue->number_hour_before;
			$disable_date_before = $venue->disable_date_before;
			if($disable_booking_before == 1)
			{
				$disable_time = strtotime(date("Y",$realtime)."-".date("m",$realtime)."-".date("d",$realtime)." 23:59:59");
			}
			elseif($disable_booking_before == 2)
            {
				$disable_time = $realtime + ($number_date_before-1)*24*3600 + $remain_time;
			}
			elseif($disable_booking_before  == 3)
            {
				$disable_time = strtotime($disable_date_before);
			}
			elseif($disable_booking_before == 4)
            {
				$disable_time = $realtime + $number_hour_before*3600;

			}

            if($disable_time > (int) strtotime($dateformat))
            {
                $date[2]     = date("Y", $disable_time);
                $date[1]     = date("m", $disable_time);
                $date[0]     = date("d", $disable_time);
                $dateformat  = date("Y-m-d", $disable_time);
            }

			$disable_booking_after = $venue->disable_booking_after;
			$number_date_after = $venue->number_date_after;
			$disable_date_after = $venue->disable_date_after ;
			if($disable_booking_after == 2)
			{
				$disable_time_after = $realtime + $number_date_after*24*3600;
			}
			elseif($disable_booking_after  == 3)
			{
				$disable_time_after = strtotime($disable_date_after);
			}
		}
		else
		{
			$disable_booking_after = 1;
			$disable_booking_before = 1;
		}
		
        $query = $db->getQuery(true)
			->select('a.start_time, a.end_time')
			->from('#__app_sch_order_items AS a')
			->join('INNER', '#__app_sch_orders AS b ON a.order_id = b.id')
			->where([
				'a.eid = ' . (int) $eid,
				'a.booking_date = ' . $db->quote($date),
				'b.order_status IN ("P","S","A")'
			]);
		if ($configClass['multiple_work'] == 1) {
			$query->where('a.sid = ' . (int) $sid);
		}
		$db->setQuery($query);

        $employees = $db->loadObjectList();
        $tempEmployee = [];
        if(count($employees) > 0)
        {
            for($i=0;$i<count($employees);$i++)
            {
                $employee		  = $employees[$i];
				$tmp			  = new \stdClass();
                $tmp->start_time  = $employees[$i]->start_time;
				$tmp->end_time    = $employees[$i]->end_time;
				$tmp->show		  = 1;
                $tempEmployee[$i] = $tmp;
            }
        }

		$breakConfigs = [
			[
				'table' => '#__app_sch_employee_service_breaktime',
				'fields' => ['break_from', 'break_to'],
				'conditions' => [
					'sid = ' . (int) $sid,
					'eid = ' . (int) $eid,
					'date_in_week = ' . $db->quote($date_in_week)
				],
				'dateField' => $date
			],
			[
				'table' => '#__app_sch_custom_breaktime',
				'fields' => ['bstart', 'bend'],
				'conditions' => [
					'sid = ' . (int) $sid,
					'eid = ' . (int) $eid,
					'bdate = ' . $db->quote($checkdate)
				],
				'dateField' => $checkdate
			],
			[
				'table' => '#__app_sch_service_availability',
				'fields' => ['start_time', 'end_time'],
				'conditions' => [
					'sid = ' . (int) $sid,
					'avail_date = ' . $db->quote($checkdate)
				],
				'dateField' => $date,
				'fullDayField' => 'full_day'
			],
			[
				'table' => '#__app_sch_employee_busy_time',
				'fields' => ['busy_from', 'busy_to'],
				'conditions' => [
					'eid = ' . (int) $eid,
					'busy_date = ' . $db->quote($checkdate)
				],
				'dateField' => $date
			]
		];

		foreach ($breakConfigs as $config) {
			list($tempEmployee, $breakTime) = self::processBreakTime(
				$db,
				$config['table'],
				$config['fields'],
				$config['conditions'],
				$config['dateField'],
				$tempEmployee,
				$breakTime
			);
			
			// Xử lý riêng cho full day
			if (isset($config['fullDayField'])) {
				foreach ($tempEmployee as $item) {
					if ($item->full_day == 1) {
						$item->start_time = strtotime($date . ' 00:00:01');
						$item->end_time = strtotime($date . ' 23:59:59');
					}
				}
			}
		}

		//print_r($tempEmployee);

        $db->setQuery("SELECT * FROM `#__app_sch_services` WHERE id = '".(int)$sid."'");
        $service = $db->loadObject();
        $service_length  = $service->service_total;
        $service_total   = $service->service_total;
        $service_total_int = $service_total*60;

        $dateArr = explode("-",$date);
        $dateArr1[0] = $dateArr[2];
        $dateArr1[1] = $dateArr[1];
        $dateArr1[2] = $dateArr[0];

        $time = HelperOSappscheduleCalendar::getAvailableTime($option,$dateArr1);
        $starttimetoday  = strtotime($date." ".$time->start_time);
        $endtimetoday    = strtotime($date." ".$time->end_time);
        $cannotbookstart = $endtimetoday - $service_total_int;

        $amount	 = $configClass['step_format']*60;
        
		$query = $db->getQuery(true)
			->select('a.*')
			->from($db->quoteName('#__app_sch_custom_time_slots', 'a'))
			->join(
				'INNER',
				$db->quoteName('#__app_sch_custom_time_slots_relation', 'b') . 
				' ON ' . $db->quoteName('a.id') . ' = ' . $db->quoteName('b.time_slot_id')
			)
			->where([
				$db->quoteName('a.sid') . ' = ' . (int) $sid,
				$db->quoteName('b.date_in_week') . ' = ' . $db->quote($date_in_week)
			])
			->order($db->quoteName('a.start_hour'))
			->order($db->quoteName('a.start_min'));

		$db->setQuery($query);
		$rows = $db->loadObjectList();

        $j = 0;
        $str = "";
        for($i=0;$i<count($rows);$i++)
        {
            $row            = $rows[$i];
            $start_hour     = $row->start_hour;
            if($start_hour < 10){
                $start_hour = "0".$start_hour;
            }
            $start_min = $row->start_min;
            if($start_min < 10){
                $start_min = "0".$start_min;
            }

            $start_time     = $dateArr1[2]."-".$dateArr1[1]."-".$dateArr1[0]." ".$start_hour.":".$start_min.":00";
            $start_time_int = strtotime($start_time);
			//echo $start_time.' - '.date("H:i:s",$start_time_int);
			//echo "<BR />";
			
            $end_hour       = $row->end_hour;
            if($end_hour < 10){
                $end_hour   = "0".$end_hour;
            }
            $end_min = $row->end_min;
            if($end_min < 10){
                $end_min    = "0".$end_min;
            }

            $end_time       = $dateArr1[2]."-".$dateArr1[1]."-".$dateArr1[0]." ".$end_hour.":".$end_min.":00";
            $end_time_int   = strtotime($end_time);

            // Sử dụng Query Builder để tạo truy vấn an toàn
			$query->clear()->select('SUM(' . $db->quoteName('a.nslots') . ') AS ' . $db->quoteName('nslots'))
				->from($db->quoteName('#__app_sch_order_items', 'a'))
				->join(
					'INNER', 
					$db->quoteName('#__app_sch_orders', 'b') . ' ON ' . $db->quoteName('b.id') . ' = ' . $db->quoteName('a.order_id')
				)
				->where([
					$db->quoteName('a.start_time') . ' = ' . (int)$start_time_int,
					$db->quoteName('a.end_time') . ' = ' . (int)$end_time_int,
					$db->quoteName('a.sid') . ' = ' . (int)$sid,
					$db->quoteName('a.eid') . ' = ' . (int)$eid
				])
				->where($db->quoteName('b.order_status') . ' IN (' . $db->quote('P') . ',' . $db->quote('S') . ',' . $db->quote('A') . ')');

			$db->setQuery($query);
			
            //$count = $db->loadResult();
            $nslotsbooked = $db->loadObject();
            $count = intval($nslotsbooked->nslots);

			
			//echo $date.' '.$count.' '.$db->getQuery();
			//echo "<BR />";
            $temp_start_hour = $row->start_hour;
            $temp_start_min  = $row->start_min;
            $temp_end_hour 	 = $row->end_hour;
            $temp_end_min    = $row->end_min;

            // Truy vấn 1: Lấy tổng số slot từ cấu hình khung giờ
			$query->clear()->select($db->quoteName('nslots'))
				->from($db->quoteName('#__app_sch_custom_time_slots'))
				->where([
					$db->quoteName('sid') . ' = ' . $db->quote($service->id),
					$db->quoteName('start_hour') . ' = ' . $db->quote($temp_start_hour),
					$db->quoteName('start_min') . ' = ' . $db->quote($temp_start_min),
					$db->quoteName('end_hour') . ' = ' . $db->quote($temp_end_hour),
					$db->quoteName('end_min') . ' = ' . $db->quote($temp_end_min)
				]);

			$db->setQuery($query);
			$nslots = $db->loadResult();

			// Truy vấn 2: Lấy tổng số slot đã đặt tạm thời
			$query->clear()->select('SUM(' . $db->quoteName('a.nslots') . ') AS ' . $db->quoteName('bnslots'))
				->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
				->join(
					'INNER',
					$db->quoteName('#__app_sch_temp_orders', 'b') . ' ON ' . 
					$db->quoteName('a.order_id') . ' = ' . $db->quoteName('b.id')
				)
				->where([
					$db->quoteName('a.sid') . ' = ' . (int)$sid,
					$db->quoteName('a.eid') . ' = ' . (int)$eid,
					$db->quoteName('a.start_time') . ' = ' . (int)$start_time_int,
					$db->quoteName('a.end_time') . ' = ' . (int)$end_time_int
				]);

			$db->setQuery($query);
			$bslots = $db->loadObject();
			$count_book = $bslots->bnslots;

			// Tính toán số slot còn trống
			$avail = $nslots - $count - $count_book;

            if($avail <= 0)
			{
                $bgcolor = "gray";
                $nolink = true;
            }
			else
			{
				if($configClass['disable_timeslot'] == 1 && $count + $count_book > 0)
				{
					$bgcolor = "gray";
					$nolink = true;
				}
				else
				{
					$bgcolor = "#7BA1EB";
					$nolink = false;
				}
            }
            if($configClass['multiple_work'] == 0)
            {
                if(!OSBHelper::checkMultipleEmployees($sid,$eid,$start_time_int,$end_time_int))
                {
                    $bgcolor = "gray";
                    $nolink  = true;
                }
            }

            if(($dateArr1[2] == date("Y",$realtime) && ($dateArr1[1] == intval(date("m",$realtime))) && ($dateArr1[0] == intval(date("d",$realtime))))){
                //today
                if($start_time_int <= $realtime)
                {
                    $bgcolor = "gray";
                    $nolink  = true;
                }
            }

            if(count($tempEmployee) > 0)
            {
                //print_r($tempEmployee);
                foreach ($tempEmployee as $employee) {
					$before_service = $employee->start_time;
					$after_service  = $employee->end_time;

					// Các điều kiện kiểm tra khoảng thời gian chồng lấn
					if (
						($employee->start_time < $start_time_int && $end_time_int < $employee->end_time) || // Trường hợp 1
						($employee->start_time > $start_time_int && $employee->start_time < $end_time_int) || // Trường hợp 2
						($employee->end_time > $start_time_int && $employee->end_time < $end_time_int) || // Trường hợp 3
						($employee->start_time <= $start_time_int && $employee->end_time > $end_time_int) || // Trường hợp 4
						($employee->start_time < $start_time_int && $employee->end_time >= $end_time_int) // Trường hợp 5
					) {
						if ($avail <= 0 || $employee->show == 0) {
							$bgcolor = "gray";
							$nolink = true;
						}
					} elseif ($end_time_int <= $employee->start_time) {
						if ($bgcolor !== "gray") {
							$bgcolor = $configClass['timeslot_background'];
							$nolink = false;
						}
					} else {
						if ($bgcolor !== "gray") {
							$bgcolor = $configClass['timeslot_background'];
							$nolink = false;
						}
					}
				}
            }
			
			//echo $bgcolor;

			if($disable_booking_before >= 1)
			{
				if($inctime < $disable_time)
				{
					$bgcolor = $configClass['booked_timeslot_background'];
					$nolink  = true;
				}
			}
			//echo date("H:i", $inctime). " - ".$bgcolor;
			if($disable_booking_after > 1)
			{
				if($inctime > $disable_time_after){
					$bgcolor = $configClass['booked_timeslot_background'];
					$nolink  = true;
				}
			}
            
            if(($nolink && $configClass['show_occupied'] == 1) || !$nolink)
            {
                if($end_time_int <= $endtimetoday && $start_time_int >= $starttimetoday)
                {
                    $j++;
                    if(!$nolink)
                    {
                        return true;
                    }
                }
            }
        }
    }
	
	/**
	 * Load Normal time slots
	 *
	 * @param unknown_type $sid
	 * @param unknown_type $eid
	 * @param unknown_type $date
	 */
	public static function loadNormalTimeSlots($sid,$eid,$date,$vid, $id = 0)
	{
		global $mainframe,$configClass,$mapClass;
        $option = "com_osservicesbooking";
		$realtime = HelperOSappscheduleCommon::getRealTime();
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);	
		
		if(Factory::getApplication()->isClient('administrator'))
		{
			$type = "checkbox";
		}
		else
		{
			$type = "radio";
		}

		$date_int = strtotime($date);
		$date	  = date("Y-m-d", $date_int);
		$date_in_week = date("N",$date_int);
		
		$db = Factory::getContainer()->get('db');

		if($id > 0)
		{
			$db->setQuery("Select * from #__app_sch_order_items where id = '$id'");
			$booked_item = $db->loadObject();
		}

		$query = $db->getQuery(true)
			->select('a.start_time, a.end_time')
			->from('#__app_sch_order_items AS a')
			->join('INNER', '#__app_sch_orders AS b ON a.order_id = b.id')
			->where([
				'a.eid = ' . (int) $eid,
				'a.booking_date = ' . $db->quote($date),
				'b.order_status IN ("P","S","A")'
			]);
		if ($configClass['multiple_work'] == 1) {
			$query->where('a.sid = ' . (int) $sid);
		}
		$db->setQuery($query);
		$employees = $db->loadObjectList();
		$tempEmployee = [];
		if(count($employees) > 0)
		{
			for($i=0;$i<count($employees);$i++)
			{
				$employee = $employees[$i];
				$tmp			  = new \stdClass();
				$tmp->start_time = $employees[$i]->start_time;
				$tmp->end_time   = $employees[$i]->end_time;
				$tempEmployee[$i] = $tmp;
			}
		}

		$breakConfigs = [
			[
				'table' => '#__app_sch_employee_service_breaktime',
				'fields' => ['break_from', 'break_to'],
				'conditions' => [
					'sid = ' . (int) $sid,
					'eid = ' . (int) $eid,
					'date_in_week = ' . $db->quote($date_in_week)
				],
				'dateField' => $date
			],
			[
				'table' => '#__app_sch_custom_breaktime',
				'fields' => ['bstart', 'bend'],
				'conditions' => [
					'sid = ' . (int) $sid,
					'eid = ' . (int) $eid,
					'bdate = ' . $db->quote($date)
				],
				'dateField' => $date
			],
			[
				'table' => '#__app_sch_service_availability',
				'fields' => ['start_time', 'end_time'],
				'conditions' => [
					'sid = ' . (int) $sid,
					'avail_date = ' . $db->quote($date)
				],
				'dateField' => $date,
				'fullDayField' => 'full_day'
			],
			[
				'table' => '#__app_sch_employee_busy_time',
				'fields' => ['busy_from', 'busy_to'],
				'conditions' => [
					'eid = ' . (int) $eid,
					'busy_date = ' . $db->quote($date)
				],
				'dateField' => $date
			]
		];

		foreach ($breakConfigs as $config) {
			list($tempEmployee, $breakTime) = self::processBreakTime(
				$db,
				$config['table'],
				$config['fields'],
				$config['conditions'],
				$config['dateField'],
				$tempEmployee,
				$breakTime
			);
			
			// Xử lý riêng cho full day
			if (isset($config['fullDayField'])) {
				foreach ($tempEmployee as $item) {
					if ($item->full_day == 1) {
						$item->start_time = strtotime($date . ' 00:00:01');
						$item->end_time = strtotime($date . ' 23:59:59');
					}
				}
			}
		}
		//print_r($tempEmployee);
		
		$db->setQuery("SELECT * FROM #__app_sch_services WHERE id = '$sid'");
		$service = $db->loadObject();
		$service_length  = $service->service_total;
		$service_total   = $service->service_total;
		$service_total_int = $service_total*60;

		$dateArr = explode("-",$date);
		$dateArr1[0] = $dateArr[2];
		$dateArr1[1] = $dateArr[1];
		$dateArr1[2] = $dateArr[0];
		$time = HelperOSappscheduleCalendar::getAvailableTime($option,$dateArr1);
		if($vid > 0)
		{
			$db->setQuery("Select * from #__app_sch_venues where id = '$vid'");
			$venue = $db->loadObject();
		    $start_hour  = $venue->opening_hour;
		    $start_min   = $venue->opening_minute;
		    if($start_hour > 0)
		    {
		        $time->start_time = $start_hour.":".$start_min.":00";
            }
        }
		$starttimetoday  = strtotime($date." ".$time->start_time);
		$endtimetoday    = strtotime($date." ".$time->end_time);
		$cannotbookstart = $endtimetoday - $service_total_int;

		//$amount	 = $configClass['step_format']*60;

		$step_in_minutes = $service->step_in_minutes;
		if($step_in_minutes == 0){
			$amount	 = $configClass['step_format']*60;
		}elseif($step_in_minutes == 1){
			$amount  = $service_total_int;
		}else{
			$amount  = $step_in_minutes*60;
		}
		?>
		<div class="time-slots-container">
		<?php
		$displayedSlots = 0;
		$selectedOptions = "";
		
		for($inctime = $starttimetoday; $inctime <= $endtimetoday; $inctime = $inctime + $amount) {
			
			$start_booking_time = $inctime;
			$end_booking_time = $inctime + $service_length * 60;
			
			// Xử lý break time
			foreach ($breakTime as $break) {
				if(($inctime >= $break->start_time) && ($inctime <= $break->end_time)) {
					$inctime = $break->end_time;
					$start_booking_time = $inctime;
					$end_booking_time = $inctime + $service_length * 60;
				}
			}

			$arr1 = [];
			$arr2 = [];
			$arr3 = [];
			
			// Xác định trạng thái slot
			$slotClass = 'available';
			$isBookable = true;

			// Kiểm tra nhân viên
			if(count($tempEmployee) > 0) {
				foreach ($tempEmployee as $employee) {
					$before_service = $employee->start_time - $service->service_total * 60;
					$after_service = $employee->end_time + $service->service_total * 60;

					if (
						($employee->start_time < $inctime && $inctime < $employee->end_time && $inctime + $service->service_total * 60 == $employee->end_time) ||
						($employee->start_time > $inctime && $employee->start_time < $end_booking_time) ||
						($employee->end_time > $inctime && $employee->end_time < $end_booking_time) ||
						($employee->start_time > $inctime && $employee->end_time < $end_booking_time) ||
						($employee->start_time < $inctime && $employee->end_time > $end_booking_time) ||
						($employee->start_time == $inctime || $employee->end_time == $end_booking_time)
					) {
						$arr2[] = $inctime;
						$slotClass = 'unavailable';
						$isBookable = false;
					} else {
						$arr3[] = $inctime;
						$slotClass = 'available';
						$isBookable = true;
					}
				}
			} else {
				$arr3[] = $inctime;
				$slotClass = 'available';
				$isBookable = true;
			}

			$isGrayedOut = false;
			
			// Kiểm tra thời gian vượt quá giới hạn
			if($inctime + $service->service_total * 60 > $endtimetoday) {
				$slotClass = 'unavailable';
				$isBookable = false;
				$isGrayedOut = true;
			}
			
			// Kiểm tra multiple work
			if($configClass['multiple_work'] == 0) {
				if(!OSBHelper::checkMultipleEmployees($sid, $eid, $start_booking_time, $end_booking_time)) {
					$slotClass = 'unavailable';
					$isBookable = false;
				}
			}
			
			// Kiểm tra thời gian đã qua (hôm nay)
			if(($date[2] == date("Y", $realtime) && 
				($date[1] == intval(date("m", $realtime))) && 
				($date[0] == intval(date("d", $realtime))))) {
				if($inctime <= $realtime) {
					$slotClass = 'unavailable';
					$isBookable = false;
					$isGrayedOut = true;
				}
			}
			
			// Xác định màu sắc cuối cùng
			if(!$isGrayedOut) {
				if(in_array($inctime, $arr2)) {
					$slotClass = 'unavailable';
					$isBookable = false;
				} elseif(in_array($inctime, $arr1)) {
					$slotClass = 'occupied';
					$isBookable = false;
				} else {
					$slotClass = 'available';
					$isBookable = true;
				}
			}
			
			// Hiển thị slot nếu thỏa mãn điều kiện
			if($end_booking_time <= $endtimetoday) {
				$displayedSlots++;
				
				// Kiểm tra selected state
				$checked = "";
				$selected = "";
				if($id > 0 && $booked_item->start_time == $inctime && $booked_item->end_time == $end_booking_time) {
					$checked = "checked";
					$selected = "selected";
				}
				?>
				
				<div class="time-slot <?php echo $slotClass; ?>">
					<?php if($isBookable): ?>
						<?php
						$text = Text::_('OS_BOOK_THIS_EMPLOYEE_FROM')."[".date($configClass['date_time_format'], $inctime)."] to [".date($configClass['date_time_format'], $end_booking_time)."]";
						?>
						<input type="<?php echo $type; ?>" <?php echo $checked; ?> 
							name="<?php echo $eid?>[]" 
							id="<?php echo $eid?>_<?php echo $inctime?>" 
							onclick="javascript:addBackendBooking('<?php echo $eid?>_<?php echo $inctime?>','<?php echo $inctime?>','<?php echo $end_booking_time;?>');"
							style="margin-bottom: 8px;"
							title="<?php echo $text; ?>">
						<?php
						$selectedOptions .= "<option value='".$inctime."-".$end_booking_time."' ".$selected.">".$inctime."</option>";
						?>
					<?php else: ?>
						<div class="occupied-text"><?php echo Text::_('OS_OCCUPIED')?></div>
					<?php endif; ?>
					
					<div class="time-display">
						<?php 
						echo date($configClass['time_format'], $inctime);
						echo " - ";
						echo date($configClass['time_format'], $end_booking_time);
						?>
					</div>
				</div>
				
				<?php
			}
		}
		?>
	</div>

	<div style="display: none;">
		<select name="selected_timeslots[]" id="selected_timeslots" multiple>
			<?php echo $selectedOptions; ?>
		</select>
	</div>

		<?php
	}
	
	
	/**
	 * Load Custom time slots
	 *
	 * @param unknown_type $sid
	 * @param unknown_type $eid
	 * @param unknown_type $date
	 */
	public static function loadCustomTimeSlots($sid,$eid,$date, $vid, $id = 0)
	{
		global $mainframe,$configClass;
        $option = "com_osservicesbooking";
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
        $realtime = HelperOSappscheduleCommon::getRealTime();
		$tempEmployee = [];
		if(Factory::getApplication()->isClient('administrator'))
		{
			$type = "checkbox";
		}
		else
		{
			$type = "radio";
		}

		$db = Factory::getContainer()->get('db');
		if($id > 0)
		{
			$db->setQuery("Select * from #__app_sch_order_items where id = '$id'");
			$booked_item = $db->loadObject();
		}
		$date_int = strtotime($date);
		$date	  = date("Y-m-d", $date_int);
		$date_in_week = date("N",$date_int);

		// 1. Truy vấn thời gian nghỉ tùy chỉnh
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__app_sch_custom_breaktime'))
			->where([
				$db->quoteName('sid') . ' = ' . (int)$sid,
				$db->quoteName('eid') . ' = ' . (int)$eid,
				$db->quoteName('bdate') . ' = ' . $db->quote($date)
			]);

		$db->setQuery($query);
		$customs = $db->loadObjectList();


		if (!empty($customs)) {
			foreach ($customs as $custom) {
				$tmp = new \stdClass();
				$tmp->start_time = strtotime($date . " " . $custom->bstart);
				$tmp->end_time = strtotime($date . " " . $custom->bend);
				$tmp->show = 0;
				$tempEmployee[] = $tmp;
			}
		}

		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_employee_busy_time'))
			->where([
				$db->quoteName('eid') . ' = ' . (int)$eid,
				$db->quoteName('busy_date') . ' = ' . $db->quote($date)
			]);

		$db->setQuery($query);
		$customs = $db->loadObjectList();

		if (!empty($customs)) {
			foreach ($customs as $custom) {
				$tmp = new \stdClass();
				$tmp->start_time = strtotime($date . " " . $custom->busy_from);
				$tmp->end_time = strtotime($date . " " . $custom->busy_to);
				$tmp->show = 0;
				$tempEmployee[] = $tmp;
			}
		}

		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_service_availability'))
			->where([
				$db->quoteName('sid') . ' = ' . (int)$sid,
				$db->quoteName('avail_date') . ' = ' . $db->quote($date)
			]);

		$db->setQuery($query);
		$unavailable_values = $db->loadObjectList();

		if (!empty($unavailable_values)) {
			foreach ($unavailable_values as $employee) {
				$tmp = new \stdClass();
				if ($employee->full_day == 1) {
					$tmp->start_time = strtotime($date . " 00:00:01");
					$tmp->end_time = strtotime($date . " 23:59:59");
				} else {
					$tmp->start_time = strtotime($date . " " . $employee->start_time);
					$tmp->end_time = strtotime($date . " " . $employee->end_time);
				}
				$tmp->show = 0;
				$tempEmployee[] = $tmp;
			}
		}

		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_employee_service_breaktime'))
			->where([
				$db->quoteName('sid') . ' = ' . (int)$sid,
				$db->quoteName('eid') . ' = ' . (int)$eid,
				$db->quoteName('date_in_week') . ' = ' . $db->quote($date_in_week)
			]);

		$db->setQuery($query);
		$breaks = $db->loadObjectList();


		foreach ($breaks as $break) {
			$break_time_start = $date . " " . $break->break_from;
			$break_time_sint = strtotime($break_time_start);
			$break_time_end = $date . " " . $break->break_to;
			$break_time_eint = strtotime($break_time_end);
			
			$tmp = new \stdClass();
			$tmp->start_time = $break_time_sint;
			$tmp->end_time = $break_time_eint;
			$tmp->show = 0;
			$tempEmployee[] = $tmp;
		}
		
		$db->setQuery("SELECT * FROM #__app_sch_services WHERE id = '$sid'");
		$service = $db->loadObject();
		$service_length  = $service->service_total;
		$service_total   = $service->service_total;
		$service_total_int = $service_total*60;

		$dateArr = explode("-",$date);
		$dateArr1[0] = $dateArr[2];
		$dateArr1[1] = $dateArr[1];
		$dateArr1[2] = $dateArr[0];
		
		$time = HelperOSappscheduleCalendar::getAvailableTime($option,$dateArr1);
		if($vid > 0)
		{
			$db->setQuery("Select * from #__app_sch_venues where id = '$vid'");
			$venue = $db->loadObject();
		    $start_hour  = $venue->opening_hour;
		    $start_min   = $venue->opening_minute;
		    if($start_hour > 0)
		    {
		        $time->start_time = $start_hour.":".$start_min.":00";
            }
        }
		$starttimetoday  = strtotime($date." ".$time->start_time);
		$endtimetoday    = strtotime($date." ".$time->end_time);
		$cannotbookstart = $endtimetoday - $service_total_int;

		$amount	 = $configClass['step_format']*60;

		$query->clear()
			->select('t.*')
			->from('#__app_sch_custom_time_slots AS t')
			->innerJoin('#__app_sch_custom_time_slots_relation AS r ON t.id = r.time_slot_id')
			->where('t.sid = ' . (int)$sid)
			->where('r.date_in_week = ' . $db->quote($date_in_week))
			->order('t.start_hour, t.start_min');

		$db->setQuery($query);
		$rows = $db->loadObjectList();

		?>
		<div class="time-slots-container">
		<?php
		$displayedSlots = 0;
		$selectedOptions = "";
		
		for($i = 0; $i < count($rows); $i++) {
			// Cấu hình timezone
			$config = new JConfig();
			$offset = $config->offset;
			date_default_timezone_set($offset);
			
			$row = $rows[$i];
			
			// Format thời gian bắt đầu
			$start_hour = str_pad($row->start_hour, 2, '0', STR_PAD_LEFT);
			$start_min = str_pad($row->start_min, 2, '0', STR_PAD_LEFT);
			$start_time = $dateArr1[2]."-".$dateArr1[1]."-".$dateArr1[0]." ".$start_hour.":".$start_min.":00";
			$start_time_int = strtotime($start_time);
			
			// Format thời gian kết thúc
			$end_hour = str_pad($row->end_hour, 2, '0', STR_PAD_LEFT);
			$end_min = str_pad($row->end_min, 2, '0', STR_PAD_LEFT);
			$end_time = $dateArr1[2]."-".$dateArr1[1]."-".$dateArr1[0]." ".$end_hour.":".$end_min.":00";
			$end_time_int = strtotime($end_time);
			
			// Truy vấn số slot đã đặt
			$query->clear()
				->select('SUM(a.nslots) AS nslots')
				->from('#__app_sch_order_items AS a')
				->innerJoin('#__app_sch_orders AS b ON b.id = a.order_id')
				->where('b.order_status IN ("P", "S", "A")')
				->where('a.start_time = ' . $db->quote($start_time_int))
				->where('a.end_time = ' . $db->quote($end_time_int))
				->where('a.sid = ' . (int)$sid)
				->where('a.eid = ' . (int)$eid);
			
			$db->setQuery($query);
			$nslotsbooked = $db->loadObject();
			$bookedCount = intval($nslotsbooked->nslots);
			
			// Truy vấn tổng số slot
			$query->clear()
				->select('nslots')
				->from('#__app_sch_custom_time_slots')
				->where($db->quoteName('sid') . ' = ' . $db->quote($service->id))
				->where($db->quoteName('start_hour') . ' = ' . $db->quote($row->start_hour))
				->where($db->quoteName('start_min') . ' = ' . $db->quote($row->start_min))
				->where($db->quoteName('end_hour') . ' = ' . $db->quote($row->end_hour))
				->where($db->quoteName('end_min') . ' = ' . $db->quote($row->end_min));
			
			$db->setQuery($query);
			$totalSlots = $db->loadResult();
			
			// Truy vấn slot tạm thời
			$query->clear()
				->select('SUM(' . $db->quoteName('a.nslots') . ') AS ' . $db->quoteName('bnslots'))
				->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
				->join('INNER', $db->quoteName('#__app_sch_temp_orders', 'b') . ' ON ' . $db->quoteName('a.order_id') . ' = ' . $db->quoteName('b.id'))
				->where($db->quoteName('a.sid') . ' = ' . (int)$sid)
				->where($db->quoteName('a.eid') . ' = ' . (int)$eid)
				->where($db->quoteName('a.start_time') . ' = ' . $db->quote($start_time_int))
				->where($db->quoteName('a.end_time') . ' = ' . $db->quote($end_time_int));
			
			$db->setQuery($query);
			$tempSlots = $db->loadObject();
			$tempCount = $tempSlots->bnslots;
			
			$availableSlots = $totalSlots - $bookedCount - $tempCount;
			
			// Xác định trạng thái slot
			$slotClass = 'available';
			$isBookable = true;
			
			if($availableSlots <= 0) {
				$slotClass = 'occupied';
				$isBookable = false;
			}
			
			// Kiểm tra multiple work
			if($configClass['multiple_work'] == 0) {
				if(!OSBHelper::checkMultipleEmployees($sid, $eid, $start_time_int, $end_time_int)) {
					$slotClass = 'unavailable';
					$isBookable = false;
				}
			}
			
			// Kiểm tra thời gian đã qua
			if(($dateArr1[2] == date("Y", $realtime) && 
				$dateArr1[1] == intval(date("m", $realtime)) && 
				$dateArr1[0] == intval(date("d", $realtime)))) {
				if($start_time_int <= $realtime) {
					$slotClass = 'unavailable';
					$isBookable = false;
				}
			}
			
			// Kiểm tra nhân viên
			if(count((array)$tempEmployee) > 0) {
				foreach ($tempEmployee as $employee) {
					$employeeStartTime = $employee->start_time;
					$employeeEndTime = $employee->end_time;
					$isEmployeeAvailable = ($availableSlots > 0 && $employee->show != 0);
					
					if (!$isEmployeeAvailable) {
						$slotClass = 'unavailable';
						$isBookable = false;
						continue;
					}
					
					// Kiểm tra xung đột thời gian
					if (($employeeStartTime < $start_time_int && $end_time_int < $employeeEndTime) ||
						($employeeStartTime > $start_time_int && $employeeStartTime < $end_time_int) ||
						($employeeEndTime > $start_time_int && $employeeEndTime < $end_time_int) ||
						($employeeStartTime <= $start_time_int && $employeeEndTime >= $start_time_int)) {
						$slotClass = 'unavailable';
						$isBookable = false;
					} else {
						$slotClass = 'available';
						$isBookable = true;
					}
				}
			}
			
			// Hiển thị slot nếu thỏa mãn điều kiện
			if(($isBookable || $configClass['show_occupied'] == 1) && 
			($end_time_int <= $endtimetoday && $start_time_int >= $starttimetoday)) {
				
				$displayedSlots++;
				
				// Kiểm tra selected state
				$checked = "";
				$selected = "";
				if($id > 0 && $booked_item->start_time == $start_time_int && $booked_item->end_time == $end_time_int) {
					$checked = "checked";
					$selected = "selected";
				}
				?>
				
				<div class="time-slot <?php echo $slotClass; ?>">
					<?php if($isBookable && $availableSlots > 0): ?>
						<input type="<?php echo $type; ?>" <?php echo $checked; ?> 
							name="<?php echo $eid?>[]" 
							id="<?php echo $row->id?>" 
							onclick="javascript:addBackendBooking(<?php echo $row->id?>,'<?php echo $start_time_int?>','<?php echo $end_time_int;?>');"
							style="margin-bottom: 8px;">
						<?php
						$selectedOptions .= "<option value='".$start_time_int."-".$end_time_int."' ".$selected.">".$start_time_int."</option>";
						?>
					<?php else: ?>
						<div class="occupied-text"><?php echo Text::_('OS_OCCUPIED')?></div>
					<?php endif; ?>
					
					<div class="time-display">
						<?php 
						echo date($configClass['time_format'], strtotime(date("Y-m-d", $start_time_int)." ".$start_hour.":".$start_min.":00"));
						echo " - ";
						echo date($configClass['time_format'], strtotime(date("Y-m-d", $start_time_int)." ".$end_hour.":".$end_min.":00"));
						?>
					</div>
					
					<?php if($availableSlots > 0): ?>
						<div class="slot-info">
							<?php echo Text::_('OS_NUMBER_SEATS').": "; ?>
							<select name="nslots<?php echo $start_time_int."-".$end_time_int?>" 
									id="nslots<?php echo $start_time_int."-".$end_time_int?>" 
									class="seats-selector">
								<?php for($k = 1; $k <= $availableSlots; $k++): ?>
									<option value="<?php echo $k?>"><?php echo $k?></option>
								<?php endfor; ?>
							</select>
						</div>
					<?php endif; ?>
				</div>
				
				<?php
			}
		}
		?>
	</div>

	<div style="display: none;">
		<select name="selected_timeslots[]" id="selected_timeslots" multiple>
			<?php echo $selectedOptions; ?>
		</select>
	</div>
		<?php
	}
	
	/**
	 * Get time zone
	 *
	 * @param unknown_type $remote_tz
	 * @param unknown_type $origin_tz
	 * @return unknown
	 */
	public static function get_timezone_offset($remote_tz, $origin_tz = null) {
	    if($origin_tz === null) {
	        if(!is_string($origin_tz = date_default_timezone_get())) {
	            return false; // A UTC timestamp was returned -- bail out!
	        }
	    }
	    $origin_dtz = new DateTimeZone($origin_tz);
	    $remote_dtz = new DateTimeZone($remote_tz);
	    $origin_dt = new DateTime("now", $origin_dtz);
	    $remote_dt = new DateTime("now", $remote_dtz);
	    $offset = $origin_dtz->getOffset($origin_dt) - $remote_dtz->getOffset($remote_dt);
	    return $offset;
	}


	/**
	 * Show time
	 *
	 * @param position $timezone
	 * @param int $timevalue
	 */
	static function showTime($timezone,$timevalue1,$timevalue2){
		global $configClass;
		$config = new JConfig();
		$rs = "";
		if($timezone  != ""){
			$timevalue1a    = date("Y-m-d H:i:s",$timevalue1);
			$timevalue2a   	= date("Y-m-d H:i:s",$timevalue2);
			
			$offset 		= $config->offset;
			$userTimezone 	= new DateTimeZone($offset);
			$gmtTimezone 	= new DateTimeZone('GMT');
			$myDateTime1 	= new DateTime($timevalue1a, $gmtTimezone);
			$myDateTime2 	= new DateTime($timevalue2a, $gmtTimezone);
			
			$offset 		= self::get_timezone_offset($timezone,$offset);
			
			$timevalue1 	-= $offset;
			$timevalue2 	-= $offset;
			$rs .= date($configClass['date_format'],$timevalue1).' : ';
			$rs .= date($configClass['time_format'],$timevalue1);
			$rs .= "-";
			$rs .= date($configClass['time_format'],$timevalue2);
		}
		return $rs;
	}

	/**
	 * Convert all img tags to use absolute URL
	 * @param string $html_content
	 */
	public static function convertImgTags($html_content)
	{
		$patterns = [];
		$replacements = [];
		$i = 0;
		$src_exp = "/src=\"(.*?)\"/";
		$link_exp = "[^http:\/\/www\.|^www\.|^https:\/\/|^http:\/\/]";
		$siteURL = Uri::root();
		preg_match_all($src_exp, $html_content, $out, PREG_SET_ORDER);
		foreach ($out as $val)
		{
			$links = preg_match($link_exp, $val[1], $match, PREG_OFFSET_CAPTURE);
			if ($links == '0')
			{
				$patterns[$i] = $val[1];
				$patterns[$i] = "\"$val[1]";
				$replacements[$i] = $siteURL . $val[1];
				$replacements[$i] = "\"$replacements[$i]";
			}
			$i++;
		}
		$mod_html_content = str_replace($patterns, $replacements, $html_content);
		
		return $mod_html_content;
	}
	
	public static function getUserTimeZone($user_id = 0)
	{
		$timezone = "";
		if($user_id > 0)
		{
			$user = Factory::getUser($user_id);
		}
		else
		{
			$user = Factory::getApplication()->getIdentity();
		}
		if($user->id > 0){
			$timezone = $user->getParam('timezone');
		}
		return $timezone;
	}
	
	public static function getConfigTimeZone()
	{
		return Factory::getApplication()->get('offset');
	}
	
	public static function convertTimezone($int_time)
	{
		$datetime = new DateTime(date("Y-m-d H:i:s",$int_time), new DateTimeZone(self::getConfigTimeZone()));
		$la_time = new DateTimeZone(self::getUserTimeZone());
		$datetime->setTimezone($la_time);
		return strtotime($datetime->format('Y-m-d H:i:s'));
		
	}

	public static function showTimeBasedUserTimezone($timeInt, $user_id = 0, $useGlobal = false)
	{
		$configClass 	= self::loadConfig();
		$globalTimeZone = self::getConfigTimeZone();
		if($user_id == 0 && $useGlobal)
		{
			$userTimezone 	= $globalTimeZone;
		}
		else
		{
			$userTimezone 	= self::getUserTimeZone($user_id);
		}
		if($userTimezone != "" && $userTimezone != $globalTimeZone)
		{
			$datetime 	= new DateTime('@'.$timeInt);
			$datetime->setTimezone(new DateTimeZone($userTimezone));
		}
		else
		{
			$datetime 	= new DateTime('@'.$timeInt);
			$datetime->setTimezone(new DateTimeZone($globalTimeZone));
		}
		$time = $datetime->format($configClass['time_format']);
		return $time;
	}

	public static function showDateBasedUserTimezone($timeInt, $user_id = 0, $useGlobal = false)
	{
		$configClass = self::loadConfig();
		$dateFormat = isset($configClass['date_format']) ? $configClass['date_format'] : 'd/m/Y';
		$configTz = self::getConfigTimeZone();
		if($user_id == 0 && $useGlobal)
		{
			$userTz 	= $configTz;
		}
		else
		{
			$userTz = self::getUserTimeZone($user_id);
		}

		if (!empty($userTz) && $userTz != $configTz) {
			$datetime = new DateTime('@' . $timeInt);
			$datetime->setTimezone(new DateTimeZone($userTz));
		} else {
			$datetime = new DateTime('@' . $timeInt);
			$datetime->setTimezone(new DateTimeZone($configTz));
		}

		$date = $datetime->format($dateFormat);
		return $date;
	}

	
	public static function isOffDay($date_int)
	{
		$date  = date("N",$date_int);
		$dateformat = date("Y-m-d",$date_int);
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select `is_day_off` from #__app_sch_working_time where id = '$date'");
		$is_day_off = $db->loadResult();
		//echo $dateformat." : ".$is_day_off;
		if($is_day_off == 0)
		{
			$db->setQuery("Select count(id) from #__app_sch_working_time_custom where (`worktime_date` <= '$dateformat' and `worktime_date_to` >= '$dateformat')");
			$count = $db->loadResult();
			if($count > 0)
			{
				$db->setQuery("Select `is_day_off` from #__app_sch_working_time_custom where (`worktime_date` <= '$dateformat' and `worktime_date_to` >= '$dateformat')");
				$vl = $db->loadResult();
				if($vl == 0)
				{
					$is_day_off = 0;
				}
				else
				{
					$is_day_off = 1;
				}
			}
		}
		else
		{
            $db->setQuery("Select count(id) from #__app_sch_working_time_custom where (`worktime_date` <= '$dateformat' and `worktime_date_to` >= '$dateformat')");
            $count = $db->loadResult();
            if($count > 0)
			{
                $db->setQuery("Select `is_day_off` from #__app_sch_working_time_custom where (`worktime_date` <= '$dateformat' and `worktime_date_to` >= '$dateformat')");
                $vl = $db->loadResult();
                if($vl == 0)
				{
                    $is_day_off = 0;
                }
				else
				{
                    $is_day_off = 1;
                }
            }
        }
		if($is_day_off == 0)
		{
			return false;
		}
		else 
		{
			return true;
		}
	}
	
	public static function getServices($category_id, $employee_id,$vid,$sid = 0)
	{
		$db = Factory::getContainer()->get('db');
		$catSql = "";
		if($category_id > 0)
		{
			$catSql = " and category_id = '$category_id' ";
			$db->setQuery("Select * from #__app_sch_categories where id = '$category_id'");
			$category = $db->loadObject();
		}
		
		if($employee_id > 0){
			$employeeSql = " and id in (Select service_id from #__app_sch_employee_service where employee_id = '$employee_id')";
		}else{
			$employeeSql = "";
		}
		
		if($vid > 0)
		{
			$vidSql = " and id in (Select sid from #__app_sch_venue_services where vid = '$vid')";
		}
		else
		{
			$vidSql = "";
		}
		if($sid > 0)
		{
			$sidSql = " and id = '$sid'";
		}
		else
		{
			$sidSql = "";
		}
		$db->setQuery("Select * from #__app_sch_services where published = '1' $catSql $sidSql $employeeSql $vidSql order by ordering");
		$services = $db->loadObjectList();
		
		return $services;
	}
	
	public static function loadEmployees($services, $employee_id, $tempdate, $vid)
	{
		$db = Factory::getContainer()->get('db');
		$day = strtolower(substr(date("D", $tempdate), 0, 2));
		$day1 = date("Y-m-d", $tempdate);
		$serviceIds = array_map(fn($service) => (int)$service->id, $services);
		
		if (empty($serviceIds)) {
			return false;
		}

		// Điều kiện lọc theo dịch vụ
		$serviceSql = "b.service_id IN (" . implode(',', $serviceIds) . ")";

		// Điều kiện lọc theo chi nhánh (vid)
		$vidSql = $vid > 0 ? " a.id IN (SELECT employee_id FROM #__app_sch_employee_service WHERE service_id IN (" . implode(',', $serviceIds) . ") AND vid = $vid)" : "";

		// Điều kiện lọc theo nhân viên (employee_id)
		$employeeSql = $employee_id > 0 ? " a.id = $employee_id" : "";

		// Truy vấn SQL
		$query = $db->getQuery(true)
			->select("a.*")
			->from("#__app_sch_employee AS a")
			->innerJoin("#__app_sch_employee_service AS b ON a.id = b.employee_id")
			->where("a.published = '1'")
			->where($serviceSql)
			->where("b.{$day} = '1'")
			->where("a.id NOT IN (SELECT eid FROM #__app_sch_employee_rest_days WHERE rest_date <= " . $db->quote($day1) . " AND rest_date_to >= " . $db->quote($day1) . ")")
			->order("b.ordering");

		// Thêm điều kiện nếu cần
		if ($vid > 0) {
			$query->where($vidSql);
		}
		if ($employee_id > 0) {
			$query->where($employeeSql);
		}
		// Thực thi truy vấn
		$db->setQuery($query);
		$employees = $db->loadObjectList();

		return !empty($employees);
	}

	public static function retrieveEmployees($services, $employee_id, $tempdate, $vid)
	{
		$db = Factory::getContainer()->get('db');
		$day = strtolower(substr(date("D", $tempdate), 0, 2));
		$day1 = date("Y-m-d", $tempdate);
		$serviceIds = array_map(fn($service) => (int)$service->id, $services);
		
		if (empty($serviceIds)) {
			return false;
		}

		// Điều kiện lọc theo dịch vụ
		$serviceSql = "b.service_id IN (" . implode(',', $serviceIds) . ")";

		// Điều kiện lọc theo chi nhánh (vid)
		$vidSql = $vid > 0 ? " a.id IN (SELECT employee_id FROM #__app_sch_employee_service WHERE service_id IN (" . implode(',', $serviceIds) . ") AND vid = $vid)" : "";

		// Điều kiện lọc theo nhân viên (employee_id)
		$employeeSql = $employee_id > 0 ? " a.id = $employee_id" : "";

		// Truy vấn SQL
		$query = $db->getQuery(true)
			->select("a.*")
			->from("#__app_sch_employee AS a")
			->innerJoin("#__app_sch_employee_service AS b ON a.id = b.employee_id")
			->where("a.published = '1'")
			->where($serviceSql)
			->where("b.{$day} = '1'")
			->where("a.id NOT IN (SELECT eid FROM #__app_sch_employee_rest_days WHERE rest_date <= " . $db->quote($day1) . " AND rest_date_to >= " . $db->quote($day1) . ")")
			->order("b.ordering");

		// Thêm điều kiện nếu cần
		if ($vid > 0) {
			$query->where($vidSql);
		}
		if ($employee_id > 0) {
			$query->where($employeeSql);
		}
		// Thực thi truy vấn
		$db->setQuery($query);
		$employees = $db->loadObjectList();

		return $employees;
	}

	
	static function checkDateInVenue($vid,$checkdate)
    {
		if(! isset($vid))
		{
			return 1;
		}
		else
		{
			$currentdate = HelperOSappscheduleCommon::getRealTime();
			
			$db = Factory::getContainer()->get('db');
			$db->setQuery("Select * from #__app_sch_venues where id = '$vid'");
			$venue = $db->loadObject();
			$disable_booking_before = $venue->disable_booking_before;
			switch ($disable_booking_before)
			{
				case "2":
					$number_date_before = $venue->number_date_before;
					if($currentdate > $checkdate - ($number_date_before-1)*3600*24){
						return 0;
					}
				break;
				case "3":
					$disable_date_before = $venue->disable_date_before;
					$disable_date_before = strtotime($disable_date_before);
					//echo date("Y-m-d",$checkdate);
					if($disable_date_before > $checkdate){
						return 0;
						
					}
				break;
				case "4":
					$number_hour_before = $venue->number_hour_before;
					$number_date_before	= $number_hour_before / 24;
					if($number_date_before > 1){
						$mod = $number_hour_before % 24;
						$number_date_before = $number_hour_before / 24;
						if($currentdate > $checkdate - ($number_date_before-1)*3600*24){
							return 0;
						}
					}
				break;
			}
			
			
			$disable_booking_after = $venue->disable_booking_after;
			switch ($disable_booking_after)
			{
				case "2":
					$number_date_after = $venue->number_date_after;
					if($currentdate + ($number_date_after-1)*3600*24 < $checkdate){
						return 0;
					}
				break;
				case "3":
					$disable_date_after = $venue->disable_date_after;
					$disable_date_after = strtotime($disable_date_after);
					//echo date("Y-m-d",$checkdate);
					if($disable_date_after < $checkdate){
						return 0;
						
					}
				break;
			}
		}
		return 1;
	}
	
	public static function isTheSameDate($date1, $date2) {
		if (empty($date1) || empty($date2)) {
			return false;
		}

		// Lấy phần ngày (bỏ phần giờ nếu có)
		$date1 = explode(" ", trim($date1))[0];
		$date2 = explode(" ", trim($date2))[0];

		// Chuyển đổi thành đối tượng DateTime để so sánh
		$d1 = DateTime::createFromFormat('Y-m-d', $date1);
		$d2 = DateTime::createFromFormat('Y-m-d', $date2);

		return $d1 && $d2 && $d1->format('Y-m-d') === $d2->format('Y-m-d');
	}

	
	public static function checkCommercialOptions($field){
		$db = Factory::getContainer()->get('db');
		$tempArr = [];
		if($field->field_type == 1){
			$db->setQuery("Select * from #__app_sch_field_options where field_id = '$field->id'");
			$rows = $db->loadObjectList();
			if(count($rows) > 0){
				foreach ($rows as $row){
					if($row->additional_price > 0){
						if(!in_array("field_".$field->id."||1",$tempArr)){
							$tempArr[] = "field_".$field->id."||1";
						}
					}
				}
			}
		}elseif($field->field_type == 2){
			$db->setQuery("Select * from #__app_sch_field_options where field_id = '$field->id'");
			$rows = $db->loadObjectList();
			if(count($rows) > 0){
				$i = 0;
				foreach ($rows as $row){
					if($row->additional_price > 0){
						$tempArr[] = "field_".$field->id."_checkboxes".$i."||2";
					}
					$i++;
				}
			}
		}
		return implode(",",$tempArr);
	}
	
	public static function encrypt_decrypt($action, $string) 
	{
		//$plain_txt = "This is my plain text";
		//
		//$encrypted_txt = encrypt_decrypt('encrypt', $plain_txt);
		//echo "Encrypted Text = $encrypted_txt\n";
		//echo "<br />";
		//$decrypted_txt = encrypt_decrypt('decrypt', $encrypted_txt);
		//echo "Decrypted Text = $decrypted_txt\n";
	   $output = false;
	   
	//	if(static function_exists( 'mcrypt_module_open' ) == false){
	//		logIt("Encryption module mcrypt is not enabled, some data is not being encrypted. For better security you should enable mcrypt.", "be_func2", "", "");
	//	}
		
		if(function_exists( 'mcrypt_module_open' ) == false || $string == "" || $string == null){
			return $string;
		}
	
	   $key = 'Sri}CU_BVD]X57v88RgNSGtM75xVX6';
	
	   // initialization vector 
	   $iv = md5(md5($key));
	
	   if( $action == 'encrypt' ) {
	       $output = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key), $string, MCRYPT_MODE_CBC, $iv);
	       $output = base64_encode($output);
	   }
	   else if( $action == 'decrypt' ){
	       $output = mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5($key), base64_decode($string), MCRYPT_MODE_CBC, $iv);
	       $output = rtrim($output, "");
	   }
	   return $output;
	}
	
	
	/**
	 * Return Service Price
	 * @param unknown_type $sid
	 * @param unknown_type $date
	 * @return unknown
	 */
	public static function returnServicePriceShowing($sid,$date,$nslots = 1,$employee_id = 0)
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');
		$additional_cost = 0;
		if($employee_id > 0){
			$db->setQuery("Select additional_price from #__app_sch_employee_service where employee_id = '$employee_id' and service_id = '$sid'");
			$additional_cost = $db->loadResult();
		}

		$amount = 0;
		$db->setQuery("Select service_price from #__app_sch_services where id = '$sid'");
		$price = $db->loadResult();

		$date_int = strtotime($date);
		$date_in_week = date("N",$date_int);

		$db->setQuery("Select count(id) from #__app_sch_service_price_adjustment where sid = '$sid' and date_in_week = '$date_in_week'");
		$count = $db->loadResult();

		if($count > 0)
		{

			$db->setQuery("Select * from #__app_sch_service_price_adjustment where sid = '$sid' and date_in_week = '$date_in_week'");
			$adjustment_price = $db->loadObject();
			if($adjustment_price->same_as_original == 1)
			{
				$price = $price;
			}
			else
			{
				$price = $adjustment_price->price;
			}
		}
		else
		{
			$price = $price;
		}
		
		$db->setQuery("Select count(id) from #__app_sch_service_custom_prices where sid = '$sid' and cstart <= '$date' and cend >= '$date'");
		$count = $db->loadResult();
		if($count > 0)
		{
			$db->setQuery("Select amount from #__app_sch_service_custom_prices where sid = '$sid' and cstart <= '$date' and cend >= '$date'");
			$amount = $db->loadResult();
			$amount += $additional_cost;
			$price_with_discount = self::checkEarlyBirdDiscount($sid,$date,$amount);//$amount;
			$price = self::discountBySlots($sid,$price_with_discount,$nslots);
			if($configClass['enable_tax'] && $configClass['show_service_cost_including_tax'])
			{
				$price += $price*(float)$configClass['tax_payment']/100;
			}
			return $price;
		}
		else
		{
			$price += $additional_cost;
			$price_with_discount = self::checkEarlyBirdDiscount($sid,$date,$price);//$price;
			$price = self::discountBySlots($sid,$price_with_discount,$nslots);
			if($configClass['enable_tax'] && $configClass['show_service_cost_including_tax'])
			{
				$price += $price*(float)$configClass['tax_payment']/100;
			}
			return $price;
		}
	}

	public static function returnServicePrice($sid, $date, $nslots = 1,$employee_id = 0, $discount_by_timeslots = false, $start_booking_time = '')
	{
		global $configClass;
		$config			= new JConfig();
		$offset			= $config->offset;
		date_default_timezone_set($offset);
		$db				= Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$additional_cost = 0;
		$change_type    = -1;
		if($employee_id > 0)
		{
			$db->setQuery("Select additional_price from #__app_sch_employee_service where employee_id = '$employee_id' and service_id = '$sid'");
			$additional_cost = $db->loadResult();
		}

		$dateInt		= strtotime($date);
		$date_in_week	= date("N", $dateInt);
		$nullDate		= $db->quote($db->getNullDate());
		$nowDate		= $db->quote(Factory::getDate()->toSql());

		$tmpSql			= "";
		if ($start_booking_time != '')
		{
			$bookedTime	= date("H:i:s", $start_booking_time);
			$tmpSql		= " ";
		}

		$query->clear()
			->select('a.*')
			->from($db->quoteName('#__app_sch_special_prices', 'a'))
			->innerJoin($db->quoteName('#__app_sch_special_price_services', 'b') . ' ON a.id = b.price_id')
			->leftJoin($db->quoteName('#__app_sch_special_price_weekdays', 'c') . ' ON c.price_id = a.id')
			->where($db->quoteName('b.sid') . ' = ' . (int) $sid)
			->where($db->quoteName('c.weekday') . ' = ' . $db->quote($date_in_week))
			->where('(a.publish_up IS NULL OR a.publish_up = ' . $nullDate . ' OR a.publish_up <= ' . $nowDate . ')')
			->where('(a.publish_down IS NULL OR a.publish_down = ' . $nullDate . ' OR a.publish_down >= ' . $nowDate . ')');
		

		$db->setQuery($query);

		$special_price  = $db->loadObjectList();
		$special_amount      = 0;
		if(count($special_price) > 0)
		{
			$special_price   = $special_price[0];
			$apply_from	     = $special_price->apply_from;
			$apply_to	     = $special_price->apply_to;
			$apply_from_int	 = 0;
			$apply_to_int    = 0;
			if($apply_from != "" && $apply_from != "00:00:00")
			{
				$apply_from_date = $date." ".$apply_from;
				$apply_from_int  = strtotime($apply_from_date);

			}
			if($apply_to != "" && $apply_to != "00:00:00")
			{
				$apply_to_date   = $date." ".$apply_to;
				$apply_to_int    = strtotime($apply_to_date);
			}

			$from			= false;
			if($apply_from_int > 0 && $start_booking_time >= $apply_from_int)
			{
				$from		= true;
			}
			elseif($apply_from_int == 0)
			{
				$from		= true;
			}
			
			$to				= false;
			if($apply_to_int > 0 && $start_booking_time <= $apply_to_int)
			{
				$to			= true;
			}
			elseif($apply_from_int == 0)
			{
				$to			= true;
			}
			if($from && $to)
			{
				$cost_type  = $special_price->cost_type;
				$change_type =  $special_price->change_type;

				
				if($cost_type == 0)
				{
					$special_amount = (-1)*$special_price->cost;
				}
				else
				{
					$special_amount = $special_price->cost;
				}
			}
		}


		$amount			= 0;
		$query->clear()->select($db->quoteName('service_price'))->from($db->quoteName('#__app_sch_services'))->where($db->quoteName('id') . ' = ' . (int) $sid);

		$db->setQuery($query);
		$price			= $db->loadResult();

		//$date_int		= strtotime($date);
		//$date_in_week = date("N",$date_int);

		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_service_price_adjustment'))
			->where($db->quoteName('sid') . ' = ' . (int)$sid)
			->where($db->quoteName('date_in_week') . ' = ' . $db->quote($date_in_week));

		$db->setQuery($query);
		$adjustment_price = $db->loadObject();

		if ($adjustment_price) 
		{
			if ($adjustment_price->same_as_original != 1) 
			{
				$price = $adjustment_price->price;
			}
		}

		// Nếu không có điều chỉnh giá, giá gốc vẫn giữ nguyên
		$db->setQuery("Select count(id) from #__app_sch_service_custom_prices where sid = '$sid' and cstart <= '$date' and cend >= '$date'");
		$count = $db->loadResult();

		if($count > 0)
		{
			$db->setQuery("Select amount from #__app_sch_service_custom_prices where sid = '$sid' and cstart <= '$date' and cend >= '$date'");
			$amount = $db->loadResult();
			$amount += $additional_cost;

			if($change_type == 0)
			{
				$amount += $special_amount;
			}
			elseif($change_type == 1)
			{
				$amount += round($amount*($special_amount/100),2);
			}

			$price_with_discount = self::checkEarlyBirdDiscount($sid,$date,$amount);//$amount;
			//echo $price_with_discount;die();
			
            if($discount_by_timeslots)
            {
                $price = self::discountBySlotsWithoutCheckingNumberSlots($sid, $price_with_discount,$nslots);
            }
            else
            {
                $price = $price_with_discount;
            }
		
			return $price;
		}
		else
		{
			$price += $additional_cost;
			if($change_type == 0)
			{
				$price += $special_amount;
			}
			else
			{
				$price += round($price*($special_amount/100),2);
			}
			$price_with_discount = self::checkEarlyBirdDiscount($sid,$date,$price);//$price;
			
            if($discount_by_timeslots)
            {
                $price = self::discountBySlotsWithoutCheckingNumberSlots($sid, $price_with_discount,$nslots);
            }
            else
            {
                $price = $price_with_discount;
            }
			return $price;
		}
	}
	
	/**
	 * Discount by number slots
	 *
	 * @param unknown_type $sid
	 * @param unknown_type $price
	 * @param unknown_type $nslots
	 */
	public static function discountBySlots($sid,$price,$nslots)
	{
		$db = Factory::getContainer()->get('db');
		$configClass = self::loadConfig();
		if($configClass['enable_slots_discount'] == 1)
		{
			$db->setQuery("Select service_time_type,discount_timeslots,discount_type from #__app_sch_services where id = '$sid'");
			$service = $db->loadObject();
			if($service->discount_timeslots > 0 && $service->discount_timeslots < $nslots && $service->service_time_type == 1)
			{
				$discount_type = $service->discount_type;
				//$discount_amount = $service->discount_amount;
				$query = $db->getQuery(true)
					->select('*')
					->from($db->quoteName('#__app_sch_custom_services_discount'))
					->where($db->quoteName('sid') . ' = ' . (int) $sid)
					->where($db->quoteName('discount_timeslots') . ' <= ' . (int) $nslots)
					->order($db->quoteName('discount_timeslots') . ' DESC')
					->setLimit(1);

				$db->setQuery($query);

				$dRow = $db->loadObject();
				$discount_amount = $dRow->discount_amount;

				if($discount_type == 0)
				{
					$discount = $discount_amount;
				}
				else
				{
					$discount = round($discount_amount*$price/100,2);
				}
			}
			else
			{
				return $price;
			}
			if($price - $discount < 0)
			{
				return 0;
			}
			else
			{
				return $price - $discount;
			}
		}
		else
		{
			return $price;
		}
	}

	/**
	 * Discount by number slots
	 *
	 * @param unknown_type $sid
	 * @param unknown_type $price
	 * @param unknown_type $nslots
	 */
	public static function discountBySlotsWithoutCheckingNumberSlots($sid, $price, $nslots = 1)
	{
		$db = Factory::getContainer()->get('db');
		$configClass = self::loadConfig();
		if($configClass['enable_slots_discount'] == 1)
		{
			$db->setQuery("Select service_time_type,discount_type from #__app_sch_services where id = '$sid'");
			$service = $db->loadObject();
			if($service->service_time_type == 1 && self::havingTimeSlotsDiscount($sid))
			{
				$query = $db->getQuery(true)
					->select('*')
					->from($db->quoteName('#__app_sch_custom_services_discount'))
					->where($db->quoteName('sid') . ' = ' . (int) $sid)
					->where($db->quoteName('discount_timeslots') . ' <= ' . (int) $nslots) // Đảm bảo $nslots là số nguyên
					->order($db->quoteName('discount_timeslots') . ' DESC')
					->setLimit(1);

				$db->setQuery($query);
				$dRow = $db->loadObject();

				$discount_type = $service->discount_type;
				$discount_amount = $dRow->discount_amount;

				if($discount_type == 0)
				{
					$discount = $discount_amount;
				}
				else
				{
					$discount = round($discount_amount*$price/100,2);
				}
			}
			else
			{
				return $price;
			}

			if($price - $discount < 0)
			{
				return 0;
			}
			else
			{
				return $price - $discount;
			}
		}
		else
		{
			return $price;
		}
	}
	
	/**
	 * Check Early Bird Discount
	 *
	 * @param unknown_type $sid
	 * @param unknown_type $date
	 */
	public static function checkEarlyBirdDiscount($sid,$date,$amount){
		$db = Factory::getContainer()->get('db');
		$configClass = OSBHelper::loadConfig();
		$enable_early_bird = $configClass['early_bird'];
		if($enable_early_bird == 1)
		{
			$db->setQuery("Select early_bird_amount, early_bird_type,early_bird_days from #__app_sch_services where id = '$sid'");
			$bird = $db->loadObject();
			$current_date = HelperOSappscheduleCommon::getRealTime();
			$date_int = strtotime($date);
			if($current_date + $bird->early_bird_days*3600*24 <= $date_int)
			{
				if($bird->early_bird_type == 0)
				{
					$discount = $bird->early_bird_amount;
				}
				else
				{
					$discount = round($bird->early_bird_amount*$amount/100,2);
				}
			}
			else
			{
				return $amount;
			}
			if($amount - $discount < 0){
				return 0;
			}else{
				return $amount - $discount;
			}
		}else{
			return $amount;
		}
	}
	
	/**
	 * Generate Decimal number
	 *
	 * @param unknown_type $value
	 * @return unknown
	 */
	public static function generateDecimal($value){
		return rtrim(rtrim($value,'0'),'.');
	}
	
	public static function customServicesDiscountChecking($sid)
	{
		
	}
	
	/**
	 * Order status
	 *
	 * @param unknown_type $order_id
	 * @param unknown_type $status
	 */
	public static function orderStatus($order_id = 0, $status = '') {
		$statuses = [
			"P" => Text::_('OS_PENDING'),
			"S" => Text::_('OS_COMPLETED'),
			"C" => Text::_('OS_CANCELED'),
			"A" => Text::_('OS_ATTENDED'),
			"R" => Text::_('OS_REFUNDED'),
			"D" => Text::_('OS_DECLINED'),
			"T" => Text::_('OS_TIMEOUT')
		];
		
		return $statuses[$status] ?? ''; // Trả về giá trị hoặc chuỗi rỗng nếu không tồn tại
	}

	
	/**
	 * Build Order status dropdown list
	 *
	 * @param unknown_type $status
	 */
	public static function buildOrderStaticDropdownList($status,$onChangeScript,$firstoption,$name)
	{
		global $mapClass;
		$optionArr = [];
		$statusArr = array(Text::_('OS_PENDING'),Text::_('OS_COMPLETED'),Text::_('OS_CANCELED'),Text::_('OS_ATTENDED'),Text::_('OS_TIMEOUT'),Text::_('OS_DECLINED'),Text::_('OS_REFUNDED'));
		$statusVarriableCode = array('P','S','C','A','T','D','R');
		if($firstoption != ""){
			$optionArr[] = HTMLHelper::_('select.option','',$firstoption);
		}
		for ($i=0;$i<count($statusArr);$i++){
			$optionArr[] = HTMLHelper::_('select.option',$statusVarriableCode[$i],$statusArr[$i]);
		}
		return HTMLHelper::_('select.genericlist',$optionArr,$name,'class="input-medium form-select ilarge" '.$onChangeScript,'value','text',$status);
	}
	
	/**
	 * Load OS Services Booking language file
	 */
	public static function loadLanguage()
	{
		static $loaded;
		if (!$loaded)
		{
			$lang = Factory::getApplication()->getLanguage();
			$tag  = $lang->getTag();
			if (!$tag)
				$tag = 'en-GB';
			$lang->load('com_osservicesbooking', JPATH_ROOT, $tag);
			$loaded = true;
		}
	}


    public static function generateQrcode($order_id)
	{
		require_once JPATH_ROOT . '/components/com_osservicesbooking/helpers/phpqrcode/qrlib.php';
        if(!is_dir(Path::clean(JPATH_ROOT . '/media/com_osservicesbooking'))){
            Folder::create(JPATH_ROOT . '/media/com_osservicesbooking');
            Folder::create(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes');
        }
        if(!is_dir(Path::clean(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes'))){
            Folder::create(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes');
        }
        $filename = $order_id . '.png';
		
        if (!is_dir(Path::clean(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/' . $filename)))
        {
            $checkinUrl = self::getSiteUrl() . 'index.php?option=com_osservicesbooking&task=default_checkin&id=' . $order_id;
            QRcode::png($checkinUrl, JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/' . $filename);
        }

		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select id from #__app_sch_order_items where order_id = '$order_id'");
		$items = $db->loadColumn(0);
		if(count($items))
		{
			foreach($items as $item)
			{
				if($item > 0)
				{
					$filename = $item . '.png';
					if (!file_exists(JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/item_' . $filename))
					{
						//$checkinUrl = self::getSiteUrl() . 'index.php?option=com_osservicesbooking&task=default_checkinitem&id=' . $item;
						$code = "OrderItem_".$item;
						QRcode::png($code, JPATH_ROOT . '/media/com_osservicesbooking/qrcodes/item_' . $filename);
					}
				}
			}
		}
    }

    /**
     * Get URL of the site, using for Ajax request
     *
     * @return string
     *
     * @throws Exception
     */
    public static function getSiteUrl()
    {
        $uri  = Uri::getInstance();
		$mainframe = Factory::getApplication();
        $base = $uri->toString(array('scheme', 'host', 'port'));
        if (strpos(php_sapi_name(), 'cgi') !== false && !ini_get('cgi.fix_pathinfo') && !empty($_SERVER['REQUEST_URI']))
        {
            $script_name = $_SERVER['PHP_SELF'];
        }
        else
        {
            $script_name = $_SERVER['SCRIPT_NAME'];
        }
        $path = rtrim(dirname($script_name), '/\\');
        if ($path)
        {
            $siteUrl = $base . $path . '/';
        }
        else
        {
            $siteUrl = $base . '/';
        }
        if ($mainframe->isClient('administrator'))
        {
            $adminPos = strrpos($siteUrl, 'administrator/');
            $siteUrl  = substr_replace($siteUrl, '', $adminPos, 14);
        }
        return $siteUrl;
    }

	/**
	 * Lấy cookie duy nhất cho phiên làm việc hiện tại
	 * 
	 * @return string Cookie duy nhất
	 */
	public static function getUniqueCookie()
	{
		static $uniqueCookie = null;
		
		if ($uniqueCookie === null) {
			$app = Factory::getApplication();
			$uniqueCookie = $app->input->cookie->get('osb_session', '', 'string');
			
			if (empty($uniqueCookie)) {
				$uniqueCookie = md5(uniqid('osb', true) . time());
				$app->input->cookie->set('osb_session', $uniqueCookie, time() + 86400, $app->get('cookie_path', '/'), $app->get('cookie_domain'));
			}
		}
		
		return $uniqueCookie;
	}


    /**
     * This static function is used to check if this logged user already made the booking request
     * Return true if user already booking one timeslot this $booking_date
     * $booking_date is date ($date_type = 1) or int_date ($date_type = 0)
     *
     */
    public static function isAreadyBooked($booking_date,$date_type)
	{
        if($date_type == 0)
		{
            $booking_date = date("Y-m-d",$booking_date);
        }
        $user = Factory::getApplication()->getIdentity();
        if($user->id > 0) 
		{
            $db = Factory::getContainer()->get('db');
            $query = $db->getQuery(true);
            $query->select('count(a.id)')->from('#__app_sch_temp_orders as a')->leftJoin('#__app_sch_temp_order_items as b on b.order_id = a.id')->where('a.user_id = "'.$user->id.'" and b.booking_date = "'.$booking_date.'"');
            $db->setQuery($query);
            $count = $db->loadResult();
            if($count > 0)
			{
                return true;
            }

            $query->clear();
            $query->select('count(a.id)')->from('#__app_sch_orders as a')->leftJoin('#__app_sch_order_items as b on b.order_id = a.id')->where('a.user_id = "'.$user->id.'" and b.booking_date = "'.$booking_date.'" and a.order_status in ("S","P")');
            $db->setQuery($query);
            $count = $db->loadResult();
            if($count > 0)
			{
                return true;
            }
        }
        return false;
    }

	public static function isPrepaidPaymentPublished()
	{
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$query->select('count(id)')->from('#__app_sch_plugins')->where('`name` = "os_prepaid" and published = "1"');
		$db->setQuery($query);
		$count = $db->loadResult();
		if($count > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
	}


    /**
     * Access Dropdown
     * @param $access
     */
    public static function accessDropdown($name, $selected, $attribs = 'class="input-small form-select"', $params = true, $id = false)
	{
        $db = Factory::getContainer()->get('db');
        $query = $db->getQuery(true)
            ->select('a.id AS value, a.title AS text')
            ->from('#__viewlevels AS a')
            ->group('a.id, a.title, a.ordering')
            ->order('a.ordering ASC')
            ->order($db->quoteName('title') . ' ASC');

        // Get the options.
        $db->setQuery($query);
        $options = $db->loadObjectList();

        // If params is an array, push these options to the array
        if (is_array($params))
        {
            $options = array_merge($params, $options);
        }
        // If all levels is allowed, push it into the array.
        elseif ($params)
        {
            array_unshift($options, HTMLHelper::_('select.option', '', Text::_('JOPTION_ACCESS_SHOW_ALL_LEVELS')));
        }

        return HTMLHelper::_(
            'select.genericlist',
            $options,
            $name,
            array(
                'list.attr' => $attribs,
                'list.select' => $selected,
                'id' => $id
            )
        );
    }

    public static function returnAccessLevel($access){
        $db = Factory::getContainer()->get('db');
        $query = $db->getQuery(true)
            ->select('title')
            ->from('#__viewlevels')
            ->where('id = '.$access);
        // Get the options.
        $db->setQuery($query);
        $accesslevel = $db->loadResult();
        return $accesslevel;
    }

	public static function showProgressBar($task,$passlogin)
	{
		global $configClass,$mapClass;
		if($configClass['show_progress_bar'] == 1)
		{
			if($configClass['progress_bar_background'] == ""){
				$configClass['progress_bar_background'] = "#1C67A9";
			}
			$user = Factory::getApplication()->getIdentity();
			if($task == "")
			{
				$step = 1;
				$s1   = "current";
				$s2   = "next";
				$s3   = "next";
				$s4   = "next";
			}
			elseif($task == "form_step1")
			{
				if (
					($configClass['allow_registered_only'] == 1 || 
					($configClass['allow_registered_only'] == 2 && $passlogin == 0)) 
					&& $user->id == 0
					) 
				{
					$step = 2;
					$s1   = "complete";
					$s2   = "current";
					$s3   = "next";
					$s4   = "next";
				}
				else
				{
					$step = 3;
					$s1   = "complete";
					$s2   = "complete";
					$s3   = "current";
					$s4   = "next";
				}
			}
			elseif($task == "form_step2")
			{
					$step = 4;
					$s1   = "complete";
					$s2   = "complete";
					$s3   = "complete";
					$s4   = "current";
			}
			?>
			<style>
			ol.vbo-stepbar li.vbo-step-complete::before {
				background-color: <?php echo $configClass['progress_bar_background'];?>;
			}
			ol.vbo-stepbar li.vbo-step-current::before {
				background-color: <?php echo $configClass['progress_bar_background'];?>;
			}
			ol.vbo-stepbar li.vbo-step-complete, ol.vbo-stepbar li.vbo-step-current {
				border-bottom: 4px solid <?php echo $configClass['progress_bar_background'];?>;
			}
			</style>
			<div class="vbstepsbarcont bookingformdiv <?php echo $mapClass['row-fluid'];?> <?php echo ($configClass['layout_type'] == '1') ? 'darklayout' : ''; ?>">
				<ol class="vbo-stepbar span12" data-vbosteps="<?php echo $step?>">
					<li class="vbo-step vbo-step-<?php echo $s1?>">
						<span><?php echo Text::_('OS_SELECT_TIME_SLOT');?></span>
					</li>
					<?php
					if($configClass['allow_registered_only'] == 1 || $configClass['allow_registered_only'] == 2)
					{
					?>
						<li class="vbp-step vbo-step-<?php echo $s2?>">
							<span><?php echo Text::_('OS_LOGIN');?>
							<?php
							if($configClass['allow_registration'] == 1)
							{
							?>
							/ <?php echo Text::_('OS_REGISTER');?></span>
							<?php
							}	
							?>
						</li>
					<?php } ?>
					<li class="vbp-step vbo-step-<?php echo $s3?>">
						<span><?php echo Text::_('OS_CHECKOUT');?></span>
					</li>
					<?php
					if($configClass['remove_confirmation_step'] == 0){
					?>
					<li class="vbp-step vbo-step-<?php echo $s4?>">
						<span><?php echo Text::_('OS_CONFIRM');?></span>
					</li>
					<?php } ?>
				</ol>
			</div>
			<?php
		}
	}

	static function sendWaitingNotification($order_id){
		global $configClass,$mainframe;
		if($order_id > 0){
			$config = new JConfig();
			$offset = $config->offset;
			date_default_timezone_set($offset);	
			$db = Factory::getContainer()->get('db');
			$db->setQuery("Select id from #__app_sch_order_items where order_id = '$order_id'");
			$items = $db->loadObjectList();
			if(count($items) > 0){
				foreach($items as $item){
					self::sendWaitingNotificationItem($item->id);
				}
			}
		}
	}

	static function sendWaitingNotificationItem($id){
		global $configClass,$mainframe;
		$db = Factory::getContainer()->get('db');

		// Lấy thông tin item
		$query = $db->getQuery(true)
			->select('*')
			->from($db->quoteName('#__app_sch_order_items'))
			->where($db->quoteName('id') . ' = ' . $db->quote($id));
		$db->setQuery($query);
		$item = $db->loadObject();

		// Lấy thông tin email
		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_emails'))
			->where($db->quoteName('email_key') . ' = ' . $db->quote('new_free_slot'));
		$db->setQuery($query);
		$emailObj = $db->loadObject();

		// Lấy danh sách chờ
		$query->clear()
			->select('*')
			->from($db->quoteName('#__app_sch_waiting_list'))
			->where($db->quoteName('sid') . ' = ' . $db->quote($item->sid))
			->where($db->quoteName('eid') . ' = ' . $db->quote($item->eid))
			->where($db->quoteName('start_time') . ' = ' . $db->quote($item->start_time))
			->where($db->quoteName('end_time') . ' = ' . $db->quote($item->end_time));
		$db->setQuery($query);
		$waiting = $db->loadObjectList();

		// Lấy tên dịch vụ
		$query->clear()
			->select($db->quoteName('service_name'))
			->from($db->quoteName('#__app_sch_services'))
			->where($db->quoteName('id') . ' = ' . $db->quote($item->sid));
		$db->setQuery($query);
		$service_name = $db->loadResult();

		// Lấy tên nhân viên
		$query->clear()
			->select($db->quoteName('employee_name'))
			->from($db->quoteName('#__app_sch_employee'))
			->where($db->quoteName('id') . ' = ' . $db->quote($item->eid));
		$db->setQuery($query);
		$employee_name = $db->loadResult();

		$date = date($configClass['date_format'],$item->start_time)." ".Text::_('OS_START').": ".date($configClass['time_format'],$item->start_time)." - ".Text::_('OS_END').": ".date($configClass['time_format'],$item->end_time);

		$details_url = Uri::root()."index.php?option=com_osservicesbooking&sid=".$item->sid."&employee_id=".$item->eid."&date_from=".$item->booking_date."&date_to=".$item->booking_date;

		$details_url = "<a href='".$details_url."' target='_blank'>".$details_url."</a>";
		if(count($waiting) > 0){
			$config = new JConfig();
			$mailfrom = $config->mailfrom;
			$fromname = $config->fromname;
			foreach($waiting as $wait){

				$unsub_url = Uri::root()."index.php?option=com_osservicesbooking&task=default_unsubwaitinglist&id=".$wait->id."&code=".md5($wait->id);
				$unsub_url = "<a href='".$unsub_url."' target='_blank'>".$unsub_url."</a>";

				$email = $wait->email;
				$email_title = $emailObj->email_subject;
				$email_body = $emailObj->email_content;
				$email_body = str_replace("{service}",$service_name,$email_body);
				$email_body = str_replace("{employee}",$employee_name,$email_body);
				$email_body = str_replace("{datetime}",$date,$email_body);
				$email_body = str_replace("{booking_url}",$details_url,$email_body);
				$email_body = str_replace("{unsub_url}",$unsub_url,$email_body);
				$mailer = Factory::getContainer()->get(MailerFactoryInterface::class)->createMailer();
				if($email_title != "" && $email_body != "" && $mailfrom != "")
				{
					try
					{
						$mailer->Sendmail($mailfrom,$fromname,$email,$email_title,$email_body,1);
					}
					catch (Exception $e)
					{
						Factory::getApplication()->enqueueMessage($e->getMessage(), 'warning');
					}
				}
			}
		}
	}

	static function cleanData(){
		$db = Factory::getContainer()->get('db');
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		$current_time = time();
		$last_one_hour = $current_time - 3600;

		// Lấy các đơn đặt hàng tạm thời cũ hơn một giờ
		$query = $db->getQuery(true)
			->select($db->quoteName('id'))
			->from($db->quoteName('#__app_sch_temp_orders'))
			->where($db->quoteName('created_on') . ' < ' . $db->quote($last_one_hour));
		$db->setQuery($query);
		$temp_ids = $db->loadColumn(0);

		// Xóa các đơn đặt hàng tạm thời và các mục liên quan
		if (count($temp_ids) > 0) {
			// Đảm bảo các ID là số nguyên để tránh SQL injection
			$temp_ids = array_map('intval', $temp_ids);
			
			// Xóa các đơn đặt hàng tạm thời
			$query->clear()
				->delete($db->quoteName('#__app_sch_temp_orders'))
				->where($db->quoteName('id') . ' IN (' . implode(',', $temp_ids) . ')');
			$db->setQuery($query);
			$db->execute();
			
			// Xóa các mục đơn đặt hàng tạm thời
			$query->clear()
				->delete($db->quoteName('#__app_sch_temp_order_items'))
				->where($db->quoteName('order_id') . ' IN (' . implode(',', $temp_ids) . ')');
			$db->setQuery($query);
			$db->execute();
		}

		// Xóa các mục trong danh sách chờ đã quá thời gian
		$query->clear()
			->delete($db->quoteName('#__app_sch_waiting_list'))
			->where($db->quoteName('start_time') . ' < ' . $db->quote($current_time));
		$db->setQuery($query);
		$db->execute();
	}

	static function getStringValue($name,$defaultvalue){
		global $jinput;
		$jinput = Factory::getApplication()->input;
		$getdata = $jinput->get($name,$defaultvalue,'string');
		$badchars = array('#', '>', '<', '\\','%','\'','"');
        $getdata = trim(str_replace($badchars, '', $getdata));
		return $getdata;
	}

	/**
	 * Check is Photo file
	 * Return false : if it is not the JPEG photo
	 * Return true  : if it is JPEG photo
	 */
	static function checkIsPhotoFileUploaded($element_name) {
		if (!isset($_FILES[$element_name]) || !is_uploaded_file($_FILES[$element_name]['tmp_name'])) {
			return false;
		}

		$file = $_FILES[$element_name];
		$fname = $file['name'];
		$ftype = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
		
		$allowed_types = ['jpg', 'jpeg', 'gif', 'png'];
		if (!in_array($ftype, $allowed_types)) {
			return false;
		}

		$image_info = getimagesize($file['tmp_name']);
		if (!$image_info || !in_array($image_info['mime'], ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'])) {
			return false;
		}

		return true;
	}


	/**
	 * Check is Custom field file
	 * Return false : if it is not the allowed file
	 * Return true  : if it is allowed file
	 */
	static function checkIsFileUploaded($element_name){
		$configClass = self::loadConfig();
		$file = $_FILES[$element_name];
		$fname = $file['name'];
		$ftype = end(explode('.', strtolower($fname)));
		$ftype = strtolower($ftype);
		$allowtype = $configClass['allowed_file_types'];
		if($allowtype == "")
		{
			$allowtype = "pdf,doc,docx,xls,xlsx";
		}
		$allowtype = explode(",", $allowtype);
		if(!in_array($ftype,$allowtype))
		{
			return false;
		}
		else
		{
			return true;
		}
	}

	/**
     * Return the correct image name
     *
     * @param unknown_type $image_name
     * @return unknown
     */
    public static function processImageName($image_name)
    {
		File::makeSafe($image_name);
        $image_name = str_replace(" ", "", $image_name);
        $image_name = str_replace("'", "", $image_name);
        $image_name = str_replace("\n", "", $image_name);
        $image_name = str_replace("\r", "", $image_name);
        $image_name = str_replace("\x00", "", $image_name);
        $image_name = str_replace("\x1a", "", $image_name);
		$image_nameArr = explode(".", $image_name);
		$file_extension = $image_nameArr[count($image_nameArr) - 1];
		$file_name1 = str_replace(".".$file_extension,"", $image_name);
		$image_name = $file_name1."_".time().".".$file_extension;
        return $image_name;
    }

    public static function generateBoostrapVariables()
	{
        global $configClass,$bootstrapHelper;
        $configClass = self::loadConfig();
        $bootstrapHelper = new OsbHelperBootstrap($configClass['bootstrap_version']);
    }

	public static function generateMapClassNames(){
		global $bootstrapHelper,$mapClass;
		$mapClass = [];
		$mapClass['row-fluid']      = $bootstrapHelper->getClassMapping('row-fluid');
		$mapClass['span1']          = $bootstrapHelper->getClassMapping('span1');
		$mapClass['span2']          = $bootstrapHelper->getClassMapping('span2');
		$mapClass['span3']          = $bootstrapHelper->getClassMapping('span3');
		$mapClass['span4']          = $bootstrapHelper->getClassMapping('span4');
		$mapClass['span5']          = $bootstrapHelper->getClassMapping('span5');
		$mapClass['span6']          = $bootstrapHelper->getClassMapping('span6');
		$mapClass['span7']          = $bootstrapHelper->getClassMapping('span7');
		$mapClass['span8']          = $bootstrapHelper->getClassMapping('span8');
		$mapClass['span9']          = $bootstrapHelper->getClassMapping('span9');
		$mapClass['span10']         = $bootstrapHelper->getClassMapping('span10');
		$mapClass['span11']         = $bootstrapHelper->getClassMapping('span11');
		$mapClass['span12']         = $bootstrapHelper->getClassMapping('span12');
		$mapClass['control-group']  = $bootstrapHelper->getClassMapping('control-group');
		$mapClass['control-label']  = $bootstrapHelper->getClassMapping('control-label');
		$mapClass['controls']       = $bootstrapHelper->getClassMapping('controls');
        $mapClass['input-small']    = $bootstrapHelper->getClassMapping('input-small');
        $mapClass['input-medium']   = $bootstrapHelper->getClassMapping('input-medium');
        $mapClass['input-large']    = $bootstrapHelper->getClassMapping('input-large');
        $mapClass['icon-tag']       = $bootstrapHelper->getClassMapping('icon-tag');
        $mapClass['icon-phone']     = $bootstrapHelper->getClassMapping('icon-phone');
        $mapClass['icon-mail']      = $bootstrapHelper->getClassMapping('icon-mail');
	}
	/**
	 * Function is used to check if the order can be cancelled 
	 */

	public static function allowCancelOrder($order_id){
		global $configClass;
		$user = Factory::getApplication()->getIdentity();
		$db = Factory::getContainer()->get('db');
		$db->setQuery("SELECT count(id) FROM `#__app_sch_orders` WHERE id = '$order_id' AND user_id = '".$user->id."' AND order_status IN ('P','S')");
		if($db->loadResult() == 0){
			return false;
		}

		$db->setQuery("SELECT count(id) FROM `#__app_sch_orders` WHERE id = '$order_id' AND order_status = 'C'");
		if($db->loadResult() > 0){
			return false;
		}

		// Nếu là admin thì return true luôn
		if ($user->authorise('core.admin') || $user->authorise('core.admin','com_osservicesbooking') || $user->authorise('osservicesbooking.orders','com_osservicesbooking')) {
			return true;
		}

		if($configClass['allow_cancel_request'] == 0)
		{
			return false;
		}
		else
		{
			$current_time = HelperOSappscheduleCommon::getRealTime();
			$cancel_before = $configClass['cancel_before'];
			$db->setQuery("SELECT * FROM `#__app_sch_order_items` WHERE order_id = '$order_id'");
			$items = $db->loadObjectList();
			if(count($items) > 0){
				foreach($items as $item){
					$start_time = $item->start_time;
					if($current_time + $cancel_before*3600 > $start_time){
						return false;
					}
				}
			}
			return true;
		}
	}

	public static function allowCancelOrderItem($order_item){
		global $configClass;
		if($configClass['allow_cancel_request'] == 0){
			return false;
		}else{
			$current_time = HelperOSappscheduleCommon::getRealTime();
			$cancel_before = $configClass['cancel_before'];
			$db = Factory::getContainer()->get('db');
			$db->setQuery("Select * from #__app_sch_order_items where id = '$order_item'");
			$item = $db->loadObject();
			if($current_time + $cancel_before*3600 > $item->start_time){
				return false;
			}
			return true;
		}
	}

	public static function getUserGroups(){
		$user = Factory::getApplication()->getIdentity();
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$query->select('group_id')->from('user_usergroup_map')->where('user_id="'.$user->id.'"');
		$db->setQuery($query);
		$userGroups = $db->loadColumn(0);
	}

	/**
	 * Check coupon available
	 *
	 * @param unknown_type $sid
	 */
	static function checkCouponAvailable()
	{
		$db    = Factory::getContainer()->get('db');
		$user  = Factory::getApplication()->getIdentity();
		$total = OsAppscheduleAjax::getOrderCostUsingTotalCostInTempOrderItem();

		// Lấy ngày NULL và ngày hiện tại
		$nullDate = $db->getNullDate();
		$nowDate  = Factory::getDate()->toSql();

		// Xây dựng query tối ưu
		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from($db->quoteName('#__app_sch_coupons', 'a'))
			->where($db->quoteName('a.published') . ' = 1')
			->where($db->quoteName('a.discount_by') . ' = 0')
			->where('(' . $db->quoteName('a.start_time') . ' IS NULL OR ' . $db->quoteName('a.start_time') . ' = ' . $db->quote($nullDate) . ' OR ' . $db->quoteName('a.start_time') . ' <= ' . $db->quote($nowDate) . ')')
			->where('(' . $db->quoteName('a.expiry_date') . ' IS NULL OR ' . $db->quoteName('a.expiry_date') . ' = ' . $db->quote($nullDate) . ' OR ' . $db->quoteName('a.expiry_date') . ' >= ' . $db->quote($nowDate) . ')')
			->where('(a.minimum_cost = 0 OR (a.minimum_cost > 0 AND a.minimum_cost <= ' . $db->quote($total) . '))')
			->where('a.access IN (' . implode(',', $user->getAuthorisedViewLevels()) . ')');

		$db->setQuery($query);
		
		return (int) $db->loadResult() > 0;
	}


	static function isAnyAvailableGroupDiscount($total = 0, $user_id = 0)
	{
		$db             = Factory::getContainer()->get('db');
		$query          = $db->getQuery(true);
		$nullDate       = $db->quote($db->getNullDate());
		$nowDate        = $db->quote(Factory::getDate()->toSql());
		$minSql			= "";
		if($total > 0)
		{
			$minSql		= " AND (minimum_cost = 0 OR (minimum_cost > 0 and minimum_cost <= '".$total."')) ";
		}
		$query->select('count(id)')->from('#__app_sch_coupons')->where('published = 1 '.$minSql.' AND discount_by = 1 AND (start_time = '.$nullDate.' or start_time <= '.$nowDate.') && (expiry_date = '.$nullDate.' or expiry_date >= '.$nowDate.')');
		$db->setQuery($query);
		$count          = $db->loadResult();
		if($count > 0)
		{
		    //next, check to see if user has permission to get this discount
			if($user_id > 0)
			{
				$user   = Factory::getUser($user_id);
			}
			else
			{	
				$user   = Factory::getApplication()->getIdentity();
			}
            $usergroups = $user->groups;
            $query->clear();
            $query->select('applied_groups')->from('#__app_sch_coupons')->where('published = 1 AND (minimum_cost = 0 OR (minimum_cost > 0 and minimum_cost <= '.$total.')) AND discount_by = 1 AND (start_time = '.$nullDate.' or start_time <= '.$nowDate.') && (expiry_date = '.$nullDate.' or expiry_date >= '.$nowDate.')');
            $db->setQuery($query);
            $applied_groups = $db->loadObjectList();
			foreach($applied_groups as $applied_group)
			{
				$applied_group = trim($applied_group->applied_groups);
				if($applied_group != '')
				{
					$applied_group = explode(",",$applied_group);
					foreach($applied_group as $g)
					{
						if(in_array($g,$usergroups))
						{
							return true;
						}
					}
					//return false;
				}
			}
			return false;
		}
		else
		{
			return false;
		}
	}

	static function getDiscount()
	{
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		$nullDate = $db->quote($db->getNullDate());
		$nowDate  = $db->quote(Factory::getDate()->toSql());
		$query->select('*')->from('#__app_sch_coupons')->where('published = 1 AND discount_by = 0 AND (start_time = '.$nullDate.' or start_time <= '.$nowDate.') && (expiry_date = '.$nullDate.' or expiry_date >= '.$nowDate.')');
		$db->setQuery($query);
		$discounts = $db->loadObject();
		return $discount;
	}

	static function getGroupDiscountAmount($user_id = 0)
	{
		$db				= Factory::getContainer()->get('db');
		$query			= $db->getQuery(true);
		$nullDate		= $db->quote($db->getNullDate());
		$nowDate		= $db->quote(Factory::getDate()->toSql());
		$query->select('*')->from('#__app_sch_coupons')->where('published = 1 AND discount_by = 1 AND (start_time = '.$nullDate.' or start_time <= '.$nowDate.') && (expiry_date = '.$nullDate.' or expiry_date >= '.$nowDate.')');
		$db->setQuery($query);
		$discounts		= $db->loadObjectList();

		if($user_id > 0)
		{
			$user		= Factory::getUser($user_id);
		}
		else
		{
			$user		= Factory::getApplication()->getIdentity();
		}
        $usergroups		= $user->groups;

		if(count($discounts))
		{
			foreach($discounts as $discount)
			{
				$applied_group = trim($discount->applied_groups);
				if($applied_group != '')
				{
					$applied_group = explode(",",$applied_group);
					foreach($applied_group as $g)
					{
						if(in_array($g,$usergroups))
						{
							return $discount;
						}
					}
				}
			}
		}
		return null;
	}

	static function getOrderGroupDiscount($check_discount = 1, $user_id = 0)
	{
		if($user_id > 0)
		{
			$user = Factory::getUser($user_id);
		}
		else
		{
			$user = Factory::getApplication()->getIdentity();
		}
		$total = OsAppscheduleAjax::getOrderCost($check_discount);
		$discount_value = 0;
		if($total > 0 && $user->id > 0 && OSBHelper::isAnyAvailableGroupDiscount())
		{
			$discount			= OSBHelper::getGroupDiscountAmount($user->id);
			$discount_amount	= $discount->discount;
			$discount_type		= $discount->discount_type;
			if($discount_type == 0)
			{
				$discount_value = $total*$discount_amount/100;
			}
			else
			{
				$discount_value = $discount_amount;
			}
		}
		return $discount_value;
	}

    /**
     * Generate article selection box
     *
     * @param int    $fieldValue
     * @param string $fieldName
     *
     * @return string
     */
    public static function getArticleInput($fieldValue, $fieldName = 'article_id')
    {
        HTMLHelper::_('jquery.framework');
        FormHelper::addFieldPath(JPATH_ADMINISTRATOR . '/components/com_content/models/fields');
		if (version_compare(JVERSION, '4.0.0-dev', 'ge'))
		{
			FormHelper::addFieldPrefix('Joomla\Component\Content\Administrator\Field');

		}
        $field = FormHelper::loadFieldType('Modal_Article');
		if (version_compare(JVERSION, '4.2.0-dev', 'ge'))
		{
			$field->setDatabase(Factory::getContainer()->get('db'));
		}
        $element = new SimpleXMLElement('<field />');
        $element->addAttribute('name', $fieldName);
        $element->addAttribute('select', 'true');
        $element->addAttribute('clear', 'true');

        $field->setup($element, $fieldValue);

        return $field->input;
    }

    public static function isAvailableDate($checkdate,$category,$employee_id,$vid,$sid = 0)
	{
		
		if($sid > 0)
		{
			$db = Factory::getContainer()->get('db');
			$db->setQuery("Select * from #__app_sch_services where id = '$sid'");
			$services = $db->loadObjectList();
		}
		else
		{
			$services  = OSBHelper::getServices($category->id,$employee_id,$vid);
		}
        $employees = OSBHelper::loadEmployees($services,$employee_id,$checkdate,$vid);
        $venue_check = 1;

        if($vid > 0)
		{
            $venue_check = OSBHelper::checkDateInVenue($vid,$checkdate);
        }
        if((OSBHelper::isOffDay($checkdate)) || count($services) == 0 || ! $employees || $venue_check == 0)
		{
            return false;
        }
		else
		{
			if(!self::checkTimeSlotsAvailables($services, $employees, date("Y-m-d",$checkdate), $vid))
			{
				return false;
			}
			else
			{
				return true;
			}
        }
    }

    static function returnFirstAvailableDate($checked_date,$category,$employee_id,$vid, $sid = 0)
	{
        if(self::isAvailableDate($checked_date,$category,$employee_id,$vid, $sid))
		{
            return date("Y-m-d",$checked_date);
        }
		else
		{
            return '';
        }
    }

    /**
     * This static function is used to send Order email after saving Order
     * @param $id
     * @param $order_status
     * @param $old_status
     */
    static function sendEmailAfterSavingOrder($id,$order_status,$old_status)
    {
        global $mainframe;
		$db = Factory::getContainer()->get('db');
        $configClass = OSBHelper::loadConfig();
		$db->setQuery("Select * from #__app_sch_orders where id = '$order_id'");
		$row			= $db->loadObject();
        if($order_status == "S" && $old_status != "S")
        {
			if($row->send_email == 0)
			{
				//send notification email to user
				HelperOSappscheduleCommon::sendEmail("confirm",$id);
				HelperOSappscheduleCommon::sendSMS('confirm',$id);
			}
            HelperOSappscheduleCommon::sendEmployeeEmail('employee_notification_new',$id,0);
            OSBHelper::updateGoogleCalendar($id);
        }

        if($order_status == "C" && $old_status != "C")
        {
			HelperOSappscheduleCommon::sendCancelledEmail($id);
			HelperOSappscheduleCommon::sendSMS('cancel',$id);
			HelperOSappscheduleCommon::sendEmail('customer_cancel_order',$id);
			HelperOSappscheduleCommon::sendEmployeeEmail('employee_order_cancelled_new',$id,0);
            if($configClass['integrate_gcalendar'] == 1)
            {
                OSBHelper::removeEventOnGCalendar($id);
            }
            if($configClass['waiting_list'] == 1)
            {
                OSBHelper::sendWaitingNotification($id);
            }
        }

        if($order_status == "A" && $old_status != "A")
        {
            HelperOSappscheduleCommon::sendEmail('attended_thankyou_email',$id);
        }

        if(($order_status != "C") && ($order_status != "S") && ($order_status != $old_status))
        {
            HelperOSappscheduleCommon::sendEmail("order_status_changed_to_customer",$id);
            HelperOSappscheduleCommon::sendSMS('order_status_changed_to_customer',$id);
        }
    }

    static function getDiscountGroups($group_ids)
	{
        $db = Factory::getContainer()->get('db');
        $query = $db->getQuery(true);
        if(trim($group_ids) != "")
		{
            $groupArr = explode(",",$group_ids);
            if(count($groupArr))
			{
                $temp = [];
                foreach($groupArr as $group){
                    $query->clear();
                    $query->select('title')->from('#__usergroups')->where('id="'.$group.'"');
                    $db->setQuery($query);
                    $temp[] = $db->loadResult();
                }
                return implode(",",$temp);
            }
        }
        return '';
    }

    /**
     * This static function is used to check if actived employee is available in Employees list
     * @param $employees
     * @param $eid
     * @return bool
     */
    static function isExployeeExist($employees, $eid)
	{
        foreach($employees  as $employee)
		{
            if($employee->id == $eid)
			{
                return true;
            }
        }
        return false;
    }

    /**
     * @param $time
     * @param string $format
     * @return string|void
     */
    static function convertToHoursMins($time, $format = '%02d:%02d') {
        if ($time < 1) {
            return;
        }
        $hours = floor($time / 60);
        $minutes = ($time % 60);
        return sprintf($format, $hours, $minutes);
    }

    /**
     * @return bool
     */
    public static function isEmptyCart()
	{
		$unique_cookie = OSBHelper::getUniqueCookie();
		
		// Nếu không có cookie, giỏ hàng chắc chắn trống
		if (empty($unique_cookie)) {
			return true;
		}
		
		$db = Factory::getContainer()->get('db');
		
		// Kiểm tra xem có đơn hàng nào với cookie này không
		$query = $db->getQuery(true)
			->select('id')
			->from($db->quoteName('#__app_sch_temp_orders'))
			->where($db->quoteName('unique_cookie') . ' LIKE ' . $db->quote($unique_cookie));
		$db->setQuery($query);
		$order_id = $db->loadResult();
		
		// Nếu không có đơn hàng, giỏ hàng trống
		if (!$order_id) {
			return true;
		}
		
		// Kiểm tra xem đơn hàng có mục nào không
		$query = $db->getQuery(true)
			->select('COUNT(*)')
			->from($db->quoteName('#__app_sch_temp_order_items'))
			->where($db->quoteName('order_id') . ' = ' . $db->quote($order_id));
		$db->setQuery($query);
		$item_count = $db->loadResult();
		
		// Nếu không có mục nào, giỏ hàng trống
		return ($item_count < 1);
	}


    public static function emptyCart()
	{
		$unique_cookie = OSBHelper::getUniqueCookie();
		
		// Nếu không có cookie, không cần làm gì
		if (empty($unique_cookie)) {
			return;
		}
		
		$db = Factory::getContainer()->get('db');
		
		// Lấy ID đơn hàng từ cookie
		$query = $db->getQuery(true)
			->select('id')
			->from($db->quoteName('#__app_sch_temp_orders'))
			->where($db->quoteName('unique_cookie') . ' = ' . $db->quote($unique_cookie));
		$db->setQuery($query);
		$order_id = $db->loadResult();
		
		// Nếu tìm thấy đơn hàng, xóa tất cả các mục trong đơn hàng đó
		if ($order_id) {
			$query = $db->getQuery(true)
				->delete($db->quoteName('#__app_sch_temp_order_items'))
				->where($db->quoteName('order_id') . ' = ' . $db->quote($order_id));
			$db->setQuery($query);
			$db->execute();
		}
	}

    public static function checkOrderWithOneService($order_id)
	{
		$db = Factory::getContainer()->get('db');
		// Tạo câu truy vấn sử dụng phương thức chuẩn hoá
		$query = $db->getQuery(true)
			->select('DISTINCT `sid`')
			->from('#__app_sch_order_items')
			->where('order_id = ' . (int)$order_id);

		// Thực thi câu truy vấn
		$db->setQuery($query);
		$items = $db->loadColumn(0);

		// Kiểm tra số lượng dịch vụ trong đơn hàng
		return count($items) > 1 ? 0 : $items[0];
	}


	public static function cal_days_in_month($calendar, $month, $year) 
	{
        return $month == 2 ? ($year % 4 ? 28 : ($year % 100 ? 29 : ($year % 400 ? 28 : 29))) : (($month - 1) % 7 % 2 ? 30 : 31);
    }

	public static function getDialCode($dial_code)
	{
		$db = Factory::getContainer()->get('db');
		if((int)$dial_code > 0)
		{
			$db->setQuery("Select dial_code from #__app_sch_dialing_codes where id = '$dial_code'");
			$dial_code = $db->loadResult();
			$dial_code = $dial_code;
			return $dial_code;
		}
		return '';
	}
	
	public static function getDepositAmount($amount)
	{
		$configClass  = self::loadConfig();
		$deposit_type = (int)$configClass['deposit_type'];
		$amount		  = (float)$amount;
		if($deposit_type == 0)
		{
			return $amount* (float)$configClass['deposit_payment']/100;
		}
		else
		{
			for($i = 1;$i<=5;$i++)
			{
				$from = (float)$configClass['from_'.$i];
				$to   = (float)$configClass['to_'.$i];
				$rate = (float)$configClass['rate_'.$i];
				if($from <= $amount && $amount <= $to && $to > 0)
				{
					return $rate;
				}
			}

			//can't find corresponding distance
			return $amount* (float) $configClass['deposit_payment']/100;
		}
	}

	public static function orderHasOneService($order_id)
	{
		$db = Factory::getContainer()->get('db');
		// Chuẩn hóa câu truy vấn
		$query = $db->getQuery(true)
			->select('DISTINCT `sid`')
			->from('#__app_sch_order_items')
			->where('order_id = ' . (int)$order_id);

		// Thực thi câu truy vấn
		$db->setQuery($query);
		$sids = $db->loadObjectList();

		// Kiểm tra số lượng dịch vụ
		return count($sids) === 1;
	}

	public static function getServiceIdOfOrder($order_id)
	{
		$db = Factory::getContainer()->get('db');
		// Chuẩn hóa câu truy vấn để lấy SID
		$query = $db->getQuery(true)
			->select('DISTINCT `sid`')
			->from('#__app_sch_order_items')
			->where('order_id = ' . (int)$order_id);

		$db->setQuery($query);
		$sid = $db->loadResult();

		if ($sid) {
			// Chuẩn hóa câu truy vấn để lấy thông tin dịch vụ
			$query = $db->getQuery(true)
				->select('*')
				->from('#__app_sch_services')
				->where('id = ' . (int)$sid);

			$db->setQuery($query);
			return $db->loadObject();
		}

		return null;
	}


	public static function colorbox()
	{
		static $loaded;

		if ($loaded === true)
		{
			return;
		}

		HTMLHelper::_('jquery.framework');

		$rootUri  = Uri::root(true);
		$document = Factory::getApplication()->getDocument();
		$document->addStyleSheet($rootUri . '/media/com_osservicesbooking/assets/js/colorbox/colorbox.min.css');
		$document->addScript($rootUri . '/media/com_osservicesbooking/assets/js/colorbox/jquery.colorbox.min.js');

		$activeLanguageTag   = Factory::getApplication()->getLanguage()->getTag();
		$allowedLanguageTags = ['ar-AA', 'bg-BG', 'ca-ES', 'cs-CZ', 'da-DK', 'de-DE', 'el-GR', 'es-ES', 'et-EE',
			'fa-IR', 'fi-FI', 'fr-FR', 'he-IL', 'hr-HR', 'hu-HU', 'it-IT', 'ja-JP', 'ko-KR', 'lv-LV', 'nb-NO', 'nl-NL',
			'pl-PL', 'pt-BR', 'ro-RO', 'ru-RU', 'sk-SK', 'sr-RS', 'sv-SE', 'tr-TR', 'uk-UA', 'zh-CN', 'zh-TW',
		];

		/// English is bundled into the source therefore we don't have to load it.
		if (in_array($activeLanguageTag, $allowedLanguageTags))
		{
			$document->addScript($rootUri . '/media/com_osservicesbooking/assets/js/colorbox/i18n/jquery.colorbox-' . $activeLanguageTag . '.js');
		}

		$loaded = true;
	}

	public static function getLinkedService($sid)
    {
        $db = Factory::getContainer()->get('db');
        $db->setQuery("Select linked_service from #__app_sch_service_linked where sid = '$sid'");
        $linkedServices = $db->loadColumn(0);
        return $linkedServices;
    }

	public static function loadTooltip()
	{
		if (version_compare(JVERSION, '4.0.0-dev', 'lt'))
		{
			HTMLHelper::_('behavior.tooltip');
		}
		else
		{
			HTMLHelper::_('bootstrap.tooltip', '.hasTooltip');
			HTMLHelper::_('bootstrap.tooltip', '.hasTip');
			$document = Factory::getApplication()->getDocument();
			$document->getWebAssetManager()->addInlineScript("
			document.addEventListener('DOMContentLoaded', function () {
				var tooltipOptions = {'html' : true, 'sanitize': false};      
					if (bootstrap.Tooltip) {
						var tooltipTriggerList = [].slice.call(document.querySelectorAll('.hastooltip'));
						var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
						  return new bootstrap.Tooltip(tooltipTriggerEl, tooltipOptions);
						});                                     
					}
				var tooltipOptions = {'html' : true, 'sanitize': false};      
					if (bootstrap.Tooltip) {
						var tooltipTriggerList = [].slice.call(document.querySelectorAll('.hasTip'));
						var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
						  return new bootstrap.Tooltip(tooltipTriggerEl, tooltipOptions);
						});                                     
					}  
			});
			");
		}
	}

	public static function loadOrderDetailsSMS($orderId, $itemId, $employeeId)
    {
        global $configClass;
        $db = Factory::getContainer()->get('db');
        $query = $db->getQuery(true);
		$query->select('*')->from('#__app_sch_orders')->where('id = '.$orderId);
		$db->setQuery($query);
		$order = $db->loadObject();
		$order_name = "";
		if($order->order_salutation != "") {  $order_name		= Text::_($order->order_salutation)." "; }
		if($order->order_first_name != "") {  $order_name		.= $order->order_first_name." "; }
		$order_name		.= $order->order_name;

		$query->clear();
        $query->select('*')->from('#__app_sch_order_items')->where('order_id = '.$orderId);
        if($employeeId > 0)
        {
            $query->where('eid = '.$employeeId);
        }
        if($itemId > 0)
        {
            $query->where('id = '.$itemId);
        }
        $db->setQuery($query);
        $rows = $db->loadObjectList();
        $returnData = "";
        if(count($rows))
        {
            foreach($rows as $row)
            {
                $returnData .= Text::_('OS_SERVICE').": ".self::getServiceName($row->sid)." (" . date($configClass['time_format'], $row->start_time) . " - " . date($configClass['time_format'], $row->end_time) . " " . $row->booking_date . ")";
                //only load employee in sms to customer and administrator
                if((int) $employeeId == 0)
                {
                    $returnData .= " ".Text::_('OS_EMPLOYEE').": ".self::getEmployeeName($row->eid);
                }
				$returnData .= " ".Text::_('OS_CUSTOMER').": ".$order_name;
                $returnData .= "\n\r";
            }
        }
        return $returnData;
    }

    public static function getServiceName($sid)
    {
        $db = Factory::getContainer()->get('db');
        $query = $db->getQuery(true);
        $query->select('service_name')->from('#__app_sch_services')->where('id = '.$sid);
        $db->setQuery($query);
        return $db->loadResult();
    }

    public static function getEmployeeName($eid)
    {
        $db = Factory::getContainer()->get('db');
        $query = $db->getQuery(true);
        $query->select('employee_name')->from('#__app_sch_employee')->where('id = '.$eid);
        $db->setQuery($query);
        return $db->loadResult();
    }

	public static function applyVenuFeature()
	{
		global $configClass;
		$configClass = self::loadConfig();
		if($configClass['apply_venue'] == 1)
		{
			$db = Factory::getContainer()->get('db');
			$db->setQuery("Select count(id) from #__app_sch_venues where published = '1'");
			$venues = $db->loadResult();
			if($venues == 1)
			{
				return true;
			}
		}
		return false;
	}

	public static function getVenueID()
	{
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select id from #__app_sch_venues where published = '1'");
		return $db->loadResult();
	}

	public static function returnGoogleMapScript()
	{
		$config = self::loadConfig();
		if($config['google_key'] != "")
		{
			$keyScript = "&key=".$config['google_key'];
		}
		return "https://maps.googleapis.com/maps/api/js?v=3.exp&sensor=false".$keyScript;
	}

    public static function canRefundOrder($row)
    {
        if ($row
            && $row->order_upfront > 0
            && $row->order_payment
            && ($row->transaction_id != '' || ($row->transaction_id == '' && $row->order_payment == 'os_prepaid'))
            && $row->order_status == 'S'
            && $row->refunded == 0)
        {
            $method = os_payments::getPaymentMethod($row->order_payment);

            if ($method && method_exists($method, 'supportRefundPayment') && $method->supportRefundPayment())
            {
                return true;
            }
        }

        return false;
    }

	static function updateOrderCustomFieldUserProfile($orderId, $userId, $fieldMapping, $field)
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		if($userId > 0)
		{
			if($configClass['field_integration'] == 1)
			{
				$userProfilePluginEnabled = PluginHelper::isEnabled('user', 'profile');
				$profileFields            = ['address1', 'address2', 'city', 'region', 'country', 'postal_code', 'phone', 'website', 'favoritebook', 'aboutme', 'dob'];
				if ($userProfilePluginEnabled)
				{
					if(in_array($fieldMapping, $profileFields))
					{
						$key = 'profile.' . $fieldMapping;

						$db->setQuery("Select profile_value from #__user_profiles where user_id = '$userId' and profile_key = '$key'");
						$fieldValue = $db->loadResult();
						$fieldValue = json_decode($fieldValue, true);	
					}
					else
					{
						$db->setQuery("Select a.`value` from #__fields_values as a inner join #__fields as b on a.field_id = b.id where a.item_id = '$userId' and b.name = ".$db->quote($fieldMapping));
						$fieldValue = $db->loadResult();
					}
					$db->setQuery("Insert into #__app_sch_field_data (id, order_id, fid, fvalue) values (NULL, ".$orderId.", ".$field->id.",  '".$fieldValue."')");
					$db->execute();
				}
			}
			elseif($configClass['field_integration'] == 2)
			{
				$query->select('a.id')->from('#__jsn_users AS a')->where('a.id = ' . $userId);
				$db->setQuery($query);
				$profileId = $db->loadResult();

				// Get list of fields in #__jsn_users table
				//$mappingField = $configClass[$field.'_mapping'];
				if($mappingField != "")
				{
					$query = $db->getQuery(true);
					$query->select($fieldMapping)
						->from('#__jsn_users')
						->where('id=' . $userId);
					$db->setQuery($query);
					$fieldValue = $db->loadResult();
					if($fieldValue != "")
					{
						$db->setQuery("Insert into #__app_sch_field_data (id, order_id, fid, fvalue) values (NULL, ".$orderId.", ".$field->id.",  '".$fieldValue."')");
						$db->execute();
					}
				}
			}
		}
	}

	static function updateOrderFieldUserProfile($orderId, $userId, $fieldMapping, $field)
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		if($userId > 0)
		{
			if($configClass['field_integration'] == 1)
			{
				$userProfilePluginEnabled = PluginHelper::isEnabled('user', 'profile');
				$profileFields            = ['address1', 'address2', 'city', 'region', 'country', 'postal_code', 'phone', 'website', 'favoritebook', 'aboutme', 'dob'];
				if ($userProfilePluginEnabled )
				{	
					if(in_array($fieldMapping, $profileFields))
					{
						$key = 'profile.' . $fieldMapping;

						$db->setQuery("Select profile_value from #__user_profiles where user_id = '$userId' and profile_key = '$key'");
						$fieldValue = $db->loadResult();
						$fieldValue = json_decode($fieldValue, true);
					}
					else
					{
						$db->setQuery("Select a.`value` from #__fields_values as a inner join #__fields as b on a.field_id = b.id where a.item_id = '$userId' and b.name = ".$db->quote($fieldMapping));
						$fieldValue = $db->loadResult();
					}
					$db->setQuery("Update #__app_sch_orders set order_".$field." = '$fieldValue' where id = '$orderId'");
					$db->execute();
				}
			}
			elseif($configClass['field_integration'] == 2)
			{
				$query->select('a.id')->from('#__jsn_users AS a')->where('a.id = ' . $userId);
				$db->setQuery($query);
				$profileId = $db->loadResult();

				// Get list of fields in #__jsn_users table
				$mappingField = $configClass[$field.'_mapping'];
				if($mappingField != "")
				{
					$query = $db->getQuery(true);
					$query->select($mappingField)
						->from('#__jsn_users')
						->where('id=' . $userId);
					$db->setQuery($query);
					$fieldValue = $db->loadResult();
					$db->setQuery("Update #__app_sch_orders set order_".$field." = '$fieldValue' where id = '$orderId'");
					$db->execute();
				}
			}
		}
	}

	static function updateUserProfile($userId, $fieldMapping, $fieldValue)
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		if($userId > 0)
		{
			if($configClass['field_integration'] == 1)
			{
				$userProfilePluginEnabled = PluginHelper::isEnabled('user', 'profile');
				$profileFields            = ['address1', 'address2', 'city', 'region', 'country', 'postal_code', 'phone', 'website', 'favoritebook', 'aboutme', 'dob'];
				if ($userProfilePluginEnabled)
				{
					if(in_array($fieldMapping, $profileFields))
					{
						$key = 'profile.' . $fieldMapping;
						$query->delete('#__user_profiles')
							->where('user_id = ' . $userId)
							->where('profile_key = "'.$key.'"');
						$db->setQuery($query);
						$db->execute();

						$db->setQuery("Insert into #__user_profiles ( user_id, profile_key, profile_value) values ('$userId','$key',".$db->quote(json_encode($fieldValue)).")");
						$db->execute();
					}

					else
					{
						$db->setQuery("Select id from #__fields where name = ".$db->quote($fieldMapping)." and `context` like 'com_users.user'");
						$field_id = $db->loadResult();
						if((int) $field_id > 0)
						{
							$db->setQuery("Delete from #__fields_values where item_id = '$userId' and field_id = ".$field_id);
							$db->execute();
							$db->setQuery("Insert into #__fields_values (field_id, item_id, `value`) values ($field_id, $userId, ".$db->quote($fieldValue).")");
							$db->execute();
						}
					}
				}
			}
			elseif($configClass['field_integration'] == 2)
			{
				$query->select('a.id')->from('#__jsn_users AS a')->where('a.id = ' . $userId);
				$db->setQuery($query);
				$profileId = $db->loadResult();

				// Get list of fields in #__jsn_users table
				$fieldList = array_keys($db->getTableColumns('#__jsn_users'));
				if ($fieldMapping && in_array($fieldMapping, $fieldList) && isset($fieldValue))
				{
					if (is_string($fieldValue) && is_array(json_decode($fieldValue)))
					{
						$fieldValue = implode('|*|', json_decode($fieldValue));
					}
					if ($profileId)
					{
						// Update User
						$query = "Update #__jsn_users set `".$fieldMapping."` = ".$db->quote($fieldValue)." where id = '$userId'";
						$db->setQuery($query);
						$db->execute();
					}
					else
					{
						// New User
						$query = "INSERT INTO #__jsn_users(id," .$fieldMapping . ") VALUES(" . $userId . ", " . $db->quote($fieldValue) . ")";
						$db->setQuery($query);
						$db->execute();
					}
				}
			}
		}
	}

	public static function getChoicesJsSelect($html, $hint = '')
	{
		static $isJoomla4;

		if ($isJoomla4 === null)
		{
			$isJoomla4 = self::isJoomla4();
		}

		if ($isJoomla4)
		{
			Text::script('JGLOBAL_SELECT_NO_RESULTS_MATCH');
			Text::script('JGLOBAL_SELECT_PRESS_TO_SELECT');

			Factory::getApplication()->getDocument()->getWebAssetManager()
				->usePreset('choicesjs')
				->useScript('webcomponent.field-fancy-select');

			$attributes = [];

			$hint = $hint ?: Text::_('JGLOBAL_TYPE_OR_SELECT_SOME_OPTIONS');

			$attributes[] = 'placeholder="' . $hint . '""';
			$attributes[] = 'search-placeholder="' . $hint . '""';


			return '<joomla-field-fancy-select ' . implode(' ', $attributes) . '>' . $html . '</joomla-field-fancy-select>';
		}

		return $html;
	}

	/**
	 * Helper method to write data to a log file, for debuging purpose
	 *
	 * @param   string  $logFile
	 * @param   array   $data
	 * @param   string  $message
	 */
	public static function logData($logFile, $data = [], $message = null)
	{
		$text = '[' . gmdate('m/d/Y g:i A') . '] - ';

		foreach ($data as $key => $value)
		{
			$text .= "$key=$value, ";
		}

		$text .= $message;

		$fp = fopen($logFile, 'a');
		fwrite($fp, $text . "\n\n");
		fclose($fp);
	}

	/**
	 * Method to request user login before they can access to this page
	 *
	 * @param   string  $msg  The redirect message
	 *
	 * @throws Exception
	 */
	static function requestLogin($msg = 'OS_PLEASE_LOGIN')
	{
		if (Factory::getUser()->get('id'))
		{
			return;
		}

		$app    = Factory::getApplication();
		$active = $app->getMenu()->getActive();

		$option = isset($active->query['option']) ? $active->query['option'] : '';
		$view   = isset($active->query['view']) ? $active->query['view'] : '';

		if ($option == 'com_osservicesbooking')
		{
			$returnUrl = 'index.php?Itemid=' . $active->id;
		}
		else
		{
			$returnUrl = Uri::getInstance()->toString();
		}

		$url = Route::_('index.php?option=com_users&view=login&return=' . base64_encode($returnUrl), false);

		$app->enqueueMessage(Text::_($msg));
		$app->redirect($url);
	}

	public static function banned()
	{
		global $configClass;
		if($configClass['banned_ipaddress'] != "")
		{
			$bannedIpAddress = $configClass['banned_ipaddress'];
			$bannedIpAddress = explode("\r\n",$bannedIpAddress);
			if(count($bannedIpAddress) > 0)
			{
				$myIPaddress = self::get_ip_address();
				if(in_array($myIPaddress, $bannedIpAddress))
				{
					throw new Exception(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
				}
			}
		}
		$user = Factory::getApplication()->getIdentity();
		if($configClass['banned_users'] != "" && $user->id > 0)
		{
			$bannedUsers	= $configClass['banned_users'];
			$bannedUsers	= explode("\r\n",$bannedUsers);
			if(count($bannedUsers) > 0)
			{
				if(in_array($user->id, $bannedUsers) || in_array($user->username, $bannedUsers))
				{
					throw new Exception(Text::_('OS_YOU_DONT_HAVE_PERMISSION_TO_GO_TO_THIS_AREA'));
				}
			}
		}
	}

	/**
     * Get IP address of customers
     *
     * @return unknown
     */
    public static function get_ip_address()
    {
        foreach (array(
                     'HTTP_CLIENT_IP',
                     'HTTP_X_FORWARDED_FOR',
                     'HTTP_X_FORWARDED',
                     'HTTP_X_CLUSTER_CLIENT_IP',
                     'HTTP_FORWARDED_FOR',
                     'HTTP_FORWARDED',
                     'REMOTE_ADDR') as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
                        return $ip;
                    }
                }
            }
        }
    }

	public static function allowRemainPayment($orderId)
	{
		global $configClass;
		$configClass = self::loadConfig();
		$db			= Factory::getContainer()->get('db');
		$user		= Factory::getApplication()->getIdentity();
		if($configClass['allow_remain_payment'] == 0)
		{
			return false;
		}
		if((int)$orderId == 0)
		{
			return false;
		}
		$db->setQuery("Select * from `#__app_sch_orders` where id = '$orderId'");
		$order		= $db->loadObject();
		

		if($user->id == 0)
		{
			return false;
		}
		elseif($user->id != $order->user_id)
		{
			return false;
		}
		else
		{
			if($configClass['disable_payments'] == 0)
			{
				return false;
			}
			else
			{
				if($order->order_payment == "os_offline" && $order->make_remain_payment == 0)
				{
					return true;
				}
				else
				{
					//echo $order->order_status."|".$order->make_remain_payment."|".$order->order_upfront."|".$order->order_final_cost;die();
			
					if($order->order_status == "S" && $order->make_remain_payment == 0 && $order->order_upfront < $order->order_final_cost)
					{
						return true;
					}
				}
				return false;
			}
		}
	}

	public static function generateNotifyUrl($orderId, $isRemain, $paymentMethod)
	{
		$siteUrl = Uri::root();
		if($isRemain == 1)
		{
			return $siteUrl . "index.php?option=com_osservicesbooking&task=defaul_paymentconfirm&remainPayment=1&id=".$orderId."&payment_method=".$paymentMethod;
		}
		else
		{
			return $siteUrl . "index.php?option=com_osservicesbooking&task=defaul_paymentconfirm&id=".$orderId."&payment_method=".$paymentMethod;
		}
	}

	public static function generatePaymentCancelUrl($orderId, $isRemain, $Itemid)
	{
		$siteUrl = Uri::root();
		if($isRemain == 1)
		{
			return $siteUrl . "index.php?option=com_osservicesbooking&task=default_paymentcancel&remainPayment=1&id=".$orderId."&Itemid=".$Itemid;
		}
		else
		{
			return $siteUrl . "index.php?option=com_osservicesbooking&task=default_paymentcancel&id=".$orderId."&Itemid=".$Itemid;
		}
	}

	public static function generatePaymentReturnUrl($orderId, $isRemain, $Itemid)
	{
		$siteUrl = Uri::root();
		if($isRemain == 1)
		{
			return $siteUrl . "index.php?option=com_osservicesbooking&task=default_paymentreturn&remainPayment=1&id=".$orderId."&Itemid=".$Itemid;
		}
		else
		{
			return $siteUrl . "index.php?option=com_osservicesbooking&task=default_paymentreturn&id=".$orderId."&Itemid=".$Itemid;
		}
	}

	public static function isHavingCommercialFields()
	{
		global $configClass;
		$db = Factory::getContainer()->get('db');
		if($configClass['disable_payments'] == 1)
		{
			$query = "Select count(a.id) from #__app_sch_field_options as a inner join #__app_sch_fields as b on a.field_id = b.id where b.published = '1' and a.additional_price > 0 and b.field_area = '1' and b.field_type in (1,2) ";
			$db->setQuery($query);
			$count = $db->loadResult();
			if($count > 0)
			{
				return true;
			}
		}
		return false;
	}

	/*
	public static function checkLimitBooking($email, $limit_by, $limit_booking, $db)
	{
		$config = Factory::getApplication()->getConfig();
		$date	= Factory::getDate('now', $config->get('offset'));
		switch($limit_by)
		{
			case "0":
				$date->setTime(0, 0, 0);
				$date->setTimezone(new DateTimeZone('UCT'));
				$fromDate = $date->toSql(true);
				$date     = Factory::getDate('now', $config->get('offset'));
				$date->setTime(23, 59, 59);
				$date->setTimezone(new DateTimeZone('UCT'));
				$toDate = $date->toSql(true);
			break;
			case "1":
                $monday = clone $date->modify( 'Monday this week');
                $monday->setTime(0, 0, 0);
                $monday->setTimezone(new DateTimeZone('UCT'));
                $fromDate = $monday->toSql(true);
                $sunday   = clone $date->modify('Sunday this week');
                $sunday->setTime(23, 59, 59);
                $sunday->setTimezone(new DateTimeZone('UCT'));
                $toDate = $sunday->toSql(true);
			break;
			case "2":
				$date->setDate($date->year, $date->month, 1);
                $date->setTime(0, 0, 0);
                $date->setTimezone(new DateTimeZone('UCT'));
                $fromDate = $date->toSql(true);
                $date     = Factory::getDate('now', $config->get('offset'));
                $date->setDate($date->year, $date->month, $date->daysinmonth);
                $date->setTime(23, 59, 59);
                $date->setTimezone(new DateTimeZone('UCT'));
                $toDate = $date->toSql(true);
			break;
		}
		$query = $db->getQuery(true);
		$query->select('count(id)')->from('#__app_sch_orders')->where('order_email='.$db->quote($email))->where('order_status in ("P","S","A")')->where('order_date >= ' . $db->quote($fromDate))->where('order_date <=' . $db->quote($toDate));
		$db->setQuery($query);

		$count = $db->loadResult();
		if($count >= $limit_booking)
		{
			return false;
		}
		else
		{
			return true;
		}
	}

	

	public static function checkLimitBookingOrderItems($email, $limit_by, $limit_booking, $db, $order, $unique_cookie)
	{
		$config = Factory::getApplication()->getConfig();
		$bdate  = $order->booking_date;
		$date	= Factory::getDate($bdate, $config->get('offset'));
		
		switch($limit_by)
		{
			case "0":
				$date->setTime(0, 0, 0);
				$date->setTimezone(new DateTimeZone('UCT'));
				$fromDate = $date->toSql(true);
				$date     = Factory::getDate($bdate, $config->get('offset'));
				$date->setTime(23, 59, 59);
				$date->setTimezone(new DateTimeZone('UCT'));
				$toDate = $date->toSql(true);
			break;
			case "1":
                $monday = clone $date->modify( 'Monday this week');
                $monday->setTime(0, 0, 0);
                $monday->setTimezone(new DateTimeZone('UCT'));
                $fromDate = $monday->toSql(true);
                $sunday   = clone $date->modify('Sunday this week');
                $sunday->setTime(23, 59, 59);
                $sunday->setTimezone(new DateTimeZone('UCT'));
                $toDate = $sunday->toSql(true);
			break;
			case "2":
				$date->setDate($date->year, $date->month, 1);
                $date->setTime(0, 0, 0);
                $date->setTimezone(new DateTimeZone('UCT'));
                $fromDate = $date->toSql(true);
                $date     = Factory::getDate($bdate, $config->get('offset'));
                $date->setDate($date->year, $date->month, $date->daysinmonth);
                $date->setTime(23, 59, 59);
                $date->setTimezone(new DateTimeZone('UCT'));
                $toDate = $date->toSql(true);
			break;
		}

		$query = "Select count(a.id) from #__app_sch_order_items as a inner join #__app_sch_orders as b on a.order_id = b.id where b.order_email=".$db->quote($email)." and order_status in ('P','S','A') and a.booking_date >= ".$db->quote($fromDate) ." and booking_date <= ".$db->quote($toDate);

		$db->setQuery($query);

		$count = $db->loadResult();

		$query = "Select count(a.id) from #__app_sch_temp_order_items as a inner join #__app_sch_temp_orders as b on a.order_id = b.id where b.unique_cookie=".$db->quote($unique_cookie)." and a.booking_date >= ".$db->quote($fromDate) ." and booking_date <= ".$db->quote($toDate);

		$db->setQuery($query);
		$count1 = $db->loadResult();

		$total = (int) $count + (int) $count1;

		if($total > $limit_booking)
		{
			return false;
		}
		else
		{
			return true;
		}
	}
	*/

	public static function checkLimitBooking($email, $limit_by, $limit_booking, $db)
	{
		$config = Factory::getApplication()->getConfig();
		list($fromDate, $toDate) = self::getBookingDateRange('now', $limit_by, $config->get('offset'));

		$query = $db->getQuery(true)
			->select('COUNT(id)')
			->from($db->quoteName('#__app_sch_orders'))
			->where($db->quoteName('order_email') . ' = ' . $db->quote($email))
			->where($db->quoteName('order_status') . ' IN ("P", "S", "A")')
			->where($db->quoteName('order_date') . ' BETWEEN ' . $db->quote($fromDate) . ' AND ' . $db->quote($toDate));

		$db->setQuery($query);
		return (int) $db->loadResult() < $limit_booking;
	}

	public static function checkLimitBookingOrderItems($email, $limit_by, $limit_booking, $db, $order, $unique_cookie)
	{
		$config = Factory::getApplication()->getConfig();
		list($fromDate, $toDate) = self::getBookingDateRange($order->booking_date, $limit_by, $config->get('offset'));

		// Truy vấn đếm số lượng booking đã đặt
		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->join('INNER', $db->quoteName('#__app_sch_orders', 'b') . ' ON a.order_id = b.id')
			->where($db->quoteName('b.order_email') . ' = ' . $db->quote($email))
			->where($db->quoteName('b.order_status') . ' IN ("P", "S", "A")')
			->where($db->quoteName('a.booking_date') . ' BETWEEN ' . $db->quote($fromDate) . ' AND ' . $db->quote($toDate));

		$db->setQuery($query);
		$count = (int) $db->loadResult();

		// Truy vấn đếm số lượng booking tạm thời
		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from($db->quoteName('#__app_sch_temp_order_items', 'a'))
			->join('INNER', $db->quoteName('#__app_sch_temp_orders', 'b') . ' ON a.order_id = b.id')
			->where($db->quoteName('b.unique_cookie') . ' = ' . $db->quote($unique_cookie))
			->where($db->quoteName('a.booking_date') . ' BETWEEN ' . $db->quote($fromDate) . ' AND ' . $db->quote($toDate));

		$db->setQuery($query);
		$count1 = (int) $db->loadResult();

		return ($count + $count1) <= $limit_booking;
	}

	/**
	 * Hàm hỗ trợ lấy khoảng thời gian dựa vào $limit_by
	 */
	public static function getBookingDateRange($bdate, $limit_by, $offset)
	{
		$date = Factory::getDate($bdate, $offset);

		switch ($limit_by) {
			case "1": // Giới hạn theo tuần
				$fromDate = clone $date;
				$fromDate->modify('Monday this week')->setTime(0, 0, 0)->setTimezone(new DateTimeZone('UTC'));
				
				$toDate = clone $date;
				$toDate->modify('Sunday this week')->setTime(23, 59, 59)->setTimezone(new DateTimeZone('UTC'));
				break;

			case "2": // Giới hạn theo tháng
				$fromDate = clone $date;
				$fromDate->setDate($date->year, $date->month, 1)->setTime(0, 0, 0)->setTimezone(new DateTimeZone('UTC'));

				$toDate = clone $date;
				$toDate->setDate($date->year, $date->month, $date->daysinmonth)->setTime(23, 59, 59)->setTimezone(new DateTimeZone('UTC'));
				break;

			default: // Giới hạn theo ngày
				$fromDate = clone $date;
				$fromDate->setTime(0, 0, 0)->setTimezone(new DateTimeZone('UTC'));

				$toDate = clone $date;
				$toDate->setTime(23, 59, 59)->setTimezone(new DateTimeZone('UTC'));
		}

		return [$fromDate->toSql(true), $toDate->toSql(true)];
	}



	public static function countAppointments($name, $email)
	{
		$db = Factory::getContainer()->get('db');

		$query = $db->getQuery(true)
			->select('COUNT(a.id)')
			->from($db->quoteName('#__app_sch_order_items', 'a'))
			->join('INNER', $db->quoteName('#__app_sch_orders', 'b') . ' ON a.order_id = b.id')
			->where($db->quoteName('b.order_name') . ' LIKE ' . $db->quote($name))
			->where($db->quoteName('b.order_email') . ' LIKE ' . $db->quote($email))
			->where($db->quoteName('b.order_status') . ' = ' . $db->quote('S'));

		$db->setQuery($query);
		
		return (int) $db->loadResult();
	}


	public static function loadWeekDays($arr)
	{
		$tmp = [];
		foreach($arr as $day)
		{
			switch ($day)
			{
				case "1":
					$tmp[] = Text::_('OS_MON');
				break;
				case "2":
					$tmp[] = Text::_('OS_TUE');
				break;
				case "3":
					$tmp[] = Text::_('OS_WED');
				break;
				case "4":
					$tmp[] = Text::_('OS_THU');
				break;
				case "5":
					$tmp[] = Text::_('OS_FRI');
				break;
				case "6":
					$tmp[] = Text::_('OS_SAT');
				break;
				case "7":
					$tmp[] = Text::_('OS_SUN');
				break;
			}
		}
		return $tmp;
	}

	public static function generateTip($tipContent)
	{
		?>
			<span class="hasTooltip hasTip" title="<?php echo $tipContent;?>">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle-fill" viewBox="0 0 16 16">
				  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM5.496 6.033h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286a.237.237 0 0 0 .241.247zm2.325 6.443c.61 0 1.029-.394 1.029-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94 0 .533.425.927 1.01.927z"/>
				</svg>
			</span>
		<?php
	}

	public static function isAvailableVenue()
	{
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select count(id) from #__app_sch_venues where published = '1'");
		$countVenue = $db->loadResult();
		if($countVenue > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	public static function showAdditionalPart($orderId)
	{
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select count(id) from #__app_sch_fields where published = '1' and field_area = '0'");
		$count = $db->loadResult();
		if($count > 0)
		{
			return true;
		}
		else
		{
			$query = "Select count(a.id) from #__app_sch_order_items as a left join #__app_sch_services as b on b.id = a.sid where a.order_id = '$orderId' and b.service_time_type = '1'";
			$db->setQuery($query);
			$count = $db->loadResult();
			if($count > 0)
			{
				return true;
			}
		}
		return false;
	}

	public static function loadChartJS()
	{
		?>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.3.0/Chart.min.js"></script>
		<?php
	}

	public static function isEmployee()
	{
		$user = Factory::getApplication()->getIdentity();
		$db = Factory::getContainer()->get('db');

		$query = $db->getQuery(true)
			->select('COUNT(id)')
			->from($db->quoteName('#__app_sch_employee'))
			->where($db->quoteName('user_id') . ' = ' . (int) $user->id)
			->where($db->quoteName('published') . ' = 1');

		$db->setQuery($query);
		
		return (bool) $db->loadResult();
	}


	public static function logMail($email_type, $orderID = 0, $email = '', $subject = '', $body = '')
	{
		$db				= Factory::getContainer()->get('db');
		require_once JPATH_ROOT . '/administrator/components/com_osservicesbooking/tables/log.php';
		$row			= new OsAppTableLog($db); 
		if($email != "" && $subject != "" && $body != "")
		{
			$row->id		= 0;
			$row->email_key = $email_type;
			$row->order_id	= $orderID;
			$row->received_email_address = $email;
			$row->subject   = $subject;
			$row->body		= $body;
			$row->sent_on   = Factory::getDate()->format("Y-m-d H:i:s");
			$row->store();
		}
	}

	static function getState($stateId)
	{
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select state_name from #__app_sch_states where id = '$stateId'");
		return $db->loadResult();
	}

	/**
	 * Order fields in the booking form
	 *
	 * @param unknown_type $field
	 */
	public static function orderField($field,$order_id)
	{
		global $mainframe,$mapClass,$configClass;
		$db			= Factory::getContainer()->get('db');
		$user		= Factory::getApplication()->getIdentity();
		$userId		= 0;
		if($order_id > 0)
		{
			$db->setQuery("Select user_id from #__app_sch_orders where id = '$order_id'");
			$userId = $db->loadResult();
		}
		if($userId == 0 && !Factory::getApplication()->isClient('administrator'))
		{
			$userId = $user->id;
		}
		if($configClass['field_integration'] == 1 && (int) $userId > 0 && $field->field_mapping != "")
		{
			$query = $db->getQuery(true);
			$query->select('profile_value')
				->from('#__user_profiles')
				->where('user_id=' . $userId)
				->where('profile_key = "profile.'.$field->field_mapping.'"');
			$db->setQuery($query);
			$value = $db->loadResult();
			if($value != "")
			{
				$field->value = $value;
				$field->value = str_replace('"','',$field->value);
			}
			else
			{
				$db->setQuery("Select a.`value` from #__fields_values as a inner join #__fields as b on a.field_id = b.id where a.item_id = '$userId' and b.name = ".$db->quote($field->field_mapping));
				$value = $db->loadResult();
				if($value != "")
				{
					$field->value = $value;
				}
			}
		}
		elseif($configClass['field_integration'] == 2 && (int) $userId > 0 && $field->field_mapping != "")
		{
			$query = $db->getQuery(true);
			$query->select($field->field_mapping)
				->from('#__jsn_users')
				->where('id=' . $userId);
			$db->setQuery($query);
			$field->value = $db->loadResult();
		}
		switch ($field->field_type)
		{
			case "0":
				self::orderInputbox($field,$order_id);
			break;
			case "1":
				self::orderSelectList($field,$order_id);
			break;
			case "2":
				self::orderCheckboxes($field,$order_id);
			break;
			case "3":
				self::orderImage($field,$order_id);
			break;
            case "4":
                self::orderUpload($field,$order_id);
            break;
			case "5":
                self::showMessage($field,$order_id);
            break;
		}
	}

	static function orderUpload($field,$order_id)
    {
        global $configClass;
        $allowed_file_types = $configClass['allowed_file_types'];
        if($allowed_file_types == "")
        {
            $allowed_file_types = "pdf,doc,docx,xls,xlsx";
        }
        $preg = "";
        if($allowed_file_types != "")
        {
            $allowed_file_types = explode(",", $allowed_file_types);
            for($i= 0 ;$i<count($allowed_file_types);$i++)
            {
                $allowed_file_types[$i] = "\.".$allowed_file_types[$i];
            }
            $allowed_file_types = implode("|",$allowed_file_types);
            $preg = "/(".$allowed_file_types.")$/i";
        }
		if($field->required == 1)
		{
			$requiredCss = "validate[required]";
		}
		else
		{
			$requiredCss = "";
		}
        $db = Factory::getContainer()->get('db');
        $db->setQuery("Select `fvalue` from #__app_sch_field_data where fid = '$field->id' and order_id = '$order_id'");
        $fvalue = $db->loadResult();
        if($fvalue != "")
		{
            if(file_exists(JPATH_ROOT.'/images/osservicesbooking/fields/'.$fvalue))
            {
                ?>
                <a href="<?php echo Uri::root();?>images/osservicesbooking/fields/<?php echo $fvalue;?>"><?php echo Text::_('OS_FILE_UPLOADED');?></a>
                <div class="clearfix"></div>
                <input type="checkbox" onClick="javascript:changeValue('remove_file_<?php echo $field->id;?>');" name="remove_file_<?php echo $field->id;?>" id="remove_file_<?php echo $field->id;?>" value="0" /> <?php echo Text::_('OS_REMOVE');?>
                <div class="clearfix"></div>
                <?php
            }
        }
        ?>
        <input type="hidden" value="<?php echo $fvalue;?>" name="old_field_<?php echo $field->id?>" id="old_field_<?php echo $field->id?>"/>
        <input type="file" onchange="return fileValidation<?php echo $field->id?>();" name="field_<?php echo $field->id?>" id="field_<?php echo $field->id?>" class="input-large form-control ilarge <?php echo $requiredCss;?>" />
        <input type="hidden" name="field_<?php echo $field->id?>_required" id="field_<?php echo $field->id?>_required" value="<?php echo $field->required?>" />
        <input type="hidden" name="field_<?php echo $field->id?>_label" id="field_<?php echo $field->id?>_label" value="<?php echo OSBHelper::getLanguageFieldValue($field,'field_label');?>" />
        <input type="hidden" name="field_<?php echo $field->id?>_type" id="field_<?php echo $field->id?>_type" value="image" />
        <script>
            function fileValidation<?php echo $field->id?>()
            {
                var fileInput = document.getElementById('field_<?php echo $field->id?>');

                var filePath = fileInput.value;

                // Allowing file type
                var allowedExtensions = <?php echo $preg;?>;

                if (!allowedExtensions.exec(filePath)) {
                    alert('<?php echo Text::_('OS_INVALID_FILE_TYPE');?>');
                    fileInput.value = '';
                    return false;
                }
            }
        </script>
        <?php
    }

	static function orderImage($field,$order_id){
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select `fvalue` from #__app_sch_field_data where fid = '$field->id' and order_id = '$order_id'");
		$fvalue = $db->loadResult();
		if($fvalue != ""){
			if(file_exists(JPATH_ROOT.'/images/osservicesbooking/fields/'.$fvalue)){
				?>
				<img src="<?php echo Uri::root();?>images/osservicesbooking/fields/<?php echo $fvalue;?>" width="120"/>
				<div class="clearfix"></div>
				<input type="checkbox" onClick="javascript:changeValue('remove_picture_<?php echo $field->id;?>');" name="remove_picture_<?php echo $field->id;?>" id="remove_picture_<?php echo $field->id;?>" value="0" /> <?php echo Text::_('OS_REMOVE');?>
				<div class="clearfix"></div>
				<?php
			}
		}
		?>
		<input type="hidden" value="<?php echo $fvalue;?>" name="old_field_<?php echo $field->id?>" id="old_field_<?php echo $field->id?>"/>
		<input type="file" name="field_<?php echo $field->id?>" id="field_<?php echo $field->id?>" class="form-control" />
		<input type="hidden" name="field_<?php echo $field->id?>_required" id="field_<?php echo $field->id?>_required" value="<?php echo $field->required?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_label" id="field_<?php echo $field->id?>_label" value="<?php echo OSBHelper::getLanguageFieldValue($field,'field_label');?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_type" id="field_<?php echo $field->id?>_type" value="image" />
		<?php
	}
	
	/**
	 * Show inputbox
	 *
	 * @param unknown_type $field
	 */
	static function orderInputbox($field,$order_id)
	{
		$db = Factory::getContainer()->get('db');
		if($order_id > 0)
		{
			$db->setQuery("Select `fvalue` from #__app_sch_field_data where fid = '$field->id' and order_id = '$order_id'");
			$fvalue = $db->loadResult();
			if($fvalue == '' && $field->value != '')
			{
				$fvalue = $field->value;
			}
		}
		else
		{
			$fvalue = $field->value;
		}

		if($field->required == 1)
		{
			$requiredCss = "validate[required]";
		}
		else
		{
			$requiredCss = "";
		}
		?>
		<input type="text" class="input-large form-control <?php echo $field->field_class; ?> <?php echo $requiredCss; ?>" size="30" name="field_<?php echo $field->id?>" id="field_<?php echo $field->id?>" value="<?php echo $fvalue;?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_required" id="field_<?php echo $field->id?>_required" value="<?php echo $field->required; ?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_label" id="field_<?php echo $field->id?>_label" value="<?php echo OSBHelper::getLanguageFieldValue($field,'field_label');?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_type" id="field_<?php echo $field->id?>_type" value="input" />
		<?php
	}

	/**
	 * Show select list in booking form
	 *
	 * @param unknown_type $field
	 */
	static function orderSelectList($field,$order_id)
	{
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		
		if($order_id > 0)
		{
			//find the option value of order in this field
			$query = $db->getQuery(true);
			$query->select('option_id');
			$query->from($db->quoteName('#__app_sch_order_options'));
			$query->where("order_id = '$order_id' and field_id = '$field->id'");
			$db->setQuery($query);
			$option_id = $db->loadResult();
		}
		else
		{
			if($field->value != "")
			{
				$db->setQuery("Select id from #__app_sch_field_options where field_id = '$field->id' and field_option like '$field->value'");
				$option_id = $db->loadResult();
			}
		}
		//echo $option_id;
		$db->setQuery("Select * from #__app_sch_field_options where field_id = '$field->id'");
		$optionArr = $db->loadObjectList();
		//print_r($optionArr);

		if($field->required == 1)
		{
			$requiredCss = "validate[required]";
		}
		else
		{
			$requiredCss = "";
		}
		?>
		<select name="field_<?php echo $field->id?>" id="field_<?php echo $field->id?>" class="input-small form-select <?php echo $field->field_class; ?> <?php echo $requiredCss; ?>" onChange="javascript:updateGrossAmountSelectList(<?php echo $field->id?>);">
			<option value=""></option>
			<?php
			if(count($optionArr) > 0)
			{
				for($i=0;$i<count($optionArr);$i++)
				{
					$op = $optionArr[$i];
					$field_value = OSBHelper::getLanguageFieldValue($op,'field_option');
					if(!$mainframe->isClient('administrator'))
					{
						if($op->additional_price > 0 || $op->additional_price < 0)
						{
							$field_value .= " - (".OSBHelper::showMoney($op->additional_price,0).")";
						}
					}
					if($option_id == $optionArr[$i]->id)
					{
						$selected = "selected";
					}
					elseif($optionArr[$i]->option_default == 1)
					{
						$selected = "selected";
					}
					else
					{
						$selected = "";
					}
					?>
					<option value="<?php echo $optionArr[$i]->id?>" <?php echo $selected?>><?php echo $field_value?></option>
					<?php
				}
			}
			?>
		</select>
		<input type="hidden" name="field_<?php echo $field->id?>_required" id="field_<?php echo $field->id?>_required" value="<?php echo $field->required; ?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_label" id="field_<?php echo $field->id?>_label" value="<?php echo OSBHelper::getLanguageFieldValue($field,'field_label');?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_type" id="field_<?php echo $field->id?>_type" value="select" />
	<?php
	}

	
	/**
	 * Show checkboxes in booking form
	 *
	 * @param unknown_type $field
	 */
	static function orderCheckboxes($field,$order_id)
	{
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		$options = [];
		if($field->required == 1)
		{
			$requiredCss = "validate[required]";
		}
		else
		{
			$requiredCss = "";
		}
		if($order_id > 0)
		{
			//find the option value of order in this field
			$query = $db->getQuery(true);
			$query->select('option_id');
			$query->from($db->quoteName('#__app_sch_order_options'));
			$query->where("order_id = '$order_id' and field_id = '$field->id'");
			$db->setQuery($query);
			$option_ids = $db->loadObjectList();
			
			$options = [];
			if(count($option_ids) > 0)
			{
				for($i=0;$i<count($option_ids);$i++)
				{
					$options[$i] = $option_ids[$i]->option_id;
				}
			}
			$query->clear();
		}
		$db->setQuery("Select * from #__app_sch_field_options where field_id = '$field->id' order by ordering");
		$optionArr = $db->loadObjectList();
		?>
		<div class="<?php echo $mapClass['row-fluid']?>">
				<?php
				$j = 0;
				$temp = [];
				for($i=0;$i<count($optionArr);$i++)
				{
					$j++;
					$op = $optionArr[$i];
					$field_value = OSBHelper::getLanguageFieldValue($op,'field_option'); //$op->field_option;
					if(!$mainframe->isClient('administrator')){
						if($op->additional_price > 0 || $op->additional_price < 0)
						{
							$field_value .= " - (".OSBHelper::showMoney($op->additional_price,0).")";
						}
					}
					?>
					<div class="<?php echo $mapClass['span6']?>">
						<?php
						if(in_array($op->id,$options))
						{
							$checked = "checked";
							$temp[] = $op->id;
						}
						else
						{
							$checked = "";
						}
						?>
						<input type="checkbox" name="field_<?php echo $field->id?>checkboxes[]" id="field_<?php echo $field->id?>_checkboxes<?php echo $i?>" value="<?php echo $op->id?>" onclick="javascript:updateCheckboxOrderForm(<?php echo $field->id?>)" <?php echo $checked?> class="<?php echo $field->field_class; ?> <?php echo $requiredCss;?>" /> &nbsp;&nbsp;<?php echo $field_value?>
					</div>
					<?php
					if($j == 2)
					{
						$j = 0;
						?>
						</div>
						<div class="<?php echo $mapClass['row-fluid']?>">
						<?php
					}
				}
				?>
		</div>
		<input type="hidden" name="field_<?php echo $field->id?>_count" id="field_<?php echo $field->id?>_count" value="<?php echo count($optionArr)?>">
		<input type="hidden" name="field_<?php echo $field->id?>" id="field_<?php echo $field->id?>" value="<?php echo implode(",",$temp)?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_required" id="field_<?php echo $field->id?>_required" value="<?php echo $field->required; ?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_label" id="field_<?php echo $field->id?>_label" value="<?php echo OSBHelper::getLanguageFieldValue($field,'field_label');?>" />
		<input type="hidden" name="field_<?php echo $field->id?>_type" id="field_<?php echo $field->id?>_type" value="checkbox" />
		<?php
	}

	/**
	 * Order fields in the booking form
	 *
	 * @param unknown_type $field
	 */
	static function orderFieldData($field,$order_id)
	{
		global $mainframe,$mapClass,$configClass;
		switch ($field->field_type){
			case "0":
				return self::orderInputboxData($field,$order_id);
			break;
			case "1":
				return self::orderSelectListData($field,$order_id);
			break;
			case "2":
				return self::orderCheckboxesData($field,$order_id);
			break;
			case "3":
            case "4":
				return self::orderFileUploadData($field,$order_id);
			break;
		}
	}	

    
	
	static function orderInputboxData($field,$order_id)
	{
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select `fvalue` from #__app_sch_field_data where fid = '$field->id' and order_id = '$order_id'");
		//echo $db->getQuery();
		$fvalue = $db->loadResult();
		return $fvalue;
	}
	
	
	
	static function orderSelectListData($field,$order_id)
	{
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		if($order_id > 0)
		{
			//find the option value of order in this field
			$query = $db->getQuery(true);
			$query->select('option_id');
			$query->from($db->quoteName('#__app_sch_order_options'));
			$query->where("order_id = '$order_id' and field_id = '$field->id'");
			$db->setQuery($query);
			$option_id = $db->loadResult();
			if($option_id > 0)
			{
				$db->setQuery("Select * from #__app_sch_field_options where id = '$option_id'");
				$fieldvalue = $db->loadObject();
				//echo OSBHelper::getLanguageFieldValue($fieldvalue,'field_option');
				return OSBHelper::getLanguageFieldValue($fieldvalue,'field_option');
			}
		}
		return "";
	}	
	

	static function orderFileUploadData($field,$order_id)
	{
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		
		if($order_id > 0)
		{
			//find the option value of order in this field
			$query = $db->getQuery(true);
			$query->select('fvalue');
			$query->from($db->quoteName('#__app_sch_field_data'));
			$query->where("order_id = '$order_id' and fid = '$field->id'");
			//$query->order('ordering');
			$db->setQuery($query);
			$fieldvalue = $db->loadResult();
			if($fieldvalue != "")
			{
				$fieldvalue1 = Uri::root()."images/osservicesbooking/fields/".$fieldvalue;
			}
			return "<a href='$fieldvalue1' target='_blank'>".$fieldvalue."</a>";
		}
		return "";
	}
	
	static function orderCheckboxesData($field,$order_id){
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		
		if($order_id > 0){
			//find the option value of order in this field
			$query = $db->getQuery(true);
			$query->select('option_id');
			$query->from($db->quoteName('#__app_sch_order_options'));
			$query->where("order_id = '$order_id' and field_id = '$field->id'");
			//$query->order('ordering');
			$db->setQuery($query);
			$option_ids = $db->loadObjectList();
			
			$options = [];
			if(count($option_ids) > 0){
				for($i=0;$i<count($option_ids);$i++){
					$options[$i] = $option_ids[$i]->option_id;
				}
				$db->setQuery("Select * from #__app_sch_field_options where id in (".implode(",",$options).")");
				$optionArr = $db->loadObjectList();
				$field_value_array = [];
				for($i=0;$i<count($optionArr);$i++){
					$op = $optionArr[$i];
					$field_value = OSBHelper::getLanguageFieldValue($op,'field_option'); //$op->field_option;
					if($op->additional_price > 0 || $op->additional_price < 0){
						$field_value .= " - (".OSBHelper::showMoney($op->additional_price,0).")";
					}
					$field_value_array[] = $field_value;
				}
				return implode(", ",$field_value_array);
			}
		}
		return "";
	}

	/**
	 * Load extra fields in the employee forms
	 *
	 * @param unknown_type $sid
	 * @param unknown_type $eid
	 */
	static function loadExtraFields($sid,$eid,$order_item_id = 0)
	{
		global $mainframe,$mapClass,$configClass;
		$mainframe  = Factory::getApplication();
		$user		= Factory::getApplication()->getIdentity();
		$userId		= $user->id;
		$db			= Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_fields where published = '1' and field_area = '0' and field_type in (1,2,5) and id in (Select field_id from #__app_sch_service_fields where service_id = '$sid') order by ordering");
		//echo $db->getQuery();
		$fields = $db->loadObjectList();
		$fieldArr = [];
		if(count($fields) > 0)
		{
			?>
			<BR />
			<div class="<?php echo $mapClass['row-fluid'];?> otherinformationform">
				<div class="<?php echo $mapClass['span12'];?>">
					<div class="service-header">
						<?php echo Text::_('OS_OTHER_INFORMATION')?>
					</div>
				</div>
				<BR /><BR />
				<?php
				for($i=0;$i<count($fields);$i++)
				{
					$field = $fields[$i];
					$fieldArr[] = $field->id;

					if($configClass['field_integration'] == 1 && (int) $userId > 0 && $field->field_mapping != "")
					{
						$query = $db->getQuery(true);
						$query->select('profile_value')
							->from('#__user_profiles')
							->where('user_id=' . $userId)
							->where('profile_key = "profile.'.$field->field_mapping.'"');
						$db->setQuery($query);
						$field->value = $db->loadResult();
						$field->value = str_replace('"','',$field->value);
					}
					elseif($configClass['field_integration'] == 2 && (int) $userId > 0 && $field->field_mapping != "")
					{
						$query = $db->getQuery(true);
						$query->select($field->field_mapping)
							->from('#__jsn_users')
							->where('id=' . $userId);
						$db->setQuery($query);
						$field->value = $db->loadResult();
					}
					?>
					<div class="<?php echo $mapClass['span12'];?>">
						<div class="<?php echo $mapClass['row-fluid'];?> custom_extra_field_booking_table">
							<?php
							if($field->field_type != 5)
							{
							?>
							<div class="<?php echo $mapClass['span4'];?>" style="font-weight:600;">
								<?php echo OSBHelper::getLanguageFieldValue($field,'field_label');?>
							</div>
							<div class="<?php echo $mapClass['span8'];?>">
							<?php
							}
							else
							{
								?>
								<div class="<?php echo $mapClass['span12'];?>">
								<?php
							}
							?>
								<?php
									switch ($field->field_type)
									{
										case "0":
											self::showInputbox($field,$sid,$eid,$order_item_id);
										break;
										case "1":
											self::showSelectList($field,$sid,$eid,$order_item_id);
										break;
										case "2":
											self::showCheckboxes($field,$sid,$eid,$order_item_id);
										break;
										case "5":
											self::showMessage($field,$sid,$eid,$order_item_id);
										break;
									}
								?>
							</div>
						</div>
					</div>
					<?php
				}
				?>
			</div>
			<?php
		}
		?>
		<input type="hidden" name="field_ids<?php echo $sid?>" id="field_ids<?php echo $sid?>" value="<?php echo implode(",",$fieldArr)?>">
		<?php
	}

	static function showMessage($field,$sid = 0,$eid = 0,$order_item_id = 0)
	{
		global $mainframe, $languages;
		$translatable	= Multilanguage::isEnabled() && count($languages);
		$db				= Factory::getContainer()->get('db');
		$suffix			= OSBHelper::getFieldSuffix();
		$fieldValue		= $field->{'message'.$suffix};
		if($fieldValue == "")
		{
			$fieldValue = $field->message;
		}
		if($field->field_class != "")
		{
		?>
			<div class="<?php echo $field->field_class;?>"><?php echo $fieldValue; ?></div>
		<?php
		}
		else
		{
			echo $fieldValue; 
		}
	}
	
	/**
	 * Show input box
	 *
	 * @param unknown_type $field
	 * @param unknown_type $sid
	 * @param unknown_type $eid
	 */
	static function showInputbox($field,$sid,$eid,$order_item_id = 0)
	{
		global $mainframe;
		?>
		<input type="text" class="input-large form-control <?php echo $field->field_class; ?>" size="30" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>" value="<?php echo $field->value; ?>" />
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_label" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_label" value="<?php echo $field->field_label?>" />
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_required" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_required" value="<?php echo $field->required;?>" />
		<?php
	}
	
	
	/**
	 * Show select list
	 *
	 * @param unknown_type $field
	 * @param unknown_type $sid
	 * @param unknown_type $eid
	 */
	static function showSelectList($field,$sid,$eid,$order_item_id = 0)
	{
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');

		if($order_item_id > 0)
		{
			$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$order_item_id' and field_id = '$field->id'");
			$selected_option_id = $db->loadResult();
		}
		else
		{
			if($field->value != "")
			{
				$db->setQuery("Select id from #__app_sch_field_options where field_id = '$field->id' and field_option like '$field->value'");
				$selected_option_id = $db->loadResult();
			}
		}

		if($configClass['allow_multiple_timeslots'] == 1)
		{
			$jsFunction = "updateSelectlistMultiple";
		}
		else
		{
			$jsFunction = "updateSelectlist";
		}
		?>
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_label" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_label" value="<?php echo $field->field_label?>">
		
		<select name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_selectlist" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_selectlist" class="input-medium form-select <?php echo $field->field_class; ?>" onChange="javascript:<?php echo $jsFunction; ?>(<?php echo $sid?>,<?php echo $eid;?>,<?php echo $field->id?>,'<?php echo Text::_('OS_SUMMARY');?>','<?php echo Text::_('OS_FROM');?>','<?php echo Text::_('OS_TO');?>')">
			<?php
			$db->setQuery("Select id from #__app_sch_field_options where field_id = '$field->id' and option_default = '1'");
			$option_default = $db->loadResult();
			$option_default = intval($option_default);

			$db->setQuery("Select * from #__app_sch_field_options where field_id = '$field->id' order by ordering");
			$optionArr = $db->loadObjectList();

			$default_text = "";
			if($option_default == 0)
			{
				?>
				<option value=""></option>
				<?php
			}

			if(count($optionArr) > 0)
			{
				for($i=0;$i<count($optionArr);$i++)
				{
					$selected = "";
					$op = $optionArr[$i];
					$field_value = OSBHelper::getLanguageFieldValue($op,'field_option');
					if(!$mainframe->isClient('administrator'))
					{
						if($configClass['disable_payments'] == 1 && ($op->additional_price > 0) || ($op->additional_price < 0))
						{
							$field_value .= " (".OSBHelper::showMoney($op->additional_price,0).")";
							if($op->field_extras > 0)
							{
								$field_value .= " - ".$op->field_extras." ".Text::_('OS_MINS');
							}
						}
					}
					if((int) $selected_option_id > 0 && $selected_option_id == $op->id)
					{
						$selected = "selected";
						$default_text = $field_value;
					}
					elseif($op->id == $option_default && $option_default > 0)
					{
						$selected = "selected";
						$default_text = $field_value;
					}
					?>
					<option value="<?php echo $op->id?>||<?php echo $field_value;?>" <?php echo $selected; ?>><?php echo $field_value;?></option>
					<?php
				}
			}
			?>
		</select>
		<?php
		if($option_default == 0)
		{
			$option_default = "";
		}
		if($selected_option_id > 0 )
		{
			$option_default = $selected_option_id;
		}
		?>
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_selected" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_selected" value="<?php echo $option_default; ?>" />

		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>" value="<?php echo $default_text; ?>" />
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_required" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_required" value="<?php echo $field->required;?>" />
		<?php
	}
	
	/**
	 * Show checkboxes
	 *
	 * @param unknown_type $field
	 * @param unknown_type $sid
	 * @param unknown_type $eid
	 */
	static function showCheckboxes($field,$sid,$eid,$order_item_id=0)
	{
		global $mainframe,$mapClass,$configClass;
		$db = Factory::getContainer()->get('db');
		$selected_options = [];
		if($order_item_id > 0)
		{
			$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$order_item_id' and field_id = '$field->id'");
			$selected_options = $db->loadColumn(0);
		}
		$selected_items = "";
		if(count($selected_options) > 0)
		{
			$selected_items = implode(",", $selected_options);
		}
		$options = $field->field_options;
		$optionArr = explode("\n",$options);
		if($configClass['allow_multiple_timeslots'] == 1)
		{
			$jsFunction = "updateCheckboxMultiple";
		}
		else
		{
			$jsFunction = "updateCheckbox";
		}
		?>
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $mapClass['span12'];?>">
				<?php
				$j = 0;
				$db->setQuery("Select * from #__app_sch_field_options where field_id = '$field->id' order by ordering");
				$optionArr = $db->loadObjectList();
				for($i=0;$i<count($optionArr);$i++)
				{
					//$j++;
					$op = $optionArr[$i];
					//$field_value = $op->field_option;
					$field_value = OSBHelper::getLanguageFieldValue($op,'field_option');
					if(!$mainframe->isClient('administrator'))
					{
						if($configClass['disable_payments'] == 1 && ($op->additional_price > 0) || ($op->additional_price < 0))
						{
							$field_value .= " - (".OSBHelper::showMoney($op->additional_price,0).")";
						}

						if($op->field_extras > 0)
						{
							$field_value .= " - ". $op->field_extras. " ".Text::_('OS_MINS');
						}
					}
					if(count($selected_options) && in_array($op->id, $selected_options))
					{
						$checked = "checked";
					}
					else
					{
						$checked = "";
					}
					?>

						<input type="checkbox" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>checkboxes" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_checkboxes<?php echo $i?>" onclick="javascript:<?php echo $jsFunction; ?>(<?php echo $sid?>,<?php echo $eid?>,<?php echo $field->id?>,'<?php echo Text::_('OS_SUMMARY');?>','<?php echo Text::_('OS_FROM');?>','<?php echo Text::_('OS_TO');?>');" value="<?php echo $op->id?>||<?php echo $field_value;?>" <?php echo $checked;?> class="<?php echo $field->field_class; ?>"> <?php echo $field_value;?>
						<div class="clearfix"></div>
					<?php
				}
				
				?>
			</div>
		</div>
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_count" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_count" value="<?php echo count($optionArr)?>" />
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>" value="" />
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_label" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_label" value="<?php echo $field->field_label?>" />
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_selected" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_selected" value="<?php echo $selected_items; ?>" />
		<input type="hidden" name="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_required" id="field_<?php echo $sid?>_<?php echo $eid?>_<?php echo $field->id?>_required" value="<?php echo $field->required;?>" />
		<?php
		//}
	}

	public static function showDate($value)
	{
		global $configClass;		
		//$dateObj		= Factory::getDate(date("Y-m-d", $value));
		return date($configClass['date_format'], $value);
	}

	public static function havingTimeSlotsDiscount($sid)
	{
		global $configClass;
		if($configClass['enable_slots_discount'] == 1)
		{
			$db = Factory::getContainer()->get('db');
			$db->setQuery("Select count(id) from #__app_sch_custom_services_discount where sid = '$sid'");
			if($db->loadResult() > 0)
			{
				return true;
			}
		}
		return false;
	}

	public static function canAdjustPriceBasedTimeslots($sid, $nslots)
	{
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select count(id) from #__app_sch_custom_services_discount where sid = '$sid' and discount_timeslots <= '$nslots'");
		if($db->loadResult() > 0)
		{
			return true;
		}
		return false;
	}

	public static function removeOrderItem($id, $order_id = 0)
	{
		global $mainframe, $configClass;
		$db = Factory::getContainer()->get('db');
		$configClass = self::loadConfig();
		$db->setQuery("Select a.*, b.service_name, c.employee_name, d.venue_name from #__app_sch_order_items as a inner join #__app_sch_services as b on b.id = a.sid inner join #__app_sch_employee as c on c.id = a.eid left join #__app_sch_venues as d on d.id = a.vid where a.id = '$id'");
		$orderItems = $db->loadObject();
		if($order_id == 0)
		{	
			$order_id = $orderItems->order_id;
		}
		
		$config     = new JConfig();
		$offset     = $config->offset;
		date_default_timezone_set($offset);
		jimport('joomla.filesystem.file');
		$title = $orderItems->service_name.", ".$orderItems->employee_name;
		if($orderItems->venue_name != "")
		{
			$title .= ", ".$orderItems->venue_name;
		}
		$title .= ", ".date($configClass['time_format'],$orderItems->start_time);
		$title .= ", ".date($configClass['date_format'],$orderItems->start_time);

		PluginHelper::importPlugin('osservicesbooking');
		$results=[];
		$results = $mainframe->triggerEvent('onOrderItemRemove', array($orderItems->id, $title));

		$eid		= $orderItems->eid;
		$db->setQuery("Select * from #__app_sch_employee where id = '$eid'");
		$employee	= $db->loadObject();
		$client_id	= $employee->client_id;
		$app_name	= $employee->app_name;
		$app_email_address = $employee->app_email_address;
		$p12_key_filename = $employee->p12_key_filename;
		$gcalendarid = $employee->gcalendarid;

		if($configClass['integrate_gcalendar'] == 1 && $client_id != "" && $app_name != "" && $app_email_address != "" && $gcalendarid != "" && $p12_key_filename != "" && is_file(Path::clean(JPATH_ROOT."/components/com_osservicesbooking/".$p12_key_filename) ))
		{
			self::removeOneEventOnGCalendar($id);
		}
		if($configClass['waiting_list'] == 1)
		{
			self::sendWaitingNotificationItem($id);
		}
		HelperOSappscheduleCommon::sendEmail('order_item_cancelled_to_administrator',$id);
		HelperOSappscheduleCommon::sendEmail('order_item_cancelled_to_employee',$id);
		HelperOSappscheduleCommon::sendEmail('order_item_cancelled_to_customer',$id);

		$db->setQuery("Delete from #__app_sch_order_items where id = '$id'");
		$db->execute();
		if($configClass['apply_rest_time'] == 0)
		{
			$db->setQuery("Delete from #__app_sch_employee_busy_time where related_order_item_id = '$id'");	
		}
		else
		{
			$db->setQuery("DELETE FROM #__app_sch_service_availability WHERE order_item_id = '$id'");
		}
		$db->execute();
		if($configClass['active_linked_service'] == 1)
		{
			$linkedServices = OSBHelper::getLinkedService($orderItems->sid);
			if(count($linkedServices) > 0)
			{
				foreach($linkedServices as $item)
				{
					$db->setQuery("DELETE FROM #__app_sch_service_availability WHERE order_item_id = '$id' and sid = '$item'");
					$db->execute();
				}
			}
		}
		$db->setQuery("Delete from #__app_sch_order_field_options where order_item_id = '$id'");
		$db->execute();
	}

	public static function generateBreakDiv($bl)
	{
		global $mapClass;
		if($bl % 2 == 0)
		{
			?>
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?> linedetails">
			<?php
		}
	}

	public static function generateBackgroundColor($step)
	{
		global $configClass;
		
		if($configClass['layout_type'] == '1')
		{
			if($step % 2 == 0)
			{
				$bgcolor = "#000";
			}
			else
			{
				$bgcolor = "#333";
			}
		}
		else
		{
			if($step % 2 == 0)
			{
				$bgcolor = "#efefef";
			}
			else
			{
				$bgcolor = "#fff";
			}
		}
		return $bgcolor;
	}

	public static function calPaymentFee($select_payment, $deposit_payment)
	{
		$db = Factory::getContainer()->get('db');
		$payment_fee = 0;
		$query = $db->getQuery(true);
		$query->select('params')
				->from('#__app_sch_plugins')
				->where('name=' . $db->quote($select_payment))
				->where('published = 1');
		$db->setQuery($query);
		$plugin = $db->loadObject();

		$params = new Registry($plugin->params);

		$paymentFeeAmount  = (float) $params->get('payment_fee_amount');
		
		$paymentFeePercent = (float) $params->get('payment_fee_percent');

		if ($paymentFeeAmount > 0 || $paymentFeePercent > 0)
		{
			$payment_fee		= round($paymentFeeAmount + $deposit_payment * $paymentFeePercent / 100, 2);
			$deposit			= round($deposit_payment + $payment_fee, 2);
		}
		return $payment_fee;
	}

	public static function showAddressFields()
	{
		global $configClass;
		if($configClass['value_sch_include_country'] == 0 && $configClass['value_sch_include_city'] == 0 && $configClass['value_sch_include_state'] == 0 && $configClass['value_sch_include_zip'] == 0 && $configClass['value_sch_include_address'] == 0)
		{
			return false;
		}
		return true;
	}

	public static function getCostBaseSeats($fieldId)
	{
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select cost_base_on_seats from #__app_sch_fields where id = '$fieldId'");
		return (int)$db->loadResult();
	}

	public static function showOrderItemFields($order, $row)
	{
		$db = Factory::getContainer()->get('db');
		$db->setQuery("Select * from #__app_sch_fields where field_area = '0' and published = '1' order by ordering");
		$fields = $db->loadObjectList();
		if(count($fields) > 0)
		{
			for($i=0;$i<count($fields);$i++)
			{
				$field = $fields[$i];
				//echo $field->id;
				$db->setQuery("Select count(id) from #__app_sch_order_field_options where order_item_id = '$row->order_item_id' and field_id = '$field->id'");
				//echo $db->getQuery();
				$count = $db->loadResult();
				if($count > 0)
				{
					if($field->field_type == 1)
					{
						$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$row->order_item_id' and field_id = '$field->id'");
						//echo $db->getQuery();
						$option_id = $db->loadResult();
						$db->setQuery("Select * from #__app_sch_field_options where id = '$option_id'");
						$optionvalue = $db->loadObject();
						?>
						<span class="order_field_label"><?php echo self::getLanguageFieldValueOrder($field,'field_label',$order->order_lang);?>:</span>
						<?php
						$field_data = self::getLanguageFieldValueOrder($optionvalue,'field_option',$order->order_lang);
						if($optionvalue->additional_price > 0)
						{
							$field_data.= " - ".$optionvalue->additional_price." ".$configClass['currency_format'];
						}
						if($optionvalue->field_extras > 0)
						{
							$field_data .= " - ".$optionvalue->field_extras." ".Text::_('OS_MINS');
						}
						echo $field_data;
						echo "<BR />";
					}
					elseif($field->field_type == 2)
					{
						$db->setQuery("Select option_id from #__app_sch_order_field_options where order_item_id = '$row->order_item_id' and field_id = '$field->id'");
						$option_ids = $db->loadObjectList();
						$fieldArr = array();
						for($j=0;$j<count($option_ids);$j++)
						{
							$oid = $option_ids[$j];
							$db->setQuery("Select * from #__app_sch_field_options where id = '$oid->option_id'");
							//echo $db->getQuery();
							$optionvalue = $db->loadObject();
							$field_data = self::getLanguageFieldValueOrder($optionvalue,'field_option',$order->order_lang);
							if($optionvalue->additional_price > 0)
							{
								$field_data.= " - ".$optionvalue->additional_price." ".$configClass['currency_format'];
							}
							if($optionvalue->field_extras > 0)
							{
								$field_data .= " - ".$optionvalue->field_extras." ".Text::_('OS_MINS');
							}
							$fieldArr[] = $field_data;
						}
						?>
						<span class="order_field_label"><?php echo self::getLanguageFieldValueOrder($field,'field_label',$order->order_lang);?>:</span>
						<?php
						echo implode(", ",$fieldArr);
						echo "<BR />";
					}
				}
			}
		}
	}

	static function checkEmployeesAvailable($employeeArr, $sid, $vid = 0, $start, $end, $avail = 0)
	{
		global $configClass;
		$session        = Factory::getApplication()->getSession();
		$unique_cookie  = $session->get('unique_cookie');
		$config         = new JConfig();
		$offset         = $config->offset;
		date_default_timezone_set($offset);
		$employeeIds    = array_map(fn($employee) => (int)$employee->id, $employeeArr);
		$employeeIds    = implode(",", $employeeIds);
		$db = Factory::getContainer()->get('db');
		$date = date('Y-m-d', $start);

		// Kiểm tra disable_timeslot
		if (isset($configClass['disable_timeslot']) && $configClass['disable_timeslot'] == 1) {
			// Kiểm tra xem timeslot đã bị đặt cho service này chưa
			$query = "
				SELECT COUNT(*) 
				FROM #__app_sch_order_items AS oi
				INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
				WHERE oi.sid = $sid
				AND oi.booking_date = '$date'
				AND o.order_status IN ('P', 'S')
				AND (
					(oi.start_time <= $start AND oi.end_time > $start)
					OR (oi.start_time < $end AND oi.end_time >= $end)
					OR ($start <= oi.start_time AND $end >= oi.end_time)
				)";
			$db->setQuery($query);
			$orderCount = $db->loadResult();
			
			$query = "
				SELECT COUNT(*) 
				FROM #__app_sch_temp_order_items AS toi
				INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
				WHERE toi.sid = $sid
				AND toi.booking_date = '$date'
				AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
				AND (
					(toi.start_time <= $start AND toi.end_time > $start)
					OR (toi.start_time < $end AND toi.end_time >= $end)
					OR ($start <= toi.start_time AND $end >= toi.end_time)
				)";
			$db->setQuery($query);
			$tempOrderCount = $db->loadResult();
			
			// Nếu timeslot đã bị đặt, trả về false
			if ($orderCount > 0 || $tempOrderCount > 0) {
				return false;
			}
		}
		
		// Kiểm tra disable_venuetimeslot
		if (isset($configClass['disable_venuetimeslot']) && $configClass['disable_venuetimeslot'] == 1 && $vid > 0) {
			// Kiểm tra xem timeslot đã bị đặt cho service và venue này chưa
			$query = "
				SELECT COUNT(*) 
				FROM #__app_sch_order_items AS oi
				INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
				WHERE oi.sid = $sid
				AND oi.vid = $vid
				AND oi.booking_date = '$date'
				AND o.order_status IN ('P', 'S')
				AND (
					(oi.start_time <= $start AND oi.end_time > $start)
					OR (oi.start_time < $end AND oi.end_time >= $end)
					OR ($start <= oi.start_time AND $end >= oi.end_time)
				)";
			$db->setQuery($query);
			$orderCount = $db->loadResult();
			
			$query = "
				SELECT COUNT(*) 
				FROM #__app_sch_temp_order_items AS toi
				INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
				WHERE toi.sid = $sid
				AND toi.vid = $vid
				AND toi.booking_date = '$date'
				AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
				AND (
					(toi.start_time <= $start AND toi.end_time > $start)
					OR (toi.start_time < $end AND toi.end_time >= $end)
					OR ($start <= toi.start_time AND $end >= toi.end_time)
				)";
			$db->setQuery($query);
			$tempOrderCount = $db->loadResult();
			
			// Nếu venue timeslot đã bị đặt, trả về false
			if ($orderCount > 0 || $tempOrderCount > 0) {
				return false;
			}
		}

		// Lấy service_time_type từ bảng services
		$query = "SELECT service_time_type FROM #__app_sch_services WHERE id = " . (int)$sid;
		$db->setQuery($query);
		$service_time_type = $db->loadResult();

		$sidSql = ($configClass['multiple_work'] == 1)? " AND oi.sid = '$sid'" : "";
		$sidSql1 = ($configClass['multiple_work'] == 1)? " AND toi.sid = '$sid'" : "";
			
		// Chuyển đổi timestamp thành time
		$start_time = date('H:i:s', $start);
		$end_time = date('H:i:s', $end);
		
		// Lấy ngày trong tuần (1 = Monday, 7 = Sunday)
		$day_of_week = date('N', $start);
		
		// Map ngày trong tuần sang cột trong bảng employee_service
		$day_column = '';
		switch ($day_of_week) {
			case 1: $day_column = 'mo'; break;
			case 2: $day_column = 'tu'; break;
			case 3: $day_column = 'we'; break;
			case 4: $day_column = 'th'; break;
			case 5: $day_column = 'fr'; break;
			case 6: $day_column = 'sa'; break;
			case 7: $day_column = 'su'; break;
		}

		$vidSql = ($vid > 0) ? " AND es.vid = '$vid'" : "";

		$query = "
				SELECT DISTINCT e.id
				FROM #__app_sch_employee AS e
				INNER JOIN #__app_sch_employee_service AS es ON e.id = es.employee_id
				WHERE e.id in (".$employeeIds.")
				  AND es.service_id = $sid
				  AND e.published = 1
				  AND es.$day_column = 1
				  $vidSql";
				  
		// Nếu service_time_type = 0, loại bỏ nhân viên đã có booking
		if ($service_time_type == 0) {
			$query .= "
				  AND e.id NOT IN (
					  SELECT oi.eid 
					  FROM #__app_sch_order_items AS oi
					  INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
					  WHERE oi.booking_date = '$date'
					  AND o.order_status IN ('P', 'S')
					  AND (
						  (oi.start_time <= $start AND oi.end_time > $start)
						  OR (oi.start_time < $end AND oi.end_time >= $end)
						  OR ($start <= oi.start_time AND $end >= oi.end_time)
					  )
					  $sidSql
				  )

				  AND e.id NOT IN (
					  SELECT toi.eid 
					  FROM #__app_sch_temp_order_items AS toi
					  INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
					  WHERE toi.booking_date = '$date'
					  AND (
						  (toi.start_time <= $start AND toi.end_time > $start)
						  OR (toi.start_time < $end AND toi.end_time >= $end)
						  OR ($start <= toi.start_time AND $end >= toi.end_time)
					  )
					  AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
					  $sidSql1
				  )";
		}
		
		$query .= "
				  AND e.id NOT IN (
					  SELECT esb.eid
					  FROM #__app_sch_employee_service_breaktime AS esb
					  WHERE esb.sid = $sid
					  AND esb.date_in_week = $day_of_week
					  AND (
						  (esb.break_from <= '$start_time' AND esb.break_to > '$start_time')
						  OR (esb.break_from < '$end_time' AND esb.break_to >= '$end_time')
						  OR ('$start_time' <= esb.break_from AND '$end_time' >= esb.break_to)
					  )
				  )
				  
				  
				  AND e.id NOT IN (
					  SELECT cb.eid
					  FROM #__app_sch_custom_breaktime AS cb
					  WHERE cb.sid = $sid
					  AND cb.bdate = '$date'
					  AND (
						  (cb.bstart <= '$start_time' AND cb.bend > '$start_time')
						  OR (cb.bstart < '$end_time' AND cb.bend >= '$end_time')
						  OR ('$start_time' <= cb.bstart AND '$end_time' >= cb.bend)
					  )
				  )
				  
				  
				  AND e.id NOT IN (
					  SELECT erd.eid
					  FROM #__app_sch_employee_rest_days AS erd
					  WHERE '$date' BETWEEN erd.rest_date AND erd.rest_date_to
				  )
				  
				  
				  AND e.id NOT IN (
					  SELECT ebt.eid
					  FROM #__app_sch_employee_busy_time AS ebt
					  WHERE ebt.busy_date = '$date'
					  AND (
						  (ebt.busy_from <= '$start_time' AND ebt.busy_to > '$start_time')
						  OR (ebt.busy_from < '$end_time' AND ebt.busy_to >= '$end_time')
						  OR ('$start_time' <= ebt.busy_from AND '$end_time' >= ebt.busy_to)
					  )
				  )";
				  
		$db->setQuery($query);
		$employee_ids = $db->loadColumn();
		
		
		if (empty($employee_ids)) {
			return false;
		}
		
		
		if ($service_time_type == 0 || $avail <= 0) {
			return true; // Đã có ít nhất một nhân viên available
		}
		
		
		foreach ($employee_ids as $employee_id) {
			$query = "
				SELECT sum(oi.nslots) 
				FROM #__app_sch_order_items AS oi
				INNER JOIN #__app_sch_orders AS o ON oi.order_id = o.id
				WHERE oi.eid = $employee_id 
				AND oi.booking_date = '$date'
				AND o.order_status IN ('P', 'S')
				AND (
					(oi.start_time <= $start AND oi.end_time > $start)
					OR (oi.start_time < $end AND oi.end_time >= $end)
					OR ($start <= oi.start_time AND $end >= oi.end_time)
				)
				$sidSql";
			$db->setQuery($query);
			$booked_count_orders = $db->loadResult();
			
			
			$query = "
				SELECT sum(toi.nslots) 
				FROM #__app_sch_temp_order_items AS toi
				INNER JOIN #__app_sch_temp_orders AS tois ON toi.order_id = tois.id
				WHERE toi.eid = $employee_id 
				AND toi.booking_date = '$date'
				AND (tois.unique_cookie = '$unique_cookie' OR tois.unique_cookie IS NULL)
				AND (
					(toi.start_time <= $start AND toi.end_time > $start)
					OR (toi.start_time < $end AND toi.end_time >= $end)
					OR ($start <= toi.start_time AND $end >= toi.end_time)
				)
				$sidSql1";
			$db->setQuery($query);
			$booked_count_temp = $db->loadResult();
			
			$total_booked = $booked_count_orders + $booked_count_temp;
			
			// Tính số slot còn trống
			$available_slots = $avail - $total_booked;
			// Nếu còn slot trống, trả về true ngay lập tức
			if ($available_slots > 0) {
				return true;
			}
		}
		
		// Nếu không có nhân viên nào còn slot trống
		return false;
	}




	public static function isZoomEnabled()
	{
		$db = Factory::getContainer()->get('db');
        $query = $db->getQuery(true);
        $query->select('count(extension_id)')->from('#__extensions')->where('type="plugin" and `element`= "zoom" and enabled = "1"');
        $db->setQuery($query);
        $count = $db->loadResult();
        if($count > 0)
        {
			$query->clear();
			$query->select('`params`')->from('#__extensions')->where('type="plugin" and `element`= "zoom" and enabled = "1"');
			$db->setQuery($query);
			$params = $db->loadResult();
			$registry = new Registry ();
			$registry->loadString ( $params );
			$data = $registry->toArray ();
			return true;
        }
        else
        {
            return false;
        }
	}

	public static function checkUserExists($userId)
	{
		// Đảm bảo userId là số nguyên
		$userId = (int) $userId;
		
		// Nếu userId không hợp lệ, trả về false ngay
		if ($userId <= 0) {
			return false;
		}
		
		try {
			// Sử dụng truy vấn database thay vì Factory::getUser() để tránh warning
			$db = Factory::getContainer()->get('db');
			$query = $db->getQuery(true)
				->select('COUNT(*)')
				->from($db->quoteName('#__users'))
				->where($db->quoteName('id') . ' = ' . $db->quote($userId));
			
			$db->setQuery($query);
			$count = (int) $db->loadResult();
			
			return ($count > 0);
		} catch (Exception $e) {
			// Xử lý ngoại lệ nếu có
			return false;
		}
	}

	public static function splitName($fullName) {
		
		$names = explode(" ", trim($fullName));

		
		if (count($names) > 1) {
			$firstName = array_shift($names); 
			$lastName = implode(" ", $names); 
		} else {
			
			$firstName = $names[0];
			$lastName = '';
		}

		return [
			'first_name' => $firstName,
			'last_name'  => $lastName
		];
	}

	public static function getCustomerAnalysis($averagePerYear) 
	{
		if ($averagePerYear >= 12) 
		{
			return Text::_('OS_LOYAL_CUSTOMER');
		} 
		elseif ($averagePerYear >= 3) 
		{
			return Text::_('OS_INFREQUENT_CUSTOMER');
		} 
		else 
		{
			return Text::_('OS_LOW_USAGE_CUSTOMER');
		}
	}

	/**
	 * Kiểm tra và lấy special price áp dụng cho tổng giá trị booking (không assign cho service cụ thể)
	 *
	 * @param float $total Tổng giá trị đơn hàng
	 * @param string $bookingTime Thời gian đặt lịch (format: H:i:s)
	 * @return object|null Trả về object special price hoặc null nếu không có
	 */
	public static function getApplicableSpecialPrice($total = 0, $bookingTime = '')
	{
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		
		// Lấy thời gian hiện tại
		$nullDate = $db->quote($db->getNullDate());
		$nowDate = $db->quote(Factory::getDate()->toSql());
		
		// Query để lấy special prices đang được publish và KHÔNG được assign cho service nào
		$query->select('sp.*')
			->from($db->quoteName('#__app_sch_special_prices', 'sp'))
			->where($db->quoteName('sp.published') . ' = 1')
			->where('(sp.publish_up IS NULL OR sp.publish_up = ' . $nullDate . ' OR sp.publish_up <= ' . $nowDate . ')')
			->where('(sp.publish_down IS NULL OR sp.publish_down = ' . $nullDate . ' OR sp.publish_down >= ' . $nowDate . ')')
			->where('sp.id NOT IN (SELECT DISTINCT price_id FROM ' . $db->quoteName('#__app_sch_special_price_services') . ' WHERE price_id IS NOT NULL)');
		
		// Sắp xếp theo cost giảm dần để ưu tiên discount cao nhất
		$query->order('sp.cost DESC');
		
		$db->setQuery($query);
		$specialPrices = $db->loadObjectList();
		
		if (empty($specialPrices)) {
			return null;
		}
		
		// Kiểm tra từng special price
		foreach ($specialPrices as $specialPrice) {
			// Kiểm tra khoảng thời gian apply_from và apply_to
			if (!empty($bookingTime) && (!empty($specialPrice->apply_from) || !empty($specialPrice->apply_to))) {
				$currentTime = strtotime($bookingTime);
				
				// Kiểm tra apply_from
				if (!empty($specialPrice->apply_from) && $specialPrice->apply_from != '00:00:00') {
					$applyFromTime = strtotime($specialPrice->apply_from);
					if ($currentTime < $applyFromTime) {
						continue;
					}
				}
				
				// Kiểm tra apply_to
				if (!empty($specialPrice->apply_to) && $specialPrice->apply_to != '00:00:00') {
					$applyToTime = strtotime($specialPrice->apply_to);
					if ($currentTime > $applyToTime) {
						continue;
					}
				}
			}
			
			// Kiểm tra khoảng giá price_from và price_to (chỉ khi > 0)
			if ($specialPrice->price_from > 0 || $specialPrice->price_to > 0) {
				// Kiểm tra price_from
				if ($specialPrice->price_from > 0 && $total < $specialPrice->price_from) {
					continue;
				}
				
				// Kiểm tra price_to
				if ($specialPrice->price_to > 0 && $total > $specialPrice->price_to) {
					continue;
				}
			}
			
			// Nếu đã qua tất cả các kiểm tra, trả về special price này
			return $specialPrice;
		}
		
		return null;
	}

	/**
	 * Tính toán special rate amount (giá trị thêm/bớt) dựa trên special price
	 *
	 * @param float $totalBookingPrice Tổng giá trị booking
	 * @param object $specialPrice Object special price
	 * @return float Giá trị special rate (âm = giảm giá, dương = tăng giá)
	 */
	public static function calculateSpecialRateAmount($totalBookingPrice, $specialPrice)
	{
		if (!$specialPrice || $specialPrice->cost <= 0) {
			return 0;
		}
		
		$rateAmount = 0;
		
		// Tính toán dựa trên change_type
		if ($specialPrice->change_type == 1) {
			// Percentage
			$rateAmount = ($totalBookingPrice * $specialPrice->cost) / 100;
		} else {
			// Fixed amount
			$rateAmount = $specialPrice->cost;
		}
		
		// Áp dụng cost_type để xác định dấu
		if ($specialPrice->cost_type == 0) {
			// cost_type = 0: âm (giảm giá)
			$rateAmount = -$rateAmount;
		}
		// cost_type = 1: dương (tăng giá) - giữ nguyên dấu dương
		
		return $rateAmount;
	}

	/**
	 * Kiểm tra và áp dụng special price cho tổng booking
	 *
	 * @param float $totalBookingPrice Tổng giá trị booking
	 * @param string $bookingTime Thời gian đặt lịch
	 * @return array ['original_price' => float, 'special_rate' => float, 'final_price' => float, 'special_price' => object|null]
	 */
	public static function applySpecialPriceToBooking($totalBookingPrice, $bookingTime = '')
	{
		$result = [
			'original_price' => $totalBookingPrice,
			'special_rate' => 0,
			'final_price' => $totalBookingPrice,
			'special_price' => null
		];
		
		// Kiểm tra special price cho tổng booking (không assign cho service cụ thể)
		$specialPrice = self::getApplicableSpecialPrice($totalBookingPrice, $bookingTime);
		
		if ($specialPrice) {
			$specialRate = self::calculateSpecialRateAmount($totalBookingPrice, $specialPrice);
			$finalPrice = $totalBookingPrice + $specialRate;
			
			// Đảm bảo giá cuối cùng không âm
			$finalPrice = max(0, $finalPrice);
			
			$result['special_rate'] = $specialRate;
			$result['final_price'] = $finalPrice;
			$result['special_price'] = $specialPrice;
		}
		
		return $result;
	}

	/**
	 * Kiểm tra xem có special price nào đang active không (chỉ những cái không assign cho service)
	 *
	 * @return bool
	 */
	public static function hasActiveGeneralSpecialPrice()
	{
		$db = Factory::getContainer()->get('db');
		$query = $db->getQuery(true);
		
		$nullDate = $db->quote($db->getNullDate());
		$nowDate = $db->quote(Factory::getDate()->toSql());
		
		$query->select('COUNT(sp.id)')
			->from($db->quoteName('#__app_sch_special_prices', 'sp'))
			->where($db->quoteName('sp.published') . ' = 1')
			->where('(sp.publish_up IS NULL OR sp.publish_up = ' . $nullDate . ' OR sp.publish_up <= ' . $nowDate . ')')
			->where('(sp.publish_down IS NULL OR sp.publish_down = ' . $nullDate . ' OR sp.publish_down >= ' . $nowDate . ')')
			->where('sp.id NOT IN (SELECT DISTINCT price_id FROM ' . $db->quoteName('#__app_sch_special_price_services') . ' WHERE price_id IS NOT NULL)');
		
		$db->setQuery($query);
		return (int)$db->loadResult() > 0;
	}

	/**
	 * Lấy thông tin chi tiết về special price đang áp dụng
	 *
	 * @param float $totalBookingPrice Tổng giá trị booking
	 * @param string $bookingTime Thời gian đặt lịch
	 * @return array|null Thông tin chi tiết hoặc null nếu không có
	 */
	public static function getSpecialPriceDetails($totalBookingPrice, $bookingTime = '')
	{
		$specialPrice = self::getApplicableSpecialPrice($totalBookingPrice, $bookingTime);
		
		if (!$specialPrice) {
			return null;
		}
		
		$specialRate = self::calculateSpecialRateAmount($totalBookingPrice, $specialPrice);
		
		return [
			'id' => $specialPrice->id,
			'name' => $specialPrice->name,
			'cost' => $specialPrice->cost,
			'cost_type' => $specialPrice->cost_type, // 0 = giảm, 1 = tăng
			'change_type' => $specialPrice->change_type, // 0 = fixed, 1 = percentage
			'special_rate' => $specialRate,
			'is_discount' => $specialPrice->cost_type == 0,
			'is_surcharge' => $specialPrice->cost_type == 1,
			'calculation_type' => $specialPrice->change_type == 1 ? 'percentage' : 'fixed'
		];
	}


	public static function canAccessService($id)
	{
		$db = Factory::getContainer()->get('db');
		$user = Factory::getApplication()->getIdentity();

		// Lấy danh sách các mức độ truy cập của người dùng
		$accessLevels = $user->getAuthorisedViewLevels();
		
		// Kiểm tra nếu không có mức độ truy cập nào được cấp quyền
		if (empty($accessLevels)) {
			return false;
		}

		// Chuẩn hóa câu truy vấn
		$query = $db->getQuery(true)
			->select('COUNT(id)')
			->from('#__app_sch_services')
			->where('id = ' . (int)$id)
			->where('published = 1')
			->where('`access` IN (' . implode(',', array_map([$db, 'quote'], $accessLevels)) . ')');

		$db->setQuery($query);
		$count = $db->loadResult();

		return $count > 0;
	}


	public static function addScript($path, $unique_name = '')
	{
		if($unique_name == '')
		{
			$file_name = pathinfo($path, PATHINFO_FILENAME);
			$unique_name = "com_osservicesbooking.".$file_name;
		}
		$wa  = Factory::getApplication()->getDocument()->getWebAssetManager();
		$wa->registerAndUseScript($unique_name, $path);
	}

	public static function addStyleSheet($path, $unique_name = '')
	{
		if($unique_name == '')
		{
			$file_name = pathinfo($path, PATHINFO_FILENAME);
			$unique_name = "com_osservicesbooking.".$file_name;
		}
		$wa  = Factory::getApplication()->getDocument()->getWebAssetManager();
		$wa->registerAndUseStyle($unique_name, $path);
	}

	public static function currentUrl()
	{
		return base64_encode(Uri::getInstance()->toString());
	}

	public static function isJoomla4()
	{
		return version_compare(JVERSION, '4.0.0-dev', 'ge');
	}

}
?>
