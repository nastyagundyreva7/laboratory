<?php
declare(strict_types=1);
namespace Rudcoin\Database;
use PDO;
use RuntimeException;
final class ConnectionFactory {
 public static function pdo(): PDO { $env=parse_ini_file(dirname(__DIR__,2).'/.env') ?: []; $host=$env['DB_HOST']??'127.0.0.1'; $port=$env['DB_PORT']??'3306'; $db=$env['DB_NAME']??'rudcoin'; $user=$env['DB_USER']??'root'; $pass=$env['DB_PASSWORD']??''; return new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
 public static function mysqli(): \mysqli { $env=parse_ini_file(dirname(__DIR__,2).'/.env') ?: []; $db=new \mysqli($env['DB_HOST']??'127.0.0.1',$env['DB_USER']??'root',$env['DB_PASSWORD']??'', $env['DB_NAME']??'rudcoin',(int)($env['DB_PORT']??3306)); if($db->connect_error) throw new RuntimeException('Database unavailable'); $db->set_charset('utf8mb4'); return $db; }
}
