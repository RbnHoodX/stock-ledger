<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';

// multi-step workflow
$wh = new Warehouse();
$wh->createBin('Dock', 'supply');
$wh->createBin('Shelf', 'supply');
$wh->createBin('Floor', 'demand');

$wh->transfer('Dock', 'Shelf', 100, 'receiving');
assert($wh->getBin('Dock')->quantity() === -100);
assert($wh->getBin('Shelf')->quantity() === 100);

$wh->transfer('Shelf', 'Floor', 30, 'pick');
assert($wh->getBin('Shelf')->quantity() === 70);
assert($wh->getBin('Floor')->quantity() === 30);

$wh->transfer('Floor', 'Dock', 5, 'return');
assert($wh->getBin('Floor')->quantity() === 25);
assert($wh->getBin('Dock')->quantity() === -95);
assert($wh->totalMoved() === 135);

// movement ids are sequential
$entries = $wh->logEntries();
assert($entries[0]->id() === 1);
assert($entries[1]->id() === 2);
assert($entries[2]->id() === 3);

echo "WorkflowTest.php: all passed\n";
