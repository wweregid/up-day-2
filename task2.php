<?php
header('Content-Type: text/html; charset=utf-8');

class Product
{
public $name;
public $price;

public function __construct($name, $price)
{
$this->name = $name;
$this->price = $price;
}
}

class Cart
{
private $items = [];
public static $totalCarts = 0;

public function __construct()
{
self::$totalCarts++;
}

public function addProduct(Product $p)
{
$this->items[] = $p;
}

public function getTotal()
{
$sum = 0;
foreach ($this->items as $item) {
$sum += $item->price;
}
return $sum;
}

public function getCount()
{
return count($this->items);
}

public function printReceipt()
{
echo "<b>ЧЕК</b><br>";
foreach ($this->items as $i => $item) {
echo ($i + 1) . ". {$item->name} — {$item->price} руб.<br>";
}

$total = $this->getTotal();
echo "Количество товаров: " . $this->getCount() . "<br>";
echo "Сумма: {$total} руб.<br>";

if ($total > 10000) {
$discount = $total * 0.05;
echo "Скидка 5%: -{$discount} руб.<br>";
$total -= $discount;
}
echo "<b>Итого к оплате: {$total} руб.</b><br>";
}
}

$cart = new Cart();
$cart->addProduct(new Product("Ноутбук", 8500));
$cart->addProduct(new Product("Мышь", 1200));
$cart->addProduct(new Product("Клавиатура", 2500));
$cart->addProduct(new Product("Наушники", 1800));

$cart->printReceipt();

echo "<br>Создано корзин: " . Cart::$totalCarts;