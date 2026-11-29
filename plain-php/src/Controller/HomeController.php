<?php
declare(strict_types=1);
namespace Rudcoin\Controller;
use Rudcoin\Http\Response;
final class HomeController {
 public function index(): Response { return Response::html('<!doctype html><html lang="ru"><meta charset="utf-8"><title>RUDCOIN</title><body><h1>RUDCOIN</h1><p>Посещай мероприятия РУДН, получай монеты и обменивай их на привилегии.</p><nav><a href="/wallet">Кошелёк</a> · <a href="/health">Проверка сервиса</a></nav></body></html>'); }
}
