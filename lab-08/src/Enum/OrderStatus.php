<?php
declare(strict_types=1);
namespace App\Enum;
enum OrderStatus:string
{
    case NEW='new'; case CONFIRMED='confirmed'; case PAID='paid'; case SHIPPED='shipped'; case COMPLETED='completed'; case CANCELLED='cancelled';
    public function canTransitionTo(self $next):bool
    {
        return in_array($next,match($this){
            self::NEW=>[self::CONFIRMED,self::CANCELLED],
            self::CONFIRMED=>[self::PAID,self::CANCELLED],
            self::PAID=>[self::SHIPPED],
            self::SHIPPED=>[self::COMPLETED],
            self::COMPLETED,self::CANCELLED=>[],
        },true);
    }
}
