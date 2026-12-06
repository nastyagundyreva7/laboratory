<?php
declare(strict_types=1);
namespace App\Service\Discount;
use App\Dto\DiscountContext;
final class VolumeDiscountPolicy implements DiscountPolicyInterface
{
    public function supports(DiscountContext $context):bool{return $context->quantity>=10;}
    public function discountPercent(DiscountContext $context):int{return 10;}
}
