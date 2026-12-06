<?php
declare(strict_types=1);

namespace App\Controller;

use App\Entity\SalesOrder;
use App\Enum\OrderStatus;
use App\Security\SalesOrderVoter;
use App\Service\OrderService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class SalesOrderController extends AbstractController
{
    #[Route('/orders', name: 'app_orders', methods: ['GET'])]
    public function index(OrderService $orders): Response
    {
        $visible = array_filter(
            $orders->findAll(),
            fn (SalesOrder $order): bool => $this->isGranted(SalesOrderVoter::VIEW, $order)
        );

        return $this->render('orders/index.html.twig', ['orders' => $visible]);
    }

    #[Route('/orders/{id}/status', name: 'app_order_status', methods: ['POST'])]
    public function changeStatus(SalesOrder $order, Request $request, OrderService $orders): Response
    {
        $this->denyAccessUnlessGranted(SalesOrderVoter::CHANGE_STATUS, $order);
        if (!$this->isCsrfTokenValid('status-order-'.$order->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $status = OrderStatus::tryFrom((string) $request->request->get('status'));
        if ($status === null) {
            throw new BadRequestHttpException('Unknown order status');
        }

        try {
            $orders->changeStatus($order, $status);
        } catch (\DomainException $exception) {
            throw new ConflictHttpException($exception->getMessage(), $exception);
        }

        $this->addFlash('success', 'Статус заказа обновлен.');
        return $this->redirectToRoute('app_orders');
    }

    #[Route('/orders/{id}/delete', name: 'app_order_delete', methods: ['POST'])]
    public function delete(SalesOrder $order, Request $request, OrderService $orders): Response
    {
        $this->denyAccessUnlessGranted(SalesOrderVoter::DELETE, $order);
        if (!$this->isCsrfTokenValid('delete-order-'.$order->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $orders->delete($order);
        $this->addFlash('success', 'Заказ удален.');
        return $this->redirectToRoute('app_orders');
    }
}
