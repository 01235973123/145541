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

jimport('joomla.application.component.controlleradmin');

class CreativeContactFormControllerTemplates extends JControllerAdmin
{
	/**
	 * Constructor.
	 *
	 * @param	array	$config	An optional associative array of configuration settings.
	 *
	 * @return	ContactControllerContacts
	 * @see		JController
	 * @since	1.6
	 */
	public function __construct($config = array())
	{
		parent::__construct($config);
	}


	/**
	 * Proxy for getModel.
	 *
	 * @param	string	$name	The name of the model.
	 * @param	string	$prefix	The prefix for the PHP class name.
	 *
	 * @return	JModel
	 * @since	1.6
	 */
	public function getModel($name = 'template', $prefix = 'creativeContactFormModel', $config = array('ignore_request' => true))
	{
		$model = parent::getModel($name, $prefix, $config);

		return $model;
	}

	// version 4.6.3 cor
	public function export() {
		$pks   = $this->input->post->get('cid', array(), 'array');

		// echo 'sssssss';

		// Get the model
		$model = $this->getModel();

		$model->export($pks);
	}

	// version 4.6.3 cor
	public function import()
	{
		$file = JFactory::getApplication()->input->files->get("file");

		if (!empty($file))
		{
			if (isset($file['name']))
			{
				// Get the model
				$model = $this->getModel();
				$model->import();
			}
			else
			{
				$msg = JText::_('COM_CREATIVECONTACTFORM_PLEASE_CHOOSE_A_VALID_TEMPLATE_FILE');
				$this->setRedirect('index.php?option=com_creativecontactform&view=templates&layout=import', $msg);
			}
		}
		else
		{
			$this->setRedirect('index.php?option=com_creativecontactform&view=templates&layout=import');
		}
	}
}
