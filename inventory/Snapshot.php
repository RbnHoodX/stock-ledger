<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Captures a point-in-time snapshot of warehouse state.
 *
 * Useful for comparing state before and after a batch
 * of movements, or for audit records.
 */
class Snapshot
{
    /** @var array<string, array{name: string, kind: string, quantity: int}> */
    private array $binStates;
    private int $movementCount;
    private int $totalMoved;

    private function __construct(array $binStates, int $movementCount, int $totalMoved)
    {
        $this->binStates = $binStates;
        $this->movementCount = $movementCount;
        $this->totalMoved = $totalMoved;
    }

    public static function capture(Warehouse $warehouse): self
    {
        $states = [];
        foreach ($warehouse->bins() as $bin) {
            $states[$bin->name()] = [
                'name' => $bin->name(),
                'kind' => $bin->kind(),
                'quantity' => $bin->quantity(),
            ];
        }
        return new self(
            $states,
            count($warehouse->logEntries()),
            $warehouse->totalMoved()
        );
    }

    public function movementCount(): int
    {
        return $this->movementCount;
    }

    public function totalMoved(): int
    {
        return $this->totalMoved;
    }

    /**
     * @return array<string, array{name: string, kind: string, quantity: int}>
     */
    public function binStates(): array
    {
        return $this->binStates;
    }

    public function binQuantity(string $name): int
    {
        if (!isset($this->binStates[$name])) {
            throw new RuntimeException("bin '$name' not in snapshot");
        }
        return $this->binStates[$name]['quantity'];
    }

    /** @return string[] */
    public function binNames(): array
    {
        $names = array_keys($this->binStates);
        sort($names);
        return $names;
    }

    public function binCount(): int
    {
        return count($this->binStates);
    }

    /**
     * Compute the difference in quantity for each bin between two snapshots.
     *
     * @return array<string, int>
     */
    public static function diff(self $before, self $after): array
    {
        $result = [];
        foreach ($after->binStates as $name => $state) {
            $prev = $before->binStates[$name]['quantity'] ?? 0;
            $result[$name] = $state['quantity'] - $prev;
        }
        ksort($result);
        return $result;
    }

    /**
     * Serialize the snapshot to an array for storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'bins' => $this->binStates,
            'movement_count' => $this->movementCount,
            'total_moved' => $this->totalMoved,
        ];
    }
}
