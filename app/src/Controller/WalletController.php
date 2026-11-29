<?php
declare(strict_types=1);
namespace App\Controller;
use App\Repository\WalletTransactionRepository;use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;use Symfony\Component\HttpFoundation\Response;use Symfony\Component\Routing\Attribute\Route;use Symfony\Component\Security\Http\Attribute\IsGranted;
final class WalletController extends AbstractController { #[Route('/wallet',name:'app_wallet')] #[IsGranted('ROLE_USER')] public function index(WalletTransactionRepository $repo):Response{$u=$this->getUser();return $this->render('wallet/index.html.twig',['balance'=>$repo->balance($u),'transactions'=>$repo->history($u)]);} }
