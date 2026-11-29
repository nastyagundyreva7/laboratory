<?php
declare(strict_types=1);
namespace App\Tests\Functional;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
final class ApiReadTest extends WebTestCase {
 public function testEventsEndpointReturnsCollectionEnvelope():void{$c=static::createClient();$c->request('GET','/api/events');self::assertResponseIsSuccessful();self::assertResponseHeaderSame('content-type','application/json');self::assertJsonContains(['data'=>[]]);}
 public function testPrivilegesEndpointReturnsCollectionEnvelope():void{$c=static::createClient();$c->request('GET','/api/privileges');self::assertResponseIsSuccessful();self::assertJsonContains(['data'=>[]]);}
 public function testWalletRequiresAuthentication():void{$c=static::createClient();$c->request('GET','/api/wallet');self::assertResponseRedirects('/login');}
 public function testStudentApiRequiresManagerAuthentication():void{$c=static::createClient();$c->request('GET','/api/students');self::assertResponseRedirects('/login');}
 public function testRegistrationApiRequiresAuthentication():void{$c=static::createClient();$c->request('GET','/api/registrations');self::assertResponseRedirects('/login');}
 public function testRedemptionApiRequiresAuthentication():void{$c=static::createClient();$c->request('POST','/api/redemptions',server:['CONTENT_TYPE'=>'application/json'],content:'{"privilegeId":1}');self::assertResponseRedirects('/login');}
 public function testApiRejectsUnsupportedMethod():void{$c=static::createClient();$c->request('DELETE','/api/events');self::assertResponseStatusCodeSame(405);}
 public function testApiInfoPhpRouteReturnsHealthJson():void{$c=static::createClient();$c->request('GET','/api/info');self::assertResponseIsSuccessful();self::assertJsonContains(['status'=>'ok','service'=>'RUDCOIN']);}
}
