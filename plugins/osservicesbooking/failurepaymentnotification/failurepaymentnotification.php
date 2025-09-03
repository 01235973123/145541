<?php
/**
 * @package            Joomla
 * @subpackage         OS Services Booking
 * @author             Joom Donation
 * @copyright          Copyright (C) 2012 - 2023 Ossolution Team
 * @license            GNU/GPL, see LICENSE.php
 */

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;

class plgOsservicesbookingNENotification extends CMSPlugin
{
	/**
	 * Application object.
	 *
	 * @var    JApplicationCms
	 */
	protected $app;

	/**
	 * Send notification emails when payment failure
	 *
	 * @param   EventbookingTableRegistrant  $row
	 * @param   string                       $reason
	 */
	public function onAfterOSBPaymentFailure($row, $reason)
	{
		// Should we send notification
		if (!$this->needToSendNotification())
		{
			return;
		}

		require_once JPATH_ADMINISTRATOR . '/components/com_osservicesbooking/helpers/helper.php';
		require_once JPATH_ROOT . '/components/com_osservicesbooking/helpers/common.php';

		$notificationEmails = trim($this->params->get('notification_emails', ''));
		$subject            = $this->params->get('subject');
		$body            = $this->params->get('message');

		// Get list of emails which will receive notification
		$configClass		= OSBHelper::loadConfig();

		// If no notification emails set for some reasons, return early
		if (!$notificationEmails)
		{
			return;
		}
		$orderId = $row->id;
		$db = JFactory::getDbo();
		$notificationEmails = array_map('trim', explode(',', $notificationEmails));

		ob_start();
		OsAppscheduleDefault::orderDetails($row->id, 0, true, true);
		$service = ob_get_contents();
		ob_end_clean();

		ob_start();
		OsAppscheduleDefault::orderDetails($row->id, 0, true, true,false);
		$serviceonly = ob_get_contents();
		ob_end_clean();

		// Build tags which can be used in the email which contains event information
		$order_name	    = $row->order_name;
		$order_email    = $row->order_email;
		$order_phone    = $row->order_phone;
		if($row->dial_code != "")
		{
			$dial_code = $row->dial_code;
			if($dial_code != "")
			{
				$order_phone = "(".$dial_code.") ".$row->order_phone;
			}
		}
		$order_country  = $row->order_country;
		$order_state    = $row->order_state;
		$order_zip      = $row->order_zip;
		$order_city     = $row->order_city;
		$order_address  = $row->order_address;
		$order_notes    = $row->order_notes;
		$order_status   = $row->order_status;
		$user_id        = $row->user_id;

		$deposit        = $configClass['currency_symbol'] . " " . number_format($row->order_upfront, 2, '.', '') . " " . $configClass['currencyformat'];
		$tax            = $configClass['currency_symbol'] . " " . number_format($row->order_tax, 2, '.', '') . " " . $configClass['currencyformat'];
		$total          = $configClass['currency_symbol'] . " " . number_format($row->order_final_cost, 2, '.', '') . " " . $configClass['currencyformat'];
		$amount         = $configClass['currency_symbol'] . " " . number_format($row->remain_payment_amount, 2, '.', '') . " " . $configClass['currencyformat'];

		$body = str_replace("{Name}", $order_name, $body);
		$body = str_replace("{Email}", $order_email, $body);
		$body = str_replace("{Phone}", $order_phone, $body);
		$body = str_replace("{Country}", $order_country, $body);
		$body = str_replace("{State}", $order_state, $body);
		$body = str_replace("{Zip}", $order_zip, $body);
		$body = str_replace("{City}", $order_city, $body);
		$body = str_replace("{Address}", $order_address, $body);
		$body = str_replace("{Notes}", $order_notes, $body);
		
		$body = str_replace("{BookingID}", $orderId, $body);
		$body = str_replace("{BookingId}", $orderId, $body);

		$sbj  = str_replace("{Name}", $order_name, $sbj);
		$sbj  = str_replace("{BookingID}", $orderId, $sbj);
		$sbj  = str_replace("{BookingId}", $orderId, $sbj);

		$body = str_replace("{Services}", $service, $body);
		$body = str_replace("{orderitem}", $service, $body);
		$body = str_replace("{ServicesOnly}", $serviceonly, $body);
		$body = str_replace("{Deposit}", $deposit, $body);
		$body = str_replace("{Tax}", $tax, $body);
		$body = str_replace("{Total}", $total, $body);
		$body = str_replace("{Amount}", $amount, $body);
		$body = str_replace("{TransactionID}", $row->transaction_id, $body);

		

		$order_payment = "";
		if($row->order_payment != "")
		{
			$db->setQuery("Select `title` from #__app_sch_plugins where `name` like '".$row->order_payment."'");
			$order_payment = $db->loadResult();
		}
		$body = str_replace("{Payment_method}", $order_payment, $body);

		$replaces = HelperOSappscheduleCommon::buildReplaceTags($row->id);
		$replaces['reason'] = $reason;

		foreach ($replaces as $key => $value)
		{
			$subject = str_ireplace("[$key]", $value, $subject);
			$body = str_ireplace("[$key]", $value, $body);
		}

		$body = OSPHelper::convertImgTags($body);

		$mailer = JFactory::getMailer();
		$config = new JConfig();
		$mailfrom = $config->mailfrom;
        $fromname = $config->fromname;

		foreach($notificationEmails as $order_email)
		{
			$mailer->SendMail($mailfrom, $fromname, $order_email, $subject, $body, 1);
		}
	}

	/**
	 * Method to check if we should send notification when event is created
	 * depends on app parameter configured in the plugin
	 *
	 * @return bool
	 */
	private function needToSendNotification()
	{
		// If required parameters are not entered, do not send emails
		if (!$this->params->get('subject') || !$this->params->get('message'))
		{
			return false;
		}

		return true;
	}
}
