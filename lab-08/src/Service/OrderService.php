<?php
declare(strict_types=1);
namespace App\Service;
use App\Entity\SalesOrder;
use App\Enum\OrderStatus;
use Doctrine\ORM\EntityManagerInterface;
final class OrderService
{
    public function __construct(private readonly EntityManagerInterface $entityManager,private readonly OrderNumberGenerator $numberGenerator){}
    /** @return list<SalesOrder> */
    public function findAll():array{return $this->entityManager->getRepository(SalesOrder::class)->findBy([],['createdAt'=>'DESC']);}
    public function changeStatus(SalesOrder $order,OrderStatus $next):void
    {
        $current=OrderStatus::tryFrom($order->getStatus());
        if($current===null||!$current->canTransitionTo($next))throw new \DomainException(sprintf('Transition from %s to %s is not allowed',$order->getStatus(),$next->value));
        $order->setStatus($next->value);$this->entityManager->flush();
    }
    public function assignOrderNumber(SalesOrder $order):string
    {
        if($order->getOrderNumber()!==null)return $order->getOrderNumber();
        $number=$this->numberGenerator->generate($order->getCreatedAt());$order->setOrderNumber($number);$this->entityManager->flush();return $number;
    }
    public function nextOrderNumber():string{return $this->numberGenerator->generate();}
    public function delete(SalesOrder $order):void{$this->entityManager->remove($order);$this->entityManager->flush();}
}
