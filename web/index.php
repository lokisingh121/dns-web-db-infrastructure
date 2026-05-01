<?php
$conn = new mysqli("192.168.1.23", "your_user", "your_password", "company");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM employees");

echo "<h1>Employee Database Portal</h1>";

while($row = $result->fetch_assoc()) {
    echo $row["id"]." - ".$row["name"]." - ".$row["role"]."<br>";
}

$conn->close();
?>
