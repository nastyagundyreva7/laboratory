<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;
use Rudcoin\Service\CoinCalculator;
final class CoinCalculatorTest extends TestCase {
 public function testBaseAward(): void { self::assertSame(120,(new CoinCalculator())->calculate(120)); }
 public function testBonusAward(): void { self::assertSame(150,(new CoinCalculator())->calculate(100,1,50)); }
 public function testInvalidDuration(): void { $this->expectException(InvalidArgumentException::class); (new CoinCalculator())->calculate(0); }
 public function testDiscountAboveLimitRejected(): void { $this->expectException(InvalidArgumentException::class); (new CoinCalculator())->calculate(10,1,51); }
}
