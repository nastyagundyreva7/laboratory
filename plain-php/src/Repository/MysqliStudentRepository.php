<?php
declare(strict_types=1);
namespace Rudcoin\Repository;
final readonly class MysqliStudentRepository implements StudentRepositoryInterface {
 public function __construct(private \mysqli $db) {}
 public function findByEmail(string $email): ?array { $q=$this->db->prepare('SELECT id,email,full_name,student_group FROM students WHERE email=?'); $q->bind_param('s',$email); $q->execute(); $row=$q->get_result()->fetch_assoc(); return $row ?: null; }
 public function all(): array { $result=$this->db->query('SELECT id,email,full_name,student_group FROM students ORDER BY full_name'); return $result->fetch_all(MYSQLI_ASSOC); }
 public function withoutRegistrations(): array { $result=$this->db->query('SELECT s.id,s.email,s.full_name FROM students s LEFT JOIN registrations r ON r.student_id=s.id WHERE r.id IS NULL ORDER BY s.full_name'); return $result->fetch_all(MYSQLI_ASSOC); }
 public function topWalletBalances(int $limit=5): array { $limit=max(1,min(100,$limit)); $q=$this->db->prepare('SELECT s.id,s.full_name,COALESCE(SUM(t.amount),0) AS balance FROM students s LEFT JOIN wallet_transactions t ON t.student_id=s.id GROUP BY s.id,s.full_name ORDER BY balance DESC LIMIT ?'); $q->bind_param('i',$limit); $q->execute(); return $q->get_result()->fetch_all(MYSQLI_ASSOC); }
}
