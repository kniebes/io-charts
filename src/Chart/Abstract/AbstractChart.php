<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Chart\Abstract;

use Kniebes\IoCharts\Model\Interface\ParameterInterface;

/**
 * @template TParam of ParameterInterface
 */
abstract class AbstractChart
{
    /**
     * @param TParam $parameter
     */
    abstract public function renderChart(ParameterInterface $parameter): string;

    /**
     * Stellt sicher, dass der uebergebene Parameter vom erwarteten Typ ist, und
     * gibt ihn typverengt zurueck. Ersetzt den wiederholten instanceof-Guard in
     * den einzelnen Diagrammklassen.
     *
     * @template T of ParameterInterface
     * @param class-string<T> $expected
     * @return T
     */
    protected function ensure(ParameterInterface $parameter, string $expected): ParameterInterface
    {
        if (!$parameter instanceof $expected) {
            throw new \InvalidArgumentException(
                $expected . ' erwartet, ' . $parameter::class . ' erhalten'
            );
        }

        return $parameter;
    }

    /**
     * @param list<string> $elements
     */
    protected function wrap(array $elements, int $width, int $height, string $extraClass = ''): string
    {
        $class = 'statistics-chart-svg' . ($extraClass !== '' ? ' ' . $extraClass : '');

        return sprintf(
            '<svg class="%s" viewBox="0 0 %d %d" role="img" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">%s</svg>',
            $class, $width, $height, implode('', $elements)
        );
    }

    /**
     * Rundet einen Rohwert auf eine "schoene" Schrittweite (1, 2, 5 * Zehnerpotenz)
     * fuer die Y-Achsen-Ticks.
     */
    protected function niceStep(int $rough): int
    {
        if ($rough <= 1) {
            return 1;
        }
        $magnitude = 10 ** (int) floor(log10($rough));
        $residual = $rough / $magnitude;
        $factor = match (true) {
            $residual > 5 => 10,
            $residual > 2 => 5,
            $residual > 1 => 2,
            default => 1,
        };

        return (int) ($factor * $magnitude);
    }

    protected function round(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }

    protected function formatNumber(int $value): string
    {
        return number_format($value, 0, ',', '.');
    }

    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES);
    }
}
