<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Service\ProfitabilityService;use PHPUnit\Framework\TestCase;
final class ProfitabilityServiceTest extends TestCase {
 public function testProfit():void{$r=(new ProfitabilityService())->compare(10,1000,600,10);self::assertSame(4000,$r['profit']);self::assertSame(3000,$r['discountProfit']); self::assertSame(34,$r['requiredVolumeGrowthPercent']);}
 public function testZeroRevenueMarginIsZero():void{$r=(new ProfitabilityService())->compare(0,100,20,5);self::assertSame(0,$r['margin']);}
 public function testDiscountZeroPreservesProfit():void{$r=(new ProfitabilityService())->compare(2,100,50,0);self::assertSame($r['profit'],$r['discountProfit']);}
 public function testInvalidDiscountRejected():void{$this->expectException(\InvalidArgumentException::class);(new ProfitabilityService())->compare(2,100,50,51);}
 public function testCostMustBeBelowPrice():void{$this->expectException(\InvalidArgumentException::class);(new ProfitabilityService())->compare(2,100,100,0);}
}
