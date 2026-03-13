<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Report formatting utilities for text-based output.
 *
 * Builds tabular and summary reports suitable for
 * terminal display or plain-text logs.
 */
class ReportFormatter
{
    /**
     * Format a warehouse overview as a text table.
     */
    public static function overview(Warehouse $warehouse): string
    {
        $lines = [];
        $lines[] = str_repeat('=', 50);
        $lines[] = '  WAREHOUSE OVERVIEW';
        $lines[] = str_repeat('=', 50);
        $lines[] = '';
        $lines[] = sprintf('  Bins:       %d', count($warehouse->bins()));
        $lines[] = sprintf('  Movements:  %d', count($warehouse->logEntries()));
        $lines[] = sprintf('  Total moved: %d units', $warehouse->totalMoved());
        $lines[] = '';
        $lines[] = str_repeat('-', 50);
        $lines[] = sprintf('  %-20s %-10s %s', 'BIN', 'KIND', 'QTY');
        $lines[] = str_repeat('-', 50);

        foreach ($warehouse->bins() as $bin) {
            $lines[] = sprintf(
                '  %-20s %-10s %d',
                $bin->name(),
                $bin->kind(),
                $bin->quantity()
            );
        }

        $lines[] = str_repeat('-', 50);
        $lines[] = '';
        return implode("\n", $lines) . "\n";
    }

    /**
     * Format the movement log as a text table.
     */
    public static function movementTable(Warehouse $warehouse): string
    {
        $lines = [];
        $lines[] = str_repeat('-', 65);
        $lines[] = sprintf(
            '  %-5s %-12s %-12s %-8s %s',
            'ID', 'SOURCE', 'DEST', 'QTY', 'MEMO'
        );
        $lines[] = str_repeat('-', 65);

        foreach ($warehouse->logEntries() as $m) {
            $lines[] = sprintf(
                '  %-5d %-12s %-12s %-8d %s',
                $m->id(),
                $m->sourceBin()->name(),
                $m->destBin()->name(),
                $m->qty(),
                $m->memo()
            );
        }

        $lines[] = str_repeat('-', 65);
        return implode("\n", $lines) . "\n";
    }

    /**
     * Format bin details with movement breakdown.
     */
    public static function binDetail(Bin $bin): string
    {
        $lines = [];
        $lines[] = sprintf('Bin: %s (%s)', $bin->name(), $bin->kind());
        $lines[] = sprintf('Quantity: %d', $bin->quantity());
        $lines[] = sprintf('Movements: %d', count($bin->movements()));
        $lines[] = '';

        $inbound = 0;
        $outbound = 0;
        foreach ($bin->movements() as $m) {
            if ($m->destBin() === $bin) {
                $inbound += $m->qty();
            }
            if ($m->sourceBin() === $bin) {
                $outbound += $m->qty();
            }
        }

        $lines[] = sprintf('  Inbound total:  %d', $inbound);
        $lines[] = sprintf('  Outbound total: %d', $outbound);
        $lines[] = sprintf('  Net:            %d', $inbound - $outbound);
        return implode("\n", $lines) . "\n";
    }
}
