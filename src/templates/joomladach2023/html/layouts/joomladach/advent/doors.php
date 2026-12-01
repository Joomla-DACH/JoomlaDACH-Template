<?php

/**
 * @package     Joomla.Site
 * @subpackage  Templates.joomladach2023
 *
 * Adventskalender: gibt immer alle 24 Türchen aus.
 *
 * Die Beiträge werden ganz normal zeitgesteuert veröffentlicht ("Veröffentlichung starten" am jeweiligen Tag).
 * Joomla liefert deshalb nur die schon veröffentlichten Beiträge. Für sie wird das Türchen verlinkt,
 * alle anderen Türchen erscheinen nur als Zahl. Welcher Beitrag zu welchem Türchen gehört, bestimmt
 * der Tag aus dem Feld "adventdate".
 *
 * Erwartet in $displayData:
 *   items   Beiträge (aus dem Modul oder der Kategorieansicht)
 *   images  true: offene Türchen zeigen das Einleitungsbild und öffnen den Beitrag im Dialog,
 *           false (Standard): Zahl auf Hintergrundbild, Link zur Beitragsseite
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Router\Route;
use Joomla\Component\Content\Site\Helper\RouteHelper;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

$items  = $displayData['items'] ?? [];
$images = !empty($displayData['images']);

if ($images) {
    Factory::getApplication()->getDocument()->getWebAssetManager()->useScript('joomla.dialog-autocreate');
}

// Heute in der Zeitzone der Website (nicht UTC), damit die Türchen um Mitternacht Ortszeit öffnen
$today = HTMLHelper::_('date', 'now', 'Y-m-d');
$year  = HTMLHelper::_('date', 'now', 'Y');

// Veröffentlichte Beiträge dem Tag aus dem Feld "adventdate" zuordnen
$open = [];

foreach ($items as $item) {
    $adventRaw = '';

    foreach ($item->jcfields ?? FieldsHelper::getFields('com_content.article', $item, true) as $jcfield) {
        if ($jcfield->name === 'adventdate') {
            $adventRaw = (string) $jcfield->rawvalue;
            break;
        }
    }

    if ($adventRaw === '') {
        continue;
    }

    $adventDate = HTMLHelper::_('date', $adventRaw, 'Y-m-d');

    // Nur Beiträge aus dem laufenden Jahr (ältere Kalender liegen evtl. in derselben Kategorie).
    // Das Türchen öffnet nie vor seinem Tag, auch wenn der Beitrag schon früher veröffentlicht ist.
    if (!str_starts_with($adventDate, $year . '-') || $adventDate > $today) {
        continue;
    }

    $open[(int) HTMLHelper::_('date', $adventRaw, 'j')] = $item;
}

// Türchen durchmischen: pro Jahr eine feste Reihenfolge, damit sie nicht bei jedem Aufruf springen
$days = range(1, 24);
usort($days, static fn ($a, $b) => crc32($year . '-' . $a) <=> crc32($year . '-' . $b));
?>
<div class="advent-grid<?php echo $images ? '' : ' advent-bg'; ?>">
    <?php foreach ($days as $day) : ?>
        <div class="mod-articles-advent-item-content">
            <?php if (!isset($open[$day])) : ?>
                <span><?php echo $day; ?></span>
            <?php elseif ($images) : ?>
                <?php
                $item         = $open[$day];
                $introImages  = json_decode($item->images);
                $popupOptions = [
                    'popupType'  => 'iframe',
                    'className'  => 'adventskalender',
                    'src'        => Route::_('index.php?view=article&layout=modal&tmpl=component&id=' . $item->id, false),
                    'textHeader' => $item->title,
                ];
                ?>
                <button type="button"
                        data-joomla-dialog="<?php echo htmlspecialchars(json_encode($popupOptions, JSON_UNESCAPED_SLASHES)); ?>"
                        class="btn btn-link advent-link"
                        aria-label="<?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>"
                        id="title-<?php echo $item->id; ?>"
                        data-module-id="<?php echo $item->id; ?>">
                    <?php if (!empty($introImages->image_intro)) : ?>
                        <figure class="advent-item-image">
                            <?php echo LayoutHelper::render('joomla.html.image', [
                                'src' => $introImages->image_intro,
                                'alt' => empty($introImages->image_intro_alt) ? '' : $introImages->image_intro_alt,
                            ]); ?>
                        </figure>
                    <?php else : ?>
                        <span><?php echo $day; ?></span>
                    <?php endif; ?>
                </button>
            <?php else : ?>
                <?php $item = $open[$day]; ?>
                <a href="<?php echo Route::_(RouteHelper::getArticleRoute($item->slug, $item->catid, $item->language)); ?>"
                   class="advent-link"
                   aria-label="Öffnet <?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>">
                    <span><?php echo $day; ?></span>
                </a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
