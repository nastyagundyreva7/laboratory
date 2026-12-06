<?php
declare(strict_types=1);
namespace App\\Dto;
use Symfony\\Component\\Validator\\Constraints as Assert;
final class CreateCustomerInput {
 #[Assert\\NotBlank] #[Assert\\Email] #[Assert\\Length(max:180)] public string $email='';
 #[Assert\\NotBlank] #[Assert\\Length(max:120)] public string $fullName='';
 #[Assert\\NotBlank] #[Assert\\Length(min:10,max:4096)] public string $password='';
}