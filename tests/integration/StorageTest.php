<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';
require_once __DIR__ . '/../../storage/Exporter.php';
require_once __DIR__ . '/../../storage/Archive.php';
require_once __DIR__ . '/../../storage/Importer.php';

// Setup warehouse
$wh = new Warehouse();
$wh->createBin('A', 'supply');
$wh->createBin('B', 'demand');
$wh->transfer('A', 'B', 30, 'order-1');
$wh->transfer('A', 'B', 20, 'order-2');

// Exporter toArray
$exp = new Exporter($wh);
$data = $exp->toArray();
assert(count($data) === 2);
assert($data[0]['source'] === 'A');
assert($data[0]['dest'] === 'B');
assert($data[0]['qty'] === 30);
assert($data[1]['qty'] === 20);

// Exporter toJson
$json = $exp->toJson();
assert(str_contains($json, '"source": "A"'));
assert(str_contains($json, '"memo": "order-1"'));

// Exporter toCsv
$csv = $exp->toCsv();
assert(str_starts_with($csv, 'id,source,dest,qty,memo'));
$lines = explode("\n", trim($csv));
assert(count($lines) === 3); // header + 2 rows

// Archive pack/unpack roundtrip
$packed = Archive::pack($wh);
assert($packed['version'] === 1);
assert($packed['bin_count'] === 2);
assert($packed['movement_count'] === 2);
assert($packed['total_moved'] === 50);

$restored = Archive::unpack($packed);
assert(count($restored->bins()) === 2);
assert(count($restored->logEntries()) === 2);
assert($restored->getBin('A')->quantity() === -50);
assert($restored->getBin('B')->quantity() === 50);

// Archive JSON roundtrip
$jsonStr = Archive::toJson($packed);
$parsed = Archive::fromJson($jsonStr);
assert($parsed['version'] === 1);
assert($parsed['bin_count'] === 2);

// Archive fromJson invalid
$threw = false;
try { Archive::fromJson('invalid'); } catch (InvalidArgumentException $e) { $threw = true; }
assert($threw);

// Importer fromCsv
$csvData = "source,dest,qty,memo\nX,Y,10,test\nX,Y,20,other\n";
$imported = Importer::fromCsv($csvData);
assert(count($imported->bins()) === 2);
assert(count($imported->logEntries()) === 2);
assert($imported->getBin('X')->quantity() === -30);
assert($imported->getBin('Y')->quantity() === 30);

echo "StorageTest.php: all passed\n";
