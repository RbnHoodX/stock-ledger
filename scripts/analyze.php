<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';
require_once __DIR__ . '/../analysis/Aggregator.php';
require_once __DIR__ . '/../analysis/Trends.php';

$wh = new Warehouse();
$wh->createBin('Inbound', 'supply');
$wh->createBin('Storage', 'supply');
$wh->createBin('Outbound', 'demand');

$wh->transfer('Inbound', 'Storage', 200, 'bulk');
$wh->transfer('Inbound', 'Storage', 150, 'bulk');
$wh->transfer('Storage', 'Outbound', 75, 'order-A');
$wh->transfer('Storage', 'Outbound', 50, 'order-B');
$wh->transfer('Storage', 'Outbound', 100, 'order-C');

$agg = new Aggregator($wh);
echo "Count by memo:\n";
foreach ($agg->countByMemo() as $memo => $count) {
    echo "  $memo: $count\n";
}
echo "\nQty by memo:\n";
foreach ($agg->qtyByMemo() as $memo => $qty) {
    echo "  $memo: $qty\n";
}

$trends = new Trends($wh);
echo "\nMedian quantity: " . $trends->medianQuantity() . "\n";
echo "Std dev: " . round($trends->quantityStdDev(), 2) . "\n";
echo "Range: " . $trends->quantityRange() . "\n";
echo "Trending up: " . ($trends->isIncreasing() ? 'yes' : 'no') . "\n";
