<?php
declare(strict_types=1);
namespace App\DataFixtures;
use App\Entity\Event;use App\Entity\Privilege;use App\Entity\User;use Doctrine\Bundle\FixturesBundle\Fixture;use Doctrine\Persistence\ObjectManager;use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
final class AppFixtures extends Fixture {
 public function __construct(private readonly UserPasswordHasherInterface $hasher){}
 public function load(ObjectManager $manager):void {
  $users=[];
  foreach([['student@rudn.ru','Анна Смирнова','ХБИбд-01-25',['ROLE_USER'],'Student123!'],['manager@rudn.ru','Мария Иванова','ВШУ',['ROLE_MANAGER'],'Manager123!'],['admin@rudn.ru','Администратор НСО','ВШУ',['ROLE_ADMIN'],'Admin123!'],['sales@rudn.ru','Специалист кампуса','ВШУ',['ROLE_SALES'],'Sales123!']] as [$email,$name,$group,$roles,$password]){$u=(new User())->setEmail($email)->setFullName($name)->setStudentGroup($group)->setRoles($roles);$u->setPassword($this->hasher->hashPassword($u,$password));$manager->persist($u);$users[]=$u;}
  for($i=5;$i<=20;$i++){$u=(new User())->setEmail(sprintf('student%02d@rudn.ru',$i))->setFullName('Студент RUDN '.$i)->setStudentGroup('ХБИбд-01-25')->setRoles(['ROLE_USER']);$u->setPassword($this->hasher->hashPassword($u,'Student123!'));$manager->persist($u);$users[]=$u;}
  $events=[
   ['Забег Дружбы','Физкультурно-спортивное','Больше 60 участников, 76 регистраций','2026-09-05 11:00',6],
   ['День программиста','Научно-образовательное','','2026-09-15 12:00',7],
   ['Велозаезд','Физкультурно-спортивное','15 участников','2026-09-22 12:00',6],
   ['Забег Дружбы','Физкультурно-спортивное','Больше 70 участников, 102 регистрации','2026-10-09 18:00',6],
   ['Универсиада РУДН-ОН','Физкультурно-спортивное','На 14.10 — 68 регистраций','2026-10-20 12:00',8],
   ['ВШУ: формула твоей карьеры','Научно-образовательное','Профориентационная лекция','2026-10-26 16:00',6],
   ['День рождения кафедры ЦМ','Культурно-творческое','','2026-11-06 12:00',6],
   ['Лекция + квиз','Научно-образовательное','Современные технологии цифровизации бизнеса · 1С','2026-03-17 12:00',8],
   ['Мастер-класс Figma','Профессиональное','Онлайн-сервис Figma · от студентов','2026-03-26 16:30',10],
   ['Студенческий семинар','Научно-образовательное','Интернет будущего · ВШУ, ФИИ','2026-04-04 12:00',12],
   ['Бизнес-тренинг','Профессиональное','Как построить IT-карьеру в России · РУДН','2026-04-10 15:00',10],
   ['Студенческий дуализм','Научно-образовательное','Как влюбиться в учёбу и не проспать жизнь','2026-04-14 12:00',6],
   ['Бизнес на страсти','Профессиональное','Экскурсия: компания вокруг нишевого продукта','2026-04-16 11:30',6],
   ['Маркетинговые коммуникации 2026','Профессиональное','Мастер-класс · Big Boys’ Big Toys','2026-04-23 12:00',10],
   ['Самопрезентация','Профессиональное','Как сделать рассказ о себе запоминающимся и эффективным','2026-04-30 12:00',10],
   ['Деловой этикет и умный офис','Профессиональное','Мастер-класс в головном офисе Сбера','2026-05-04 10:00',10],
   ['Манипуляция и контрманипуляция','Профессиональное','Мастер-класс · Сбер','2026-05-12 12:00',10],
   ['Предзащита проектов','Научно-образовательное','Промбаллы по практике и предварительное представление проектов','2026-05-14 12:00',12],
   ['Вся правда о стартапах','Научно-образовательное','Лекция · РУДН','2026-05-19 12:00',6],
   ['Система навыков 4К','Профессиональное','Мастер-класс · Сбер','2026-05-25 11:00',10],
   ['Цифровизация университета','Университетское / просветительское','Дискуссия · РУДН','2026-06-08 13:30',5],
  ];
  $eventEntities=[];
  foreach($events as [$title,$category,$description,$date,$coins]){$e=(new Event())->setTitle($title)->setCategory($category)->setDescription($description)->setEventDate(new \DateTimeImmutable($date))->setCoinReward($coins);$manager->persist($e);$eventEntities[]=$e;}
  for($i=1;$i<=9;$i++){$e=(new Event())->setTitle('Дополнительное мероприятие RUDN '.$i)->setCategory('Научно-образовательное')->setDescription('Демонстрационное событие для проверки каталога.')->setEventDate(new \DateTimeImmutable('2026-12-'.str_pad((string)$i,2,'0',STR_PAD_LEFT).' 12:00'))->setCoinReward(5+$i);$manager->persist($e);$eventEntities[]=$e;}
  for($i=0;$i<50;$i++){$u=$users[$i%count($users)];$e=$eventEntities[($i*7)%count($eventEntities)];$registration=new \App\Entity\Registration($u,$e);$registration->markAttended();$manager->persist($registration);}
  for($i=0;$i<100;$i++){$u=$users[$i%count($users)];$manager->persist(new \App\Entity\WalletTransaction($u,5+($i%8),'Демонстрационное начисление RUDCOIN #'.($i+1)));}
  foreach([['Сертификат Vibes',100],['Футболка РУДН',200],['Карта участника',70],['Блокнот РУДН',35]] as [$title,$cost]){$p=(new Privilege())->setTitle($title)->setCostCoins($cost);$manager->persist($p);}
  $manager->flush();
 }
}
