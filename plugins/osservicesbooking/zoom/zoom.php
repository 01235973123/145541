<?php
/**
 * @package            Joomla
 * @subpackage         Event Booking
 * @author             Tuan Pham Ngoc
 * @copyright          Copyright (C) 2010 - 2022 Ossolution Team
 * @license            GNU/GPL, see LICENSE.php
 */

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;

class plgOsservicesBookingZoom extends CMSPlugin
{
	public function onOrderActive($row)
	{
		$db = Factory::getDbo();
		$db->setQuery("Select * from #__app_sch_orders where id = '$row->order_id'");
		$order = $db->loadObject();

		if ($meetingId = $this->params->get('zoom_meeting_id'))
		{
			$meetingId = str_replace(' ', '', $meetingId);
			$this->addCustomerToMeeting($order, $meetingId);
		}

		if ($webinarId = $this->params->get('zoom_webinar_id'))
		{
			$webinarId = str_replace(' ', '', $webinarId);
			$this->addCustomerToWebinar($order, $webinarId);
		}

		// Return true to tell the system that SMS were successfully sent so that it could update sms sending status for registrants
		return true;
	}

	private function getCountryCode($country_name)
	{
		$db = Factory::getDbo();
		$query = $db->getQuery(true);
		$query->select('country_code')->from('#__app_sch_countries')->where('country_name='.$db->quote($country_name));
		$db->setQuery($query);
		$country_code = $db->loadResult();
		return $country_code;
	}

	/**
	 * Add registrant to a meeting
	 *
	 * @param   EventbookingTableRegistrant  $row
	 * @param   string                       $meetingId
	 */
	private function addCustomerToMeeting($row, $meetingId)
	{
		$data = [
			'email'      => $row->order_email,
			'first_name' => $row->order_first_name,
			'last_name'  => $row->order_name,
			'address'    => $row->order_address,
			'city'       => $row->order_city,
			'country'    => this->getCountryCode($row->order_country),
			'zip'        => $row->order_zip,
			'state'      => $row->order_state,
			'phone'      => $row->order_phone
		];

		$url = sprintf('https://api.zoom.us/v2/meetings/%s/registrants', $meetingId);
		$this->sendRequestAndStoreResponseData($row, $url, $data);
	}

	/**
	 * Add registrant to a meeting
	 *
	 * @param   EventbookingTableRegistrant  $row
	 * @param   string                       $webibarId
	 */
	private function addCustomerToWebinar($row, $webibarId)
	{
		$data = [
			'email'      => $row->order_email,
			'first_name' => $row->order_first_name,
			'last_name'  => $row->order_name,
			'address'    => $row->order_address,
			'city'       => $row->order_city,
			'country'    => this->getCountryCode($row->order_country),
			'zip'        => $row->order_zip,
			'state'      => $row->order_state,
			'phone'      => $row->order_phone
		];

		$url = sprintf('https://api.zoom.us/v2/webinars/%s/registrants', $webibarId);

		$this->sendRequestAndStoreResponseData($row, $url, $data);
	}

	private function sendRequestAndStoreResponseData($row, $url, $data)
	{
		try
		{
			$http     = JHttpFactory::getHttp();
			$response = $http->post($url, json_encode($data), ['Content-Type' => 'application/json', 'Authorization' => 'Bearer ' . $this->params->get('zoom_jwt')]);

			if ($response->code == 201)
			{
				$responseData = json_decode($response->body, true);
				$params       = new Registry($row->params);

				foreach ($responseData as $key => $value)
				{
					$params->set('zoom_' . $key, $value);
				}

				$row->params = $params->toString();
				$row->store();
			}
			else
			{
				OSBHelper::logData(__DIR__ . '/zoom_response.txt', ['code' => $response->code, 'body' => $response->body]);
			}
		}
		catch (Exception $e)
		{
			// Do nothing for now

			OSBHelper::logData(__DIR__ . '/zoom_response.txt', [], $e->getMessage());
		}
	}
}
