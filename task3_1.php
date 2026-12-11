<?php
declare(strict_types=1);

trait DiscountableTrait {
    protected float $discountPercent = 0.0;

    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException("Скидка должна быть от 0 до 90%");
        }
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string {
        $base = $this->getBasePrice();
        $final = $this->getFinalPrice();
        return sprintf("Скидка %.0f%%: %.2f руб. → %.2f руб.", $this->discountPercent, $base, $final);
    }
}

class Course {
    use DiscountableTrait;
    public function __construct(private float $basePrice) {}
    public function getBasePrice(): float { return $this->basePrice; }
}

class Subscription {
    use DiscountableTrait;
    public function __construct(private float $monthlyPrice, private int $months) {}
    public function getBasePrice(): float { return $this->monthlyPrice * $this->months; }
}

// Демонстрация
$course = new Course(5000.0);
$course->setDiscount(20);
echo "Курс: " . $course->getDiscountInfo() . "\n";

$sub = new Subscription(990.0, 12);
$sub->setDiscount(15);
echo "Подписка: " . $sub->getDiscountInfo() . "\n";

// Проверка class_uses
echo "\nИспользуемые трейты:\n";
print_r(class_uses($course));
print_r(class_uses($sub));

// Обработка исключения
echo "\nПопытка установить скидку 95%:\n";
try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo "🚫 Ошибка: " . $e->getMessage() . "\n";
}