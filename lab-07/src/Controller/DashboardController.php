<?php
declare(strict_types=1);
namespace App\Controller;
use App\Service\DashboardService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
final class DashboardController extends AbstractController
{
    #[Route('/dashboard',name:'app_dashboard',methods:['GET'])]
    public function index(DashboardService $dashboard):Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        return $this->render('dashboard/index.html.twig',['summary'=>$dashboard->getSummary()]);
    }
}
