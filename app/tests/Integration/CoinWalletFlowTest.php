<?php
declare(strict_types=1);
namespace App\Tests\Integration;
use App\Entity\User;use App\Entity\WalletTransaction;use App\Service\CoinAwardCalculator;use PHPUnit\Framework\TestCase;
final class CoinWalletFlowTest extends TestCase {
 public function testAttendanceRewardCreatesPositiveWalletOperation():void {$user=new User();$coins=(new CoinAwardCalculator())->calculate(80,100,10);$operation=new WalletTransaction($user,$coins,'Посещение научной конференции');self::assertSame(88,$operation->getAmount());self::assertSame('Посещение научной конференции',$operation->getReason());}
 public function testRedemptionOperationIsNegative():void {$user=new User();$operation=new WalletTransaction($user,-35,'Обмен: Блокнот РУДН');self::assertSame(-35,$operation->getAmount());}
 public function testZeroWalletOperationIsRejected():void {$this->expectException(\InvalidArgumentException::class);new WalletTransaction(new User(),0,'Нулевая операция');}
 public function testTransactionHasTimestamp():void {$operation=new WalletTransaction(new User(),10,'Начисление');self::assertInstanceOf(\DateTimeImmutable::class,$operation->getCreatedAt());}
}
