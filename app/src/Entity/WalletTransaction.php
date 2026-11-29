<?php
declare(strict_types=1);
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity(repositoryClass: \App\Repository\WalletTransactionRepository::class)]
#[ORM\Table(name:'wallet_transactions')]
class WalletTransaction {
 #[ORM\Id,ORM\GeneratedValue,ORM\Column] private ?int $id=null;
 #[ORM\ManyToOne(targetEntity:User::class)] #[ORM\JoinColumn(nullable:false,onDelete:'CASCADE')] private User $student;
 #[ORM\Column] private int $amount;
 #[ORM\Column(length:255)] private string $reason;
 #[ORM\Column] private \DateTimeImmutable $createdAt;
 public function __construct(User $student,int $amount,string $reason){if($amount===0)throw new \InvalidArgumentException('Нулевая операция запрещена');$this->student=$student;$this->amount=$amount;$this->reason=$reason;$this->createdAt=new \DateTimeImmutable();}
 public function getId():?int{return $this->id;} public function getStudent():User{return $this->student;} public function getAmount():int{return $this->amount;} public function getReason():string{return $this->reason;} public function getCreatedAt():\DateTimeImmutable{return $this->createdAt;}
}
