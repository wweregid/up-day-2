<?php
header('Content-Type: text/html; charset=utf-8');

interface Pet
{
public function play();
}

abstract class Animal
{
protected $name;

public function __construct($name)
{
$this->name = $name;
}

abstract public function makeSound();

public function introduce()
{
echo "Меня зовут {$this->name}, и я говорю: " . $this->makeSound() . "<br>";
}
}

class Dog extends Animal implements Pet
{
public function makeSound()
{
return "Гав!";
}

public function play()
{
echo "{$this->name} приносит палку<br>";
}
}

class Cat extends Animal implements Pet
{
public function makeSound()
{
return "Мяу!";
}

public function play()
{
echo "{$this->name} гоняется за клубком<br>";
}
}

class Cow extends Animal
{
public function makeSound()
{
return "Му-у!";
}
}

$animals = [
new Dog("Шарик"),
new Cat("Мурка"),
new Cow("Бурёнка"),
];

echo "<b>Знакомство:</b><br>";
foreach ($animals as $animal) {
$animal->introduce();
}

echo "<br><b>Игры (только домашние):</b><br>";
foreach ($animals as $animal) {
if ($animal instanceof Pet) {
$animal->play();
}
}
