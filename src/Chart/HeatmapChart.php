<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Chart;

use Kniebes\IoCharts\Chart\Abstract\AbstractChart;
use Kniebes\IoCharts\Model\HeatmapParameter;
use Kniebes\IoCharts\Model\Interface\ParameterInterface;

/**
 * @extends AbstractChart<HeatmapParameter>
 */
class HeatmapChart extends AbstractChart
{
    public function renderChart(ParameterInterface $parameter): string
    {
        $parameter = $this->ensure($parameter, HeatmapParameter::class);

        $rows = $parameter->getRows();
        $columnHeads = $parameter->getColumnHeads();
        $columnLabels = $parameter->getColumnLabels();

        if ($rows === []) {
            return '<p class="statistics-chart-empty">Keine Daten vorhanden.</p>';
        }

        $cellWidth = $parameter->getCellWidth();
        $cellHeight = $parameter->getCellHeight();
        $pitchX = $parameter->getPitchX();
        $pitchY = $parameter->getPitchY();
        $gridLeft = $parameter->getGridLeft();
        $gridTop = $parameter->getGridTop();

        $maxValue = max(1, $parameter->getMaxValue());
        $columnCount = count($columnHeads);
        $viewBoxWidth = $gridLeft + $columnCount * $pitchX;
        $gridBottom = $gridTop + count($rows) * $pitchY;

        $elements = [];

        // Spalten-Kopfzeile
        foreach ($columnHeads as $column => $head) {
            $elements[] = sprintf(
                '<text class="heatmap-head" x="%s" y="%s" text-anchor="middle">%s</text>',
                $gridLeft + $column * $pitchX + $cellWidth / 2, $gridTop - 6, $this->escape($head)
            );
        }

        foreach ($rows as $rowIndex => $row) {
            $rowY = $gridTop + $rowIndex * $pitchY;

            $elements[] = sprintf(
                '<text class="heatmap-row-label" x="%s" y="%s" text-anchor="end" dominant-baseline="middle">%s</text>',
                $gridLeft - 8, $this->round($rowY + $cellHeight / 2), $this->escape($row->getLabel())
            );

            foreach ($row->getCells() as $column => $value) {
                $cellX = $gridLeft + $column * $pitchX;

                // Weiss (kein Wert) bzw. helles Grau (wenige) bis dunkles Grau (Maximum), ohne Rahmen.
                if ($value === 0) {
                    $grey = 255;
                } else {
                    $grey = (int) round(210 - ($value / $maxValue) * (210 - 45));
                }
                $title = $value > 0
                    ? sprintf('<title>%s %s: %s</title>', $this->escape($columnLabels[$column]), $this->escape($row->getLabel()), $this->formatNumber($value))
                    : '';

                $elements[] = sprintf(
                    '<rect class="heatmap-cell" x="%s" y="%s" width="%s" height="%s" rx="2" fill="rgb(%d, %d, %d)">%s</rect>',
                    $cellX, $rowY, $cellWidth, $cellHeight, $grey, $grey, $grey, $title
                );
            }
        }

        // Legende ueber die volle Breite: wenige (hell) -> viele (dunkel).
        $legendTop = $gridBottom + 12;
        $legendHeight = 10;
        $legendCenterY = $legendTop + $legendHeight / 2;
        $legendBarX1 = 46;
        $legendBarX2 = $viewBoxWidth - 40;

        $elements[] = '<defs><linearGradient id="heatmap-legend-gradient" x1="0" y1="0" x2="1" y2="0">'
            . '<stop offset="0" stop-color="rgb(238, 238, 238)" />'
            . '<stop offset="1" stop-color="rgb(45, 45, 45)" />'
            . '</linearGradient></defs>';
        $elements[] = sprintf(
            '<text class="heatmap-legend" x="%s" y="%s" dominant-baseline="middle">wenige</text>',
            2, $this->round($legendCenterY)
        );
        $elements[] = sprintf(
            '<rect x="%s" y="%s" width="%s" height="%s" rx="2" fill="url(#heatmap-legend-gradient)" />',
            $legendBarX1, $legendTop, $legendBarX2 - $legendBarX1, $legendHeight
        );
        $elements[] = sprintf(
            '<text class="heatmap-legend" x="%s" y="%s" text-anchor="end" dominant-baseline="middle">viele</text>',
            $viewBoxWidth - 2, $this->round($legendCenterY)
        );

        $viewBoxHeight = $legendTop + $legendHeight + 4;

        return $this->wrap($elements, $viewBoxWidth, $viewBoxHeight, 'statistics-heatmap-svg');
    }

}
