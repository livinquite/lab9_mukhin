<?php
declare(strict_types=1);

abstract class Product {
    public function __construct(protected string $title, protected float $price) {}
    
    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTotalPrice(): float {
        return $this->price + $this->getDeliveryCost();
    }

    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }
}

class Book extends Product {
    public function getCategory(): string { return "Книги"; }
    public function getDeliveryCost(): float {
        return $this->price >= 1000 ? 0.0 : 300.0;
    }
}

class Appliance extends Product {
    public function getCategory(): string { return "Бытовая техника"; }
    public function getDeliveryCost(): float {
        $cost = $this->price * 0.05;
        return max($cost, 500.0);
    }
}

class DigitalProduct extends Product {
    public function getCategory(): string { return "Цифровой товар"; }
    public function getDeliveryCost(): float { return 0.0; }
}

function printCart(array $products): void {
    $totalCart = 0.0;
    echo str_repeat("-", 60) . "\n";
    printf("%-20s | %-18s | %8s | %8s | %8s\n", "Товар", "Категория", "Цена", "Доставка", "Итог");
    echo str_repeat("-", 60) . "\n";

    foreach ($products as $product) {
        $delivery = $product->getDeliveryCost();
        $total = $product->getTotalPrice();
        $totalCart += $total;
        printf("%-20s | %-18s | %8.2f | %8.2f | %8.2f\n", 
            $product->getTitle(), $product->getCategory(), $product->getPrice(), $delivery, $total);
    }
    echo str_repeat("-", 60) . "\n";
    echo "ОБЩАЯ СУММА КОРЗИНЫ: " . number_format($totalCart, 2) . " руб.\n";
}

// Демонстрация
$cart = [
    new Book("Изучаем PHP", 800.0),
    new Appliance("Чайник", 3000.0),
    new DigitalProduct("Лицензия на антивирус", 1500.0)
];

printCart($cart);