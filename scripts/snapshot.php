<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';
require_once __DIR__ . '/../inventory/Snapshot.php';

$wh = new Warehouse();
$wh->createBin('A', 'supply');
$wh->createBin('B', 'demand');

$before = Snapshot::capture($wh);

$wh->transfer('A', 'B', 50, 'order');
$wh->transfer('A', 'B', 30, 'order');

$after = Snapshot::capture($wh);

echo "Before: A=" . $before->binQuantity('A') . " B=" . $before->binQuantity('B') . "\n";
echo "After:  A=" . $after->binQuantity('A') . " B=" . $after->binQuantity('B') . "\n";

$diff = Snapshot::diff($before, $after);
echo "Changes:\n";
foreach ($diff as $name => $change) {
    echo "  $name: " . ($change >= 0 ? '+' : '') . "$change\n";
}
