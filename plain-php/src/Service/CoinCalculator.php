<?php
declare(strict_types=1);
namespace Rudcoin\Service;
use InvalidArgumentException;
final class CoinCalculator {
    public function calculate(int $attendanceMinutes, int $baseRate=1, int $bonusPercent=0): int {
        if ($attendanceMinutes <= 0 || $baseRate <= 0) throw new InvalidArgumentException('Продолжительность и ставка должны быть положительными.');
        if ($bonusPercent < 0 || $bonusPercent > 50) throw new InvalidArgumentException('Бонус должен быть от 0 до 50%.');
        return (int) round($attendanceMinutes * $baseRate * (100+$bonusPercent) / 100, 0, PHP_ROUND_HALF_UP);
    }
}
