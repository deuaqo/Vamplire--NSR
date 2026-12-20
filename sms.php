<?php
// sms.php — простой отправитель уведомления о покупке за звёзды для vamplire-pack.
// Подключение: в любом файле pack после window.__vamplireBundle=true впиши адрес,
// куда положен этот файл, например:
//   window.__vamplireSmsUrl = 'https://твой-хостинг/sms.php';
// Страница шлёт POST JSON {nick, item, stars, to}; этот файл шлёт письмо на to.
header('Content-Type: application/json');
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) { http_response_code(400); echo json_encode(['error' => 'empty body']); exit; }
$nick = isset($in['nick']) ? $in['nick'] : '';
$item = isset($in['item']) ? $in['item'] : '';
$stars = isset($in['stars']) ? $in['stars'] : '';
$to = isset($in['to']) ? $in['to'] : '';
if (!preg_match('/^79[0-9]{9}$/', $to)) { http_response_code(400); echo json_encode(['error' => 'bad to']); exit; }
if ($nick === '' || $item === '' || $stars === '') { http_response_code(400); echo json_encode(['error' => 'bad body']); exit; }
$subject = 'Покупка — Vamplire';
$body = 'Ник ' . $nick . ' купил ' . $item . ' за ' . $stars . ' звёзд.' . PHP_EOL;
$headers = 'From: no-reply@vamplire.local' . PHP_EOL . 'Content-Type: text/plain; charset=utf-8';
$ok = mail($to, $subject, $body, $headers);
if ($ok) { echo json_encode(['sent' => true]); }
else { http_response_code(500); echo json_encode(['error' => 'mail failed']); }
