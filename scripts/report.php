<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';
require_once __DIR__ . '/../reports/Statistics.php';

$wh = new Warehouse();
$wh->createBin('A', 'supply');
$wh->createBin('B', 'demand');

$wh->transfer('A', 'B', 30, 'order-001');
$wh->transfer('A', 'B', 20, 'order-002');

$stats = new Statistics($wh);
echo "Movements: " . $stats->movementCount() . "\n";
echo "Average qty: " . $stats->averageQty() . "\n";
echo "By bin:\n";
foreach ($stats->qtyByBin() as $name => $qty) {
    echo "  $name: $qty\n";
}
