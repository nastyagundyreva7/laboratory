<?php
namespace App\Controller;
use App\Entity\SalesOrder;
use App\Security\SalesOrderVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
final class SalesOrderController extends AbstractController {
 #[Route('/orders',name:'app_orders',methods:['GET'])]
 public function index(EntityManagerInterface $em):Response{return $this->render('orders/index.html.twig',['orders'=>$em->getRepository(SalesOrder::class)->findBy([],['createdAt'=>'DESC'])]);}
 #[Route('/orders/{id}/delete',name:'app_order_delete',methods:['POST'])]
 public function delete(SalesOrder $order,Request $r,EntityManagerInterface $em):Response{$this->denyAccessUnlessGranted(SalesOrderVoter::DELETE,$order);if(!$this->isCsrfTokenValid('delete-order-'.$order->getId(),(string)$r->request->get('_token')))throw $this->createAccessDeniedException('Invalid CSRF token');$em->remove($order);$em->flush();return $this->redirectToRoute('app_orders');}
}