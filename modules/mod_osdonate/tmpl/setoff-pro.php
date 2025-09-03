<?php
/**
 * @package   OSDonate-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2010 VeroPlus.com
 * @copyright 2011-2022 Joomlashack.com. All rights reserved
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 * This file is part of OSDonate-Pro.
 *
 * OSDonate-Pro is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 2 of the License, or
 * (at your option) any later version.
 *
 * OSDonate-Pro is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with OSDonate-Pro.  If not, see <http://www.gnu.org/licenses/>.
 */

use Alledia\OSDonate\Free\Helper;
use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\Registry\Registry;

defined('_JEXEC') or die();

/**
 * @var object          $module
 * @var string[]        $attribs
 * @var string[]        $chrome
 * @var SiteApplication $app
 * @var NULL            $scope
 * @var Registry        $params
 * @var string          $template
 * @var string          $path
 * @var LanguageHelper  $lang
 * @var string          $coreLanguageDirectory
 * @var string          $extensionLanguageDirectory
 * @var array           $langPaths
 * @var string          $content
 * @var Helper          $helper
 * @var HtmlDocument    $document        @deprecated v2.0.0
 * @var string          $langSite        @deprecated v2.0.0
 * @var string          $introtext       @deprecated v2.0.0
 * @var string          $amountLine      @deprecated v2.0.0
 * @var array           $currencies
 * @var string          $fe_c            @deprecated v2.0.0
 * @var string[]        $linkOfMenuItems @deprecated v2.0.0
 * @var string          $target
 * @var string          $sticky          @deprecated v2.0.0
 */

HTMLHelper::_('stylesheet', 'mod_osdonate/themes/setoff-pro.min.css', ['relative' => true]);

$layoutColor = $params->get('layout_color', '#2184cd');
$selector    = '#osdonate_' . $params->get('module.id');

Factory::getDocument()->addStyleDeclaration("
{$selector} {
  background: {$layoutColor};
  border-color: {$layoutColor};
}");
unset($layoutColor, $selector);

include 'default.php';
