<?php
require_once ABSLPATHROOT . "library/kb_search_manager.php";
if (in_array('karatpay_load_unload_failed', $ADMIN_ALL_ACCESS_ROLES)) {

    require_once ABSLPATHROOT . 'models/country.php';
    $countryObj = new Country();

    $countryList = $countryObj->getAll('', 'countryname', 'countryname ASC');
    $country_option = array();

    if (count($countryList) > 0) {
        foreach ($countryList as $list) {
            $country_option[$list['countryname']] = $list['countryname'];
        }
    }
    $country_option_property = array(
        "input_option" => $country_option,
        "input_property" => array(
            "class_name" => "option-change-3",
            "is_search_allow" => 1,
            "default_options" => array(
                "" => "Select Country"
            )
        )
    );

    $config['search_criteria'] =
        array(
            "custom_sql" => array(
                "sql" => "SELECT * FROM (
                            SELECT 
                                u.username,
                                kdl.time, 
                                kdl.wallet, 
                                kdl.cashgold, 
                                kdl.error_msg 
                            FROM double_loads_karatbars kdl
                            LEFT JOIN 
                                karatpay_users ku 
                            ON 
                                ku.wallet_number = kdl.wallet
                            LEFT JOIN 
                                users u 
                            ON 
                                u.uid = ku.uid
                            ORDER BY kdl.time DESC
                          ) main",
                "sql_criteria" => array(
                    "keyword_type" => KBConstant::GENERAL_KEYWORD,
                    "keywords" => array()
                ),
            ),
            "global_callback" => array(
                "common" =>
                    array(
                        "notification" => array(
                            "method" => "getGlobalNotificationMessage"
                        )
                    )
            ),
            "datatable" => array(
                "serial_number" => array(
                    "caption" => "S. No",
                    "alignment" => "center",
                    "header_class" => "text-center",
                    "is_serial_number" => true,
                    "custom_css" => "min-width:55px"
                ),
                "username" => array(
                    "caption" => "Username",
                    "table_sorting" => "global"
                ),
                "wallet" => array(
                    "caption" => "Account Id",
                    "table_sorting" => "global",
                    "callback" => array("method" => "getKaratpayDoubleLoad", "param" => array("wallet", "cashgold", "username"))
                ),
                "cashgold" => array(
                    "caption" => "Cashgold (gm)",
                    "alignment" => "right",
                    "header_class" => "text-right",
                    "table_sorting" => "global"
                ),
                "error_msg" => array(
                    "caption" => "Error Details",
                    "table_sorting" => "global",
                    'show_hide_option' => array('min_length' => 60, "viewmore" => "", "viewless" => "Less"),
                ),
                "time" => array(
                    "caption" => "Load Time",
                    "custom_css" => "min-width:155px",
                    "alignment" => "center",
                    "display_date" => "M d, Y H:i:s",
                    "is_date_format" => true,
                    "table_sorting" => "global",
                    "order_by" => "desc",
                )
            ),
            "search_column" => array(
                "username" => array(),
                "wallet" => array("caption" => "Account Id"),
                "time" => array(
                    'caption' => "Load Time",
                    "input_type" => KBConstant::DATE_INPUT,
                    "date_format" => KBConstant::YEAR_MONTH_DAY,
                    "default_value" => date("M 01, Y") . " to " . date("M d, Y"),
                )
            ),
            "is_load_inital_data" => true,
            "no_record_msg" => "Search Above to find users",
            "cell_id" => "id",
        );
    $kbSearchManager = new KBSearchManager($config);
    $search_url = $kbSearchManager->getEditUrl();
    ?>
    <div class="welcome">
        <div class="wel_cen"><h2>Double Loads</h2></div>
    </div>

    <?php
    $kbSearchManager->generateSearchHtml();
} else { ?>
    <br>
    <blockquote>
        You don't have access to this function. Access privileges are set by your super admin.
    </blockquote>
<?php } ?>

<script>
    function viewKaratpayDoubleLoad(wallet, cashgold) {
        $.ajax({
            type: "POST",
            url: rootPath + '/adminstats/route.php',
            data: {
                'ajax_page': 'ajax_karatpay',
                'action': 'karatpay_double_load',
                'wallet': wallet,
                'cashgold': cashgold
            },
            dataType: 'text',
            success: function (text) {
                $('.modal-content').attr('style', 'width: 800px !important');
                $(".modal-body").html('');
                $('.modal-title').html("Double Load: Wallet (" + wallet + ")");
                $('.modal-body').html(text);
            }
        });
    }
</script>