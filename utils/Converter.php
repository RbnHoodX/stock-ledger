<?php

declare(strict_types=1);

/**
 * Data conversion utilities for the stock-ledger system.
 *
 * Handles transformations between internal representations
 * and external formats used by importers and exporters.
 */
class Converter
{
    /**
     * Convert a movement to a flat associative array.
     *
     * @return array<string, mixed>
     */
    public static function movementToRow(Movement $m): array
    {
        return [
            'id' => $m->id(),
            'source' => $m->sourceBin()->name(),
            'dest' => $m->destBin()->name(),
            'qty' => $m->qty(),
            'memo' => $m->memo(),
        ];
    }

    /**
     * Convert a bin to a summary array.
     *
     * @return array<string, mixed>
     */
    public static function binToRow(Bin $bin): array
    {
        return [
            'name' => $bin->name(),
            'kind' => $bin->kind(),
            'quantity' => $bin->quantity(),
            'movement_count' => count($bin->movements()),
        ];
    }

    /**
     * Convert an array of movements to a table of rows.
     *
     * @param Movement[] $movements
     * @return array<int, array<string, mixed>>
     */
    public static function movementsToTable(array $movements): array
    {
        return array_map([self::class, 'movementToRow'], $movements);
    }

    /**
     * Convert an array of bins to a table of rows.
     *
     * @param Bin[] $bins
     * @return array<int, array<string, mixed>>
     */
    public static function binsToTable(array $bins): array
    {
        return array_map([self::class, 'binToRow'], $bins);
    }

    /**
     * Format a quantity with a thousands separator.
     */
    public static function formatQty(int $qty): string
    {
        return number_format($qty, 0, '.', ',');
    }

    /**
     * Parse a quantity string, stripping commas and whitespace.
     */
    public static function parseQty(string $raw): int
    {
        $cleaned = str_replace([',', ' '], '', trim($raw));
        if (!is_numeric($cleaned)) {
            throw new InvalidArgumentException("invalid quantity: $raw");
        }
        return (int) $cleaned;
    }
}
