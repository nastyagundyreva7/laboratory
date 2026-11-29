<?php
declare(strict_types=1);
namespace App\Service;
use App\Entity\Event;
final class RegularEventBonusPolicy implements CoinBonusPolicyInterface {public function supports(Event $event):bool{return !in_array($event->getCategory(),['Научно-образовательное','Волонтёрство'],true);}public function bonusPercent(Event $event):int{return 0;}}
