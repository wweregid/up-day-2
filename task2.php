<?php
header('Content-Type: text/html; charset=utf-8');

class GameCharacter
{
const MAX_HP = 100;
const MIN_DAMAGE = 5;
const MAX_DAMAGE = 25;

private $name;
private $hp;
private $level;
private $log = [];

public function __construct($name)
{
$this->name = $name;
$this->hp = self::MAX_HP;
$this->level = 1;
$this->log[] = "Создан персонаж {$this->name}";
}

public function takeDamage($dmg)
{
$this->hp = max(0, $this->hp - $dmg);
$this->log[] = "Получен урон: {$dmg}, HP: {$this->hp}";
}

public function heal($amount)
{
$this->hp = min(self::MAX_HP, $this->hp + $amount);
$this->log[] = "Лечение на {$amount}, HP: {$this->hp}";
}

public function levelUp()
{
$this->level++;
$this->log[] = "Уровень повышен до {$this->level}";
}

public function __toString()
{
return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP
. ", уровень {$this->level}";
}

public function __call($name, $args)
{
if (strpos($name, "attackWith") === 0) {
$weapon = substr($name, strlen("attackWith"));
$enemy = $args[0] ?? "противник";
$dmg = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
$this->log[] = "Атака оружием {$weapon}: урон {$dmg}";
echo "{$this->name} атакует «{$enemy}» ({$weapon}): урон {$dmg}<br>";
} else {
echo "Такой способности нет<br>";
}
}

public function printLog()
{
echo "<ol>";
foreach ($this->log as $entry) {
echo "<li>{$entry}</li>";
}
echo "</ol>";
}
}

$hero = new GameCharacter("Артур");

$hero->attackWithSword("Гоблин");
$hero->attackWithBow("Скелет");
$hero->attackWithMagic("Дракон");
$hero->dance(); 

$hero->takeDamage(30);
$hero->heal(10);
$hero->levelUp();

echo "<br>" . $hero . "<br><br>";
echo "<b>Журнал:</b>";
$hero->printLog();