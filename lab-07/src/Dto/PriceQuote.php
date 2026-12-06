<?php
declare(strict_types=1);
namespace App\Dto;
final readonly class PriceQuote
{
    public function __construct(public int $quantity,public int $unitPriceCents,public int $subtotalCents,public int $discountPercent,public int $discountAmountCents,public int $totalCents){}
}
