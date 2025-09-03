<?php

/*------------------------------------------------------------------------
# employee.html.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2025 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/
// no direct access
defined('_JEXEC') or die;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;
use Joomla\CMS\Editor\Editor;
use Joomla\CMS\Version;
use Joomla\CMS\Uri\Uri;

class HTML_OSappscheduleEmployee{
	/**
	 * Extra field list HTML
	 *
	 * @param unknown_type $option
	 * @param unknown_type $rows
	 * @param unknown_type $pageNav
	 * @param unknown_type $lists
	 */
	static function employee_list($option,$rows,$pageNav,$lists)
	{
		global $mainframe,$_jversion,$mapClass;
		$rowFluidClass = $mapClass['row-fluid'];
		$span12Class   = $mapClass['span12'];
		$span10Class   = $mapClass['span10'];
		$span2Class	   = $mapClass['span2'];

		HTMLHelper::_('behavior.multiselect');
		ToolBarHelper::title(Text::_('OS_EMPLOYEE_MANAGE'),'user');
		ToolBarHelper::addNew('employee_add');
		if(count($rows) > 0){
			ToolBarHelper::editList('employee_edit');
			ToolBarHelper::deleteList(Text::_('OS_ARE_YOU_SURE_TO_REMOVE_ITEMS'),'employee_remove');
			ToolBarHelper::custom('employee_duplicate','copy.png','copy.png',Text::_('OS_DUPLICATE_EMPLOYEE'));
			ToolBarHelper::publish('employee_publish', 'JTOOLBAR_PUBLISH', true);
			ToolBarHelper::unpublish('employee_unpublish', 'JTOOLBAR_UNPUBLISH', true);
		}
		ToolbarHelper::custom('cpanel_list','featured.png', 'featured_f2.png',Text::_('OS_DASHBOARD'),false);
		
		$ordering = ($lists['order'] == 'a.ordering');
		
		$listOrder	= $lists['order'];
		$listDirn	= $lists['order_Dir'];
		$saveOrder	= $listOrder == 'a.ordering';

		if ($saveOrder)
		{
			$saveOrderingUrl = 'index.php?option=com_osservicesbooking&task=employee_saveorderAjax';
			HTMLHelper::_('draggablelist.draggable');
		}
		
		if(OSBHelper::isJoomla4())
		{
			Factory::getApplication()->getDocument()->getWebAssetManager()
					->useScript('table.columns')
					->useScript('multiselect');
			$extraClass = "osb-joomla4";
		}

		// Get dashboard statistics
		$dashboardStats = OSappscheduleEmployee::getEmployeeDashboardStats();
		
		// Get employee performance data
		$employeePerformance = OSappscheduleEmployee::getEmployeePerformanceData();
		
		// Get service details for tooltips
		$serviceDetails = OSappscheduleEmployee::getServiceDetails();
	?>
		
		<style>
		
		</style>

		<div class="<?php echo $rowFluidClass." ".$extraClass; ?>">
			<div class="<?php echo $mapClass['span12']; ?>">
				
				<!-- Dashboard Cards -->
				<div class="employee-dashboard-cards">
					<div class="eid-dashboard-card">
						<h3 class="eid-text-primary"><?php echo $dashboardStats['total_employees']; ?></h3>
						<small><?php echo Text::_('OS_TOTAL_EMPLOYEES'); ?></small>
					</div>
					<div class="eid-dashboard-card">
						<h3 class="eid-text-success"><?php echo $dashboardStats['active_employees']; ?></h3>
						<small><?php echo Text::_('OS_ACTIVE_EMPLOYEES'); ?></small>
					</div>
					<div class="eid-dashboard-card">
						<h3 class="eid-text-warning"><?php echo $dashboardStats['total_bookings']; ?></h3>
						<small><?php echo Text::_('OS_TOTAL_BOOKINGS'); ?></small>
					</div>
					<div class="eid-dashboard-card">
						<h3 class="eid-text-info"><?php echo OSBHelper::showMoney($dashboardStats['total_revenue'], 1); ?></h3>
						<small><?php echo Text::_('OS_TOTAL_REVENUE'); ?></small>
					</div>
				</div>
				
				<form method="POST" action="index.php?option=<?php echo $option; ?>&task=employee_list" name="adminForm" id="adminForm">
					<div class="<?php echo $rowFluidClass; ?>">
						<div class="<?php echo $mapClass['span6']; ?>">
							<div class="btn-wrapper btn-group">
								<div class="input-group input-append">
									<input type="text" placeholder="<?php echo Text::_('OS_SEARCH');?>"	class="<?php echo $mapClass['input-medium']; ?> search-query form-control ilarge" name="keyword" value="<?php echo $lists['keyword']; ?>" />
									<button class="btn btn-primary hasTooltip" title="" type="submit" data-original-title="<?php echo Text::_('OS_SEARCH');?>">
										<i class="icon-search"></i>
									</button>
									<button class="btn btn-warning" onclick="this.form.keyword.value='';this.form.filter_state.value='';this.form.submit();"><?php echo Text::_('OS_RESET');?></button>
								</div>
							</div>
						</div>
						<div class="<?php echo $mapClass['span6']; ?>" style="text-align:right;">
							<div class="btn-wrapper btn-group">
								<div class="input-group input-append">
									<?php echo $lists['filter_service'];?>
									<?php echo $lists['filter_state'];?>
								</div>
							</div>
						</div>
					</div>
					<table class="adminlist table table-striped" width="100%" id="employeeList">
						<thead>
							<tr>
								<th width="3%" class="nowrap center hidden-phone">
									<?php echo HTMLHelper::_('searchtools.sort', '', 'ordering', @$lists['order_Dir'], @$lists['order'], null, 'asc', 'JGRID_HEADING_ORDERING', 'icon-menu-2'); ?>
								</th>
								<th width="2%">
									<input type="checkbox" name="checkall-toggle" value="" title="<?php echo Text::_('JGLOBAL_CHECK_ALL'); ?>" onclick="Joomla.checkAll(this)" />
								</th>
								<th width="5%"><?php echo Text::_('OS_PHOTO'); ?></th>
								<th width="12%">
									<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_EMPLOYEE_NAME'), 'a.employee_name', @$lists['order_Dir'], @$lists['order'] ,'employee_list'); ?>
								</th>
								<th width="12%"><?php echo Text::_('OS_SERVICES'); ?></th>
								<th width="10%">
									<?php echo Text::_('OS_CONTACT_INFO'); ?>
								</th>
								<th width="15%" style="text-align:center;">
									<?php echo Text::_('OS_PERFORMANCE'); ?>
								</th>
								<th width="5%" style="text-align:center;">
									<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_ACCESS'), 'access', @$lists['order_Dir'], @$lists['order'] ,'employee_list'); ?>
								</th>
								<th width="6%" style="text-align:center;">
									<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_PUBLISHED'), 'a.published', @$lists['order_Dir'], @$lists['order'] ,'employee_list'); ?>
								</th>
								<th width="8%"  style="text-align:center;">
									<?php echo Text::_('OS_ACTIONS'); ?>
								</th>
								<th width="3%" style="text-align:center;">
									<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_ID'), 'a.id', @$lists['order_Dir'], @$lists['order'] ,'employee_list'); ?>
								</th>
							</tr>
						</thead>
						<tfoot>
							<tr>
								<td width="100%" colspan="12" style="text-align:center;">
									<?php echo $pageNav->getListFooter(); ?>
								</td>
							</tr>
						</tfoot>
						<tbody <?php if ($saveOrder) :?> class="js-draggable" data-url="<?php echo $saveOrderingUrl; ?>" data-direction="<?php echo strtolower($lists['order_Dir']); ?>" <?php endif; ?>>
						<?php
						$k = 0;
						$canChange = true;
						for ($i=0, $n=count($rows); $i < $n; $i++) 
						{
							$row = $rows[$i];
							$checked = HTMLHelper::_('grid.id', $i, $row->id);
							$link 		= Route::_( 'index.php?option='.$option.'&task=employee_edit&cid[]='. $row->id );
							$published 	= HTMLHelper::_('jgrid.published', $row->published, $i, 'employee_');
							
							// Get performance data for this employee
							$performance = isset($employeePerformance[$row->id]) ? $employeePerformance[$row->id] : array('bookings' => 0, 'revenue' => 0);
							
							// Process services display
							$services = explode('||', $row->service_name);
							$serviceIds = explode(',', $row->service_ids);
							$servicesDisplay = OSappscheduleEmployee::formatServicesDisplay($services, $serviceIds, $serviceDetails);
							?>
							<tr class="<?php echo "row$k"; ?>" sortable-group-id="0" item-id="<?php echo $row->id ?>" parents="<?php echo $parentsStr ?>" level="0">
								<td class="order nowrap center hidden-phone" style="text-align:center;">
									<?php
									$iconClass = '';
									if (!$canChange)
									{
										$iconClass = ' inactive';
									}
									elseif (!$saveOrder)
									{
										$iconClass = ' inactive tip-top hasTooltip" title="' . HTMLHelper::tooltipText('JORDERINGDISABLED');
									}
									?>
									<span class="sortable-handler<?php echo $iconClass ?>">
										<span class="icon-menu"></span>
									</span>
									<?php if ($canChange && $saveOrder) : ?>
										<input type="text" style="display:none;" name="order[]" value="<?php echo $row->ordering; ?>" />
									<?php endif; ?>
								</td>
								<td align="center"><?php echo $checked; ?></td>
								<td align="center">
									<?php
									if (!empty($row->employee_photo) && file_exists(JPATH_ROOT . '/images/osservicesbooking/employee/' . $row->employee_photo)) {
										echo '<img src="' . Uri::root() . 'images/osservicesbooking/employee/'. $row->employee_photo . '" alt="' . htmlspecialchars($row->employee_name) . '" style="width:48px;border-radius:5px;" />';
									}
									?>
								</td>
								<td align="left">
									<a href="<?php echo $link; ?>"><?php echo $row->employee_name; ?></a>
									
									<?php
									if($row->user_id > 0){
										$user = Factory::getUser($row->user_id);
										?>
										<br />
										<div class="small break-word">
											<?php
											echo Text::_('OS_USER').": ".$user->username;
											?>
										</div>
										<?php
									}
									?>
								</td>
								
								<td align="left" style="font-size:13px;">
									<?php echo $servicesDisplay; ?>
								</td>
								<td align="left" style="padding-right: 10px;">
									<div class="contact-info">
										<?php if(!empty($row->employee_email)): ?>
											<a href="mailto:<?php echo $row->employee_email; ?>" class="contact-email">
												<?php echo $row->employee_email; ?>
											</a>
										<?php endif; ?>
										<?php if(!empty($row->employee_phone)): ?>
											<span class="contact-phone">
												<i class="icon-phone" style="margin-right: 3px;"></i>
												<?php echo $row->employee_phone; ?>
											</span>
										<?php endif; ?>
										<?php if(empty($row->employee_email) && empty($row->employee_phone)): ?>
											<span style="color: #999;">N/A</span>
										<?php endif; ?>
									</div>
								</td>
								<td align="center" style="text-align:center;">
									<div class="employee-performance-stats">
										<div class="employee-stat-item">
											<span class="employee-stat-label"><?php echo Text::_('OS_BOOKINGS'); ?>:</span>
											<span class="employee-stat-value"><?php echo $performance['bookings']; ?></span>
										</div>
										<div class="employee-stat-item">
											<span class="employee-stat-label"><?php echo Text::_('OS_REVENUE'); ?>:</span>
											<span class="employee-stat-value employee-revenue-value"><?php echo OSBHelper::showMoney($performance['revenue'], 1); ?></span>
										</div>
									</div>
								</td>
								<td align="center" style="text-align:center;">
									<?php echo OSBHelper::returnAccessLevel($row->access); ?>
								</td>
								<td align="center" style="text-align:center;"><?php echo $published?></td>
								<td align="center" style="text-align:center;">
									<div class="employee-action-links">
										<a href="index.php?option=com_osservicesbooking&task=employee_availability&eid=<?php echo $row->id?>" 
										title="<?php echo Text::_('OS_MANAGE_AVAILABILITY_CALENDAR')?>" class="employee-action-link">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar3" viewBox="0 0 16 16">
											<path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zM1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857V3.857z"/>
											<path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
											</svg>
										</a>
										<a href="index.php?option=com_osservicesbooking&task=orders_list&filter_employee=<?php echo $row->id; ?>" 
										title="<?php echo Text::_('OS_VIEW_BOOKINGS')?>" class="employee-action-link" target="_blank">
											<?php echo Text::_('OS_BOOKINGS'); ?>
										</a>
									</div>
								</td>
								<td align="center" style="text-align:center;"><?php echo $row->id; ?></td>
							</tr>
						<?php
							$k = 1 - $k;	
						}
						?>
						</tbody>
					</table>
					<input type="hidden" name="option" value="<?php echo $option; ?>" />
					<input type="hidden" name="task" value="employee_list" />
					<input type="hidden" name="boxchecked" value="0" />
					<input type="hidden" name="filter_order" value="<?php echo $lists['order'];?>" />
					<input type="hidden" name="filter_order_Dir" value="<?php echo $lists['order_Dir'];?>" />
					<input type="hidden" name="filter_full_ordering" id="filter_full_ordering" value="" />
				</form>
			</div>
		</div>
		<?php
	}

	
	
	/**
	 * Agent field
	 *
	 * @param unknown_type $option
	 * @param unknown_type $row
	 * @param unknown_type $lists
	 */
	static function employee_modify($option,$row,$lists,$rests,$services,$busy)
    {
		global $mainframe,$configClass,$jinput,$mapClass;
		$editor				= Editor::getInstance(Factory::getApplication()->get('editor'));
		$controlGroupClass  = $mapClass['control-group'];
		$controlLabelClass  = $mapClass['control-label'];
		$controlsClass		= $mapClass['controls'];
		$db					= Factory::getContainer()->get('db');

		$mainframe 			= Factory::getApplication();
		$jinput->set( 'hidemainmenu', 1 );
		if ($row->id)
		{
			$title = ' ['.Text::_('OS_EDIT').']';
		}
		else
		{
			$title = ' ['.Text::_('OS_NEW').']';
		}
		ToolBarHelper::title(Text::_('OS_EMPLOYEE').$title,'user');
		ToolBarHelper::save('employee_save');
		ToolBarHelper::apply('employee_apply');
		ToolBarHelper::cancel('employee_cancel');
		OSBHelper::addScript(Uri::root(true).'/media/com_osservicesbooking/assets/js/admin-employee-default.js');
		Text::script('OS_PLEASE_ENTER_EMPLOYEE_NAME', true);
		Text::script('OS_PLEASE_ENTER_VALID_EMAIL_ADDRESS', true);
		?>
		<script language="javascript">
		function changeValue(id){
			var temp = document.getElementById(id);
			if(temp.value == 0){
				temp.value = 1;
			}else{
				temp.value = 0;
			}
		}
		function resetRow(id){
			var start_time   = document.getElementById('start_time' + id);
			start_time.value = "";
			var end_time     = document.getElementById('end_time' + id);
			end_time.value   = "";
			var extra_cost   = document.getElementById('extra_cost' + id);
			extra_cost.value = "";
		}
		</script>
		<?php
		if (version_compare(JVERSION, '3.5', 'ge') && file_exists(JPATH_ROOT.'/media/jui/js/fielduser.min.js'))
		{
		?>
			<script src="<?php echo Uri::root()?>media/jui/js/fielduser.min.js" type="text/javascript"></script>
		<?php } ?>
		<script language="javascript" src="<?php echo Uri::root()?>media/com_osservicesbooking/assets/js/ajax.js"></script>
		<script language="javascript">
		function removeBreakDate(rid){
			removeBreakDateAjax(rid,"<?php echo Uri::root()?>");
		}
		function removeBusyTime(bid)
        {
            removeBusyTimeAjax(bid,"<?php echo Uri::root()?>");
        }
		</script>
		<?php
		if($row->id > 0)
		{
			$overviewData = OSappscheduleEmployee::getEmployeeOverviewData($row->id);
		}
		?>
		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
		<form method="POST" action="index.php" name="adminForm" id="adminForm" enctype="multipart/form-data">
		<?php
		if($row->id > 0)
		{
			//$overviewData = OSappscheduleEmployee::getEmployeeOverviewData($row->id);

			Factory::getApplication()->getDocument()->getWebAssetManager()->useScript('showon');
			echo HTMLHelper::_('uitab.startTabSet', 'employee', array('active' => 'general-page'));
				echo HTMLHelper::_('uitab.addTab', 'employee', 'general-page', Text::_('OS_GENERAL', true));
		}
		?>
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span6'];?>">
						<fieldset class="form-horizontal options-form">
							<legend><?php echo Text::_('OS_DETAILS')?></legend>
							<div class="<?php echo $controlGroupClass; ?>">
								<div class="<?php echo $controlLabelClass?>">
									<?php echo Text::_('Select user'); ?>
								</div>
								<div class="<?php echo $controlsClass;?>">
									<?php //echo $lists['user_id'];
									echo OSappscheduleEmployee::getUserInput($row->user_id,$row->id);
									?>
								</div>
							</div>
							<div class="<?php echo $controlGroupClass; ?>">
								<div class="<?php echo $controlLabelClass?>">
									<?php echo Text::_('OS_EMPLOYEE_NAME'); ?>
								</div>
								<div class="<?php echo $controlsClass;?>">
									<input class="<?php echo $mapClass['input-large']; ?> required" type="text" name="employee_name" id="employee_name" size="40" value="<?php echo $row->employee_name?>" />
									<div id="employee_name_invalid" style="display: none; color: red;"><?php echo Text::_('OS_THIS_FIELD_IS_REQUIRED')?></div>
								</div>
							</div>
							<div class="<?php echo $controlGroupClass; ?>">
								<div class="<?php echo $controlLabelClass?>">
									<?php echo Text::_('OS_EMAIL'); ?>
								</div>
								<div class="<?php echo $controlsClass;?>">
									<input class="<?php echo $mapClass['input-large']; ?> email" type="text" name="employee_email" id="employee_email" size="40" value="<?php echo $row->employee_email?>" >
									<input class="inputbox" type="checkbox" name="employee_send_email" id="employee_send_email" <?php if ($row->employee_send_email == 1) echo 'checked="checked"'?> value="<?php echo $row->employee_send_email; ?>" onClick="javascript:changeValue('employee_send_email');" />
									<?php echo Text::_('OS_SEND_EMAIL_WHEN_NEW_BOOKING_IS_MADE')?>
								</div>
							</div>
							<div class="<?php echo $controlGroupClass; ?>">
								<div class="<?php echo $controlLabelClass?>">
									<?php echo Text::_('OS_PHONE'); ?>
								</div>
								<div class="<?php echo $controlsClass;?>">
									<input class="<?php echo $mapClass['input-medium']; ?> imedium" type="text" name="employee_phone" id="employee_phone" value="<?php echo $row->employee_phone?>" />
								</div>
							</div>
							<div class="<?php echo $controlGroupClass; ?>">
								<div class="<?php echo $controlLabelClass?>">
									<?php echo Text::_('Photo'); ?>
								</div>
								<div class="<?php echo $controlsClass;?>">
									<?php
									if($row->employee_photo != "")
									{
										?>
										<img src="<?php echo Uri::root()?>images/osservicesbooking/employee/<?php echo $row->employee_photo?>" width="150">
										<div class="clr"></div>
										<input type="checkbox" name="remove_image" id="remove_image" value="0" onclick="javascript:changeValue('remove_image')"> Remove photo
										<div class="clr"></div>
										<?php
									}
									?>
									<input type="file" name="image" id="image" size="30" onchange="javascript:checkUploadPhotoFiles('image');" class="input-large form-control"/>
								</div>
							</div>
							<div class="<?php echo $controlGroupClass; ?>">
								<div class="<?php echo $controlLabelClass?>">
									<?php echo Text::_('OS_NOTES'); ?>
								</div>
								<div class="<?php echo $controlsClass;?>">
									
									<?php
									echo $editor->display( 'employee_notes',  $row->employee_notes , '95%', '250', '75', '20' ,false);
									?>
								</div>
							</div>
							<div class="<?php echo $controlGroupClass; ?>">
								<div class="<?php echo $controlLabelClass?>">
									<?php echo Text::_('OS_ACCESS'); ?>
								</div>
								<div class="<?php echo $controlsClass;?>">
									<?php echo $lists['access'];?>
								</div>
							</div>
							<div class="<?php echo $controlGroupClass; ?>">
								<div class="<?php echo $controlLabelClass?>">
									<?php echo Text::_('OS_PUBLISHED_STATE'); ?>
								</div>
								<div class="<?php echo $controlsClass;?>">
									<?php OSappscheduleConfiguration::showCheckboxfield('published',(int)$row->published);?>
								</div>
							</div>
						</fieldset>
						<?php
						if($configClass['integrate_gcalendar'] == 1)
						{
							?>
							<fieldset class="form-horizontal options-form">
								<legend><?php echo Text::_('OS_GCALENDAR_CREDENTIALS')?></legend>
								<div class="<?php echo $controlGroupClass; ?>">
									<div class="<?php echo $controlLabelClass?>">
										<?php echo Text::_('OS_GOOGLE_CLIENT_ID'); ?>
									</div>
									<div class="<?php echo $controlsClass;?>">
										<input class="<?php echo $mapClass['input-large']; ?>" type="text" name="client_id" id="client_id"  value="<?php echo $row->client_id?>" />
										Get this from your Google App Credentials page.
									</div>
								</div>
								<div class="<?php echo $controlGroupClass; ?>">
									<div class="<?php echo $controlLabelClass?>">
										<?php echo Text::_('App Name'); ?>
									</div>
									<div class="<?php echo $controlsClass;?>">
										<input class="<?php echo $mapClass['input-medium']; ?>" type="text" name="app_name" id="app_name"  value="<?php echo $row->app_name?>" />
										This is the name of the App you create on Google. You need to create a Google `App` so that OSB is allowed to talk to your calendar(s)
									</div>
								</div>
								<div class="<?php echo $controlGroupClass; ?>">
									<div class="<?php echo $controlLabelClass?>">
										<?php echo Text::_('OS_SERVICE_ACCOUNT_EMAIL'); ?>
									</div>
									<div class="<?php echo $controlsClass;?>">
										<input type="text" class="<?php echo $mapClass['input-medium']; ?>" name="app_email_address" id="app_email_address"  value="<?php echo $row->app_email_address?>" />
										Get this from your Google App Credentials page. You will also need to share your calendar to this email address.
									</div>
								</div>
								<div class="<?php echo $controlGroupClass; ?>">
									<div class="<?php echo $controlLabelClass?>">
										<?php echo Text::_('OS_GOOGLE_APPLICATION_KEY'); ?>
									</div>
									<div class="<?php echo $controlsClass;?>">
										<input type="text" class="<?php echo $mapClass['input-medium']; ?>" name="p12_key_filename" id="p12_key_filename"  value="<?php echo $row->p12_key_filename;?>" />
										<?php echo Text::_('OS_ENTER_GOOGLE_APPLICATION_KEY');?>
									</div>
								</div>
								<div class="<?php echo $controlGroupClass; ?>">
									<div class="<?php echo $controlLabelClass?>">
										<?php echo Text::_('OS_GCALENDAR_ID'); ?>
									</div>
									<div class="<?php echo $controlsClass;?>">
										<input type="text" class="<?php echo $mapClass['input-large']; ?>" name="gcalendarid" id="gcalendarid" value="<?php echo $row->gcalendarid?>" />
										This is obtained on the Google Calendar 'Calendar Settings' screen, Calendar Address section.
									</div>
								</div>
							</fieldset>
							<?php
						}
						?>
						<fieldset class="form-horizontal options-form">
							<legend><?php echo Text::_('OS_SERVICES')?></legend>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php //
									if($row->id == 0)
									{
										echo Text::_('OS_AFTER_SAVING_THIS_EMPLOYEE_YOU_WILL_BE_ABLE_TO_ASSIGN_EMPLOYEE_TO_SERVICES');
									}
									else
									{
									?>
										<table class="table table-striped">
											<thead>
												<th width="5%">
													#
												</th>
												<th width="15%">
													<?php echo Text::_('OS_SERVICE');?>
												</th>
												<th width="15%">
													<?php echo Text::_('OS_VENUE');?>
												</th>
												<th width="25%">
													<?php echo Text::_('OS_WORKING_DATE');?>
												</th>
												<th width="30%">
													<?php echo Text::_('OS_BREAK_TIME');?>
												</th>
												<th width="10%">
													<?php echo Text::_('OS_SETUP');?>
												</th>
											</thead>
											<tbody>
												<?php
												$k = 0;
												for($i=0;$i<count($services);$i++)
												{
													$k = 1 - $k;
													$service = $services[$i];
													$db->setQuery("Select count(id) from #__app_sch_employee_service where employee_id = '$row->id' and service_id = '$service->id'");
													$count = $db->loadResult();
													$workingdateArr = array();
													if($count > 0)
													{
														$db->setQuery("Select * from #__app_sch_employee_service where employee_id = '$row->id' and service_id = '$service->id'");
														$relation = $db->loadObject();
														if($relation->vid > 0){
															$db->setQuery("Select address from #__app_sch_venues where id = '$relation->vid'");
															$address = $db->loadResult();
														}
														if($relation->mo == 1){
															$workingdateArr[] = Text::_('OS_MON');
															$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '1'");
															$countMonday = $db->loadResult();
															$breakMonday = array();
															if($countMonday > 0){
																$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '1'");
																$mondays = $db->loadObjectList();
																if(count($mondays) > 0){
																	for($j=0;$j<count($mondays);$j++){
																		$breakMonday[$j] = $mondays[$j]->break_from." - ".$mondays[$j]->break_to;
																		//$breakMonday[$j]->break_to   = $mondays[$j]->break_to;
																	}
																}
															}
														}
														if($relation->tu == 1){
															$workingdateArr[] = Text::_('OS_TUE');
															$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '2'");
															$countTuesday = $db->loadResult();
															$breakTuesday = array();
															if($countTuesday > 0){
																$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '2'");
																$tuesdays = $db->loadObjectList();
																if(count($tuesdays) > 0){
																	for($j=0;$j<count($tuesdays);$j++){
																		$breakTuesday[$j] = $tuesdays[$j]->break_from." - ".$tuesdays[$j]->break_to;
																		//$breakTuesday[$j]->break_to   = $tuesdays[$j]->break_to;
																	}
																}
															}
														}
														if($relation->we == 1){
															$workingdateArr[] = Text::_('OS_WED');
															$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '3'");
															$countWednesday = $db->loadResult();
															$breakWednesday = array();
															if($countWednesday > 0){
																$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '3'");
																$wednesday = $db->loadObjectList();
																if(count($wednesday) > 0){
																	for($j=0;$j<count($wednesday);$j++){
																		$breakWednesday[$j] = $wednesday[$j]->break_from." - ".$wednesday[$j]->break_to;
																		//$breakWednesday[$j]->break_to   = $wednesday[$j]->break_to;
																	}
																}
															}
														}
														if($relation->th == 1){
															$workingdateArr[] = Text::_('OS_THU');
															$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '4'");
															$countThursday = $db->loadResult();
															$breakThursday = array();
															if($countThursday > 0){
																$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '4'");
																$thursdays = $db->loadObjectList();
																if(count($thursdays) > 0){
																	for($j=0;$j<count($thursdays);$j++){
																		$breakThursday[$j] = $thursdays[$j]->break_from." - ".$thursdays[$j]->break_to;
																		//$breakThursday[$j]->break_to   = $thursdays[$j]->break_to;
																	}
																}
															}
														}
														if($relation->fr == 1){
															$workingdateArr[] = Text::_('OS_FRI');
															$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '5'");
															$countFriday = $db->loadResult();
															$breakFriday = array();
															if($countFriday > 0){
																$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '5'");
																$fridays = $db->loadObjectList();
																if(count($fridays) > 0){
																	for($j=0;$j<count($fridays);$j++){
																		$breakFriday[$j] = $fridays[$j]->break_from." - ".$fridays[$j]->break_to;
																		//$breakFriday[$j]->break_to   = $fridays[$j]->break_to;
																	}
																}
															}
														}
														if($relation->sa == 1){
															$workingdateArr[] = Text::_('OS_SAT');
															$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '6'");
															$countSatuday = $db->loadResult();
															$breakSatuday = array();
															if($countSatuday > 0){
																$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '6'");
																$satudays = $db->loadObjectList();
																if(count($satudays) > 0){
																	for($j=0;$j<count($satudays);$j++){
																		$breakSatuday[$j] = $satudays[$j]->break_from." - ".$satudays[$j]->break_to;
																		//$breakSatuday[$j]->break_to   = $satudays[$j]->break_to;
																	}
																}
															}
														}
														if($relation->su == 1){
															$workingdateArr[] = Text::_('OS_SUN');
															$db->setQuery("Select count(id) from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '7'");
															$countSunday = $db->loadResult();
															$breakSunday = array();
															if($countSunday > 0){
																$db->setQuery("Select * from #__app_sch_employee_service_breaktime where eid = '$row->id' and sid = '$service->id' and date_in_week = '7'");
																$sundays = $db->loadObjectList();
																if(count($sundays) > 0){
																	for($j=0;$j<count($sundays);$j++){
																		$breakSunday[$j] = $sundays[$j]->break_from." - ".$sundays[$j]->break_to;
																		//$breakSunday[$j]->break_to   = $sundays[$j]->break_to;
																	}
																}
															}
														}
													}
													?>
													<tr class="row<?php echo $k?>">
														<td style="text-align:center;">
															<?php echo $i + 1;?>
														</td>
														<td>
															<?php echo $service->service_name;?>
														</td>
														<td>
															<?php
															if($count > 0){
																if($relation->vid > 0){
																	echo $address;
																}else{
																	echo "N/A";
																}
															}else{
																echo "N/A";
															}
															?>
														</td>
														<td>
															<?php
															if($count > 0){
																echo "<span color='green'>".implode(", ",$workingdateArr)."</span>";
															}else{
																echo "<span color='red'>".Text::_('OS_NO_WORKING_IN_THIS_SERVICE')."</span>";
															}
															?>
														</td>
														<td>
															<?php
															if($count > 0){
																if($countMonday > 0){
																	echo Text::_('OS_MON').": ".implode(", ",$breakMonday)."<br />";
																}
																if($countTuesday > 0){
																	echo Text::_('OS_TUE').": ".implode(", ",$breakTuesday)."<br />";
																}
																if($countWednesday > 0){
																	echo Text::_('OS_WED').": ".implode(", ",$breakWednesday)."<br />";
																}
																if($countThursday > 0){
																	echo Text::_('OS_THU').": ".implode(", ",$breakThursday)."<br />";
																}
																if($countFriday > 0){
																	echo Text::_('OS_FRI').": ".implode(", ",$breakFriday)."<br />";
																}
																if($countSatuday > 0){
																	echo Text::_('OS_SAT').": ".implode(", ",$breakSatuday)."<br />";
																}
																if($countSunday > 0){
																	echo Text::_('OS_SUN').": ".implode(", ",$breakSunday)."<br />";
																}
															}
															?>
														</td>
														<td style="text-align:center;">
															<a href="index.php?option=com_osservicesbooking&task=employee_setupbreaktime&eid=<?php echo $row->id?>&sid=<?php echo $service->id?>" title="<?php echo Text::_('OS_CONFIGURE_EMPLOYEE_WITH_THIS_SERVICE');?>">
																<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-date" viewBox="0 0 16 16">
																<path d="M6.445 11.688V6.354h-.633A12.6 12.6 0 0 0 4.5 7.16v.695c.375-.257.969-.62 1.258-.777h.012v4.61h.675zm1.188-1.305c.047.64.594 1.406 1.703 1.406 1.258 0 2-1.066 2-2.871 0-1.934-.781-2.668-1.953-2.668-.926 0-1.797.672-1.797 1.809 0 1.16.824 1.77 1.676 1.77.746 0 1.23-.376 1.383-.79h.027c-.004 1.316-.461 2.164-1.305 2.164-.664 0-1.008-.45-1.05-.82h-.684zm2.953-2.317c0 .696-.559 1.18-1.184 1.18-.601 0-1.144-.383-1.144-1.2 0-.823.582-1.21 1.168-1.21.633 0 1.16.398 1.16 1.23z"/>
																<path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
																</svg>
															</a>
														</td>
													</tr>
													<?php
												}
												?>
											</tbody>
										</table>
										<?php
										}
										?>
								</div>
							</div>
						</fieldset>
					</div>
					<div class="<?php echo $mapClass['span6'];?>">
						<fieldset class="form-horizontal options-form">
							<legend><?php echo Text::_('OS_REST_DAYS')?></legend>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php echo Text::_('OS_REST_DAYS_EXPLAIN'); ?>
									<BR />
									<div id="rest_div">
									<?php
									if(count($rests) > 0){
										?>
										<table width="100%" style="border:1px solid #CCC;">
											<tr>
												<td width="30%" style="text-align:center;font-weight:600;border-bottom:1px solid #CCC;">
													<?php echo Text::_('OS_DATE')?>
												</td>
												<td width="20%" style="text-align:center;font-weight:600;border-bottom:1px solid #CCC;">
													<?php echo Text::_('OS_REMOVE')?>
												</td>
											</tr>
											<?php
											for($i=0;$i<count($rests);$i++){
												$rest = $rests[$i];
												?>
												<tr>
													<td width="30%" align="left" style="padding-left:10px;">
														<?php
														$timestemp = strtotime($rest->rest_date);
														echo date("D, jS M Y",  $timestemp);
														$timestemp = strtotime($rest->rest_date_to);
														echo " - ";
														echo date("D, jS M Y",  $timestemp)
														?>
													</td>
													<td width="30%" align="center">
														<a href="javascript:removeBreakDate(<?php echo $rest->id?>)">
															<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
															<path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
															</svg>
														</a>
													</td>
												</tr>
												<?php
											}
											?>
										</table>
										<?php
									}
									?>
									</div>
									<BR />
									<strong><?php echo Text::_('OS_ADD_REST_DAY')?></strong>
									<BR />
									<?php
									for($i=1;$i<=5;$i++){
										echo Text::_('OS_DATE');
										echo " #".$i.": ";
										echo Text::_('OS_FROM').": ";
										echo HTMLHelper::_('calendar','', 'date'.$i, 'date'.$i, '%Y-%m-%d', array('class'=>'input-small ishort', 'size'=>'19',  'maxlength'=>'19')); 
										echo " - ";
										echo Text::_('OS_TO').": ";
										echo HTMLHelper::_('calendar','', 'date_to_'.$i, 'date_to_'.$i, '%Y-%m-%d', array('class'=>'input-small ishort', 'size'=>'19',  'maxlength'=>'19')); 
										echo "<BR />";
									}
									?>
								</div>
							</div>
						</fieldset>

						<fieldset class="form-horizontal options-form busydiv">
							<legend><?php echo Text::_('OS_BUSY_TIME')?></legend>
							<div class="<?php echo $mapClass['row-fluid'];?>">
								<div class="<?php echo $mapClass['span12'];?>">
									<?php echo Text::_('OS_BUSY_TIME_EXPLAIN'); ?>
									<BR />
									<div id="busy_div">
									<?php
									if(count($busy) > 0){
										?>
										<table width="100%" style="border:1px solid #CCC;">
											<tr>
												<td width="30%" style="text-align:center;font-weight:600;border-bottom:1px solid #CCC;">
													<?php echo Text::_('OS_DATE')?>
												</td>
												<td width="20%" style="text-align:center;font-weight:600;border-bottom:1px solid #CCC;">
													<?php echo Text::_('OS_REMOVE')?>
												</td>
											</tr>
											<?php
											for($i=0;$i<count($busy);$i++)
											{
												$b = $busy[$i];
												?>
												<tr>
													<td width="30%" align="left" style="padding-left:10px;">
														<?php
														$timestemp = strtotime($b->busy_date);
														echo date("D, jS M Y",  $timestemp);
														echo " - ".Text::_('OS_FROM').": ".$b->busy_from.". ".Text::_('OS_TO').": ".$b->busy_to;
														?>
													</td>
													<td width="30%" align="center">
														<a href="javascript:removeBusyTime(<?php echo $b->id?>)">
															<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
															<path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
															</svg>
														</a>
													</td>
												</tr>
												<?php
											}
											?>
										</table>
										<BR />
										<input type="checkbox" name="remove_all_busy" id="remove_all_busy" value="1" /> <?php echo Text::_('OS_REMOVE_ALL_BUSY_TIMES');?>
										<?php
									}
									?>
								</div>
								<BR />
								<B><?php echo Text::_('OS_ADD_BUSY_TIME')?></B>
								<BR />
								<?php
								for($i=1;$i<=5;$i++)
								{
									echo Text::_('OS_DATE');
									echo " #".$i.": ";

									echo HTMLHelper::_('calendar','', 'busy_date'.$i, 'busy_date'.$i, '%Y-%m-%d', array('class'=>'input-small form-control ishort', 'size'=>'19',  'maxlength'=>'19'));
									echo " - ";
									echo Text::_('OS_FROM').": ";
									echo "<input type='text' name='busy_from".$i."' id='busy_from".$i."' placeholder='00:00' class='input-mini ishort form-control imini busyfield'> ";
									echo Text::_('OS_TO').": ";
									echo "<input type='text' name='busy_to".$i."' id='busy_to".$i."' placeholder='00:00' class='input-mini form-control imini busyfield'>";
									echo "<BR />";
								}
								?>
								</div>
							</div>
						</fieldset>

						<?php
							
						if(OSBHelper::isZoomEnabled())
						{
							?>
							<fieldset class="form-horizontal options-form">
								<legend><?php echo Text::_('OS_ZOOM_MEETING')?></legend>
								<?php echo Text::_('OS_MEETING_ID_EXPLAIN'); ?>
								<Br /><Br />
								<div class="<?php echo $controlGroupClass; ?>">
									<div class="<?php echo $controlLabelClass?>">
										<?php echo Text::_('OS_MEETING_ID'); ?>
									</div>
									<div class="<?php echo $controlsClass;?>">
										<input class="<?php echo $mapClass['input-medium']; ?>" type="text" name="meeting_id" id="meeting_id"  value="<?php echo $row->meeting_id?>" />
									</div>
								</div>
							</fieldset>
							<?php
						}
						?>
					</div>
				</div>
				<div class="<?php echo $mapClass['row-fluid'];?>">
					<div class="<?php echo $mapClass['span12'];?>">
						<fieldset class="form-horizontal options-form">
							<legend><?php echo Text::_('OS_ADDITIONAL_PRICE_BY_HOUR')?></legend>
							<table width="100%" class="table table-striped"> 
								<thead>
									<tr>
										<th width="20%">
											<?php echo Text::_('OS_WEEKDAYS');?>
										</th>
										<th width="20%" align="center">
											<?php
												echo Text::_('OS_WORKTIME_START_TIME');
											?>
										</th>
										<th width="20%" align="center">
											<?php
												echo Text::_('OS_WORKTIME_END_TIME');
											?>
										</th>
										<th width="20%" align="center">
											<?php echo Text::_('OS_ADDITIONAL_PRICE');?>
										</th>
										<th width="20%" align="center">
											<?php echo Text::_('OS_RESET');?>
										</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i = 0;
									if(count($lists['extra']) > 0){
										$k = 0;
										for($i=0;$i<count($lists['extra']);$i++){
											$rs = $lists['extra'][$i];
											
											?>
											<tr class="row<?php echo $k?>">
												<td width="20%" align="center">
													<?php
													echo HTMLHelper::_('select.genericlist',$lists['week_day'],'week_day'.$i,'class="input-small form-select"','value','text',$rs->week_date);
													?>
												</td>
												<td width="20%" align="center">
													<?php
													echo HTMLHelper::_('select.genericlist',$lists['hours'],'start_time'.$i,'class="input-small form-select"','value','text',$rs->start_time);
													?>
												</td>
												<td width="20%" align="center">
													<?php
													echo HTMLHelper::_('select.genericlist',$lists['hours'],'end_time'.$i,'class="input-small form-select"','value','text',$rs->end_time);
													?>
												</td>
												<td width="20%" align="center">
													<input type="text" name="extra_cost<?php echo $i?>" id="extra_cost<?php echo $i?>" class="input-mini form-control" size="5" value="<?php echo $rs->extra_cost?>" /> <?php echo $configClass['currency_format'];?>
												</td>
												<td width="20%" align="center">
													<input type="button" class="btn btn-info" value="<?php echo Text::_('OS_RESET')?>" onClick="javascript:resetRow(<?php echo $i?>);" />
												</td>
											</tr>
											<?php
											$k = 1 - $k;
										}
									}
									if($i<10){
										if($i > 0){
											$j = $i + 1;
										}else{
											$j = 0;
										}
										$k = 0;
										for($i=$j;$i<15;$i++){
											?>
											<tr class="row<?php echo $k?>">
												<td width="20%" align="center">
													<?php
													echo HTMLHelper::_('select.genericlist',$lists['week_day'],'week_day'.$i,'class="input-small form-select"','value','text','');
													?>
												</td>
												<td width="20%" align="center">
													<?php
													echo HTMLHelper::_('select.genericlist',$lists['hours'],'start_time'.$i,'class="input-small form-select"','value','text');
													?>
												</td>
												<td width="20%" align="center">
													<?php
													echo HTMLHelper::_('select.genericlist',$lists['hours'],'end_time'.$i,'class="input-small form-select"','value','text');
													?>
												</td>
												<td width="20%" align="center">
													<input type="text" name="extra_cost<?php echo $i?>" id="extra_cost<?php echo $i?>" class="input-mini form-control" size="5" /> <?php echo $configClass['currency_format'];?>
												</td>
												<td width="20%" align="center">
													<input type="button" class="btn btn-info" value="<?php echo Text::_('OS_RESET')?>" onClick="javascript:resetRow(<?php echo $i?>);" />
												</td>
											</tr>
											<?php
											$k = 1 - $k;
										}
									}
									?>
								</tbody>
							</table>
						</fieldset>
					</div>
				</div>
			<?php
			if($row->id > 0)
			{
				echo HTMLHelper::_('uitab.endTab');
				echo HTMLHelper::_('uitab.addTab', 'employee', 'overview-page', Text::_('OS_EMPLOYEE_OVERVIEW', true));
				?>
                <!-- Overview Tab -->
                <div class="tab-pane" id="overview">
                    <?php if($overviewData): ?>
                    
                    <!-- Statistics Cards - sử dụng card class có sẵn -->
                    <div class="overview-stats">
                        <div class="card overview-stat-card revenue">
                            <div class="card-body">
                                <div class="stat-number"><?php echo OSBHelper::showMoney($overviewData['stats']->total_revenue ?: 0, 1); ?></div>
                                <div class="stat-label"><?php echo Text::_('OS_TOTAL_REVENUE'); ?></div>
                            </div>
                        </div>
                        <div class="card overview-stat-card bookings">
                            <div class="card-body">
                                <div class="stat-number"><?php echo number_format($overviewData['stats']->total_bookings ?: 0); ?></div>
                                <div class="stat-label"><?php echo Text::_('OS_TOTAL_BOOKINGS'); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section - sử dụng card class có sẵn -->
                    <div class="charts-section">
                        <div class="card chart-container">
                            <div class="card-header">
                                <h6><?php echo Text::_('OS_BOOKING_TRENDS'); ?></h6>
                            </div>
                            <div class="card-body">
                                <canvas id="bookingTrendsChart" style="height: 300px !important;"></canvas>
                            </div>
                        </div>
                        <div class="card chart-container">
                            <div class="card-header">
                                <h6><?php echo Text::_('OS_SERVICE_DISTRIBUTION'); ?></h6>
                            </div>
                            <div class="card-body">
                                <canvas id="serviceDistributionChart" width="500" height="300"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Appointments - sử dụng card class có sẵn -->
                    <div class="card">
                        <div class="card-header">
                            <h6><?php echo Text::_('OS_UPCOMING_APPOINTMENTS'); ?></h6>
                        </div>
                        <div class="card-body">
                            <?php if(!empty($overviewData['upcoming_appointments'])): ?>
                                <?php foreach($overviewData['upcoming_appointments'] as $appointment): ?>
                                <div class="appointment-item">
                                    <div class="appointment-info">
                                        <h5><?php echo htmlspecialchars($appointment->customer_name); ?></h5>
                                        <p><?php echo htmlspecialchars($appointment->service_name); ?></p>
                                    </div>
                                    <div class="appointment-time">
                                        <?php echo date('M d, Y', strtotime($appointment->booking_date)); ?><br>
                                        <?php echo date('H:i', strtotime($appointment->booking_time)); ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="no-data">
                                    <?php echo Text::_('OS_NO_UPCOMING_APPOINTMENTS'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php else: ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="no-data">
                                <?php echo Text::_('OS_NO_DATA_AVAILABLE'); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
				<?php
				echo HTMLHelper::_('uitab.endTab');
				echo HTMLHelper::_('uitab.endTabSet');
			}
			?>
			
			<input type="hidden" name="option" value="<?php echo $option?>" />
			<input type="hidden" name="task" value="" />
			<input type="hidden" name="id" id="id" value="<?php echo (int) $row->id?>" />
			<input type="hidden" name="boxchecked" value="0">
			<input type="hidden" name="MAX_FILE_SIZE" value="9000000" />
			<input type="hidden" name="live_site" id="live_site" value="<?php echo Uri::root(); ?>" />
		</form>
		<script type="text/javascript">
			var live_site = "<?php echo Uri::root(); ?>";
			function populateUserData(){
				var id = jQuery('#user_id_id').val();
				var eid = jQuery('#id').val();
				if(eid == ""){
					eid = 0;
				}
				populateEmployeeDataAjax(id,eid,live_site);
			}	
			
			function changeValue(id){
				var temp = document.getElementById(id);
				if(temp.value == 0){
					temp.value = 1;
				}else{
					temp.value = 0;
				}
			}

			document.addEventListener('DOMContentLoaded', function() {
				<?php if($row->id > 0 && !empty($overviewData)): ?>
				
				// Chart data
				const bookingTrendsData = <?php echo json_encode($overviewData['booking_trends'] ?? ['labels' => [], 'data' => []]); ?>;
				const serviceDistributionData = <?php echo json_encode($overviewData['service_distribution'] ?? ['labels' => [], 'data' => []]); ?>;

				// Check if canvas elements exist
				const bookingCanvas = document.getElementById('bookingTrendsChart');
				const serviceCanvas = document.getElementById('serviceDistributionChart');

				if (bookingCanvas && bookingTrendsData.labels.length > 0) {
					// Booking Trends Chart
					const bookingCtx = bookingCanvas.getContext('2d');
					const bookingChart = new Chart(bookingCtx, {
						type: 'line',
						data: {
							labels: bookingTrendsData.labels,
							datasets: [{
								label: '<?php echo Text::_('OS_BOOKINGS'); ?>',
								data: bookingTrendsData.data,
								borderColor: '#4e73df',
								backgroundColor: 'rgba(78, 115, 223, 0.1)',
								borderWidth: 2,
								fill: true,
								tension: 0.4
							}]
						},
						options: {
							responsive: true,
							maintainAspectRatio: false,
							scales: {
								y: {
									beginAtZero: true,
									ticks: {
										stepSize: 1
									}
								}
							},
							plugins: {
								legend: {
									display: true
								}
							}
						}
					});
				}

				if (serviceCanvas && serviceDistributionData.labels.length > 0) {
					// Service Distribution Chart
					const serviceCtx = serviceCanvas.getContext('2d');
					const serviceChart = new Chart(serviceCtx, {
						type: 'doughnut',
						data: {
							labels: serviceDistributionData.labels,
							datasets: [{
								data: serviceDistributionData.data,
								backgroundColor: [
									'#4e73df',
									'#1cc88a',
									'#36b9cc',
									'#f6c23e',
									'#e74a3b',
									'#858796',
									'#5a5c69',
									'#6f42c1'
								],
								borderWidth: 2,
								borderColor: '#fff'
							}]
						},
						options: {
							responsive: true,
							maintainAspectRatio: false,
							plugins: {
								legend: {
									position: 'bottom',
									labels: {
										padding: 20,
										usePointStyle: true
									}
								}
							}
						}
					});
				}
				<?php endif; ?>
			});
		</script>
		<?php
	}
	
	/**
	 * Calendar Manager
	 *
	 * @param unknown_type $employee
	 */
	static function calendarManage($employee){
		global $mainframe;
		ToolBarHelper::title( Text::_('OS_MANAGE_AVAIABILITY_CALENDAR')."[".$employee->employee_name."]");
		ToolBarHelper::cancel('employee_gotoemployeelist');
		?>
		<style>
		.header_calendar{ 
			font-weight:600;
			text-align:center;
			padding:5px;
			font-size:14px;
		}
		.td_calendar_date{
			font-size:13px;
			text-align:center;
			vertical-align:middle;
			border:1px dotted #CCC !important;
			padding:5px;
			font-weight:600;
		}
		</style>
		<form method="POST" action="index.php?option=com_oscalendar" name="adminForm" id="adminForm">
		<table class="admintable" width="100%">
			<tr>
				<td width="100%">
					<?php
					$year = Factory::getApplication()->input->getString('year',date("Y",time()));
					$month =  intval(Factory::getApplication()->input->getString('month',date("m",time())));
					OSBHelper::initCalendarInBackend($employee->id,$year,$month);
					?>
				</td>
			</tr>
		</table>
		<input type="hidden" name="task"    	id="task" 	value=""/>
		<input type="hidden" name="option"  	id="option" value="com_osservicesbooking"/>
		<input type="hidden" name="boxchecked"				value="0" />
		<input type="hidden" name="year"    	id="year" 	value="<?php echo $year;?>">
		<input type="hidden" name="month"   	id="month" 	value="<?php echo $month;?>">
		</form>
		<?php
	}
	
	/**
	 * Break time form
	 *
	 * @param unknown_type $service
	 * @param unknown_type $employee
	 * @param unknown_type $lists
	 */
	static function breaktimeForm($service,$employee,$lists,$customs){
		global $mainframe;
		ToolbarHelper::title(Text::_('OS_SETUP_BREAKTIME_OF_EMPLOYEE')." [".$employee->employee_name."] ".Text::_('OS_OF')." ".Text::_('OS_SERVICE')." [".$service->service_name."]");
		ToolbarHelper::save('employee_savebreaktime');
		ToolbarHelper::apply('employee_applybreaktime');
		ToolbarHelper::custom('employee_applybreaktimeallservices','save','save', Text::_('OS_APPLY_WORKING_DATES_AND_BREAKTIME_TO_ALL_SERVICES'), false);																		
		ToolbarHelper::cancel('employee_gotoemployeeedit');
		?>
		<form method="POST" action="index.php?option=com_osservicesbooking" name="adminForm" id="adminForm">
		<table class="admintable" width="100%">
			<tr>
				<td>
					<?php
					echo $lists['services'];
					?>
				</td>
			</tr>
		</table>
		<bR />
		<h3><?php echo Text::_('OS_CUSTOM_BREAK_TIME');?></h3>
		<div id="rest_div">
			<?php
			if(count($customs) > 0){
				?>
				<table width="80%" style="border:1px solid #CCC;">
					<tr>
						<td width="30%" class="headerajaxtd">
							<?php echo Text::_('OS_DATE')?>
						</td>
						<td width="20%" class="headerajaxtd">
							<?php echo Text::_('OS_REMOVE')?>
						</td>
					</tr>
					<?php
					for($i=0;$i<count($customs);$i++){
						$rest = $customs[$i];
						?>
						<tr>
							<td width="30%" align="left" style="text-align:center;">
								<?php
								$timestemp = strtotime($rest->bdate);
								echo date("D, jS M Y",  $timestemp);
								echo "&nbsp;&nbsp;";
								echo $rest->bstart." - ".$rest->bend;
								?>
							</td>
							<td width="30%" align="center">
								<a href="javascript:removeCustomBreakDate(<?php echo $rest->id?>,'<?php echo Uri::root();?>')">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
									  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
									</svg>
								</a>
							</td>
						</tr>
						<?php
					}
					?>
				</table>
				<?php
				echo "<BR /><BR />";
			}
			?>
		</div>
		<?php
		echo "<strong>".Text::_('OS_ADD_BREAKTIME').'</strong>:&nbsp;';
		echo HTMLHelper::_('calendar','', 'bdate', 'bdate', '%Y-%m-%d', array('class'=>'input-small', 'size'=>'19',  'maxlength'=>'19'));
		$hourArray = OSappscheduleEmployee::generateHoursIncludeSecond();
		echo "&nbsp;&nbsp;".Text::_('OS_FROM').':&nbsp;';
		echo HTMLHelper::_('select.genericlist',$hourArray,'bstart','class="input-small form-select" style="width:150px;display:inline;"','value','text');
		echo "&nbsp;&nbsp;".Text::_('OS_TO').':&nbsp;';
		echo HTMLHelper::_('select.genericlist',$hourArray,'bend','class="input-small form-select" style="width:150px;display:inline;"','value','text');
		echo "&nbsp;&nbsp;";
		?>
		<input type="button" value="<?php echo Text::_('OS_SAVE');?>" class="btn btn-warning" onClick="javascript:saveCustomBreakTime('<?php echo Uri::root();?>');" />
		<input type="hidden" name="task" id="task" value=""/>
		<input type="hidden" name="boxchecked" value="0" />
		<input type="hidden" name="eid" id="eid" value="<?php echo (int)$employee->id?>" />
		<input type="hidden" name="sid" id="sid" value="<?php echo (int)$service->id?>" />
		<input type="hidden" name="live_site" id="live_site" value="<?php echo Uri::root()?>" />
		</form>
		<?php
	}
}
?>
