<?php

/*------------------------------------------------------------------------
# calendar.html.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2024 joomdonation.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/

// No direct access.
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

class HTML_OsAppscheduleCalendar{
	/**
	 * List all the work of employee in calendar
	 * @param unknown_type $employee
	 */
	static function monthlyCalendar($eIds,$lists = array(),$filterSid = 0, $filterEid = 0){
		global $mainframe,$configClass,$jinput;
		OSBHelper::loadTooltip();
		
		$year = $jinput->getInt('year',date("Y",time()));
		$month =  intval($jinput->getInt('month',date("m",time())));
		self::initMonthlyCalendar($eIds,$year,$month,$lists,$filterSid,$filterEid);
	}
	/**
	 * Init Availability calendar for Employee In Backend
	 *
	 * @param unknown_type $pid
	 * @param unknown_type $year
	 * @param unknown_type $month
	 */
	public static function initMonthlyCalendar($eIds,$year,$month,$lists,$filterSid, $filterEid)
	{
		global $mainframe,$configClass,$jinput,$mapClass;
		$config = new JConfig();
		require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/jquery.php';
        ToolBarHelper::title(Text::_('OS_MONTHLY_CALENDAR'),'list');
        ToolbarHelper::custom('orders_list','list.png','list.png',Text::_('OS_MANAGE_ORDERS'), false);
        ToolbarHelper::custom('cpanel_list','featured.png', 'featured_f2.png',Text::_('OS_DASHBOARD'),false);
		$offset = $config->offset;
		date_default_timezone_set($offset);
		
		OSBHelperJquery::colorbox('osmodal');
		HTMLHelper::_('bootstrap.tooltip', '.hasTip');
		
		$db = Factory::getDbo();
		include_once(JPATH_COMPONENT_ADMINISTRATOR."/classes/ajax.php");
		$today						= OSBHelper::getCurrentDate();
		$current_month 				= intval(date("m",$today));
		$current_year				= intval(date("Y",$today));
		$current_date				= intval(date("d",$today));
		//set up the first date
		$start_date_current_month 	= strtotime($year."-".$month."-01");
		$start_date_in_week			= date("N",$start_date_current_month);
		$number_days_in_month		= OSBHelper::cal_days_in_month(CAL_GREGORIAN,$month,$year);


		$monthArr = array(Text::_('OS_JANUARY'), Text::_('OS_FEBRUARY'), Text::_('OS_MARCH'), Text::_('OS_APRIL'), Text::_('OS_MAY'), Text::_('OS_JUNE'), Text::_('OS_JULY'), Text::_('OS_AUGUST'), Text::_('OS_SEPTEMBER'), Text::_('OS_OCTOBER'), Text::_('OS_NOVEMBER'), Text::_('OS_DECEMBER'));
		?>
        <form method="POST" action="index.php?option=com_osservicesbooking&task=calendar_employee" name="adminForm" id="ftForm">
		<div id="cal<?php echo intval($month)?><?php echo $year?>">
			<div class="<?php echo $mapClass['row-fluid'];?>">
				<div class="<?php echo $mapClass['span3'];?>">
					<table  width="100%" class="apptable">
						<thead>
							<tr>
								<th width="100%" align="center">
									<span onclick="ChangeMonth('pre')" class="applink" style="cursor: pointer;">
										<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
										  <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
										</svg>
									</span>
								
										<?php
										echo $monthArr[$month-1];
										?>
										&nbsp;
										<?php echo $year;?>
								
									<span onclick="ChangeMonth('next')" class="applink" style="cursor: pointer;">
										<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
										  <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
										</svg>
									</span>
								</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td width="100%" colspan="3">
									<select name="ossm" class="input-small form-select ishort" id="ossm">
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
									<select name="ossy" class="input-small form-select imini" id="ossy">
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
									<input type="button" class="goBtn" value="Go" onclick="javascript:ChangeMonth('keep');">
								</td>
							</tr>
						</tbody>
					</table>
					<BR />
					<table  width="100%" class="apptable">
						<thead>
							<tr>
								<th width="100%" align="center">
									<?php echo Text::_('OS_FILTER');?>
								</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td width="100%" colspan="3">
									<strong><?php echo Text::_('OS_SERVICE');?></strong>
									<div class="clearfix"></div>
									<?php echo OSBHelper::getChoicesJsSelect($lists['sid']);?>
									<div class="clearfix"></div>
									<strong><?php echo Text::_('OS_EMPLOYEE');?></strong>
									<div class="clearfix"></div>
									<?php echo OSBHelper::getChoicesJsSelect($lists['emp']);?>
									<input type="submit" class="goBtn calendarFilterBtn" value="<?php echo Text::_('OS_FILTER');?>">
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="<?php echo $mapClass['span9'];?>">
					<table width="100%" class="mainTable">
						<thead>
							<tr>
								<th width="14%">
									
									<?php echo Text::_('OS_MON')?>
									
								</th>
								<th width="14%">
									
									<?php echo Text::_('OS_TUE')?>
									
								</th>
								<th width="14%">
									
									<?php echo Text::_('OS_WED')?>
									
								</td>
								<th width="14%">
									
									<?php echo Text::_('OS_THU')?>
									
								</th>
								<th width="14%">
								
									<?php echo Text::_('OS_FRI')?>
									
								</th>
								<th width="14%">
									<?php echo Text::_('OS_SAT')?>
								</th>
								<th width="14%">
									<?php echo Text::_('OS_SUN')?>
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
									<td class="empty_td">
									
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
									$extraClass = "";

									if(OSBHelper::isOffDay(strtotime($date)))
									{
										$extraClass = "offDate";
									}
									?>
									<td id="td_cal_<?php echo $i?>" class="td_date <?php echo $extraClass; ?>" valign="top">
										<div id="a<?php echo $i;?>" style="min-height:100px;">
											<?php
											self::calendarMonthlyItemAjax($i,$eIds,$date,$filterSid, $filterEid);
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
				</div>
			</div>
			<input type="hidden" name="current_item_value" id="current_item_value" value="" />
			<input type="hidden" name="current_td" id="current_td" value="" />
			<input type="hidden" name="date" id="date" value="" />
			<input type="hidden" name="month" id="month" value="<?php echo $jinput->getInt('month',intval(date("m",HelperOSappscheduleCommon::getRealTime())));?>" />
			<input type="hidden" name="year" id="year" value="<?php echo $jinput->getInt('year',intval(date("Y",HelperOSappscheduleCommon::getRealTime())));?>" />
		</div>
        <input type="hidden" name="option" value="com_osservicesbooking" />
        <input type="hidden" name="task" id="task" value="calendar_employee" />
        <input type="hidden" name="boxchecked" value="0" />
        </form>
		<script type="text/javascript">
			function ChangeMonth(act){
				var month = document.getElementById('month');
				var year  = document.getElementById('year');
				month 	  = month.value;
				year	  = year.value;
				if(act == 'next'){
					if(month < 12){
					month = parseInt(month) + 1;
					}else{
						year  = parseInt(year) + 1;
						month = 1;
					}
				}else if(act == 'pre'){
					if(month > 1){
					month = parseInt(month) - 1;
					}else{
						year  = parseInt(year) - 1;
						month = 12;
					}
				}else{
					month = document.getElementById('ossm').value;
					year  = document.getElementById('ossy').value;
				}
				document.getElementById('month').value = month;
				document.getElementById('year').value = year;
				ftForm.submit();
			}
		</script>
		<?php
	}
	public static function calendarMonthlyItemAjax($i,$eIds,$day,$filterSid, $filterEid)
    {
		global $mainframe,$configClass;
		$config = new JConfig();
		$offset = $config->offset;
		date_default_timezone_set($offset);
		$db  = Factory::getDbo();
		$query = $db->getQuery(true);
		$query->clear()->select('a.*,c.service_name,c.service_color,b.order_status, b.order_salutation, b.order_first_name, b.order_name, b.order_email, b.order_phone')
			  ->from('#__app_sch_order_items AS a')	
			  ->innerJoin('#__app_sch_orders AS b ON b.id = a.order_id')
			  ->innerJoin('#__app_sch_services AS c ON c.id = a.sid')
			  ->where("(b.order_status = 'P' or b.order_status = 'S' or b.order_status = 'A' or b.order_status = 'C')")
			  ->where('a.booking_date = '.$db->quote($day))
			  ->order('a.start_time');
		if(count($filterSid) > 0)
		{
			 $query->where('a.sid in ('.implode(',',$filterSid).')');
		}
		if(count($filterEid) > 0)
		{
			$query->where('a.eid in ('.implode(',',$filterEid).')');
		}
		//echo($query->__toString());die();
		$db->setQuery($query);
		$rows = $db->loadObjectList();
		//$query->clear()->select('id')->from('#__app_sch_employee')->where('id IN ('.implode(',',$eIds).')');
		//$db->setQuery($query);
		$colorCodes = ['#FFFF99','#66FFFF','#FFCC00','#CC0000','#FF6600'];
		?>
		<div style="float:left;width:50%;">
			<?php
			echo date("d", strtotime($day));
			?>
		</div>
		<div style="clear: both;"></div>
		<div class="div-schedule">
		<?php
		if(count($rows) > 0)
		{
			for($k=0;$k<count($rows);$k++)
			{
				$config = new JConfig();
				$offset = $config->offset;
				date_default_timezone_set($offset);
				$row = $rows[$k];
				$index          = $row->sid % count($colorCodes);
				if($row->service_color != "")
				{
					$bgColor		= $row->service_color;
					if(substr($bgColor,0,1) != "#")
					{
						$bgcolor	= "#".$bgcolor;
					}
				}
				else
				{
					$bgColor		= ($colorCodes[$index])?$colorCodes[$index]:"#FFFFFF";
				}
				$Textcolor		= "#000000";
				?>
				<div style="background:<?php echo $bgColor; ?>;color:<?php echo $Textcolor; ?>;margin-bottom: 2px;">
					<span class="hasTip" title="<?php echo OSBHelper::generateBookingItem($row,0);?>">
					<?php
					echo $k + 1;
					echo ". ";
					echo date($configClass['time_format'],$row->start_time);
					echo "-";
					echo date($configClass['time_format'],$row->end_time);
					//echo "</a>";
					echo "  [".$row->service_name."]";
					echo "<BR />";
					echo "<span style='font-size:12px;'>";
					$name = Text::_($row->order_salutation)." ";
					if($row->order_first_name != "")
					{
						$name .= $row->order_first_name." ";
					}
					$name .= $row->order_name;
					echo "<strong>".Text::_('OS_NAME')."</strong> ".$name.". ";
					echo "<strong>".Text::_('OS_EMAIL')."</strong> ".$row->order_email." . ";
					if($row->order_phone != "")
					{
						echo "<strong>".Text::_('OS_PHONE')."</strong> ".$row->order_phone.". ";
					}
					echo "</span>";
					echo '<BR /><span class="label">'.OSBHelper::orderStatus(0,$row->order_status).'</span>';
					echo "<BR />";
					?>
					</span>
				</div>
				<?php
			}
		}
		
		?>
		</div>
		<?php
	}

	static function weekdayCalendarHtml($cal, $w, $m, $y, $lists)
	{
		global $jinput, $mapClass;
		$sid		= $jinput->get('sid',array(),'array');
		$eid		= $jinput->get('eid',array(),'array');
		OSBHelper::loadTooltip();
		ToolBarHelper::title(Text::_('Weekly Calendar'),'list');
        ToolbarHelper::custom('orders_list','list.png','list.png',Text::_('OS_MANAGE_ORDERS'), false);
        ToolbarHelper::custom('cpanel_list','featured.png', 'featured_f2.png',Text::_('OS_DASHBOARD'),false);
		?>
		<form method="post" action="index.php?option=com_osservicesbooking" name="adminForm" id="adminForm">
		<div class="<?php echo $mapClass['row-fluid']; ?>">
			<div class="<?php echo $mapClass['span3'];?>">
				<strong><?php echo Text::_('OS_SERVICE');?>: </strong>
				<div class="clearfix"></div>
				<?php
				echo OSBHelper::getChoicesJsSelect($lists['sid']);
				?>
				<BR />
				<strong><?php echo Text::_('OS_EMPLOYEE');?>: </strong>
				<div class="clearfix"></div>
				<div id="employeeFilterDiv">
				<?php
				echo OSBHelper::getChoicesJsSelect($lists['emp']);
				?>
				</div>
				<BR />
				<button class="btn btn-primary" onClick="javascript:convertData();return false;">Filter</button
				<BR /><BR />
				<div id="calendardetails">
				<?php
				self::initCalendar($y, $m);
				?>
				</div>
			</div>
			<div class="<?php echo $mapClass['span9'];?>" id="maincontentdiv">
				<?php echo $cal->calendarWeek($w, $m, $y, $sid, $eid); ?>
			</div>
		</div>
		<?php
		if((int) $d == 0)
		{
			$d = 1;
		}
		?>
		<input type="hidden" name="ossmh" id="ossmh" value="<?php echo $m; ?>" />
		<input type="hidden" name="ossyh" id="ossyh" value="<?php echo $y; ?>" />
		<input type="hidden" name="month" id="month" value="<?php echo $m; ?>" />
		<input type="hidden" name="year"  id="year" value="<?php echo $y; ?>" />
		<input type="hidden" name="sid"  id="sid" value="0" />
		<input type="hidden" name="eid"  id="eid" value="0" />
		<input type="hidden" name="m"	id="m" value="<?php echo $m;?>" />
		<input type="hidden" name="y"	id="y" value="<?php echo $y;?>" />
		<input type="hidden" name="d"	id="d" value="<?php echo $d;?>" />
		<input type="hidden" name="w"	id="w" value="<?php echo $w;?>" />
		<input type="hidden" name="selected_sid"	id="selected_sid" value="" />
		<input type="hidden" name="selected_eid"	id="selected_eid" value="" />
		<input type="hidden" name="task" id="task" value="calendar_weekday" />
		<input type="hidden" name="live_site"  id="live_site" value="<?php echo Uri::root(); ?>" />
		<input type="hidden" name="processItem" id="processItem" value="" />
		<input type="hidden" name="current_order_id" id="current_order_id" value="" />
		</form>
		<script type="text/javascript">
		function convertData()
		{
			var sidArr = [];
			for (var option of document.getElementById('sid').options)
			{
				if (option.selected) {
					sidArr.push(option.value);
				}
			}
			var selected_sid = sidArr.join();
			document.getElementById('selected_sid').value = selected_sid;

			var eidArr = [];
			for (var option of document.getElementById('eid').options)
			{
				if (option.selected) {
					eidArr.push(option.value);
				}
			}
			var selected_eid = eidArr.join();
			document.getElementById('selected_eid').value = selected_eid;

			var m = document.getElementById('m').value;
			var y = document.getElementById('y').value;
			var d = document.getElementById('d').value;

			loadWeeklyCalendar("<?php echo Uri::root(); ?>", y, m, d);
			
		}
		function uploadeEmployees()
		{
			var sid = document.getElementById('sid');
			var selected_sid = getSelectedOptions(sid);
			var selected_options = '';
			if(selected_sid.length > 0)
			{
				selected_options = selected_sid.join(',');
			}
			uploadeEmployeesAjax(selected_options,'<?php echo Uri::root();?>');
		}
		function getSelectedOptions(sel) {
		  var opts = [],
			opt;
		  var len = sel.options.length;
		  for (var i = 0; i < len; i++) {
			opt = sel.options[i];

			if (opt.selected) {
			  opts.push(opt.value);
			}
		  }

		  return opts;
		}
		</script>
		<?php
	}

	public static function bookingItemInformation($row)
	{
		global $configClass;
		$return = $row->service_name."(".$row->employee_name.")::";
		$name = Text::_($row->order_salutation)." ";
		if($row->order_first_name != "")
		{
			$name .= $row->order_first_name." ";
		}
		$name .= $row->order_name;
		$return.= "<br />".Text::_('OS_NAME').": ".$name;
		$return.= "<br />".Text::_('OS_EMAIL').": ".$row->order_email;
		$return.= "<br />".Text::_('OS_PHONE').": ".$row->order_phone;
		if($row->user_id > 0)
		{
			$user = Factory::getUser($row->user_id);
			$return.= "<br />".Text::_('Member ID').": ".$user->username;
		}
		$return.= "<br />".Text::_('Booking Number').": ".$row->order_id;
		$return.= "<br />".Text::_('OS_FROM').": ".date($configClass['time_format'],$row->start_time);
		$return.= "  <br />".Text::_('OS_TO').": ".date($configClass['time_format'],$row->end_time);
		$return.= "  <br />".Text::_('OS_DATE').": ".date($configClass['date_format'],strtotime($row->booking_date));
		return $return;
	}

	/**
	 * Init the calendar
	 *
	 * @param unknown_type $option
	 */
	public static function initCalendar($year,$month)
    {
		global $mainframe,$mapClass,$configClass;
		require_once JPATH_ROOT.'/components/com_osservicesbooking/helpers/common.php';
		$db                         = Factory::getDbo();
		$session                    = Factory::getSession();
		$realtime					= HelperOSappscheduleCommon::getRealTime();
		$current_month 				= intval(date("m",$realtime));
		$current_year				= intval(date("Y",$realtime));
		$current_date				= intval(date("d",$realtime));
        $current_hour				= date("H",$realtime);
        $current_min				= date("i",$realtime);
        $realtime_this_day			= $current_hour*3600 + $current_min*60;
        $remain_time				= 24*3600 - $realtime_this_day;
        
        $number_days_in_month		= HelperOSappscheduleCalendar::ndaysinmonth($month,$year);
        $selected_date              = $session->get('selected_date','');
        if($selected_date !=""){
            $dateArr                = explode("-",$selected_date);
            $select_year            = $dateArr[0];
            $select_month           = $dateArr[1];
            $select_day             = $dateArr[2];
        }
		if($month != $current_month || $year != $currenct_year)
		{
			$today					= $year."-".$month."-01";
			$date_from				= $year."-".$month."-01";
		}
		else
		{
			$today					= $currenct_year."-".$current_month."-".$current_date;
			$date_from				= $currenct_year."-".$current_month."-".$current_date;
		}
		
		//echo $current_month;
		//echo "Month ".$month;
		$date_from_int = strtotime($date_from);
		$date_to_int = strtotime($date_to);
		
		
		$start_date_current_month 	= strtotime($year."-".$month."-01");
		
		if($configClass['start_day_in_week'] == "monday")
		{
			$start_date_in_week		= date("N",$start_date_current_month);
		}
		else
		{
			$start_date_in_week		= date("w",$start_date_current_month);	
		}
		$monthArr = array(Text::_('OS_JANUARY'),Text::_('OS_FEBRUARY'),Text::_('OS_MARCH'),Text::_('OS_APRIL'),Text::_('OS_MAY'),Text::_('OS_JUNE'),Text::_('OS_JULY'),Text::_('OS_AUGUST'),Text::_('OS_SEPTEMBER'),Text::_('OS_OCTOBER'),Text::_('OS_NOVEMBER'),Text::_('OS_DECEMBER'));
		?>
        <div id="calendardetailsBackend">
            <div id="cal<?php echo intval($month)?><?php echo $year?>" style="display:<?php echo $display; ?>;" class="<?php echo $mapClass['row-fluid'];?> bookingformdiv">
                <div class="<?php echo $mapClass['span12'];?>">
                    <table width="100%" class="apptable">
                        <tr>
                            <td width="20%" class="headercalendar">
                                <?php
                                if(($date_from1 != "") && ($year == date("Y",$date_from_int)) && ($month == intval(date("m",$date_from_int))))
								{
                                }
                                elseif($year == $current_year && $month == $current_month)
								{
									$real_month = date("m", HelperOSappscheduleCommon::getRealTime());
									$real_year  = date("Y", HelperOSappscheduleCommon::getRealTime());

									if ((int) date("m",$date_from_int) > $real_month || (int) date("Y",$date_from_int) > $real_year)
									{
										?>
										<a href="javascript:prev('<?php echo Uri::root();?>','<?php echo $category; ?>','<?php echo $employee_id;?>','<?php echo $vid;?>','<?php echo $sid;?>','<?php echo $date_from;?>','<?php echo $date_to;?>')" class="applink">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
											  <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
											</svg>
										</a>
									<?php
									}
                                }
								else
								{
                                ?>
									<a href="javascript:prevBackend('<?php echo Uri::root();?>')" class="applink">
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
										  <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
										</svg>										
									</a>
                                <?php
                                }
                                ?>
                            </td>
                            <td width="60%" class="headercalendar">
                                <?php
                                echo $monthArr[$month-1];
                                ?>
                                &nbsp;
                                <?php echo $year;?>
                            </td>
                            <td width="20%" class="headercalendar">
                                <?php
                                if($date_to != "" && $year == date("Y",$date_to_int) && $month == intval(date("m",$date_to_int)))
								{
                                }
								elseif(($year == $current_year + 2) && $month == 12)
								{
                                }else{
                                ?>
                                <a href="javascript:nextBackend('<?php echo Uri::root();?>')" class="applink">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
									  <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
									</svg>
                                </a>
                                <?php
                                }
                                ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <table width="100%" class="apptableContent">
                    <tr>
                        <?php
                        if($configClass['start_day_in_week'] == "sunday")
						{
                        ?>
							<td class="header_calendar">
								<?php echo Text::_('OS_SUN')?>
							</td>
                        <?php
                        }
                        ?>
                        <td class="header_calendar">
                            <?php echo Text::_('OS_MON')?>
                        </td>
                        <td class="header_calendar">
                            <?php echo Text::_('OS_TUE')?>
                        </td>
                        <td class="header_calendar">
                            <?php echo Text::_('OS_WED')?>
                        </td>
                        <td class="header_calendar">
                            <?php echo Text::_('OS_THU')?>
                        </td>
                        <td class="header_calendar">
                            <?php echo Text::_('OS_FRI')?>
                        </td>
                        <td class="header_calendar">
                            <?php echo Text::_('OS_SAT')?>
                        </td>
                        <?php
                        if($configClass['start_day_in_week'] == "monday")
						{
                        ?>
							<td class="header_calendar">
								<?php echo Text::_('OS_SUN')?>
							</td>
                        <?php
                        }
                        ?>
                    </tr>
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
                            <td>
                            </td>
						<?php
                        }
                        $j = $start_date_in_week-1;
                        for($i=1;$i<=$number_days_in_month;$i++)
						{
                            $j++;

                            //check to see if today
                            $today = strtotime($current_year."-".$current_month."-".$current_date);
                            $checkdate = strtotime($year."-".$month."-".$i);
                            //echo $today."-".$checkdate;
                            //echo "<BR />";
                            if($today > $checkdate)
                            {
                                $classname = $configClass['calendar_inactivate_style'];
                                $show_link = 0;
                            }
                            elseif(($date_from != "") && ($date_from_int > $checkdate))
                            {
                                $classname = $configClass['calendar_inactivate_style'];
                                $show_link = 0;
                            }
                            elseif(($date_to != "") && ($date_to_int < $checkdate))
                            {
                                $classname = $configClass['calendar_inactivate_style'];
                                $show_link = 0;
                            }
							else
							{
                                $show_link = 1;
                                if($configClass['disable_calendar_in_off_date'] == 1)
                                {
                                    if(($i == $current_date) && ($month == $current_month) && ($year == $current_year))
                                    {
                                        $classname = $configClass['calendar_currentdate_style'];
                                    }
                                    elseif(OSBHelper::isOffDay($checkdate))
                                    {
                                        $classname = $configClass['calendar_inactivate_style'];
                                        $show_link = 0;
                                    }
                                    else
                                    {
                                        $classname = $configClass['calendar_normal_style'];
                                    }
                                }
                                else
                                {
                                    if(($i == $current_date) && ($month == $current_month) && ($year == $current_year))
                                    {
                                        $classname = $configClass['calendar_currentdate_style'];
                                    }
                                    elseif(($i == $select_day) && ($month == $select_month) && ($year == $select_year))
                                    {
                                        $classname = $configClass['calendar_activate_style'];
                                    }
                                    else
                                    {
                                        $classname = $configClass['calendar_normal_style'];
                                    }
                                }
                            }

                            if($i < 9)
                            {
                                $i1 = "0".$i;
                            }else{
                                $i1 = $i;
                            }
							if($show_link == 1)
							{
								$onclick = "onclick=\"javascript:loadWeeklyCalendar('".Uri::root()."',".$year.",".$month.",'".$i1."');\"";
							}else{
								$onclick = "";
							}
							if(date("w",strtotime($year. "-". $month ."-".$i1)) == 0 || date("w",strtotime($year. "-". $month ."-".$i1)) == 6)
							{
								$extraClass = "weekend";
							}
							elseif((int) date("d",strtotime($year. "-". $month ."-".$i1)) == (int)date("d") && (int) date("m",strtotime($year. "-". $month ."-".$i1)) == (int)date("m") && (int) date("Y",strtotime($year. "-". $month ."-".$i1)) == (int)date("Y"))
							{
								$extraClass = "today";
							}
							else
							{
								$extraClass = "";
							}
                            ?>
                            <td id="td_cal_<?php echo $i1?>" class="<?php echo $extraClass;?>" align="center" style="padding:0px !important;padding-bottom:3px !important;padding-top:3px !important;">
                                <div class="buttonpadding10" style="" id="a<?php echo $year?><?php echo $month?><?php echo $i1;?>" <?php echo $onclick;?>>
									<?php
									if($i > 9)
									{
										echo $i;
									}
									else
									{
										echo "0".$i;
									}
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
            </div>
        </div>
		
		<?php
	}
}
?>
