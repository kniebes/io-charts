<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Chart;

use Kniebes\IoCharts\Chart\Abstract\AbstractChart;
use Kniebes\IoCharts\Model\Interface\ParameterInterface;
use Kniebes\IoCharts\Model\Parameter;

/**
 * @extends AbstractChart<Parameter>
 */
class HorizontalChart extends AbstractChart
{
    public function renderChart(ParameterInterface $parameter): string
    {
        $parameter = $this->ensure($parameter, Parameter::class);

        $items = $parameter->getItems();
        $valueKey = $parameter->getValueKey();
        $labelKey = $parameter->getLabelKey();

        if ($items === []) {
            return '<p class="statistics-chart-empty">Keine Daten vorhanden.</p>';
        }

        $paddingLeft = 46;
        $paddingRight = 14;
        $paddingTop = 24;
        $paddingBottom = 34;
        $viewBoxHeight = 320;

        $plotWidth = $parameter->getViewBoxWidth() - $paddingLeft - $paddingRight;
        $plotHeight = $viewBoxHeight - $paddingTop - $paddingBottom;
        $baselineY = $paddingTop + $plotHeight;

        $values = array_map(static fn(array $item): int => (int) $item[$valueKey], $items);
        $maxValue = max($values);
        $tickStep = $this->niceStep((int) ceil(max(1, $maxValue) / 4));
        $axisMax = max($tickStep, (int) ceil(max(1, $maxValue) / $tickStep) * $tickStep);

        $elements = [];

        for ($tick = 0; $tick <= $axisMax; $tick += $tickStep) {
            $y = $baselineY - ($tick / $axisMax) * $plotHeight;
            $elements[] = sprintf(
                '<line class="grid-line" x1="%s" y1="%s" x2="%s" y2="%s" />',
                $paddingLeft, $this->round($y), $paddingLeft + $plotWidth, $this->round($y)
            );
            $elements[] = sprintf(
                '<text class="tick-label" x="%s" y="%s" text-anchor="end" dominant-baseline="middle">%s</text>',
                $paddingLeft - 6, $this->round($y), $this->formatNumber($tick)
            );
        }

        $slotWidth = $plotWidth / count($items);
        $barWidth = $slotWidth * 0.62;
        $labelEvery = (int) ceil(count($items) / 18);

        foreach (array_values($items) as $index => $item) {
            $value = (int) $item[$valueKey];
            $slotStart = $paddingLeft + $index * $slotWidth;
            $barX = $slotStart + ($slotWidth - $barWidth) / 2;
            $barHeight = $value / $axisMax * $plotHeight;
            $barY = $baselineY - $barHeight;
            $centerX = $barX + $barWidth / 2;

            if ($value > 0) {
                $elements[] = sprintf(
                    '<rect class="bar" x="%s" y="%s" width="%s" height="%s"><title>%s: %s</title></rect>',
                    $this->round($barX), $this->round($barY), $this->round($barWidth), $this->round($barHeight),
                    $this->escape((string) $item[$parameter->getLabelKey()]), $this->formatNumber($value)
                );
                $elements[] = sprintf(
                    '<text class="value-label" x="%s" y="%s" text-anchor="middle">%s</text>',
                    $this->round($centerX), $this->round($barY - 5), $this->formatNumber($value)
                );
            }

            if ($index % $labelEvery === 0) {
                $elements[] = sprintf(
                    '<text class="cat-label" x="%s" y="%s" text-anchor="middle">%s</text>',
                    $this->round($centerX), $baselineY + 16, $this->escape((string) $item[$labelKey])
                );
            }
        }

        $elements[] = sprintf(
            '<line class="axis-line" x1="%s" y1="%s" x2="%s" y2="%s" />',
            $paddingLeft, $baselineY, $paddingLeft + $plotWidth, $baselineY
        );

        return $this->wrap($elements, $parameter->getViewBoxWidth(), $viewBoxHeight);
    }

}
