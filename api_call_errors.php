<?php
require_once ABSLPATHROOT . "library/kb_search_manager.php";
if (in_array('karatpay_api_call_errors', $ADMIN_ALL_ACCESS_ROLES)) {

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
                                    ke.uid,
                                    ke.error_no,
                                    ke.error_desc,
                                    ke.operation,
                                    ke.created,
                                    Concat(u.firstname, ' ', u.name) AS fullname,
                                    u.username,
                                    u.email,
                                    c.countryname
                              FROM   
                                    karatpay_errors ke,
                                    users u,
                                    country c
                              WHERE  
                                    ke.uid = u.uid 
                                    AND u.country = c.countrycode
                              ORDER BY ke.created DESC) main",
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
                "created" => array(
                    "caption" => "Created",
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
                "fullname" => array("caption" => "Full Name"),
                "email" => array("caption" => "Email"),
                "countryname" => array(
                    "caption" => "Country Name",
                    "option_property" => $country_option_property,
                ),
                "created" => array(
                    'caption' => "Created",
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
        <div class="wel_cen"><h2>API Errors from Karatpay</h2></div>
    </div>

    <?php
    $kbSearchManager->generateSearchHtml();
} else { ?>
    <br>
    <blockquote>
        You don't have access to this function. Access privileges are set by your super admin.
    </blockquote>
<?php } ?>