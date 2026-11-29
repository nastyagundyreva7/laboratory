<?php
declare(strict_types=1);
namespace App\Controller;
use Symfony\Component\HttpFoundation\Response;use Symfony\Component\Routing\Attribute\Route;
final class EventController { #[Route('/events',name:'event_index',methods:['GET'])] public function index():Response{return new Response('<h1>Мероприятия RUDCOIN</h1>');} }
