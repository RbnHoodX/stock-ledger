<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';
require_once __DIR__ . '/../inventory/Reconciler.php';

$wh = new Warehouse();
$wh->createBin('Dock', 'supply');
$wh->createBin('Shelf-A', 'supply');
$wh->createBin('Shelf-B', 'supply');

$wh->transfer('Dock', 'Shelf-A', 200, 'receiving');
$wh->transfer('Dock', 'Shelf-B', 100, 'receiving');
$wh->transfer('Shelf-A', 'Shelf-B', 30, 'rebalance');

$reconciler = new Reconciler($wh);

// Simulated physical counts — Shelf-A is short by 5
$physicalCounts = [
    'Dock' => -300,
    'Shelf-A' => 165,
    'Shelf-B' => 130,
];

echo $reconciler->report($physicalCounts);
echo "\n";
echo $reconciler->isReconciled($physicalCounts) ? "RECONCILED" : "DISCREPANCIES FOUND";
echo "\n";
