<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Model;

use Kniebes\IoCharts\Model\Interface\ParameterInterface;

class Parameter implements ParameterInterface
{
    public function __construct(
        private readonly array $items,
        private readonly string $labelKey = 'label',
        private readonly string $valueKey = 'value',
        private readonly int $viewBoxWidth = 640,
    )
    {
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getLabelKey(): string
    {
        return $this->labelKey;
    }

    public function getValueKey(): string
    {
        return $this->valueKey;
    }

    public function getViewBoxWidth(): int
    {
        return $this->viewBoxWidth;
    }
}
