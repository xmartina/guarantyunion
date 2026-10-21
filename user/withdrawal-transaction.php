<?php
$pageName = "Withdrawal Transactions";
include_once("layouts/header.php");
$user_id = userDetails('id');

if (!$_SESSION['acct_no']) {
    header("location:../member-portal.php");
    die;
}

if($acct_stat != 'active'){
    header("Location:./error.php");
    exit();
}
?>

<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <!-- Page Header -->
        <div class="page-header-box">
            <div class="page-title">
                <h1>Disbursement & Withdrawal Ledger</h1>
                <p>History of all outbound settlements requested via cryptocurrency or direct bank transfer.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="./withdrawal.php" class="btn-primary" style="padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-coins"></i> Crypto Payout
                </a>
                <a href="./bank-withdraw.php" class="btn-secondary" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-university"></i> Bank Payout
                </a>
                <a href="javascript:window.print()" class="btn-secondary" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa fa-print"></i> Print
                </a>
            </div>
        </div>

        <!-- Filter Controls -->
        <div class="filters-container">
            <div class="filter-group">
                <label for="search-input">Search Reference / Destination</label>
                <input type="text" id="search-input" placeholder="Search reference or wallet/account...">
            </div>
            <div class="filter-group">
                <label for="status-filter">Clearance Status</label>
                <select id="status-filter">
                    <option value="all">All Statuses</option>
                    <option value="completed">Completed / Settled</option>
                    <option value="pending">Pending Clearance</option>
                    <option value="hold">On Hold</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table class="table" id="withdrawTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">S/N</th>
                        <th>Transaction ID</th>
                        <th>Payout Amount</th>
                        <th>Destination / Target</th>
                        <th>Payout Channel</th>
                        <th>Status</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM withdrawal WHERE user_id = :user_id ORDER BY createdAt DESC, id DESC";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute(['user_id' => $user_id]);
                    
                    $sn = 1;
                    $hasTransactions = false;
                    if($stmt->rowCount() > 0) {
                        while ($withdrawal = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $hasTransactions = true;
                            $wire_status = wireStatus($withdrawal['status'] ?? 0);
                            $isBank = !empty($withdrawal['bankname']) || !empty($withdrawal['account_number']);
                            $target = $isBank ? ($withdrawal['bankname'] . ' (' . $withdrawal['account_number'] . ')') : ($withdrawal['wallet_address'] ?? 'Digital Wallet');
                            ?>
                            <tr>
                                <td style="color: var(--text-muted); font-size: 13px;"><?= $sn++ ?></td>
                                <td>
                                    <strong style="color: var(--primary); font-family: monospace; font-size: 13px;"><?= htmlspecialchars($withdrawal['reference_id']) ?></strong>
                                </td>
                                <td>
                                    <strong style="font-size: 15px; color: #dc3545;">-<?= $currency . number_format($withdrawal['amount'], 2) ?></strong>
                                </td>
                                <td>
                                    <span style="font-size: 13px; color: var(--text-dark); max-width: 280px; display: inline-block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-family: <?= $isBank ? 'inherit' : 'monospace' ?>;">
                                        <?= htmlspecialchars($target) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($isBank): ?>
                                        <span style="background: rgba(255, 210, 0, 0.15); color: #856404; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                            <i class="fas fa-university"></i> Bank Wire
                                        </span>
                                    <?php else: ?>
                                        <span style="background: rgba(16, 64, 66, 0.08); color: var(--primary); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                            <i class="fas fa-coins"></i> Crypto
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $wire_status ?></td>
                                <td style="font-size: 13px; color: var(--text-muted);">
                                    <?php
                                        $dt = strtotime($withdrawal['createdAt'] ?? 'now');
                                        echo date('M d, Y', $dt) . '<br><small>' . date('h:i A', $dt) . '</small>';
                                    ?>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 60px 20px;">
                                <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(16, 64, 66, 0.05); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px;">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">No Withdrawal Transactions Found</h3>
                                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">You have not made any withdrawal requests yet.</p>
                                <a href="./withdrawal.php" class="btn-primary" style="padding: 10px 22px; font-size: 13px; font-weight: 700; border-radius: 8px; text-decoration: none;">Request Payout</a>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusFilter = document.getElementById('status-filter');
    const searchInput = document.getElementById('search-input');
    const table = document.getElementById('withdrawTable');
    
    function filterRows() {
        const statusVal = statusFilter.value.toLowerCase();
        const searchVal = searchInput.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            if (row.cells.length < 7) return;
            const refText = row.cells[1].textContent.toLowerCase();
            const targetText = row.cells[3].textContent.toLowerCase();
            const statusText = row.cells[5].textContent.toLowerCase();
            
            const matchesStatus = (statusVal === 'all') || statusText.includes(statusVal);
            const matchesSearch = !searchVal || refText.includes(searchVal) || targetText.includes(searchVal);
            
            row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
        });
    }
    
    if (statusFilter) statusFilter.addEventListener('change', filterRows);
    if (searchInput) searchInput.addEventListener('input', filterRows);
});
</script>

<?php
include_once("layouts/footer.php");
?>

