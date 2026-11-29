<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Entity\SalesOrder;
use App\Entity\User;
use App\Security\SalesOrderVoter;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
final class SalesOrderVoterTest extends TestCase {
 public function testOwnerSalesCanViewAndEdit():void{$u=new User('sales@example.test','Sales');$u->setRoles(['ROLE_SALES']);$o=new SalesOrder($u,20);$t=new UsernamePasswordToken($u,'main',$u->getRoles());$v=new SalesOrderVoter();self::assertSame(1,$v->vote($t,$o,[SalesOrderVoter::VIEW]));self::assertSame(1,$v->vote($t,$o,[SalesOrderVoter::EDIT]));}
 public function testAdminCanDeleteNewOrder():void{$a=new User('admin@example.test','Admin');$a->setRoles(['ROLE_ADMIN']);$o=new SalesOrder(new User('owner@example.test','Owner'),30);$t=new UsernamePasswordToken($a,'main',$a->getRoles());self::assertSame(1,(new SalesOrderVoter())->vote($t,$o,[SalesOrderVoter::DELETE]));}
 public function testDisabledUserIsDenied():void{$u=new User('disabled@example.test','Disabled');$u->setRoles(['ROLE_SALES'])->setActive(false);$o=new SalesOrder($u,10);$t=new UsernamePasswordToken($u,'main',$u->getRoles());self::assertSame(-1,(new SalesOrderVoter())->vote($t,$o,[SalesOrderVoter::VIEW]));}
}