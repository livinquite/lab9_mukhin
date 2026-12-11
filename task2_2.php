<?php
declare(strict_types=1);

interface ValidatorInterface {
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface {
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface {
    private string $errorMessage = "";
    public function __construct(private int $min) {}
    public function getName(): string { return "MinLengthValidator"; }
    public function validate(mixed $value): bool {
        if (!is_string($value) || strlen($value) < $this->min) {
            $this->errorMessage = "Длина должна быть не менее {$this->min} символов.";
            return false;
        }
        return true;
    }
    public function getErrorMessage(): string { return $this->errorMessage; }
}

class RangeValidator implements ValidatorInterface, NamedInterface {
    private string $errorMessage = "";
    public function __construct(private float $min, private float $max) {}
    public function getName(): string { return "RangeValidator"; }
    public function validate(mixed $value): bool {
        if (!is_numeric($value) || $value < $this->min || $value > $this->max) {
            $this->errorMessage = "Значение должно быть в диапазоне от {$this->min} до {$this->max}.";
            return false;
        }
        return true;
    }
    public function getErrorMessage(): string { return $this->errorMessage; }
}

class EmailValidator implements ValidatorInterface, NamedInterface {
    private string $errorMessage = "";
    public function getName(): string { return "EmailValidator"; }
    public function validate(mixed $value): bool {
        if (!is_string($value) || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errorMessage = "Некорректный формат email.";
            return false;
        }
        return true;
    }
    public function getErrorMessage(): string { return $this->errorMessage; }
}

function runValidation(array $validators, mixed $value): bool {
    echo "\n--- Проверка значения: " . var_export($value, true) . " ---\n";
    $isValid = true;
    foreach ($validators as $validator) {
        $result = $validator->validate($value);
        $status = $result ? "✅ Успешно" : "❌ Ошибка: " . $validator->getErrorMessage();
        echo sprintf("[%-18s] %s\n", $validator->getName(), $status);
        if (!$result) $isValid = false;
    }
    return $isValid;
}

// Демонстрация
$validators = [
    new MinLengthValidator(5),
    new RangeValidator(18, 99),
    new EmailValidator()
];

runValidation($validators, "ivan"); // Ошибка: короткий логин, не число, не email
runValidation($validators, "ivan_petrov"); // Ошибка: не число, не email
runValidation($validators, 25); // Ошибка: не строка (для MinLength и Email)
runValidation($validators, "test@example.com"); // Ошибка: не число (Range)

// Правильный набор данных для каждого типа (имитация проверки разных полей)
echo "\n--- Проверка корректных данных по отдельности ---\n";
runValidation([new MinLengthValidator(5)], "super_user");
runValidation([new RangeValidator(18, 99)], 25);
runValidation([new EmailValidator()], "admin@site.ru");