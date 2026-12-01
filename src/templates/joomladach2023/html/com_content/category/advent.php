<?php

/**
 * @package     Joomla.Site
 * @subpackage  Templates.joomladach2023
 *
 * Kategorieansicht für den Adventskalender: zeigt die Beiträge der Kategorie als Türchen.
 *
 * Es erscheinen immer alle 24 Türchen, verlinkt sind nur die schon veröffentlichten Beiträge
 * (siehe layouts/joomladach/advent/doors.php).
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Layout\LayoutHelper;

$htag = $this->params->get('show_page_heading') ? 'h2' : 'h1';

// Die Blog-Ansicht verteilt die Beiträge auf drei Listen, hier werden alle gleich behandelt
$items = array_merge($this->lead_items, $this->intro_items, $this->link_items);
?>
<div class="com-content-category-blog blog advent">
    <div class="com-content-category-blog__contentcontainer">
        <?php if ($this->params->get('show_page_heading')) : ?>
            <div class="page-header">
                <h1><?php echo $this->escape($this->params->get('page_heading')); ?></h1>
            </div>
        <?php endif; ?>

        <?php if ($this->params->get('show_category_title', 1)) : ?>
            <<?php echo $htag; ?>><?php echo $this->escape($this->category->title); ?></<?php echo $htag; ?>>
        <?php endif; ?>

        <?php if ($this->params->get('show_description') && $this->category->description) : ?>
            <div class="category-desc clearfix">
                <?php echo HTMLHelper::_('content.prepare', $this->category->description, '', 'com_content.category'); ?>
            </div>
        <?php endif; ?>

        <?php echo LayoutHelper::render('joomladach.advent.doors', ['items' => $items]); ?>
    </div>
</div>
