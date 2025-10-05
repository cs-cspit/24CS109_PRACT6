<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "PRAC_6";

$connect = new mysqli($servername, $username, $password);

if ($connect->connect_error) {
    die("<h2 style='color:red; text-align:center;'>Connection failed: " . $connect->connect_error . "</h2>");
}

$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if (!$connect->query($sql)) {
    die("Error creating database: " . $connect->error);
}

$connect->select_db($dbname);

$table_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    gender VARCHAR(10),
    mobile VARCHAR(15),
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

if (!$connect->query($table_sql)) {
    die("Error creating table: " . $connect->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname = htmlspecialchars($_POST['fname']);
    $lname = htmlspecialchars($_POST['lname']);
    $gender = htmlspecialchars($_POST['gender'] ?? '');
    $mobile = htmlspecialchars($_POST['mobile'] ?? '');
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $connect->prepare("INSERT INTO users (fname, lname, gender, mobile, email, password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $fname, $lname, $gender, $mobile, $email, $password);

    echo "<style>
        body { font-family: Poppins, sans-serif; background: #eafbea; text-align:center; padding:50px; }
        .box { background:white; display:inline-block; padding:30px 40px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
        h2 { color:#2e7d32; }
        a { text-decoration:none; color:#4CAF50; }
        a:hover { text-decoration:underline; }
    </style>";

    if ($stmt->execute()) {
        echo "<div class='box'>
                <h2> Registration Successful !!!!! </h2>
                <p>Welcome, <b>$fname $lname</b>. Your data has been securely saved.</p>
                <a href='index.html'>Go Back to Form</a>
              </div>";
    } else {
        echo "<div class='box' style='background:#fff0f0; color:red;'>
                <h2> Error !!!</h2>
                <p>Error inserting record: " . $stmt->error . "</p>
                <a href='index.html'>Try Again</a>
              </div>";
    }

    $stmt->close();
}

$connect->close();
?>
