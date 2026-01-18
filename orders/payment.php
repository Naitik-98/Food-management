<?php
session_start();
include 'db_connect.php';
$page_title = "Payments & Withdrawals";
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$restaurantOwnerId = $_SESSION['user_id'];
$totalAmount = 0;
$withdrawableAmount = 0;

// Fetch total earnings from completed orders
$sql = "SELECT SUM(total_amount) as total FROM orders WHERE restaurant_owner_id = '$restaurantOwnerId' AND status = 'Completed'";
$result = mysqli_query($conn, $sql);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalAmount = $row['total'] ?? 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'check') {
    $withdrawableAmount = $totalAmount; // Logic from old file
}
?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="card"
        style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; padding: 3rem; text-align: center;">
        <i class="fas fa-wallet fa-3x" style="margin-bottom: 1rem; opacity: 0.8;"></i>
        <h2 style="font-weight: 400; opacity: 0.9;">Available Balance</h2>
        <div style="font-size: 3.5rem; font-weight: 800; margin: 0.5rem 0;">
            $<?php echo number_format($totalAmount, 2); ?>
        </div>
        <p style="opacity: 0.8; font-size: 0.9rem;">From all completed 100% orders</p>
    </div>

    <div class="dashboard-grid" style="margin-top: 2rem;">
        <div class="card">
            <h3><i class="fas fa-university"></i> Withdrawal Portal</h3>
            <p class="text-muted" style="font-size: 0.85rem; margin-bottom: 1.5rem;">Transfer your earnings to your bank
                or mobile wallet.</p>

            <form action="" method="post" novalidate>
                <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
                <input type="hidden" name="action" value="check">

                <div class="form-group">
                    <label>Select Payment Method</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <label
                            style="border: 1px solid var(--border-color); padding: 1rem; border-radius: var(--border-radius); cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-weight: normal;">
                            <input type="radio" name="payment_method" value="card" checked style="width: auto;">
                            <i class="fas fa-credit-card"></i> Bank Card
                        </label>
                        <label
                            style="border: 1px solid var(--border-color); padding: 1rem; border-radius: var(--border-radius); cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-weight: normal;">
                            <input type="radio" name="payment_method" value="Mobile banking" style="width: auto;">
                            <i class="fas fa-mobile-alt"></i> Mobile Wallet
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="withdraw_amount">Withdrawal Amount ($)</label>
                    <input type="number" id="withdraw_amount" name="amount" value="<?php echo $totalAmount; ?>"
                        max="<?php echo $totalAmount; ?>" step="0.01">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Confirm Withdrawal</button>
            </form>
        </div>

        <div class="card">
            <h3><i class="fas fa-history"></i> Recent Transactions</h3>
            <div style="margin-top: 1rem;">
                <div
                    style="padding: 1rem 0; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between;">
                    <div>
                        <div style="font-weight: 600;">System Check</div>
                        <div class="text-muted" style="font-size: 0.75rem;"><?php echo date('M d, Y'); ?></div>
                    </div>
                    <div style="color: var(--success-color); font-weight: 700;">Active</div>
                </div>
                <p class="text-muted" style="font-size: 0.8rem; margin-top: 1rem; text-align: center;">Transaction
                    history will appear here once you make your first withdrawal.</p>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 2rem;">
        <a href="welcome.php" class="text-muted"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
</div>

<?php
mysqli_close($conn);
include 'footer.php';
?>