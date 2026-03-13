<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';
require_once __DIR__ . '/../../utils/Filter.php';

$wh = new Warehouse();
$wh->createBin('S');
$wh->createBin('D');
$wh->transfer('S', 'D', 5, 'small');
$wh->transfer('S', 'D', 50, 'big');
$wh->transfer('S', 'D', 25, '');

// byMinQty
$result = Filter::byMinQty($wh->logEntries(), 20);
assert(count($result) === 2);

// byMaxQty
$result = Filter::byMaxQty($wh->logEntries(), 25);
assert(count($result) === 2);

// byQtyRange
$result = Filter::byQtyRange($wh->logEntries(), 10, 30);
assert(count($result) === 1);
assert($result[0]->qty() === 25);

// withMemo
$result = Filter::withMemo($wh->logEntries());
assert(count($result) === 2);

// withoutMemo
$result = Filter::withoutMemo($wh->logEntries());
assert(count($result) === 1);

// involvingBin
$bin = $wh->getBin('S');
$result = Filter::involvingBin($wh->logEntries(), $bin);
assert(count($result) === 3);

// activeBins
$wh2 = new Warehouse();
$wh2->createBin('A');
$wh2->createBin('B');
$wh2->createBin('C');
$wh2->transfer('A', 'B', 10);
$active = Filter::activeBins($wh2->bins());
assert(count($active) === 2);

// inactiveBins
$inactive = Filter::inactiveBins($wh2->bins());
assert(count($inactive) === 1);

echo "FilterTest.php: all passed\n";
