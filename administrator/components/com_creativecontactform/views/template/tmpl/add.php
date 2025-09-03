<?php 
/**
 * Joomla! component Creative Contact Form
 *
 * @version $Id: 2012-04-05 14:30:25 svn $
 * @author creative-solutions.net
 * @package Creative Contact Form
 * @subpackage com_creativecontactform
 * @license GNU/GPL
 *
 */

// no direct access
defined('_JEXEC') or die('Restircted access');

if(!J4) {
	JHtml::_('behavior.formvalidation');
	JHtml::_('behavior.tooltip');
}
else {
	$wa = $this->document->getWebAssetManager();
	$wa->useScript('keepalive')
		->useScript('form.validate');
}
JHtml::_('formbehavior.chosen', 'select');
?>
<script type="text/javascript">
<?php if(!J4) {?>
Joomla.submitbutton = function(task) {
	var form = document.adminForm;
	if (task == 'template.cancel') {
		submitform( task );
	}
	else {
		if (form.name.value != ""){
			form.name.style.border = "1px solid green";
		} 
		
		if (form.name.value == ""){
			form.name.style.border = "1px solid red";
			form.name.focus();
		} 
		else {
			submitform( task );
		}
	}
	
}
<?php }?>
</script>
<?php if(true) {?>

<form action="<?php echo JRoute::_('index.php?option=com_creativecontactform&layout=add&id='.(int) $this->item->id); ?>" method="post" name="adminForm" id="adminForm" class="form-validate form-horizontal">
	<div class="row-fluid">
		<!-- Begin Newsfeed -->
		<div class="span10 form-horizontal">
			<fieldset>
				<div class="tab-content">
					<div class="tab-pane active" id="details">
						<div class="control-group">
							<?php foreach($this->form->getFieldset() as $field): ?>
								<div class="control-label" <?php if(J4){ echo 'title="'.JText::_($field->description).'"';} ?>><?php echo $field->label;?></div>
								<div class="controls"><?php echo $field->input;?></div>
								<div style="clear: both;height: 8px;">&nbsp;</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</fieldset>
		</div>
	</div>
<input type="hidden" name="task" value="template.add" />
<?php echo JHtml::_('form.token'); ?>
</form>
<?php include (JPATH_BASE.'/components/com_creativecontactform/helpers/footer.php'); ?>
<?php }?>
<style>
<?php if(J4){?>
.form-control, .custom-select {
    max-width: 440px !important;
}
.chosen-container.chosen-container-single .chosen-single {
	width: 440px !important;
}
<?php }?>
</style>
