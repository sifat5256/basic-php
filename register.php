<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
 echo "Please submit the form from the registration page.";
 exit;
}
$name = htmlspecialchars(trim($_POST['name']));
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$age = intval($_POST['age']);
$password = $_POST['password'];
$gender = htmlspecialchars($_POST['gender']);
$course = htmlspecialchars($_POST['course']);
if (empty($name) || empty($email) || empty($age) || empty($password) || empty($gender) || empty($course)) {
 echo "Please fill all fields.";
 exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email format.";
 exit;
}
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$servername = "localhost";
$username = "root";
$dbpassword = ""; // XAMPP default
$dbname = "registration_db";
$conn = new mysqli($servername, $username, $dbpassword, $dbname);
if ($conn->connect_error) {
 die("Connection failed: " . $conn->connect_error);
}
$stmt = $conn->prepare("INSERT INTO users (name, email, age, password, gender, course) VALUES (?, ?, ?, ?, ?,
?)");
$stmt->bind_param("ssisss", $name, $email, $age, $hashed_password, $gender, $course);
if ($stmt->execute()) {
 echo " Registration successful!";
} else {
 echo " Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>