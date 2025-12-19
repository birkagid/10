<?php

namespace Birka\Tenth;

require_once "vendor/autoload.php";

use Birka\Tenth\Student;
use Birka\Tenth\Group;

use function Birka\Tenth\printStudentInfo;
use function Birka\Tenth\printGroupInfo;

$student1 = new Student("Илья", "Давыдов");
$student1->addGrade(5);
$student1->addGrade(5);
$student1->addGrade(5);
$student1->addGrade(5);

$student2 = new Student("Наталья", "Бердникова");
$student2->addGrade(5);
$student2->addGrade(4);
$student2->addGrade(3);
$student2->addGrade(2);

$student3 = new Student("Владимир", "Семенюк");
$student3->addGrade(2);
$student3->addGrade(2);
$student3->addGrade(2);
$student3->addGrade(2);

$group = new Group("СД-42");
$group->addStudent($student1);
$group->addStudent($student2);
$group->addStudent($student3);

echo "Информация о студентах:" . PHP_EOL;
echo PHP_EOL;
foreach ($group->getStudents() as $student) {
    printStudentInfo($student);
    echo PHP_EOL;
}
printGroupInfo($group);
echo PHP_EOL;

$bestStudent = $group->getBestStudent();
if ($bestStudent !== null) {
    echo "Лучший студент группы:" . PHP_EOL;
    printStudentInfo($bestStudent);
}
