<?php
declare(strict_types=1);
namespace App\Entity;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity]
#[ORM\Table(name:'registrations',uniqueConstraints:[new ORM\UniqueConstraint(name:'uniq_student_event',columns:['student_id','event_id'])])]
class Registration {
 #[ORM\Id,ORM\GeneratedValue,ORM\Column] private ?int $id=null;
 #[ORM\ManyToOne(targetEntity:User::class)] #[ORM\JoinColumn(nullable:false,onDelete:'CASCADE')] private User $student;
 #[ORM\ManyToOne(targetEntity:Event::class)] #[ORM\JoinColumn(nullable:false,onDelete:'CASCADE')] private Event $event;
 #[ORM\Column(length:20)] private string $status='REGISTERED';
 #[ORM\Column] private \DateTimeImmutable $registeredAt;
 public function __construct(User $student,Event $event){$this->student=$student;$this->event=$event;$this->registeredAt=new \DateTimeImmutable();}
 public function getId():?int{return $this->id;} public function getStudent():User{return $this->student;} public function getEvent():Event{return $this->event;} public function getStatus():string{return $this->status;} public function markAttended():void{if($this->status!=='REGISTERED')throw new \DomainException('Посещение уже обработано');$this->status='ATTENDED';}
}
