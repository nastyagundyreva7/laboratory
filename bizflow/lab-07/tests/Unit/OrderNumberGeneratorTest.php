<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Service\OrderNumberGenerator;
use PHPUnit\Framework\TestCase;
final class OrderNumberGeneratorTest extends TestCase
{
    public function testCreatesDatePrefixedNumber():void
    {
        $g=new OrderNumberGenerator();$date=new \DateTimeImmutable('2026-12-06');
        self::assertMatchesRegularExpression('/^BF-20261206-[A-F0-9]{6}$/',$g->generate($date));
        self::assertNotSame($g->generate($date),$g->generate($date));
    }
}
