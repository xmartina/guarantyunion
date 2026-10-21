<?php
$pageName = "Wire Transactions";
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
                <h1>Wire Transfer Ledger</h1>
                <p>Comprehensive tracking of all domestic and international correspondent bank wire dispatches.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="./wire-transfer.php" class="btn-primary" style="padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-globe"></i> Send Wire Transfer
                </a>
                <a href="javascript:window.print()" class="btn-secondary" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa fa-print"></i> Print Wire History
                </a>
            </div>
        </div>

        <!-- Filter Controls -->
        <div class="filters-container">
            <div class="filter-group">
                <label for="search-input">Search Beneficiary / Bank / Ref</label>
                <input type="text" id="search-input" placeholder="Type name, bank, or reference...">
            </div>
            <div class="filter-group">
                <label for="wire-status-filter">Wire Status</label>
                <select id="wire-status-filter">
                    <option value="all">All Statuses</option>
                    <option value="completed">Completed</option>
                    <option value="progress">In Progress</option>
                    <option value="hold">On Hold</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table class="table" id="wireTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">S/N</th>
                        <th>Transaction ID</th>
                        <th>Amount</th>
                        <th>Beneficiary &amp; Bank</th>
                        <th>Account / SWIFT</th>
                        <th>Country</th>
                        <th>Date &amp; Time</th>
                        <th>Clearance Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql2 = "SELECT * FROM wire_transfer WHERE acct_id = :acct_id ORDER BY createdAt DESC, wire_id DESC";
                    $wire = $conn->prepare($sql2);
                    $wire->execute(['acct_id' => $acct_id]);
                    
                    $sn = 1;
                    $hasTransactions = false;
                    
                    while ($result = $wire->fetch(PDO::FETCH_ASSOC)) {
                        $hasTransactions = true;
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
                                <strong style="color: var(--primary); font-size: 13px; display: block;"><?= htmlspecialchars($result['acct_name']) ?></strong>
                                <small style="color: var(--text-muted); font-size: 12px;"><?= htmlspecialchars($result['bank_name']) ?></small>
                            </td>
                            <td>
                                <span style="font-family: monospace; font-size: 13px; color: var(--text-dark); display: block;"><?= htmlspecialchars($result['acct_number']) ?></span>
                                <small style="color: var(--text-muted); font-size: 11px;">SWIFT: <?= htmlspecialchars($result['acct_swift'] ?? 'N/A') ?></small>
                            </td>
                            <td>
                                <span style="font-size: 13px; color: var(--text-dark);"><?= htmlspecialchars($result['acct_country'] ?? 'USA') ?></span>
                            </td>
                            <td style="font-size: 13px; color: var(--text-muted);">
                                <?php
                                    $dt = strtotime($result['createdAt'] ?? 'now');
                                    echo date('M d, Y', $dt) . '<br><small>' . date('h:i A', $dt) . '</small>';
                                ?>
                            </td>
                            <td>
                                <?php
                                if ($result['wire_status'] == 0) {
                                    echo '<span style="background: rgba(255, 193, 7, 0.15); color: #856404; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;"><i class="fas fa-clock"></i> In Progress</span>';
                                } elseif ($result['wire_status'] == 1) {
                                    echo '<span style="background: rgba(40, 167, 69, 0.15); color: #28a745; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;"><i class="fas fa-check-circle"></i> Completed</span>';
                                } elseif ($result['wire_status'] == 2) {
                                    echo '<span style="background: rgba(220, 53, 69, 0.15); color: #dc3545; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;"><i class="fas fa-pause-circle"></i> On Hold</span>';
                                } elseif ($result['wire_status'] == 3) {
                                    echo '<span style="background: rgba(108, 117, 125, 0.15); color: #6c757d; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;"><i class="fas fa-times-circle"></i> Cancelled</span>';
                                }
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                    
                    <?php if (!$hasTransactions): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 60px 20px;">
                                <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(16, 64, 66, 0.05); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px;">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">No Wire Transfers Recorded</h3>
                                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">You have not initiated any wire transfer orders on this account.</p>
                                <a href="./wire-transfer.php" class="btn-primary" style="padding: 10px 22px; font-size: 13px; font-weight: 700; border-radius: 8px; text-decoration: none;">Send Wire Transfer</a>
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
    const statusFilter = document.getElementById('wire-status-filter');
    const searchInput = document.getElementById('search-input');
    const table = document.getElementById('wireTable');
    
    function filterWireRows() {
        const statusVal = statusFilter.value.toLowerCase();
        const searchVal = searchInput.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            if (row.cells.length < 8) return;
            const refText = row.cells[1].textContent.toLowerCase();
            const partyText = row.cells[3].textContent.toLowerCase();
            const statusText = row.cells[7].textContent.toLowerCase();
            
            const matchesStatus = (statusVal === 'all') || statusText.includes(statusVal);
            const matchesSearch = !searchVal || refText.includes(searchVal) || partyText.includes(searchVal);
            
            row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
        });
    }
    
    if (statusFilter) statusFilter.addEventListener('change', filterWireRows);
    if (searchInput) searchInput.addEventListener('input', filterWireRows);
});
</script>

<?php
include_once("layouts/footer.php");
?>

