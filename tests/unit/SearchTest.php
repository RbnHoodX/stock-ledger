<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';
require_once __DIR__ . '/../../utils/Search.php';

// byMemo finds matches
$wh = new Warehouse();
$wh->createBin('S');
$wh->createBin('D');
$wh->transfer('S', 'D', 10, 'alpha');
$wh->transfer('S', 'D', 20, 'beta');
$wh->transfer('S', 'D', 5, 'alpha');

$results = Search::byMemo($wh->logEntries(), 'alpha');
assert(count($results) === 2);
assert($results[0]->id() < $results[1]->id());

// byMemo is case-insensitive
$results = Search::byMemo($wh->logEntries(), 'ALPHA');
assert(count($results) === 2);

// byMemo trims whitespace
$results = Search::byMemo($wh->logEntries(), '  alpha  ');
assert(count($results) === 2);

// byMemo returns empty for no match
$results = Search::byMemo($wh->logEntries(), 'gamma');
assert(count($results) === 0);

// binsByKind filters correctly
$wh = new Warehouse();
$wh->createBin('A', 'supply');
$wh->createBin('B', 'demand');
$wh->createBin('C', 'supply');

$supply = Search::binsByKind($wh->bins(), 'supply');
assert(count($supply) === 2);

$demand = Search::binsByKind($wh->bins(), 'demand');
assert(count($demand) === 1);

$transit = Search::binsByKind($wh->bins(), 'transit');
assert(count($transit) === 0);

echo "SearchTest.php: all passed\n";
