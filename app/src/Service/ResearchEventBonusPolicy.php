<?php
declare(strict_types=1);
namespace App\Service;
use App\Entity\Event;
final class ResearchEventBonusPolicy implements CoinBonusPolicyInterface {public function supports(Event $event):bool{return $event->getCategory()==='Научно-образовательное';}public function bonusPercent(Event $event):int{return 10;}}
