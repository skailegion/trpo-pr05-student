<?php

declare(strict_types=1);

final class Product
{
    public function __construct(
        private int $id,
        private string $name,
        private float $price,
        private Category $category,
        private bool $active = true
    ) {
        if ($this->id <= 0) {
            throw new InvalidArgumentException('ID товара должен быть положительным.');
        }
        if (trim($this->name) === '') {
            throw new InvalidArgumentException('Название товара не может быть пустым.');
        }
        if ($this->price <= 0) {
            throw new InvalidArgumentException('Цена товара должна быть больше нуля.');
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCategory(): Category
    {
        return $this->category;
    }

    // Метод 1: форматированный вывод цены для интерфейса
    public function formattedPrice(): string
    {
        return number_format($this->price, 2, '.', ' ') . ' ₽';
    }

    // Метод 2: расчёт цены со скидкой (бизнес-логика)
    public function priceWithDiscount(float $percent): float
    {
        $clamped = max(0.0, min(90.0, $percent));
        return round($this->price * (1 - $clamped / 100), 2);
    }

    // Метод 3: проверка доступности товара к заказу
    public function isAvailable(): bool
    {
        return $this->active;
    }

    // Метод 4: принадлежность к переданной категории
    public function belongsToCategory(int $categoryId): bool
    {
        return $this->category->getId() === $categoryId;
    }

    public function rawPrice(): float
    {
        return $this->price;
    }
}
