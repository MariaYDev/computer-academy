
<?php
session_start();

// Redirect to Sign In page if user is not logged in
if (!isset($_SESSION['username'])) {
    header("Location: Signin.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Computer Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="stylesheet.css">
    <style>
        .dashboard {
            padding: 40px;
            text-align: center;
        }
        .dashboard h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        .dashboard p {
            font-size: 1.2rem;
            color: #555;
        }
        .dashboard .logout-btn {
            margin-top: 30px;
            padding: 10px 20px;
            background-color: #0055ff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
        }
        .dashboard .logout-btn:hover {
            background-color: #003ecc;
        }
    </style>
</head>
<body class="light">

<header class="navbar">
    <div class="logo">Computer Academy</div>
    <nav>
        <ul>
            <li><a href="User.php">Home</a></li>
            <li><a href="User.php#about">About</a></li>
            <li><a href="User.php#objectives">Objective</a></li>
            <li><a href="ContactUs.php">Contact Us</a></li>
            <li><a href="userDashboard.php" class="active"><?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
        </ul>
    </nav>
</header>

<section class="dashboard">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <p>This is your dashboard. You are successfully logged in.</p>

    <form action="logout.php" method="post">
        <button class="logout-btn" type="submit">Log Out</button>
    </form>
</section>

<footer class="footer">
    <p>&copy; 2025 Computer Academy. All rights reserved.</p>
</footer>

</body>
</html>
