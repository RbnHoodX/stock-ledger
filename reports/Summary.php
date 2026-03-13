<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';
require_once __DIR__ . '/../utils/Formatter.php';

class Summary
{
    private Warehouse $warehouse;

    public function __construct(Warehouse $warehouse)
    {
        $this->warehouse = $warehouse;
    }

    public function inventoryReport(): string
    {
        $lines = ["=== Inventory Report ===\n"];
        foreach ($this->warehouse->bins() as $bin) {
            $lines[] = Formatter::binSummary($bin) . "\n";
        }
        $lines[] = sprintf("\nTotal moved: %d units\n", $this->warehouse->totalMoved());
        return implode('', $lines);
    }

    public function movementLog(): string
    {
        $lines = ["=== Movement Log ===\n"];
        foreach ($this->warehouse->logEntries() as $m) {
            $lines[] = Formatter::movement($m) . "\n";
        }
        return implode('', $lines);
    }
}
