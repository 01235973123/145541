<?php
/**
 * @version               1.22.0
 * @package               Joomla
 * @subpackage            OS Services Booking
 * @author                Tuan Pham Ngoc
 * @copyright             Copyright (C) 2012 - 2024 Ossolution Team
 * @license               GNU/GPL, see LICENSE.php
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Cache\Cache;
use Joomla\Registry\Registry;

class plgSystemOsbcrontask extends CMSPlugin
{
	/**
     * Application object.
     *
     * @var    JApplicationCms
     */
    protected $app;

    /**
     * Database object.
     *
     * @var    JDatabaseDriver
     */
    protected $db;

    /**
     * Constructor.
     *
     * @param   object  &$subject  The object to observe.
     * @param   array    $config   An optional associative array of configuration settings.
     */
    public function __construct(&$subject, $config = [])
    {
        if (!file_exists(JPATH_ROOT . '/components/com_osservicesbooking/osservicesbooking.php')) 
		{
            return;
        }
        parent::__construct($subject, $config);
    }

    /**
     * Send reminder to registrants
     *
     * @return void
     * @throws Exception
     */
    public function onAfterRespond()
    {
		
        if (!$this->app) {
            return;
        }


        if (!$this->canRun()) {
            return;
        }

		require_once JPATH_ROOT.'/components/com_osservicesbooking/classes/default.php';
		require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/common.php';

		require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/ics.php';
		require_once JPATH_ROOT.'/administrator/components/com_osservicesbooking/helpers/helper.php';
		require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/plugin.php';
		
		
        $cacheTime = (int)$this->params->get('cache_time', 20) * 60; // 60 minutes
		
        // We only need to check and store last runtime if cron job is not configured
        if (!trim($this->params->get('trigger_reminder_code', ''))
            && ! OSBHelperPlugin::checkAndStoreLastRuntime($this->params, $cacheTime, $this->_name)) 
		{
            return;
        }
		global $configClass, $jinput;
		$jinput = Factory::getApplication()->input;
		$db = Factory::getDbo();
        $configClass = OSBHelper::loadConfig();
		$current_time = HelperOSappscheduleCommon::getRealTime();

	    if($configClass['value_sch_reminder_enable'] == 1)
		{
			if($configClass['enable_reminder'] == 1)
			{
				$extraSql = " and b.receive_reminder = '1' ";
			}
			else
			{
				$extraSql = "";
			}
			$reminder = $configClass['value_sch_reminder_email_before'];
			$reminder = $current_time + $reminder*3600;
			$query	  = "Select a.* from #__app_sch_order_items as a"
						." inner join #__app_sch_orders as b on b.id = a.order_id"
						." where a.start_time <= '$reminder' and a.start_time > '$current_time' $extraSql and b.order_status = 'S' and a.id not in (Select order_item_id from #__app_sch_cron)";
			$db->setQuery($query);

			$rows = $db->loadObjectList();
			if(count($rows) > 0)
			{
				for($i=0;$i<count($rows);$i++)
				{
					$row = $rows[$i];
					$db->setQuery("Select id from #__app_sch_cron where order_item_id = '$row->id'");
					$alreadySent = $db->loadResult();
					if((int) $alreadySent == 0)
					{
						HelperOSappscheduleCommon::sendEmail('reminder',$row->id);
						HelperOSappscheduleCommon::sendSMS('reminder',$row->order_id);
						//add into the cron table
						$db->setQuery("Insert into #__app_sch_cron (id,order_item_id) values (NULL,'$row->id')");
						$db->execute();
					}
				}
			}
		}
	}

	    

    /**
     * Method to check whether this plugin should be run
     *
     * @return bool
     */
    private function canRun()
    {
        if (!$this->app) 
		{
            return false;
        }

        // If trigger reminder code is set, we will only process sending reminder from cron job
        if (trim($this->params->get('trigger_reminder_code', ''))
            && trim($this->params->get('trigger_reminder_code', '')) != $this->app->input->getString('trigger_reminder_code')) {
            return false;
        }

        return true;
    }
}
