<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Entity\SalesOrder;
use App\Entity\User;
use App\Enum\OrderStatus;
use App\Service\OrderNumberGenerator;
use App\Service\OrderService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
final class OrderServiceTest extends TestCase
{
    public function testPersistsAllowedStatusChange():void
    {
        $order=new SalesOrder(new User('owner@example.com','Owner'),1200,'new');
        $em=$this->createMock(EntityManagerInterface::class);$em->expects(self::once())->method('flush');
        (new OrderService($em,new OrderNumberGenerator()))->changeStatus($order,OrderStatus::CONFIRMED);
        self::assertSame('confirmed',$order->getStatus());
    }
    public function testDoesNotPersistForbiddenStatusChange():void
    {
        $order=new SalesOrder(new User('owner@example.com','Owner'),1200,'completed');
        $em=$this->createMock(EntityManagerInterface::class);$em->expects(self::never())->method('flush');
        $this->expectException(\DomainException::class);
        (new OrderService($em,new OrderNumberGenerator()))->changeStatus($order,OrderStatus::NEW);
    }
}
