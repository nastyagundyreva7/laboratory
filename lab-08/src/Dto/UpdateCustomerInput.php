<?php
declare(strict_types=1);
namespace App\Dto;
use Symfony\Component\Validator\Constraints as Assert;
final class UpdateCustomerInput {
 #[Assert\Email] #[Assert\Length(max:180)] public ?string $email=null;
 #[Assert\Length(max:120)] public ?string $fullName=null;
}