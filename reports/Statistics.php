<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

class Statistics
{
    private Warehouse $warehouse;

    public function __construct(Warehouse $warehouse)
    {
        $this->warehouse = $warehouse;
    }

    public function movementCount(): int
    {
        return count($this->warehouse->logEntries());
    }

    public function averageQty(): float
    {
        $entries = $this->warehouse->logEntries();
        if (count($entries) === 0) {
            return 0.0;
        }
        $total = 0;
        foreach ($entries as $m) {
            $total += $m->qty();
        }
        return $total / count($entries);
    }

    /**
     * @return array<string, int>
     */
    public function qtyByBin(): array
    {
        $result = [];
        foreach ($this->warehouse->bins() as $bin) {
            $result[$bin->name()] = $bin->quantity();
        }
        return $result;
    }
}
