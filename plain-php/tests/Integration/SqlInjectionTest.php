<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;
use Rudcoin\Database\ConnectionFactory;
use Rudcoin\Repository\PdoStudentRepository;
final class SqlInjectionTest extends TestCase {
 public function testEmailIsTreatedAsValue():void {try{$pdo=ConnectionFactory::pdo();}catch(Throwable $e){self::markTestSkipped('Нужна локальная MySQL из .env');}$repo=new PdoStudentRepository($pdo);self::assertNull($repo->findByEmail("' OR 1=1 -- "));}
}
