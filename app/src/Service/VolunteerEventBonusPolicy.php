<?php
declare(strict_types=1);
namespace App\Service;
use App\Entity\Event;
final class VolunteerEventBonusPolicy implements CoinBonusPolicyInterface {public function supports(Event $event):bool{return $event->getCategory()==='Волонтёрство';}public function bonusPercent(Event $event):int{return 15;}}
