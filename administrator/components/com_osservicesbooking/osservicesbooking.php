<?php


/*------------------------------------------------------------------------
# osservicesbooking.php - OS Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2024 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/
// no direct access
defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\CMS\Filesystem\Folder;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Multilanguage;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

error_reporting(E_ERROR | E_PARSE);
//error_reporting(E_ALL);
define("DS",DIRECTORY_SEPARATOR);
Table::addIncludePath(JPATH_COMPONENT_ADMINISTRATOR.'/tables');
jimport('joomla.filesystem.folder');
//Include files from classes folder
$dir = Folder::files(JPATH_COMPONENT_ADMINISTRATOR."/classes",'.php');
if(count($dir) > 0)
{
	for($i=0;$i<count($dir);$i++)
	{
		require_once(JPATH_COMPONENT_ADMINISTRATOR."/classes/".$dir[$i]);
	}
}
//Include files from classes folder
$dir = Folder::files(JPATH_COMPONENT_ADMINISTRATOR."/helpers",'.php');
if(count($dir) > 0)
{
	for($i=0;$i<count($dir);$i++)
	{
		require_once(JPATH_COMPONENT_ADMINISTRATOR."/helpers/".$dir[$i]);
	}
}
$dir = Folder::files(JPATH_COMPONENT_ADMINISTRATOR."/tables",'.php');
if(count($dir) > 0)
{
	for($i=0;$i<count($dir);$i++)
	{
		require_once(JPATH_COMPONENT_ADMINISTRATOR."/tables/".$dir[$i]);
	}
}
require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/payment/omnipay.php';
require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/payment/payment.php';
require_once JPATH_ROOT.'/components/com_osservicesbooking/plugins/os_payment.php';
require_once JPATH_ROOT.'/components/com_osservicesbooking/plugins/os_payments.php';
require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/downloadInvoice.php';
require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/bootstrap.php';
require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/ics.php';
require_once(JPATH_COMPONENT_ADMINISTRATOR."/elements/osmcurrency.php");
require_once(JPATH_ROOT."/components/com_osservicesbooking/helpers/calendar.php");

$document = Factory::getDocument();
$document->addStyleSheet(Uri::root()."administrator/components/com_osservicesbooking/asset/css/style.css");
if(OSBHelper::isJoomla4())
{
	$document->addStyleSheet(Uri::root()."media/com_osservicesbooking/assets/css/style4.css");
}
$document->addScript(Uri::root()."administrator/components/com_osservicesbooking/asset/javascript/javascript.js");
$document->addScript(Uri::root()."media/com_osservicesbooking/assets/js/javascript.js");
$document->addScript(Uri::root()."media/com_osservicesbooking/assets/js/ajax.js");

global $_jversion,$configs,$configClass,$symbol,$mainframe,$languages,$jinput, $mapClass, $bootstrapHelper;
OSBHelper::generateBoostrapVariables();
OSBHelper::generateMapClassNames();
$jinput = Factory::getApplication()->input;
$languages = OSBHelper::getLanguages();
$mainframe = Factory::getApplication();
$db = Factory::getDBO();
$db->setQuery("Select * from #__app_sch_configuation");
$configs = $db->loadObjectList();
$configClass = array();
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
global $mainframe,$mapClass;
$mainframe = Factory::getApplication();

OSBHelper::generateBoostrapVariables();
OSBHelper::generateMapClassNames();
HTMLHelper::_('jquery.framework');
/**
 * Multiple languages processing
 */
if (Multilanguage::isEnabled() && !OSBHelper::isSyncronized()){
	OSBHelper::setupMultilingual();
}
OSBHelper::cleanData();

$option = $jinput->get('option','com_osservicesbooking','string');
$task = $jinput->get('task','cpanel_list','string');

if($task != ""){
	$taskArr = explode("_",$task);
	$maintask = $taskArr[0];
}else{
	//cpanel
	$maintask = "";
}

OSappscheduleCpanel::zendChecking();

if($maintask != "ajax" && $maintask != "configuration")
{
	$blacktaskarry = array('fields_addOption','fields_removeFieldOption','fields_editOption','service_addcustomprice','service_removecustomprice','employee_addcustombreaktime','employee_removecustombreaktime','employee_removeRestday','ajax_removetemptimeslot','ajax_removerestdayAjax','ajax_addrestdayAjax','ajax_removeOrderItemAjax','orders_updateNewOrderStatus','fields_changeDefaultOptionAjax','employee_removeBusytime','orders_exportreport','orders_changeCheckinstatus','orders_editservice','orders_addservice','orders_detail','service_edit','fields_edit','employee_edit','venue_edit','category_edit','plugin_edit','coupon_edit','emails_edit','worktimecustom_edit','cpanel_revenue','orders_customerdetails','service_addrate','service_modifyrate','service_updateWorkingStatus','service_removeWorking','service_saveWorking','configuration_list','analytics_serviceRevenue','service_apply','log_details','calendar_loadCalendatDetails','calendar_loadWeekyCalendar');
	$from = $jinput->get('from','','string');
    $tmpl = $jinput->get('tmpl','','string');
	$fromarray = [];
	if(!in_array($task,$blacktaskarry) && !in_array($from,$fromarray)) 
	{
		//OSBHelper::renderCanvasmenu($task);
		OSBHelper::renderSubmenu($task);	
	}
}


switch ($maintask)
{
	case "analytics":
		OSappscheduleAnalytics::display($option,$task);
	break;
	default:
	case "cpanel":
		if (Factory::getUser()->authorise('core.manage', 'com_osservicesbooking')) {
			OSappscheduleCpanel::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
			//return JError::raise(E_WARNING, 404, Text::_('JERROR_ALERTNOAUTHOR'));
		}
	break;
    case "review":
        OSappscheduleReview::display($option,$task);
    break;
    case "balance":
		if (Factory::getUser()->authorise('userbalance', 'com_osservicesbooking')) {
			OSappscheduleBalance::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
    break;
	case "employee":
		if (Factory::getUser()->authorise('employees', 'com_osservicesbooking')) {
			OSappscheduleEmployee::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case "worktime":
		if (Factory::getUser()->authorise('workingtime', 'com_osservicesbooking')) {
			OSappscheduleWorktime::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case "worktimecustom":
		if (Factory::getUser()->authorise('customworkingtime', 'com_osservicesbooking')) {
			OSappscheduleWorktimecustom::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case 'configuration':
		if (!Factory::getUser()->authorise('configuration', 'com_osservicesbooking')) {
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
		OSappscheduleConfiguration::display($option,$task);
	break;	
	case 'orders':
		if (Factory::getUser()->authorise('orders', 'com_osservicesbooking')) {
			OSappscheduleOrders::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case 'fields':
		if (Factory::getUser()->authorise('customfields', 'com_osservicesbooking')) {
			OsAppscheduleFields::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case 'emails':
		if (Factory::getUser()->authorise('emails', 'com_osservicesbooking')) {
			OsAppscheduleEmails::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case 'translation':
		if (Factory::getUser()->authorise('translation', 'com_osservicesbooking')) {
			OsAppscheduleTranslation::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case 'category':
		if (Factory::getUser()->authorise('categories', 'com_osservicesbooking')) {
			OSappscheduleCategory::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case 'plugin':
		if (Factory::getUser()->authorise('payment', 'com_osservicesbooking')) {
			OSappschedulePlugin::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case 'venue':
		if (Factory::getUser()->authorise('venues', 'com_osservicesbooking')) {
			OsAppscheduleVenue::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
	case 'coupon':
		if (Factory::getUser()->authorise('coupons', 'com_osservicesbooking')) {
			OSappscheduleCoupon::display($option,$task);
		}else{
			$mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
		}
	break;
    case 'waiting':
        if (Factory::getUser()->authorise('core.manage', 'com_osservicesbooking')) {
            OSappscheduleWaiting::display($option,$task);
        }else{
            $mainframe->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'));
			$mainframe->redirect('index.php');
        }
        break;
    case 'calendar':
        OsAppscheduleCalendar::display($option,$task);
        break;
	case 'install':
	case 'service':
		OSappscheduleService::display($option,$task);
	break;
	case 'log':
		OSappscheduleLogs::display($option,$task);
	break;
}
if (version_compare(JVERSION, '3.0', 'le')){
	OSBHelper::loadBootstrap();
}else{
	OSBHelper::loadBootstrapStylesheet();
}

OSBHelper::displayCopyright();
?>
