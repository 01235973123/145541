<?php

/*------------------------------------------------------------------------
# cpanel.html.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2024 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/
// no direct access
defined('_JEXEC') or die;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;

class HTML_OSappscheduleCpanel
{
	static function statisticArea($version)
	{
		?>
		<table width="100%" >
			<tr>
				<td width="100%" colspan="2" style="text-align:center;">
					<img src="<?php echo Uri::root()?>administrator/components/com_osservicesbooking/asset/images/osb_jed_small.png" width="100%" />
				</td>
			</tr>
			<tr>
				<td width="46%" style="text-align:left;font-size:11px;">
					<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="#0a8cbc" class="bi bi-power" viewBox="0 0 16 16">
					  <path d="M7.5 1v7h1V1h-1z"/>
					  <path d="M3 8.812a4.999 4.999 0 0 1 2.578-4.375l-.485-.874A6 6 0 1 0 11 3.616l-.501.865A5 5 0 1 1 3 8.812z"/>
					</svg>
					&nbsp;
					INSTALLED VERSION.
				</td>
				<td width="54%" style="text-align:left;font-weight:600;padding-left:10px;vertical-align:top;padding-bottom:10px;">
					<?php echo OSBHelper::getInstalledVersion();?>
					<?php
					if ($version['status'] == 2)
					{
					?>
						<div id="updatealert">
							<?php
							echo Text::_('OS_PLEASE_UPGRADE_LATEST_VERSION')." ".$version['version'];
							?>
						</div>
					<?php
					}		
					?>
				</td>
			</tr>
			<tr>
				<td width="46%" style="text-align:left;font-size:12px;">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#0a8cbc" class="bi bi-building" viewBox="0 0 16 16">
					  <path fill-rule="evenodd" d="M14.763.075A.5.5 0 0 1 15 .5v15a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5V14h-1v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V10a.5.5 0 0 1 .342-.474L6 7.64V4.5a.5.5 0 0 1 .276-.447l8-4a.5.5 0 0 1 .487.022zM6 8.694 1 10.36V15h5V8.694zM7 15h2v-1.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5V15h2V1.309l-7 3.5V15z"/>
					  <path d="M2 11h1v1H2v-1zm2 0h1v1H4v-1zm-2 2h1v1H2v-1zm2 0h1v1H4v-1zm4-4h1v1H8V9zm2 0h1v1h-1V9zm-2 2h1v1H8v-1zm2 0h1v1h-1v-1zm2-2h1v1h-1V9zm0 2h1v1h-1v-1zM8 7h1v1H8V7zm2 0h1v1h-1V7zm2 0h1v1h-1V7zM8 5h1v1H8V5zm2 0h1v1h-1V5zm2 0h1v1h-1V5zm0-2h1v1h-1V3z"/>
					</svg>
					&nbsp;
					AUTHOR.
				</td>
				<td width="54%" style="text-align:left;font-weight:600;padding-left:10px;padding-bottom:10px;">
					OSSOLUTION
				</td>
			</tr>
			<tr>
				<td width="100%" colspan="2" style="padding-bottom:10px;text-align:left">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#0a8cbc" class="bi bi-globe" viewBox="0 0 16 16">
					  <path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm7.5-6.923c-.67.204-1.335.82-1.887 1.855A7.97 7.97 0 0 0 5.145 4H7.5V1.077zM4.09 4a9.267 9.267 0 0 1 .64-1.539 6.7 6.7 0 0 1 .597-.933A7.025 7.025 0 0 0 2.255 4H4.09zm-.582 3.5c.03-.877.138-1.718.312-2.5H1.674a6.958 6.958 0 0 0-.656 2.5h2.49zM4.847 5a12.5 12.5 0 0 0-.338 2.5H7.5V5H4.847zM8.5 5v2.5h2.99a12.495 12.495 0 0 0-.337-2.5H8.5zM4.51 8.5a12.5 12.5 0 0 0 .337 2.5H7.5V8.5H4.51zm3.99 0V11h2.653c.187-.765.306-1.608.338-2.5H8.5zM5.145 12c.138.386.295.744.468 1.068.552 1.035 1.218 1.65 1.887 1.855V12H5.145zm.182 2.472a6.696 6.696 0 0 1-.597-.933A9.268 9.268 0 0 1 4.09 12H2.255a7.024 7.024 0 0 0 3.072 2.472zM3.82 11a13.652 13.652 0 0 1-.312-2.5h-2.49c.062.89.291 1.733.656 2.5H3.82zm6.853 3.472A7.024 7.024 0 0 0 13.745 12H11.91a9.27 9.27 0 0 1-.64 1.539 6.688 6.688 0 0 1-.597.933zM8.5 12v2.923c.67-.204 1.335-.82 1.887-1.855.173-.324.33-.682.468-1.068H8.5zm3.68-1h2.146c.365-.767.594-1.61.656-2.5h-2.49a13.65 13.65 0 0 1-.312 2.5zm2.802-3.5a6.959 6.959 0 0 0-.656-2.5H12.18c.174.782.282 1.623.312 2.5h2.49zM11.27 2.461c.247.464.462.98.64 1.539h1.835a7.024 7.024 0 0 0-3.072-2.472c.218.284.418.598.597.933zM10.855 4a7.966 7.966 0 0 0-.468-1.068C9.835 1.897 9.17 1.282 8.5 1.077V4h2.355z"/>
					</svg>
					&nbsp;
					<a href="http://joomdonation.com/joomla-extensions/joomla-services-appointment-booking.html" target="_blank" title="OS Services Booking official page">OSB OFFICIAL PAGE.</a>
				</td>
			</tr>
			<tr>
				<td width="100%" colspan="2" style="padding-bottom:10px;text-align:left">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#0a8cbc" class="bi bi-people-fill" viewBox="0 0 16 16">
					  <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
					  <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
					  <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
					</svg>&nbsp;
					<a href="http://joomdonation.com/forum/os-services-booking.html" target="_blank" title="OS Services Booking forum">FORUM SUPPORT.</a>
				</td>
			</tr>
			<tr>
				<td width="100%" colspan="2" style="padding-bottom:10px;text-align:left">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#0a8cbc" class="bi bi-question-circle" viewBox="0 0 16 16">
					  <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
					  <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286zm1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94z"/>
					</svg>&nbsp;
					<a href="http://joomdonation.com/support-tickets.html" target="_blank" title="OS Services Booking support ticket">SUPPORT TICKET.</a>
				</td>
			</tr>
			<tr>
				<td width="100%"  colspan="2" style="padding-bottom:10px;text-align:left">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#0a8cbc" class="bi bi-book" viewBox="0 0 16 16">
					  <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
					</svg>
					&nbsp;
					<a href="https://docs.joomdonation.com/osservicesbooking/" target="_blank" title="OS Services Booking documentation">DOCUMENTATION.</a>
				</td>
			</tr>
		</table>
		<?php
	}

	static function quickLinks($version)
	{
		if(OSBHelper::isJoomla4())
		{
			$J4 = "Joomla4";
		}
		else
		{
			$J4 = "";
		}
		?>
		<table class="adminlist">
			<tr>
				<td>
					<div id="cpanel<?php echo $J4;?>">
						<?php							
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=category_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-folder" viewBox="0 0 16 16">
  <path d="M.54 3.87.5 3a2 2 0 0 1 2-2h3.672a2 2 0 0 1 1.414.586l.828.828A2 2 0 0 0 9.828 3h3.982a2 2 0 0 1 1.992 2.181l-.637 7A2 2 0 0 1 13.174 14H2.826a2 2 0 0 1-1.991-1.819l-.637-7a2 2 0 0 1 .342-1.31zM2.19 4a1 1 0 0 0-.996 1.09l.637 7a1 1 0 0 0 .995.91h10.348a1 1 0 0 0 .995-.91l.637-7A1 1 0 0 0 13.81 4zm4.69-1.707A1 1 0 0 0 6.172 2H2.5a1 1 0 0 0-1 .981l.006.139q.323-.119.684-.12h5.396z"/>
</svg>', Text::_('OS_MANAGE_CATEGORIES'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=category_add', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-folder-plus" viewBox="0 0 16 16">
  <path d="m.5 3 .04.87a2 2 0 0 0-.342 1.311l.637 7A2 2 0 0 0 2.826 14H9v-1H2.826a1 1 0 0 1-.995-.91l-.637-7A1 1 0 0 1 2.19 4h11.62a1 1 0 0 1 .996 1.09L14.54 8h1.005l.256-2.819A2 2 0 0 0 13.81 3H9.828a2 2 0 0 1-1.414-.586l-.828-.828A2 2 0 0 0 6.172 1H2.5a2 2 0 0 0-2 2m5.672-1a1 1 0 0 1 .707.293L7.586 3H2.19q-.362.002-.683.12L1.5 2.98a1 1 0 0 1 1-.98z"/>
  <path d="M13.5 9a.5.5 0 0 1 .5.5V11h1.5a.5.5 0 1 1 0 1H14v1.5a.5.5 0 1 1-1 0V12h-1.5a.5.5 0 0 1 0-1H13V9.5a.5.5 0 0 1 .5-.5"/>
</svg>', Text::_('OS_NEW_CATEGORY'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=venue_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
  <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>
</svg>', Text::_('OS_MANAGE_VENUES'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=venue_add', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-cloud-plus-fill" viewBox="0 0 16 16">
  <path d="M8 2a5.53 5.53 0 0 0-3.594 1.342c-.766.66-1.321 1.52-1.464 2.383C1.266 6.095 0 7.555 0 9.318 0 11.366 1.708 13 3.781 13h8.906C14.502 13 16 11.57 16 9.773c0-1.636-1.242-2.969-2.834-3.194C12.923 3.999 10.69 2 8 2m.5 4v1.5H10a.5.5 0 0 1 0 1H8.5V10a.5.5 0 0 1-1 0V8.5H6a.5.5 0 0 1 0-1h1.5V6a.5.5 0 0 1 1 0"/>
</svg>', Text::_('OS_NEW_VENUE'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=service_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-database-fill" viewBox="0 0 16 16">
  <path d="M3.904 1.777C4.978 1.289 6.427 1 8 1s3.022.289 4.096.777C13.125 2.245 14 2.993 14 4s-.875 1.755-1.904 2.223C11.022 6.711 9.573 7 8 7s-3.022-.289-4.096-.777C2.875 5.755 2 5.007 2 4s.875-1.755 1.904-2.223"/>
  <path d="M2 6.161V7c0 1.007.875 1.755 1.904 2.223C4.978 9.71 6.427 10 8 10s3.022-.289 4.096-.777C13.125 8.755 14 8.007 14 7v-.839c-.457.432-1.004.751-1.49.972C11.278 7.693 9.682 8 8 8s-3.278-.307-4.51-.867c-.486-.22-1.033-.54-1.49-.972"/>
  <path d="M2 9.161V10c0 1.007.875 1.755 1.904 2.223C4.978 12.711 6.427 13 8 13s3.022-.289 4.096-.777C13.125 11.755 14 11.007 14 10v-.839c-.457.432-1.004.751-1.49.972-1.232.56-2.828.867-4.51.867s-3.278-.307-4.51-.867c-.486-.22-1.033-.54-1.49-.972"/>
  <path d="M2 12.161V13c0 1.007.875 1.755 1.904 2.223C4.978 15.711 6.427 16 8 16s3.022-.289 4.096-.777C13.125 14.755 14 14.007 14 13v-.839c-.457.432-1.004.751-1.49.972-1.232.56-2.828.867-4.51.867s-3.278-.307-4.51-.867c-.486-.22-1.033-.54-1.49-.972"/>
</svg>', Text::_('OS_MANAGE_SERVICES'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=service_add', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-database-fill-add" viewBox="0 0 16 16">
  <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0M8 1c-1.573 0-3.022.289-4.096.777C2.875 2.245 2 2.993 2 4s.875 1.755 1.904 2.223C4.978 6.711 6.427 7 8 7s3.022-.289 4.096-.777C13.125 5.755 14 5.007 14 4s-.875-1.755-1.904-2.223C11.022 1.289 9.573 1 8 1"/>
  <path d="M2 7v-.839c.457.432 1.004.751 1.49.972C4.722 7.693 6.318 8 8 8s3.278-.307 4.51-.867c.486-.22 1.033-.54 1.49-.972V7c0 .424-.155.802-.411 1.133a4.51 4.51 0 0 0-4.815 1.843A12 12 0 0 1 8 10c-1.573 0-3.022-.289-4.096-.777C2.875 8.755 2 8.007 2 7m6.257 3.998L8 11c-1.682 0-3.278-.307-4.51-.867-.486-.22-1.033-.54-1.49-.972V10c0 1.007.875 1.755 1.904 2.223C4.978 12.711 6.427 13 8 13h.027a4.55 4.55 0 0 1 .23-2.002m-.002 3L8 14c-1.682 0-3.278-.307-4.51-.867-.486-.22-1.033-.54-1.49-.972V13c0 1.007.875 1.755 1.904 2.223C4.978 15.711 6.427 16 8 16c.536 0 1.058-.034 1.555-.097a4.5 4.5 0 0 1-1.3-1.905"/>
</svg>', Text::_('OS_NEW_SERVICE'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=employee_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
  <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
</svg>', Text::_('OS_EMPLOYEE_MANAGE'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=employee_add', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
  <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
  <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5"/>
</svg>', Text::_('OS_NEW_EMPLOYEE'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=orders_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-cart-fill" viewBox="0 0 16 16">
  <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
</svg>', Text::_('OS_MANAGE_ORDERS'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=plugin_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-credit-card-fill" viewBox="0 0 16 16">
  <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v1H0zm0 3v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7zm3 2h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-1a1 1 0 0 1 1-1"/>
</svg>', Text::_('OS_MANAGE_PAYMENT_PLUGINS'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=coupon_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-tags-fill" viewBox="0 0 16 16">
  <path d="M2 2a1 1 0 0 1 1-1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 2 6.586zm3.5 4a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3"/>
  <path d="M1.293 7.793A1 1 0 0 1 1 7.086V2a1 1 0 0 0-1 1v4.586a1 1 0 0 0 .293.707l7 7a1 1 0 0 0 1.414 0l.043-.043z"/>
</svg>', Text::_('OS_MANAGE_COUPONS'));
						//OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=coupon_add', 'icon-48-add-coupon.png', Text::_('OS_ADD_COUPON'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=balance_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-wallet2" viewBox="0 0 16 16">
  <path d="M12.136.326A1.5 1.5 0 0 1 14 1.78V3h.5A1.5 1.5 0 0 1 16 4.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 13.5v-9a1.5 1.5 0 0 1 1.432-1.499zM5.562 3H13V1.78a.5.5 0 0 0-.621-.484zM1.5 4a.5.5 0 0 0-.5.5v9a.5.5 0 0 0 .5.5h13a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5z"/>
</svg>', Text::_('OS_USER_BALANCE'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=worktime_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-clock-fill" viewBox="0 0 16 16">
  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
</svg>', Text::_('OS_WORKING_TIME'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=worktimecustom_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-alarm-fill" viewBox="0 0 16 16">
  <path d="M6 .5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1H9v1.07a7.001 7.001 0 0 1 3.274 12.474l.601.602a.5.5 0 0 1-.707.708l-.746-.746A6.97 6.97 0 0 1 8 16a6.97 6.97 0 0 1-3.422-.892l-.746.746a.5.5 0 0 1-.707-.708l.602-.602A7.001 7.001 0 0 1 7 2.07V1h-.5A.5.5 0 0 1 6 .5m2.5 5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.515l1.5-2.5A.5.5 0 0 0 8.5 9zM.86 5.387A2.5 2.5 0 1 1 4.387 1.86 8.04 8.04 0 0 0 .86 5.387M11.613 1.86a2.5 2.5 0 1 1 3.527 3.527 8.04 8.04 0 0 0-3.527-3.527"/>
</svg>', Text::_('OS_WORKTIME'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=fields_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-card-checklist" viewBox="0 0 16 16">
  <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2z"/>
  <path d="M7 5.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m-1.496-.854a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0l-.5-.5a.5.5 0 1 1 .708-.708l.146.147 1.146-1.147a.5.5 0 0 1 .708 0M7 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m-1.496-.854a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0l-.5-.5a.5.5 0 0 1 .708-.708l.146.147 1.146-1.147a.5.5 0 0 1 .708 0"/>
</svg>', Text::_('OS_CUSTOM_FIELD'));
						//OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=fields_add', 'icon-48-levels-add.png', Text::_('OS_ADD_CUSTOM_FIELD'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=translation_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-translate" viewBox="0 0 16 16">
  <path d="M4.545 6.714 4.11 8H3l1.862-5h1.284L8 8H6.833l-.435-1.286zm1.634-.736L5.5 3.956h-.049l-.679 2.022z"/>
  <path d="M0 2a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v3h3a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-3H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h7a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zm7.138 9.995q.289.451.63.846c-.748.575-1.673 1.001-2.768 1.292.178.217.451.635.555.867 1.125-.359 2.08-.844 2.886-1.494.777.665 1.739 1.165 2.93 1.472.133-.254.414-.673.629-.89-1.125-.253-2.057-.694-2.82-1.284.681-.747 1.222-1.651 1.621-2.757H14V8h-3v1.047h.765c-.318.844-.74 1.546-1.272 2.13a6 6 0 0 1-.415-.492 2 2 0 0 1-.94.31"/>
</svg>', Text::_('OS_TRANSLATION'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=emails_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-envelope-at-fill" viewBox="0 0 16 16">
  <path d="M2 2A2 2 0 0 0 .05 3.555L8 8.414l7.95-4.859A2 2 0 0 0 14 2zm-2 9.8V4.698l5.803 3.546zm6.761-2.97-6.57 4.026A2 2 0 0 0 2 14h6.256A4.5 4.5 0 0 1 8 12.5a4.49 4.49 0 0 1 1.606-3.446l-.367-.225L8 9.586zM16 9.671V4.697l-5.803 3.546.338.208A4.5 4.5 0 0 1 12.5 8c1.414 0 2.675.652 3.5 1.671"/>
  <path d="M15.834 12.244c0 1.168-.577 2.025-1.587 2.025-.503 0-1.002-.228-1.12-.648h-.043c-.118.416-.543.643-1.015.643-.77 0-1.259-.542-1.259-1.434v-.529c0-.844.481-1.4 1.26-1.4.585 0 .87.333.953.63h.03v-.568h.905v2.19c0 .272.18.42.411.42.315 0 .639-.415.639-1.39v-.118c0-1.277-.95-2.326-2.484-2.326h-.04c-1.582 0-2.64 1.067-2.64 2.724v.157c0 1.867 1.237 2.654 2.57 2.654h.045c.507 0 .935-.07 1.18-.18v.731c-.219.1-.643.175-1.237.175h-.044C10.438 16 9 14.82 9 12.646v-.214C9 10.36 10.421 9 12.485 9h.035c2.12 0 3.314 1.43 3.314 3.034zm-4.04.21v.227c0 .586.227.8.581.8.31 0 .564-.17.564-.743v-.367c0-.516-.275-.708-.572-.708-.346 0-.573.245-.573.791"/>
</svg>', Text::_('OS_EMAIL_TEMPLATES'));
						OSappscheduleCpanel::quickiconButton('index.php?option=com_osservicesbooking&amp;task=configuration_list', '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-gear-wide" viewBox="0 0 16 16">
  <path d="M8.932.727c-.243-.97-1.62-.97-1.864 0l-.071.286a.96.96 0 0 1-1.622.434l-.205-.211c-.695-.719-1.888-.03-1.613.931l.08.284a.96.96 0 0 1-1.186 1.187l-.284-.081c-.96-.275-1.65.918-.931 1.613l.211.205a.96.96 0 0 1-.434 1.622l-.286.071c-.97.243-.97 1.62 0 1.864l.286.071a.96.96 0 0 1 .434 1.622l-.211.205c-.719.695-.03 1.888.931 1.613l.284-.08a.96.96 0 0 1 1.187 1.187l-.081.283c-.275.96.918 1.65 1.613.931l.205-.211a.96.96 0 0 1 1.622.434l.071.286c.243.97 1.62.97 1.864 0l.071-.286a.96.96 0 0 1 1.622-.434l.205.211c.695.719 1.888.03 1.613-.931l-.08-.284a.96.96 0 0 1 1.187-1.187l.283.081c.96.275 1.65-.918.931-1.613l-.211-.205a.96.96 0 0 1 .434-1.622l.286-.071c.97-.243.97-1.62 0-1.864l-.286-.071a.96.96 0 0 1-.434-1.622l.211-.205c.719-.695.03-1.888-.931-1.613l-.284.08a.96.96 0 0 1-1.187-1.186l.081-.284c.275-.96-.918-1.65-1.613-.931l-.205.211a.96.96 0 0 1-1.622-.434zM8 12.997a4.998 4.998 0 1 1 0-9.995 4.998 4.998 0 0 1 0 9.996z"/>
</svg>', Text::_('OS_CONFIGURATION_CONFIGURATION'));
						//OSappscheduleCpanel::quickiconButton('', 'updated_failure.png', Text::_('OS_CHECKING_VERSION'));

						$link = 'index.php?option=com_osservicesbooking';
						switch ($version['status'])
						{
							case 0:
								$icon = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="red" class="bi bi-exclamation-circle-fill" viewBox="0 0 16 16">
  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4m.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2"/>
</svg>';
								$text = Text::_('OS_UPDATE_CHECKING_ERROR');
								break;
							case 1:
								$icon = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="green" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
</svg>';
								$text = $version['message'];
								break;
							case 2:
								$icon = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="red" class="bi bi-exclamation-circle-fill" viewBox="0 0 16 16">
  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4m.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2"/>
</svg>';
								$text = $version['message'];
								$link = 'index.php?option=com_installer&view=update';
								break;
							default:
								$icon = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="red" class="bi bi-exclamation-circle-fill" viewBox="0 0 16 16">
  <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4m.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2"/>
</svg>';
								$text = Text::_('OS_UPDATE_CHECKING');
								break;
						}

						OSappscheduleCpanel::quickiconButton($link, $icon, $text);
						?>
						
					</div>
				</td>
			</tr>
		</table>
		<?php
	}
	static function showControlpanel($lists)
	{
		global $mainframe,$configClass,$jinput, $mapClass;
		//JHtml::_('formbehavior.chosen', 'select');
		ToolBarHelper::title(Text::_('OS_DASHBOARD'), 'home');
		ToolbarHelper::preferences('com_osservicesbooking');
		$document = Factory::getDocument();
		$version = $lists['version'];
		if(OSBHelper::isJoomla4())
		{
			$span1 = $mapClass['span4'];
			$span2 = $mapClass['span8'];
			$span3 = '';
		}
		else
		{
			$span1 = $mapClass['span3'];
			$span2 = $mapClass['span5'];
			$span3 = $mapClass['span4'];
		}
		?>
		<div class="<?php echo $mapClass['row-fluid'];?>">
			<div class="<?php echo $span1;?> cpanelarea"  style="">
				<?php
				self::statisticArea($version);
				?>
			</div>
			<div class="<?php echo $span2;?>">
				<?php
				self::quickLinks($version);
				?>
			</div>
			<?php
		if(OSBHelper::isJoomla4())
		{
			?>
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span12'];?>" style="text-align:center;margin:10px 0px;">
					<h3>	
						<?php echo Text::_('OS_GENERAL_STATITICS');?>
					</h3>
				</div>
			</div>
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span6'];?>">
			<?php
		}
		else
		{
			?>
			<div class="<?php echo $span3;?>">
			<?php

		}
			?>
				<table class="table dashboard-table" style="width:100%;">
					<tbody>
					<tr>
						<td class="dashboard-table-header" style="width:100%;">
							<?php echo Text::_('OS_MONTHLY_REPORT'); ?>
						</td>
					</tr>
					<tr>
						<td style="width:100%;">
							 <?php
							 OSBHelper::loadChartJS();
							 ?>
							 <canvas id="myChart" style="width:100%; height:400px;"></canvas>
						     <script type="text/javascript">
								jQuery(document).ready(function () {
									showGraph(0);
								});

								function showGraph(range_option)
								{
									{
										jQuery.post("<?php echo Uri::root().'administrator/index.php?option=com_osservicesbooking&task=cpanel_revenue&tmpl=component&format=json'; ?>&range_option=" + range_option,
										function (data)
										{
											data = JSON.parse(data);
											var name = [];
											var orders = [];
											var income = [];
											console.log(data);


											for (var i in data) {
												name.push(data[i].month);
												orders.push(data[i].orders);
												income.push(data[i].income);
											}

											var chartdata = {
												labels: name,
												datasets: [
													{
														label: '<?php echo Text::_("OS_NUMBER_ORDERS");?>',
														borderColor: '#46d5f1',
														data: orders,
														fill: false
													},
													{
														label: '<?php echo Text::_("OS_TOTAL_INCOME");?>',
														borderColor: '#f3350d',
														data: income,
														fill: false
													}
												]
											};

											var graphTarget = jQuery("#myChart");

											var barGraph = new Chart(graphTarget, {
												type: 'line',
												data: chartdata
											});
										});
									}
								}
							 </script>
							 <strong>
								<?php echo Text::_('OS_INITIAL_RANGE');?>: <?php echo $lists['initial_range'];?>
							 </strong>
							</td>
						</tr>
					</tbody>
				</table>
			<?php
			if(OSBHelper::isJoomla4())
			{
				?>
				</div>
				<div class="<?php echo $mapClass['span6'];?>">
				<?php
			}
			?>
					<div class="<?php echo $mapClass['row-fluid'];?>">
						<div class="<?php echo $mapClass['span12'];?>">
							<div class="tabs clearfix">
								<?php echo HTMLHelper::_('bootstrap.startTabSet', 'dashboardTab', array('active' => 'generalstatitics')); ?>
									<?php echo HTMLHelper::_('bootstrap.addTab', 'dashboardTab', 'generalstatitics', Text::_('OS_GENERAL_STATITICS')); ?>
										<div class="tab-pane active" style="text-align:left;">
											<table width="100%"	class="table table-striped">
												<thead>
													<tr>
														<th style="text-align:left;">
															<?php echo Text::_('OS_TIME');?>
														</th>
														<th style="text-align:left;">
															<?php echo Text::_('OS_ORDER_INCOME');?>
														</th>
													</tr>
												</thead>
												<tbody>
													<tr class="row0">
														<td align="left">
															<?php
															echo Text::_("OS_TODAY");
															?>
														</td>
														<td align="left">
															<?php
															echo $configClass['currency_symbol'];
															echo " ";
															echo $lists['today'];
															?>
														</td>
													</tr>
													<tr class="row1">
														<td align="left">
															<?php
															echo Text::_("OS_YESTERDAY");
															?>
														</td>
														<td align="left">
															<?php
															echo $configClass['currency_symbol'];
															echo " ";
															echo $lists['yesterday'];
															?>
														</td>
													</tr>
													<tr class="row0">
														<td align="left">
															<?php
															echo Text::_("OS_CURRENT_MONTH");
															?>
														</td>
														<td align="left">
															<?php
															echo $configClass['currency_symbol'];
															echo " ";
															echo $lists['current_month'];
															?>
														</td>
													</tr>
													<tr class="row1">
														<td align="left">
															<?php
															echo Text::_("OS_LAST_MONTH");
															?>
														</td>
														<td align="left">
															<?php
															echo $configClass['currency_symbol'];
															echo " ";
															echo $lists['last_month'];
															?>
														</td>
													</tr>
													<tr class="row0">
														<td align="left">
															<?php
															echo Text::_("OS_CURRENT_YEAR");
															?>
														</td>
														<td align="left">
															<?php
															echo $configClass['currency_symbol'];
															echo " ";
															echo $lists['current_year'];
															?>
														</td>
													</tr>
													<tr class="row1">
														<td align="left">
															<?php
															echo Text::_("OS_LAST_YEAR");
															?>
														</td>
														<td align="left">
															<?php
															echo $configClass['currency_symbol'];
															echo " ";
															echo $lists['last_year'];
															?>
														</td>
													</tr>
												</tbody>
											</table>
										</div>
									<?php echo HTMLHelper::_('bootstrap.endTab') ?>
									<?php echo HTMLHelper::_('bootstrap.addTab', 'dashboardTab', 'report', Text::_('OS_GENERAL_REPORT')); ?>

										<div class="tab-pane" style="text-align:left;">
											<form class="form-horizontal" action="index.php?option=com_osservicesbooking&task=orders_exportreport" method="POST" target="_blank" id="reportForm" name="reportForm">
												<div class="control-group" style="text-align:center;padding:20px;"> 
													<label>
														<?php echo Text::_('OS_PLEASE_SELECT_FILTER_PARAMETERS_TO_EXPORT_REPORT');?>
													</label>
												</div>
												<div class="control-group">
													<label class="control-label" style="width:135px;"><?php echo Text::_('OS_DATE_FROM')?>: </label>
													<div class="controls">
														<?php 
														echo HTMLHelper::_('calendar','','date_from','date_from','%Y-%m-%d',array('class' => 'input-small'));
														?>
													</div>
												</div>
												<div class="control-group">
													<label class="control-label" style="width:135px;"><?php echo Text::_('OS_DATE_TO')?>: </label>
													<div class="controls">
														<?php 
														echo HTMLHelper::_('calendar','','date_to','date-to','%Y-%m-%d',array('class' => 'input-small'));
														?>
													</div>
												</div>
												<div class="control-group">
													<label class="control-label" style="width:135px;"><?php echo Text::_('OS_SERVICE')?>: </label>
													<div class="controls">
														<?php 
														echo $lists['services'];
														?>
													</div>
												</div>
												<div class="control-group">
													<label class="control-label" style="width:135px;"><?php echo Text::_('OS_EMPLOYEE')?>: </label>
													<div class="controls">
														<?php 
														echo $lists['employee'];
														?>
													</div>
												</div>
												<div class="control-group">
													<label class="control-label" style="width:135px;"><?php echo Text::_('OS_STATUS')?>: </label>
													<div class="controls">
														<?php 
														echo $lists['order_status'];
														?>
													</div>
												</div>
												<div class="control-group" style="text-align:center;padding:20px;">
													<input type="button" class="btn btn-info" value="<?php echo Text::_('OS_EXPORT_REPORT');?>" onClick="javascript:exportReport();"/>
													<input type="button" class="btn btn-danger" value="<?php echo Text::_('OS_EXPORT_CSV');?>" onClick="javascript:exportReportCSV();" />
												</div>
												<input type="hidden" name="option" value="com_osservicesbooking" />
												<input type="hidden" name="task" value="orders_exportreport" />
												<input type="hidden" name="tmpl" value="component" />
											</form>
										</div>
									<?php echo HTMLHelper::_('bootstrap.endTab') ?>
									<?php echo HTMLHelper::_('bootstrap.addTab', 'dashboardTab', 'optimize', Text::_('OS_OPTIMIZE_DATABASE')); ?>
										<div class="tab-pane" style="text-align:left;">
											<div class="<?php echo $mapClass['row-fluid'];?>">
												<div class="<?php echo $mapClass['span12'];?>" style="text-align:center;padding:20px;">
													<?php echo Text::_('OS_OPTIMIZE_DATABASE_EXPLAIN');?>
													<div class="clearfix"></div>
													<input type="button" class="btn btn-warning" value="<?php echo Text::_('OS_OPTIMIZE_DATABASE');?>" onclick="javascript:optimizedatabase();"/>
												</div>
											</div>
										</div> <!-- end tab -->
									<?php echo HTMLHelper::_('bootstrap.endTab') ?>
					    		<!--</div> -->
								<?php echo HTMLHelper::_('bootstrap.endTabSet'); ?>
					    	</div>
						</div>
					</div>
				</div>
			</div>
		<input type="hidden" name="live_site" id="live_site" value="<?php echo Uri::root();?>" />
		<script type="text/javascript">
		function exportReportCSV()
		{
			document.reportForm.task.value = "orders_csvexportreport";
			document.reportForm.submit();
		}
		function exportReport()
		{
			document.reportForm.task.value = "orders_exportreport";
			document.reportForm.submit();
		}
		function optimizedatabase(){
			var answer = confirm("<?php echo Text::_('OS_ARE_YOU_SURE_YOU_WANT_TO_OPTIMIZE_OSB_DATABASE')?>");
			if(answer == 1){
				location.href = "index.php?option=com_osservicesbooking&task=cpanel_optimizedatabase";
			}
		}
		</script>
		<?php
	}

}

?>
