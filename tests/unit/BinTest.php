<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';

// construction defaults
$b = new Bin('shelf');
assert($b->name() === 'shelf');
assert($b->kind() === 'supply');
assert($b->quantity() === 0);
assert($b->movements() === []);

// custom kind
$b = new Bin('floor', 'demand');
assert($b->kind() === 'demand');

// quantity computed from movements
$wh = new Warehouse();
$wh->createBin('A');
$wh->createBin('B');
$wh->transfer('A', 'B', 30);
assert($wh->getBin('A')->quantity() === -30);
assert($wh->getBin('B')->quantity() === 30);
assert(count($wh->getBin('A')->movements()) === 1);
assert(count($wh->getBin('B')->movements()) === 1);

// multiple movements accumulate
$wh = new Warehouse();
$wh->createBin('A');
$wh->createBin('B');
$wh->transfer('A', 'B', 10);
$wh->transfer('A', 'B', 20);
assert($wh->getBin('A')->quantity() === -30);
assert($wh->getBin('B')->quantity() === 30);
assert(count($wh->getBin('A')->movements()) === 2);

// bidirectional movements
$wh = new Warehouse();
$wh->createBin('X');
$wh->createBin('Y');
$wh->transfer('X', 'Y', 50);
$wh->transfer('Y', 'X', 20);
assert($wh->getBin('X')->quantity() === -30);
assert($wh->getBin('Y')->quantity() === 30);

echo "BinTest.php: all passed\n";
