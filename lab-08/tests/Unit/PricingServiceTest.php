<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Dto\DiscountContext;
use App\Service\Discount\DiscountPolicyInterface;
use App\Service\Discount\RegularDiscountPolicy;
use App\Service\Discount\VolumeDiscountPolicy;
use App\Service\Discount\VipCustomerDiscountPolicy;
use App\Service\PricingService;
use PHPUnit\Framework\TestCase;
final class PricingServiceTest extends TestCase
{
    public function testChoosesHighestEligibleDiscountWithoutStacking():void
    {
        $s=new PricingService([new RegularDiscountPolicy(),new VolumeDiscountPolicy(),new VipCustomerDiscountPolicy()],30);
        $q=$s->calculate(new DiscountContext(10,1000,'vip'));
        self::assertSame(10000,$q->subtotalCents);self::assertSame(15,$q->discountPercent);self::assertSame(1500,$q->discountAmountCents);self::assertSame(8500,$q->totalCents);
    }
    public function testCapsDiscountAtConfiguredLimit():void
    {
        $p=new class implements DiscountPolicyInterface {public function supports(DiscountContext $c):bool{return true;}public function discountPercent(DiscountContext $c):int{return 45;}};
        $q=(new PricingService([$p],30))->calculate(new DiscountContext(2,1000));
        self::assertSame(30,$q->discountPercent);self::assertSame(1400,$q->totalCents);
    }
    public function testRoundsMoneyInIntegerCents():void
    {
        $q=(new PricingService([new RegularDiscountPolicy()],30))->calculate(new DiscountContext(1,199));
        self::assertSame(10,$q->discountAmountCents);self::assertSame(189,$q->totalCents);
    }
    public function testRejectsZeroQuantity():void{$this->expectException(\InvalidArgumentException::class);new DiscountContext(0,1000);}
}
