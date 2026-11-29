<?php
declare(strict_types=1);
namespace Rudcoin\Domain;
use InvalidArgumentException;
final readonly class Money {
    public function __construct(public int $kopecks) { if ($kopecks < 0) throw new InvalidArgumentException('Сумма не может быть отрицательной.'); }
    public function format(): string { return number_format($this->kopecks/100,2,',',' ').' ₽'; }
}
