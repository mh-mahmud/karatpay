<?php
require_once ABSLPATHROOT . "library/kb_search_manager.php";
if (in_array('karatpayregister_user', $ADMIN_ALL_ACCESS_ROLES)) {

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
    $config['search_criteria'] =
        array(
            "custom_sql" => array(
                "sql" => "SELECT * FROM (SELECT ukr.id,
                                   ukr.uid,
                                   Concat(ukr.firstname, ' ', ukr.NAME) AS fullname,
                                   ukr.address,
                                   ukr.city,
                                   IF(ukr.state = 'BLANK', '', ukr.state) AS state,
                                   ukr.zip,
                                   ukr.phone,
                                   ukr.email,
                                   c.countryname,
                                   ukr.created,
                                   ku.wallet_number,
                                   u.username
                            FROM   users_karatpay_register ukr,
                                   country c,
                                   karatpay_users ku,
                                   users u
                            WHERE  ukr.country = c.countrycode_numeric3
                                   AND ukr.uid = ku.uid
                                   AND u.uid = ukr.uid
                            ORDER BY ukr.id DESC) main",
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
                "wallet_number" => array(
                    "caption" => "Wallet Number",
                    "callback" => array("method" => "getKaratpayWalletNumber", "param" => array("wallet_number"))
                ),
                "email" => array(
                    "caption" => "Email",
                    "table_sorting" => "global",
                ),
                "phone" => array(
                    "caption" => "Phone",
                    "table_sorting" => "global"
                ),
                "address" => array(
                    "caption" => "Address",
                    "table_sorting" => "global",
                    "custom_css" => "min-width:140px",
                ),
                "countryname" => array(
                    "caption" => "Country",
                    "table_sorting" => "global",
                ),
                "city" => array(
                    "caption" => "City",
                    "table_sorting" => "global",
                ),
                "state" => array(
                    "caption" => "State",
                    "table_sorting" => "global",
                ),
                "zip" => array(
                    "caption" => "ZIP",
                    "table_sorting" => "global"
                ),
                "created" => array(
                    "caption" => "Registered Time",
                    "custom_css" => "min-width:150px",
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
                        array("icon" => "fa fa-bug fa-2x", "tooltip" => "View All Errors", "onclick" => array("method" => "return viewAllErrors", "param" => array('uid', 'username'), "modal" => 1)),
                        array("icon" => "fa fa-line-chart fa-2x", "tooltip" => "Transaction Overview", "privilege" => array("report_transcationoverview"), "link_url" => array("url" => "index.php?todo=karatpay_transaction_overview&uid=UID", "url_replace" => array("UID" => "uid")))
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
                "city" => array("caption" => "City"),
            ),
            "is_load_inital_data" => true,
            "no_record_msg" => "Search Above to find users",
            "cell_id" => "id",
        );
    $kbSearchManager = new KBSearchManager($config);
    $search_url = $kbSearchManager->getEditUrl();
    ?>
    <div class="welcome">
        <div class="wel_cen"><h2>Karatpay Registered Users</h2></div>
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
    function viewAllErrors(obj, uid, username)
    {
        viewDBConfig = {
            'search_criteria':{
                'custom_db_config':{
                    'karatpay_errors':{
                        'alias': 'ke',
                        'fields': ['error_no', 'error_desc', 'operation', 'created'],
                        'where': {'uid':uid}
                    }
                },
                'pagination': {
                    'show_pagination':'IFRAME'
                },
                'datatable':{
                    'serial_number':{
                        'caption':'S. No',
                        'alignment':'center',
                        'is_serial_number':true
                    },
                    'error_no':{
                        'caption':'Error Number'
                    },
                    'error_desc':{
                        'caption':'Error Description'
                    },
                    'operation':{
                        'caption':'Operation'
                    },
                    'created':{
                        'caption':'Error Time',
                        'alignment':'center',
                        'display_date':'M d, Y H:i:s',
                        'is_date_format':true
                    }
                },
                'search_column':{
                    'error_desc':{'caption':'Error Description'},
                    'error_no':{'caption':'Error Number'}
                },
                'is_load_inital_data':true,
                'no_record_msg':'There is no data',
                'cell_id':'id',
                'order_by':'ke.id desc'
            },
            'ajax_page':'common',
            'act':'view'
        };

        var pageTitle = 'View all errors for ' + username;
        loadAjaxIFrameContent(pageTitle, 1, "");

        return false;
    }

</script>