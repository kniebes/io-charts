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
     */
    public function __construct(
        private readonly array $heatmap,
        private readonly array $horizontalHeads = ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'],
        private readonly array $horizontalHeadNames = [1 => 'Januar', 2 => 'Februar', 3 => 'März', 4 => 'April', 5 => 'Mai', 6 => 'Juni', 7 => 'Juli', 8 => 'August', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Dezember',]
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
}
