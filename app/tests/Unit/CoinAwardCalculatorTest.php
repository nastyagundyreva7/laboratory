<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Service\CoinAwardCalculator;use PHPUnit\Framework\TestCase;
final class CoinAwardCalculatorTest extends TestCase {
 public function testFullAttendance():void{self::assertSame(100,(new CoinAwardCalculator())->calculate(100));}
 public function testHalfAttendance():void{self::assertSame(50,(new CoinAwardCalculator())->calculate(100,50));}
 public function testBonus():void{self::assertSame(150,(new CoinAwardCalculator())->calculate(100,100,50));}
 public function testZeroAwardAllowed():void{self::assertSame(0,(new CoinAwardCalculator())->calculate(0));}
 public function testNegativeAttendanceRejected():void{$this->expectException(\InvalidArgumentException::class);(new CoinAwardCalculator())->calculate(10,-1);}
 public function testAttendanceOverOneHundredRejected():void{$this->expectException(\InvalidArgumentException::class);(new CoinAwardCalculator())->calculate(10,101);}
 public function testBonusLimit():void{$this->expectException(\InvalidArgumentException::class);(new CoinAwardCalculator())->calculate(10,100,51);}
 public function testNegativeBonusRejected():void{$this->expectException(\InvalidArgumentException::class);(new CoinAwardCalculator())->calculate(10,100,-1);}
 public function testRoundingHalfUp():void{self::assertSame(2,(new CoinAwardCalculator())->calculate(3,50));}
 public function testZeroAttendancePercentage():void{self::assertSame(0,(new CoinAwardCalculator())->calculate(100,0));}
}
