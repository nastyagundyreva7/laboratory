<?php
declare(strict_types=1);
namespace Rudcoin\Domain;
use InvalidArgumentException;
final readonly class CoinAward {
    public function __construct(public int $coins, public string $reason) { if ($coins <= 0) throw new InvalidArgumentException('Количество RUDCOIN должно быть положительным.'); if (trim($reason)==='') throw new InvalidArgumentException('Укажите основание начисления.'); }
}
