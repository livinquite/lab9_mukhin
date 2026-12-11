<?php
declare(strict_types=1);

trait HtmlRenderTrait {
    public function render(array $data): string {
        $result = "";
        foreach ($data as $item) {
            $result .= "<p>" . htmlspecialchars($item) . "</p>\n";
        }
        return $result;
    }
    public function getFormat(): string { return "HTML"; }
}

trait PlainRenderTrait {
    public function render(array $data): string {
        return implode("\n", $data);
    }
    public function getFormat(): string { return "Plain text"; }
}

trait IdentifiableTrait {
    abstract public function getId(): int;
    
    public function getLabel(): string {
        return "Объект #" . $this->getId();
    }
}

class Document {
    use HtmlRenderTrait, PlainRenderTrait, IdentifiableTrait {
        // Разрешение конфликта render: HTML основной, Plain как renderPlain
        HtmlRenderTrait::render insteadof PlainRenderTrait;
        PlainRenderTrait::render as renderPlain;
        
        // Разрешение конфликта getFormat: HTML основной, Plain как getPlainFormat
        HtmlRenderTrait::getFormat insteadof PlainRenderTrait;
        PlainRenderTrait::getFormat as getPlainFormat;
        
        // Изменение видимости метода getLabel на private
        IdentifiableTrait::getLabel as private getLabel;
    }

    public function __construct(private int $id) {}

    public function getId(): int {
        return $this->id;
    }

    public function printLabel(): void {
        // Вызываем приватный метод, полученный из трейта
        echo "Метка: " . $this->getLabel() . "\n";
    }
}

// Демонстрация
$doc = new Document(42);
$data = ["Строка 1", "Строка 2"];

echo "Формат по умолчанию: " . $doc->getFormat() . "\n";
echo "Альтернативный формат: " . $doc->getPlainFormat() . "\n\n";

echo "HTML рендер:\n" . $doc->render($data) . "\n";
echo "Plain рендер:\n" . $doc->renderPlain($data) . "\n\n";

$doc->printLabel();

/*
 * КОММЕНТАРИИ ДЛЯ ОТЧЁТА:
 * 1. Почему без insteadof код не скомпилируется?
 *    Если два трейта подключаются в один класс и содержат методы с одинаковыми именами 
 *    (например, render()), PHP не может автоматически решить, какой из них использовать. 
 *    Это вызывает фатальную ошибку конфликта имен. Оператор insteadof явно указывает, 
 *    какой метод оставить основным, а as создает псевдоним для второго, чтобы он не потерялся.
 * 
 * 2. Почему трейт может объявлять абстрактный метод, хотя сам не является классом?
 *    Трейт — это не самостоятельная сущность, а "вставка" кода. Объявляя абстрактный метод, 
 *    трейт заключает контракт с классом, который его использует: "Я предоставлю логику 
 *    (например, getLabel), но ты (класс) обязан предоставить мне данные (реализовать getId())". 
 *    Это делает трейт гибким и переиспользуемым в разных контекстах.
 */