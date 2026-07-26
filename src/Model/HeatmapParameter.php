<?php declare(strict_types=1);

namespace Kniebes\IoCharts\Model;

use Kniebes\IoCharts\Model\Interface\ParameterInterface;

class HeatmapParameter implements ParameterInterface
{
    /**
     * @param list<HeatmapRow> $rows          Zeilen des Rasters (je Beschriftung plus Zellwerte).
     * @param list<string> $columnHeads       Kurze Spaltenkoepfe (Default: Monats-Initialen), spaltenweise indiziert.
     * @param array<int, string> $columnLabels Volle Spaltennamen fuer die Tooltips (Default: Monatsnamen), spaltenweise indiziert.
     * @param int|null $maxValue              Hoechster Zellwert fuer die Graustufen-Skala; null = aus den Zeilen ableiten.
     * @param int $cellWidth  Breite einer Zelle.
     * @param int $cellHeight Hoehe einer Zelle.
     * @param int $pitchX     Horizontaler Abstand von Spalte zu Spalte (Zelle plus Luecke).
     * @param int $pitchY     Vertikaler Abstand von Zeile zu Zeile (Zelle plus Luecke).
     * @param int $gridLeft   Linker Rand des Rasters (Platz fuer die Zeilen-Beschriftung).
     * @param int $gridTop    Oberer Rand des Rasters (Platz fuer die Spalten-Kopfzeile).
     */
    public function __construct(
        private readonly array $rows,
        private readonly array $columnHeads = ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'],
        private readonly array $columnLabels = ['Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'],
        private readonly ?int $maxValue = null,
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
     * @return list<HeatmapRow>
     */
    public function getRows(): array
    {
        return $this->rows;
    }

    /**
     * @return list<string>
     */
    public function getColumnHeads(): array
    {
        return $this->columnHeads;
    }

    /**
     * @return array<int, string>
     */
    public function getColumnLabels(): array
    {
        return $this->columnLabels;
    }

    /**
     * Hoechster Zellwert ueber alle Zeilen. Wird aus den Daten abgeleitet, wenn beim
     * Konstruieren kein expliziter Wert uebergeben wurde.
     */
    public function getMaxValue(): int
    {
        if ($this->maxValue !== null) {
            return $this->maxValue;
        }

        $max = 0;
        foreach ($this->rows as $row) {
            foreach ($row->getCells() as $cell) {
                $max = max($max, $cell);
            }
        }

        return $max;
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
