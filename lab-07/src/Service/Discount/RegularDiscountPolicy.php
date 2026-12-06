<?php
declare(strict_types=1);
namespace App\Service\Discount;
use App\Dto\DiscountContext;
final class RegularDiscountPolicy implements DiscountPolicyInterface
{
    public function supports(DiscountContext $context):bool{return true;}
    public function discountPercent(DiscountContext $context):int{return 5;}
}
