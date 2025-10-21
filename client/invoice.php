<?php
session_start();
include('./../config/conn.php');


if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    header("Location: ./../index.php");
    exit();
}

$client_id = $_SESSION['id'];

$sql = "SELECT 
            invoice.*, 
            livestock.slaughter, 
            livestock.permit, 
            livestock.mortim, 
            livestock.post_mortim 
        FROM invoice
        INNER JOIN livestock ON invoice.livestock_id = livestock.livestock_id
        WHERE invoice.client_id = $client_id
        ORDER BY invoice.invoice_id DESC";
$result = mysqli_query($conn, $sql);


$status_sql = "SELECT status, COUNT(*) as total FROM invoice WHERE client_id = $client_id GROUP BY status";
$status_result = mysqli_query($conn, $status_sql);

$pending = $completed = $cancelled = 0;

while ($status_row = mysqli_fetch_assoc($status_result)) {
    switch (strtolower($status_row['status'])) {
        case 'pending':
            $pending = $status_row['total'];
            break;
        case 'completed':
            $completed = $status_row['total'];
            break;
        case 'cancelled':
            $cancelled = $status_row['total'];
            break;
    }
}


if (isset($_POST['cancel'])) {
    $cancel_id = (int) $_POST['cancel_invoice_id'];

    $cancel_sql = "UPDATE invoice SET status = 'Cancelled' 
                   WHERE invoice_id = $cancel_id AND client_id = $client_id";

    mysqli_query($conn, $cancel_sql);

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
    <link rel="stylesheet" href="./../styles/client.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title>My Invoice</title>
</head>

<body>
    <div class="container">
        <div class="wrapper">
            <div class="navbar">
                <div class="nav-wrapper">
                    <img src="./../assets/logo.png" alt="" width="48px">
                    <div class="menu">
                        <a href="home.php"><i class="fas fa-home"></i> Home</a>
                        <a href="services.php"><i class="fas fa-cogs"></i> Services</a>
                        <a href="invoice.php" class="active"><i class="fas fa-file-invoice"></i> Invoice</a>
                    </div>
                    <form method="post">
                        <button name="logout"><i class="fas fa-sign-out-alt"></i>
                            Logout</button>
                    </form>
                </div>
            </div>
            <div class="invoice-container">
                <div class="invoice-wrapper">
                    <div class="invoice-header">
                        <h2>My Invoice</h2>

                        <div class="status-summary">
                            <div class="status-count pending">
                                Pending: <span><?= $pending ?></span>
                            </div>
                            <div class="status-count completed">
                                Completed: <span><?= $completed ?></span>
                            </div>
                            <div class="status-count cancelled">
                                Cancelled: <span><?= $cancelled ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="my-invoice">
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <div class="invoice-item">
                                    <h3>INVOICE</h3>
                                    <div class="invoice-id">#<?= str_pad($row['invoice_id'], 5, '0', STR_PAD_LEFT) ?></div>
                                    <div class="invoice-date"><?= date("M d, Y", strtotime($row['invoice_date'])) ?></div>


                                    <div class="info-group">
                                        <p><strong>Livestock:</strong> <span><?= $row['type'] ?></span></p>
                                        <p><strong>Count:</strong> <span><?= $row['count'] ?></span></p>
                                        <p><strong>Kilos:</strong> <span><?= $row['kilos'] ?></span></p>


                                        <p><strong>Slaughter Fee:</strong> <span><?= $row['slaughter'] ?></span></p>
                                        <p><strong>Permit Fee:</strong> <span><?= $row['permit'] ?></span></p>
                                        <p><strong>Mortim Fee:</strong> <span><?= $row['mortim'] ?></span></p>
                                        <p><strong>Post-Mortim Fee:</strong> <span><?= $row['post_mortim'] ?></span></p>



                                        <p style="margin-top: 24px;"><strong>Others:</strong>
                                            <span>
                                                <?= ($row['others'] === 'urgent') ? '100' : '-' ?>
                                            </span>
                                        </p>

                                        <div class="status">
                                            <strong>Status:</strong>
                                            <span class="status-badge <?= strtolower($row['status']) ?>">
                                                <?= $row['status'] ?>

                                            </span>
                                            <?php if (strtolower($row['status']) === 'pending'): ?>
                                                <form method="POST" onsubmit="return confirm('Cancel this invoice?');">
                                                    <input type="hidden" name="cancel_invoice_id" value="<?= $row['invoice_id'] ?>">
                                                    <button type="submit" name="cancel" class="cancel-btn" title="Cancel Invoice">✖
                                                        Cancel</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="total">
                                        <span>TOTAL</span> <span>₱<?= number_format($row['total'], 2) ?></span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>No invoices found.</p>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>

</html>