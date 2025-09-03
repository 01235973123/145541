<?php
use Joomla\CMS\Router\Route;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Filesystem\File;
use Joomla\CMS\Filesystem\Folder;
use Joomla\CMS\HTML\HTMLHelper;
?>
<form method="POST" action="<?php echo Route::_('index.php?option=com_osservicesbooking&task=default_employeeworks&Itemid='.$jinput->getInt('Itemid'))?>" name="ftForm">
	<table width="100%" class="table table-stripped">
		<tr>
			<td width="30%">
				<div class="osbheading">
					<?php echo Text::_('OS_MY_WORKKING_LIST');?>
				</div>
			</td>
			<td	width="70%" class="alignright">
				<input type="button" class="btn btn-danger" value="<?php echo Text::_('OS_EXPORT_WORK_TO_CSV')?>" title="<?php echo Text::_('OS_EXPORT_WORK_TO_CSV')?>" onclick="javascript:exportCSV()"/>
				<?php
				if($configClass['employee_change_availability'] == 1)
				{
					?>
					<input type="button" class="btn btn-info" value="<?php echo Text::_('OS_AVAILABILITY_STATUS')?>" title="<?php echo Text::_('OS_AVAILABILITY_STATUS')?>" onclick="javascript:workingavailabilitystatus('<?php echo Uri::root()?>','<?php  echo $jinput->getInt('Itemid',0)?>')"/>
					<?php
				}
				?>
				<a href="<?php echo Route::_('index.php?option=com_osservicesbooking&task=calendar_employee&Itemid='.$jinput->getInt('Itemid',0));?>" class="btn btn-primary" title="<?php echo Text::_('OS_GO_TO_MY_WORKING_CALENDAR')?>"><?php echo Text::_('OS_MY_WORKING_CALENDAR')?></a>
				<?php
				if(($configClass['integrate_gcalendar'] == 1) and (Folder::exists(JPATH_ROOT.DS."Zend")) and ($employee->gcalendarid != "")){
					?>
					<input type="button" class="btn btn-info" value="<?php echo Text::_('OS_MY_GCALENDAR')?>" title="<?php echo Text::_('OS_MY_GCALENDAR')?>" onclick="javascript:gcalendar('<?php echo Uri::root()?>','<?php  echo $jinput->getInt('Itemid',0)?>')"/>
					<?php
				}
				?>
			</td>
		</tr>
		<tr>
			<td width="100%" colspan="2">
				<div style="float:left;padding-right:10px;">
					<?php echo $lists['filter_service']; ?>
				</div>
				<div style="float:left;padding-right:10px;">
				<?php echo HTMLHelper::_('calendar',$jinput->get('date1','','string'), 'date1', 'date1', '%Y-%m-%d', array('class'=> $inputMediumClass,  'maxlength'=>'19','placeholder' => Text::_('OS_WORK_FROM'))); ?>
				</div>
				<div style="float:left;padding-right:10px;">
				<?php echo HTMLHelper::_('calendar',$jinput->get('date2','','string'), 'date2', 'date2', '%Y-%m-%d', array('class'=> $inputMediumClass,  'maxlength'=>'19' ,'placeholder' => Text::_('OS_WORK_TO'))); ?>
				</div>
				<div style="float:left;">
				<button onClick="javascript:submitFilterForm();" title="<?php echo Text::_('OS_FILTER');?>" class="btn btn-primary">
					<?php echo Text::_('OS_FILTER');?>
				</button>
				</div>
			</td>
		</tr>
		<?php
		if(count($rows) > 0){
		?>
		<tr>
			<td width="100%" style="padding-top:20px;" colspan="2">
				<table width="100%" id="employewordstable">
					<thead>
						<tr>
							<td width="3%" class="osbtdheader hidden-phone">
								#
							</td>
							<td width="15%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_SERVICE_NAME');?>
							</td>
							<td width="10%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_DATE');?>
							</td>
							<td width="10%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_START');?>
							</td>
							<td width="10%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_END');?>
							</td>
							<td width="15%" class="osbtdheader hidden-phone">
								<?php echo Text::_('OS_CUSTOMER');?>
							</td>
						</tr>
					</thead>
					<tbody>
						<?php
						for($i=0;$i<count($rows);$i++)
						{
							$row = $rows[$i];
							
							$bgcolor = OSBHelper::generateBackgroundColor($i);
							$config = new JConfig();
							$offset = $config->offset;
							date_default_timezone_set($offset);
							?>
							<tr>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="">
									<?php echo $i + 1;?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_SERVICE_NAME');?>">
									<?php echo OSBHelper::getLanguageFieldValue($row,'service_name');?>
									<?php
									if (Factory::getUser()->authorise('osservicesbooking.orders', 'com_osservicesbooking')) 
									{
										?>
										<a href="<?php echo Uri::root();?>index.php?option=com_osservicesbooking&task=ajax_removeOrderItem&id=<?php echo $row->id;?>&Itemid=<?php echo $jinput->getInt('Itemid', 0);?>" title="<?php echo Text::_('OS_CANCEL_ORDER_ITEM');?>">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-square-fill" viewBox="0 0 16 16">
											  <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm3.354 4.646L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 1 1 .708-.708z"/>
											</svg>
										</a>
										<?php
									}
									?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_DATE');?>">
									<?php 
										echo OSBHelper::showDate($row->start_time);
										date_default_timezone_set($offset);  
									?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_START');?>">
									<?php echo date($configClass['time_format'],$row->start_time);?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_END');?>">
									<?php echo date($configClass['time_format'],$row->end_time);?>
								</td>
								<td class="td_data" style="background-color:<?php echo $bgcolor?>;" data-label="<?php echo Text::_('OS_CUSTOMER');?>">
									<?php if($row->order_salutation != "") { echo Text::_($row->order_salutation)." "; } 
									if($row->order_first_name != "") { echo $row->order_first_name." "; }
									echo $row->order_name; 
									if($row->order_phone != ""){
										echo "(".$row->order_phone.")";
									}
									?>
									<BR />
									<strong><?php echo Text::_('OS_EMAIL');?></strong>:&nbsp;<a href="mailto:<?php echo $row->order_email;?>" target="_blank"><?php echo $row->order_email;?></a>
									<BR />
									<strong><?php echo Text::_('OS_ADDRESS');?></strong>:&nbsp;
									<?php echo $row->order_address;
									if($row->order_address != "")
									{
										echo ", ";
									}
									if($row->order_city != "")
									{
										echo $row->order_city;
									}
									if($row->order_state != "")
									{
										echo ", ".$row->order_state;
									}

									if($row->order_notes != "")
									{
										?>
										<BR />
										<strong><?php echo Text::_('OS_NOTES');?></strong>:&nbsp; <?php echo $row->order_notes; ?>
										<?php
									}
									?>
								</td>
							</tr>
							<?php
						}
						?>
					</tbody>
					<tfoot>
						<tr>
							<td width="100%" colspan="6" style="text-align:center;">
								<?php
									echo $pageNav->getListFooter();
								?>
								
							</td>
						</tr>
					</tfoot>
				</table>
			</td>
		</tr>
		<?php
		}else{
		?>
		<tr>
			<td width="100%" align="center" style="padding:20px;" colspan="2">
				<strong><?php echo Text::_('OS_NO_WORK');?></strong>
			</td>
		</tr>
		<?php
		}
		?>
	</table>
	<?php
	if($configClass['footer_content'] != ""){
		?>
		<div class="osbfootercontent">
			<?php echo $configClass['footer_content'];?>
		</div>
		<?php
	}
	?>
	<input type="hidden" name="option" value="com_osservicesbooking"  />
	<input type="hidden" name="task" value="default_employeeworks" />
	<input type="hidden" name="Itemid" value="<?php echo $jinput->getInt('Itemid',0);?>" />
</form>
<script type="text/javascript">
<?php
if($configClass['bootstrap_version'] == 1){
?>
jQuery(".icon-calendar").removeClass("icon-calendar").addClass("fa fa-calendar");
<?php } ?>

function exportCSV()
{
	document.ftForm.task.value = 'default_employeeworksexport';
	document.ftForm.submit();
}
function submitFilterForm()
{
	document.ftForm.task.value = 'default_employeeworks';
	document.ftForm.submit();
}
</script>