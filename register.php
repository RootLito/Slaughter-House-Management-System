<?php
include('./config/conn.php');

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO client (fullname, address, contact, username, password) 
            VALUES ('$fullname', '$address', '$contact', '$username', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "User registered successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./styles/register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<title>SMS User Registration</title>
</head>

<body>

    <div class="container">
        <form method="post">
            <img src="./assets/logo.png" alt="" width="72px" style="margin: 0 auto">
            <h2>S.M.S.</h2>
            <h3>Create Account</h3>
            <input type="text" name="fullname" placeholder="Fullname" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="text" name="contact" placeholder="Contact Number" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="text" name="password" placeholder="Password" required>
            <button name="register"><i class="fas fa-sign-in-alt"></i>
                Register</button>
            <p>Already have an accout? <a href="./index.php">Login</a></p>
            <!-- <small>Develop by: Mercy Ann Sentillas</small> -->
        </form>
    </div>

</body>

</html>