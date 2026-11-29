<?php
declare(strict_types=1);
$appName='RUDCOIN'; $coinRate=1; $isDemo=true;
$students=[['id'=>1,'name'=>'Анна Смирнова','email'=>'anna@rudn.ru'],['id'=>2,'name'=>'Иван Петров','email'=>'ivan@rudn.ru']];
foreach($students as $student){echo $student['id'].': '.$student['name'].PHP_EOL;}
function findStudent(array $students,int $id): ?array { foreach($students as $student){if($student['id']===$id)return $student;} return null; }
echo findStudent($students,2)['name'].PHP_EOL;
