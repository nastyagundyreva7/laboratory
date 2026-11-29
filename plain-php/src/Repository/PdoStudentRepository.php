<?php
declare(strict_types=1);
namespace Rudcoin\Repository;
use PDO;
final readonly class PdoStudentRepository implements StudentRepositoryInterface {
 public function __construct(private PDO $pdo) {}
 public function findByEmail(string $email): ?array { $q=$this->pdo->prepare('SELECT id,email,full_name,student_group FROM students WHERE email=:email'); $q->execute(['email'=>$email]); return $q->fetch() ?: null; }
 public function all(): array { return $this->pdo->query('SELECT id,email,full_name,student_group FROM students ORDER BY full_name')->fetchAll(); }
 public function withoutRegistrations(): array { return $this->pdo->query('SELECT s.id,s.email,s.full_name FROM students s LEFT JOIN registrations r ON r.student_id=s.id WHERE r.id IS NULL ORDER BY s.full_name')->fetchAll(); }
 public function topWalletBalances(int $limit=5): array { $limit=max(1,min(100,$limit)); $q=$this->pdo->prepare('SELECT s.id,s.full_name,COALESCE(SUM(t.amount),0) AS balance FROM students s LEFT JOIN wallet_transactions t ON t.student_id=s.id GROUP BY s.id,s.full_name ORDER BY balance DESC LIMIT :limit'); $q->bindValue('limit',$limit,\PDO::PARAM_INT); $q->execute(); return $q->fetchAll(); }
}
