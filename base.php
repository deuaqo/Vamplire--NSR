<?php
// base.php — файл-база данных для vamplire-pack: сохраняет входы/регистрации.
// Подключение: рядом с этим файлом лежит vamplire_base.json (создаётся сам при первом POST).
// В любом файле pack после window.__vamplireBundle=true впиши адрес, куда положен этот файл, например:
//   window.__vamplireBaseUrl = 'https://твой-хостинг/base.php';
// Страница шлёт POST JSON {nick, event, time}; этот файл дописывает запись в vamplire_base.json
// и возвращает {ok:true, count:N}. Без строки выше страница ничего не шлёт (заглушка).
header('Content-Type: application/json');
$file = __DIR__ . '/vamplire_base.json';
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) { http_response_code(400); echo json_encode(['error' => 'empty body']); exit; }
$nick  = isset($in['nick'])  ? (string)$in['nick']  : '';
$event = isset($in['event']) ? (string)$in['event'] : '';
$time  = isset($in['time'])  ? (string)$in['time']  : '';
if ($nick === '' || !in_array($event, ['login', 'register', 'logout', 'owner'], true)) {
  http_response_code(400); echo json_encode(['error' => 'bad body']); exit;
}
$data = ['accounts' => [], 'logins' => []];
if (is_file($file)) {
  $tmp = json_decode(file_get_contents($file), true);
  if (is_array($tmp)) { $data = $tmp; }
  if (!isset($data['accounts']) || !is_array($data['accounts'])) { $data['accounts'] = []; }
  if (!isset($data['logins']) || !is_array($data['logins'])) { $data['logins'] = []; }
}
$data['logins'][] = ['nick' => $nick, 'event' => $event, 'time' => $time, 'ip' => $_SERVER['REMOTE_ADDR'] ?? ''];
if ($event === 'register') { $data['accounts'][$nick] = ['pass' => '', 'mail' => '', 'seen' => $time]; }
$ok = file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
if ($ok === false) { http_response_code(500); echo json_encode(['error' => 'write failed']); exit; }
echo json_encode(['ok' => true, 'count' => count($data['logins'])]);
