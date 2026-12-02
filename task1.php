<?php
header('Content-Type: text/html; charset=utf-8');

class Book
{
public $title;
public $author;
private $year;
private $pages;

public function __construct($title, $author, $year, $pages)
{
$this->title = $title;
$this->author = $author;
$this->year = $this->validateYear($year);
$this->pages = $pages;
}

private function validateYear($y)
{
if ($y < 1450 || $y > (int)date("Y")) {
return 0;
}
return $y;
}

public function getYear()
{
return $this->year;
}

public function setYear($y)
{
$this->year = $this->validateYear($y);
}

public function getInfo()
{
$year = $this->year === 0 ? "год неизвестен" : $this->year . " г.";
return "\"{$this->title}\", {$this->author}, {$year}, {$this->pages} стр.";
}

public function isThick()
{
return $this->pages > 500;
}
}

$books = [
new Book("Война и мир", "Л. Н. Толстой", 1869, 1225),
new Book("Мастер и Маргарита", "М. А. Булгаков", 1967, 480),
new Book("Старинная рукопись", "Неизвестный автор", 1200, 300), 
];

foreach ($books as $book) {
echo $book->getInfo();
if ($book->isThick()) {
echo " — объёмное издание";
}
echo "<br>";
}

$books[1]->setYear(3000); 
echo "<br>После setYear(3000): " . $books[1]->getYear() . "<br>";
$books[1]->setYear(1967);
echo "После setYear(1967): " . $books[1]->getYear() . "<br>";
