<?php
include_once("./layout/header.php");
require './include/adminloginFunction.php';

// ── Fetch active countries for the assignment dropdown ──────────────────────
$countries_list = [];
$countries_error = '';
try {
    $cstmt = $conn->prepare("SELECT id, country_name FROM countries WHERE status = 'active' ORDER BY country_name");
    $cstmt->execute();
    $countries_list = $cstmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $countries_error = 'Run <b>safe_update_banks_countries.sql</b> first to create the countries table.';
}
if (empty($countries_list)) {
    // Fallback so the admin can still work before running the SQL update
    $countries_list = [
        ['id' => 0, 'country_name' => 'United States of America'],
        ['id' => 0, 'country_name' => 'United Kingdom'],
        ['id' => 0, 'country_name' => 'Canada'],
        ['id' => 0, 'country_name' => 'Australia'],
    ];
}

// ── ADD BANK ────────────────────────────────────────────────────────────────
if (isset($_POST['bank_save'])) {
    $bank_name = trim($_POST['bank_name']);
    $country   = trim($_POST['country']);

    if ($bank_name === '' || $country === '') {
        toast_alert('error', 'Bank name and country are required');
    } else {
        try {
            $sql = "INSERT INTO list_banks (bank_name, country, city, st, cert, acquiring_institution, closing_date, updated_date)
                    VALUES (:bank_name, :country, :city, :st, :cert, :acquiring_institution, :closing_date, :updated_date)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'bank_name'             => $bank_name,
                'country'               => $country,
                'city'                  => 'N/A',
                'st'                    => 'N/A',
                'cert'                  => 'N/A',
                'acquiring_institution' => $bank_name, // displayed to users on the wire transfer form
                'closing_date'          => 'N/A',
                'updated_date'          => date('d-M-y'),
            ]);
            toast_alert('success', 'Bank Added Successfully', 'Success');
        } catch (Exception $e) {
            toast_alert('error', 'Sorry, something went wrong adding the bank');
        }
    }
}

// ── EDIT BANK ───────────────────────────────────────────────────────────────
if (isset($_POST['bank_edit'])) {
    $bank_id   = (int) $_POST['bank_id'];
    $bank_name = trim($_POST['bank_name']);
    $country   = trim($_POST['country']);

    if ($bank_name === '' || $country === '') {
        toast_alert('error', 'Bank name and country are required');
    } else {
        try {
            $sql = "UPDATE list_banks SET bank_name = :bank_name, country = :country, acquiring_institution = :acquiring_institution WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'bank_name'             => $bank_name,
                'country'               => $country,
                'acquiring_institution' => $bank_name,
                'id'                    => $bank_id,
            ]);
            toast_alert('success', 'Bank Updated Successfully', 'Saved');
        } catch (Exception $e) {
            toast_alert('error', 'Sorry, something went wrong updating the bank');
        }
    }
}

// ── DELETE BANK ─────────────────────────────────────────────────────────────
if (isset($_POST['delete_bank'])) {
    $bank_id = (int) $_POST['bank_id'];
    try {
        $del = $conn->prepare("DELETE FROM list_banks WHERE id = :id");
        $del->execute(['id' => $bank_id]);
        toast_alert('success', 'Bank Deleted Successfully', 'Deleted');
    } catch (Exception $e) {
        toast_alert('error', 'Sorry, something went wrong deleting the bank');
    }
    header("location:./banks.php");
    exit;
}
?>

<!--  BEGIN CONTENT AREA  -->
<div id="content" class="main-content">
    <div class="layout-px-spacing">

        <div class="row">
            <div class="col-md-6">
                <div class="page-header">
                    <div class="page-title">
                        <h3>Banks List</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mt-3">
                <button type="button" class="btn btn-primary mb-2 mr-2" data-toggle="modal" data-target="#addBankModal" style="float:right">
                    Add Bank
                </button>
            </div>
        </div>

        <?php if ($countries_error !== ''): ?>
            <div class="alert alert-warning"><?= $countries_error ?></div>
        <?php endif; ?>

        <div class="row layout-top-spacing" id="cancel-row">

            <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
                <div class="widget-content widget-content-area br-6">
                    <div class="table-responsive mb-4 mt-4">
                        <table id="default-ordering" class="table table-hover" style="width:100%">
                            <thead>
                            <tr>
                                <th>S/N</th>
                                <th>Bank Name</th>
                                <th>Country</th>
                                <th class="text-center dt-no-sorting">Action</th>
                                <th hidden></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $sql = "SELECT * FROM list_banks ORDER BY bank_name";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute();
                            $sn = 1;
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $bank_id = $row['id'];
                                ?>
                                <tr>
                                    <td><?= $sn++ ?></td>
                                    <td><?= htmlspecialchars($row['bank_name']) ?></td>
                                    <td><?= htmlspecialchars($row['country'] ?? 'United States of America') ?></td>
                                    <td class="text-center">
                                        <a class="btn btn-primary edit-bank"
                                           data-id="<?= $bank_id ?>"
                                           data-name="<?= htmlspecialchars($row['bank_name']) ?>"
                                           data-country="<?= htmlspecialchars($row['country'] ?? 'United States of America') ?>">Edit</a>
                                    </td>
                                    <td>
                                        <form action="./banks.php" method="post">
                                            <input type="hidden" name="bank_id" value="<?= $bank_id ?>">
                                            <button class="btn btn-danger" name="delete_bank" onclick="return confirm('Are you sure you want to delete this bank?')">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x-circle text-white"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th>S/N</th>
                                <th>Bank Name</th>
                                <th>Country</th>
                                <th class="text-center dt-no-sorting">Action</th>
                                <th hidden></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ADD BANK MODAL -->
            <div class="modal fade" id="addBankModal" tabindex="-1" role="dialog" aria-labelledby="addBankModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addBankModalLabel">Add Bank</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </button>
                        </div>
                        <form action="" method="post">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-11 mx-auto">
                                        <div class="form-group">
                                            <label>Bank Name</label>
                                            <input type="text" class="form-control mb-4" name="bank_name" placeholder="e.g. JPMorgan Chase Bank" value="" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Assign Country</label>
                                            <select class="form-control mb-4" name="country" required>
                                                <option value="">Select Country</option>
                                                <?php foreach ($countries_list as $c): ?>
                                                    <option value="<?= htmlspecialchars($c['country_name']) ?>"><?= htmlspecialchars($c['country_name']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                <button name="bank_save" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- END ADD BANK MODAL -->

            <!-- EDIT BANK MODAL -->
            <div class="modal fade" id="editBankModal" tabindex="-1" role="dialog" aria-labelledby="editBankModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editBankModalLabel">Edit Bank</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </button>
                        </div>
                        <form action="" method="post">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-11 mx-auto">
                                        <div class="form-group">
                                            <label>Bank Name</label>
                                            <input type="text" class="form-control mb-4" name="bank_name" id="edit_bank_name" placeholder="Bank Name" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Assign Country</label>
                                            <select class="form-control mb-4" name="country" id="edit_bank_country" required>
                                                <option value="">Select Country</option>
                                                <?php foreach ($countries_list as $c): ?>
                                                    <option value="<?= htmlspecialchars($c['country_name']) ?>"><?= htmlspecialchars($c['country_name']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <input type="hidden" name="bank_id" id="edit_bank_id">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                <button name="bank_edit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- END EDIT BANK MODAL -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.edit-bank').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('edit_bank_id').value      = btn.getAttribute('data-id');
                document.getElementById('edit_bank_name').value    = btn.getAttribute('data-name');
                document.getElementById('edit_bank_country').value = btn.getAttribute('data-country');
                jQuery('#editBankModal').modal('show');
            });
        });
    });
</script>
<?php
include_once("./layout/footer.php");
?>
