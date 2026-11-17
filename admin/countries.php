<?php
include_once("./layout/header.php");
require './include/adminloginFunction.php';

$countries_error = '';
try {
    // Just to detect early whether the table exists
    $conn->query("SELECT 1 FROM countries LIMIT 1");
} catch (Exception $e) {
    $countries_error = 'Run <b>safe_update_banks_countries.sql</b> first to create the countries table.';
}

// ── ADD COUNTRY ─────────────────────────────────────────────────────────────
if (isset($_POST['country_save'])) {
    $country_name = trim($_POST['country_name']);
    $status       = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

    if ($country_name === '') {
        toast_alert('error', 'Country name is required');
    } else {
        try {
            $sql = "INSERT IGNORE INTO countries (country_name, status) VALUES (:country_name, :status)";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['country_name' => $country_name, 'status' => $status]);
            toast_alert('success', 'Country Added Successfully', 'Success');
        } catch (Exception $e) {
            toast_alert('error', 'Sorry, something went wrong adding the country');
        }
    }
}

// ── EDIT COUNTRY ────────────────────────────────────────────────────────────
if (isset($_POST['country_edit'])) {
    $country_id   = (int) $_POST['country_id'];
    $country_name = trim($_POST['country_name']);
    $status       = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

    if ($country_name === '') {
        toast_alert('error', 'Country name is required');
    } else {
        try {
            $sql = "UPDATE countries SET country_name = :country_name, status = :status WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['country_name' => $country_name, 'status' => $status, 'id' => $country_id]);
            toast_alert('success', 'Country Updated Successfully', 'Saved');
        } catch (Exception $e) {
            toast_alert('error', 'Sorry, something went wrong updating the country');
        }
    }
}

// ── DELETE COUNTRY ──────────────────────────────────────────────────────────
if (isset($_POST['delete_country'])) {
    $country_id = (int) $_POST['country_id'];
    try {
        $del = $conn->prepare("DELETE FROM countries WHERE id = :id");
        $del->execute(['id' => $country_id]);
        toast_alert('success', 'Country Deleted Successfully', 'Deleted');
    } catch (Exception $e) {
        toast_alert('error', 'Sorry, something went wrong deleting the country');
    }
    header("location:./countries.php");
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
                        <h3>Signup Countries</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mt-3">
                <button type="button" class="btn btn-primary mb-2 mr-2" data-toggle="modal" data-target="#addCountryModal" style="float:right">
                    Add Country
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
                                <th>Country Name</th>
                                <th>Status</th>
                                <th>Available At Signup</th>
                                <th>Date Added</th>
                                <th class="text-center dt-no-sorting">Action</th>
                                <th hidden></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            try {
                                $sql = "SELECT * FROM countries ORDER BY country_name";
                                $stmt = $conn->prepare($sql);
                                $stmt->execute();
                                $sn = 1;
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $is_active = ($row['status'] ?? 'active') === 'active';
                                    ?>
                                    <tr>
                                        <td><?= $sn++ ?></td>
                                        <td><?= htmlspecialchars($row['country_name']) ?></td>
                                        <td>
                                            <span class="badge <?= $is_active ? 'badge-success' : 'badge-secondary' ?>" style="text-transform:capitalize; padding:6px 12px; border-radius:20px;">
                                                <?= htmlspecialchars($row['status'] ?? 'active') ?>
                                            </span>
                                        </td>
                                        <td><?= $is_active ? 'Yes' : 'No (hidden from signup)' ?></td>
                                        <td><?= $row['created_at'] ?? '' ?></td>
                                        <td class="text-center">
                                            <a class="btn btn-primary edit-country"
                                               data-id="<?= $row['id'] ?>"
                                               data-name="<?= htmlspecialchars($row['country_name']) ?>"
                                               data-status="<?= htmlspecialchars($row['status'] ?? 'active') ?>">Edit</a>
                                        </td>
                                        <td>
                                            <form action="./countries.php" method="post">
                                                <input type="hidden" name="country_id" value="<?= $row['id'] ?>">
                                                <button class="btn btn-danger" name="delete_country" onclick="return confirm('Are you sure you want to delete this country? Users will no longer be able to select it at signup.')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x-circle text-white"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } catch (Exception $e) {
                                // table not created yet
                            }
                            ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th>S/N</th>
                                <th>Country Name</th>
                                <th>Status</th>
                                <th>Available At Signup</th>
                                <th>Date Added</th>
                                <th class="text-center dt-no-sorting">Action</th>
                                <th hidden></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ADD COUNTRY MODAL -->
            <div class="modal fade" id="addCountryModal" tabindex="-1" role="dialog" aria-labelledby="addCountryModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addCountryModalLabel">Add Country</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </button>
                        </div>
                        <form action="" method="post">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-11 mx-auto">
                                        <div class="form-group">
                                            <label>Country Name</label>
                                            <input type="text" class="form-control mb-4" name="country_name" placeholder="e.g. Ghana" value="" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control mb-4" name="status" required>
                                                <option value="active">Active (users can select at signup)</option>
                                                <option value="inactive">Inactive (hidden from signup)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                <button name="country_save" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- END ADD COUNTRY MODAL -->

            <!-- EDIT COUNTRY MODAL -->
            <div class="modal fade" id="editCountryModal" tabindex="-1" role="dialog" aria-labelledby="editCountryModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editCountryModalLabel">Edit Country</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </button>
                        </div>
                        <form action="" method="post">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-11 mx-auto">
                                        <div class="form-group">
                                            <label>Country Name</label>
                                            <input type="text" class="form-control mb-4" name="country_name" id="edit_country_name" placeholder="Country Name" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control mb-4" name="status" id="edit_country_status" required>
                                                <option value="active">Active (users can select at signup)</option>
                                                <option value="inactive">Inactive (hidden from signup)</option>
                                            </select>
                                        </div>
                                        <input type="hidden" name="country_id" id="edit_country_id">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Discard</button>
                                <button name="country_edit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- END EDIT COUNTRY MODAL -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.edit-country').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('edit_country_id').value     = btn.getAttribute('data-id');
                document.getElementById('edit_country_name').value   = btn.getAttribute('data-name');
                document.getElementById('edit_country_status').value = btn.getAttribute('data-status');
                jQuery('#editCountryModal').modal('show');
            });
        });
    });
</script>
<?php
include_once("./layout/footer.php");
?>
