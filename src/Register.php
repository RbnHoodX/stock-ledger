<?php

declare(strict_types=1);

/**
 * Append-only register of inventory movements.
 */
class Register
{
    /** @var Movement[] */
    private array $entries = [];
    private int $counter = 0;

    public function record(Movement $movement): Movement
    {
        $this->counter++;
        $movement->setId($this->counter);
        $this->entries[] = $movement;
        $movement->sourceBin()->_addMovement($movement);
        $movement->destBin()->_addMovement($movement);
        return $movement;
    }

    /** @return Movement[] */
    public function entries(): array
    {
        return $this->entries;
    }
}
