<?php
$pageName = "Domestic Transactions";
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
                <h1>Domestic Transfer Ledger</h1>
                <p>History of all domestic electronic fund transfers routed through local interbank networks.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="./domestic-transfer.php" class="btn-primary" style="padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-university"></i> Send Domestic Transfer
                </a>
                <a href="javascript:window.print()" class="btn-secondary" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa fa-print"></i> Print Statement
                </a>
            </div>
        </div>

        <!-- Filter Controls -->
        <div class="filters-container">
            <div class="filter-group">
                <label for="search-input">Search Beneficiary / Bank / ID</label>
                <input type="text" id="search-input" placeholder="Search reference or beneficiary...">
            </div>
            <div class="filter-group">
                <label for="status-filter">Transfer Status</label>
                <select id="status-filter">
                    <option value="all">All Statuses</option>
                    <option value="completed">Completed / Settled</option>
                    <option value="pending">Pending Verification</option>
                    <option value="failed">Failed / Reversed</option>
                </select>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table class="table" id="domesticTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">S/N</th>
                        <th>Transaction ID</th>
                        <th>Amount</th>
                        <th>Beneficiary Name</th>
                        <th>Institution &amp; Account</th>
                        <th>Rail / Type</th>
                        <th>Clearance Status</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql2 = "SELECT * FROM domestic_transfer WHERE acct_id = :acct_id ORDER BY created_at DESC, dom_id DESC";
                    $transfer = $conn->prepare($sql2);
                    $transfer->execute(['acct_id' => $acct_id]);

                    $sn = 1;
                    $hasTransactions = false;
                    if($transfer->rowCount() > 0) {
                        while ($result = $transfer->fetch(PDO::FETCH_ASSOC)) {
                            $hasTransactions = true;
                            $transStatus = domestic($result);
                            ?>
                            <tr>
                                <td style="color: var(--text-muted); font-size: 13px;"><?= $sn++ ?></td>
                                <td>
                                    <strong style="color: var(--primary); font-family: monospace; font-size: 13px;"><?= htmlspecialchars($result['refrence_id']) ?></strong>
                                </td>
                                <td>
                                    <strong style="font-size: 15px; color: #dc3545;">-<?= $currency . number_format($result['amount'], 2) ?></strong>
                                </td>
                                <td>
                                    <strong style="color: var(--primary); font-size: 13px;"><?= htmlspecialchars($result['acct_name']) ?></strong>
                                </td>
                                <td>
                                    <span style="font-size: 13px; color: var(--text-dark); display: block;"><?= htmlspecialchars($result['bank_name']) ?></span>
                                    <small style="color: var(--text-muted); font-family: monospace; font-size: 12px;"><?= htmlspecialchars($result['acct_number']) ?></small>
                                </td>
                                <td>
                                    <span style="background: rgba(16, 64, 66, 0.06); color: var(--primary); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; text-transform: uppercase;">
                                        <?= htmlspecialchars(ucfirst($result['trans_type'])) ?>
                                    </span>
                                </td>
                                <td><?= $transStatus ?></td>
                                <td style="font-size: 13px; color: var(--text-muted);">
                                    <?php
                                        $dt = strtotime($result['created_at'] ?? 'now');
                                        echo date('M d, Y', $dt) . '<br><small>' . date('h:i A', $dt) . '</small>';
                                    ?>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 60px 20px;">
                                <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(16, 64, 66, 0.05); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px;">
                                    <i class="fas fa-university"></i>
                                </div>
                                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">No Domestic Transfers Found</h3>
                                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">You haven't dispatched any domestic transfers yet.</p>
                                <a href="./domestic-transfer.php" class="btn-primary" style="padding: 10px 22px; font-size: 13px; font-weight: 700; border-radius: 8px; text-decoration: none;">Send Domestic Transfer</a>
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
    const table = document.getElementById('domesticTable');
    
    function filterRows() {
        const statusVal = statusFilter.value.toLowerCase();
        const searchVal = searchInput.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            if (row.cells.length < 8) return;
            const refText = row.cells[1].textContent.toLowerCase();
            const partyText = row.cells[3].textContent.toLowerCase();
            const bankText = row.cells[4].textContent.toLowerCase();
            const statusText = row.cells[6].textContent.toLowerCase();
            
            const matchesStatus = (statusVal === 'all') || statusText.includes(statusVal);
            const matchesSearch = !searchVal || refText.includes(searchVal) || partyText.includes(searchVal) || bankText.includes(searchVal);
            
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

