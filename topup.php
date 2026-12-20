<?php
// topup.php — каркас зачисления звёзд за пополнение для vamplire-pack.
// Подключение: в любом файле pack после window.__vamplireBundle=true впиши адрес:
//   window.__vamplireTopupUrl = 'https://твой-хостинг/topup.php';
// Страница шлёт POST JSON {nick, card(последние 4 цифры!), amount, stars}; этот файл
// валидирует сумму, ДОПИСЫВАЕТ зачисление в vamplire_base.json и возвращает {ok:true, stars}.
// ПОЛНЫЙ номер карты НЕ хранится и НЕ логируется — только последние 4 цифры для сверки.
header('Content-Type: application/json');
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) { http_response_code(400); echo json_encode(['error' => 'empty body']); exit; }
$nick = isset($in['nick']) ? $in['nick'] : '';
$card4 = isset($in['card']) ? $in['card'] : '';
$amount = isset($in['amount']) ? intval($in['amount']) : 0;
$stars = isset($in['stars']) ? intval($in['stars']) : 0;
if ($nick === '') { http_response_code(400); echo json_encode(['error' => 'bad nick']); exit; }
if ($amount < 100 || $amount > 5000) { http_response_code(400); echo json_encode(['error' => 'bad amount']); exit; }
if ($stars < 1) $stars = max(1, floor($amount / 10));
$file = __DIR__ . '/vamplire_base.json';
$data = ['accounts' => [], 'logins' => [], 'topups' => []];
if (is_file($file)) { $raw = @json_decode(file_get_contents($file), true); if (is_array($raw)) $data = $raw; }
if (!is_array($data['topups'])) $data['topups'] = [];
$data['topups'][] = ['nick' => $nick, 'card4' => substr($card4, 0, 4), 'amount' => $amount, 'stars' => $stars, 'time' => date('c')];
if (!is_array($data['accounts'])) $data['accounts'] = [];
if (!isset($data['accounts'][$nick])) $data['accounts'][$nick] = ['pass' => '', 'mail' => '', 'stars' => 0];
$data['accounts'][$nick]['stars'] = intval($data['accounts'][$nick]['stars']) + $stars;
if (@file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX) === false) { http_response_code(500); echo json_encode(['error' => 'write failed']); exit; }
echo json_encode(['ok' => true, 'stars' => $stars]);
