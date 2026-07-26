<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Model;

use Kniebes\IoCharts\Model\Interface\ParameterInterface;

class PieParameter implements ParameterInterface
{
    /**
     * @param list<PieSlice> $slices     Die Segmente (je Beschriftung, Wert und Farbe).
     * @param int $diameter              Durchmesser des Kreises.
     * @param int $viewBoxWidth          Breite der Zeichenflaeche (Donut links, Legende rechts).
     *                                   Passend zu den anderen Diagrammen gewaehlt, damit Texte
     *                                   gleich gross skalieren.
     * @param float $innerRadiusRatio    Innenradius als Anteil des Aussenradius: 0 = Vollkreis (Pie),
     *                                   >0 = Donut (Default 0.6).
     * @param bool $showLegend           Legende neben dem Kreis anzeigen.
     * @param bool $showPercentLabels    Prozentzahlen auf den Segmenten anzeigen.
     */
    public function __construct(
        private readonly array $slices,
        private readonly int $diameter = 180,
        private readonly int $viewBoxWidth = 640,
        private readonly float $innerRadiusRatio = 0.6,
        private readonly bool $showLegend = true,
        private readonly bool $showPercentLabels = true,
    )
    {
    }

    /**
     * @return list<PieSlice>
     */
    public function getSlices(): array
    {
        return $this->slices;
    }

    public function getDiameter(): int
    {
        return $this->diameter;
    }

    public function getViewBoxWidth(): int
    {
        return $this->viewBoxWidth;
    }

    public function getInnerRadiusRatio(): float
    {
        return $this->innerRadiusRatio;
    }

    public function isShowLegend(): bool
    {
        return $this->showLegend;
    }

    public function isShowPercentLabels(): bool
    {
        return $this->showPercentLabels;
    }

    /**
     * Summe aller Segmentwerte (Basis fuer Anteile und Leerpruefung).
     */
    public function getTotal(): int
    {
        $total = 0;
        foreach ($this->slices as $slice) {
            $total += $slice->getValue();
        }

        return $total;
    }
}
