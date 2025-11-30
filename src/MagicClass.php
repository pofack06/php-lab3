<?php

namespace App;

class MagicClass
{
    private $data = [];

    // Конструктор
    public function __construct()
    {
        echo "Вызван метод: __construct()\n";
    }

    // Деструктор
    public function __destruct()
    {
        echo "Вызван метод: __destruct()\n";
    }

    // Геттер для недоступных свойств
    public function __get($name)
    {
        echo "Вызван метод: __get('$name')\n";
        return isset($this->data[$name]) ? $this->data[$name] : null;
    }

    // Сеттер для недоступных свойств
    public function __set($name, $value)
    {
        echo "Вызван метод: __set('$name', '$value')\n";
        $this->data[$name] = $value;
    }

    // Проверка существования свойства
    public function __isset($name)
    {
        echo "Вызван метод: __isset('$name')\n";
        return isset($this->data[$name]);
    }

    // Удаление свойства
    public function __unset($name)
    {
        echo "Вызван метод: __unset('$name')\n";
        unset($this->data[$name]);
    }

    // Вызов метода
    public function __call($name, $arguments)
    {
        echo "Вызван метод: __call('$name', " . json_encode($arguments) . ")\n";
    }

    // Статический вызов метода
    public static function __callStatic($name, $arguments)
    {
        echo "Вызван метод: __callStatic('$name', " . json_encode($arguments) . ")\n";
    }

    // Сериализация
    public function __sleep()
    {
        echo "Вызван метод: __sleep()\n";
        return array_keys($this->data);
    }

    // Десериализация
    public function __wakeup()
    {
        echo "Вызван метод: __wakeup()\n";
    }

    // Преобразование в строку
    public function __toString()
    {
        echo "Вызван метод: __toString()\n";
        return "MagicClass object";
    }

    // Вызов как функцию
    public function __invoke($value)
    {
        echo "Вызван метод: __invoke('$value')\n";
        return $value;
    }

    // Отладка
    public function __debugInfo()
    {
        echo "Вызван метод: __debugInfo()\n";
        return ['data' => $this->data];
    }

    // Клонирование
    public function __clone()
    {
        echo "Вызван метод: __clone()\n";
    }
}