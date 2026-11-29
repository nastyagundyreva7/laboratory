<?php
declare(strict_types=1);
namespace App\Dto;
use Symfony\Component\Validator\Constraints as Assert;
final class CreateStudentInput {
 #[Assert\NotBlank] #[Assert\Email] #[Assert\Regex(pattern:'/^[^@]+@rudn\.ru$/i',message:'Email должен принадлежать домену rudn.ru.')] public string $email='';
 #[Assert\NotBlank] #[Assert\Length(max:190)] public string $fullName='';
 #[Assert\Length(max:60)] public ?string $studentGroup=null;
}
