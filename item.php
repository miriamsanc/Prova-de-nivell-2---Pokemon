<?php
declare(strict_types=1);

class Item{
    private string $name;
    private int $quantity;
    private array $type = [];
    private ?int $price;

    public function __construct(string $name, int $quantity, array $type, ?int $price){
        $this->name = $name;
        $this->quantity = $quantity;
        $this->type = $type;
        $this->price = $price;

    }

    public function getName() : string{
        return $this->name;
    }

    public function getQuantity() : int{
        return $this->quantity;
    }

    public function getType(): array{
        return $this->type;
    }

    public function getPrice(): ?int{
        return $this->price;
    }

    public function setQuantity(int $newQuantity) {
        $this->quantity = $newQuantity;
    }

    
    public function __toString() : string{
        return "name:" . $this->name . "\n" . "quantity:" . $this->quantity . "\n" . "type:" . implode (", ", $this->type) . "\n" . "price:" .  $this->price . "\n";
    }


}

?>