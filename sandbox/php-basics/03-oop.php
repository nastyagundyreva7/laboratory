<?php
declare(strict_types=1);
final readonly class Student { public function __construct(public int $id,public string $name,public string $email){} }
interface StudentFormatterInterface { public function format(Student $student): string; }
final class StudentFormatter implements StudentFormatterInterface { public function format(Student $student): string { return sprintf('%d: %s <%s>',$student->id,$student->name,$student->email); } }
echo (new StudentFormatter())->format(new Student(1,'Анна Смирнова','anna@rudn.ru')).PHP_EOL;
