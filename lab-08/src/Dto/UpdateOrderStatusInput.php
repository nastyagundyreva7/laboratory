<?php
declare(strict_types=1);
namespace App\\Dto;
use Symfony\\Component\\Validator\\Constraints as Assert;
final class UpdateOrderStatusInput {
 #[Assert\\NotBlank] #[Assert\\Choice(choices:['new','confirmed','paid','shipped','completed','cancelled'])] public string $status='';
}