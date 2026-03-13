<?php

declare(strict_types=1);

class Search
{
    /**
     * @param Movement[] $movements
     * @return Movement[]
     */
    public static function byMemo(array $movements, string $needle): array
    {
        $needle = strtolower(trim($needle));
        $result = [];
        foreach ($movements as $m) {
            if (strtolower(trim($m->memo())) === $needle) {
                $result[] = $m;
            }
        }
        usort($result, fn(Movement $a, Movement $b) => $a->id() - $b->id());
        return $result;
    }

    /**
     * @param Bin[] $bins
     * @return Bin[]
     */
    public static function binsByKind(array $bins, string $kind): array
    {
        return array_values(array_filter(
            $bins,
            fn(Bin $b) => $b->kind() === $kind
        ));
    }
}
