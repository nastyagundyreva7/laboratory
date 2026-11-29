<?php
declare(strict_types=1);
namespace App\Service;
final class CoinAwardCalculator { public function calculate(int $base,int $attendancePercent=100,int $bonusPercent=0):int { if($base<0||$attendancePercent<0||$attendancePercent>100||$bonusPercent<0||$bonusPercent>50)throw new \InvalidArgumentException('Некорректные параметры начисления');return (int)round($base*$attendancePercent/100*(100+$bonusPercent)/100,0,PHP_ROUND_HALF_UP); } }
