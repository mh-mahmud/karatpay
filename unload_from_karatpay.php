<?php
require_once ABSLPATHROOT . "library/kb_search_manager.php";
if (in_array('karatpay_unload', $ADMIN_ALL_ACCESS_ROLES)) {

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
                "sql" => "SELECT * FROM (SELECT 
                                               ROUND(mt.grams_gold,2) AS grams_gold,
                                               mt.pay_date,
                                               mt.description,
                                               mt.uid,
                                               Concat(u.firstname, ' ', u.name) AS fullname,
                                               u.username,
                                               u.email,
                                               c.countryname
                                        FROM   metal_transactions mt,
                                               users u,
                                               country c
                                        WHERE  mt .purchase_type = " . KBConstant::KARATPAY_UNLOAD_WALLET_TYPE . "
                                               AND mt.uid = u.uid 
                                               AND u.country = c.countrycode
                                        ORDER BY mt.pay_date DESC) main",
                "sql_criteria" => array(
                    "keyword_type" => KBConstant::GENERAL_KEYWORD,
                    "keywords" => array()
                ),
            ),

            "global_callback" => array(
                "common" =>
                    array(
                        "table_summery" => [
                            "method" => "getTableSummaryCommon",
                            "is_requre_total_rows" => true,
                            "summery_column" => [
                                "grams_gold" => [
                                    "text" => "Total Grams Gold",
                                    "this_page_sum" => false,
                                    "total_sum" => true,
                                    "alignment" => "right"
                                ]
                            ],
                            "colspan" => "6"
                        ],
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
                    "table_sorting" => "global"
                ),
                "countryname" => array(
                    "caption" => "Country",
                    "table_sorting" => "global"
                ),
                "description" => array(
                    "table_sorting" => "global"
                ),
                "pay_date" => array(
                    "caption" => "Unload Date",
                    "custom_css" => "min-width:155px",
                    "alignment" => "center",
                    "display_date" => "M d, Y H:i:s",
                    "is_date_format" => true,
                    "table_sorting" => "global",
                    "order_by" => "desc",
                ),
                "grams_gold" => array(
                    "caption" => "Grams Gold",
                    "table_sorting" => "global",
                    "alignment" => "right",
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
                "pay_date" => array(
                    'caption' => "Unload Date",
                    "input_type" => KBConstant::DATE_INPUT,
                    "date_format" => KBConstant::YEAR_MONTH_DAY,
                    "default_value" => date("M 01, Y") . " to " . date("M d, Y"),
                ),
                "grams_gold" => array(
                    "caption" => "Grams Gold",
                    "is_compare_input" => true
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
        <div class="wel_cen"><h2>Unload from Karatpay</h2></div>
    </div>

    <?php
    $kbSearchManager->generateSearchHtml();
} else { ?>
    <br>
    <blockquote>
        You don't have access to this function. Access privileges are set by your super admin.
    </blockquote>
<?php } ?>
