<?php
require_once "Person.php";

class Student extends Person {
    private $studentId;
    private $course;
    private $semester;
    private $marks = [];

    public function __construct($name, $email, $phone, $studentId, $course, $semester) {
        parent::__construct($name, $email, $phone);
        $this->studentId = $studentId;
        $this->course    = $course;
        $this->semester  = $semester;
    }

    public function addMarks($mark) {
        $this->marks[] = $mark;
    }

    public function calculateGPA() {
        if (count($this->marks) == 0) return 0;
        $average = array_sum($this->marks) / count($this->marks);
        return round($average / 25, 2); // GPA out of 4
    }

    public function getRole() {
        return "Student";
    }

    public function getData() {
        return [
            $this->studentId,
            $this->name,
            $this->course,
            $this->semester,
            $this->calculateGPA()
        ];
    }
}