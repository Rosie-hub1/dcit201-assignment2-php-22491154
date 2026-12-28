<?php
declare(strict_types=1);

// Name: Rosemary Adjei
// Student ID: 22491154
// Question: 2-Inheritance

class Product{
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(string $name, float $price, string $sku){
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }
    final public function getSku(): string{
        return $this->sku;
    }

    public function getPrice(): float{
        return $this->price;
    }

    public function getSummary(): string{
        return "{$this->name} ({$this->sku}) - GHS " . number_format($this->price, 2);
    }
    public function applyDiscount(float $percent): void{
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Invalid discount percentage.");
        }
        $this->price -= ($this->price * $percent / 100);
    }
 }

class FoodItem extends Product{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expiry Date: " . $this->expiryDate;
    }
}

class ElectronicItem extends Product{
    protected int $warrantyMonths;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths){
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string{
        return parent::getSummary() . " | Warranty: " . $this->warrantyMonths . " months";
    }
}

class SmartPhone extends ElectronicItem{
    private int $storageGB;

    public function __construct(string $name, float $price,string $sku, int $warrantyMonths, int $storageGB) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGB = $storageGB;
    }

    public function getSummary(): string{
        return parent::getSummary() . " | Storage: " . $this->storageGB . "GB";
    }
}


$food1 = new FoodItem("Fresh Milk", 25.00, "FD-001", "2026-12-20");
$food2 = new FoodItem("Rice", 120.00, "FD-002", "2027-06-15");

$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

$phone = new SmartPhone("Samsung Galaxy", 3500.00, "SP-001", 12, 256);

// Display summaries
echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

// Check expiry dates
echo "Fresh Milk expired: ";
var_dump($food1->isExpired("2026-12-28"));

echo "Rice expired: ";
var_dump($food2->isExpired("2026-12-28"));

// Apply discount to phone
$phone->applyDiscount(10);

echo "Phone after 10% discount:" . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

// Test inheritance
echo "SmartPhone is a Product: ";
var_dump($phone instanceof Product);

echo "SmartPhone parent class: ";
echo get_parent_class($phone) . PHP_EOL;
