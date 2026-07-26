<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Chart;

use Kniebes\IoCharts\Chart\Abstract\AbstractChart;
use Kniebes\IoCharts\Model\Interface\ParameterInterface;
use Kniebes\IoCharts\Model\Parameter;

/**
 * @extends AbstractChart<Parameter>
 */
class VerticalChart extends AbstractChart
{
    public function renderChart(ParameterInterface $parameter): string
    {
        $parameter = $this->ensure($parameter, Parameter::class);

        $items = $parameter->getItems();
        $labelKey = $parameter->getLabelKey();
        $valueKey = $parameter->getValueKey();

        if ($items === []) {
            return '<p class="statistics-chart-empty">Keine Daten vorhanden.</p>';
        }

        // Bei vielen Zeilen (z. B. jeder Monat der Historie) kompaktere Zeilen.
        $isCompact = count($items) > 30;
        $rowHeight = $isCompact ? 18 : 44;
        $barHeight = $isCompact ? 12 : 24;
        $paddingTop = 8;
        $paddingBottom = 8;
        $labelColumn = 96;
        $valueColumn = 56;

        $plotLeft = $labelColumn;
        $plotWidth = $parameter->getViewBoxWidth() - $labelColumn - $valueColumn;
        $viewBoxHeight = $paddingTop + $paddingBottom + count($items) * $rowHeight;

        $values = array_map(static fn(array $item): int => (int) $item[$valueKey], $items);
        $maxValue = max(1, max($values));

        $elements = [];
        foreach (array_values($items) as $index => $item) {
            $value = (int) $item[$valueKey];
            $rowTop = $paddingTop + $index * $rowHeight;
            $barY = $rowTop + ($rowHeight - $barHeight) / 2;
            $centerY = $barY + $barHeight / 2;
            $width = $value / $maxValue * $plotWidth;

            $elements[] = sprintf(
                '<text class="cat-label" x="%s" y="%s" text-anchor="end" dominant-baseline="middle">%s</text>',
                $plotLeft - 8, $this->round($centerY), $this->escape((string) $item[$labelKey])
            );
            $elements[] = sprintf(
                '<rect class="bar" x="%s" y="%s" width="%s" height="%s" rx="2"><title>%s: %s</title></rect>',
                $plotLeft, $this->round($barY), $this->round(max(0.0, $width)), $barHeight,
                $this->escape((string) $item[$labelKey]), $this->formatNumber($value)
            );
            $elements[] = sprintf(
                '<text class="value-label" x="%s" y="%s" dominant-baseline="middle">%s</text>',
                $this->round($plotLeft + $width + 6), $this->round($centerY), $this->formatNumber($value)
            );
        }

        return $this->wrap($elements, $parameter->getViewBoxWidth(), $viewBoxHeight);
    }

}
