<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Model;

use Kniebes\IoCharts\Model\Interface\ParameterInterface;

class HeatmapParameters implements ParameterInterface
{
    public function __construct(
        private readonly array $heatmap,
        private readonly array $horizontalHeads = ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'],
        private readonly array $horizontalHeadNames = [1 => 'Januar', 2 => 'Februar', 3 => 'März', 4 => 'April', 5 => 'Mai', 6 => 'Juni', 7 => 'Juli', 8 => 'August', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Dezember',]
    )
    {
    }

    public function getHeatmap(): array
    {
        return $this->heatmap;
    }

    public function getHorizontalHeads(): array
    {
        return $this->horizontalHeads;
    }

    public function getHorizontalHeadNames(): array
    {
        return $this->horizontalHeadNames;
    }
}
