<?php
declare(strict_types=1);
namespace App\Service;
use App\Dto\DiscountContext;
use App\Dto\PriceQuote;
use App\Service\Discount\DiscountPolicyInterface;
final class PricingService
{
    /** @param iterable<DiscountPolicyInterface> $policies */
    public function __construct(private readonly iterable $policies,private readonly int $maxDiscount)
    {
        if($maxDiscount<0||$maxDiscount>100)throw new \InvalidArgumentException('Invalid maximum discount');
    }
    public function calculate(DiscountContext $context):PriceQuote
    {
        $discount=0;
        foreach($this->policies as $policy)if($policy->supports($context))$discount=max($discount,$policy->discountPercent($context));
        $discount=min($discount,$this->maxDiscount);
        $subtotal=$context->subtotalCents();
        $discountAmount=intdiv($subtotal*$discount+50,100);
        return new PriceQuote($context->quantity,$context->unitPriceCents,$subtotal,$discount,$discountAmount,$subtotal-$discountAmount);
    }
}
