<?php
declare(strict_types=1);
namespace App\Security;
use App\Entity\User;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\User\UserChecker as BaseUserChecker;
use Symfony\Component\Security\Core\User\UserInterface;
final class UserChecker extends BaseUserChecker {
 public function checkPreAuth(UserInterface $user):void {
  parent::checkPreAuth($user);
  if($user instanceof User && !$user->isActive()) throw new CustomUserMessageAccountStatusException('Учётная запись отключена.');
 }
}