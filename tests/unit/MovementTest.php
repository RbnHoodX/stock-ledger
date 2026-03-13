<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';

// basic construction
$s = new Bin('s');
$d = new Bin('d');
$m = new Movement($s, $d, 10, 'test');
assert($m->sourceBin() === $s);
assert($m->destBin() === $d);
assert($m->qty() === 10);
assert($m->memo() === 'test');
assert($m->id() === 0);

// default memo
$m = new Movement($s, $d, 5);
assert($m->memo() === '');

// id assignment
$m = new Movement($s, $d, 1);
$m->setId(42);
assert($m->id() === 42);

// qty is always what was passed
$m = new Movement($s, $d, 999, 'big');
assert($m->qty() === 999);

echo "MovementTest.php: all passed\n";
