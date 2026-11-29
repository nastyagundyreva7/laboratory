<?php
declare(strict_types=1);
namespace App\Controller;
use App\Entity\User;use App\Form\StudentType;use App\Repository\UserRepository;use Doctrine\ORM\EntityManagerInterface;use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;use Symfony\Component\HttpFoundation\Request;use Symfony\Component\HttpFoundation\Response;use Symfony\Component\Routing\Attribute\Route;use Symfony\Component\Security\Http\Attribute\IsGranted;use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
#[Route('/students')]
#[IsGranted('ROLE_MANAGER')]
final class StudentController extends AbstractController {
 #[Route('',name:'student_index',methods:['GET'])] public function index(Request $request,UserRepository $repo):Response {$search=trim((string)$request->query->get('search',''));$sort=$request->query->get('sort','fullName');if(!in_array($sort,['fullName','email'],true))$sort='fullName';$qb=$repo->createQueryBuilder('u')->orderBy('u.'.$sort,'ASC');if($search!=='')$qb->andWhere('u.fullName LIKE :q OR u.email LIKE :q')->setParameter('q','%'.$search.'%');return $this->render('student/index.html.twig',['students'=>$qb->getQuery()->getResult(),'search'=>$search,'sort'=>$sort]);}
 #[Route('/new',name:'student_new',methods:['GET','POST'])] public function new(Request $request,EntityManagerInterface $em,UserPasswordHasherInterface $hasher):Response {$student=(new User())->setRoles(['ROLE_USER']);$form=$this->createForm(StudentType::class,$student);$form->handleRequest($request);if($form->isSubmitted()&&$form->isValid()){$student->setPassword($hasher->hashPassword($student,bin2hex(random_bytes(24))));$em->persist($student);$em->flush();$this->addFlash('success','Студент добавлен. Установите пароль через безопасный сценарий приглашения.');return $this->redirectToRoute('student_index');}return $this->render('student/form.html.twig',['form'=>$form]);}
}
