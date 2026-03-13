<?php

declare(strict_types=1);

require_once __DIR__ . '/../../utils/Validator.php';

// nonEmptyString passes for non-empty
Validator::nonEmptyString('hello', 'name');
assert(true); // no exception

// nonEmptyString throws for empty
$threw = false;
try { Validator::nonEmptyString('', 'name'); } catch (InvalidArgumentException $e) { $threw = true; }
assert($threw);

// nonEmptyString throws for whitespace only
$threw = false;
try { Validator::nonEmptyString('   ', 'name'); } catch (InvalidArgumentException $e) { $threw = true; }
assert($threw);

// positiveInt passes for positive
Validator::positiveInt(1, 'qty');
Validator::positiveInt(100, 'qty');
assert(true);

// positiveInt throws for zero
$threw = false;
try { Validator::positiveInt(0, 'qty'); } catch (InvalidArgumentException $e) { $threw = true; }
assert($threw);

// positiveInt throws for negative
$threw = false;
try { Validator::positiveInt(-5, 'qty'); } catch (InvalidArgumentException $e) { $threw = true; }
assert($threw);

// validKind passes for allowed kinds
Validator::validKind('supply');
Validator::validKind('demand');
Validator::validKind('transit');
Validator::validKind('waste');
assert(true);

// validKind throws for unknown kind
$threw = false;
try { Validator::validKind('unknown'); } catch (InvalidArgumentException $e) { $threw = true; }
assert($threw);

echo "ValidatorTest.php: all passed\n";
