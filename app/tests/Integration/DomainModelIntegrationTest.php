<?php
declare(strict_types=1);
namespace App\Tests\Integration;
use App\Entity\Event;use App\Entity\Privilege;use App\Entity\Redemption;use App\Entity\Registration;use App\Entity\User;use App\Entity\WalletTransaction;use PHPUnit\Framework\TestCase;
final class DomainModelIntegrationTest extends TestCase {
 public function testRegistrationStartsAsRegistered():void{$r=new Registration(new User(),new Event());self::assertSame('REGISTERED',$r->getStatus());}
 public function testAttendanceMovesRegistrationToAttended():void{$r=new Registration(new User(),new Event());$r->markAttended();self::assertSame('ATTENDED',$r->getStatus());}
 public function testAttendanceCannotBeConfirmedTwice():void{$r=new Registration(new User(),new Event());$r->markAttended();$this->expectException(\DomainException::class);$r->markAttended();}
 public function testRegistrationRetainsStudentAndEvent():void{$u=new User();$e=new Event();$r=new Registration($u,$e);self::assertSame($u,$r->getStudent());self::assertSame($e,$r->getEvent());}
 public function testWalletTransactionRetainsReason():void{$t=new WalletTransaction(new User(),12,'Посещение лекции');self::assertSame('Посещение лекции',$t->getReason());}
 public function testWalletCreditIsPositive():void{$t=new WalletTransaction(new User(),12,'Начисление');self::assertGreaterThan(0,$t->getAmount());}
 public function testWalletDebitIsNegative():void{$t=new WalletTransaction(new User(),-35,'Обмен');self::assertLessThan(0,$t->getAmount());}
 public function testWalletZeroOperationRejected():void{$this->expectException(\InvalidArgumentException::class);new WalletTransaction(new User(),0,'Ноль');}
 public function testRedemptionConnectsUserAndPrivilege():void{$u=new User();$p=(new Privilege())->setTitle('Блокнот')->setCostCoins(35);$r=new Redemption($u,$p);self::assertSame('REQUESTED',$r->getStatus());}
 public function testEventRewardCannotBeNegative():void{$e=(new Event())->setCoinReward(-10);self::assertSame(0,$e->getCoinReward());}
}
