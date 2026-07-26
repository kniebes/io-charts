<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Model;

/**
 * Ein Segment des Torten-/Donut-Diagramms: Beschriftung, Wert und Fuellfarbe.
 */
class PieSlice
{
    public function __construct(
        private readonly string $label,
        private readonly int $value,
        private readonly string $color,
    )
    {
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function getColor(): string
    {
        return $this->color;
    }
}
