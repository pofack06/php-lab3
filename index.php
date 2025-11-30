<?php

require 'vendor/autoload.php';

echo "=== Демонстрация магических методов ===\n";

// __construct
$obj = new App\MagicClass();
echo "\n";

// __set
$obj->property = 'value';
echo "\n";

// __get
$value = $obj->property;
echo "\n";

// __isset
isset($obj->property);
echo "\n";

// __unset
unset($obj->property);
echo "\n";

// __call
$obj->undefinedMethod('param1', 'param2');
echo "\n";

// __callStatic
App\MagicClass::undefinedStaticMethod('static_param');
echo "\n";

// __toString
echo $obj . "\n\n";

// __invoke
$result = $obj('invoke_param');
echo "\n";

// __clone
$clone = clone $obj;
echo "\n";

// __debugInfo
var_dump($obj);
echo "\n";

// __sleep и __wakeup (при сериализации)
$serialized = serialize($obj);
$unserialized = unserialize($serialized);
echo "\n";

// __destruct (вызывается автоматически при уничтожении объекта)

echo "\n=== Демонстрация геометрических классов ===\n";

// Создание точки с произвольными координатами T1
$T1 = new App\Point(2, 3);
echo "Создана точка: $T1\n";

// Создание произвольного вектора V1
$V1 = new App\Vector(3, 4);
echo "Создан вектор V1: $V1\n";

// Создание нулевого вектора V2
$V2 = new App\Vector(0, 0);
echo "Создан вектор V2: $V2\n";

// Создание вектора V3, перпендикулярного V1
// Для перпендикулярности: (x1*x2 + y1*y2) = 0
// Если V1 = (3,4), то V3 = (-4,3) или (4,-3)
$V3 = new App\Vector(-4, 3);
echo "Создан вектор V3: $V3\n";

// Нахождение и печать длины каждого вектора
echo "Длина вектора V1: " . $V1->length() . "\n";
echo "Длина вектора V2: " . $V2->length() . "\n";
echo "Длина вектора V3: " . $V3->length() . "\n";

// Проверка что вектор V3 и V1 перпендикулярны друг другу
if ($V3->isPerpendicularTo($V1)) {
    echo "✓ Векторы V3 и V1 перпендикулярны\n";
} else {
    echo "✗ Векторы V3 и V1 не перпендикулярны\n";
}

// Проверка является ли V2 нулевым вектором
if ($V2->isZero()) {
    echo "✓ Вектор V2 является нулевым\n";
} else {
    echo "✗ Вектор V2 не является нулевым\n";
}

// Перенос точки T1 на вектор V1
echo "Точка до переноса: $T1\n";
$T1->moveByVector($V1);
echo "Точка после переноса на вектор V1: $T1\n";