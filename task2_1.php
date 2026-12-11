<?php
declare(strict_types=1);

interface NotificationInterface {
    public const MAX_LENGTH = 250;
    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface {
    public function getChannelName(): string { return "Email"; }
    public function send(string $recipient, string $message): bool {
        if (strpos($recipient, '@') === false) {
            echo "[Email] Ошибка: некорректный адрес.\n";
            return false;
        }
        if (strlen($message) > self::MAX_LENGTH) {
            echo "[Email] Ошибка: сообщение превышает " . self::MAX_LENGTH . " символов.\n";
            return false;
        }
        echo "[Email] Успешно отправлено на $recipient\n";
        return true;
    }
}

class SmsNotification implements NotificationInterface {
    public function getChannelName(): string { return "SMS"; }
    public function send(string $recipient, string $message): bool {
        if (strpos($recipient, '+') !== 0) {
            echo "[SMS] Ошибка: номер должен начинаться с '+'.\n";
            return false;
        }
        if (strlen($message) > 70) {
            echo "[SMS] Ошибка: сообщение превышает 70 символов.\n";
            return false;
        }
        echo "[SMS] Успешно отправлено на $recipient\n";
        return true;
    }
}

class PushNotification implements NotificationInterface {
    public function getChannelName(): string { return "Push"; }
    public function send(string $recipient, string $message): bool {
        $truncatedMsg = mb_substr($message, 0, self::MAX_LENGTH);
        echo "[Push] Успешно отправлено (обрезано до " . strlen($truncatedMsg) . " симв.): $truncatedMsg\n";
        return true;
    }
}

class NotificationService {
    public static function sendAll(array $channels, string $recipient, string $message): void {
        echo "\n--- Рассылка: '$message' ---\n";
        foreach ($channels as $channel) {
            $channel->send($recipient, $message);
        }
    }
}

// Демонстрация
$channels = [new EmailNotification(), new SmsNotification(), new PushNotification()];

NotificationService::sendAll($channels, "user@mail.com", "Короткое сообщение");
NotificationService::sendAll($channels, "usermail.com", "Нет @ в почте"); // Ошибка Email
NotificationService::sendAll($channels, "+79001234567", str_repeat("A", 80)); // Ошибка SMS (80 > 70), Push обрежет