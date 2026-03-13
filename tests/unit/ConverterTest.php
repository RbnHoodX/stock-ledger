<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';
require_once __DIR__ . '/../../utils/Converter.php';

// movementToRow
$wh = new Warehouse();
$wh->createBin('S');
$wh->createBin('D');
$m = $wh->transfer('S', 'D', 42, 'test');
$row = Converter::movementToRow($m);
assert($row['id'] === 1);
assert($row['source'] === 'S');
assert($row['dest'] === 'D');
assert($row['qty'] === 42);
assert($row['memo'] === 'test');

// binToRow
$row = Converter::binToRow($wh->getBin('D'));
assert($row['name'] === 'D');
assert($row['kind'] === 'supply');
assert($row['quantity'] === 42);
assert($row['movement_count'] === 1);

// movementsToTable
$wh = new Warehouse();
$wh->createBin('A');
$wh->createBin('B');
$wh->transfer('A', 'B', 10);
$wh->transfer('A', 'B', 20);
$table = Converter::movementsToTable($wh->logEntries());
assert(count($table) === 2);
assert($table[0]['qty'] === 10);
assert($table[1]['qty'] === 20);

// binsToTable
$table = Converter::binsToTable($wh->bins());
assert(count($table) === 2);

// formatQty
assert(Converter::formatQty(1234567) === '1,234,567');
assert(Converter::formatQty(0) === '0');

// parseQty
assert(Converter::parseQty('1,234') === 1234);
assert(Converter::parseQty(' 42 ') === 42);

// parseQty throws for non-numeric
$threw = false;
try { Converter::parseQty('abc'); } catch (InvalidArgumentException $e) { $threw = true; }
assert($threw);

echo "ConverterTest.php: all passed\n";
