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
                                dt.*, 
                                ke.error_no, 
                                ke.error_desc, 
                                ke.operation, 
                                ke.request_data 
                            FROM (
                                    SELECT 
                                        ku.uid,
                                        ku.last_action,
                                        Concat(u.firstname, ' ', u.name) AS fullname,
                                        u.username,
                                        u.email,
                                        c.countryname
                                    FROM   
                                        karatpay_users ku,
                                        users u,
                                        country c
                                    WHERE  
                                        ku.is_running = 1
                                        AND ku.uid = u.uid 
                                        AND u.country = c.countrycode
                            ) dt
                            LEFT JOIN (
                                SELECT 
                                    uid, operation, error_no, error_desc, request_data
                                FROM 
                                    karatpay_errors
                                WHERE 
                                    id IN (
                                        SELECT 
                                            MAX(id) 
                                        FROM 
                                            karatpay_errors 
                                        WHERE 
                                            operation = 'loadWallet' 
                                            OR operation = 'unloadWallet'
                                        GROUP BY uid
                                    )
                            ) ke
                            ON  
                                ke.uid = dt.uid
                            ORDER BY dt.last_action DESC) main",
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
                "fullname" => array(
                    "caption" => "Full Name",
                    "table_sorting" => "global"
                ),
                "email" => array(
                    "caption" => "Email",
                    "table_sorting" => "global"
                ),
                "countryname" => array(
                    "caption" => "Country",
                    "table_sorting" => "global"
                ),
                "operation" => array(
                    "caption" => "Operation",
                    "table_sorting" => "global"
                ),
                "error_no" => array(
                    "caption" => "Error Code",
                    "table_sorting" => "global"
                ),
                "error_desc" => array(
                    "caption" => "Error Details",
                    "table_sorting" => "global"
                ),
                "request_data" => array(
                    'show_hide_option' => array('min_length' => 40, "viewmore" => "", "viewless" => "Less"),
                    "table_sorting" => "global"
                ),
                "last_action" => array(
                    "caption" => "Last Action",
                    "custom_css" => "min-width:155px",
                    "alignment" => "center",
                    "display_date" => "M d, Y H:i:s",
                    "is_date_format" => true,
                    "table_sorting" => "global",
                    "order_by" => "desc",
                ),
                "action" => array(
                    "type" => "action",
                    "alignment" => "center",
                    "custom_css" => "min-width:100px",
                    "action_link" => array(
                        array(
                            "icon" => "fa fa-unlock-alt fa-2x",
                            "tooltip" => "Unlock Load to Karatpay",
                            "privilege" => array("karatpay_load_unload_failed", "unlock_load_to_karatpay"),
                            "onclick" => array("method" => "return confirmUnlock", "param" => array('uid', 'username'))
                        ),
                        array(
                            "icon" => "fa fa-line-chart fa-2x",
                            "tooltip" => "Transaction Overview",
                            "privilege" => array("report_transcationoverview"),
                            "link_url" => array(
                                "url" => "index.php?todo=karatpay_transaction_overview&uid=UID",
                                "url_replace" => array("UID" => "uid")
                            )
                        )
                    )
                )
            ),
            "search_column" => array(
                "username" => array(),
                "fullname" => array("caption" => "Full Name"),
                "email" => array("caption" => "Email"),
                "countryname" => array(
                    "caption" => "Country Name",
                    "option_property" => $country_option_property,
                ),
                "last_action" => array(
                    'caption' => "Last Action",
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
        <div class="wel_cen"><h2>Load / Unload Failed to Karatpay</h2></div>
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
    function confirmUnlock(obj, uid, username) {
        alertify.confirm('Are you sure want to active load wallet of this user', function (e) {
            if (e) {
                $.ajax({
                    url: rootPath + '/adminstats/route.php',
                    data: "ajax_page=ajax_karatpay&action=unlock_load_wallet&uid=" + uid + '&username=' + username,
                    dataType: 'text',
                    type: 'POST',
                    success: function (data) {
                        // if (data === 'ok') {
                        //
                        // }

                        location.reload(true);
                    }
                });
            }
        });

        return false;
    }
</script>