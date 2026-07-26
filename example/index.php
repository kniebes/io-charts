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

use Kniebes\IoCharts\Chart\HeatmapChart;
use Kniebes\IoCharts\Chart\HorizontalChart;
use Kniebes\IoCharts\Chart\VerticalChart;
use Kniebes\IoCharts\Model\HeatmapParameters;
use Kniebes\IoCharts\Model\Parameter;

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
 * Datenstruktur 2: Heatmap-Raster (Jahr x Monat) fuer HeatmapParameters
 * -----------------------------------------------------------------------------
 *
 *   array{
 *       maxValue: int,
 *       rows: list<array{year: int, months: array<int, int>}>
 *   }
 *
 *   - maxValue: der hoechste einzelne Monatswert ueber alle Zellen. Er steuert die
 *     Graustufen-Skala: eine Zelle mit maxValue ist am dunkelsten, 0 bleibt weiss.
 *     Bei leerer Datenlage ist maxValue = 0 und rows = [].
 *
 *   - rows: eine Zeile pro Jahr. Der StatisticsLoader liefert sie ABSTEIGEND, also
 *     das neueste Jahr oben. Jahre ohne einen einzigen Post zwischen erstem und
 *     letztem Jahr bleiben als Nullzeile erhalten (keine Luecken in der Achse).
 *
 *     Pro Zeile:
 *       - year: das Jahr als Integer (dient als Zeilenbeschriftung).
 *       - months: assoziatives Array, IMMER mit allen zwoelf Schluesseln 1..12.
 *         Fehlende Monate sind explizit 0, nicht ausgelassen. Schluessel 1 = Januar.
 *
 * Monats-Initialen (Kopfzeile) und volle Monatsnamen (Tooltip) sind am
 * HeatmapParameters ueberschreibbar, standardmaessig deutsch (J F M A M J J A S O N D
 * bzw. Januar..Dezember).
 */

$heatmapRows = [];
$maxValue = 0;
// Beispielhaft 2022..2024, neuestes Jahr zuerst.
foreach ([2024, 2023, 2022] as $year) {
    $months = [];
    for ($month = 1; $month <= 12; $month++) {
        // Irgendein plausibles Muster; in echt kommen die Zahlen aus der Datenbank.
        $count = (int) round(6 + 8 * sin($month / 2) + ($year - 2022) * 2);
        $count = max(0, $count);
        $months[$month] = $count;
        $maxValue = max($maxValue, $count);
    }
    $heatmapRows[] = ['year' => $year, 'months' => $months];
}
$postsHeatmap = ['maxValue' => $maxValue, 'rows' => $heatmapRows];

/*
 * -----------------------------------------------------------------------------
 * Rendering
 * -----------------------------------------------------------------------------
 *
 * Merke: horizontal/vertikal bezieht sich auf den VERLAUF des Diagramms, nicht
 * auf die Ausrichtung der Balken.
 *   - HorizontalChart: Kategorien laufen horizontal (X-Achse), Balken stehen.
 *   - VerticalChart:   Kategorien laufen vertikal (untereinander), Balken liegen.
 */

$charts = [
    'Posts pro Jahr'     => (new HorizontalChart())->renderChart(new Parameter(items: $postsPerYear)),
    'Posts je Kategorie' => (new VerticalChart())->renderChart(new Parameter(items: $postsPerCategory)),
    'Posts je Stunde'    => (new HorizontalChart())->renderChart(new Parameter(items: $postsPerHour)),
    'Posts je Wochentag' => (new HorizontalChart())->renderChart(new Parameter(items: $postsPerWeekday)),
    'Posts je Monat'     => (new HeatmapChart())->renderChart(new HeatmapParameters(heatmap: $postsHeatmap)),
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
    <?php foreach ($charts as $heading => $svg): ?>
        <section class="statistics-chart">
            <h2><?= htmlspecialchars($heading, ENT_QUOTES) ?></h2>
            <?= $svg ?>
        </section>
    <?php endforeach; ?>
</body>
</html>
