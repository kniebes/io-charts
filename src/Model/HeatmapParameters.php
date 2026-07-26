<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Model;

use Kniebes\IoCharts\Model\Interface\ParameterInterface;

/**
 * @phpstan-type Heatmap array{
 *     rows: list<array{year: int, months: array<int, int>}>,
 *     maxValue: int
 * }
 */
class HeatmapParameters implements ParameterInterface
{
    /**
     * @param Heatmap $heatmap             Zeilen je Jahr mit Monatswerten sowie dem Maximalwert.
     * @param list<string> $horizontalHeads     Spaltenkoepfe (Monats-Initialen), spaltenweise indiziert.
     * @param array<int, string> $horizontalHeadNames Volle Monatsnamen, indiziert 1..12, fuer die Tooltips.
     * @param int $cellWidth  Breite einer Zelle.
     * @param int $cellHeight Hoehe einer Zelle.
     * @param int $pitchX     Horizontaler Abstand von Spalte zu Spalte (Zelle plus Luecke).
     * @param int $pitchY     Vertikaler Abstand von Zeile zu Zeile (Zelle plus Luecke).
     * @param int $gridLeft   Linker Rand des Rasters (Platz fuer die Jahres-Beschriftung).
     * @param int $gridTop    Oberer Rand des Rasters (Platz fuer die Monats-Kopfzeile).
     */
    public function __construct(
        private readonly array $heatmap,
        private readonly array $horizontalHeads = ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'],
        private readonly array $horizontalHeadNames = [1 => 'Januar', 2 => 'Februar', 3 => 'März', 4 => 'April', 5 => 'Mai', 6 => 'Juni', 7 => 'Juli', 8 => 'August', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Dezember',],
        private readonly int $cellWidth = 46,
        private readonly int $cellHeight = 18,
        private readonly int $pitchX = 50,
        private readonly int $pitchY = 21,
        private readonly int $gridLeft = 40,
        private readonly int $gridTop = 18,
    )
    {
    }

    /**
     * @return Heatmap
     */
    public function getHeatmap(): array
    {
        return $this->heatmap;
    }

    /**
     * @return list<string>
     */
    public function getHorizontalHeads(): array
    {
        return $this->horizontalHeads;
    }

    /**
     * @return array<int, string>
     */
    public function getHorizontalHeadNames(): array
    {
        return $this->horizontalHeadNames;
    }

    public function getCellWidth(): int
    {
        return $this->cellWidth;
    }

    public function getCellHeight(): int
    {
        return $this->cellHeight;
    }

    public function getPitchX(): int
    {
        return $this->pitchX;
    }

    public function getPitchY(): int
    {
        return $this->pitchY;
    }

    public function getGridLeft(): int
    {
        return $this->gridLeft;
    }

    public function getGridTop(): int
    {
        return $this->gridTop;
    }
}
