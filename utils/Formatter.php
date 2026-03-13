<?php

declare(strict_types=1);

class Formatter
{
    public static function quantity(int $qty, string $unit = 'units'): string
    {
        return "$qty $unit";
    }

    public static function movement(Movement $m): string
    {
        return sprintf(
            '#%d: %d from %s to %s (%s)',
            $m->id(),
            $m->qty(),
            $m->sourceBin()->name(),
            $m->destBin()->name(),
            $m->memo() ?: 'no memo'
        );
    }

    public static function binSummary(Bin $bin): string
    {
        return sprintf('%s [%s]: %d units', $bin->name(), $bin->kind(), $bin->quantity());
    }
}
