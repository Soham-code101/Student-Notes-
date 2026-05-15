<?php
$xmlFile = simplexml_load_file("teacher.xml");

echo "<h3>Teacher Details</h3>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Teacher Name</th><th>Qualification</th><th>Subject Taught</th><th>Experience</th></tr>";

foreach ($xmlFile->ComputerScience->Teacher as $teacher) {
    echo "<tr>";
    echo "<td>{$teacher->TeacherName}</td>";
    echo "<td>{$teacher->Qualification}</td>";
    echo "<td>{$teacher->SubjectTaught}</td>";
    echo "<td>{$teacher->Experience}</td>";
    echo "</tr>";
}

echo "</table>";
?>