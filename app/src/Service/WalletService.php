<?php
declare(strict_types=1);
namespace App\Service;
use App\Entity\User;use App\Entity\WalletTransaction;use App\Repository\WalletTransactionRepository;use Doctrine\ORM\EntityManagerInterface;
final readonly class WalletService { public function __construct(private EntityManagerInterface $em,private WalletTransactionRepository $transactions){} public function balance(User $u):int{return $this->transactions->balance($u);} public function award(User $u,int $coins,string $reason):void {if($coins<=0)throw new \InvalidArgumentException('Начисление должно быть положительным');$this->em->persist(new WalletTransaction($u,$coins,$reason));$this->em->flush();} public function spend(User $u,int $coins,string $reason):void {if($coins<=0||$this->balance($u)<$coins)throw new \DomainException('Недостаточно RUDCOIN');$this->em->persist(new WalletTransaction($u,-$coins,$reason));$this->em->flush();} }
