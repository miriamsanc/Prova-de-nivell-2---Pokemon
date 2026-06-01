<?php
declare(strict_types=1);
require_once 'item.php';
require_once 'inventario.php';

$item1 = new Item("pecha berry", 20, ["berry"], 25);
$item2 = new Item("revive", 15, ["battle item"], 1000);
$item3 = new Item("surf", 1, ["HM"], 900);
$item4 = new Item("Ice beam", 3, ["TM"], 400);
$item5 = new Item("bicycle", 1, ["key items"], null);

$inventario1 = new inventario([]);

$inventario1->addItems($item1);
$inventario1->addItems($item2);
$inventario1->addItems($item3);
$inventario1->addItems($item4);
$inventario1->addItems($item5);


echo "show all battle items: \n" ; 
$items = $inventario1-> searchItemByType("battle item");
foreach ($items as $item) {
    echo $item . "\n";
}


echo "Top 5 items with most quantity: \n";
$topItems = $inventario1-> top5ItemsMostQuantityInStock();
foreach ($topItems as $item) {
    echo $item->getName() . " quantity: " . $item->getQuantity() . "\n";
}


$inventario1-> useItem($item1);
echo $item1->getName() . " quantity updated: \n";
echo $item1->getQuantity();


?>