<?php
declare(strict_types=1);
namespace App\Tests\Functional;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
final class HealthTest extends WebTestCase {public function testHealthEndpoint():void{$client=static::createClient();$client->request('GET','/health');self::assertResponseIsSuccessful();self::assertJsonContains(['status'=>'ok','service'=>'RUDCOIN']);}}
