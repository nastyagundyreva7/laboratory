<?php
declare(strict_types=1);
namespace App\Security;
use App\Entity\Registration;use App\Entity\User;use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;use Symfony\Component\Security\Core\Authorization\Voter\Voter;use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
final class RegistrationVoter extends Voter {
 public function __construct(private readonly AuthorizationCheckerInterface $authorizationChecker){}
 public const VIEW='REGISTRATION_VIEW';public const CONFIRM='REGISTRATION_CONFIRM';public const CANCEL='REGISTRATION_CANCEL';
 protected function supports(string $attribute,mixed $subject):bool{return $subject instanceof Registration&&in_array($attribute,[self::VIEW,self::CONFIRM,self::CANCEL],true);}
 protected function voteOnAttribute(string $attribute,mixed $subject,TokenInterface $token):bool {$user=$token->getUser();if(!$user instanceof User)return false;/** @var Registration $subject */return match($attribute){self::VIEW=>$subject->getStudent()->getId()===$user->getId()||$this->authorizationChecker->isGranted('ROLE_MANAGER'),self::CONFIRM=>$this->authorizationChecker->isGranted('ROLE_MANAGER'),self::CANCEL=>$subject->getStudent()->getId()===$user->getId()&&$subject->getStatus()==='REGISTERED',default=>false};}
}
