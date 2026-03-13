<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Warehouse.php';

// empty register
$reg = new Register();
assert($reg->entries() === []);

// record assigns sequential ids
$reg = new Register();
$s = new Bin('s');
$d = new Bin('d');
$m1 = $reg->record(new Movement($s, $d, 10));
$m2 = $reg->record(new Movement($s, $d, 20));
assert($m1->id() === 1);
assert($m2->id() === 2);
assert(count($reg->entries()) === 2);

// record adds movement to both bins
$reg = new Register();
$s = new Bin('s');
$d = new Bin('d');
$reg->record(new Movement($s, $d, 15));
assert(count($s->movements()) === 1);
assert(count($d->movements()) === 1);

// entries are in insertion order
$reg = new Register();
$s = new Bin('s');
$d = new Bin('d');
$reg->record(new Movement($s, $d, 1, 'first'));
$reg->record(new Movement($s, $d, 2, 'second'));
$reg->record(new Movement($s, $d, 3, 'third'));
$entries = $reg->entries();
assert($entries[0]->memo() === 'first');
assert($entries[1]->memo() === 'second');
assert($entries[2]->memo() === 'third');
assert($entries[0]->id() === 1);
assert($entries[2]->id() === 3);

echo "RegisterTest.php: all passed\n";
