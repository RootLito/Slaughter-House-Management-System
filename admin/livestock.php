<?php
session_start();
include('./../config/conn.php');


if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    header("Location: ./../index.php");
    exit();
}


if (isset($_POST['save'])) {
    $type = $_POST['type'];
    $price = $_POST['price'];
    $slaughter = $_POST['slaughter'];
    $permit = $_POST['permit'];
    $mortim = $_POST['mortim'];
    $post_mortim = $_POST['post_mortim'];

    $sql = "INSERT INTO livestock (type, price, slaughter, permit, mortim, post_mortim)
            VALUES ('$type', '$price', '$slaughter', '$permit', '$mortim', '$post_mortim')";

    if (mysqli_query($conn, $sql)) {
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    } else {
        echo "DB Error: " . mysqli_error($conn);
    }
}

if (isset($_POST['delete']) && isset($_POST['delete_livestock_id'])) {
    $delete_id = intval($_POST['delete_livestock_id']);
    $delete_sql = "DELETE FROM livestock WHERE livestock_id = $delete_id";
    mysqli_query($conn, $delete_sql);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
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
    <link rel="stylesheet" href="./../styles/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>SMS Admin</title>
</head>

<body>
    <div class="container">
        <div class="sidebar">
            <div class="side-wrapper">
                <img src="./../assets/logo.png" alt="">

                <h2>S.M.S.</h2>
                <div class="menu">
                    <a href="./dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="./livestock.php" class="active"><i class="fas fa-drumstick-bite"></i> Livestock</a>
                    <a href="./invoice.php"><i class="fas fa-file-invoice-dollar"></i> Invoice</a>
                    <a href="./printing.php"><i class="fas fa-print"></i> Printing</a>
                </div>
                <form action="" method="post">
                    <button name="logout"><i class="fas fa-sign-out-alt"></i>
 Logout</button>
                </form>
            </div>
        </div>
        <div class="content">
            <div class="navbar">
                <div class="nav-wrapper">
                    <h2>LIVESTOCK</h2>
                    <div class="profile">
                        <p>Welcome, Admin</p>
                        <img src="./../assets/admin.jpeg" alt="admin" width="40px" style="border-radius: 50%;">
                    </div>
                </div>
            </div>
            <div class="main">
                <div class="livestock-wrapper">
                    <form method="post" class="category">
                        <h2>New Livestock Category</h2>

                        <h3>Pricing</h3>
                        <div class="inputs">
                            <label>Type</label>
                            <input type="text" name="type">
                        </div>
                        <div class="inputs">
                            <label>Price (Per Kilo)</label>
                            <input type="number" name="price" step="0.01">
                        </div>

                        <h3>Fees</h3>
                        <div class="inputs">
                            <label>Slaughter</label>
                            <input type="number" name="slaughter" step="0.01">
                        </div>
                        <div class="inputs">
                            <label>Permit</label>
                            <input type="number" name="permit" step="0.01">
                        </div>
                        <div class="inputs">
                            <label>Mortim</label>
                            <input type="number" name="mortim" step="0.01">
                        </div>
                        <div class="inputs">
                            <label>Post Mortim</label>
                            <input type="number" name="post_mortim" step="0.01">
                        </div>

                        <button type="submit" name="save">Save</button>
                    </form>

                    <div class="livestock-table">
                        <h2>List of Livestock</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Price</th>
                                    <th>Slaughter</th>
                                    <th>Permit</th>
                                    <th>Mortim</th>
                                    <th>Post-M</th>
                                    <th>Acton</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT livestock_id, type, price, slaughter, permit, mortim, post_mortim FROM livestock";
                                $result = mysqli_query($conn, $query);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['type']) ?></td>
                                        <td><?= htmlspecialchars($row['price']) ?></td>
                                        <td><?= htmlspecialchars($row['slaughter']) ?></td>
                                        <td><?= htmlspecialchars($row['permit']) ?></td>
                                        <td><?= htmlspecialchars($row['mortim']) ?></td>
                                        <td><?= htmlspecialchars($row['post_mortim']) ?></td>
                                        <td>
                                            <form method="post"
                                                onsubmit="return confirm('Are you sure you want to delete this livestock entry?');">
                                                <input type="hidden" name="delete_livestock_id"
                                                    value="<?= $row['livestock_id'] ?>">
                                                <button type="submit" name="delete" class="delete-btn"><i
                                                        class="far fa-trash-alt"></i>
                                                    Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>