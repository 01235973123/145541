<?php

/*------------------------------------------------------------------------
# configuration.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2024 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/
// no direct access
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Filesystem\Folder;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Form\FormHelper;
use Joomla\CMS\Filesystem\File;
use Joomla\CMS\Language\Multilanguage;

/**
 * Enter description here...
 *
 */
class OSappscheduleConfiguration
{
	/**
	 * Default static function
	 *
	 * @param unknown_type $option
	 */
	static function display($option,$task){
		global $mainframe;
		$mainframe = Factory::getApplication();		
		switch ($task){
			default:
			case "configuration_list":
				OSappscheduleConfiguration::configuration_list($option);
			break;
			case "configuration_save":
				OSappscheduleConfiguration::configuration_save($option,1);
			break;
			case "configuration_apply":
				OSappscheduleConfiguration::configuration_save($option,0);
			break;
			case "configuration_cancel":
				$mainframe->redirect("index.php?option=com_osservicesbooking&task=cpanel_list");
			break;
		}
	}
	
	/**
	 * agent list
	 *
	 * @param unknown_type $option
	 */
	static function configuration_list($option)
	{
		global $mainframe, $mapClass;
		$mainframe = Factory::getApplication();
		$db = Factory::getDBO();
		$db->setQuery("SELECT * FROM #__app_sch_configuation");
		$configs = new stdClass();
		$elements = $db->loadObjectList();
		if (count($elements))
		{
			foreach ( $elements as $element) 
			{
				$field_name = $element->config_key;
				$field_value= $element->config_value;
				if($field_name != "")
				{
					$configs->$field_name = $field_value;
				}
			}
		}

		$db->setQuery("Select count(id) from #__app_sch_configuation where config_key like 'show_update_available_message_in_dashboard'");
		$count = $db->loadResult();
		if($count == 0)
		{
			$db->setQuery("Insert into #__app_sch_configuation (id, config_key, config_value) values (NULL,'show_update_available_message_in_dashboard','1')");
			$db->execute();
		}

		//get date time format
		$options = [];
		$format_date_times = explode('|','d.m.Y, H:i|d.m.Y, H:i:s|m.d.Y, H:i|m.d.Y, H:i:s|Y.m.d, H:i|Y.m.d, H:i:s|j.n.Y, H:i|j.n.Y, H:i:s|n.j.Y, H:i|n.j.Y, H:i:s|Y.n.j, H:i|Y.n.j, H:i:s|d/m/Y, H:i|d/m/Y, H:i:s|m/d/Y, H:i|m/d/Y, H:i:s|Y/m/d, H:i|Y/m/d, H:i:s|j/n/Y, H:i|j/n/Y, H:i:s|n/j/Y, H:i|n/j/Y, H:i:s|Y/n/j, H:i|Y/n/j, H:i:s|d-m-Y, H:i|d-m-Y, H:i:s|m-d-Y, H:i|m-d-Y, H:i:s|Y-m-d, H:i|Y-m-d, H:i:s|j-n-Y, H:i|j-n-Y, H:i:s|n-j-Y, H:i|n-j-Y, H:i:s|Y-n-j, H:i|Y-n-j, H:i:s|d.F.Y, H:i:s|Y.d.F, H:i:s|d.m.Y, g:i|d.m.Y, g:i A|d.m.Y, h:i A|d/m/Y, h:i a|d/m/Y, g:i|d/m/Y, g:i A|d/m/Y, h:i A|d/m/Y, h:i a|d/m/Y, H:i a|m/d/Y, H:i a|Y/m/d, H:i a|n-j-y g:i a');
		foreach ($format_date_times as $format_date_time) 
		{
			$options[] = HTMLHelper::_('select.option', $format_date_time, $format_date_time.' ('.HTMLHelper::_('date','now',$format_date_time).') '  );	
		}
		if (!isset($configs->date_time_format)) $configs->date_time_format='Y-m-d H:i:s';
		$lists['date_time_format'] = HTMLHelper::_('select.genericlist', $options, 'date_time_format', ' class="form-select ilarge"', 'value', 'text', $configs->date_time_format );
	
		//get date format 
		$options = [];
		$format_dates = explode('|','d.m.Y|m.d.Y|Y.m.d|j.n.Y|n.j.Y|Y.n.j|d/m/Y|m/d/Y|Y/m/d|j/n/Y|n/j/Y|Y/n/j|d-m-Y|m-d-Y|Y-m-d|j-n-Y|n-j-Y|Y-n-j|d.F.Y|Y.d.F');
		foreach ($format_dates as $format_date) 
		{
			$options[] = HTMLHelper::_('select.option', $format_date, $format_date.' ('.HTMLHelper::_('date','now',$format_date).') '  );
		}
		if (!isset($configs->date_format)) $configs->date_format='Y-m-d';
		$lists['date_format'] = HTMLHelper::_('select.genericlist', $options, 'date_format', ' class="form-select ilarge" ', 'value', 'text', $configs->date_format );
	
		//get time format
		$options = [];
		$format_times = explode('|','H:i|G:i|h:i|h:i a|h:i A|g:i|g:i a|g:i A');
		foreach ($format_times as $format_time) {
			$options[] = HTMLHelper::_('select.option', $format_time, $format_time.' ('.HTMLHelper::_('date','now',$format_time).') '  );
		}
		if (!isset($configs->time_format)) $configs->time_format='H:i';
		$lists['time_format'] = HTMLHelper::_('select.genericlist', $options, 'time_format', ' class="form-select ilarge" ', 'value', 'text', $configs->time_format );	

		//get GMT
		$options = [];
		$format_gmts = explode('|','GMT-12:00|GMT-11:00|GMT-10:00|GMT-09:00|GMT-08:00|GMT-07:00|GMT-06:00|GMT-05:00|GMT-04:00|GMT-03:00|GMT-02:00|GMT-01:00|GMT|GMT+01:00|GMT+02:00|GMT+03:00|GMT+04:00|GMT+05:00|GMT+06:00|GMT+07:00|GMT+08:00|GMT+09:00|GMT+10:00|GMT+11:00|GMT+12:00|GMT+13:00');
        $gmtArr           = [];
		for($i = -12;$i++; $i <= 13)
		{
			$tmp							= new \stdClass();
			$tmp->value						= -12;
			if($i > 0)
			{
				$i = '+'.$i;
			}
			
			if($i == 0)
			{
				$tmp->text					= 'GMT';
			}
			else
			{
				$tmp->text					= 'GMT'.$i.':00';
			}
			$gmtArr[count($gmtArr)]			= $tmp;
		}
		
		
		foreach ($gmtArr as $format_gmt) {
			$options[] = HTMLHelper::_('select.option', $format_gmt->value, $format_gmt->text);
		}
		if (!isset($configs->value_sch_timezone)) $configs->value_sch_timezone='GMT';
		$lists['value_sch_timezone'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_timezone', ' class="form-select" ', 'value', 'text', $configs->value_sch_timezone );	
		
		if (!isset($configs->hosting_timezone)) $configs->hosting_timezone='GMT';
		$lists['hosting_timezone'] = HTMLHelper::_('select.genericlist', $options, 'hosting_timezone', ' class="form-select ilarge" ', 'value', 'text', $configs->hosting_timezone );	
		
		//get font famyly
		$options = [];
		$format_font_familys = explode('|','Arial|Arial Black|Book Antiqua|Century|Century Gothic|Comic Sans MS|Courier|Courier New|Impact|Lucida Console|Lucida Sans Unicode|Monotype Corsiva|Modern|Sans Serif|Serif|Small fonts|Symbol|Tahoma|Times New Roman|Verdana');
		foreach ($format_font_familys as $format_font_family) {
			$options[] = HTMLHelper::_('select.option', $format_font_family, $format_font_family);
		}
		if (!isset($configs->font_family))$configs->font_family='Arial';
		$lists['font_family'] = HTMLHelper::_('select.genericlist', $options, 'font_family', ' class="form-select" ', 'value', 'text', $configs->font_family );	

		//get font Style
		$options = [];
		$format_font_styles = explode('|','Nomal|Bold|Italic|Underline|Bold Italic');
		foreach ($format_font_styles as $format_font_style) {
			$options[] = HTMLHelper::_('select.option', $format_font_style, $format_font_style);
		}
		if (!isset($configs->font_style))$configs->font_style='Nomal';
		$lists['font_style'] = HTMLHelper::_('select.genericlist', $options, 'font_style', ' class="form-select" ', 'value', 'text', $configs->font_style );	

		//get font size
		$options = [];
		$format_font_sizes = explode('|','10|12|14|16|18|20|22|24|26|28|30');
		foreach ($format_font_sizes as $format_font_size) {
			$options[] = HTMLHelper::_('select.option', $format_font_size, $format_font_size);
		}
		if (!isset($configs->font_size))$configs->font_size='10';
		$lists['font_size'] = HTMLHelper::_('select.genericlist', $options, 'font_size', ' class="form-select" ', 'value', 'text', $configs->font_size );	
		//get Currency	
	
		$db->setQuery("Select currency_code as value, currency_code as text from #__app_sch_currencies");
		$currencies = $db->loadObjectList();
		if($configs->currency_format == ""){
			$configs->currency_format = "USD";
		}
		
		if (!isset($configs->currency_format))$configs->currency_format='AUD';			
		$lists['currency_format'] = HTMLHelper::_('select.genericlist', $currencies, 'currency_format', ' class="form-select ilarge"', 'value', 'text', $configs->currency_format );	
	
		//get Default booking status
		$options = [];
		$options[] =  HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_CONFIRMED')) ;
		$options[] = HTMLHelper::_('select.option', 1 , Text::_('OS_CONFIGURATION_PENDING')) ;
		$options[] = HTMLHelper::_('select.option', 2 , Text::_('OS_CONFIGURATION_CANCELLED')) ;
		$lists['default_status'] = HTMLHelper::_('select.genericlist', $options, 'default_status', ' class="form-select"', 'value', 'text', $configs->default_status );
	
		//Default booking status after payment
		$options = [];
		$options[] =  HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_CONFIRMED')) ;
		$options[] = HTMLHelper::_('select.option', 1 , Text::_('OS_CONFIGURATION_PENDING')) ;
		$options[] = HTMLHelper::_('select.option', 2 , Text::_('OS_CONFIGURATION_CANCELLED')) ;
		$lists['payment_status'] = HTMLHelper::_('select.genericlist', $options, 'payment_status', ' class="form-select"', 'value', 'text', $configs->payment_status );

		//get Step (in minutes)
		$options = [];
		$format_steps = explode('|','5|10|15|20|25|30|35|40|45|50|55|60|65|70|75|80|85|90|95|100|105|110|115|120|125|130|135|140|145|150');
		foreach ($format_steps as $format_step)
		{
			$options[] = HTMLHelper::_('select.option', $format_step, $format_step);
		}
		if (!isset($configs->step_format))$configs->step_format='5';
		$lists['step_format'] = HTMLHelper::_('select.genericlist', $options, 'step_format', ' class="form-select ilarge"', 'value', 'text', $configs->step_format );


	
		//get Hide prices
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NO'));
		$lists['hide_prices'] = HTMLHelper::_('select.genericlist', $options, 'hide_prices', ' class="form-select"', 'value', 'text', $configs->hide_prices);

		//get Disable payments
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NO'));
		$lists['disable_payments'] = HTMLHelper::_('select.genericlist', $options, 'disable_payments', ' class="form-select"', 'value', 'text', $configs->disable_payments);
			
		//show Occupied time slots
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['show_occupied'] = HTMLHelper::_('select.genericlist', $options, 'show_occupied', ' class="form-select"', 'value', 'text', $configs->show_occupied);
		
		//Order status Disable payments
		$options = [];
		$options[] = HTMLHelper::_('select.option', 'P', Text::_('OS_PENDING'));
		$options[] = HTMLHelper::_('select.option', 'S', Text::_('OS_CONFIRMED'));
		$options[] = HTMLHelper::_('select.option', 'W', Text::_('OS_CONFIRM_THROUGH_EMAIL'));
		$lists['disable_payment_order_status'] = HTMLHelper::_('select.genericlist', $options, 'disable_payment_order_status', ' class="form-select ilarge"', 'value', 'text', $configs->disable_payment_order_status);

		//send invoice to administrator
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NO'));
		$lists['send_invoice_to_admin'] = HTMLHelper::_('select.genericlist', $options, 'send_invoice_to_admin', ' class="form-select ishort"', 'value', 'text', $configs->send_invoice_to_admin);

        //get Allow PayPal payments
        $options = [];
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_YES'));
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NO'));
        $lists['allow_paypal'] = HTMLHelper::_('select.genericlist', $options, 'allow_paypal', ' class="form-select" ', 'value', 'text', $configs->allow_paypal);

		// get Allow Authorize.net payments	
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NO'));
		$lists['allow_authorize'] = HTMLHelper::_('select.genericlist', $options, 'allow_authorize', ' class="form-select" ', 'value', 'text', $configs->allow_authorize);

		//get Allow payments with Credit cards
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NO'));
		$lists['allow_payments_with'] = HTMLHelper::_('select.genericlist', $options, 'allow_payments_with', ' class="form-select" ', 'value', 'text', $configs->allow_payments_with);

		//get Send confirmation email
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NONE'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_BOOKING_FORM'));
		$options[] = HTMLHelper::_('select.option', 3, Text::_('OS_CONFIGURATION_AFTER_PAYMENTS'));
		$lists['value_enum_email_confirmation'] = HTMLHelper::_('select.genericlist', $options, 'value_enum_email_confirmation', ' class="form-select ilarge" ', 'value', 'text', $configs->value_enum_email_confirmation);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_COMPLETED'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_ATTENDED'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_PENDING'));
		$lists['send_invoice'] = HTMLHelper::_('select.genericlist', $options, 'send_invoice', ' class="form-select ishort" ', 'value', 'text', $configs->send_invoice);

		//get Send payment confirmation email
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NONE'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_AFTER_PAYMENTS'));
		$lists['value_enum_email_payment'] = HTMLHelper::_('select.genericlist', $options, 'value_enum_email_payment', ' class="form-select ilarge" ', 'value', 'text', $configs->value_enum_email_payment);

		//get Name Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 3, Text::_('OS_CONFIGURATION_YES_REQUIRED'));
		$lists['value_sch_include_name'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_name', ' class="form-select"', 'value', 'text', $configs->value_sch_include_name);

		//get Email Address Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 3, Text::_('OS_CONFIGURATION_YES_REQUIRED'));
		$lists['value_sch_include_email'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_email', ' class="form-select"', 'value', 'text', $configs->value_sch_include_email);

		//get Phone  Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_YES_REQUIRED'));
		$lists['value_sch_include_phone'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_phone', ' class="form-select imedium"', 'value', 'text', $configs->value_sch_include_phone);

		//get salutation
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['using_salutation'] = HTMLHelper::_('select.genericlist', $options, 'using_salutation', ' class="form-select imedium"', 'value', 'text', $configs->using_salutation);

		//get Note  Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['value_sch_include_notes'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_notes', ' class="form-select imedium"', 'value', 'text', $configs->value_sch_include_notes);

		//get Country Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_YES_REQUIRED'));
		$lists['value_sch_include_country'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_country', ' class="form-select imedium"', 'value', 'text', $configs->value_sch_include_country);

		//get City Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_YES_REQUIRED'));
		$lists['value_sch_include_city'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_city', ' class="form-select imedium"', 'value', 'text', $configs->value_sch_include_city);

		//first name yes/no
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['show_first_name'] = HTMLHelper::_('select.genericlist', $options, 'show_first_name', ' class="form-select imedium"', 'value', 'text', $configs->show_first_name);

		//get state Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_YES_REQUIRED'));
		$lists['value_sch_include_state'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_state', ' class="form-select imedium"', 'value', 'text', $configs->value_sch_include_state);

		//get state Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_DROPDOWN_SELECT_LIST'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_INPUT_BOX'));
		$lists['show_state_in'] = HTMLHelper::_('select.genericlist', $options, 'show_state_in', ' class="form-select imedium"', 'value', 'text', $configs->show_state_in);

		//get Zip Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_YES_REQUIRED'));
		$lists['value_sch_include_zip'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_zip', ' class="form-select imedium"', 'value', 'text', $configs->value_sch_include_zip);

		//get Address Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_YES_REQUIRED'));
		$lists['value_sch_include_address'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_address', ' class="form-select imedium"', 'value', 'text', $configs->value_sch_include_address);

		//get Capcha Required
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 3, Text::_('OS_CONFIGURATION_YES'));
		$query = $db->getQuery(true);
		$query->select('extension_id')->from('#__extensions')->where('`type`= "plugin"')->where('`element`= "jdcaptcha"')->where('`folder`= "captcha"')->where('enabled = "1"');
		$db->setQuery($query);
		$jdcaptcha									 = $db->loadResult();
		//$lists['jdcaptcha']							 = $jdcaptcha;
		if($jdcaptcha > 0)
		{
			$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_USE_OS_CAPTCHA'));
		}

		$lists['value_sch_include_captcha'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_include_captcha', ' class="form-select imedium" ', 'value', 'text', $configs->value_sch_include_captcha);
			
		//Bypass captcha for registered users
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['pass_captcha'] = HTMLHelper::_('select.genericlist', $options, 'pass_captcha', ' class="form-select imedium"', 'value', 'text', $configs->pass_captcha);

		//get Enable notifications
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_NO'));
		$lists['value_sch_reminder_enable'] = HTMLHelper::_('select.genericlist', $options, 'value_sch_reminder_enable', ' class="form-select ilarge" ', 'value', 'text', $configs->value_sch_reminder_enable);
		
		
		$options = [];
		$options[] =  HTMLHelper::_('select.option', 0, Text::_('Live mode')) ;
		$options[] = HTMLHelper::_('select.option', 1 , Text::_('Test mode')) ;
		$lists['paypal_testmode'] = HTMLHelper::_('select.genericlist', $options, 'paypal_testmode', ' class="form-select" ', 'value', 'text', $configs->paypal_testmode );
		
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['show_footer'] = HTMLHelper::_('select.genericlist', $options, 'show_footer', ' class="form-select"', 'value', 'text', $configs->show_footer);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['multiple_work'] = HTMLHelper::_('select.genericlist', $options, 'multiple_work', ' class="form-select"', 'value', 'text', $configs->multiple_work);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['disable_timeslot'] = HTMLHelper::_('select.genericlist', $options, 'disable_timeslot', ' class="form-select"', 'value', 'text', $configs->disable_timeslot);
		
		$payments = $configs->payments;
		$payments = explode(",",$payments);
		$paymentArr[] = HTMLHelper::_('select.option','os_paypal','Paypal');
		$paymentArr[] = HTMLHelper::_('select.option','os_offline','Offline payment');
		$paymentArr[] = HTMLHelper::_('select.option','os_sagepay','Sagepay payment');
		$lists['payment'] = HTMLHelper::_('select.genericlist',$paymentArr,'payments[]','class="form-select" multiple','value','text',$payments);
		
		$paymentArr = [];
		$paymentArr[]  =  HTMLHelper::_('select.option','Visa',Text::_('OS_VISA_CARD'));
		$paymentArr[]  =  HTMLHelper::_('select.option','MasterCard',Text::_('OS_MASTER_CARD'));
		$paymentArr[]  =  HTMLHelper::_('select.option','Discover',Text::_('OS_DISCOVER'));
		$paymentArr[]  =  HTMLHelper::_('select.option','Amex',Text::_('OS_AMEX'));
		
		$enable_cardtypes = $configs->enable_cardtypes;
		$enable_cardtypes = explode(",",$enable_cardtypes);
		$lists['cardtypes'] = HTMLHelper::_('select.genericlist',$paymentArr,'enable_cardtypes[]','class="form-select" multiple','value','text',$enable_cardtypes);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_CONFIGURATION_OPTIONAL'));
		$lists['allow_registered_only'] = HTMLHelper::_('select.genericlist', $options, 'allow_registered_only', ' class="form-select ilarge"', 'value', 'text', $configs->allow_registered_only);


		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_PER_DATE'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_PER_WEEK'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_PER_MONTH'));
		$lists['limit_by'] = HTMLHelper::_('select.genericlist', $options, 'limit_by', ' class="form-select ishort"', 'value', 'text', (int)$configs->limit_by);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_BOOKING_DATED'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_BOOKED_ORDER_ITEMS'));
		$lists['limit_type'] = HTMLHelper::_('select.genericlist', $options, 'limit_type', ' class="form-select imedium
		"', 'value', 'text', (int)$configs->limit_type);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 'sunday', Text::_('OS_SUNDAY'));
		$options[] = HTMLHelper::_('select.option', 'monday', Text::_('OS_MONDAY'));
		$lists['start_day_in_week'] = HTMLHelper::_('select.genericlist', $options, 'start_day_in_week', ' class="form-select ilarge"', 'value', 'text', $configs->start_day_in_week);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['enable_tax'] = HTMLHelper::_('select.genericlist', $options, 'enable_tax', ' class="form-select"', 'value', 'text', $configs->enable_tax);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['enable_termandcondition'] = HTMLHelper::_('select.genericlist', $options, 'enable_termandcondition', 'class="form-select imedium"', 'value', 'text', $configs->enable_termandcondition);
		
		$sql = 'SELECT id, title FROM #__content WHERE `state` = 1 ORDER BY title ';
		$db->setQuery($sql) ;
		$rows = $db->loadObjectList();
		$options = [];
		$options[] = HTMLHelper::_('select.option', '' ,'', 'id', 'title') ;
		$options = array_merge($options, $rows) ;		
		$lists['article_id'] = HTMLHelper::_('select.genericlist', $options, 'article_id', ' class="form-select imedium" ', 'id', 'title', $configs->article_id) ;

		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_BEFORE_AMOUNT'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_AFTER_AMOUNT'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_NOT_SHOWING'));
		$lists['currency_symbol_position'] = HTMLHelper::_('select.genericlist', $options, 'currency_symbol_position', 'STYLE="width:140px;" class="form-select ilarge"', 'value', 'text', (int)$configs->currency_symbol_position);
		
		//get Activate Invoice Feature
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['activate_invoice_feature'] = HTMLHelper::_('select.genericlist', $options, 'activate_invoice_feature', ' class="form-select"', 'value', 'text',(int) $configs->activate_invoice_feature);

		//get Send invoice to subscribers 
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['send_invoice_to_customer'] = HTMLHelper::_('select.genericlist', $options, 'send_invoice_to_customer', ' class="form-select"', 'value', 'text', (int)$configs->send_invoice_to_customer);
		
		
		//get Send invoice to subscribers 
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['employee_change_availability'] = HTMLHelper::_('select.genericlist', $options, 'employee_change_availability', ' class="form-select"', 'value', 'text', (int)$configs->employee_change_availability);
		
		$db->setQuery("Select id as value,title as text from #__usergroups order by id desc");
		$groups = $db->loadObjectList();
		$options = [];
		$options[] = HTMLHelper::_('select.option','', Text::_('OS_SELECT_USERGROUP'));
		$options = array_merge($options,$groups);
		$lists['employee_acl_group'] = HTMLHelper::_('select.genericlist', $options, 'employee_acl_group', ' class="form-select ilarge" ', 'value', 'text', $configs->employee_acl_group);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option','', Text::_('OS_SELECT_USERGROUP'));
		$options = array_merge($options,$groups);
		$lists['group_payment'] = HTMLHelper::_('select.genericlist', $options, 'group_payment', ' class="form-select ilarge" ', 'value', 'text', $configs->group_payment);
		
		$optionArr   = [];
		$optionArr[] = HTMLHelper::_('select.option','1',Text::_('OS_YES'));
		$optionArr[] = HTMLHelper::_('select.option','0',Text::_('OS_NO'));
		$lists['enable_clickatell'] = HTMLHelper::_('select.genericlist',$optionArr,'enable_clickatell','class="input-mini"','value','text',(int)$configs->enable_clickatell);

        $optionArr   = [];
        $optionArr[] = HTMLHelper::_('select.option','1',Text::_('OS_AFTER_NOV_2016'));
        $optionArr[] = HTMLHelper::_('select.option','0',Text::_('OS_BEFORE_NOV_2016'));
        $lists['clickatell_register'] = HTMLHelper::_('select.genericlist',$optionArr,'clickatell_register','class="form-select"','value','text',(int)$configs->clickatell_register);

		$optionArr   = [];
		$optionArr[] = HTMLHelper::_('select.option','1',Text::_('OS_YES'));
		$optionArr[] = HTMLHelper::_('select.option','0',Text::_('OS_NO'));
		$lists['enable_whatsapp'] = HTMLHelper::_('select.genericlist',$optionArr,'enable_whatsapp','class="input-mini"','value','text',(int)$configs->enable_whatsapp);
		
		$optionArr   = [];
		$optionArr[] = HTMLHelper::_('select.option','1',Text::_('OS_YES'));
		$optionArr[] = HTMLHelper::_('select.option','0',Text::_('OS_NO'));
		$lists['enable_eztexting'] = HTMLHelper::_('select.genericlist',$optionArr,'enable_eztexting','class="input-mini"','value','text',(int)$configs->enable_eztexting);
		
		$lists['clickatell_showcodelist'] = HTMLHelper::_('select.genericlist',$optionArr,'clickatell_showcodelist','class="input-mini"','value','text',$configs->clickatell_showcodelist);
		
		$lists['clickatell_enable_unicode'] = HTMLHelper::_('select.genericlist',$optionArr,'clickatell_enable_unicode','class="input-mini"','value','text',$configs->clickatell_enable_unicode);
		
		// get dialing codes
		$db->setQuery("SELECT id as value, concat(country,'-',dial_code) as text FROM #__app_sch_dialing_codes ORDER BY country" );
		$dial_rows   = $db->loadObjectList();
		$lists['dial'] = HTMLHelper::_('select.genericlist',$dial_rows,'clickatell_defaultdialingcode','class="form-select imedium"','value','text',$configs->clickatell_defaultdialingcode);

        $countryArr[] = HTMLHelper::_('select.option','',Text::_('OS_SELECT_DEFAULT_COUNTRY'));
        $db->setQuery("Select country_name as value, country_name as text from #__app_sch_countries order by country_name");
        $countries = $db->loadObjectList();
        $countryArr = array_merge($countryArr,$countries);
        $lists['country'] = HTMLHelper::_('select.genericlist',$countryArr,'default_country','class="input-large form-select imedium"','value','text',$configs->default_country);

		$optionArr   = [];
		$optionArr[] = HTMLHelper::_('select.option','1',Text::_('OS_YES'));
		$optionArr[] = HTMLHelper::_('select.option','0',Text::_('OS_NO'));
		$lists['integrate_gcalendar'] = HTMLHelper::_('select.genericlist',$optionArr,'integrate_gcalendar','class="input-mini"','value','text',$configs->integrate_gcalendar);
		
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['show_service_info_box'] = HTMLHelper::_('select.genericlist', $options, 'show_service_info_box', ' class="form-select"', 'value', 'text', (int)$configs->show_service_info_box);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		if($configs->show_booked_information == ""){
			(int)$configs->show_booked_information = 1;
		}
		$lists['show_booked_information'] = HTMLHelper::_('select.genericlist', $options, 'show_booked_information', ' class="form-select"', 'value', 'text', (int)$configs->show_booked_information);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['show_service_description'] = HTMLHelper::_('select.genericlist', $options, 'show_service_description', ' class="form-select"', 'value', 'text', (int)$configs->show_service_description);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['show_service_photo'] = HTMLHelper::_('select.genericlist', $options, 'show_service_photo', ' class="form-select"', 'value', 'text', (int)$configs->show_service_photo);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('Bootstrap 2'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('Bootstrap 3'));
        $options[] = HTMLHelper::_('select.option', 2, Text::_('Bootstrap 4'));
		$options[] = HTMLHelper::_('select.option', 4, Text::_('Bootstrap 5'));
        $options[] = HTMLHelper::_('select.option', 3, Text::_('UIKIT'));
		$lists['bootstrap_version'] = HTMLHelper::_('select.genericlist', $options, 'bootstrap_version', ' class="form-select ilarge" ', 'value', 'text', (int)$configs->bootstrap_version);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['load_bootstrap'] = HTMLHelper::_('select.genericlist', $options, 'load_bootstrap', ' class="form-select"', 'value', 'text', (int)$configs->load_bootstrap);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['use_ssl'] = HTMLHelper::_('select.genericlist', $options, 'use_ssl', ' class="form-select"', 'value', 'text', $configs->use_ssl);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', ',' , Text::_('OS_COMMA')) ;
		$options[] = HTMLHelper::_('select.option', ';', Text::_('OS_SEMICOLON')) ;
		$lists['csv_separator'] = HTMLHelper::_('select.genericlist', $options, 'csv_separator', ' class="form-select ilarge"', 'value', 'text', $configs->csv_separator );
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['allow_multiple_timezones'] = HTMLHelper::_('select.genericlist', $options, 'allow_multiple_timezones', ' class="input-mini" ', 'value', 'text', (int)$configs->allow_multiple_timezones);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['disable_calendar_in_off_date'] = HTMLHelper::_('select.genericlist', $options, 'disable_calendar_in_off_date', ' class="form-select"', 'value', 'text', (int)$configs->disable_calendar_in_off_date);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $lists['skip_unavailable_dates'] = HTMLHelper::_('select.genericlist', $options, 'skip_unavailable_dates', ' class="form-select"', 'value', 'text', (int)$configs->skip_unavailable_dates);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['use_js_popup'] = HTMLHelper::_('select.genericlist', $options, 'use_js_popup', ' class="form-select"', 'value', 'text', (int)$configs->use_js_popup);
		
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['show_dropdown_month_year'] = HTMLHelper::_('select.genericlist', $options, 'show_dropdown_month_year', ' class="form-select"', 'value', 'text', (int)$configs->show_dropdown_month_year);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 2, Text::_('No, but i will use Cart module'));
		$lists['using_cart'] = HTMLHelper::_('select.genericlist', $options, 'using_cart', ' class="form-select ilarge" ', 'value', 'text', (int)$configs->using_cart);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['allow_registration'] = HTMLHelper::_('select.genericlist', $options, 'allow_registration', ' class="form-select"', 'value', 'text', (int)$configs->allow_registration);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['allow_cancel_request'] = HTMLHelper::_('select.genericlist', $options, 'allow_cancel_request', ' class="form-select"', 'value', 'text', (int)$configs->allow_cancel_request);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['enable_acymailing'] = HTMLHelper::_('select.genericlist', $options, 'enable_acymailing', ' class="form-select"', 'value', 'text', (int)$configs->enable_acymailing);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['integrate_user_profile'] = HTMLHelper::_('select.genericlist', $options, 'integrate_user_profile', ' class="form-select"', 'value', 'text', (int)$configs->integrate_user_profile);
		
		/*
		$options = [];
		$options[] = JHtml::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = JHtml::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['show_calendar_box'] = JHtml::_('select.genericlist', $options, 'show_calendar_box', ' class="form-select"', 'value', 'text', (i1
		nt)$configs->show_calendar_box);
		*/

		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_SHOW_CALENDAR_ON_ALL_PAGES'));
		$options[] = HTMLHelper::_('select.option', 2, Text::_('OS_FROM_CHECKOUT_PAGE'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_ON_CONFIRMATION_PAGE'));
		$lists['show_calendar_box'] = HTMLHelper::_('select.genericlist', $options, 'show_calendar_box', ' class="form-select ilarge" ', 'value', 'text', (int)$configs->show_calendar_box);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['early_bird'] = HTMLHelper::_('select.genericlist', $options, 'early_bird', ' class="form-select"', 'value', 'text', (int)$configs->early_bird);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['enable_slots_discount'] = HTMLHelper::_('select.genericlist', $options, 'enable_slots_discount', ' class="form-select"', 'value', 'text', (int)$configs->enable_slots_discount);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['show_number_timeslots_booking'] = HTMLHelper::_('select.genericlist', $options, 'show_number_timeslots_booking', ' class="form-select"', 'value', 'text', (int)$configs->show_number_timeslots_booking);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['hidetabs'] = HTMLHelper::_('select.genericlist', $options, 'hidetabs', ' class="form-select"', 'value', 'text', (int)$configs->hidetabs);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['employee_bar'] = HTMLHelper::_('select.genericlist', $options, 'employee_bar', ' class="form-select"', 'value', 'text', (int)$configs->employee_bar);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $lists['employee_phone_email'] = HTMLHelper::_('select.genericlist', $options, 'employee_phone_email', ' class="form-select"', 'value', 'text', (int)$configs->employee_phone_email);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['employee_information'] = HTMLHelper::_('select.genericlist', $options, 'employee_information', ' class="form-select"', 'value', 'text', (int)$configs->employee_information);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['service_information'] = HTMLHelper::_('select.genericlist', $options, 'service_information', ' class="form-select"', 'value', 'text', (int)$configs->service_information);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$lists['show_employee_cost'] = HTMLHelper::_('select.genericlist', $options, 'show_employee_cost', ' class="form-select"', 'value', 'text', (int)$configs->show_employee_cost);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_DEFAULT_LAYOUT'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_SIMPLER_LAYOUT'));
		$lists['using_layout'] = HTMLHelper::_('select.genericlist', $options, 'using_layout', ' class="form-select" ', 'value', 'text', (int)$configs->using_layout);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_USINGTAB'));
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_USINGSELECTLIST'));
        $options[] = HTMLHelper::_('select.option', 2, Text::_('OS_SHOW_ALL_SERVICES_AND_EMPLOYEES'));
		$lists['usingtab'] = HTMLHelper::_('select.genericlist', $options, 'usingtab', ' class="form-select ilarge" ', 'value', 'text', (int)$configs->usingtab);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_RADIO_THEME'));
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_SIMPLE_THEME'));
        $lists['booking_theme'] = HTMLHelper::_('select.genericlist', $options, 'booking_theme', ' class="form-select ilarge" ', 'value', 'text', (int)$configs->booking_theme);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $lists['use_qrcode'] = HTMLHelper::_('select.genericlist', $options, 'use_qrcode', ' class="form-select" ', 'value', 'text', (int)$configs->use_qrcode);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $lists['show_details_and_orders'] = HTMLHelper::_('select.genericlist', $options, 'show_details_and_orders', ' class="form-select" ', 'value', 'text', (int)$configs->show_details_and_orders);
		
		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['show_tax_in_cart'] = HTMLHelper::_('select.genericlist', $options, 'show_tax_in_cart', ' class="form-select"', 'value', 'text', (int)$configs->show_tax_in_cart);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['show_service_cost_including_tax'] = HTMLHelper::_('select.genericlist', $options, 'show_service_cost_including_tax', ' class="form-select"', 'value', 'text', (int)$configs->show_service_cost_including_tax);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $lists['booking_more_than_one'] = HTMLHelper::_('select.genericlist', $options, 'booking_more_than_one', ' class="form-select" ', 'value', 'text', (int)$configs->booking_more_than_one);

		$options = [];
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $lists['show_progress_bar'] = HTMLHelper::_('select.genericlist', $options, 'show_progress_bar', ' class="form-select" ', 'value', 'text', (int)$configs->show_progress_bar);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['allow_full_payment'] = HTMLHelper::_('select.genericlist', $options, 'allow_full_payment', ' class="form-select"', 'value', 'text',(int) $configs->allow_full_payment);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['waiting_list'] = HTMLHelper::_('select.genericlist', $options, 'waiting_list', ' class="form-select"', 'value', 'text',(int) $configs->waiting_list);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_MODAL'));
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_NEW_WINDOW'));
        $lists['waiting_window_type'] = HTMLHelper::_('select.genericlist', $options, 'waiting_window_type', ' class="form-select" ', 'value', 'text',(int) $configs->waiting_window_type);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
		$lists['remove_confirmation_step'] = HTMLHelper::_('select.genericlist', $options, 'remove_confirmation_step', ' class="form-select"', 'value', 'text',(int) $configs->remove_confirmation_step);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $lists['active_comment'] = HTMLHelper::_('select.genericlist', $options, 'active_comment', ' class="form-select"', 'value', 'text',(int) $configs->active_comment);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $lists['show_venue'] = HTMLHelper::_('select.genericlist', $options, 'show_venue', ' class="form-select"', 'value', 'text',(int) $configs->show_venue);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $lists['active_privacy'] = HTMLHelper::_('select.genericlist', $options, 'active_privacy', ' class="form-select"', 'value', 'text',(int) $configs->active_privacy);

		$options = [];
		$options[] =  HTMLHelper::_('select.option', 0, Text::_('OS_PERCENTAGE')) ;
		$options[] = HTMLHelper::_('select.option', 1 , Text::_('OS_FLAT_RATE')) ;
		$lists['deposit_type'] = HTMLHelper::_('select.genericlist', $options, 'deposit_type', ' class="form-select" ', 'value', 'text', $configs->deposit_type );

        $options = [];
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $lists['active_linked_service'] = HTMLHelper::_('select.genericlist', $options, 'active_linked_service', ' class="form-select"', 'value', 'text',(int) $configs->active_linked_service);

		$options = [];
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $lists['apply_venue'] = HTMLHelper::_('select.genericlist', $options, 'apply_venue', ' class="form-select"', 'value', 'text',(int) $configs->apply_venue);

        $options = [];
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $lists['show_avail_slots'] = HTMLHelper::_('select.genericlist', $options, 'show_avail_slots', ' class="form-select"', 'value', 'text',(int) $configs->show_avail_slots);

		$options = [];
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_CONFIGURATION_YES'));
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_CONFIGURATION_NO'));
        $lists['show_privacy_with_logged_users'] = HTMLHelper::_('select.genericlist', $options, 'show_privacy_with_logged_users', ' class="form-select"', 'value', 'text',(int) $configs->show_privacy_with_logged_users);

		$options = [];
        $options[] = HTMLHelper::_('select.option', 0, Text::_('OS_LEFT'));
        $options[] = HTMLHelper::_('select.option', 1, Text::_('OS_RIGHT'));
        $lists['calendar_position'] = HTMLHelper::_('select.genericlist', $options, 'calendar_position', ' class="form-select ilarge"', 'value', 'text',(int) $configs->calendar_position);

		$options = [];
        $options[] = HTMLHelper::_('select.option', '.', Text::_('.'));
        $options[] = HTMLHelper::_('select.option', ',', Text::_(','));
		$options[] = HTMLHelper::_('select.option', ' ', Text::_('OS_SPACE'));
        $lists['decimal_separator'] = HTMLHelper::_('select.genericlist', $options, 'decimal_separator', ' class="form-select ilarge"', 'value', 'text', $configs->decimal_separator);

		$options = [];
		$options[] =  HTMLHelper::_('select.option', 0, Text::_('OS_NO_LIMITATION')) ;
		for($i = 1; $i <= 20; $i++)
		{
			$options[] = HTMLHelper::_('select.option', $i , $i) ;
		}
		
		$lists['limit_one_timeslot'] = HTMLHelper::_('select.genericlist', $options, 'limit_one_timeslot', ' class="form-select"', 'value', 'text', $configs->limit_one_timeslot );

		
		$options = [];
        $options[] = HTMLHelper::_('select.option', ' ', Text::_('OS_SPACE'));
        $options[] = HTMLHelper::_('select.option', '.', Text::_('.'));
		$options[] = HTMLHelper::_('select.option', ',', Text::_(','));
        $lists['thousands_separator'] = HTMLHelper::_('select.genericlist', $options, 'thousands_separator', ' class="form-select ilarge"', 'value', 'text', $configs->thousands_separator);

		$fontsPath = JPATH_ROOT . '/components/com_osservicesbooking/tcpdf/fonts/';
		$options   = [];
		$options[] = HTMLHelper::_('select.option', '', Text::_('OS_SELECT_FONT'));
		$options[] = HTMLHelper::_('select.option', 'courier', Text::_('Courier'));
		$options[] = HTMLHelper::_('select.option', 'helvetica', Text::_('Helvetica'));
		$options[] = HTMLHelper::_('select.option', 'symbol', Text::_('Symbol'));
		$options[] = HTMLHelper::_('select.option', 'times', Text::_('Times New Roman'));
		$options[] = HTMLHelper::_('select.option', 'zapfdingbats', Text::_('Zapf Dingbats'));

		$additionalFonts = [
			'aealarabiya',
			'aefurat',
			'dejavusans',
			'dejavuserif',
			'freemono',
			'freesans',
			'freeserif',
			'hysmyeongjostdmedium',
			'kozgopromedium',
			'kozminproregular',
			'msungstdlight',
			'opensans',
			'cid0jp',
			'DroidSansFallback',
			'PFBeauSansProthin',
			'PFBeauSansPro',
			'roboto',
			'consolateelfb',
			'ubuntu',
			'tantular',
			'anonymouspro',
		];

		foreach ($additionalFonts as $fontName)
		{
			if (file_exists($fontsPath . $fontName . '.php'))
			{
				$options[] = HTMLHelper::_('select.option', $fontName, ucfirst($fontName));
			}
		}

		// Support True Type Font
		$trueTypeFonts = Folder::files($fontsPath, '.ttf');

		foreach ($trueTypeFonts as $trueTypeFont)
		{
			$options[] = HTMLHelper::_('select.option', $trueTypeFont, $trueTypeFont);
		}
		$lists['pdf_font'] = HTMLHelper::_('select.genericlist', $options, 'pdf_font', ' class="form-select ilarge"', 'value', 'text', empty($configs->pdf_font) ? 'times' : $configs->pdf_font);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 0, Text::_('OS_NO_INTEGRATION')) ;
		$options[] = HTMLHelper::_('select.option', 1 , Text::_('OS_JOOMLA_USER_PROFILE')) ;
		if(file_exists(JPATH_ROOT.'/components/com_jsn/jsn.php'))
		{
			$options[] = HTMLHelper::_('select.option', 2 , Text::_('OS_EASY_PROFILE')) ;
		}
		$lists['field_integration'] = HTMLHelper::_('select.genericlist', $options, 'field_integration', ' class="form-select imedium" ', 'value', 'text', $configs->field_integration );

		$options = [];
		$userProfilePluginEnabled = PluginHelper::isEnabled('user', 'profile');

		if($configs->field_integration == 1 && $userProfilePluginEnabled)
		{
			$fields = ['address1', 'address2', 'city', 'region', 'country', 'postal_code', 'phone', 'website', 'favoritebook', 'aboutme', 'dob'];
			$options[]     = HTMLHelper::_('select.option', '', Text::_('OS_SELECT_FIELD'));
			foreach ($fields as $field)
			{
				$options[] = HTMLHelper::_('select.option', $field, $field);
			}
			foreach (OSappscheduleFields::getUserFields() as $field)
			{
				$options[] = HTMLHelper::_('select.option', $field->name, $field->title);
			}
		}
		elseif($configs->field_integration == 2)
		{
			$fields = array_keys($db->getTableColumns('#__jsn_users'));
			$fields = array_diff($fields, ['id', 'params']);

			$options[]     = HTMLHelper::_('select.option', '', Text::_('OS_SELECT_FIELD'));

			foreach ($fields as $field)
			{
				$options[] = HTMLHelper::_('select.option', $field, $field);
			}
		}
		$lists['fieldMapping'] = $options;

		$options = [];
		$options[] = HTMLHelper::_('select.option', 'P', Text::_('OS_PENDING'));
		$options[] = HTMLHelper::_('select.option', 'C', Text::_('OS_CANCELLED'));
		$lists['deposit_payment_failure'] = HTMLHelper::_('select.genericlist', $options, 'deposit_payment_failure', ' class="form-select imedium"', 'value', 'text', $configs->deposit_payment_failure);

		$options = [];
		$options[] = HTMLHelper::_('select.option', 'P', Text::_('OS_PENDING'));
		$options[] = HTMLHelper::_('select.option', 'C', Text::_('OS_CANCELLED'));
		$lists['remain_payment_failure'] = HTMLHelper::_('select.genericlist', $options, 'remain_payment_failure', ' class="form-select imedium"', 'value', 'text', $configs->remain_payment_failure);

		HTML_OSappscheduleconfiguration::configuration_list($option,$configs,$lists);
	}


    /**
     * Return the configuration field checkboxes
     * @param $fieldname
     * @param $fieldvalue
     */
    public static function showCheckboxfield($name,$value,$option1='',$option2='')
	{
		if($option1 == ""){
            $option1 = Text::_('JNO');
        }
        if($option2 == ""){
            $option2 = Text::_('JYES');
        }
        HTMLHelper::_('jquery.framework');
		$value = (int) $value;
		$field = FormHelper::loadFieldType('Radio');

		$element = new SimpleXMLElement('<field />');
		$element->addAttribute('name', $name);

		if (OSBHelper::isJoomla4())
		{
			$element->addAttribute('layout', 'joomla.form.field.radio.switcher');
		}
		else
		{
			$element->addAttribute('class', 'radio btn-group btn-group-yesno');
		}

		$element->addAttribute('default', '0');

		$node = $element->addChild('option', $option1);
		$node->addAttribute('value', '0');

		$node = $element->addChild('option', $option2);
		$node->addAttribute('value', '1');

		$field->setup($element, $value);

		echo $field->input;
    }
	
	/**
	 * save service
	 *
	 * @param unknown_type $option
	 */
	static function configuration_save($option,$save)
	{
		global $mainframe,$jinput,$languages;
		jimport('joomla.filesystem.file');
		$mainframe = Factory::getApplication();
		$db = Factory::getDbo();
		
		$post = $jinput->post->getArray();
		unset($post['option']);
		unset($post['task']);		
		
		$sql = 'TRUNCATE TABLE #__app_sch_configuation';
		$db->setQuery($sql);
		$db->execute();
		foreach ($post as $key=>$value) {
			if (is_array($value)) $value = implode(',',$value);
			$configKey = $db->Quote($key);
			$configValue = $db->Quote($value);
			$sql = "INSERT INTO #__app_sch_configuation (config_key, config_value) VALUES($configKey,$configValue)";			
			$db->setQuery($sql);
			$db->execute();
		}
	 	
		$enable_cardtypes = $jinput->get('enable_cardtypes','','string');
		//if(count($payments) > 0){
			//$payments  = implode(",",$payments);
			$db->setQuery("Update #__app_sch_configuation set config_value = '$enable_cardtypes' where config_key like 'enable_cardtypes'");
			$db->execute();
		//}
		
		$enable_tax = $jinput->get('enable_tax',0,'');
		if($enable_tax == 0){
			$db->setQuery("UPDATE #__app_sch_configuation SET config_value = '' WHERE config_key LIKE 'tax_payment'");
			$db->execute();
		}

		$invoice_format = $_POST['invoice_format'];
		$db->setQuery("UPDATE #__app_sch_configuation SET config_value = '".$invoice_format."' WHERE config_key LIKE 'invoice_format'");
		$db->execute();

		$translatable = Multilanguage::isEnabled() && count($languages);
		foreach ($languages as $language)
		{
			$sef = $language->sef;
			$invoice_format = $_POST['invoice_format_'.$sef];
			$db->setQuery("UPDATE #__app_sch_configuation SET config_value = '".$invoice_format."' WHERE config_key LIKE 'invoice_format_".$sef."'");
			$db->execute();
		}

		$layoutVariables = array('header_style','calendar_normal_style','calendar_activate_style','calendar_currentdate_style','calendar_inactivate_style','progress_bar_background','timeslot_background','booked_timeslot_background','non_available_timeslots');

		foreach($layoutVariables as $layoutVariable)
		{

			$configValue = $jinput->getString($layoutVariable,'');
			if($configValue == 'custom_'.$layoutVariable)
			{
				$configValue = $jinput->getString('custom_'.$layoutVariable,'');
				$db->setQuery("UPDATE #__app_sch_configuation SET config_value = '".$configValue."' WHERE config_key LIKE '$layoutVariable'");
				$db->execute();
			}

		}

        if (isset($_POST['custom_css']))
        {
            File::write(JPATH_ROOT . '/media/com_osservicesbooking/assets/css/custom.css', trim($_POST['custom_css']));
        }
		
		$db->setQuery("Delete from #__app_sch_urls");
		$db->execute();
		
		if($save == 1){
			$mainframe->enqueueMessage(Text::_('OS_CONFIGURATION_SAVE'));
			$mainframe->redirect("index.php?option=com_osservicesbooking&task=cpanel_list");
		}else{
			$mainframe->enqueueMessage(Text::_('OS_CONFIGURATION_SAVE'),'message');
			OSappscheduleconfiguration::configuration_list($option);
		}
	}
	
	static function get_tz_options($selectedzone,$item){
	    echo '<select name="timezone'.$item.'" class="form-select">';
	    echo '<option value=""></option>';
	    echo self::timezonechoice($selectedzone);
	    echo '</select>';
	}
	
	public static function timezonechoice($selectedzone) {
	    $all = timezone_identifiers_list();
	    $i = 0;
	    foreach($all AS $zone) {
	        $zone = explode('/',$zone);
	        $zonen[$i]['continent'] = isset($zone[0]) ? $zone[0] : '';
	        $zonen[$i]['city'] = isset($zone[1]) ? $zone[1] : '';
	        $zonen[$i]['subcity'] = isset($zone[2]) ? $zone[2] : '';
	        $i++;
	    }
	
	    asort($zonen);
	    $structure = '';
	    foreach($zonen AS $zone) {
	        extract($zone);
	        if($continent == 'Africa' || $continent == 'America' || $continent == 'Antarctica' || $continent == 'Arctic' || $continent == 'Asia' || $continent == 'Atlantic' || $continent == 'Australia' || $continent == 'Europe' || $continent == 'Indian' || $continent == 'Pacific') {
	        	if(!isset($selectcontinent)) {
	          		$structure .= '<optgroup label="'.$continent.'">'; // continent
	        	} elseif($selectcontinent != $continent) {
	          		$structure .= '</optgroup><optgroup label="'.$continent.'">'; // continent
	       		}
	
		        if(isset($city) != ''){
		          if (!empty($subcity) != ''){
		            $city = $city . '/'. $subcity;
		          }
		          $structure .= "<option ".((($continent.'/'.$city)==$selectedzone)?'selected="selected "':'')." value=\"".($continent.'/'.$city)."\">".str_replace('_',' ',$city)."</option>"; //Timezone
		        } else {
		          if (!empty($subcity) != ''){
		            $city = $city . '/'. $subcity;
		          }
		          $structure .= "<option ".(($continent==$selectedzone)?'selected="selected "':'')." value=\"".$continent."\">".$continent."</option>"; //Timezone
		        }
		        $selectcontinent = $continent;
	      	}
	    }
	    $structure .= '</optgroup>';
	    return $structure;
	}
}
?>
