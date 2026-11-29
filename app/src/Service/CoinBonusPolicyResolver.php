<?php
declare(strict_types=1);
namespace App\Service;
use App\Entity\Event;
final readonly class CoinBonusPolicyResolver {public function __construct(private iterable $policies){} public function bonusFor(Event $event):int{foreach($this->policies as $policy){if($policy->supports($event))return $policy->bonusPercent($event);}return 0;}}
