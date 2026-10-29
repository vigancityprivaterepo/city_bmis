<?php
// Finance printouts: monthly collections and disbursements, and the yearly
// Statement of Fund Operation. Replaces printButton.php.
require __DIR__ . '/lib.php';

$monthNames = [1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

$txYears = [(int) date('Y')];
foreach (all_rows($db, 'SELECT DISTINCT YEAR(collection_date) AS y FROM finance_collection UNION SELECT DISTINCT YEAR(disbursement_date) FROM finance_disbursement') as $r) {
    $txYears[] = (int) $r['y'];
}
$txYears = array_unique($txYears);
rsort($txYears);

$budgetYears = array_map('intval', array_column(all_rows($db, 'SELECT income_year AS y FROM finance_fundoperation_incomeset
    UNION SELECT service_year FROM finance_fundoperation_psset UNION SELECT mooe_year FROM finance_fundoperation_mooeset
    UNION SELECT noe_year FROM finance_fundoperation_noeset ORDER BY y DESC'), 'y'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo finance_head('Finance reports'); ?>
</head>
<body>
    <div class="row g-3">
        <div class="col-lg-6">
            <form class="card shadow-sm h-100" action="printCollectionDisbursement.php" method="get" target="_blank">
                <div class="card-header"><i class="bi bi-cash-stack" aria-hidden="true"></i> Collections and disbursements</div>
                <div class="card-body">
                    <p class="text-secondary">Every collection and disbursement in one month, with totals and the balance.</p>
                    <div class="row g-2">
                        <div class="col-7">
                            <label class="form-label" for="txMonth">Month</label>
                            <select class="form-select" id="txMonth" name="month">
<?php foreach ($monthNames as $n => $name) { ?>
                                <option value="<?php echo sprintf('%02d', $n); ?>"<?php echo $n === (int) date('n') ? ' selected' : ''; ?>><?php echo $name; ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-5">
                            <label class="form-label" for="txYear">Year</label>
                            <select class="form-select" id="txYear" name="year">
<?php foreach ($txYears as $y) { ?>
                                <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
<?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-printer" aria-hidden="true"></i> Print</button>
                </div>
            </form>
        </div>
        <div class="col-lg-6">
            <form class="card shadow-sm h-100" action="printFundOperation.php" method="get" target="_blank">
                <div class="card-header"><i class="bi bi-journal-text" aria-hidden="true"></i> Statement of Fund Operation</div>
                <div class="card-body">
                    <p class="text-secondary">The yearly budget (Barangay Budget Preparation Form No. 454): income, personal services, MOOE and NOE.</p>
<?php if ($budgetYears) { ?>
                    <label class="form-label" for="foYear">Budget year</label>
                    <select class="form-select" id="foYear" name="year" style="max-width: 12rem">
<?php foreach ($budgetYears as $y) { ?>
                        <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
<?php } ?>
                    </select>
<?php } else { ?>
                    <p class="mb-0">No budget has been prepared yet. Set it up in <a href="Budget.php">Budget</a>.</p>
<?php } ?>
                </div>
<?php if ($budgetYears) { ?>
                <div class="card-footer bg-white border-0 pb-3">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-printer" aria-hidden="true"></i> Print</button>
                </div>
<?php } ?>
            </form>
        </div>
    </div>
</body>
</html>
