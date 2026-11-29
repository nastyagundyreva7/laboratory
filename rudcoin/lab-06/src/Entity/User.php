<?php
declare(strict_types=1);
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
#[ORM\Entity]
#[ORM\Table(name: 'app_user', uniqueConstraints: [new ORM\UniqueConstraint(name: 'uniq_user_email', columns: ['email'])])]
class User implements UserInterface, PasswordAuthenticatedUserInterface {
 #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id=null;
 #[ORM\Column(length:180, unique:true)] private string $email;
 #[ORM\Column] private string $password;
 #[ORM\Column(type:'json')] private array $roles=['ROLE_USER'];
 #[ORM\Column(length:120)] private string $fullName;
 #[ORM\Column(options:['default'=>true])] private bool $active=true;
 #[ORM\Column(type:'datetime_immutable')] private \DateTimeImmutable $createdAt;
 public function __construct(string $email,string $fullName){$this->email=mb_strtolower(trim($email));$this->fullName=trim($fullName);$this->createdAt=new \DateTimeImmutable();}
 public function getId():?int{return $this->id;}
 public function getEmail():string{return $this->email;}
 public function getUserIdentifier():string{return $this->email;}
 public function getPassword():string{return $this->password;}
 public function setPassword(string $v):self{$this->password=$v;return $this;}
 public function getRoles():array{$r=$this->roles;$r[]='ROLE_USER';return array_values(array_unique($r));}
 public function setRoles(array $r):self{$allowed=['ROLE_USER','ROLE_SALES','ROLE_MANAGER','ROLE_ADMIN'];foreach($r as $v)if(!in_array($v,$allowed,true))throw new \InvalidArgumentException('Unknown role');$this->roles=array_values(array_unique($r));return $this;}
 public function getFullName():string{return $this->fullName;}
 public function isActive():bool{return $this->active;}
 public function setActive(bool $v):self{$this->active=$v;return $this;}
 public function getCreatedAt():\DateTimeImmutable{return $this->createdAt;}
 public function eraseCredentials():void{}
}