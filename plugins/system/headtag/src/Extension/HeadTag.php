<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.metarobots
 *
 * @copyright   (C) 2007 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Joomla\Plugin\System\HeadTag\Extension;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\DispatcherInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Joomla! System Logging Plugin.
 *
 * @since  1.5
 */
final class HeadTag extends CMSPlugin
{
    protected $app;
    private $_menu = null;
    private $_usergroup = null;
    private $_accesslevel = null;
    private $_tagparser = null;
    private $_afterrender = null;
    private $_wa = null;
    private $_scriptCounter = 0;
    private $_styleCounter = 0;

    public function __construct(
        DispatcherInterface $dispatcher,
        array $config
    ) {
        parent::__construct($dispatcher, $config);
        $this->app = Factory::getApplication();
        if(!$this->app->isClient('site')) {
            return true;
        }
        $this->_menu = $this->app->getMenu();
        $user = $this->app->getIdentity();
        $this->_usergroup = $user->getAuthorisedGroups();
        $this->_accesslevel = $user->getAuthorisedViewLevels();
        $this->_afterrender = $this->params->get('afterrender', 0);
    }
    
        
    function onBeforeCompileHead() 
    {
        if(!$this->app->isClient('site')) {
            return true;
        }
        $doc = $this->app->getDocument();
        if ($doc->getType() != 'html') {
            return true;
        }
        $this->_wa = $doc->getWebAssetManager();
        $this->_ruleMenuItem();
        $this->_ruleUserGroup();
        $this->_ruleAccessLevel();
    }

    function onContentPrepare($context, &$article, &$params, $page = 0) 
    {
        if(!$this->app->isClient('site')) {
            return true;
        }
        $doc = $this->app->getDocument();
        if (!$this->_afterrender || $doc->getType() != 'html') {
            return true;
        }
        $this->_wa = $doc->getWebAssetManager();
        $this->_setupTagParser();
        $article->text = $this->_scanContent($article->text??'');
    }

    // I thought I'd re-scan the entire page after rendering, but it's a bad idea - it's only here for reference
    // function onAfterRender()
    // {
    //     if($this->app->isClient('administrator')) {
    //         return true;
    //     }
    //     $doc = $this->app->getDocument();
    //     if (!$this->_afterrender || $doc->getType() != 'html') {
    //         return true;
    //     }
    //     $this->_setupTagParser();
    //     $body = $this->app->getBody();
    //     if (strpos($body, '{headtag:') !== false) {
    //         $body = $this->_scanContent($body);
    //         $this->app->setBody($body);
    //     }
    // }

    private function _ruleMenuItem() {
        $activemenu = $this->_menu->getActive();
        if(!is_object($activemenu)) {
            return;
        }
        $parents = ($activemenu->level > 1) ? $this->_getParents($activemenu) : array($activemenu->id);
        foreach ((array) $this->params->get('menuitem') as $rule) {
            if (
                property_exists($rule,'menuitem') && 
                is_array($rule->menuitem) &&
                (
                    property_exists($rule, 'children') && 
                    (int) $rule->children == 1 && 
                    array_intersect($parents, $rule->menuitem)
                ) ||
                in_array($activemenu->id, $rule->menuitem)
            ) {
                $this->_headtag($rule);
            }
        }
    }

    private function _ruleUserGroup() {
        foreach ((array) $this->params->get('usergroup') as $rule) {
            if (property_exists($rule,'usergroup') && array_intersect($this->_usergroup, $rule->usergroup)) {
                $this->_headtag($rule);
            }
        }
    }

    private function _ruleAccessLevel() {
        foreach ((array) $this->params->get('accesslevel') as $rule) {
            if (property_exists($rule,'accesslevel') && array_intersect($this->_accesslevel, $rule->accesslevel)) {
                $this->_headtag($rule);
            }
        }
    }

    private function _getParents($item) {
        $parents = array($item->id);
        while ($item->level > 1) {
            $item = $this->_menu->getItem($item->parent_id);
            $parents[] = $item->id;
        }
        return $parents;
    }

    private function _setupTagParser() {
        if (is_null($this->_tagparser)) {
            $this->_tagparser = TagParser::getInstance('headtag', array('alternateclose' => 'headtag'));
        }
    }

    private function _scanContent($body) {
        $cmd = $this->app->input->getCmd('option');
        $tagarray = array('scriptdeclaration', 'script', 'styledeclaration', 'stylesheet', 'customtag');
        foreach ($tagarray as $type) {
            $this->_tagparser->setIdentifier('headtag:' . $type)->resetTags()->parse($body);
            foreach ($this->_tagparser->tags as $tag) {
                $body = $this->_scanContentTag($tag,$type,$cmd,$body);
            }
        }
        return $body;
    }
    
    private function _scanContentTag($tag,$type,$cmd,$body) {
        $accesslevels = $tag->getParam('accesslevel', false);
        $usergroups = $tag->getParam('usergroup', false);
        $framework = $tag->getParam('loadframework','');
        if (
                ($accesslevels && array_intersect((array)$this->_accesslevel, explode(',', $accesslevels))) || 
                ($usergroups && array_intersect($this->_usergroup, explode(',', $usergroups))) ||
                (!$accesslevels && !$usergroups)
        ) {
            $rule = $this->_buildRule($type, $tag);
            if (!($this->params->get('omitsearch', 1) && in_array($cmd, array('com_finder', 'com_search')))) { // scrub
                $this->_loadJHtml($framework);
                $this->_headtag($rule);
            }
        }
        if (!is_null($tag)) {
            $body = $tag->replace($body, '');
        }
        return $body;
    }

    private function _buildRule($type, $tag) {
        $rule = new \stdClass();
        $rule->type = $type;
        $rule->script_stylesheet = $tag->content;
        $rule->declaration_custom = $tag->content;
        $rule->attribs = array();
        $rule->options = array();
        if ($tag->getParam('defer', false)) {
            $rule->attribs['defer'] = 'defer';
        }
        if ($tag->getParam('async', false)) {
            $rule->attribs['async'] = 'async';
        }
        if ($tag->getParam('mediaversion',false)) {
            $rule->options['version'] = 'auto';
        }        
        // if ($conditional = $tag->getParam('conditional',false) || strlen(trim($rule->conditional??''))?$rule->conditional:false) {
        if ($conditional = $tag->getParam('conditional',false)) {
            // $rule->options['conditional'] = $conditional?:$rule->conditional;
            $rule->options['conditional'] = $conditional?:false;
        }
        return $rule;
    }

    private function _headtag($rule) {
        if (property_exists($rule, 'disabled') && $rule->disabled) {
            return;
        }
        $doc = $this->app->getDocument();
        $types = array('scriptdeclaration' => 'addScriptDeclaration', 'styledeclaration' => 'addStyleDeclaration', 'customtag' => 'addCustomTag');
        if(property_exists($rule,'mediaversion') && $rule->mediaversion) { $rule->options['version'] = 'auto'; }
        if(strlen(trim($rule->loadframework??''))) { $this->_loadJHtml($rule->loadframework); }
        switch ($rule->type) {
            case 'script':
                if(isset($rule->script_options) && in_array('async',$rule->script_options)) { $rule->attribs['async'] = 'async'; }
                if(isset($rule->script_options) && in_array('defer',$rule->script_options)) { $rule->attribs['defer'] = 'defer'; }
                if(isset($rule->conditional) && $rule->conditional) { $rule->options['conditional'] = $rule->conditional; }
                $this->_addScript($rule->script_stylesheet, (isset($rule->options)?$rule->options:array()), (isset($rule->attribs)?$rule->attribs:array()));
                break;
            case 'stylesheet':
                $this->_addStyleSheet($rule->script_stylesheet, (isset($rule->options)?$rule->options:array()), (isset($rule->attribs)?$rule->attribs:array()));
                break;
            case 'scriptdeclaration':
            case 'styledeclaration':
            case 'customtag':
                $doc->{$types[$rule->type]}($rule->declaration_custom);
                break;
        }
    }
    
    private function _loadJHtml($html) {
        foreach(array_filter(explode(',',$html)) as $j) {
            HTMLHelper::_($j);
        }
    }

    private function _addScript($link, $options, $attribs) {
        if ($this->params->get('localonly', false) && !$this->_verifyLocal($link)) {
            return;
        }
        // $this->app->getDocument()->addScript($link, $options, $attribs);
        $this->_wa->registerAndUseScript('headtag-script-' . $this->_scriptCounter++, $link, $options, $attribs);
    }

    private function _addStyleSheet($link, $options, $attribs) {
        if ($this->params->get('localonly', false) && !$this->_verifyLocal($link)) {
            return;
        }
        // $this->app->getDocument()->addStyleSheet($link, $options, $attribs);
        $this->_wa->registerAndUseStyle('headtag-style-' . $this->_styleCounter++, $link, $options, $attribs);
    }

    private function _verifyLocal($link) {
        $url = parse_url($link);
        if (isset($url['host']) && $url['host'] != Uri::getInstance()->getHost()) {
            return false;
        }
        return true;
    }
}