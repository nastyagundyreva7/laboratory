<?php
declare(strict_types=1);
namespace App\Service;
final class OrderNumberGenerator
{
    public function generate(?\DateTimeImmutable $at=null):string
    {
        return sprintf('BF-%s-%s',($at??new \DateTimeImmutable())->format('Ymd'),strtoupper(bin2hex(random_bytes(3))));
    }
}
