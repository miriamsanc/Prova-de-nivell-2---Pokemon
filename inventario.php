<?php
declare(strict_types=1);
require_once 'item.php';

class inventario{
    private array $itemList =[];


    public function __construct (array $itemList){
        $this->itemList = $itemList;
    }

    public function getItemList() : array{
        return $this->itemList;
    }

    public function addItems(Item $item){
        $this->itemList[] = $item;
    }

    public function searchItemByType(string $type) : array{
        $sameTypeItems = [];

        foreach ($this->itemList as $item) {
            if(in_array($type, $item->getType())){
                $sameTypeItems[] = $item;
            }
        }
        return $sameTypeItems;

    }

    public function top5ItemsMostQuantityInStock() : array {
        $highestQuantityItems = $this->itemList;

        usort($highestQuantityItems, function (Item $a, Item $b) {
            return $b->getQuantity() <=> $a->getQuantity();
        });
        return array_slice($highestQuantityItems, 0, 5);

    }

    public function useItem(Item $item){
        foreach ($this->itemList as $i) {
            if ($i === $item) {

                if ($i->getQuantity() <= 0) {
                    echo "Can't use, there's no item \n";
                    return;
                }

                $i->setQuantity($i->getQuantity() - 1);
                echo $item->getName() . " used \n";
                return;
            }
        }

    }
    

}

?>