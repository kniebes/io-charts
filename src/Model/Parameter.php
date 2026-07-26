<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Model;

use Kniebes\IoCharts\Model\Interface\ParameterInterface;

/**
 * @phpstan-type DataPoint array<string, string|int>
 */
class Parameter implements ParameterInterface
{
    /**
     * @param list<DataPoint> $items Datenpunkte, je ein assoziatives Array mit
     *                               mindestens den Schluesseln aus $labelKey und $valueKey.
     */
    public function __construct(
        private readonly array $items,
        private readonly string $labelKey = 'label',
        private readonly string $valueKey = 'value',
        private readonly int $viewBoxWidth = 640,
    )
    {
    }

    /**
     * @return list<DataPoint>
     */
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
