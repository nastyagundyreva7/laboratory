<?php
declare(strict_types=1);
namespace App\\Entity;
use Doctrine\\ORM\\Mapping as ORM;
use Symfony\\Component\\Serializer\\Annotation\\Groups;
#[ORM\\Entity] #[ORM\\Table(name:'product')]
class Product {
 #[ORM\\Id,ORM\\GeneratedValue,ORM\\Column] private ?int $id=null;
 #[Groups(['api:product'])] #[ORM\\Column(length:140)] private string $name;
 #[Groups(['api:product'])] #[ORM\\Column(type:'text',nullable:true)] private ?string $description=null;
 #[Groups(['api:product'])] #[ORM\\Column(type:'integer')] private int $priceCoins;
 #[Groups(['api:product'])] #[ORM\\Column(options:['default'=>true])] private bool $active=true;
 #[Groups(['api:product'])] #[ORM\\Column(type:'datetime_immutable')] private \\DateTimeImmutable $createdAt;
 public function __construct(string $name,int $priceCoins,?string $description=null){if(trim($name)===''||mb_strlen($name)>140||$priceCoins<0)throw new \\InvalidArgumentException('Invalid product');$this->name=trim($name);$this->priceCoins=$priceCoins;$this->description=$description;$this->createdAt=new \\DateTimeImmutable();}
 #[Groups(['api:product'])] public function getId():?int{return $this->id;}
 public function getName():string{return $this->name;}
}