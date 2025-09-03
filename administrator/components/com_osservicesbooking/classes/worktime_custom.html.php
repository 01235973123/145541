<?php

/*------------------------------------------------------------------------
# worktime_custom.html.php - Ossolution Services Booking
# ------------------------------------------------------------------------
# author    Ossolution team
# copyright Copyright (C) 2024 joomdonation.com. All Rights Reserved.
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
use Joomla\CMS\Version;

class HTML_OSappscheduleWorktimecustom{
	/**
	 * Extra field list HTML
	 *
	 * @param unknown_type $option
	 * @param unknown_type $rows
	 * @param unknown_type $pageNav
	 * @param unknown_type $lists
	 */
	static function worktimecustom_list($option,$rows,$pageNav,$lists)
	{
		global $mainframe,$_jversion,$configClass;
		
		HTMLHelper::_('behavior.multiselect');
		
		ToolBarHelper::title(Text::_('OS_MANAGE_WORKTIMECUSTOM'),'clock');
		ToolBarHelper::addNew('worktimecustom_add');
		if(count($rows) > 0){
			ToolBarHelper::editList('worktimecustom_edit');
			ToolBarHelper::deleteList(Text::_('OS_ARE_YOU_SURE_TO_REMOVE_ITEMS'),'worktimecustom_remove');
		}
		ToolbarHelper::custom('cpanel_list','featured.png', 'featured_f2.png',Text::_('OS_DASHBOARD'),false);

		if(OSBHelper::isJoomla4())
		{
			Factory::getApplication()->getDocument()->getWebAssetManager()
					->useScript('table.columns')
					->useScript('multiselect');
		}
		?>
		<form method="POST" action="index.php?option=<?php echo $option; ?>&task=worktimecustom_list" name="adminForm" id="adminForm">
			<div class="js-stools clearfix">
				<div class="<?php echo $rowFluidClass; ?>">
					<div class="<?php echo $span12Class; ?> js-stools-container-bar">
						<div class="btn-wrapper btn-group">
							<div class="input-group input-append">
								<input type="text" class="<?php echo $mapClass['input-medium']; ?> search-query form-control ilarge" placeholder="<?php echo Text::_('OS_SEARCH');?>"	name="keyword" value="<?php echo  $lists['keyword']; ?>" />
								<?php echo $lists['filter_state'];?>
								<button class="btn btn-primary hasTooltip" title="" type="submit" data-original-title="<?php echo Text::_('OS_SEARCH');?>">
									<i class="icon-search"></i>
								</button>
								<button class="btn btn-warning" onclick="this.form.keyword.value='';this.form.filter_state.value='';this.form.submit();"><?php echo Text::_('OS_RESET');?></button>
								
							</div>
						</div>
					</div>
				</div>
			</div>
			<table class="adminlist table table-striped" width="100%">
				<thead>
					<tr>
						<th width="2%" style="text-align:center;">#</th>
						<th width="3%" style="text-align:center;">
							<input type="checkbox" name="checkall-toggle" value="" title="<?php echo Text::_('JGLOBAL_CHECK_ALL'); ?>" onclick="Joomla.checkAll(this)" />
						</th>
						<th width="35%">
							<?php echo Text::_('OS_REASON');?>
						</th>
						<th width="10%" style="text-align:left;">
							<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_FROM'), 'worktime_date', @$lists['order_Dir'], @$lists['order'] ); ?>
						</th>
						<th width="10%" style="text-align:left;">
							<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_TO'), 'worktime_date_to', @$lists['order_Dir'], @$lists['order'] ); ?>
						</th>
						<th width="15%">
							<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_WORKTIME_START_TIME'), 'start_time', @$lists['order_Dir'], @$lists['order'] ); ?>
						</th>
						<th width="15%">
							<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_WORKTIME_END_TIME'), 'end_time', @$lists['order_Dir'], @$lists['order'] ); ?>
						</th>
						<th width="10%" style="text-align:center;">
							<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_IS_DAY_OFF'), '	is_day_off', @$lists['order_Dir'], @$lists['order'] ); ?>
						</th>
						<th width="5%" style="text-align:center;">
							<?php echo HTMLHelper::_('grid.sort',   Text::_('OS_ID'), 'id', @$lists['order_Dir'], @$lists['order'] ); ?>
						</th>
					</tr>
				</thead>
				<tfoot>
					<tr>
						<td width="100%" colspan="9" style="text-align:center;">
							<?php
								echo $pageNav->getListFooter();
							?>
						</td>
					</tr>
				</tfoot>
				<tbody>
				<?php
				$k = 0;
				for ($i=0, $n=count($rows); $i < $n; $i++) {
					$row = $rows[$i];
					$checked = HTMLHelper::_('grid.id', $i, $row->id);
					$link 		= Route::_( 'index.php?option='.$option.'&task=worktimecustom_edit&cid[]='. $row->id );
					$is_day_off = ($row->is_day_off)? Text::_('OS_YES'):Text::_('OS_NO'); 
				?>
					<tr class="<?php echo "row$k";?>">
						<td align="center" style="text-align:center;"><?php echo $pageNav->getRowOffset( $i ); ?></td>
						<td align="center" style="text-align:center;"><?php echo $checked; ?></td>
						<td align="left">
							<a href="<?php echo $link; ?>">
								<?php echo $row->reason;?>
							</a>
						</td>
						<td align="center" style="text-align:left;"><a href="<?php echo $link; ?>"><?php echo Text::_($row->worktime_date); ?></a></td>
						<td align="center" style="text-align:left;"><a href="<?php echo $link; ?>"><?php echo Text::_($row->worktime_date_to); ?></a></td>
						<td align="center" style="text-align:left;"><?php echo date($configClass['time_format'],strtotime($row->worktime_date." ".$row->start_time)); ?> </td>
						<td align="center" style="text-align:left;"><?php echo date($configClass['time_format'],strtotime($row->worktime_date." ".$row->end_time)); ?></td>
						<td align="center" style="text-align:center;"><?php echo $is_day_off?></td>
						<td align="center" style="text-align:center;"><?php echo $row->id; ?></td>
					</tr>
				<?php
					$k = 1 - $k;	
				}
				?>
				</tbody>
			</table>
			<input type="hidden" name="option" value="<?php echo $option; ?>" />
			<input type="hidden" name="task" value="worktimecustom_list" />
			<input type="hidden" name="boxchecked" value="0" />
			<input type="hidden" name="filter_order" value="<?php echo $lists['order'];?>" />
			<input type="hidden" name="filter_order_Dir" value="<?php echo $lists['order_Dir'];?>" />
		</form>
		<?php
	}
	
	
	/**
	 * Agent field
	 *
	 * @param unknown_type $option
	 * @param unknown_type $row
	 * @param unknown_type $lists
	 */
	static function worktimecustom_modify($option,$row,$lists,$services)
	{
		global $mainframe, $_jversion, $jinput, $mapClass;
		$db = Factory::getDbo();
		$version 	= new Version();
		$_jversion	= $version->RELEASE;		
		$mainframe 	= Factory::getApplication();
		$jinput->set( 'hidemainmenu', 1 );
		if ($row->id){
			$title = ' <small><small>['.Text::_('OS_EDIT').']</small></small>';
		}else{
			$title = ' <small><small>['.Text::_('OS_NEW').']</small></small>';
		}
		ToolBarHelper::title(Text::_('OS_WORKTIME').$title,'clock');
		ToolBarHelper::save('worktimecustom_save');
		ToolBarHelper::apply('worktimecustom_apply');
		ToolBarHelper::cancel('worktimecustom_cancel');
		if(OSBHelper::isJoomla4())
		{
			$extraClass = " joomla4customworkingtime";
		}
		?>
		<form method="POST" action="index.php" name="adminForm" id="adminForm" enctype="multipart/form-data">
			<table class="admintable <?php echo $extraClass;?>">
				<tr>
					<td class="key"><?php echo Text::_('OS_REASON'); ?>: </td>
					<td >
						<input type="text" class="<?php echo $mapClass['input-large'];?>" name="reason" value="<?php echo $row->reason?>" />
					</td>
				</tr>
				<tr>
					<td class="key"><?php echo Text::_('OS_DATE_FROM'); ?>: </td>
					<td >
						<?php echo HTMLHelper::_('calendar',$row->worktime_date,'worktime_date','worktime_date','%Y-%m-%d','class="form-select required" readonly="readonly" ');?>
						<div id="worktime_date_invalid" style="display: none; color: red;"><?php echo Text::_('OS_THIS_FIELD_IS_REQUIRED')?></div>
					</td>
				</tr>
				<tr>
					<td class="key"><?php echo Text::_('OS_DATE_TO'); ?>: </td>
					<td >
						<?php echo HTMLHelper::_('calendar',$row->worktime_date_to,'worktime_date_to','worktime_date_to','%Y-%m-%d','class="form-select required" readonly="readonly" ');?>
						<div id="worktime_date_invalid" style="display: none; color: red;"><?php echo Text::_('OS_THIS_FIELD_IS_REQUIRED')?></div>
					</td>
				</tr>
				<tr>
					<td class="key"><?php echo Text::_('OS_WORKTIME_START_TIME'); ?>: </td>
					<td >
						<?php echo $lists['start_time_hour'];?>:<?php echo $lists['start_time_minutes'];?>
					</td>
				</tr>
				
				<tr>
					<td class="key"><?php echo Text::_('OS_WORKTIME_END_TIME'); ?>: </td>
					<td >
						<?php echo $lists['end_time_hour'];?>:<?php echo $lists['end_time_minutes'];?>
					</td>
				</tr>
				<tr>
					<td class="key"><?php echo Text::_('OS_IS_DAY_OFF'); ?>: </td>
					<td width="80%">
						<?php
						if($row->is_day_off == 1){
							$checked = "checked";
						}else{
							$checked = "";
						}
						?>
						<input type="checkbox" name="is_day_off" id="is_day_off" <?php echo $checked?> value="<?php echo $row->is_day_off?>" onclick="javascript:changeValue('is_day_off');" />
					</td>
				</tr>
			</table>
			<input type="hidden" name="option" value="<?php echo $option?>" />
			<input type="hidden" name="task" value="" />
			<input type="hidden" name="id" value="<?php echo (int) $row->id?>" />
		</form>
		<script type="text/javascript">
			jQuery(document).ready(function(){
				jQuery('.required').each( function(){
					jQuery(this).change( function(){
						if(this.value != '')jQuery('#' + this.id + "_invalid").css('display','none');
					});
				})
			})
		</script>
		<?php
	}
}
?>
