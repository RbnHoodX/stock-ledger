<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Generates alert conditions based on warehouse state.
 *
 * Checks for low stock, overdrawn bins, high movement
 * volumes, and other configurable thresholds.
 */
class Alerts
{
    private Warehouse $warehouse;
    private int $lowStockThreshold;
    private int $highVolumeThreshold;

    public function __construct(
        Warehouse $warehouse,
        int $lowStockThreshold = 10,
        int $highVolumeThreshold = 100
    ) {
        $this->warehouse = $warehouse;
        $this->lowStockThreshold = $lowStockThreshold;
        $this->highVolumeThreshold = $highVolumeThreshold;
    }

    /**
     * Find bins with quantity below the low-stock threshold.
     *
     * @return array<string, int>
     */
    public function lowStock(): array
    {
        $result = [];
        foreach ($this->warehouse->bins() as $bin) {
            $qty = $bin->quantity();
            if ($qty >= 0 && $qty < $this->lowStockThreshold) {
                $result[$bin->name()] = $qty;
            }
        }
        ksort($result);
        return $result;
    }

    /**
     * Find bins with negative quantity (overdrawn).
     *
     * @return array<string, int>
     */
    public function overdrawn(): array
    {
        $result = [];
        foreach ($this->warehouse->bins() as $bin) {
            $qty = $bin->quantity();
            if ($qty < 0) {
                $result[$bin->name()] = $qty;
            }
        }
        ksort($result);
        return $result;
    }

    /**
     * Find movements with quantity above the high-volume threshold.
     *
     * @return Movement[]
     */
    public function highVolume(): array
    {
        $result = [];
        foreach ($this->warehouse->logEntries() as $m) {
            if ($m->qty() >= $this->highVolumeThreshold) {
                $result[] = $m;
            }
        }
        return $result;
    }

    /**
     * Check if any alert conditions are active.
     */
    public function hasAlerts(): bool
    {
        return count($this->lowStock()) > 0
            || count($this->overdrawn()) > 0
            || count($this->highVolume()) > 0;
    }

    /**
     * Generate a text summary of all active alerts.
     */
    public function summary(): string
    {
        $lines = ["=== Alerts ===\n"];

        $low = $this->lowStock();
        if (count($low) > 0) {
            $lines[] = "Low stock:\n";
            foreach ($low as $name => $qty) {
                $lines[] = sprintf("  %s: %d units\n", $name, $qty);
            }
        }

        $over = $this->overdrawn();
        if (count($over) > 0) {
            $lines[] = "Overdrawn:\n";
            foreach ($over as $name => $qty) {
                $lines[] = sprintf("  %s: %d units\n", $name, $qty);
            }
        }

        $high = $this->highVolume();
        if (count($high) > 0) {
            $lines[] = sprintf("High volume movements: %d\n", count($high));
        }

        if (!$this->hasAlerts()) {
            $lines[] = "No alerts.\n";
        }

        return implode('', $lines);
    }
}
