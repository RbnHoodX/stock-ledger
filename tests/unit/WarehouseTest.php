<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';

// basic construction
$wh = new Warehouse();
assert($wh->bins() === []);
assert($wh->logEntries() === []);
assert($wh->totalMoved() === 0);

// create and get bin
$wh = new Warehouse();
$b = $wh->createBin('A', 'supply');
assert($b->name() === 'A');
assert($wh->getBin('A') === $b);
assert(count($wh->bins()) === 1);

// duplicate bin throws
$wh = new Warehouse();
$wh->createBin('A');
$threw = false;
try { $wh->createBin('A'); } catch (RuntimeException $e) { $threw = true; }
assert($threw);

// basic transfer
$wh = new Warehouse();
$wh->createBin('S', 'supply');
$wh->createBin('D', 'demand');
$m = $wh->transfer('S', 'D', 50, 'order');
assert($m->qty() === 50);
assert($wh->getBin('S')->quantity() === -50);
assert($wh->getBin('D')->quantity() === 50);
assert($wh->totalMoved() === 50);
assert(count($wh->logEntries()) === 1);

// transfer with memo
$wh = new Warehouse();
$wh->createBin('S');
$wh->createBin('D');
$m = $wh->transfer('S', 'D', 10, 'restock');
assert($m->memo() === 'restock');

// transfer rejects non-positive
$wh = new Warehouse();
$wh->createBin('S');
$wh->createBin('D');
$threw = false;
try { $wh->transfer('S', 'D', 0); } catch (InvalidArgumentException $e) { $threw = true; }
assert($threw);
$threw = false;
try { $wh->transfer('S', 'D', -5); } catch (InvalidArgumentException $e) { $threw = true; }
assert($threw);

// get nonexistent bin throws
$wh = new Warehouse();
$threw = false;
try { $wh->getBin('ghost'); } catch (RuntimeException $e) { $threw = true; }
assert($threw);

echo "WarehouseTest.php: all passed\n";
