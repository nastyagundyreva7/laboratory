<?php
declare(strict_types=1);
namespace App\Tests\Functional;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
final class AuthorizationTest extends WebTestCase {
 public function testGuestCannotOpenProfile():void{$c=static::createClient();$c->request('GET','/profile');self::assertResponseRedirects('/login');}
 public function testUserCanOpenProfileButCannotOpenAdminArea():void{$c=static::createClient();$u=new User('user@example.test','Test User');$u->setRoles(['ROLE_USER']);$c->loginUser($u);$c->request('GET','/profile');self::assertResponseIsSuccessful();$c->request('GET','/admin');self::assertResponseStatusCodeSame(403);}
 public function testSalesAndManagerCannotOpenAdminArea():void{foreach(['ROLE_SALES','ROLE_MANAGER'] as $role){$c=static::createClient();$u=new User(strtolower($role).'@example.test',$role);$u->setRoles([$role]);$c->loginUser($u);$c->request('GET','/admin');self::assertResponseStatusCodeSame(403);}}
 public function testAdminCanOpenAdminArea():void{$c=static::createClient();$u=new User('admin@example.test','Admin');$u->setRoles(['ROLE_ADMIN']);$c->loginUser($u);$c->request('GET','/admin');self::assertResponseIsSuccessful();}
}