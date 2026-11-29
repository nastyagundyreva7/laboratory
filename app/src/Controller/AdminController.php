<?php
declare(strict_types=1);
namespace App\Controller;
use App\Entity\User;use App\Repository\UserRepository;use Doctrine\ORM\EntityManagerInterface;use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;use Symfony\Component\HttpFoundation\Request;use Symfony\Component\HttpFoundation\Response;use Symfony\Component\Routing\Attribute\Route;use Symfony\Component\Security\Http\Attribute\IsGranted;
#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
final class AdminController extends AbstractController {
 #[Route('/users',name:'admin_users',methods:['GET'])] public function users(UserRepository $users):Response{return $this->render('admin/users.html.twig',['users'=>$users->findBy([],['createdAt'=>'DESC'])]);}
 #[Route('/users/{id}/delete',name:'admin_user_delete',requirements:['id'=>'[1-9]\\d*'],methods:['POST'])] public function delete(User $user,Request $request,EntityManagerInterface $em):Response {if(!$this->isCsrfTokenValid('delete_user_'.$user->getId(),$request->request->get('_token')))throw $this->createAccessDeniedException();if($user===$this->getUser())throw $this->createAccessDeniedException('Нельзя удалить собственную учётную запись.');$em->remove($user);$em->flush();$this->addFlash('success','Пользователь удалён.');return $this->redirectToRoute('admin_users');}
}
