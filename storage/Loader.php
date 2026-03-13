<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

class Loader
{
    /**
     * @param array<int, array<string, mixed>> $data
     */
    public static function fromArray(array $data): Warehouse
    {
        $wh = new Warehouse();
        $binNames = [];
        foreach ($data as $row) {
            $binNames[$row['source']] = $row['source_kind'] ?? 'supply';
            $binNames[$row['dest']] = $row['dest_kind'] ?? 'demand';
        }
        foreach ($binNames as $name => $kind) {
            $wh->createBin($name, $kind);
        }
        foreach ($data as $row) {
            $wh->transfer($row['source'], $row['dest'], $row['qty'], $row['memo'] ?? '');
        }
        return $wh;
    }

    public static function fromJson(string $json): Warehouse
    {
        $data = json_decode($json, true);
        return self::fromArray($data);
    }
}
