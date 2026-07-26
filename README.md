# io-charts

Abhängigkeitsfreie, server-seitige SVG-Diagramme ohne JavaScript. Das Rendering
erzeugt reines Inline-SVG, das sich in HTML einbetten und (mangels JS) auch in
E-Mails oder statisch gecachten Seiten anzeigen lässt.

## Installation

Das Package liegt nicht auf Packagist. Das VCS-Repo muss daher zuerst in der
`composer.json` des Projekts hinterlegt werden:

```json
{
    "repositories": [
        {
            "type": "git",
            "url": "git@github.com:kniebes/io-charts.git"
        }
    ]
}
```

Danach installieren (das Repo hat noch keine getaggten Releases, daher der
`dev-main`-Branch):

```bash
composer require kniebes/io-charts:dev-main
```

Benötigt PHP 8.3+.

## Diagrammtypen

Die Ausrichtung im Namen bezieht sich auf den **Verlauf des Diagramms**, nicht auf
die Ausrichtung der Balken:

| Klasse            | Verlauf                                   | Balken   |
|-------------------|-------------------------------------------|----------|
| `HorizontalChart` | Kategorien laufen horizontal (X-Achse)    | stehend  |
| `VerticalChart`   | Kategorien laufen vertikal (untereinander)| liegend  |
| `HeatmapChart`    | Raster Jahr × Monat                       | Zellen   |

## Verwendung

```php
use Kniebes\IoCharts\Chart\HorizontalChart;
use Kniebes\IoCharts\Chart\VerticalChart;
use Kniebes\IoCharts\Chart\HeatmapChart;
use Kniebes\IoCharts\Model\Parameter;
use Kniebes\IoCharts\Model\HeatmapParameter;

$data = [
    ['label' => '2023', 'value' => 120],
    ['label' => '2024', 'value' => 168],
];

echo (new HorizontalChart())->renderChart(new Parameter(items: $data));
echo (new VerticalChart())->renderChart(new Parameter(items: $data));
```

Abweichende Schlüssel und Breite lassen sich am `Parameter` setzen:

```php
new Parameter(
    items: $data,
    labelKey: 'name',
    valueKey: 'count',
    viewBoxWidth: 800,
);
```

Die Heatmap ist ein generisches Raster aus Zeilen (`HeatmapRow`: eine Beschriftung
plus Zellwerte in Spaltenreihenfolge) und Spalten. Spaltenköpfe (kurz) und
Spaltennamen (Tooltip) sind überschreibbar, standardmäßig deutsche Monate. `maxValue`
ist optional und wird sonst aus den Zeilen abgeleitet:

```php
use Kniebes\IoCharts\Model\HeatmapRow;

$rows = [
    new HeatmapRow(label: '2024', cells: [12, 8, /* … */ 20]),
    new HeatmapRow(label: '2023', cells: [ 9, 5, /* … */ 14]),
];

echo (new HeatmapChart())->renderChart(new HeatmapParameter(rows: $rows));
```

Andere Raster (nicht Jahr × Monat) ergeben sich durch eigene `columnHeads` /
`columnLabels` und passend viele Zellen je Zeile.

## Styling

Farben, Schriftgrößen und Achsen werden über CSS-Klassen gesteuert, nicht über
Inline-Attribute. Die erzeugten Elemente tragen sprechende Klassen (`bar`,
`grid-line`, `axis-line`, `value-label`, `cat-label`, `tick-label`,
`heatmap-head`, `heatmap-year`, `heatmap-legend`) innerhalb von
`.statistics-chart-svg` bzw. `.statistics-heatmap-svg`. Eine Referenz-CSS und ein
lauffähiges Beispiel liegen in `example/` (siehe unten). Ohne Daten liefert jeder
Chart `<p class="statistics-chart-empty">Keine Daten vorhanden.</p>`.

## Beispiel

In `example/` liegt eine lauffähige Demo mit allen Diagrammtypen sowie die
Referenz-CSS. Die verwendeten Beispiel-Daten bilden exakt die Strukturen nach, die
in der Praxis aus einer Datenquelle kommen, und jede Struktur ist im Kopf von
`example/index.php` ausführlich dokumentiert (Datenpunkt-Liste für die Balken,
Jahr-×-Monat-Raster für die Heatmap).

```bash
composer install
php -S localhost:8000 -t example
```

Dann `http://localhost:8000/` im Browser öffnen.

## Architektur

Jeder Diagrammtyp erbt von `AbstractChart` (gemeinsame Helfer: `wrap()`,
`niceStep()`, Zahlen-/Escaping-Formatierung) und implementiert dessen abstrakte
`renderChart()`-Methode. Die Parameter-Objekte implementieren `ParameterInterface`,
das als Generics-Bound dient: `AbstractChart` ist über `@template` an den
konkreten Parametertyp gebunden, sodass die statische Analyse falsche
Parameter-Chart-Kombinationen an der Aufrufstelle erkennt.

## Entwicklung

```bash
composer install
composer phpstan   # statische Analyse (Level 9)
```

## Lizenz

MIT
