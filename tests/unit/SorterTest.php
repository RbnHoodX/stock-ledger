<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';
require_once __DIR__ . '/../../utils/Sorter.php';

$wh = new Warehouse();
$wh->createBin('S');
$wh->createBin('D');
$wh->transfer('S', 'D', 50, 'beta');
$wh->transfer('S', 'D', 10, 'alpha');
$wh->transfer('S', 'D', 30, 'gamma');

// byId keeps insertion order
$sorted = Sorter::byId($wh->logEntries());
assert($sorted[0]->id() === 1);
assert($sorted[1]->id() === 2);
assert($sorted[2]->id() === 3);

// byQtyDesc sorts largest first
$sorted = Sorter::byQtyDesc($wh->logEntries());
assert($sorted[0]->qty() === 50);
assert($sorted[1]->qty() === 30);
assert($sorted[2]->qty() === 10);

// byQtyAsc sorts smallest first
$sorted = Sorter::byQtyAsc($wh->logEntries());
assert($sorted[0]->qty() === 10);
assert($sorted[1]->qty() === 30);
assert($sorted[2]->qty() === 50);

// byMemo sorts alphabetically
$sorted = Sorter::byMemo($wh->logEntries());
assert($sorted[0]->memo() === 'alpha');
assert($sorted[1]->memo() === 'beta');
assert($sorted[2]->memo() === 'gamma');

// binsByName sorts alphabetically
$wh2 = new Warehouse();
$wh2->createBin('Charlie');
$wh2->createBin('Alpha');
$wh2->createBin('Bravo');
$sorted = Sorter::binsByName($wh2->bins());
assert($sorted[0]->name() === 'Alpha');
assert($sorted[1]->name() === 'Bravo');
assert($sorted[2]->name() === 'Charlie');

echo "SorterTest.php: all passed\n";
