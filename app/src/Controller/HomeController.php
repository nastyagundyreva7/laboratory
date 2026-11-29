<?php
declare(strict_types=1);
namespace App\Controller;
use App\Repository\EventRepository;use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;use Symfony\Component\HttpFoundation\Response;use Symfony\Component\HttpFoundation\Request;use Symfony\Component\Routing\Attribute\Route;
final class HomeController extends AbstractController { #[Route('/',name:'app_home',methods:['GET'])] public function index(Request $request,EventRepository $events):Response{$category=trim((string)$request->query->get('category',''));return $this->render('home/index.html.twig',['events'=>$events->findActiveEvents($category?:null),'selectedCategory'=>$category]);} #[Route('/health',name:'app_health',methods:['GET'])] public function health():Response{return $this->json(['status'=>'ok','service'=>'RUDCOIN']);} }
