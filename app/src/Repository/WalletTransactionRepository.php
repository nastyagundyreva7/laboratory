<?php
declare(strict_types=1);
namespace App\Repository;
use App\Entity\WalletTransaction;use App\Entity\User;use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;use Doctrine\Persistence\ManagerRegistry;
final class WalletTransactionRepository extends ServiceEntityRepository { public function __construct(ManagerRegistry $r){parent::__construct($r,WalletTransaction::class);} public function balance(User $u):int{return (int)$this->createQueryBuilder('t')->select('COALESCE(SUM(t.amount),0)')->andWhere('t.student = :u')->setParameter('u',$u)->getQuery()->getSingleScalarResult();} public function history(User $u):array{return $this->findBy(['student'=>$u],['createdAt'=>'DESC']);} }
