<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["psw"];

    if (empty($email) || empty($password)) {
        die("Please fill in all fields");
    }

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION["username"] = $user["name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["is_admin"] = $user["is_admin"];

            if ($_SESSION["is_admin"]) {
                header("Location: Admin.php");
            } else {
                header("Refresh: 2; url=User.php");
            }
            exit;
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "Email not registered.";
    }
    $stmt->close();
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
