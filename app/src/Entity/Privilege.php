<?php
declare(strict_types=1);
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity]
#[ORM\Table(name:'privileges')]
class Privilege { #[ORM\Id,ORM\GeneratedValue,ORM\Column] private ?int $id=null; #[ORM\Column(length:190)] private string $title=''; #[ORM\Column(type:'text',nullable:true)] private ?string $description=null; #[ORM\Column] private int $costCoins=0; #[ORM\Column] private bool $active=true; public function getId():?int{return $this->id;} public function getTitle():string{return $this->title;} public function setTitle(string $v):self{$this->title=$v;return $this;} public function getDescription():?string{return $this->description;} public function setDescription(?string $v):self{$this->description=$v;return $this;} public function getCostCoins():int{return $this->costCoins;} public function setCostCoins(int $v):self{$this->costCoins=max(1,$v);return $this;} public function isActive():bool{return $this->active;} }
