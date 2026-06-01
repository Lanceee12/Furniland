<?php
session_start();
include '../guest/connect.php';

if (!isset($_SESSION['email']) || !isset($_SESSION['role'])) {
    header('Location: ../guest/login.php');
    exit();
}

$email = $_SESSION['email'];

$user_query = "SELECT userID FROM users WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($user_query);
$stmt->bind_param('s', $email);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

if (!$user) {
    $_SESSION['error'] = 'User not found.';
    header('Location: ../guest/login.php');
    exit();
}

$userID = (int)$user['userID'];

$trans_query = "SELECT transactionID, totalPrice, transactionDate FROM transactions WHERE userID = ? ORDER BY transactionDate DESC";
$stmt = $conn->prepare($trans_query);
$stmt->bind_param('i', $userID);
$stmt->execute();
$trans_result = $stmt->get_result();
$transactions = $trans_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header>
    <?php include '../assets/header-member.php'; ?>
</header>

<main class="content">

    <div class="opening">
        <h2>Transaction History</h2>

        <?php if (empty($transactions)): ?>
            <div class="empty-cart">
                <p style="color:white; font-style:italic;">You haven't made any transactions yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php
    if (isset($_SESSION['transaction-success'])) {
        echo '<div class="success-manage">' . htmlspecialchars($_SESSION['transaction-success']) . '</div>';
        unset($_SESSION['transaction-success']);
    }
    if (isset($_SESSION['transaction-error'])) {
        echo '<div class="error-manage">' . htmlspecialchars($_SESSION['transaction-error']) . '</div>';
        unset($_SESSION['transaction-error']);
    }
    ?>

    <?php if (!empty($transactions)): ?>

        <?php foreach ($transactions as $t): ?>

            <?php
            $transactionID = $t['transactionID'];

            $details_query = "SELECT td.quantity, td.subtotal, p.productName FROM transaction_details td JOIN products p ON p.productID = td.productID WHERE td.transactionID = ? ORDER BY td.detailID ASC";
            $stmt = $conn->prepare($details_query);
            $stmt->bind_param('i', $transactionID);
            $stmt->execute();
            $details_res = $stmt->get_result();
            $details = $details_res->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            ?>

            <section class="table-table-container" style="margin-bottom:40px;">

                <div class="informations">
                    <h3>Transaction ID: <?= htmlspecialchars($transactionID) ?></h3>
                    <h3 class="transaction-total">
                        Total: Rp <?= number_format($t['totalPrice'], 0, ',', '.') ?>
                    </h3>
                </div>

                <p>Date: <?= htmlspecialchars($t['transactionDate']) ?></p>

                <table class="tables" style="width: 100%; margin-top: 30px; margin-right: auto; margin-left: auto;">
                    <thead class="table-heads">
                        <tr>
                            <th class="inside-tables">Product</th>
                            <th class="inside-tables">Qty</th>
                            <th class="inside-tables">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="table-bodys">
                        <?php if (!empty($details)): ?>
                            <?php foreach ($details as $row): ?>
                                <tr>
                                    <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid"><?= htmlspecialchars($row['productName']) ?></td>
                                    <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid"><?= htmlspecialchars($row['quantity']) ?></td>
                                    <td class="inside-tables" style="border-bottom: rgb(3, 51, 81) 1px solid">Rp <?= number_format($row['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="inside-tables">No items found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </section>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

<footer>
    <?php include '../assets/footer.html'; ?>
</footer>

</body>
</html>
