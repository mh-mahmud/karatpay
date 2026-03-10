<script src="<?= $HOMEPAGE_ROOT; ?>/assets/js/admin/logged_event.js" type="text/javascript"></script>
<?php
require_once ABSLPATHROOT . "library/kb_search_manager.php";
require_once ABSLPATHROOT . "models/karatpay_errors.php";
if (in_array('karatpayregister_user', $ADMIN_ALL_ACCESS_ROLES)) {

    $karatpayErrors = new KaratpayErrors();
    $status_option_property = array(
        "input_option" => array(
            "" => "All",
            "1" => "Enabled",
            "0" => "Disabled"
        ),
        "input_property" => array(
            "class_name" => "option-change",
            "is_search_allow" => 0,
            "default_selected" => "1",
        )
    );

    $error_list = $karatpayErrors->getKaratpayError();
    if (count($error_list)) {

        foreach ($error_list as $list) {
            $errors = explode(" ", $list['error_desc']);
            $error_text = "";
            if (count($errors)) {
                foreach ($errors as $error) {
                    if (strlen($error_text) > 13) {
                        continue;
                    }
                    $error_text = ($error_text == "") ? $error : $error_text . " " . $error;
                }
                $error_text = trim($error_text, '-');
                if (strlen($error_text) < strlen($list['error_desc'])) {
                    $error_text .= "...";
                }
            }
            $option_list[$list['error_no']] = $list['error_no'] . ":" . ucwords(strtolower($error_text));
        }
    }
    $karatpay_error_option_property = array(
        "input_option" => $option_list,
        "input_property" => array(
            "class_name" => "option-change-3",
            "is_search_allow" => 1,
            "default_options" => array(
                "" => "ALL Error"
            )
        )
    );

    $config['search_criteria'] =
        array(
            "custom_sql" => array(
                "sql" => "SELECT *
                        FROM   (SELECT 
                                    u.username,
                                    ke1.error_no, 
                                    ke1.error_desc, 
                                    ke2.*,
                                    req.request_uid 
                                FROM 
                                    karatpay_errors ke1
                                INNER JOIN (
                                    SELECT 
                                        uid, 
                                        MAX(created) AS error_date, 
                                        COUNT(uid) AS total_error 
                                    FROM 
                                        karatpay_errors 
                                    WHERE
                                        uid NOT IN (SELECT DISTINCT uid FROM karatpay_users)
                                        AND (operation = 'walletIssue' OR operation = 'updateWalletProfile')
                                    GROUP BY uid
                                ) ke2
                                ON
                                    ke1.uid = ke2.uid
                                    AND ke1.created = ke2.error_date
                                INNER JOIN
                                    users u
                                ON
                                    u.uid = ke2.uid
                                LEFT JOIN (
                                    SELECT 
                                        uid AS request_uid, 
                                        is_running
                                    FROM 
                                        karatpay_requests 
                                    WHERE
                                        uid NOT IN (SELECT DISTINCT uid FROM karatpay_users)
                                        AND api_name = 'walletIssue' 
                                        AND is_running = 1
                                    GROUP BY uid
                                ) req
                                ON
                                    ke1.uid = req.request_uid
                                ORDER BY
                                    error_date DESC) main_table",
                "sql_criteria" => array(
                    "keyword_type" => KBConstant::GENERAL_KEYWORD,
                    "keywords" => array()
                ),
            ),

            "global_callback" => array(
                "common" =>
                    array(
                        "notification" => array(
                            "method" => "getKaratpayNotificationMessage"
                        )
                    )
            ),
            "datatable" => array(
                "serial_number" => array(
                    "caption" => "S. No",
                    "is_serial_number" => true,
                    "alignment" => "center",
                    "header_class" => "text-center",
                    "custom_css" => "min-width:55px"
                ),
                "username" => array(
                    "caption" => "Username",
                    "table_sorting" => "global"
                ),
                "error_date" => array(
                    "is_date_format" => true,
                    "display_date" => "M d, Y H:i:s",
                    "caption" => "Error Time",
                    "table_sorting" => "global"
                ),
                "error_desc" => array(
                    "caption" => "Previous Errors",
                    "table_sorting" => "global",
                    "custom_css" => "min-width:200px",
                    "callback" => array("method" => "getKaratpayRegFailError", "param" => array("uid", "error_no", "error_desc", "total_error", "username"))
                ),
                "action" => array(
                    "type" => "action",
                    "caption" => "Action",
                    "alignment" => "left",
                    "show_html" => [
                        [
                            "html_tag" => "normal_link",
                            "html_onclick" => "regKaratpayFailedUser(hparam_0)",
                            "html_title" => "<i class='fa fa-user-plus fa-2x'></i>",
                            "html_class" => "tooltip_s",
                            "html_attribute" => "data-original-title='Register to Karatpay' rel='tooltip'",
                            "html_params" => ["uid", "request_uid"]
                        ],
                        [
                            "html_tag" => "normal_link",
                            "html_onclick" => "unlockKaratpayFailedUser(hparam_0)",
                            "html_title" => "<i class='fa fa-unlock-alt fa-2x'></i>",
                            "html_class" => "tooltip_s",
                            "html_attribute" => "data-original-title='Unlock to Register in Karatpay' rel='tooltip'",
                            "html_condition" => [['request_uid', '>', 0]],
                        ]
                    ]
                )
            ),
            "search_column" => array(
                "username" => array("default" => true),
                "error_no" => array("caption" => "Register Error", "option_property" => $karatpay_error_option_property),
                "error_date" => array("input_type" => KBConstant::DATE_INPUT)
            ),
            "is_load_inital_data" => true,
            "no_record_msg" => "Search Above to find users",
            "cell_id" => "id",
        );
    $kbSearchManager = new KBSearchManager($config);
    $search_url = $kbSearchManager->getEditUrl();
    ?>
    <div class="welcome">
        <div class="wel_cen"><h2>Karatpay Registration Failed</h2></div>
    </div>

    <?php
    $kbSearchManager->generateSearchHtml();
} else { ?>
    <br>
    <blockquote>
        You don't have access to this function. Access priviledges are set by your super admin.
    </blockquote>
<?php } ?>
