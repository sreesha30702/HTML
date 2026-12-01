<?php
// Store student names in an array
$students = array("Anu", "Rahul", "Meera", "Arun", "Sneha");

// Display the original array
echo "Original Student Names:<br>";
echo "<pre>";
print_r($students);
echo "</pre>";

// Sort the array in ascending order
sort($students);

// Display the sorted array
echo "Student Names in Ascending Order:<br>";
echo "<pre>";
print_r($students);
echo "</pre>";

// Sort the array in descending order
rsort($students);

// Display the descending order
echo "Student Names in Descending Order:<br>";
echo "<pre>";
print_r($students);
echo "</pre>";
?>
