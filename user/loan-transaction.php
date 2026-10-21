<?php
$pageName = "Loan Transactions";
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
                <h1>Loan Application History</h1>
                <p>Track underwriting status, loan references, and disbursement updates for all credit requests.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="./loan.php" class="btn-primary" style="padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-plus-circle"></i> New Loan Request
                </a>
                <a href="javascript:window.print()" class="btn-secondary" style="background: #fff; color: var(--primary); border: 1.5px solid rgba(16, 64, 66, 0.2); padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa fa-print"></i> Print
                </a>
            </div>
        </div>

        <!-- Filter Controls -->
        <div class="filters-container">
            <div class="filter-group">
                <label for="loan-search">Search Reference</label>
                <input type="text" id="loan-search" placeholder="Filter by reference ID...">
            </div>
            <div class="filter-group">
                <label for="loan-status-filter">Application Status</label>
                <select id="loan-status-filter">
                    <option value="all">All Applications</option>
                    <option value="approved">Approved</option>
                    <option value="pending">Pending Review</option>
                    <option value="rejected">Declined</option>
                </select>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table class="table" id="loanTable">
                <thead>
                    <tr>
                        <th style="width: 60px;">S/N</th>
                        <th>Transaction ID</th>
                        <th>Principal Amount</th>
                        <th>Purpose / Remarks</th>
                        <th>Underwriting Status</th>
                        <th>Date &amp; Time</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql2 = "SELECT * FROM loan WHERE acct_id = :acct_id ORDER BY created_at DESC, loan_id DESC";
                    $wire = $conn->prepare($sql2);
                    $wire->execute(['acct_id' => $acct_id]);

                    $sn = 1;
                    if($wire->rowCount() > 0) {
                        while ($result = $wire->fetch(PDO::FETCH_ASSOC)) {
                            $transStatus = loanModalStatus($result);
                            ?>
                            <tr>
                                <td style="color: var(--text-muted); font-size: 13px;"><?= $sn++ ?></td>
                                <td>
                                    <strong style="color: var(--primary); font-family: monospace; font-size: 14px;"><?= htmlspecialchars($result['loan_reference_id']) ?></strong>
                                </td>
                                <td>
                                    <span style="font-weight: 700; color: var(--primary); font-size: 15px;"><?= $currency . number_format($result['amount'], 2) ?></span>
                                </td>
                                <td>
                                    <span style="color: var(--text-dark); font-size: 13px; max-width: 250px; display: inline-block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= htmlspecialchars($result['loan_remarks']) ?>
                                    </span>
                                </td>
                                <td><?= $transStatus ?></td>
                                <td style="font-size: 13px; color: var(--text-muted);">
                                    <?php
                                        $dt = strtotime($result['created_at'] ?? 'now');
                                        echo date('M d, Y', $dt) . '<br><small>' . date('h:i A', $dt) . '</small>';
                                    ?>
                                </td>
                                <td style="text-align: right;">
                                    <a href="./viewloantrans.php?id=<?= urlencode($result['loan_reference_id']) ?>" class="btn-primary" style="padding: 6px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fas fa-eye"></i> Details
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 60px 20px;">
                                <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(16, 64, 66, 0.05); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px;">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </div>
                                <h3 style="font-size: 18px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">No Loan Applications Found</h3>
                                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">You have not applied for any financing or credit facilities yet.</p>
                                <a href="./loan.php" class="btn-primary" style="padding: 10px 22px; font-size: 13px; font-weight: 700; border-radius: 8px; text-decoration: none;">Apply For A Loan</a>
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
    const statusFilter = document.getElementById('loan-status-filter');
    const searchInput = document.getElementById('loan-search');
    const table = document.getElementById('loanTable');
    
    function filterLoans() {
        const statusVal = statusFilter.value.toLowerCase();
        const searchVal = searchInput.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            if (row.cells.length < 7) return; // skip empty state
            const refText = row.cells[1].textContent.toLowerCase();
            const statusText = row.cells[4].textContent.toLowerCase();
            
            const matchesStatus = (statusVal === 'all') || statusText.includes(statusVal);
            const matchesSearch = !searchVal || refText.includes(searchVal);
            
            row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
        });
    }
    
    if (statusFilter) statusFilter.addEventListener('change', filterLoans);
    if (searchInput) searchInput.addEventListener('input', filterLoans);
});
</script>

<?php
include_once("layouts/footer.php");
?>

