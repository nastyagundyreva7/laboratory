<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Dto\DiscountContext;
use App\Service\Discount\RegularDiscountPolicy;
use App\Service\Discount\VolumeDiscountPolicy;
use App\Service\Discount\VipCustomerDiscountPolicy;
use PHPUnit\Framework\TestCase;
final class DiscountPoliciesTest extends TestCase
{
    public function testRegularPolicy():void{$p=new RegularDiscountPolicy();self::assertTrue($p->supports(new DiscountContext(1,1000)));self::assertSame(5,$p->discountPercent(new DiscountContext(1,1000)));}
    public function testVolumePolicyBoundary():void{$p=new VolumeDiscountPolicy();self::assertFalse($p->supports(new DiscountContext(9,1000)));self::assertTrue($p->supports(new DiscountContext(10,1000)));self::assertSame(10,$p->discountPercent(new DiscountContext(10,1000)));}
    public function testVipPolicy():void{$p=new VipCustomerDiscountPolicy();self::assertFalse($p->supports(new DiscountContext(1,1000)));self::assertTrue($p->supports(new DiscountContext(1,1000,'vip')));self::assertSame(15,$p->discountPercent(new DiscountContext(1,1000,'vip')));}
}
