<?php
declare(strict_types=1);
namespace App\Service\Discount;
use App\Dto\DiscountContext;
final class VipCustomerDiscountPolicy implements DiscountPolicyInterface
{
    public function supports(DiscountContext $context):bool{return $context->customerType==='vip';}
    public function discountPercent(DiscountContext $context):int{return 15;}
}
