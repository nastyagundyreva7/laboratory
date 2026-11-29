<?php
declare(strict_types=1);
namespace App\Service;
use App\Entity\Event;
interface CoinBonusPolicyInterface { public function supports(Event $event):bool; public function bonusPercent(Event $event):int; }
