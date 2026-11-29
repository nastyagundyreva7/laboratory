<?php
declare(strict_types=1);
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity]
#[ORM\Table(name:'media')]
class Media { #[ORM\Id,ORM\GeneratedValue,ORM\Column] private ?int $id=null; #[ORM\Column(length:80,unique:true)] private string $storageKey; #[ORM\Column(length:255)] private string $originalName; #[ORM\Column(length:100)] private string $mimeType; #[ORM\Column] private int $size; #[ORM\Column(length:64)] private string $checksum; #[ORM\Column(nullable:true)] private ?int $width; #[ORM\Column(nullable:true)] private ?int $height; #[ORM\Column] private \DateTimeImmutable $createdAt; #[ORM\ManyToOne] private ?User $uploadedBy=null; #[ORM\ManyToOne(targetEntity:Privilege::class)] #[ORM\JoinColumn(nullable:true,onDelete:'SET NULL')] private ?Privilege $privilege=null; public function __construct(string $key,string $name,string $mime,int $size,string $checksum,?int $width,?int $height){$this->storageKey=$key;$this->originalName=$name;$this->mimeType=$mime;$this->size=$size;$this->checksum=$checksum;$this->width=$width;$this->height=$height;$this->createdAt=new \DateTimeImmutable();} public function getId():?int{return $this->id;} public function getStorageKey():string{return $this->storageKey;} public function getMimeType():string{return $this->mimeType;} public function setPrivilege(?Privilege $p):self{$this->privilege=$p;return $this;} }
