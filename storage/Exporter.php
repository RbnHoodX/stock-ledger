<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

class Exporter
{
    private Warehouse $warehouse;

    public function __construct(Warehouse $warehouse)
    {
        $this->warehouse = $warehouse;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function toArray(): array
    {
        $result = [];
        foreach ($this->warehouse->logEntries() as $m) {
            $result[] = [
                'id' => $m->id(),
                'source' => $m->sourceBin()->name(),
                'dest' => $m->destBin()->name(),
                'qty' => $m->qty(),
                'memo' => $m->memo(),
            ];
        }
        return $result;
    }

    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT);
    }

    public function toCsv(): string
    {
        $lines = ["id,source,dest,qty,memo\n"];
        foreach ($this->warehouse->logEntries() as $m) {
            $lines[] = sprintf(
                "%d,%s,%s,%d,%s\n",
                $m->id(),
                $m->sourceBin()->name(),
                $m->destBin()->name(),
                $m->qty(),
                $m->memo()
            );
        }
        return implode('', $lines);
    }
}
