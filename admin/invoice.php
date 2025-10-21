<?php
session_start();
include('./../config/conn.php');


if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    header("Location: ./../index.php");
    exit();
}


if (isset($_POST['complete'])) {
    $complete_id = (int) $_POST['complete_invoice_id'];

    $update_sql = "UPDATE invoice SET status = 'Completed' WHERE invoice_id = $complete_id";
    mysqli_query($conn, $update_sql);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}


if (isset($_POST['export'])) {
    include './../config/conn.php';

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=invoices.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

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

    echo "<table border='1'>";
    echo "<tr>
            <th>Invoice ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Contact</th>
            <th>Type</th>
            <th>Count</th>
            <th>Kilos</th>
            <th>Urgent</th>
            <th>Slaughter Fee</th>
            <th>Permit Fee</th>
            <th>Mortim Fee</th>
            <th>Post-Mortim Fee</th>
            <th>Total</th>
            <th>Status</th>
          </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['invoice_id']}</td>
                <td>" . htmlspecialchars($row['fullname']) . "</td>
                <td>" . htmlspecialchars($row['address']) . "</td>
                <td>" . htmlspecialchars($row['contact']) . "</td>
                <td>{$row['type']}</td>
                <td>{$row['count']}</td>
                <td>{$row['kilos']}</td>
                <td>" . ($row['urgent_status'] == 'urgent' ? 'Yes' : 'No') . "</td>
                <td>{$row['slaughter']}</td>
                <td>{$row['permit']}</td>
                <td>{$row['mortim']}</td>
                <td>{$row['post_mortim']}</td>
                <td>{$row['total']}</td>
                <td>{$row['status']}</td>
              </tr>";
    }

    echo "</table>";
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
                    <a href="./invoice.php" class="active"><i class="fas fa-file-invoice-dollar"></i> Invoice</a>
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
                    <h2>INVOICE</h2>
                    <div class="profile">
                        <p>Welcome, Admin</p>
                        <img src="./../assets/admin.jpeg" alt="admin" width="40px" style="border-radius: 50%;">
                    </div>
                </div>
            </div>
            <div class="main">
                <div class="list-container">
                    <div class="desc">
                        <h2>Invoice List</h2>
                        <form method="post">
                            <button type="submit" name="export"><i class="fas fa-file-export"></i>
                                Export</button>
                        </form>

                    </div>


                    <table border="1" cellpadding="10" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <!-- <th>Address</th>
                                <th>Contact</th> -->
                                <th>Type</th>
                                <th>Count</th>
                                <th>Kilos</th>
                                <th>Urgent</th>
                                <th>Slaughter</th>
                                <th>Permit</th>
                                <th>Mortim</th>
                                <th>Post-Mortim</th>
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
                                    <!-- <td><?= htmlspecialchars($row['address']) ?></td>
                                    <td><?= htmlspecialchars($row['contact']) ?></td> -->
                                    <td><?= $row['type'] ?></td>
                                    <td><?= $row['count'] ?></td>
                                    <td><?= $row['kilos'] ?></td>
                                    <td><?= $row['urgent_status'] == 'urgent' ? 'Yes' : 'No' ?></td>
                                    <td>₱<?= number_format($row['slaughter'], 2) ?></td>
                                    <td>₱<?= number_format($row['permit'], 2) ?></td>
                                    <td>₱<?= number_format($row['mortim'], 2) ?></td>
                                    <td>₱<?= number_format($row['post_mortim'], 2) ?></td>
                                    <td>₱<?= number_format($row['total'], 2) ?></td>
                                    <td>
                                        <span class="status-badge <?= strtolower($row['status']) ?>">
                                            <?= ucfirst($row['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($row['status'] === 'Pending'): ?>
                                            <form method="post" style="display:inline;">
                                                <input type="hidden" name="complete_invoice_id"
                                                    value="<?= $row['invoice_id'] ?>">
                                                <button type="submit" name="complete"
                                                    onclick="return confirm('Mark this invoice as completed?')">Done</button>
                                            </form>

                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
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