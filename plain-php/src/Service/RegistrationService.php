<?php
declare(strict_types=1);
namespace Rudcoin\Service;
use PDO;
final readonly class RegistrationService {
 public function __construct(private PDO $pdo){}
 public function registerAndAward(int $studentId,int $eventId,int $coins):int {
  if($studentId<1||$eventId<1||$coins<0)throw new \InvalidArgumentException('Некорректные данные регистрации');
  $this->pdo->beginTransaction();
  try{$q=$this->pdo->prepare("INSERT INTO registrations(student_id,event_id,status) VALUES(:student,:event,'ATTENDED')");$q->execute(['student'=>$studentId,'event'=>$eventId]);$registrationId=(int)$this->pdo->lastInsertId();if($coins>0){$tx=$this->pdo->prepare('INSERT INTO wallet_transactions(student_id,registration_id,amount,reason) VALUES(:student,:registration,:amount,:reason)');$tx->execute(['student'=>$studentId,'registration'=>$registrationId,'amount'=>$coins,'reason'=>'Подтверждение участия']);}$this->pdo->commit();return $registrationId;}catch(\Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
 }
}
