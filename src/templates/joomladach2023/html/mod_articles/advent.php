<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_articles
 *
 * @copyright   (C) 2024 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Layout\LayoutHelper;

// Variante mit Bildern: offene Türchen zeigen das Einleitungsbild und öffnen den Beitrag im Dialog.
// Kein "return" bei leerer Liste: vor dem 1. Dezember ist noch kein Beitrag veröffentlicht,
// die 24 Türchen sollen trotzdem erscheinen.
echo LayoutHelper::render('joomladach.advent.doors', ['items' => $list ?: [], 'images' => true]);
