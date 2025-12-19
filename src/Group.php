<?php

namespace Birka\Tenth;

class Group
{
    private string $groupName;
    /** @var Student[] */
    private array $students = [];
    public function __construct(string $groupName)
    {
        $this->groupName = $groupName;
    }
    public function addStudent(Student $student): void
    {
        $this->students[] = $student;
    }
    public function getGroupAverage(): float
    {
        if (empty($this->students)) {
            return 0.0;
        }
        $totalAverage = 0.0;
        foreach ($this->students as $student) {
            $totalAverage += $student->getAverage();
        }
        return $totalAverage / count($this->students);
    }
    public function getBestStudent(): ?Student
    {
        if (empty($this->students)) {
            return null;
        }
        $bestStudent = $this->students[0];
        $bestAverage = $bestStudent->getAverage();
        foreach ($this->students as $student) {
            $average = $student->getAverage();
            if ($average > $bestAverage) {
                $bestStudent = $student;
                $bestAverage = $average;
            }
        }
        return $bestStudent;
    }
    public function getGroupName(): string
    {
        return $this->groupName;
    }
    /**
     * @return Student[]
     */
    public function getStudents(): array
    {
        return $this->students;
    }
    public function getStudentCount(): int
    {
        return count($this->students);
    }
}
