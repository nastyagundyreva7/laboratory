<?php
declare(strict_types=1);
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;
#[ORM\Entity(repositoryClass: \App\Repository\UserRepository::class)]
#[ORM\Table(name:'users')]
class User implements UserInterface, PasswordAuthenticatedUserInterface {
 #[ORM\Id,ORM\GeneratedValue,ORM\Column] private ?int $id=null;
 #[ORM\Column(length:190,unique:true)] #[Assert\NotBlank] #[Assert\Email] #[Assert\Regex(pattern:'/^[^@]+@rudn\\.ru$/i', message:'Используйте университетский адрес @rudn.ru.')] private string $email='';
 #[ORM\Column] private string $password='';
 #[ORM\Column(type:'json')] private array $roles=['ROLE_USER'];
 #[ORM\Column(length:190)] #[Assert\NotBlank] private string $fullName='';
 #[ORM\Column(length:60,nullable:true)] private ?string $studentGroup=null;
 #[ORM\Column] private bool $active=true;
 #[ORM\Column] private \DateTimeImmutable $createdAt;
 public function __construct(){ $this->createdAt=new \DateTimeImmutable(); }
 public function getId():?int{return $this->id;} public function getUserIdentifier():string{return $this->email;} public function getEmail():string{return $this->email;} public function setEmail(string $v):self{$this->email=mb_strtolower(trim($v));return $this;} public function getPassword():?string{return $this->password;} public function setPassword(string $v):self{$this->password=$v;return $this;} public function getRoles():array{$r=$this->roles;$r[]='ROLE_USER';return array_unique($r);} public function setRoles(array $r):self{$this->roles=$r;return $this;} public function eraseCredentials():void{} public function getFullName():string{return $this->fullName;} public function setFullName(string $v):self{$this->fullName=$v;return $this;} public function getStudentGroup():?string{return $this->studentGroup;} public function setStudentGroup(?string $v):self{$this->studentGroup=$v;return $this;} public function isActive():bool{return $this->active;} public function setActive(bool $v):self{$this->active=$v;return $this;} public function getCreatedAt():\DateTimeImmutable{return $this->createdAt;}
}
