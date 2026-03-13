<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Reconciles expected vs actual bin quantities.
 *
 * Used during physical counts to identify discrepancies
 * between system records and the warehouse floor.
 */
class Reconciler
{
    private Warehouse $warehouse;

    public function __construct(Warehouse $warehouse)
    {
        $this->warehouse = $warehouse;
    }

    /**
     * Compare system quantities against a physical count.
     *
     * @param array<string, int> $physicalCounts  bin name => counted qty
     * @return array<string, array{system: int, physical: int, diff: int}>
     */
    public function reconcile(array $physicalCounts): array
    {
        $result = [];
        foreach ($physicalCounts as $name => $counted) {
            $system = $this->warehouse->getBin($name)->quantity();
            $result[$name] = [
                'system' => $system,
                'physical' => $counted,
                'diff' => $counted - $system,
            ];
        }
        ksort($result);
        return $result;
    }

    /**
     * Return only bins where physical and system counts disagree.
     *
     * @param array<string, int> $physicalCounts
     * @return array<string, array{system: int, physical: int, diff: int}>
     */
    public function discrepancies(array $physicalCounts): array
    {
        $all = $this->reconcile($physicalCounts);
        return array_filter($all, fn(array $row) => $row['diff'] !== 0);
    }

    /**
     * Check if all physical counts match system records.
     *
     * @param array<string, int> $physicalCounts
     */
    public function isReconciled(array $physicalCounts): bool
    {
        return count($this->discrepancies($physicalCounts)) === 0;
    }

    /**
     * Compute the total absolute discrepancy.
     *
     * @param array<string, int> $physicalCounts
     */
    public function totalDiscrepancy(array $physicalCounts): int
    {
        $total = 0;
        foreach ($this->discrepancies($physicalCounts) as $row) {
            $total += abs($row['diff']);
        }
        return $total;
    }

    /**
     * Generate a reconciliation report as text.
     *
     * @param array<string, int> $physicalCounts
     */
    public function report(array $physicalCounts): string
    {
        $lines = ["=== Reconciliation Report ===\n"];
        $all = $this->reconcile($physicalCounts);
        foreach ($all as $name => $row) {
            $status = $row['diff'] === 0 ? 'OK' : sprintf('%+d', $row['diff']);
            $lines[] = sprintf(
                "  %s: system=%d physical=%d (%s)\n",
                $name,
                $row['system'],
                $row['physical'],
                $status
            );
        }
        $disc = $this->discrepancies($physicalCounts);
        $lines[] = sprintf(
            "\nDiscrepancies: %d of %d bins\n",
            count($disc),
            count($all)
        );
        return implode('', $lines);
    }
}
