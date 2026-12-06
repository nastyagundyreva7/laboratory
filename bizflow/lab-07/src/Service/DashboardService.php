<?php
declare(strict_types=1);
namespace App\Service;
use App\Entity\SalesOrder;
use Doctrine\ORM\EntityManagerInterface;
final class DashboardService
{
    public function __construct(private readonly EntityManagerInterface $entityManager){}
    /** @return array{orders:int,completed:int,total_coins:int} */
    public function getSummary():array
    {
        $row=$this->entityManager->createQueryBuilder()->select('COUNT(o.id) AS orders')
            ->addSelect('COALESCE(SUM(CASE WHEN o.status = :completed THEN 1 ELSE 0 END), 0) AS completed')
            ->addSelect('COALESCE(SUM(o.amountCoins), 0) AS totalCoins')->from(SalesOrder::class,'o')
            ->setParameter('completed','completed')->getQuery()->getSingleResult();
        return ['orders'=>(int)$row['orders'],'completed'=>(int)$row['completed'],'total_coins'=>(int)$row['totalCoins']];
    }
}
