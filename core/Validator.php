<?php
/**
 * Клас валідації даних
 * 
 * @package Core
 * @since 1.0
 */
class Validator {
    /** @var array Масив помилок валідації */
    private array $errors = [];

    /**
     * Перевірити обов'язковість поля
     * 
     * @param mixed $value Значення
     * @param string $fieldName Назва поля
     * @return self
     */
    public function required(mixed $value, string $fieldName): self {
        if (empty($value)) {
            $this->errors[$fieldName] = "$fieldName є обов'язковим полем";
        }
        return $this;
    }

    /**
     * Перевірити мінімальну довжину
     * 
     * @param mixed $value Значення
     * @param int $length Мінімальна довжина
     * @param string $fieldName Назва поля
     * @return self
     */
    public function minLength(mixed $value, int $length, string $fieldName): self {
        if (!empty($value) && strlen($value) < $length) {
            $this->errors[$fieldName] = "$fieldName має бути не менше $length символів";
        }
        return $this;
    }

    /**
     * Перевірити максимальну довжину
     * 
     * @param mixed $value Значення
     * @param int $length Максимальна довжина
     * @param string $fieldName Назва поля
     * @return self
     */
    public function maxLength(mixed $value, int $length, string $fieldName): self {
        if (!empty($value) && strlen($value) > $length) {
            $this->errors[$fieldName] = "$fieldName має бути не більше $length символів";
        }
        return $this;
    }

    /**
     * Перевірити унікальність значення в БД
     * 
     * @param mixed $value Значення
     * @param string $tableName Назва таблиці
     * @param string $columnName Назва колонки
     * @param PDO $db Підключення до БД
     * @return self
     */
    public function isUnique(mixed $value, string $tableName, string $columnName, PDO $db): self {
        $stmt = $db->prepare("SELECT id FROM $tableName WHERE $columnName = :value LIMIT 1");
        $stmt->bindParam(':value', $value);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $this->errors[$columnName] = "Це значення вже існує";
        }
        return $this;
    }

    /**
     * Перевірити наявність помилок
     * 
     * @return bool
     */
    public function hasErrors(): bool {
        return !empty($this->errors);
    }

    /**
     * Отримати всі помилки
     * 
     * @return array
     */
    public function getErrors(): array {
        return $this->errors;
    }

    /**
     * Отримати першу помилку
     * 
     * @return string|null
     */
    public function getFirstError(): ?string {
        return reset($this->errors) ?: null;
    }
}
