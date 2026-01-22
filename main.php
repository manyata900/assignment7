<?php
require_once "Student.php";
require_once "Teacher.php";

$students = [];

$s1 = new Student("Hari", "Hari@gmail.com", "98000000065", "S01", "BCSIT", 2);
$s1->addMarks(80);
$s1->addMarks(85);
$s1->addMarks(90);

$s2 = new Student("Siya", "siya@gmail.com", "9800000035", "S02", "BBA", 3);
$s2->addMarks(80);
$s2->addMarks(85);

$students[] = $s1;
$students[] = $s2;


$teachers = [];

$t1 = new Teacher("Mr. Sharma", "sharma@gmail.com", "9800000073", "T01", "CSIT");
$t1->addSubject("PHP");
$t1->addSubject("DSA");

$teachers[] = $t1;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <style>
        table { border-collapse: collapse; width: 70%; margin-bottom: 30px; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2>Students List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Semester</th>
        <th>GPA</th>
    </tr>
    <?php foreach ($students as $student): ?>
    <tr>
        <?php foreach ($student->getData() as $value): ?>
            <td><?= $value ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Teachers List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Department</th>
        <th>Subjects</th>
    </tr>
    <?php foreach ($teachers as $teacher): ?>
    <tr>
        <?php foreach ($teacher->getData() as $value): ?>
            <td><?= $value ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>