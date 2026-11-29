<?php
declare(strict_types=1);
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
#[ORM\Entity(repositoryClass: \App\Repository\EventRepository::class)]
#[ORM\Table(name:'events')]
class Event {
 #[ORM\Id,ORM\GeneratedValue,ORM\Column] private ?int $id=null;
 #[ORM\Column(length:190)] #[Assert\NotBlank] private string $title='';
 #[ORM\Column(type:'text',nullable:true)] private ?string $description=null;
 #[ORM\Column(length:60)] private string $category='Наука';
 #[ORM\Column] private \DateTimeImmutable $eventDate;
 #[ORM\Column] private int $coinReward=0;
 #[ORM\Column(nullable:true)] private ?int $capacity=null;
 #[ORM\Column] private bool $active=true;
 public function __construct(){ $this->eventDate=new \DateTimeImmutable(); }
 public function getId():?int{return $this->id;} public function getTitle():string{return $this->title;} public function setTitle(string $v):self{$this->title=$v;return $this;} public function getDescription():?string{return $this->description;} public function setDescription(?string $v):self{$this->description=$v;return $this;} public function getCategory():string{return $this->category;} public function setCategory(string $v):self{$this->category=$v;return $this;} public function getEventDate():\DateTimeImmutable{return $this->eventDate;} public function setEventDate(\DateTimeImmutable $v):self{$this->eventDate=$v;return $this;} public function getCoinReward():int{return $this->coinReward;} public function setCoinReward(int $v):self{$this->coinReward=max(0,$v);return $this;} public function isActive():bool{return $this->active;} public function setActive(bool $v):self{$this->active=$v;return $this;}
}
