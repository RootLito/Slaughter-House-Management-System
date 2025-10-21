<?php
session_start();
include('./../config/conn.php');

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ./../index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../styles/client.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title>Home</title>
</head>

<body>
    <div class="container">
        <div class="wrapper">
            <div class="navbar">
                <div class="nav-wrapper">
                    <img src="./../assets/logo.png" alt="" width="48px">
                    <div class="menu">
                        <a href="home.php" class="active"><i class="fas fa-home"></i> Home</a>
                        <a href="services.php"><i class="fas fa-cogs"></i> Services</a>
                        <a href="invoice.php"><i class="fas fa-file-invoice"></i> Invoice</a>
                    </div>
                    <form method="post">
                        <button name="logout"><i class="fas fa-sign-out-alt"></i>
                            Logout</button>
                    </form>
                </div>
            </div>

            <div class="home-container">
                <div class="about-container">
                    <div class="img">
                        <img src="./../assets/pic1.jpeg" alt="">
                        <img src="./../assets/pic2.jpeg" alt="">
                    </div>
                    <div class="info">
                        <h2>MALALAG SLAUGHTER HOUSE</h2>
                        <h4>Ibo, Malalag, Davao del Sur</h4>
                        <p>The Ibo Slaughter House (officially the Malalag Municipal Slaughterhouse) is located in Purok
                            1, Ibo, in the municipality of Malalag, Davao del Sur. The facility is accredited under the
                            National Meat Inspection Service (NMIS), specifically with license number SH‑986‑AA, and is
                            recognized as a valid slaughterhouse facility through at least May 2026.
                            <br>
                            <br>
                            It serves as a government-operated facility for the humane and sanitary slaughtering of
                            livestock such as cattle, pigs, and goats. Its main function is to ensure that meat
                            processed for public consumption meets the hygiene and safety standards.
                        </p>
                    </div>
                </div>
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d73123.1597755931!2d125.35181979964395!3d6.551345815796335!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32f9c537153ba1ab%3A0xa02e0b8d52d7e37a!2sMalalag%20Slaughter%20House!5e1!3m2!1sen!2sph!4v1759958094208!5m2!1sen!2sph"
                        tyle="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</body>

</html>