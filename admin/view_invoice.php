<?php
session_start();
include('./../config/conn.php');

if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    header("Location: ./../index.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: invoice.php");  
    exit();
}

$invoice_id = intval($_GET['id']);

$sql = "SELECT invoice.*, livestock.type, livestock.slaughter, livestock.permit, livestock.mortim, livestock.post_mortim,
               client.fullname, client.address, client.contact
        FROM invoice
        JOIN livestock ON invoice.livestock_id = livestock.livestock_id
        JOIN client ON invoice.client_id = client.client_id
        WHERE invoice.invoice_id = $invoice_id";


$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: invoice.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_invoice_id'])) {
    $cancel_id = intval($_POST['cancel_invoice_id']);
    $update_sql = "UPDATE invoice SET status = 'Cancelled' WHERE invoice_id = $cancel_id";
    mysqli_query($conn, $update_sql);
    header("Location: view_invoice.php?id=" . $invoice_id);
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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="./../styles/admin.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title>SMS Admin - Invoice #<?= str_pad($invoice_id, 5, '0', STR_PAD_LEFT) ?></title>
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
                <div class="receipt-container">
                    <a href="./printing.php" class="back"><i class="fas fa-arrow-left"></i>
                        Back</a>
                    <button class="print" onclick="window.print()"><i class="fas fa-print"></i>
                        Print</button>

                    <div class="invoice-item">
                        <h3>INVOICE</h3>
                        <div class="invoice-id">#<?= str_pad($row['invoice_id'], 5, '0', STR_PAD_LEFT) ?></div>
                        <div class="invoice-date"><?= date("M d, Y", strtotime($row['invoice_date'])) ?></div>


                        <div class="info-group">

                            <p><strong><?= htmlspecialchars($row['fullname']) ?></strong></p>
                            <p><?= htmlspecialchars($row['address']) ?></p>
                            <p style="margin-bottom: 24px;"><?= htmlspecialchars($row['contact']) ?></p>


                            <p><strong>Livestock:</strong> <span><?= htmlspecialchars($row['type']) ?></span></p>
                            <p><strong>Count:</strong> <span><?= htmlspecialchars($row['count']) ?></span></p>
                            <p><strong>Kilos:</strong> <span><?= htmlspecialchars($row['kilos']) ?></span></p>

                            <p><strong>Slaughter Fee:</strong> <span>₱<?= number_format($row['slaughter'], 2) ?></span>
                            </p>
                            <p><strong>Permit Fee:</strong> <span>₱<?= number_format($row['permit'], 2) ?></span></p>
                            <p><strong>Mortim Fee:</strong> <span>₱<?= number_format($row['mortim'], 2) ?></span></p>
                            <p><strong>Post-Mortim Fee:</strong>
                                <span>₱<?= number_format($row['post_mortim'], 2) ?></span>
                            </p>

                            <p style="margin-top: 24px;"><strong>Others:</strong>
                                <span>
                                    <?= ($row['others'] === 'urgent') ? '100' : '-' ?>
                                </span>
                            </p>
                            <p><strong>Status:</strong>
                                <span>
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </p>

                        </div>

                        <div class="total">
                            <span>TOTAL</span> <span>₱<?= number_format($row['total'], 2) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>