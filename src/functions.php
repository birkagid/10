<?php

namespace Birka\Tenth;

function printStudentInfo(Student $student): void
{
    echo "Студент: " . $student->getFullName() . PHP_EOL;
    echo "Оценки: " . implode(", ", $student->getGrades()) . PHP_EOL;
    echo "Средний балл: " . number_format($student->getAverage(), 2) . PHP_EOL;
}
function printGroupInfo(Group $group): void
{
    echo "Группа: " . $group->getGroupName() . PHP_EOL;
    echo "Количество студентов: " . $group->getStudentCount() . PHP_EOL;
    echo "Средний балл группы: " . number_format($group->getGroupAverage(), 2)  . PHP_EOL;
}
