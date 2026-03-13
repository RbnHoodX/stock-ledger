<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';
require_once __DIR__ . '/../../storage/Exporter.php';
require_once __DIR__ . '/../../reports/Statistics.php';

$wh = new Warehouse();
$wh->createBin('Inbound');
$wh->createBin('Storage');
$wh->createBin('Outbound');

$wh->transfer('Inbound', 'Storage', 200, 'bulk');
$wh->transfer('Storage', 'Outbound', 75, 'order-A');
$wh->transfer('Storage', 'Outbound', 25, 'order-B');

// exporter
$exp = new Exporter($wh);
$data = $exp->toArray();
assert(count($data) === 3);
assert($data[0]['source'] === 'Inbound');
assert($data[2]['qty'] === 25);

$json = $exp->toJson();
assert(str_contains($json, '"source": "Inbound"'));

// statistics
$stats = new Statistics($wh);
assert($stats->movementCount() === 3);
assert($stats->averageQty() === 100.0);

$byBin = $stats->qtyByBin();
assert($byBin['Inbound'] === -200);
assert($byBin['Storage'] === 100);
assert($byBin['Outbound'] === 100);

echo "PipelineTest.php: all passed\n";
