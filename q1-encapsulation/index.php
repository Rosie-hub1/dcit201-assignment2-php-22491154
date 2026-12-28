<?php

declare(strict_types=1);

// Name: Rosemary Adjei
// Student ID: 22491154
// Question: 1-Encapsulation

class StudentRecord{
    public function __construct(public readonly string $studentId, private string $name){
        if (!preg_match('/^\d{8}$/', $studentId)){
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }
    }
    private array $scores = [];

    public function setName(string $name): void{
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }
        $this->name = $name;
    }
    public function getName(): string{
        return $this->name;
    }
    public function addScore(string $courseCode, float $score): bool{
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)){
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }
    public function getScore(string $courseCode): ?float{
        return $this->scores[$courseCode] ?? null;
    }
    public function getCourseCount(): int{
        return count($this->scores);
    }
    public function getAverage(): float{
        if (count($this->scores) === 0){
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }
    public function getGrade(string $courseCode): string{
        $score = $this->getScore($courseCode);
        if ($score === null){
            return "N/A";
        }
        return match (true){
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}

$student = new StudentRecord("22491154", "Rosemary Adjei");

echo "Student Name: " . $student->getName() . PHP_EOL;
echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Add DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85.0));

echo "Add DCIT 203: ";
var_dump($student->addScore("DCIT 203", 72.0));
echo "Invalid score: ";
var_dump($student->addScore("DCIT 207", 120.0));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90.0));

echo "Invalid course code: ";
var_dump($student->addScore("dcit 209", 80.0));
echo "Course Count: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . PHP_EOL;
echo "Missing Course Grade: " . $student->getGrade("DCIT 209") . PHP_EOL;

// Test empty name
try{
    $student->setName("   ");
} catch (InvalidArgumentException $e){
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}

// Test private scores
try{
    var_dump($student->scores);
} catch (Error $e) {
    echo "Private scores protected." . PHP_EOL;
}

// Test readonly student ID
try{
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Student ID cannot be changed." . PHP_EOL;
}