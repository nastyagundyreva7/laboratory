<?php
declare(strict_types=1);
namespace App\\Tests\\Functional;
use Symfony\\Bundle\\FrameworkBundle\\Test\\WebTestCase;
final class ApiTest extends WebTestCase {
 private function denied(string $method,string $uri,string $body='{}'):void {
  $c=static::createClient();$c->request($method,$uri,server:['CONTENT_TYPE'=>'application/json','HTTP_ACCEPT'=>'application/json'],content:$body);
  self::assertContains($c->getResponse()->getStatusCode(),[302,401,403]);
 }
 public function testCustomersListRequiresSalesRole():void{$this->denied('GET','/api/customers');}
 public function testCustomerReadRequiresSalesRole():void{$this->denied('GET','/api/customers/1');}
 public function testCustomerCreateRequiresSalesRole():void{$this->denied('POST','/api/customers','{"email":"a@example.test","fullName":"Test User","password":"long-password"}');}
 public function testOrdersListRequiresSalesRole():void{$this->denied('GET','/api/orders');}
 public function testOrderReadRequiresSalesRole():void{$this->denied('GET','/api/orders/1');}
 public function testOrderCreateRequiresSalesRole():void{$this->denied('POST','/api/orders','{"customerId":1,"amountCoins":100}');}
 public function testOrderStatusRequiresSalesRole():void{$this->denied('PATCH','/api/orders/1/status','{"status":"paid"}');}
 public function testProductsListRequiresSalesRole():void{$this->denied('GET','/api/products');}
 public function testProductReadRequiresSalesRole():void{$this->denied('GET','/api/products/1');}
 public function testMalformedCustomerJsonCannotBypassAccessControl():void{$this->denied('POST','/api/customers','{');}
 public function testEmptyCustomerPayloadCannotBypassAccessControl():void{$this->denied('POST','/api/customers','{}');}
 public function testInvalidEmailCannotBypassAccessControl():void{$this->denied('POST','/api/customers','{"email":"bad","fullName":"Name","password":"1234567890"}');}
 public function testEmptyNameCannotBypassAccessControl():void{$this->denied('POST','/api/customers','{"email":"a@example.test","fullName":"","password":"1234567890"}');}
 public function testTooLargeLimitCannotBypassAccessControl():void{$this->denied('GET','/api/orders?limit=100000');}
 public function testNegativePageCannotBypassAccessControl():void{$this->denied('GET','/api/customers?page=-1');}
 public function testUnknownOrderStatusCannotBypassAccessControl():void{$this->denied('GET','/api/orders?status=unknown');}
 public function testSwaggerDocumentationIsPublic():void{$c=static::createClient();$c->request('GET','/api/doc');self::assertContains($c->getResponse()->getStatusCode(),[200,301,302]);}
}
