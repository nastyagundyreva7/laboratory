<?php
declare(strict_types=1);
namespace App\Tests\Functional;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class ApiNotFoundTest extends WebTestCase {
 #[DataProvider('unknownApiPaths')]
 public function testUnknownApiPathReturns404(string $path):void {$client=static::createClient();$client->request('GET',$path);self::assertResponseStatusCodeSame(404);}
 public static function unknownApiPaths():iterable {for($i=1;$i<=20;$i++)yield 'unknown endpoint '.$i=>['/api/not-a-route-'.$i];}
}
