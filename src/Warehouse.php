<?php

declare(strict_types=1);

require_once __DIR__ . '/Bin.php';
require_once __DIR__ . '/Movement.php';
require_once __DIR__ . '/Register.php';

/**
 * Warehouse inventory management system.
 *
 * Tracks bins of inventory and movements between them.
 * Every transfer debits one bin and credits another by
 * the same quantity, keeping the total inventory balanced.
 */
class Warehouse
{
    /** @var array<string, Bin> */
    private array $bins = [];
    private Register $register;

    public function __construct()
    {
        $this->register = new Register();
    }

    public function createBin(string $name, string $kind = 'supply'): Bin
    {
        if (isset($this->bins[$name])) {
            throw new RuntimeException("bin '$name' already exists");
        }
        $bin = new Bin($name, $kind);
        $this->bins[$name] = $bin;
        return $bin;
    }

    public function getBin(string $name): Bin
    {
        if (!isset($this->bins[$name])) {
            throw new RuntimeException("bin '$name' not found");
        }
        return $this->bins[$name];
    }

    /** @return Bin[] */
    public function bins(): array
    {
        return array_values($this->bins);
    }

    public function transfer(string $sourceName, string $destName, int $qty, string $memo = ''): Movement
    {
        if ($qty <= 0) {
            throw new InvalidArgumentException('quantity must be positive');
        }
        $source = $this->getBin($sourceName);
        $dest = $this->getBin($destName);
        $movement = new Movement($source, $dest, $qty, $memo);
        $this->register->record($movement);
        return $movement;
    }

    /** @return Movement[] */
    public function logEntries(): array
    {
        return $this->register->entries();
    }

    public function totalMoved(): int
    {
        $total = 0;
        foreach ($this->register->entries() as $m) {
            $total += $m->qty();
        }
        return $total;
    }
}
