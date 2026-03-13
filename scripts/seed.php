<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Warehouse.php';
require_once __DIR__ . '/../reports/Summary.php';

$wh = new Warehouse();
$wh->createBin('Dock', 'supply');
$wh->createBin('Shelf-A', 'supply');
$wh->createBin('Shelf-B', 'supply');
$wh->createBin('Returns', 'demand');

$wh->transfer('Dock', 'Shelf-A', 100, 'initial stock');
$wh->transfer('Dock', 'Shelf-B', 50, 'initial stock');
$wh->transfer('Shelf-A', 'Returns', 5, 'damaged items');

$summary = new Summary($wh);
echo $summary->inventoryReport();
echo "\n";
echo $summary->movementLog();
