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
 public function index(EntityManagerInterface $em):Response{$visible=array_filter($em->getRepository(SalesOrder::class)->findBy([],['createdAt'=>'DESC']),fn(SalesOrder $o)=>$this->isGranted(SalesOrderVoter::VIEW,$o));return $this->render('orders/index.html.twig',['orders'=>$visible]);}
 #[Route('/orders/{id}/status',name:'app_order_status',methods:['POST'])]
 public function changeStatus(SalesOrder $order,Request $r,EntityManagerInterface $em):Response{$this->denyAccessUnlessGranted(SalesOrderVoter::CHANGE_STATUS,$order);if(!$this->isCsrfTokenValid('status-order-'.$order->getId(),(string)$r->request->get('_token')))throw $this->createAccessDeniedException('Invalid CSRF token');$order->setStatus((string)$r->request->get('status'));$em->flush();return $this->redirectToRoute('app_orders');}
 #[Route('/orders/{id}/delete',name:'app_order_delete',methods:['POST'])]
 public function delete(SalesOrder $order,Request $r,EntityManagerInterface $em):Response{$this->denyAccessUnlessGranted(SalesOrderVoter::DELETE,$order);if(!$this->isCsrfTokenValid('delete-order-'.$order->getId(),(string)$r->request->get('_token')))throw $this->createAccessDeniedException('Invalid CSRF token');$em->remove($order);$em->flush();return $this->redirectToRoute('app_orders');}
}