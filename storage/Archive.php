<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Provides archival and retrieval of warehouse snapshots.
 *
 * Stores complete warehouse state as serializable arrays
 * that can be written to files or transmitted over the wire.
 */
class Archive
{
    /**
     * Serialize a warehouse to a full archive payload.
     *
     * @return array<string, mixed>
     */
    public static function pack(Warehouse $warehouse): array
    {
        $bins = [];
        foreach ($warehouse->bins() as $bin) {
            $bins[] = [
                'name' => $bin->name(),
                'kind' => $bin->kind(),
                'quantity' => $bin->quantity(),
            ];
        }

        $movements = [];
        foreach ($warehouse->logEntries() as $m) {
            $movements[] = [
                'id' => $m->id(),
                'source' => $m->sourceBin()->name(),
                'dest' => $m->destBin()->name(),
                'qty' => $m->qty(),
                'memo' => $m->memo(),
            ];
        }

        return [
            'version' => 1,
            'bin_count' => count($bins),
            'movement_count' => count($movements),
            'total_moved' => $warehouse->totalMoved(),
            'bins' => $bins,
            'movements' => $movements,
        ];
    }

    /**
     * Restore a warehouse from a packed archive.
     *
     * @param array<string, mixed> $data
     */
    public static function unpack(array $data): Warehouse
    {
        $wh = new Warehouse();

        foreach ($data['bins'] as $binData) {
            $wh->createBin($binData['name'], $binData['kind']);
        }

        foreach ($data['movements'] as $mData) {
            $wh->transfer(
                $mData['source'],
                $mData['dest'],
                $mData['qty'],
                $mData['memo']
            );
        }

        return $wh;
    }

    /**
     * Convert archive payload to JSON string.
     *
     * @param array<string, mixed> $data
     */
    public static function toJson(array $data): string
    {
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Parse a JSON archive string into an array.
     *
     * @return array<string, mixed>
     */
    public static function fromJson(string $json): array
    {
        $data = json_decode($json, true);
        if (!is_array($data) || !isset($data['version'])) {
            throw new InvalidArgumentException('invalid archive format');
        }
        return $data;
    }
}
