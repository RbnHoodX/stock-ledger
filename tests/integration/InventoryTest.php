<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';
require_once __DIR__ . '/../../inventory/BinGroup.php';
require_once __DIR__ . '/../../inventory/Snapshot.php';
require_once __DIR__ . '/../../inventory/Reconciler.php';

$wh = new Warehouse();
$wh->createBin('Dock', 'supply');
$wh->createBin('Shelf-A', 'supply');
$wh->createBin('Shelf-B', 'supply');
$wh->createBin('Customer', 'demand');
$wh->createBin('Returns', 'demand');

$wh->transfer('Dock', 'Shelf-A', 200, 'receiving');
$wh->transfer('Dock', 'Shelf-B', 100, 'receiving');
$wh->transfer('Shelf-A', 'Customer', 50, 'order');
$wh->transfer('Customer', 'Returns', 10, 'return');

// BinGroup
$group = new BinGroup($wh);
assert(count($group->ofKind('supply')) === 3);
assert(count($group->ofKind('demand')) === 2);
assert($group->totalQuantityByKind('supply') === -50);

$countByKind = $group->countByKind();
assert($countByKind['supply'] === 3);
assert($countByKind['demand'] === 2);

$names = $group->namesByKind();
assert(count($names['supply']) === 3);
assert($names['supply'][0] === 'Dock');

assert($group->hasOverdrawnBins('supply') === true);
assert($group->hasOverdrawnBins('demand') === false);

$kinds = $group->distinctKinds();
assert(count($kinds) === 2);

// Snapshot
$snap = Snapshot::capture($wh);
assert($snap->movementCount() === 4);
assert($snap->totalMoved() === 360);
assert($snap->binCount() === 5);
assert($snap->binQuantity('Shelf-A') === 150);

$binNames = $snap->binNames();
assert(count($binNames) === 5);
assert($binNames[0] === 'Customer');

$arr = $snap->toArray();
assert($arr['movement_count'] === 4);

// Snapshot diff
$before = Snapshot::capture($wh);
$wh->transfer('Shelf-B', 'Customer', 25, 'order');
$after = Snapshot::capture($wh);
$diff = Snapshot::diff($before, $after);
assert($diff['Shelf-B'] === -25);
assert($diff['Customer'] === 25);

// Reconciler
$reconciler = new Reconciler($wh);
$counts = ['Shelf-A' => 150, 'Shelf-B' => 75, 'Customer' => 70];
$recon = $reconciler->reconcile($counts);
assert($recon['Shelf-A']['diff'] === 0);
assert($recon['Shelf-B']['diff'] === 0);
assert($recon['Customer']['diff'] === 5);

$disc = $reconciler->discrepancies($counts);
assert(count($disc) === 1);
assert(array_key_exists('Customer', $disc));

assert($reconciler->isReconciled($counts) === false);
assert($reconciler->totalDiscrepancy($counts) === 5);

echo "InventoryTest.php: all passed\n";
