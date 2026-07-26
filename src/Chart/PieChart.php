<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Chart;

use Kniebes\IoCharts\Chart\Abstract\AbstractChart;
use Kniebes\IoCharts\Model\Interface\ParameterInterface;
use Kniebes\IoCharts\Model\PieParameter;

/**
 * @extends AbstractChart<PieParameter>
 */
class PieChart extends AbstractChart
{
    public function renderChart(ParameterInterface $parameter): string
    {
        $parameter = $this->ensure($parameter, PieParameter::class);

        $slices = $parameter->getSlices();
        $total = $parameter->getTotal();

        if ($slices === [] || $total <= 0) {
            return '<p class="statistics-chart-empty">Keine Daten vorhanden.</p>';
        }

        $padding = 8;
        $diameter = $parameter->getDiameter();
        $radius = $diameter / 2;
        $innerRadius = $radius * $parameter->getInnerRadiusRatio();

        $viewBoxWidth = $parameter->getViewBoxWidth();
        $centerX = $padding + $radius;
        $centerY = $padding + $radius;

        $elements = [];

        // Ein einzelnes Segment mit ~100 % laesst sich nicht als Bogen zeichnen -> Kreis bzw. Ring.
        $drawnSlices = array_values(array_filter($slices, static fn($slice): bool => $slice->getValue() > 0));
        if (count($drawnSlices) === 1) {
            $slice = $drawnSlices[0];
            if ($innerRadius > 0) {
                $elements[] = sprintf(
                    '<circle cx="%s" cy="%s" r="%s" fill="none" stroke="%s" stroke-width="%s"><title>%s: %s (100 %%)</title></circle>',
                    $this->round($centerX), $this->round($centerY), $this->round(($radius + $innerRadius) / 2),
                    $this->escape($slice->getColor()), $this->round($radius - $innerRadius),
                    $this->escape($slice->getLabel()), $this->formatNumber($slice->getValue())
                );
            } else {
                $elements[] = sprintf(
                    '<circle class="pie-slice" cx="%s" cy="%s" r="%s" fill="%s"><title>%s: %s (100 %%)</title></circle>',
                    $this->round($centerX), $this->round($centerY), $this->round($radius),
                    $this->escape($slice->getColor()),
                    $this->escape($slice->getLabel()), $this->formatNumber($slice->getValue())
                );
            }
        } else {
            $angle = -90.0; // oben starten
            foreach ($slices as $slice) {
                $value = $slice->getValue();
                if ($value <= 0) {
                    continue;
                }

                $fraction = $value / $total;
                $sweep = $fraction * 360;
                $startAngle = $angle;
                $endAngle = $angle + $sweep;
                $angle = $endAngle;

                $largeArc = $sweep > 180 ? 1 : 0;
                $percent = (int) round($fraction * 100);

                $elements[] = sprintf(
                    '<path class="pie-slice" fill="%s" d="%s"><title>%s: %s (%d %%)</title></path>',
                    $this->escape($slice->getColor()),
                    $this->buildSectorPath($centerX, $centerY, $radius, $innerRadius, $startAngle, $endAngle, $largeArc),
                    $this->escape($slice->getLabel()), $this->formatNumber($value), $percent
                );

                // Prozent-Label mittig im Segment, nur ab 5 % (sonst zu eng).
                if ($parameter->isShowPercentLabels() && $fraction >= 0.05) {
                    $labelRadius = $innerRadius > 0 ? ($radius + $innerRadius) / 2 : $radius * 0.6;
                    [$labelX, $labelY] = $this->pointOnCircle($centerX, $centerY, $labelRadius, $startAngle + $sweep / 2);
                    $elements[] = sprintf(
                        '<text class="pie-label" x="%s" y="%s" text-anchor="middle" dominant-baseline="middle">%d %%</text>',
                        $this->round($labelX), $this->round($labelY), $percent
                    );
                }
            }
        }

        $circleHeight = 2 * $padding + $diameter;
        $viewBoxHeight = (float) $circleHeight;

        if ($parameter->isShowLegend()) {
            $rowHeight = 20;
            $swatch = 11;
            $legendX = 2 * $padding + $diameter + 16;
            $legendBlockHeight = count($slices) * $rowHeight;
            // Legende vertikal an der Donut-Mitte ausrichten.
            $legendTop = max((float) $padding, $centerY - $legendBlockHeight / 2);

            foreach ($slices as $index => $slice) {
                $rowY = $legendTop + $index * $rowHeight;
                $centerRowY = $rowY + $swatch / 2;
                $percent = (int) round($slice->getValue() / $total * 100);

                $elements[] = sprintf(
                    '<rect class="pie-legend-swatch" x="%s" y="%s" width="%d" height="%d" rx="2" fill="%s" />',
                    $legendX, $this->round($rowY), $swatch, $swatch, $this->escape($slice->getColor())
                );
                $elements[] = sprintf(
                    '<text class="pie-legend" x="%s" y="%s" dominant-baseline="middle">%s: %s (%d %%)</text>',
                    $legendX + $swatch + 6, $this->round($centerRowY),
                    $this->escape($slice->getLabel()), $this->formatNumber($slice->getValue()), $percent
                );
            }

            $viewBoxHeight = max($viewBoxHeight, $legendTop + $legendBlockHeight + $padding);
        }

        return $this->wrap($elements, $viewBoxWidth, (int) ceil($viewBoxHeight), 'statistics-pie-svg');
    }

    /**
     * Pfad fuer ein (Ring-)Sektor-Segment. Bei innerRadius 0 ein Tortenstueck, sonst ein
     * Donut-Ringausschnitt.
     */
    private function buildSectorPath(
        float $centerX,
        float $centerY,
        float $radius,
        float $innerRadius,
        float $startAngle,
        float $endAngle,
        int $largeArc
    ): string {
        [$outerStartX, $outerStartY] = $this->pointOnCircle($centerX, $centerY, $radius, $startAngle);
        [$outerEndX, $outerEndY] = $this->pointOnCircle($centerX, $centerY, $radius, $endAngle);

        if ($innerRadius <= 0) {
            return sprintf(
                'M %s %s L %s %s A %s %s 0 %d 1 %s %s Z',
                $this->round($centerX), $this->round($centerY),
                $this->round($outerStartX), $this->round($outerStartY),
                $this->round($radius), $this->round($radius), $largeArc,
                $this->round($outerEndX), $this->round($outerEndY)
            );
        }

        [$innerEndX, $innerEndY] = $this->pointOnCircle($centerX, $centerY, $innerRadius, $endAngle);
        [$innerStartX, $innerStartY] = $this->pointOnCircle($centerX, $centerY, $innerRadius, $startAngle);

        return sprintf(
            'M %s %s A %s %s 0 %d 1 %s %s L %s %s A %s %s 0 %d 0 %s %s Z',
            $this->round($outerStartX), $this->round($outerStartY),
            $this->round($radius), $this->round($radius), $largeArc,
            $this->round($outerEndX), $this->round($outerEndY),
            $this->round($innerEndX), $this->round($innerEndY),
            $this->round($innerRadius), $this->round($innerRadius), $largeArc,
            $this->round($innerStartX), $this->round($innerStartY)
        );
    }

    /**
     * Punkt auf einem Kreis. Winkel in Grad, 0 = rechts, -90 = oben (SVG-Y zeigt nach unten).
     *
     * @return array{float, float}
     */
    private function pointOnCircle(float $centerX, float $centerY, float $radius, float $angleDegrees): array
    {
        $radians = deg2rad($angleDegrees);

        return [
            $centerX + $radius * cos($radians),
            $centerY + $radius * sin($radians),
        ];
    }
}
