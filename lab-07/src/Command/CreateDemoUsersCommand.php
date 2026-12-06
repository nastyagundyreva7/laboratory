<?php
declare(strict_types=1);
namespace App\Command;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
#[AsCommand(name:'app:create-demo-users',description:'Create sample RUD COIN users for each role')]
final class CreateDemoUsersCommand extends Command {
 public function __construct(private EntityManagerInterface $em,private UserPasswordHasherInterface $hasher){parent::__construct();}
 protected function execute(InputInterface $input,OutputInterface $output):int {
  $samples=[['user@example.test','Пользователь','ROLE_USER'],['sales@example.test','Менеджер продаж','ROLE_SALES'],['manager@example.test','Менеджер','ROLE_MANAGER'],['admin@example.test','Администратор','ROLE_ADMIN']];
  foreach($samples as [$email,$name,$role]) {
   if($this->em->getRepository(User::class)->findOneBy(['email'=>$email]))continue;
   $u=new User($email,$name);$u->setRoles([$role])->setPassword($this->hasher->hashPassword($u,'ChangeMe123!'));
   $this->em->persist($u);
  }
  $this->em->flush();$output->writeln('Demo users created. Change passwords before any shared deployment.');return Command::SUCCESS;
 }
}