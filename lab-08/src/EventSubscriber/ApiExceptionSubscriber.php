<?php
declare(strict_types=1);
namespace App\\EventSubscriber;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpKernel\\Event\\ExceptionEvent;
use Symfony\\Component\\HttpKernel\\Exception\\HttpExceptionInterface;
use Symfony\\Component\\HttpKernel\\KernelEvents;
final class ApiExceptionSubscriber implements EventSubscriberInterface {
 public static function getSubscribedEvents():array{return [KernelEvents::EXCEPTION=>['onException',10]];}
 public function onException(ExceptionEvent $event):void {
  $path=$event->getRequest()->getPathInfo();if(!str_starts_with($path,'/api')||str_starts_with($path,'/api/doc'))return;
  $e=$event->getThrowable();$status=$e instanceof HttpExceptionInterface?$e->getStatusCode():500;
  $title=match($status){400=>'Bad Request',403=>'Forbidden',404=>'Not Found',405=>'Method Not Allowed',409=>'Conflict',422=>'Unprocessable Content',default=>'Internal Server Error'};
  $detail=$status>=500?'Внутренняя ошибка сервера.':$e->getMessage();
  $event->setResponse(new JsonResponse(['type'=>'about:blank','title'=>$title,'status'=>$status,'detail'=>$detail,'errors'=>[]],$status));
 }
}
