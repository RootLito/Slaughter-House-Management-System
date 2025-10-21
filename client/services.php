<?php
session_start();
include('./../config/conn.php');

if (isset($_SESSION['id']) && !empty($_SESSION['id'])) {
    $id = $_SESSION['id'];
    $fullname = $_SESSION['fullname'];
    $username = $_SESSION['username'];
    $role = $_SESSION['role'];
} else {
    header("Location: ./../index.php");
    exit();
}





if (isset($_POST['reserve'])) {
    $client_id = $_SESSION['id'];
    $livestock_id = $_POST['livestock_id'];
    $count = $_POST['count'];
    $kilos = $_POST['kilos'];
    $others = $_POST['others'];



    $type = $_POST['livestock_id'];
    if ($type) {
        $sql = "SELECT * FROM livestock WHERE livestock_id = '$type'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            $type = $row['type'];
            $price = $row['price'];
            $slaughter = $row['slaughter'];
            $permit = $row['permit'];
            $mortim = $row['mortim'];
            $post_mortim = $row['post_mortim'];

            $total = ($price * $kilos) + $slaughter + $permit + $mortim + $post_mortim;

            $urgent_fee = 100;

            if ($others === 'urgent') {
                $total += $urgent_fee;
            }

            $insert_sql = "INSERT INTO invoice (client_id, livestock_id, type, count, kilos, others, total,status, invoice_date) VALUES (
                $client_id,
                $livestock_id,
               '$type',
                $count,
                $kilos,
                '$others',
                $total,
                'Pending',
                CURDATE()
            )";

            if (mysqli_query($conn, $insert_sql)) {
                echo "<p>Invoice saved successfully! Total: ₱" . number_format($total, 2) . "</p>";
                header('Location: ./invoice.php');
            } else {
                echo "<p>Error saving invoice: " . mysqli_error($conn) . "</p>";
            }
        } else {
            echo "<p>Livestock data not found.</p>";
        }
    }
}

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

    <title>Services</title>
</head>

<body>
    <div class="container">
        <div class="wrapper">
            <div class="navbar">
                <div class="nav-wrapper">
                    <img src="./../assets/logo.png" alt="" width="48px">
                    <div class="menu">
                    <a href="home.php"><i class="fas fa-home"></i> Home</a>
                        <a href="services.php" class="active"><i class="fas fa-cogs"></i> Services</a>
                        <a href="invoice.php"><i class="fas fa-file-invoice"></i> Invoice</a>
                    </div>
                    <form method="post">
                        <button name="logout"><i class="fas fa-sign-out-alt"></i>
                            Logout</button>
                    </form>
                </div>
            </div>
            <div class="services-container">
                <div class="all-wrapper">
                    <div class="types-container">
                        <h2>Types of Livestock Catered</h2>
                        <?php
                        $query = "SELECT DISTINCT type FROM livestock";
                        $result = mysqli_query($conn, $query);

                        while ($row = mysqli_fetch_assoc($result)) {
                            $type = $row['type'];
                            ?>
                            <div class="livestock-type-box">
                                <p><?= htmlspecialchars($type) ?></p>
                            </div>
                            <?php
                        }
                        ?>
                        <div class="pending-container">
                            <h2>Pending Invoices</h2>

                            <?php
                            $pending_sql = "SELECT COUNT(*) as total_pending FROM invoice WHERE status = 'Pending'";
                            $pending_result = mysqli_query($conn, $pending_sql);
                            $pending_data = mysqli_fetch_assoc($pending_result);
                            $pending_count = $pending_data['total_pending'];
                            ?>

                            <div class="pending-box">
                                <p>Total Pending: <span class="badge-pending"><?= $pending_count ?></span></p>
                            </div>
                        </div>

                    </div>



                    <div class="reserve-container">
                        <h2>Reserve</h2>
                        <form method="post">
                            <p><b>Reserve now</b></p>
                            <div class="inputs">
                                <label>Type</label>
                                <select name="livestock_id" required>
                                    <option value="" disabled selected>Select Type</option>
                                    <?php
                                    $query = "SELECT livestock_id, type FROM livestock";
                                    $result = mysqli_query($conn, $query);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                        <option value="<?= htmlspecialchars($row['livestock_id']) ?>">
                                            <?= htmlspecialchars($row['type']) ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>


                            <div class="inputs">
                                <label>Count</label>
                                <input type="number" name="count" min="1" step="1" required>
                            </div>

                            <div class="inputs">
                                <label>Kilos</label>
                                <input type="number" name="kilos" min="0.01" step="0.01" required>
                            </div>

                            <div class="inputs">
                                <label>Others</label>
                                <select name="others" id="">
                                    <option value="not_urgent">Not urgent</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>


                            <button type="submit" name="reserve">Confirm</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>