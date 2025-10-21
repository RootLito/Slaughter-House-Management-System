<?php
session_start();
include('./../config/conn.php');


if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    header("Location: ./../index.php");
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
                    <a href="./livestock.php"><i class="fas fa-drumstick-bite"></i> Livestock</a>
                    <a href="./invoice.php"><i class="fas fa-file-invoice-dollar"></i> Invoice</a>
                    <a href="./printing.php" class="active"><i class="fas fa-print"></i> Printing</a>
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
                    <h2>PRINTING</h2>
                    <div class="profile">
                        <p>Welcome, Admin</p>
                        <img src="./../assets/admin.jpeg" alt="admin" width="40px" style="border-radius: 50%;">
                    </div>
                </div>
            </div>
            <div class="main">
                <div class="print-container">
                    <div class="desc">
                        <h2>Print Invoice</h2>
                    </div>

                    <table border="1" cellpadding="10" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Count</th>
                                <th>Kilos</th>
                                <th>Urgent</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT 
                    invoice.invoice_id,
                    client.fullname,
                    client.address,
                    client.contact,
                    livestock.type,
                    invoice.count,
                    invoice.kilos,
                    invoice.others AS urgent_status,
                    invoice.total,
                    livestock.slaughter,
                    livestock.permit,
                    livestock.mortim,
                    livestock.post_mortim,
                    invoice.status
                FROM invoice
                JOIN client ON invoice.client_id = client.client_id
                JOIN livestock ON invoice.livestock_id = livestock.livestock_id
                ORDER BY invoice.invoice_id DESC";

                            $result = mysqli_query($conn, $query);

                            while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>#<?= str_pad($row['invoice_id'], 5, '0', STR_PAD_LEFT) ?></td>
                                    <td><?= htmlspecialchars($row['fullname']) ?></td>
                                    <td><?= $row['type'] ?></td>
                                    <td><?= $row['count'] ?></td>
                                    <td><?= $row['kilos'] ?></td>
                                    <td><?= $row['urgent_status'] == 'urgent' ? 'Yes' : 'No' ?></td>
                                    <td>₱<?= number_format($row['total'], 2) ?></td>
                                    <td>
                                        <span class="status-badge <?= strtolower($row['status']) ?>">
                                            <?= ucfirst($row['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a href="view_invoice.php?id=<?= $row['invoice_id'] ?>" class="action-btn view"><i
                                                class="fas fa-eye"></i>
                                            View</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

</html>