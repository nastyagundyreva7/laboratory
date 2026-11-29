<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';
use Rudcoin\Http\Request;
use Rudcoin\Http\Response;
use Rudcoin\Controller\HomeController;
use Rudcoin\Controller\WalletController;
use Rudcoin\Service\CoinCalculator;
$request = Request::fromGlobals();
try {
    $path = $request->path;
    $response = match ([$request->method, $path]) {
        ['GET', '/'] => (new HomeController())->index(),
        ['GET', '/health'] => Response::json(['status'=>'ok','service'=>'RUDCOIN']),
        ['GET', '/about'] => Response::html('<h1>RUDCOIN</h1><p>Кампусная система поощрения студентов РУДН.</p>'),
        ['GET', '/wallet'] => (new WalletController())->show(),
        ['GET', '/quote'] => (function() use ($request) { $minutes=filter_var($request->query['minutes']??null,FILTER_VALIDATE_INT); $rate=filter_var($request->query['rate']??1,FILTER_VALIDATE_INT); $bonus=filter_var($request->query['bonus']??0,FILTER_VALIDATE_INT); if($minutes===false||$minutes===null||$rate===false||$rate===null||$bonus===false||$bonus===null) throw new InvalidArgumentException('Параметры должны быть целыми числами.'); $coins=(new CoinCalculator())->calculate($minutes,$rate,$bonus); return Response::json(['minutes'=>$minutes,'rate'=>$rate,'bonusPercent'=>$bonus,'coins'=>$coins,'currency'=>'RDC']); })(),
        default => Response::json(['error'=>'Not found'], 404),
    };
} catch (InvalidArgumentException $e) { $response = Response::json(['error'=>$e->getMessage()],400); }
catch (Throwable $e) { error_log((string)$e); $response = Response::json(['error'=>'Internal server error'],500); }
$response->send();
