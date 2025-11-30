<?php

namespace App;

class Point
{
    public $x;
    public $y;

    public function __construct(float $x, float $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    // Перенос точки по осям X и Y
    public function move(float $deltaX, float $deltaY): void
    {
        $this->x += $deltaX;
        $this->y += $deltaY;
    }

    // Перенос точки на вектор
    public function moveByVector(Vector $vector): void
    {
        $this->x += $vector->x;
        $this->y += $vector->y;
    }

    public function __toString(): string
    {
        return "Point({$this->x}, {$this->y})";
    }
}