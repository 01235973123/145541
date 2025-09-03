<?php
/*------------------------------------------------------------------------
# default.php - OSB Search
# ------------------------------------------------------------------------
# author    Dang Thuc Dam
# copyright Copyright (C) 2024 joomdonation.com. All Rights Reserved.
# @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or Later
# Websites: http://www.joomdonation.com
# Technical Support:  Forum - http://www.joomdonation.com/forum.html
*/

/** ensure this file is being included by a parent file */
defined('_JEXEC') or die('Restricted access');
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Language\Text;
?>
<div class="<?php echo $mapClass['row-fluid']; ?> modosbsearch<?php echo $moduleclass_sfx; ?>">
	<div class="<?php echo $mapClass['span12']; ?>">
		<form method="post" name="osbsearchform<?php echo $moduleId;?>" id="osbsearchform<?php echo $moduleId;?>" action="<?php echo Route::_('index.php?option=com_osservicesbooking&task=default_layout&Itemid='.$itemid);?>" class="form-horizontal">
			<div class="<?php echo $mapClass['row-fluid']; ?>" id="osbsearchmodule">
				<div class="<?php echo $mapClass['span12']; ?>">
					<?php 
					if($show_venue == 1){
					?>
						<div class="<?php echo $mapClass['row-fluid']; ?>">
							<div class="<?php echo $mapClass['span12']; ?>">
								<?php echo JText::_('OS_VENUE');?>
							</div>
						</div>
						<div class="<?php echo $mapClass['row-fluid']; ?>">
							<div class="<?php echo $mapClass['span12']; ?>">
								<?php echo $lists['venue'];?>
							</div>
						</div>
					<?php } ?>
					<?php 
					if($show_category == 1){
					?>
						<div class="<?php echo $mapClass['row-fluid']; ?>">
							<div class="<?php echo $mapClass['span12']; ?>">
								<?php echo JText::_('OS_CATEGORY');?>
							</div>
						</div>
						<div class="<?php echo $mapClass['row-fluid']; ?>">
							<div class="<?php echo $mapClass['span12']; ?>">
								<?php echo $lists['category'];?>
							</div>
						</div>
					<?php } ?>
					<?php
					if($show_service == 1){
						?>
						<div class="<?php echo $mapClass['row-fluid']; ?>">
							<div class="<?php echo $mapClass['span12']; ?>">
								<?php echo JText::_('OS_SERVICE');?>
							</div>
						</div>
						<div class="<?php echo $mapClass['row-fluid']; ?>">
							<div class="<?php echo $mapClass['span12']; ?>">
							<?php echo $lists['service'];?>
							</div>
						</div>
					<?php } ?>
					<?php 
					if($show_employee == 1){
					?>
						<div class="<?php echo $mapClass['row-fluid']; ?>">
							<div class="<?php echo $mapClass['span12']; ?>">
								<?php echo JText::_('OS_EMPLOYEE');?>
							</div>
						</div>
						<div class="<?php echo $mapClass['row-fluid']; ?>">
							<div class="<?php echo $mapClass['span12']; ?>">
								<?php echo $lists['employee'];?>
							</div>
						</div>
					<?php } ?>
				</div>
			</div>
			<?php 
			if($show_date == 1){
			?>
				<div class="<?php echo $mapClass['row-fluid']; ?>">
					<div class="<?php echo $mapClass['span12']; ?>">
						<?php echo JText::_('OS_SELECT_DATE');?>
					</div>
				</div>
				<div class="<?php echo $mapClass['row-fluid']; ?>">
					<div class="<?php echo $mapClass['span12']; ?>">
						<?php 
						echo JHtml::_('calendar',$jinput->get('selected_date','','string'),'selected_date','selected_date_'.$moduleId,'%d-%m-%Y',array("class" => "input-small"));
						?>
					</div>
				</div>
			<?php } ?>
			<div class="<?php echo $mapClass['row-fluid']; ?>">
				<div class="<?php echo $mapClass['span12']; ?>">
					<button class="btn btn-success" onClick="javascript:submitOsbSearchForm('<?php echo $moduleId;?>',<?php echo $require_select;?>); return false;" /><?php echo JText::_('OS_SUBMIT');?></button>
				</div>
			</div>
			<input type="hidden" name="option" value="com_osservicesbooking" />
			<input type="hidden" name="task" value="" />
			<input type="hidden" name="live_site" id="live_site" value="<?php echo Uri::root();?>" />
			<input type="hidden" name="show_category" id="show_category" value="<?php echo $show_category;?>" />
			<input type="hidden" name="show_venue" id="show_venue" value="<?php echo $show_venue;?>" />
			<input type="hidden" name="show_employee" id="show_employee" value="<?php echo $show_employee;?>" />
			<input type="hidden" name="show_service" id="show_service" value="<?php echo $show_service;?>" />
			<input type="hidden" name="show_date" id="show_date" value="<?php echo $show_date;?>" />

			<input type="hidden" name="venue_required" id="venue_required" value="<?php echo Text::_('OS_PLEASE_SELECT_VENUE')?>" />
			<input type="hidden" name="service_required" id="service_required" value="<?php echo Text::_('OS_PLEASE_SELECT_SERVICE')?>" />
			<input type="hidden" name="category_required" id="category_required" value="<?php echo Text::_('OS_PLEASE_SELECT_CATEGORY')?>" />
			<input type="hidden" name="employee_required" id="employee_required" value="<?php echo Text::_('OS_PLEASE_SELECT_EMPLOYEE')?>" />
			<input type="hidden" name="date_required" id="date_required" value="<?php echo Text::_('OS_PLEASE_ENTER_SPECIFIC_DATE')?>" />
		</form>
	</div>
</div>