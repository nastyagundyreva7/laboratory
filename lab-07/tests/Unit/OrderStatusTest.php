<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Enum\OrderStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
final class OrderStatusTest extends TestCase
{
    public static function allowed():iterable
    {
        yield [OrderStatus::NEW,OrderStatus::CONFIRMED];yield [OrderStatus::CONFIRMED,OrderStatus::PAID];yield [OrderStatus::PAID,OrderStatus::SHIPPED];yield [OrderStatus::SHIPPED,OrderStatus::COMPLETED];yield [OrderStatus::NEW,OrderStatus::CANCELLED];yield [OrderStatus::CONFIRMED,OrderStatus::CANCELLED];
    }
    #[DataProvider('allowed')] public function testAllowed(OrderStatus $from,OrderStatus $to):void{self::assertTrue($from->canTransitionTo($to));}
    public static function forbidden():iterable
    {
        yield [OrderStatus::COMPLETED,OrderStatus::NEW];yield [OrderStatus::CANCELLED,OrderStatus::PAID];yield [OrderStatus::NEW,OrderStatus::PAID];yield [OrderStatus::PAID,OrderStatus::CANCELLED];yield [OrderStatus::COMPLETED,OrderStatus::CANCELLED];
    }
    #[DataProvider('forbidden')] public function testForbidden(OrderStatus $from,OrderStatus $to):void{self::assertFalse($from->canTransitionTo($to));}
}
