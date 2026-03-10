<?php if (!defined('ABSLPATHROOT')) exit('No direct script access allowed');

if (empty($_GET['uid'])) {
    redirect('index.php?todo=register_user');
}

$uid = $_GET['uid'];

$start_date = date('Y-m-01');
$end_date = date('Y-m-d');
$search_date = date("M d, Y", strtotime($start_date)) . " to " . date("M d, Y", strtotime($end_date))

?>

<link href="<?php echo $HOMEPAGE_ROOT; ?>/assets/css/daterangepicker-bs3.css" rel="stylesheet"/>
<script src="<?php echo $HOMEPAGE_ROOT; ?>/assets/js/moment.min.js" type="text/javascript"></script>
<script src="<?php echo $HOMEPAGE_ROOT; ?>/assets/js/daterangepicker.js" type="text/javascript"></script>
<script src="<?php echo $HOMEPAGE_ROOT; ?>/assets/js/datetime-moment.js" type="text/javascript"></script>

<div class="welcome2">
    <div class="wel_cen">
        Cashgold Transaction Overview
        <a href="<?php echo getBackUrl() ?>" class="btn btn-default btn-sm pull-right">
            <i class="fa  fa-reply"></i>
        </a>
    </div>
</div>
<br>

<ul class="simpletabs nav nav-tabs" role="tablist">
    <li id="li_tab1" class="active">
        <a style="cursor:pointer;">Gold Transaction</a>
    </li>
</ul>

<div class="tab_container table-responsive">

    <div class="alert alert-info fade in">
        <button type="button" class="close" data-dismiss="alert">×</button>
        <i class="fa fa-info-circle"></i>
        Cashgold Transaction Overview of
        <span id="msg_date_range"><?php echo $search_date; ?></span>
    </div>

    <div class="clearfix"></div>

    <div class="form-group">
        <label class="control-label-date">Date Search:</label>
        <input autocomplete="off" name="search_date" id="search_date" class="form-control valid-cls date-format-search"
               value="<?php echo $search_date; ?>" type="text">

        <form action="<?php echo $HOMEPAGE_ROOT ?>/reports.php?page=report&report_type=transaction_overview"
              method="post" id="pdf_generate"
              target="_blank" class="pull-right">
            <input type="hidden" name="search_daterange" id="search_daterange" value="<?php echo $search_date; ?>"/>
            <input type="hidden" name="uid" value="<?php echo $uid; ?>"/>
        </form>
    </div>

    <div class="clearfix"></div>
    <div id="dataTable"></div>
    <div class="clearfix"></div>
</div>

<style type="text/css">
    .daterangepicker.opensright .ranges, .daterangepicker.opensright .calendar, .daterangepicker.openscenter .ranges,
    .daterangepicker.openscenter .calendar {
        float: right !important;
    }

    .table-condensed thead > tr > th, .table-condensed tbody > tr > th, .table-condensed tfoot > tr > th,
    .table-condensed thead > tr > td, .table-condensed tbody > tr > td, .table-condensed tfoot > tr > td {
        padding: 3px !important;
    }

    .tab_container {
        min-height: 150px;
    }

    .date-format-search {
        width: 220px !important;
        float: left;
    }

    .control-label-date {
        float: left;
        font-weight: bold;
        text-align: right;
        margin: 8px 5px 0 0;
    }

    .pull-right {
        margin-bottom: 7px;
    }
</style>

<script>

    $(function () {
        viewTransactions(<?php echo $uid?>, '');
        dateRangePickerOnSearch(<?php echo $uid?>, '<?php echo $search_date;?>');
    });

    function dateRangePickerOnSearch(uid, date_val) {
        let selected_date = date_val.split(' to ');
        let start_date = moment(selected_date[0]);
        let end_date = moment(selected_date[1]);
        let searchDateObj = $('#search_date');

        searchDateObj.daterangepicker({
            format: 'MMM D, YYYY',
            startDate: start_date,
            endDate: end_date,
            showDropdowns: true,
            "opens": "center",
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'Last 3 Month': [moment().subtract(3, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        });

        searchDateObj.on('apply.daterangepicker', function (ev, picker) {
            let selected_search = moment(picker.startDate).format('MMM D, YYYY') + " to " + moment(picker.endDate).format('MMM D, YYYY');
            $('#search_date').val(selected_search);
            $('#search_daterange').val(selected_search);

            viewTransactions(uid, selected_search);
        });
    }

    function viewTransactions(uid, selected_search) {
        if (selected_search) {
            $('#msg_date_range').html(selected_search);
        }

        $('#dataTable').html('<div align="center" style="width:100%; float:left;"><img src="<?php echo $HOMEPAGE_ROOT; ?>/assets/images/ajax-loader-big.gif" border="0" align="absmiddle" /></div>');

        $.ajax({
            url: rootPath + '/adminstats/route.php',
            data: "ajax_page=ajax_karatpay&action=karatpay_view_transaction&uid=" +
                uid + '&search_date=' + selected_search,
            dataType: 'text',
            type: 'POST',
            success: function (data) {
                if (data) {
                    $('#dataTable').html(data);
                }
            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
            }
        });
        return false;
    }

</script>