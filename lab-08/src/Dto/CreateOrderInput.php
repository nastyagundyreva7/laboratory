<?php
declare(strict_types=1);
namespace App\\Dto;
use Symfony\\Component\\Validator\\Constraints as Assert;
final class CreateOrderInput {
 #[Assert\\NotNull] #[Assert\\Positive] public ?int $customerId=null;
 #[Assert\\NotNull] #[Assert\\PositiveOrZero] public ?int $amountCoins=null;
}