<?php
declare(strict_types=1);
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity]
#[ORM\Table(name:'sales_order')]
class SalesOrder {
 public const STATUSES=['new','paid','processing','completed','cancelled'];
 #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id=null;
 #[ORM\ManyToOne(targetEntity:User::class)]
 #[ORM\JoinColumn(name:'owner_id',nullable:false,onDelete:'RESTRICT')] private User $owner;
 #[ORM\Column(length:24)] private string $status;
 #[ORM\Column(type:'integer')] private int $amountCoins;
 #[ORM\Column(type:'datetime_immutable')] private \DateTimeImmutable $createdAt;
 public function __construct(User $owner,int $amountCoins,string $status='new'){if($amountCoins<0||!in_array($status,self::STATUSES,true))throw new \InvalidArgumentException('Invalid order');$this->owner=$owner;$this->amountCoins=$amountCoins;$this->status=$status;$this->createdAt=new \DateTimeImmutable();}
 public function getId():?int{return $this->id;}
 public function getOwner():User{return $this->owner;}
 public function getStatus():string{return $this->status;}
 public function setStatus(string $v):self{if(!in_array($v,self::STATUSES,true))throw new \InvalidArgumentException('Invalid status');$this->status=$v;return $this;}
 public function getAmountCoins():int{return $this->amountCoins;}
 public function getCreatedAt():\DateTimeImmutable{return $this->createdAt;}
}