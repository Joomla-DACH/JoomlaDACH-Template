<?php

/**
 * @package     Joomla.Site
 * @subpackage  Templates.joomladach2023
 *
 * Beitragsansicht für den Adventskalender.
 *
 * Die Beiträge sind schon veröffentlicht, damit Modul und Kategorie alle 24 Türchen anzeigen können.
 * Der Inhalt bleibt bis zum Tag aus dem Feld "adventdate" verschlossen. Danach wird die normale
 * Beitragsansicht (default.php) ausgegeben.
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;

$adventRaw = '';

foreach ($this->item->jcfields ?? [] as $jcfield) {
    if ($jcfield->name === 'adventdate') {
        $adventRaw = (string) $jcfield->rawvalue;
        break;
    }
}

// Wer den Beitrag bearbeiten darf, sieht ihn immer (Vorschau)
$canEdit = $this->item->params->get('access-edit');

// Beide Daten in der Zeitzone der Website vergleichen
$isLocked = $adventRaw !== ''
    && !$canEdit
    && HTMLHelper::_('date', $adventRaw, 'Y-m-d') > HTMLHelper::_('date', 'now', 'Y-m-d');

if (!$isLocked) {
    $this->setLayout('default');
    echo $this->loadTemplate();

    return;
}

$this->getDocument()->setMetaData('robots', 'noindex, nofollow');
$htag = $this->params->get('show_page_heading') ? 'h2' : 'h1';
?>
<div class="com-content-article item-page<?php echo $this->pageclass_sfx; ?> advent-locked">
    <div class="com-content-article__contentcontainer">
        <?php if ($this->params->get('show_page_heading')) : ?>
            <div class="page-header">
                <h1><?php echo $this->escape($this->params->get('page_heading')); ?></h1>
            </div>
        <?php endif; ?>
        <div class="page-header">
            <<?php echo $htag; ?>><?php echo $this->escape($this->item->title); ?></<?php echo $htag; ?>>
        </div>
        <p class="alert alert-info">
            Dieses Türchen ist noch verschlossen. Es öffnet sich am <?php echo HTMLHelper::_('date', $adventRaw, 'd.m.Y'); ?>.
        </p>
    </div>
</div>
