<?php
declare(strict_types=1);
namespace App\Security;
use App\Entity\SalesOrder;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
final class SalesOrderVoter extends Voter {
 public const VIEW='ORDER_VIEW',EDIT='ORDER_EDIT',CHANGE_STATUS='ORDER_CHANGE_STATUS',DELETE='ORDER_DELETE';
 protected function supports(string $a,mixed $s):bool{return $s instanceof SalesOrder&&in_array($a,[self::VIEW,self::EDIT,self::CHANGE_STATUS,self::DELETE],true);}
 protected function voteOnAttribute(string $a,mixed $s,TokenInterface $t):bool{$u=$t->getUser();if(!$u instanceof User||!$u->isActive())return false;$roles=$u->getRoles();if(in_array('ROLE_ADMIN',$roles,true))return true;$owner=$s->getOwner()===$u||($s->getOwner()->getId()!==null&&$s->getOwner()->getId()===$u->getId());return match($a){self::VIEW=>$owner||in_array('ROLE_SALES',$roles,true)||in_array('ROLE_MANAGER',$roles,true),self::EDIT=>$owner&&in_array('ROLE_SALES',$roles,true),self::CHANGE_STATUS=>in_array('ROLE_MANAGER',$roles,true),self::DELETE=>in_array('ROLE_MANAGER',$roles,true)&&$s->getStatus()==='new',default=>false};}
}