<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';

/**
 * Imports warehouse data from CSV text.
 *
 * Parses lines of movement records and replays them
 * into a fresh Warehouse instance.
 */
class Importer
{
    /**
     * Import movements from CSV text.
     *
     * Expected columns: source,dest,qty,memo
     * First line is a header row and is skipped.
     */
    public static function fromCsv(string $csv): Warehouse
    {
        $wh = new Warehouse();
        $lines = explode("\n", trim($csv));
        if (count($lines) < 2) {
            return $wh;
        }

        $header = str_getcsv(array_shift($lines));
        $colMap = array_flip($header);

        $binNames = [];
        $rows = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $cols = str_getcsv($line);
            $source = $cols[$colMap['source']] ?? '';
            $dest = $cols[$colMap['dest']] ?? '';
            $qty = (int) ($cols[$colMap['qty']] ?? 0);
            $memo = $cols[$colMap['memo']] ?? '';

            $binNames[$source] = true;
            $binNames[$dest] = true;
            $rows[] = compact('source', 'dest', 'qty', 'memo');
        }

        foreach (array_keys($binNames) as $name) {
            $wh->createBin($name);
        }

        foreach ($rows as $row) {
            $wh->transfer($row['source'], $row['dest'], $row['qty'], $row['memo']);
        }

        return $wh;
    }

    /**
     * Import from a JSON string containing an array of movement objects.
     *
     * Each object must have: source, dest, qty, and optionally memo.
     */
    public static function fromJsonString(string $json): Warehouse
    {
        $data = json_decode($json, true);
        if (!is_array($data)) {
            throw new InvalidArgumentException('invalid JSON input');
        }

        $wh = new Warehouse();
        $binNames = [];
        foreach ($data as $row) {
            $binNames[$row['source']] = $row['source_kind'] ?? 'supply';
            $binNames[$row['dest']] = $row['dest_kind'] ?? 'supply';
        }

        foreach ($binNames as $name => $kind) {
            $wh->createBin($name, $kind);
        }

        foreach ($data as $row) {
            $wh->transfer(
                $row['source'],
                $row['dest'],
                (int) $row['qty'],
                $row['memo'] ?? ''
            );
        }

        return $wh;
    }
}
