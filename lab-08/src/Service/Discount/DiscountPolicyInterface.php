<?php
declare(strict_types=1);
namespace App\Service\Discount;
use App\Dto\DiscountContext;
interface DiscountPolicyInterface
{
    public function supports(DiscountContext $context):bool;
    public function discountPercent(DiscountContext $context):int;
}
