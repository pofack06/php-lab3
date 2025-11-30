<?php

namespace App;

class Vector
{
    public $x;
    public $y;

    public function __construct(float $x, float $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    // Определение длины вектора
    public function length(): float
    {
        return sqrt($this->x * $this->x + $this->y * $this->y);
    }

    // Проверка является ли вектор нулевым
    public function isZero(): bool
    {
        return $this->x == 0 && $this->y == 0;
    }

    // Проверка на перпендикулярность другому вектору
    public function isPerpendicularTo(Vector $other): bool
    {
        // Два вектора перпендикулярны если их скалярное произведение равно 0
        return ($this->x * $other->x + $this->y * $other->y) == 0;
    }

    public function __toString(): string
    {
        return "Vector({$this->x}, {$this->y})";
    }
}