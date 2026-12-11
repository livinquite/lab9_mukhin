<?php
declare(strict_types=1);

abstract class Figure {
    abstract public function area(): float;
    abstract public function perimeter(): float;

    public function info(): string {
        return sprintf("[%s]: S = %.2f, P = %.2f", static::class, $this->area(), $this->perimeter());
    }

    public static function compareByArea(Figure $a, Figure $b): int {
        if ($a->area() == $b->area()) return 0;
        return ($a->area() < $b->area()) ? -1 : 1;
    }
}

class Square extends Figure {
    public function __construct(private float $side) {}
    public function area(): float { return $this->side ** 2; }
    public function perimeter(): float { return 4 * $this->side; }
}

class Triangle extends Figure {
    public function __construct(private float $a, private float $b, private float $c) {}
    public function area(): float {
        $p = ($this->a + $this->b + $this->c) / 2; // Полупериметр
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c)); // Формула Герона
    }
    public function perimeter(): float { return $this->a + $this->b + $this->c; }
}

class Circle extends Figure {
    public function __construct(private float $radius) {}
    public function area(): float { return pi() * $this->radius ** 2; }
    public function perimeter(): float { return 2 * pi() * $this->radius; }
}

// Демонстрация
$figures = [
    new Circle(5),
    new Square(10),
    new Triangle(3, 4, 5),
    new Square(2)
];

echo "До сортировки:\n";
foreach ($figures as $fig) echo $fig->info() . "\n";

usort($figures, [Figure::class, 'compareByArea']);

echo "\nПосле сортировки по площади (возрастание):\n";
foreach ($figures as $fig) echo $fig->info() . "\n";

// $f = new Figure(); // Fatal error: Cannot instantiate abstract class Figure