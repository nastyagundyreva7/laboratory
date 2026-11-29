<?php
declare(strict_types=1);
namespace App\Controller;
use App\Repository\EventRepository;use App\Repository\WalletTransactionRepository;use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;use Symfony\Component\HttpFoundation\Response;use Symfony\Component\Routing\Attribute\Route;use Symfony\Component\Security\Http\Attribute\IsGranted;
final class DashboardController extends AbstractController { #[Route('/dashboard',name:'app_dashboard')] #[IsGranted('ROLE_USER')] public function index(EventRepository $events,WalletTransactionRepository $wallet):Response{$u=$this->getUser();return $this->render('home/dashboard.html.twig',['events'=>$events->findActiveEvents(),'balance'=>$u?$wallet->balance($u):0]);} }
