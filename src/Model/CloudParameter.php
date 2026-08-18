<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Model;

use Kniebes\IoCharts\Model\Interface\ParameterInterface;

/**
 * @phpstan-type DataPoint array<string, string|int>
 */
class CloudParameter implements ParameterInterface
{
    /**
     * @param list<DataPoint> $items Datenpunkte, je ein assoziatives Array mit
     *                               mindestens den Schluesseln aus $labelKey und $valueKey.
     *                               Die Reihenfolge bestimmt die Anordnung in der Wolke.
     * @param string $labelKey       Schluessel der Beschriftung.
     * @param string $valueKey       Schluessel des Zahlwerts, der Schriftgroesse und Deckkraft steuert.
     * @param string $urlKey         Schluessel eines optionalen Ziels. Datenpunkte, die ihn
     *                               gefuellt mitbringen, werden als Link ausgegeben, die uebrigen
     *                               als reiner Text.
     * @param float $minFontSize     Schriftgroesse des kleinsten Werts, in Pixeln.
     * @param float $maxFontSize     Schriftgroesse des groessten Werts, in Pixeln.
     * @param float $minOpacity      Deckkraft des kleinsten Werts.
     * @param float $maxOpacity      Deckkraft des groessten Werts.
     * @param bool $openLinksInNewTab Ob verlinkte Eintraege in einem neuen Tab oeffnen.
     * @param string $valueUnit      Einheit hinter dem Zahlwert, z. B. 'Filme'. Erscheint im
     *                               Tooltip und im ausgeblendeten Text fuer Screenreader.
     *                               Leer = nur die nackte Zahl.
     */
    public function __construct(
        private readonly array $items,
        private readonly string $labelKey = 'label',
        private readonly string $valueKey = 'value',
        private readonly string $urlKey = 'url',
        private readonly float $minFontSize = 11.0,
        private readonly float $maxFontSize = 30.0,
        private readonly float $minOpacity = 0.45,
        private readonly float $maxOpacity = 1.0,
        private readonly bool $openLinksInNewTab = false,
        private readonly string $valueUnit = '',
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

    public function getUrlKey(): string
    {
        return $this->urlKey;
    }

    public function getMinFontSize(): float
    {
        return $this->minFontSize;
    }

    public function getMaxFontSize(): float
    {
        return $this->maxFontSize;
    }

    public function getMinOpacity(): float
    {
        return $this->minOpacity;
    }

    public function getMaxOpacity(): float
    {
        return $this->maxOpacity;
    }

    public function shouldOpenLinksInNewTab(): bool
    {
        return $this->openLinksInNewTab;
    }

    public function getValueUnit(): string
    {
        return $this->valueUnit;
    }
}
