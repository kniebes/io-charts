<?php declare(strict_types=1);

/*
 * Lauffaehiges Beispiel fuer io-charts.
 *
 * Start:
 *   composer install            # einmalig, erzeugt den Autoloader
 *   php -S localhost:8000 -t example
 * dann http://localhost:8000/ im Browser oeffnen.
 *
 * Die hier verwendeten Beispiel-Daten bilden exakt die Strukturen nach, die im
 * Ursprungsprojekt aus dem StatisticsLoader kommen. Jede Struktur ist unten vor
 * ihrer Verwendung ausfuehrlich erklaert.
 */

use Kniebes\IoCharts\Chart\CloudChart;
use Kniebes\IoCharts\Chart\HeatmapChart;
use Kniebes\IoCharts\Chart\HorizontalChart;
use Kniebes\IoCharts\Chart\PieChart;
use Kniebes\IoCharts\Chart\VerticalChart;
use Kniebes\IoCharts\Model\CloudParameter;
use Kniebes\IoCharts\Model\HeatmapParameter;
use Kniebes\IoCharts\Model\HeatmapRow;
use Kniebes\IoCharts\Model\Parameter;
use Kniebes\IoCharts\Model\PieParameter;
use Kniebes\IoCharts\Model\PieSlice;

require __DIR__ . '/../vendor/autoload.php';

/*
 * -----------------------------------------------------------------------------
 * Datenstruktur 1: Datenpunkte fuer Parameter (Balkendiagramme)
 * -----------------------------------------------------------------------------
 *
 * Sowohl HorizontalChart als auch VerticalChart erwarten ein Parameter-Objekt,
 * dessen items eine flache, 0-basierte Liste von Datenpunkten sind:
 *
 *   list<array{label: string, value: int}>
 *
 * Pro Punkt:
 *   - label: Beschriftung der Kategorie (X-Achse bzw. Zeile). String.
 *   - value: gemessener Wert (Balkenlaenge). Integer.
 *
 * Die Schluesselnamen 'label' und 'value' sind Vorgabe, aber ueber labelKey /
 * valueKey am Parameter frei waehlbar (siehe unten "Posts pro Jahr, andere Keys").
 *
 * Wichtig: Die Liste soll lueckenlos und in der gewuenschten Anzeigereihenfolge
 * vorliegen. Der StatisticsLoader fuellt z. B. Stunden 0..23 und Wochentage Mo..So
 * vorab mit 0 auf, damit keine Kategorie fehlt und die Reihenfolge stimmt.
 */

// "Posts pro Jahr": label = Jahr als String, aufsteigend sortiert.
$postsPerYear = [
    ['label' => '2019', 'value' => 84],
    ['label' => '2020', 'value' => 132],
    ['label' => '2021', 'value' => 118],
    ['label' => '2022', 'value' => 156],
    ['label' => '2023', 'value' => 140],
    ['label' => '2024', 'value' => 173],
];

// "Posts je Kategorie": wenige Zeilen, gut fuer den vertikalen Verlauf.
$postsPerCategory = [
    ['label' => 'Journal', 'value' => 512],
    ['label' => 'Photoblog', 'value' => 208],
    ['label' => 'Notes', 'value' => 83],
];

// "Posts je Stunde": label = '0'..'23', lueckenlos zero-gefuellt.
$postsPerHour = [];
$hourSample = [0, 0, 0, 1, 0, 0, 2, 5, 9, 14, 18, 21, 24, 19, 16, 13, 15, 20, 26, 31, 28, 17, 8, 3];
foreach ($hourSample as $hour => $count) {
    $postsPerHour[] = ['label' => (string) $hour, 'value' => $count];
}

// "Posts je Wochentag": label = 'Mo'..'So'.
$postsPerWeekday = [
    ['label' => 'Mo', 'value' => 121],
    ['label' => 'Di', 'value' => 98],
    ['label' => 'Mi', 'value' => 110],
    ['label' => 'Do', 'value' => 105],
    ['label' => 'Fr', 'value' => 132],
    ['label' => 'Sa', 'value' => 156],
    ['label' => 'So', 'value' => 168],
];

/*
 * -----------------------------------------------------------------------------
 * Datenstruktur 2: Heatmap-Raster fuer HeatmapParameter
 * -----------------------------------------------------------------------------
 *
 * Die Heatmap ist ein generisches Raster aus Zeilen und Spalten:
 *
 *   - rows: list<HeatmapRow>. Jede Zeile ist ein Value Object mit
 *       - label: die Zeilen-Beschriftung (String), hier das Jahr.
 *       - cells: list<int>, die Zellwerte in SPALTENREIHENFOLGE (0-basiert),
 *                ausgerichtet an columnHeads/columnLabels. Fehlende Werte sind
 *                explizit 0, nicht ausgelassen.
 *     Die Reihenfolge der Zeilen bestimmt die Anzeige von oben nach unten; hier
 *     das neueste Jahr zuerst.
 *
 *   - columnHeads / columnLabels: kurze Spaltenkoepfe bzw. volle Namen (Tooltip),
 *     spaltenweise indiziert. Beide sind am HeatmapParameter ueberschreibbar,
 *     standardmaessig deutsche Monate (J F M A M J J A S O N D bzw. Januar..Dezember).
 *
 *   - maxValue: optional. Steuert die Graustufen-Skala (Zelle = maxValue am
 *     dunkelsten, 0 bleibt weiss). Wird aus den Zeilen abgeleitet, wenn nicht gesetzt.
 */

$heatmapRows = [];
// Beispielhaft 2022..2024, neuestes Jahr zuerst.
foreach ([2024, 2023, 2022] as $year) {
    $cells = [];
    for ($month = 1; $month <= 12; $month++) {
        // Irgendein plausibles Muster; in echt kommen die Zahlen aus der Datenbank.
        $cells[] = max(0, (int) round(6 + 8 * sin($month / 2) + ($year - 2022) * 2));
    }
    $heatmapRows[] = new HeatmapRow(label: (string) $year, cells: $cells);
}

/*
 * -----------------------------------------------------------------------------
 * Datenstruktur 3: Segmente fuer PieParameter (Torte/Donut)
 * -----------------------------------------------------------------------------
 *
 *   list<PieSlice>, jedes Segment mit:
 *     - label: Beschriftung (String).
 *     - value: Wert (Integer); der Anteil ergibt sich aus value / Summe aller Werte.
 *     - color: Fuellfarbe (beliebiger CSS-Farbwert). Anders als bei den Balken kommt
 *              die Farbe pro Segment mit, da eine Torte je Kategorie eine eigene braucht.
 *
 * PieParameter ist standardmaessig ein Donut (innerRadiusRatio 0.6) mit Legende und
 * Prozent-Labels; per innerRadiusRatio 0 wird daraus eine Vollkreis-Torte.
 */

$categorySlices = [
    new PieSlice(label: 'Journal', value: 512, color: '#4c6ef5'),
    new PieSlice(label: 'Photoblog', value: 208, color: '#12b886'),
    new PieSlice(label: 'Notes', value: 83, color: '#f59f00'),
];

/*
 * -----------------------------------------------------------------------------
 * Datenstruktur 4: Datenpunkte fuer CloudParameter (Schlagwortwolke)
 * -----------------------------------------------------------------------------
 *
 * Wie bei den Balkendiagrammen eine flache Liste, hier mit einem optionalen Feld:
 *
 *   list<array{label: string, value: int, url?: string}>
 *
 * Pro Punkt:
 *   - label: der Begriff. String.
 *   - value: Haeufigkeit. Steuert Schriftgroesse und Deckkraft, nicht die Position.
 *   - url:   optional. Punkte mit gefuellter URL werden zu Links, die uebrigen
 *            bleiben reiner Text. Beides darf sich in einer Wolke mischen.
 *
 * Auch hier sind die Schluesselnamen ueber labelKey / valueKey / urlKey frei waehlbar.
 *
 * Anders als bei den Balken traegt die Reihenfolge keine Rangfolge, denn die steckt
 * in der Schriftgroesse. Alphabetisch sortieren ist deshalb meist die bessere Wahl:
 * so findet man einen bestimmten Begriff wieder.
 *
 * Wann eine Wolke statt Balken? Wenn die Verteilung einen langen Auslaufer hat, in
 * dem sich hunderte Eintraege denselben kleinen Wert teilen. Als Balkendiagramm sind
 * die dann alle gleich lang und stehen faktisch in alphabetischer Reihenfolge, was
 * nichts mehr zeigt. Sinnvoll ist meist, den Auslaufer vorher abzuschneiden, also
 * z. B. nur Begriffe ab zwei Nennungen zu uebergeben.
 */

$tagCloud = [
    ['label' => 'analog', 'value' => 4, 'url' => 'https://example.com/tag/analog'],
    ['label' => 'Bahn', 'value' => 2],
    ['label' => 'Fotografie', 'value' => 23, 'url' => 'https://example.com/tag/fotografie'],
    ['label' => 'Hamburg', 'value' => 3],
    ['label' => 'Kaffee', 'value' => 7, 'url' => 'https://example.com/tag/kaffee'],
    ['label' => 'Musik', 'value' => 14, 'url' => 'https://example.com/tag/musik'],
    ['label' => 'Nordsee', 'value' => 2],
    ['label' => 'PHP', 'value' => 11, 'url' => 'https://example.com/tag/php'],
    ['label' => 'Radfahren', 'value' => 5],
    ['label' => 'Ruhrgebiet', 'value' => 9, 'url' => 'https://example.com/tag/ruhrgebiet'],
    ['label' => 'Schallplatten', 'value' => 3],
    ['label' => 'Spaziergang', 'value' => 6],
    ['label' => 'Tastaturen', 'value' => 2],
    ['label' => 'Werkstatt', 'value' => 2],
    ['label' => 'Zugvoegel', 'value' => 4],
];

/*
 * -----------------------------------------------------------------------------
 * Rendering
 * -----------------------------------------------------------------------------
 *
 * Merke: horizontal/vertikal bezieht sich auf den VERLAUF des Diagramms, nicht
 * auf die Ausrichtung der Balken.
 *   - HorizontalChart: Kategorien laufen horizontal (X-Achse), Balken stehen.
 *   - VerticalChart:   Kategorien laufen vertikal (untereinander), Balken liegen.
 *
 * Alle Diagramme liefern SVG, mit einer Ausnahme: CloudChart gibt HTML aus, eine
 * ul mit einem Eintrag je Begriff. In einem SVG muesste der Zeilenumbruch schon
 * beim Rendern feststehen, die Textbreiten sind dort aber erst im Browser bekannt,
 * und ein mitskalierendes SVG wuerde die Schrift auf schmalen Bildschirmen bis zur
 * Unlesbarkeit schrumpfen.
 */

$charts = [
    'Posts pro Jahr'     => (new HorizontalChart())->renderChart(new Parameter(items: $postsPerYear)),
    'Posts je Kategorie' => (new VerticalChart())->renderChart(new Parameter(items: $postsPerCategory)),
    'Posts je Stunde'    => (new HorizontalChart())->renderChart(new Parameter(items: $postsPerHour)),
    'Posts je Wochentag' => (new HorizontalChart())->renderChart(new Parameter(items: $postsPerWeekday)),
    'Posts je Monat'     => (new HeatmapChart())->renderChart(new HeatmapParameter(rows: $heatmapRows)),
    'Posts je Typ'       => (new PieChart())->renderChart(new PieParameter(slices: $categorySlices)),
    'Tags'               => (new CloudChart())->renderChart(new CloudParameter(
        items: $tagCloud,
        openLinksInNewTab: true,
        valueUnit: 'Posts',
    )),
];

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>io-charts Beispiel</title>
    <link rel="stylesheet" href="statistics.css">
    <style>
        body { max-width: 760px; margin: 2rem auto; padding: 0 1rem; font-family: system-ui, sans-serif; }
    </style>
</head>
<body>
    <h1>io-charts Beispiel</h1>
    <?php foreach ($charts as $heading => $chart): ?>
        <section class="statistics-chart">
            <h2><?= htmlspecialchars($heading, ENT_QUOTES) ?></h2>
            <?= $chart ?>
        </section>
    <?php endforeach; ?>
</body>
</html>
