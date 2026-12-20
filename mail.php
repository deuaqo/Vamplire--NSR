<?php
// mail.php — простой отправитель кода подтверждения для vamplire-pack.
// Подключение: в любом файле pack рядом с формой после window.__vamplireBundle=true
// впиши адрес, куда положен этот файл, например:
//   window.__vamplireMailUrl = 'https://твой-хостинг/mail.php';
// Страница шлёт POST JSON {nick, mail, code}; этот файл отправляет письмо на mail.
header('Content-Type: application/json');
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) { http_response_code(400); echo json_encode(['error' => 'empty body']); exit; }
$to = isset($in['mail']) ? $in['mail'] : '';
$code = isset($in['code']) ? $in['code'] : '';
if (!filter_var($to, FILTER_VALIDATE_EMAIL)) { http_response_code(400); echo json_encode(['error' => 'bad mail']); exit; }
$subject = 'Код подтверждения — Vamplire';
$body = 'Твой шестизначный код: ' . $code . PHP_EOL
      . 'Ник: ' . (isset($in['nick']) ? $in['nick'] : '') . PHP_EOL
      . 'Действует 60 секунд.' . PHP_EOL;
$headers = 'From: no-reply@vamplire.local' . PHP_EOL . 'Content-Type: text/plain; charset=utf-8';
$ok = mail($to, $subject, $body, $headers);
if ($ok) { echo json_encode(['sent' => true]); }
else { http_response_code(500); echo json_encode(['error' => 'mail failed']); }
