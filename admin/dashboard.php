<?php
session_start();
include('./../config/conn.php');

if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    header("Location: ./../index.php");
    exit();
}

// Query total clients
$totalClientsQuery = "SELECT COUNT(*) AS total FROM client"; // change table name if different
$totalClientsResult = mysqli_query($conn, $totalClientsQuery);
$totalClients = ($totalClientsResult && mysqli_num_rows($totalClientsResult) > 0)
    ? mysqli_fetch_assoc($totalClientsResult)['total']
    : 0;

// Query total invoices
$totalInvoiceQuery = "SELECT COUNT(*) AS total FROM invoice";
$totalInvoiceResult = mysqli_query($conn, $totalInvoiceQuery);
$totalInvoice = ($totalInvoiceResult && mysqli_num_rows($totalInvoiceResult) > 0)
    ? mysqli_fetch_assoc($totalInvoiceResult)['total']
    : 0;

// Query total completed invoices
$totalCompletedQuery = "SELECT COUNT(*) AS total FROM invoice WHERE status = 'Completed'";
$totalCompletedResult = mysqli_query($conn, $totalCompletedQuery);
$totalCompleted = ($totalCompletedResult && mysqli_num_rows($totalCompletedResult) > 0)
    ? mysqli_fetch_assoc($totalCompletedResult)['total']
    : 0;

// Query total pending invoices
$totalPendingQuery = "SELECT COUNT(*) AS total FROM invoice WHERE status = 'Pending'";
$totalPendingResult = mysqli_query($conn, $totalPendingQuery);
$totalPending = ($totalPendingResult && mysqli_num_rows($totalPendingResult) > 0)
    ? mysqli_fetch_assoc($totalPendingResult)['total']
    : 0;



$sql = "
  SELECT type, COUNT(*) as count
  FROM invoice
  GROUP BY type
";
$result = mysqli_query($conn, $sql);

$labels = [];
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['type'];
    $data[] = (int) $row['count'];
}



$sql2 = "
    SELECT MONTH(invoice_date) AS month, COUNT(*) AS count
    FROM invoice
    GROUP BY MONTH(invoice_date)
";
$result2 = mysqli_query($conn, $sql2);

$monthlyCounts = array_fill(1, 12, 0);

while ($row = mysqli_fetch_assoc($result2)) {
    $month = (int) $row['month'];
    $monthlyCounts[$month] = (int) $row['count'];
}

$labels2 = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
$data2 = array_values($monthlyCounts);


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
    <title>SMS Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="container">
        <div class="sidebar">
            <div class="side-wrapper">
                <img src="./../assets/logo.png" alt="" />
                <h2>S.M.S.</h2>
                <div class="menu">
                    <a href="./dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="./livestock.php"><i class="fas fa-drumstick-bite"></i> Livestock</a>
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
                    <h2>DASHBOARD</h2>
                    <div class="profile">
                        <p>Welcome, Admin</p>
                        <img src="./../assets/admin.jpeg" alt="admin" width="40px" style="border-radius: 50%;">
                    </div>
                </div>
            </div>
            <div class="main">
                <div class="wrapper">
                    <div class="total-container">
                        <div>
                            <h3>Total Client</h3>
                            <span><?= $totalClients ?></span>
                        </div>
                        <div>
                            <h3>Total Invoice</h3>
                            <span><?= $totalInvoice ?></span>
                        </div>
                        <div>
                            <h3>Total Completed</h3>
                            <span><?= $totalCompleted ?></span>
                        </div>
                        <div>
                            <h3>Total Pending</h3>
                            <span><?= $totalPending ?></span>
                        </div>
                    </div>

                    <div class="graph-container">
                        <div style="height: 320px;">
                            <h3>Livestock Distribution</h3>
                            <canvas id="livestockChart" style="margin: 0 auto;"></canvas>
                        </div>
                        <div style="display: flex; flex-direction: column;">
                            <h3>Monthly Invoice</h3>
                            <canvas id="monthlyInvoiceChart" style="margin-top: auto; margin-bottom: 20px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const labels = <?= json_encode($labels) ?>;
        const data = <?= json_encode($data) ?>;

        const ctx = document.getElementById('livestockChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Livestock Count',
                    data: data,
                    backgroundColor: [
                        '#50e3c2',
                        '#f8e71c',
                        '#d0021b',
                        '#4a90e2',
                        '#f5a623',
                        '#7ed321',
                        '#bd10e0',
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });





        const monthlyLabels = <?= json_encode($labels2) ?>;
        const monthlyData = <?= json_encode($data2) ?>;

        const ctxInvoice = document.getElementById('monthlyInvoiceChart').getContext('2d');
        const monthlyInvoiceChart = new Chart(ctxInvoice, {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Invoices',
                    data: monthlyData,
                    backgroundColor: '#4a90e2'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            maxTicksLimit: 6  // <-- Only 5 horizontal ticks
                        },
                        grid: {
                            drawTicks: true,
                            drawBorder: true,
                            color: 'rgba(0, 0, 0, 0.1)'  // optional: adjust line color
                        }
                    },
                    x: {
                        grid: {
                            display: false  // <-- Removes vertical grid lines
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

    </script>
</body>

</html>