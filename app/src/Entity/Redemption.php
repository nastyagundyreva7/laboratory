<?php
declare(strict_types=1);
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity]
#[ORM\Table(name:'redemptions')]
class Redemption { #[ORM\Id,ORM\GeneratedValue,ORM\Column] private ?int $id=null; #[ORM\ManyToOne] #[ORM\JoinColumn(nullable:false)] private User $student; #[ORM\ManyToOne] #[ORM\JoinColumn(nullable:false)] private Privilege $privilege; #[ORM\Column(length:20)] private string $status='REQUESTED'; #[ORM\Column] private \DateTimeImmutable $createdAt; public function __construct(User $u,Privilege $p){$this->student=$u;$this->privilege=$p;$this->createdAt=new \DateTimeImmutable();} public function getId():?int{return $this->id;} public function getStatus():string{return $this->status;} }
