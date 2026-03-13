<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Analyses movement trends over the log sequence.
 *
 * Works with movement ids as a proxy for time ordering
 * to detect patterns and compute rolling metrics.
 */
class Trends
{
    private Warehouse $warehouse;

    public function __construct(Warehouse $warehouse)
    {
        $this->warehouse = $warehouse;
    }

    /**
     * Compute a simple moving average of quantity over a window size.
     *
     * @return float[]
     */
    public function movingAverage(int $window): array
    {
        $entries = $this->warehouse->logEntries();
        if ($window <= 0 || count($entries) === 0) {
            return [];
        }
        $result = [];
        $buffer = [];
        foreach ($entries as $m) {
            $buffer[] = $m->qty();
            if (count($buffer) > $window) {
                array_shift($buffer);
            }
            $result[] = array_sum($buffer) / count($buffer);
        }
        return $result;
    }

    /**
     * Compute the variance of movement quantities.
     */
    public function quantityVariance(): float
    {
        $entries = $this->warehouse->logEntries();
        $n = count($entries);
        if ($n === 0) {
            return 0.0;
        }
        $mean = 0.0;
        foreach ($entries as $m) {
            $mean += $m->qty();
        }
        $mean /= $n;
        $sumSq = 0.0;
        foreach ($entries as $m) {
            $diff = $m->qty() - $mean;
            $sumSq += $diff * $diff;
        }
        return $sumSq / $n;
    }

    /**
     * Compute the standard deviation of movement quantities.
     */
    public function quantityStdDev(): float
    {
        return sqrt($this->quantityVariance());
    }

    /**
     * Return the median movement quantity.
     */
    public function medianQuantity(): float
    {
        $entries = $this->warehouse->logEntries();
        $n = count($entries);
        if ($n === 0) {
            return 0.0;
        }
        $values = [];
        foreach ($entries as $m) {
            $values[] = $m->qty();
        }
        sort($values);
        $mid = intdiv($n, 2);
        if ($n % 2 === 0) {
            return ($values[$mid - 1] + $values[$mid]) / 2.0;
        }
        return (float) $values[$mid];
    }

    /**
     * Detect whether quantities are trending upward.
     *
     * Returns true if the second half average exceeds the first half.
     */
    public function isIncreasing(): bool
    {
        $entries = $this->warehouse->logEntries();
        $n = count($entries);
        if ($n < 2) {
            return false;
        }
        $mid = intdiv($n, 2);
        $firstHalf = 0;
        $secondHalf = 0;
        foreach ($entries as $i => $m) {
            if ($i < $mid) {
                $firstHalf += $m->qty();
            } else {
                $secondHalf += $m->qty();
            }
        }
        $firstAvg = $firstHalf / $mid;
        $secondAvg = $secondHalf / ($n - $mid);
        return $secondAvg > $firstAvg;
    }

    /**
     * Return the range (max - min) of movement quantities.
     */
    public function quantityRange(): int
    {
        $entries = $this->warehouse->logEntries();
        if (count($entries) === 0) {
            return 0;
        }
        $min = PHP_INT_MAX;
        $max = PHP_INT_MIN;
        foreach ($entries as $m) {
            $q = $m->qty();
            if ($q < $min) { $min = $q; }
            if ($q > $max) { $max = $q; }
        }
        return $max - $min;
    }

    /**
     * Build a histogram of quantities using fixed-width buckets.
     *
     * @return array<string, int>
     */
    public function quantityHistogram(int $bucketSize = 10): array
    {
        $entries = $this->warehouse->logEntries();
        $hist = [];
        foreach ($entries as $m) {
            $bucket = intdiv($m->qty(), $bucketSize) * $bucketSize;
            $label = $bucket . '-' . ($bucket + $bucketSize - 1);
            $hist[$label] = ($hist[$label] ?? 0) + 1;
        }
        ksort($hist);
        return $hist;
    }
}
