<?php
// Start session
session_start();

// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "daw";


$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// Check if email already exists in the user table
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Email already exists, redirect back to registration page with error message
    header("Location:../index2.html?error=Email already registered");
} else {
    // Insert new user into the user table
    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    if ($conn->query($sql) === TRUE) {
        // Registration successful, start session and redirect
        $user_id = $conn->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['name'] = $name;
        header("Location: ../html/adven.html");
    } else {
        // Registration failed, redirect back to registration page with error message
        header("Location: ../index2.html?error=Registration failed");
    }
}

$conn->close();
?>