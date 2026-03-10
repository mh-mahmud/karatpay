<?php if (!defined('ABSLPATHROOT')) exit('No direct script access allowed');

require_once ABSLPATHROOT . 'models/users.php';
require_once ABSLPATHROOT . 'models/metal_account.php';
require_once ABSLPATHROOT . 'models/karatpay_errors.php';
require_once ABSLPATHROOT . 'models/karatpay_users.php';
require_once ABSLPATHROOT . 'models/double_loads_karatpay.php';
require_once ABSLPATHROOT . 'library/kb_karatpay.php';

$userModel = new User();
$metalAccount = new MetalAccount();
$karatpayErrors = new KaratpayErrors();
$karatpayUsers = new KaratpayUsers();
$doubleLoadsKaratpay = new DoubleLoadsKaratpay();
$kbKaratpay = new KBKaratpay();

$action = '';
if (isset($_REQUEST['action'])) {
    $action = $_REQUEST['action'];
}

if ($action == 'unlock_load_wallet' && !empty($_POST['uid']) && !empty($_POST['username'])) {
    $karatpayUsers->save(['is_running' => 0], ['uid' => $_POST['uid']]);

    $_SESSION['flash_message_success'] = 'User: ' . $_POST['username'] . ' unlocked successfully';
    echo 'ok';
}

if ($action == 'karatpay_view_transaction' && !empty($_POST['uid'])) {
    $uid = trim($_POST['uid']);

    if (!empty($_POST['search_date'])) {
        $search_date = explode(" to ", $_POST['search_date']);
        $start_date = date("Y-m-d", strtotime($search_date[0]));
        $end_date = date("Y-m-d", strtotime($search_date[1]));
    } else {
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-d');
    }

    // fetch metal account gold
    $metal_line = $metalAccount->get(['uid' => $uid]);
    $cashgold = $metal_line['cashgold'];

    // get total previous gold by date
    $prevGold = $kbKaratpay->getKaratpayPreviousGold($uid, $start_date);

    // fetch all transaction details
    $results = $kbKaratpay->getTranscationDetails($uid, $start_date, $end_date, $prevGold);
    $dataTable = $results['dataTable'];
    $total_amount = $results['total_amount'];
    $undelivered_gold = $results['undelivered_gold'];
    $delivered_gold = $results['delivered_gold'];
    $updatedPrevGold = $results['prevGold'];
    ?>

    <div>
        <p class="pull-right">Previous Cashgold: <strong><?php echo round($prevGold, 3); ?>g</strong></p>
        <div class="clearfix"></div>
    </div>
    <div class="clearfix"></div>

    <table id="transaction_overview" class="table table-striped">
        <tr>
            <td width="100">Date</td>
            <td>Products</td>
            <td align="right">Amount(&euro;)</td>
            <td align="right">Purchased(g)</td>
            <td align="right">Delivered(g)</td>
            <td align="right">Your Gold(g)</td>
        </tr>
        <?php for ($i = 0, $n = count($dataTable); $i < $n; $i++): ?>
            <tr <?php echo(($i % 2 == 0) ? "class=evenrw" : ''); ?>>
                <td><?php echo $dataTable[$i]['pay_date']; ?></td>
                <td><?php echo $dataTable[$i]['product_name']; ?></td>
                <td align="right"><?php echo $dataTable[$i]['amount']; ?></td>
                <td align="right">
                    <?php if ($dataTable[$i]['credit_grams_gold'] == '-') {
                        echo '-';
                    } else {
                        echo number_format($dataTable[$i]['credit_grams_gold'], 3);
                    }
                    ?>
                </td>
                <td align="right">
                    <?php if ($dataTable[$i]['debit_grams_gold'] == '-') {
                        echo '-';
                    } else {
                        echo number_format($dataTable[$i]['debit_grams_gold'], 3);
                    }
                    ?>
                </td>
                <td align="right">
                    <?php if ($dataTable[$i]['cumulative_sum'] == '-') {
                        echo '0.000';
                    } else {
                        echo number_format($dataTable[$i]['cumulative_sum'], 3);
                    }
                    ?>
                </td>
            </tr>
        <?php endfor; ?>

        <?php if (empty($dataTable)): ?>
            <!-- when there is no data -->
            <tr>
                <td colspan="6" align="center"><b>No Transaction Found</b></td>
            </tr>
        <?php endif; ?>

        <?php if (!empty($dataTable)): ?>
            <tr>
                <td colspan="2" align="center"><strong>Total</strong>&nbsp;&nbsp;</td>
                <td align="right"><strong><?php echo number_format($total_amount, 2) ?></strong></td>
                <td align="right"><strong><?php echo number_format($undelivered_gold, 3); ?></strong></td>
                <td align="right"><strong><?php echo number_format($delivered_gold, 3); ?></strong></td>
                <td align="right"><strong><?php echo number_format($updatedPrevGold, 3); ?></strong></td>
            </tr>
        <?php endif; ?>
    </table>
    <div class="clearfix"></div>

    <p class="pull-right">Your Current Cashgold: <strong><?php echo number_format($cashgold, 3); ?>g</strong></p>
    <div class="clearfix"></div>

<?php } ?>


<?php

if ($action == 'karatpay_double_load'
    && !empty($_POST['wallet'])
    && !empty($_POST['cashgold'])
) {
    $wallet = trim($_POST['wallet']);
    $cashgold = trim($_POST['cashgold']);

    $result = $doubleLoadsKaratpay->getAll([
        'wallet' => $wallet
    ]);

    ?>

    <table id="transaction_overview" class="table table-striped">
        <tr>
            <td width="100">Date</td>
            <td>wallet</td>
            <td align="right">cashgold (g)</td>
            <td align="right">Count</td>
            <td align="right">comment</td>
        </tr>

        <?php foreach ($result as $line) { ?>
            <tr <?php echo(($i % 2 == 0) ? "class=evenrw" : ''); ?>>
                <td><?php echo $line['time']; ?></td>
                <td><?php echo $line['wallet']; ?></td>
                <td align="right"><?php echo $line['cashgold']; ?></td>
                <td align="right"><?php echo $line['count']; ?></td>
                <td align="right"><?php echo $line['comment']; ?></td>
            </tr>
        <?php } ?>

        <?php if (empty($result)): ?>
            <!-- when there is no data -->
            <tr>
                <td colspan="6" align="center"><b>No Load Wallet Found</b></td>
            </tr>
        <?php endif; ?>
    </table>
    <div class="clearfix"></div>

    <?php

}
?>