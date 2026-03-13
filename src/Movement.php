<?php

declare(strict_types=1);

/**
 * A movement record that transfers quantity between two bins.
 */
class Movement
{
    private int $id = 0;
    private Bin $sourceBin;
    private Bin $destBin;
    private int $qty;
    private string $memo;

    public function __construct(Bin $sourceBin, Bin $destBin, int $qty, string $memo = '')
    {
        $this->sourceBin = $sourceBin;
        $this->destBin = $destBin;
        $this->qty = $qty;
        $this->memo = $memo;
    }

    public function id(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function sourceBin(): Bin
    {
        return $this->sourceBin;
    }

    public function destBin(): Bin
    {
        return $this->destBin;
    }

    public function qty(): int
    {
        return $this->qty;
    }

    public function memo(): string
    {
        return $this->memo;
    }
}
