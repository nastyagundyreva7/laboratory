<?php
declare(strict_types=1);
namespace App\Controller;
use App\Entity\User;use Doctrine\ORM\EntityManagerInterface;use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;use Symfony\Component\HttpFoundation\Request;use Symfony\Component\HttpFoundation\Response;use Symfony\Component\Routing\Attribute\Route;use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
final class RegistrationController extends AbstractController {
 #[Route('/register',name:'app_register',methods:['GET','POST'])]
 public function register(Request $request,UserPasswordHasherInterface $hasher,EntityManagerInterface $em):Response {
  if($this->getUser())return $this->redirectToRoute('app_dashboard');
  $errors=[];
  if($request->isMethod('POST')){
   if(!$this->isCsrfTokenValid('register_student',$request->request->get('_token')))throw $this->createAccessDeniedException();
   $email=mb_strtolower(trim((string)$request->request->get('email')));$name=trim((string)$request->request->get('fullName'));$group=trim((string)$request->request->get('studentGroup'));$password=(string)$request->request->get('password');
   if(!filter_var($email,FILTER_VALIDATE_EMAIL)||!str_ends_with($email,'@rudn.ru'))$errors[]='Используйте корректный университетский email @rudn.ru.';
   if($name===''||mb_strlen($name)>190)$errors[]='Укажите ФИО (до 190 символов).';
   if(mb_strlen($password)<8)$errors[]='Пароль должен содержать не менее 8 символов.';
   if($em->getRepository(User::class)->findOneBy(['email'=>$email]))$errors[]='Пользователь с таким email уже зарегистрирован.';
   if(!$errors){$user=(new User())->setEmail($email)->setFullName($name)->setStudentGroup($group)->setRoles(['ROLE_USER']);$user->setPassword($hasher->hashPassword($user,$password));$em->persist($user);$em->flush();$this->addFlash('success','Аккаунт создан. Теперь войди в RUDCOIN.');return $this->redirectToRoute('app_login');}
  }
  return $this->render('security/register.html.twig',['errors'=>$errors]);
 }
}
