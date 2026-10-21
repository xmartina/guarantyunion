<?php
$pageName = "Credit Debit Transaction";
include_once("layouts/header.php");
$acct_id = userDetails('id');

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
                <h1>Credit & Debit Transaction Ledger</h1>
                <p>Complete historical statement of inward deposits and outward disbursements on your checking ledger.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="./domestic-transfer.php" class="btn-primary" style="padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-exchange-alt"></i> Make Transfer
                </a>
                <a href="javascript:window.print()" class="btn-secondary" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa fa-print"></i> Print Statement
                </a>
            </div>
        </div>

        <!-- Filter Controls -->
        <div class="filters-container">
            <div class="filter-group">
                <label for="search-input">Search Party / Description</label>
                <input type="text" id="search-input" placeholder="Type name or memo...">
            </div>
            <div class="filter-group">
                <label for="transaction-type">Transaction Type</label>
                <select id="transaction-type">
                    <option value="all">All Movements</option>
                    <option value="credit">Credit (+) Inbound Only</option>
                    <option value="debit">Debit (-) Outbound Only</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="date-from">From Date</label>
                <input type="date" id="date-from">
            </div>
            <div class="filter-group">
                <label for="date-to">To Date</label>
                <input type="date" id="date-to">
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table class="table" id="transTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">S/N</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Party / Counterparty</th>
                        <th>Description / Memo</th>
                        <th>Date &amp; Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM transactions LEFT JOIN users ON transactions.user_id = users.id WHERE transactions.user_id = :acct_id ORDER BY transactions.created_at DESC, transactions.time_created DESC, transactions.trans_id DESC";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute(['acct_id' => $acct_id]);
                    
                    $sn = 1;
                    $hasTransactions = false;
                    
                    while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $hasTransactions = true;
                        $isCredit = ($result['trans_type'] === '1');
                    ?>
                        <tr>
                            <td style="color: var(--text-muted); font-size: 13px;"><?= $sn++ ?></td>
                            <td>
                                <strong style="font-size: 15px; color: <?= $isCredit ? '#28a745' : '#dc3545' ?>;">
                                    <?= ($isCredit ? '+' : '-') . $currency . number_format($result['amount'], 2) ?>
                                </strong>
                            </td>
                            <td>
                                <?php if($isCredit): ?>
                                    <span style="background: rgba(40, 167, 69, 0.12); color: #28a745; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase;">Credit</span>
                                <?php else: ?>
                                    <span style="background: rgba(220, 53, 69, 0.12); color: #dc3545; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase;">Debit</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong style="color: var(--primary); font-size: 13px;"><?= htmlspecialchars($result['sender_name'] ?? 'Bank Clearing') ?></strong>
                            </td>
                            <td>
                                <span style="color: var(--text-dark); font-size: 13px; max-width: 280px; display: inline-block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?= htmlspecialchars($result['description'] ?? 'Electronic Transfer') ?>
                                </span>
                            </td>
                            <td style="font-size: 13px; color: var(--text-muted);">
                                <?php
                                    $dt = strtotime($result['created_at'] ?? 'now');
                                    echo date('M d, Y', $dt);
                                    echo '<br><small>' . date('h:i A', $dt) . '</small>';
                                ?>
                            </td>
                            <td>
                                <span style="background: rgba(40, 167, 69, 0.1); color: #28a745; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fas fa-check-circle"></i> Settled
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                    
                    <?php if (!$hasTransactions): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 60px 20px;">
                                <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(16, 64, 66, 0.05); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px;">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">No Transactions Found</h3>
                                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">There are currently no posted credit or debit records on this account.</p>
                                <a href="./deposit.php" class="btn-primary" style="padding: 10px 22px; font-size: 13px; font-weight: 700; border-radius: 8px; text-decoration: none;">Fund Account</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeFilter = document.getElementById('transaction-type');
    const searchInput = document.getElementById('search-input');
    const table = document.getElementById('transTable');
    
    function filterRows() {
        const typeVal = typeFilter.value.toLowerCase();
        const searchVal = searchInput.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            if (row.cells.length < 7) return;
            const typeText = row.cells[2].textContent.toLowerCase();
            const partyText = row.cells[3].textContent.toLowerCase();
            const descText = row.cells[4].textContent.toLowerCase();
            
            let matchesType = (typeVal === 'all');
            if (typeVal === 'credit' && typeText.includes('credit')) matchesType = true;
            if (typeVal === 'debit' && typeText.includes('debit')) matchesType = true;
            
            const matchesSearch = !searchVal || partyText.includes(searchVal) || descText.includes(searchVal);
            
            row.style.display = (matchesType && matchesSearch) ? '' : 'none';
        });
    }
    
    if (typeFilter) typeFilter.addEventListener('change', filterRows);
    if (searchInput) searchInput.addEventListener('input', filterRows);
});
</script>

<?php
include_once("layouts/footer.php");
?>

