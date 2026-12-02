<?php
header('Content-Type: text/html; charset=utf-8');

trait Formatter
{
public static $uppercase = false;

public function format($text)
{
if (self::$uppercase) {
$text = mb_strtoupper($text);
}
return "[" . date("d.m.Y H:i") . "] " . $text;
}
}

interface Notifiable
{
public function send($message);
public function getChannel();
}

abstract class Notification implements Notifiable
{
use Formatter;

protected $recipient;

public function __construct($recipient)
{
$this->recipient = $recipient;
}

abstract public function send($message);

public function log($message)
{
echo $this->format($message)
. " | Канал: " . $this->getChannel()
. " | Получатель: {$this->recipient}<br>";
}
}

class EmailNotification extends Notification
{
public function send($message)
{
echo "Письмо отправлено на {$this->recipient}<br>";
}

public function getChannel()
{
return "Email";
}
}

class SmsNotification extends Notification
{
public function send($message)
{
echo "SMS на номер {$this->recipient}<br>";
}

public function getChannel()
{
return "SMS";
}
}

class PushNotification extends Notification
{
public function send($message)
{
echo "Push-уведомление на устройство {$this->recipient}<br>";
}

public function getChannel()
{
return "Push";
}
}

function notifyAll(array $channels, $message)
{
foreach ($channels as $ch) {
$ch->send($message);
$ch->log($message);
}
}

$channels = [
new EmailNotification("student@example.com"),
new SmsNotification("+7 900 123-45-67"),
new PushNotification("iPhone-XR"),
];

$message = "Завтра переносится пара по информатике";

echo "<b>Обычный режим:</b><br>";
notifyAll($channels, $message);

echo "<br><b>Заглавными буквами:</b><br>";
Notification::$uppercase = true;
notifyAll($channels, $message);