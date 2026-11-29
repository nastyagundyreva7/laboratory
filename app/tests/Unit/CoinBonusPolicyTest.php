<?php
declare(strict_types=1);
namespace App\Tests\Unit;
use App\Entity\Event;use App\Service\RegularEventBonusPolicy;use App\Service\ResearchEventBonusPolicy;use App\Service\VolunteerEventBonusPolicy;use PHPUnit\Framework\TestCase;
final class CoinBonusPolicyTest extends TestCase {
 public function testResearchEventsReceiveTenPercent():void{$e=(new Event())->setCategory('Научно-образовательное');self::assertTrue((new ResearchEventBonusPolicy())->supports($e));self::assertSame(10,(new ResearchEventBonusPolicy())->bonusPercent($e));}
 public function testVolunteerEventsReceiveFifteenPercent():void{$e=(new Event())->setCategory('Волонтёрство');self::assertTrue((new VolunteerEventBonusPolicy())->supports($e));self::assertSame(15,(new VolunteerEventBonusPolicy())->bonusPercent($e));}
 public function testProfessionalEventsUseRegularPolicy():void{$e=(new Event())->setCategory('Профессиональное');self::assertTrue((new RegularEventBonusPolicy())->supports($e));self::assertSame(0,(new RegularEventBonusPolicy())->bonusPercent($e));}
}
