<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include __DIR__ . '/../guest/connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../guest/login.php");
    exit();
}

$query = "SELECT t.transactionID, t.transactionDate, t.totalPrice, u.username AS name FROM transactions t JOIN users u ON t.userID = u.userID ORDER BY t.transactionID ASC
";

$result = $conn->query($query);

if (!$result) {
    die('QUERY ERROR: ' . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Transactions</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <?php include '../assets/header-admin.php'; ?>
    </header>

    <main class="content">
        <div class="openings">
            <h2 class="manage-vendor">All Transactions</h2>
        </div>

        <?php if (!isset($_GET['id'])): ?>
        <div>
            <table class="tables">
                <thead class="table-heads">
                    <tr>
                        <th class="inside-tables">Transaction ID</th>
                        <th class="inside-tables">User</th>
                        <th class="inside-tables">Date</th>
                        <th class="inside-tables">Total</th>
                    </tr>
                </thead>
                <tbody class="table-bodys">
                    <?php
                    if ($result->num_rows === 0) {
                        echo '<tr><td colspan="4" class="notif">No transactions found.</td></tr>';
                    } else {
                        while ($row = $result->fetch_assoc()) {
                            ?>
                            <tr>
                                <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid">#<?php echo $row['transactionID']; ?></td>
                                <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid"><?php echo htmlspecialchars($row['name']); ?></td>
                                <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid"><?php echo $row['transactionDate']; ?></td>
                                <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid">Rp <?php echo number_format($row['totalPrice'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </main>

    <footer>
        <?php include '../assets/footer.html'; ?>
    </footer>
</body>
</html>

