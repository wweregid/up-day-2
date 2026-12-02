<?php
header('Content-Type: text/html; charset=utf-8');

class Fraction
{
const DEFAULT_DENOMINATOR = 1;

private $numerator;
private $denominator;

public function __construct($numerator, $denominator)
{
if ($denominator == 0) {
echo "Предупреждение: знаменатель не может быть 0, "
. "заменён на " . self::DEFAULT_DENOMINATOR . "<br>";
$denominator = self::DEFAULT_DENOMINATOR;
}
$this->numerator = $numerator;
$this->denominator = $denominator;
}

public function __toString()
{
return $this->numerator . "/" . $this->denominator;
}

public function toDecimal()
{
return round($this->numerator / $this->denominator, 2);
}

public function __get($name)
{
switch ($name) {
case "decimal":
return $this->toDecimal();
case "numerator":
return $this->numerator;
case "denominator":
return $this->denominator;
default:
return "нет такого свойства";
}
}
}

$a = new Fraction(3, 4);
$b = new Fraction(10, 0);

echo "Дробь a: $a, десятичное: " . $a->decimal . "<br>";
echo "Дробь b: $b, десятичное: " . $b->decimal . "<br>";
echo "Числитель a: " . $a->numerator . "<br>";
echo "Свойство color: " . $a->color . "<br>";