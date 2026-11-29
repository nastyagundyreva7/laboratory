<?php
declare(strict_types=1);
namespace Rudcoin\Controller;
use Rudcoin\Http\Response;
final class WalletController {
 public function show(): Response { return Response::html('<h1>Кошелёк RUDCOIN</h1><p>Демо-режим лабораторной 1. В следующих этапах баланс и история читаются из MySQL.</p>'); }
}
