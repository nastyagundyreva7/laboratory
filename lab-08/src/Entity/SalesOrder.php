<?php
declare(strict_types=1);
namespace App\\Entity;
use Doctrine\\ORM\\Mapping as ORM;
use Symfony\\Component\\Serializer\\Annotation\\Groups;
#[ORM\\Entity] #[ORM\\Table(name:'sales_order')]
class SalesOrder {
 public const STATUSES=['new','confirmed','paid','shipped','completed','cancelled'];
 #[ORM\\Id,ORM\\GeneratedValue,ORM\\Column] private ?int $id=null;
 #[ORM\\ManyToOne(targetEntity:User::class)] #[ORM\\JoinColumn(name:'owner_id',nullable:false,onDelete:'RESTRICT')] private User $owner;
 #[Groups(['api:order'])] #[ORM\\Column(length:24)] private string $status;
 #[Groups(['api:order'])] #[ORM\\Column(type:'integer')] private int $amountCoins;
 #[Groups(['api:order'])] #[ORM\\Column(length:32,unique:true,nullable:true)] private ?string $orderNumber=null;
 #[Groups(['api:order'])] #[ORM\\Column(type:'datetime_immutable')] private \\DateTimeImmutable $createdAt;
 public function __construct(User $owner,int $amountCoins,string $status='new'){if($amountCoins<0||!in_array($status,self::STATUSES,true))throw new \\InvalidArgumentException('Invalid order');$this->owner=$owner;$this->amountCoins=$amountCoins;$this->status=$status;$this->createdAt=new \\DateTimeImmutable();}
 #[Groups(['api:order'])] public function getId():?int{return $this->id;} #[Groups(['api:order'])] public function getOwnerId():?int{return $this->owner->getId();}
 public function getOwner():User{return $this->owner;} public function getStatus():string{return $this->status;}
 public function setStatus(string $s):self{if(!in_array($s,self::STATUSES,true))throw new \\InvalidArgumentException('Unknown status');$this->status=$s;return $this;}
 public function getAmountCoins():int{return $this->amountCoins;} public function getOrderNumber():?string{return $this->orderNumber;}
 public function setOrderNumber(string $n):self{if($n===''||strlen($n)>32)throw new \\InvalidArgumentException('Invalid order number');$this->orderNumber=$n;return $this;}
 public function getCreatedAt():\\DateTimeImmutable{return $this->createdAt;}
}