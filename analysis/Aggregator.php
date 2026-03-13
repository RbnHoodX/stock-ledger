<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Aggregates movement data for analytical queries.
 *
 * Provides grouped summaries, running totals, and
 * distribution breakdowns over the movement log.
 */
class Aggregator
{
    private Warehouse $warehouse;

    public function __construct(Warehouse $warehouse)
    {
        $this->warehouse = $warehouse;
    }

    /**
     * Group movements by their memo text and count occurrences.
     *
     * @return array<string, int>
     */
    public function countByMemo(): array
    {
        $counts = [];
        foreach ($this->warehouse->logEntries() as $m) {
            $key = $m->memo() ?: '(empty)';
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }
        ksort($counts);
        return $counts;
    }

    /**
     * Group total quantity moved by memo.
     *
     * @return array<string, int>
     */
    public function qtyByMemo(): array
    {
        $sums = [];
        foreach ($this->warehouse->logEntries() as $m) {
            $key = $m->memo() ?: '(empty)';
            $sums[$key] = ($sums[$key] ?? 0) + $m->qty();
        }
        ksort($sums);
        return $sums;
    }

    /**
     * Group movement count by destination bin.
     *
     * @return array<string, int>
     */
    public function countByDestBin(): array
    {
        $counts = [];
        foreach ($this->warehouse->logEntries() as $m) {
            $name = $m->destBin()->name();
            $counts[$name] = ($counts[$name] ?? 0) + 1;
        }
        ksort($counts);
        return $counts;
    }

    /**
     * Group movement count by source bin.
     *
     * @return array<string, int>
     */
    public function countBySourceBin(): array
    {
        $counts = [];
        foreach ($this->warehouse->logEntries() as $m) {
            $name = $m->sourceBin()->name();
            $counts[$name] = ($counts[$name] ?? 0) + 1;
        }
        ksort($counts);
        return $counts;
    }

    /**
     * Compute cumulative quantity moved after each movement.
     *
     * @return int[]
     */
    public function runningTotal(): array
    {
        $running = [];
        $total = 0;
        foreach ($this->warehouse->logEntries() as $m) {
            $total += $m->qty();
            $running[] = $total;
        }
        return $running;
    }

    /**
     * Find the movement with the largest quantity.
     */
    public function largestMovement(): ?Movement
    {
        $best = null;
        foreach ($this->warehouse->logEntries() as $m) {
            if ($best === null || $m->qty() > $best->qty()) {
                $best = $m;
            }
        }
        return $best;
    }

    /**
     * Find the movement with the smallest quantity.
     */
    public function smallestMovement(): ?Movement
    {
        $best = null;
        foreach ($this->warehouse->logEntries() as $m) {
            if ($best === null || $m->qty() < $best->qty()) {
                $best = $m;
            }
        }
        return $best;
    }

    /**
     * Return unique memo values across all movements, sorted.
     *
     * @return string[]
     */
    public function uniqueMemos(): array
    {
        $memos = [];
        foreach ($this->warehouse->logEntries() as $m) {
            $memo = trim($m->memo());
            if ($memo !== '') {
                $memos[strtolower($memo)] = $memo;
            }
        }
        $result = array_values($memos);
        sort($result, SORT_STRING | SORT_FLAG_CASE);
        return $result;
    }
}
