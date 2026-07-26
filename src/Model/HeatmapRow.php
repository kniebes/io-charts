<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Model;

/**
 * Eine Zeile des Heatmap-Rasters: eine Beschriftung und die Zellwerte, in
 * Spaltenreihenfolge (0-basiert, ausgerichtet an columnHeads/columnLabels).
 */
class HeatmapRow
{
    /**
     * @param list<int> $cells Zellwerte in Spaltenreihenfolge.
     */
    public function __construct(
        private readonly string $label,
        private readonly array $cells,
    )
    {
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * @return list<int>
     */
    public function getCells(): array
    {
        return $this->cells;
    }
}
