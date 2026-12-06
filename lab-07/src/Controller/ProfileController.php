<?php
namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
final class ProfileController extends AbstractController {
 #[Route('/profile',name:'app_profile',methods:['GET','POST'])]
 public function index(Request $r):Response{$s=$r->getSession();if($r->isMethod('POST')){$p=(string)$r->request->get('period','month');$f=(string)$r->request->get('order_filter','all');$s->set('dashboard_period',in_array($p,['week','month','year'],true)?$p:'month');$s->set('order_filter',in_array($f,['all','new','paid','processing','completed','cancelled'],true)?$f:'all');return $this->redirectToRoute('app_profile');}return $this->render('profile/index.html.twig',['user'=>$this->getUser(),'period'=>$s->get('dashboard_period','month'),'order_filter'=>$s->get('order_filter','all')]);}
}