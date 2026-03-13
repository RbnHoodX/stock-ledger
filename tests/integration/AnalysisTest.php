<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';
require_once __DIR__ . '/../../analysis/Aggregator.php';
require_once __DIR__ . '/../../analysis/Comparator.php';
require_once __DIR__ . '/../../analysis/Trends.php';

$wh = new Warehouse();
$wh->createBin('Dock', 'supply');
$wh->createBin('Shelf', 'supply');
$wh->createBin('Floor', 'demand');

$wh->transfer('Dock', 'Shelf', 100, 'receiving');
$wh->transfer('Dock', 'Shelf', 50, 'receiving');
$wh->transfer('Shelf', 'Floor', 30, 'pick');
$wh->transfer('Shelf', 'Floor', 20, 'pick');

// Aggregator
$agg = new Aggregator($wh);

$countByMemo = $agg->countByMemo();
assert($countByMemo['receiving'] === 2);
assert($countByMemo['pick'] === 2);

$qtyByMemo = $agg->qtyByMemo();
assert($qtyByMemo['receiving'] === 150);
assert($qtyByMemo['pick'] === 50);

$running = $agg->runningTotal();
assert($running[0] === 100);
assert($running[1] === 150);
assert($running[2] === 180);
assert($running[3] === 200);

$largest = $agg->largestMovement();
assert($largest->qty() === 100);

$smallest = $agg->smallestMovement();
assert($smallest->qty() === 20);

$memos = $agg->uniqueMemos();
assert(count($memos) === 2);

// Comparator
$cmp = new Comparator($wh);
assert($cmp->compareQuantity('Shelf', 'Floor') > 0);
assert($cmp->highestQuantityBin() === 'Shelf');
assert($cmp->lowestQuantityBin() === 'Dock');
assert($cmp->allNonNegative() === false);
assert(in_array('Dock', $cmp->overdrawnBins()));

$totalInv = $cmp->totalInventory();
assert($totalInv === 0); // balanced system

// Trends
$trends = new Trends($wh);
$variance = $trends->quantityVariance();
assert($variance > 0);
$median = $trends->medianQuantity();
assert($median === 40.0);
$range = $trends->quantityRange();
assert($range === 80);

echo "AnalysisTest.php: all passed\n";
