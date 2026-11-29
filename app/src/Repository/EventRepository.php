<?php
declare(strict_types=1);
namespace App\Repository;
use App\Entity\Event;use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;use Doctrine\Persistence\ManagerRegistry;
final class EventRepository extends ServiceEntityRepository { public function __construct(ManagerRegistry $r){parent::__construct($r,Event::class);} public function findActiveEvents(?string $category=null):array{$qb=$this->createQueryBuilder('e')->andWhere('e.active = true')->orderBy('e.eventDate','ASC');if($category!==null&&$category!=='')$qb->andWhere('e.category = :category')->setParameter('category',$category);return $qb->getQuery()->getResult();} }
