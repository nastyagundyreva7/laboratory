<?php
declare(strict_types=1);
namespace App\Dto;
use Symfony\Component\Validator\Constraints as Assert;
final class CreateEventInput {
 #[Assert\NotBlank] #[Assert\Length(max:190)] public string $title='';
 #[Assert\NotBlank] #[Assert\Length(max:60)] public string $category='';
 #[Assert\PositiveOrZero] public int $coinReward=0;
 #[Assert\NotBlank] public string $eventDate='';
}
