<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Chart;

use Kniebes\IoCharts\Chart\Abstract\AbstractChart;
use Kniebes\IoCharts\Model\CloudParameter;
use Kniebes\IoCharts\Model\Interface\ParameterInterface;

/**
 * @extends AbstractChart<CloudParameter>
 */
class CloudChart extends AbstractChart
{
    public function renderChart(ParameterInterface $parameter): string
    {
        $parameter = $this->ensure($parameter, CloudParameter::class);

        $items = $parameter->getItems();
        if ($items === []) {
            return '<p class="statistics-chart-empty">Keine Daten vorhanden.</p>';
        }

        $labelKey = $parameter->getLabelKey();
        $valueKey = $parameter->getValueKey();
        $urlKey = $parameter->getUrlKey();

        $values = [];
        foreach ($items as $item) {
            $values[] = (int)($item[$valueKey] ?? 0);
        }
        $minValue = min($values);
        $maxValue = max($values);

        $words = [];
        foreach ($items as $index => $item) {
            $label = (string)($item[$labelKey] ?? '');
            if ($label === '') {
                continue;
            }

            $ratio = $this->calculateRatio(value: $values[$index], minValue: $minValue, maxValue: $maxValue);
            $fontSize = $parameter->getMinFontSize()
                + $ratio * ($parameter->getMaxFontSize() - $parameter->getMinFontSize());
            $opacity = $parameter->getMinOpacity()
                + $ratio * ($parameter->getMaxOpacity() - $parameter->getMinOpacity());

            $formattedValue = $this->formatNumber($values[$index]);
            if ($parameter->getValueUnit() !== '') {
                $formattedValue .= ' ' . $parameter->getValueUnit();
            }

            $accessibleValue = sprintf(
                '<span class="cloud-word-count">, %s</span>',
                $this->escape($formattedValue)
            );
            $tooltip = sprintf(' title="%s: %s"', $this->escape($label), $this->escape($formattedValue));

            $url = (string)($item[$urlKey] ?? '');
            $tag = $url !== '' ? 'a' : 'span';
            $linkAttributes = '';
            if ($url !== '') {
                $linkAttributes = sprintf(' href="%s"', $this->escape($url));
                if ($parameter->shouldOpenLinksInNewTab()) {
                    $linkAttributes .= ' target="_blank" rel="noopener"';
                }
            }

            $words[] = sprintf(
                '<li><%s class="cloud-word" style="font-size:%spx;opacity:%s"%s%s>%s%s</%s></li>',
                $tag,
                $this->round($fontSize),
                $this->round($opacity),
                $linkAttributes,
                $tooltip,
                $this->escape($label),
                $accessibleValue,
                $tag
            );
        }

        if ($words === []) {
            return '<p class="statistics-chart-empty">Keine Daten vorhanden.</p>';
        }

        return '<ul class="statistics-cloud" role="list">' . implode('', $words) . '</ul>';
    }

    private function calculateRatio(int $value, int $minValue, int $maxValue): float
    {
        if ($maxValue <= $minValue) {
            return 0.5;
        }

        $lowerBound = sqrt($minValue);
        $upperBound = sqrt($maxValue);

        return (sqrt($value) - $lowerBound) / ($upperBound - $lowerBound);
    }
}
