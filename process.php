<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "masuma";

// DB connect
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$fullname    = trim($_POST['fullname'] ?? '');
$email       = trim($_POST['email'] ?? '');
$password    = $_POST['password'] ?? '';

// Validation
$errors = [];
if ($fullname === '') $errors[] = "Full name required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required.";
if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

if ($errors) {
    echo "<p style='color:red;text-align:center;'>".implode('<br>', $errors)."</p>";
    exit;
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Duplicate email check
$chk = $conn->prepare("SELECT 1 FROM users WHERE email = ? LIMIT 1");
$chk->bind_param("s", $email);
$chk->execute();
$chk->store_result();
if ($chk->num_rows > 0) {
    echo "<h3 style='text-align:center;color:#c00'>This email is already registered.</h3>";
    $chk->close();
    $conn->close();
    exit;
}
$chk->close();

// Insert new user
$stmt = $conn->prepare(
    "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $fullname, $email, $hashed_password);

if ($stmt->execute()) {
    header("Location: success.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
