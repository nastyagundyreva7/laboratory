<?php
declare(strict_types=1);
namespace App\Dto;
final readonly class DiscountContext
{
    public function __construct(public int $quantity,public int $unitPriceCents,public string $customerType='regular')
    {
        if($quantity<1||$unitPriceCents<1)throw new \InvalidArgumentException('Quantity and unit price must be positive');
        if(!in_array($customerType,['regular','vip'],true))throw new \InvalidArgumentException('Unknown customer type');
    }
    public function subtotalCents():int{return $this->quantity*$this->unitPriceCents;}
}
