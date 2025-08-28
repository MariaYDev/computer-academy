<?php
session_start();
include 'db.php';

if (!isset($_SESSION["username"]) || $_SESSION["is_admin"] != 1) {
    header("Location: Signin.html");
    exit;
}

// Handle user deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id = $delete_id");
    header("Location: Dashboard.php");
    exit;
}

// Handle make admin
if (isset($_GET['make_admin'])) {
    $admin_id = intval($_GET['make_admin']);
    $conn->query("UPDATE users SET is_admin = 1 WHERE id = $admin_id");
    header("Location: Dashboard.php");
    exit;
}

// Handle new user addition
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    $conn->query("INSERT INTO users (name, email, password, is_admin) VALUES ('$name', '$email', '$password', $is_admin)");
    header("Location: Dashboard.php");
    exit;
}

// Fetch all users
$result = $conn->query("SELECT * FROM users");
$total_users = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="stylesheet.css">
<style>
    .container { max-width: 900px; margin: 50px auto; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background-color: #f4f4f4; }
    .btn {
    padding: 6px 12px;
    border-radius: 8px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    text-decoration: none;
    display: inline-block;
    transition: background-color 0.3s ease;
    cursor: pointer;
    border: none;
    color: white;
    }

    .btn.delete {
        background-color: white;
        color: black;
        box-shadow: 0 3px 6px rgba(100, 76, 60, 0.5);
    }

    .btn.delete:hover {
        background-color: #d4d2d2;
    }

    .btn.admin {
        background-color: #0055ff;
        box-shadow: 0 3px 6px rgba(0, 85, 255, 0.5);
    }

    .btn.admin:hover {
        background-color: #003bb3;
    }

    .delete { background-color: #e74c3c; color: white; }
    .admin { background-color: #3498db; color: white; }
    .form-section {
    max-width: 400px;
    margin: 40px auto 80px;
    padding: 30px 25px;
    background: var(--card-bg, #f9f9f9);
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    font-family: 'Poppins', sans-serif;
    }

    .form-section h2 {
        text-align: center;
        font-weight: 600;
        margin-bottom: 20px;
        color: var(--text-color, #333);
    }

    .form-section form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .form-section input[type="text"],
    .form-section input[type="email"],
    .form-section input[type="password"] {
        padding: 12px 15px;
        border: 1.5px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        transition: border-color 0.3s;
    }

    .form-section input[type="text"]:focus,
    .form-section input[type="email"]:focus,
    .form-section input[type="password"]:focus {
        outline: none;
        border-color: #0055ff; /* accent color */
    }

    .form-section label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        color: var(--text-color, #333);
        cursor: pointer;
        user-select: none;
    }

    .form-section button {
        background-color: #0055ff;
        color: white;
        border: none;
        padding: 12px;
        font-size: 17px;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .form-section button:hover {
        background-color: #003bb3;
    }
</style>
</head>
<body class="light">

<header class="navbar">
    <div class="logo">Computer Academy Admin</div>
    <nav>
        <ul>
            <li><a href="Admin.php">Home</a></li>
            <li><a href="adminDashboard.php" class="active">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h1>Admin Dashboard</h1>
    <p>Total Users: <?php echo $total_users; ?></p>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Admin</th>
            <th>Actions</th>
        </tr>
        <?php while($user = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['name']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo $user['is_admin'] ? 'Yes' : 'No'; ?></td>
            <td>
                <?php if (!$user['is_admin']): ?>
                    <a href="Dashboard.php?make_admin=<?php echo $user['id']; ?>" class="btn admin">Make Admin</a>
                <?php endif; ?>
                <a href="Dashboard.php?delete=<?php echo $user['id']; ?>" class="btn delete" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="form-section">
        <h2>Add New User</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <label><input type="checkbox" name="is_admin"> Is Admin</label>
            <button type="submit">Add User</button>
        </form>
    </div>
</div>

</body>
</html>
