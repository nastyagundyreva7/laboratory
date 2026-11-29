<?php
declare(strict_types=1);
namespace App\Controller;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
final class RegistrationController extends AbstractController {
 #[Route('/register',name:'app_register',methods:['GET','POST'])]
 public function register(Request $r,EntityManagerInterface $em,UserPasswordHasherInterface $hasher):Response {
  if($r->isMethod('POST')) {
   if(!$this->isCsrfTokenValid('register',(string)$r->request->get('_token')))throw $this->createAccessDeniedException('Invalid CSRF token');
   $email=mb_strtolower(trim((string)$r->request->get('email')));$name=trim((string)$r->request->get('fullName'));$plain=(string)$r->request->get('password');
   if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$name===''||mb_strlen($plain)<10){$this->addFlash('error','Проверьте email, имя и пароль от 10 символов.');}
   elseif($em->getRepository(User::class)->findOneBy(['email'=>$email])){$this->addFlash('error','Email уже зарегистрирован.');}
   else{$u=new User($email,$name);$u->setRoles(['ROLE_USER'])->setPassword($hasher->hashPassword($u,$plain));$em->persist($u);$em->flush();$this->addFlash('success','Аккаунт создан. Войдите.');return $this->redirectToRoute('app_login');}
  }
  return $this->render('security/register.html.twig');
 }
}