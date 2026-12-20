#!/usr/bin/env python3
# -*- coding: utf-8 -*-
# bot.py — маленький помощник для vamplire-pack. Отвечает на вопросы из help-окна.
# Запуск: python3 bot.py   (слушает порт 8099; впиши window.__vamplireHelpUrl = 'http://твой-хост:8099/help' в html)
import json, sys
from http.server import BaseHTTPRequestHandler, HTTPServer

ANSWERS = {
    "привет": "Привет! Я помощник Vamplire. Спрашивай что угодно.",
    "как купить привилегию": "Войди в свой аккаунт (звёздочка в углу), нажми «Купить за N звёзд» под карточкой. Звёзды пополняются через кнопку «+».",
    "как пополнить звёзды": "Нажми «+» в углу, введи последние 4 цифры карты и сумму 100–5000 ₽, затем «Пополнить».",
    "как зарегистрироваться": "Нажми на звёздочку → «Нет аккаунта? Зарегистрироваться» → придумай ник и пароль (хотя бы 3 символа, повтори пароль).",
    "забыл пароль": "В окне входа нажми «Забыл пароль?» — владелец сервера может задать тебе новый пароль.",
    "звёзды": "Звёзды — валюта сервера. Их видно в углу, они тратятся на привилегии, услуги и кейсы.",
    "владелец": "Владелец входит пятью кликами по звезде в углу (окно 4 секунды). У него 9999 звёзд и всё открыто.",
    "не могу войти": "Проверь ник и пароль. Если аккаунта нет — зарегистрируйся. Один ник = один аккаунт, чужим зайти нельзя.",
    "сервер": "Твой сервер — vamplire.mc.klauncher.gg. Адрес не менялся.",
    "канал": "Ты ведёшь канал про свой сервер (в том числе в Telegram) — помощник об этом помнит.",
    "пока": "Пока! Если что — я в углу, внизу справа.",
}

class H(BaseHTTPRequestHandler):
    def do_POST(self):
        if self.path != "/help":
            self.send_response(404); self.end_headers(); return
        ln = int(self.headers.get("Content-Length", 0))
        body = self.rfile.read(ln)
        try:
            d = json.loads(body) if body else {}
            q = str(d.get("q", "")).strip().lower()
        except Exception:
            q = ""
        a = ANSWERS.get(q, "Я пока знаю только простые вопросы про вход, звёзды, привилегии и сервер vamplire.mc.klauncher.gg. Напиши короче.")
        out = json.dumps({"a": a}, ensure_ascii=False).encode("utf-8")
        self.send_response(200)
        self.send_header("Content-Type", "application/json; charset=utf-8")
        self.end_headers()
        self.wfile.write(out)
    def log_message(self, *a):
        pass

if __name__ == "__main__":
    print("bot.py: слушаю http://127.0.0.1:8099/help — останови Ctrl+C")
    HTTPServer(("127.0.0.1", 8099), H).serve_forever()
