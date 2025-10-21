<?php
session_start();
include('./config/conn.php');





if (isset($_POST['login'])) {
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    if ($role == "admin") {
        $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    } else if ($role == "client") {
        $query = "SELECT * FROM client WHERE username='$username' AND password='$password'";
    } else {
        echo "Please select a valid role.";
        exit;
    }

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $role;
        if ($role == "admin") {
            $_SESSION['id'] = $user['admin_id'];
            header("Location: admin/dashboard.php");
            exit();
        } else if ($role == "client") {
            $_SESSION['id'] = $user['client_id'];
            header("Location: client/home.php");
            exit();
        }
    } else {
        echo "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./styles/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<title>SMS Login</title>
</head>

<body>
    <div class="container">
        <form method="post">
            <img src="./assets/logo.png" alt="" width="72px" style="margin: 0 auto">
            <h2>S.M.S.</h2>
            <label for="username">Role</label>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="admin">Admin</option>
                <option value="client">Client</option>
            </select>
            <label for="username">Username</label>
            <input type="text" name="username" required>
            <label for="password">Password</label>
            <input type="text" name="password" required>
            <button name="login"><i class="fas fa-sign-in-alt"></i>
 Login</button>
            <p>Don't have an accout? <a href="./register.php">Register</a></p>

            <small>Develop by: Mercy Ann Sentillas</small>
        </form>
    </div>
</body>

</html>