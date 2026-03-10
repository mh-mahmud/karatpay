<?php
require_once ABSLPATHROOT . "library/kb_search_manager.php";
if (in_array('karatpayregister_user', $ADMIN_ALL_ACCESS_ROLES)) {

    $status_option_property = array(
        "input_option" => array(
            "all" => "All",
            "0" => "Docs Missing",
            "1" => "Pending",
            "2" => "Approved",
            "3" => "Declined",
        ),
        "input_property" => array(
            "class_name" => "option-change",
            "is_search_allow" => 0,
            "default_selected" => "all"
        )
    );

    $active_status_option_property = array(
        "input_option" => array(
            "0" => "Inactive",
            "1" => "Active"
        ),
        "input_property" => array(
            "class_name" => "option-change",
            "is_search_allow" => 0,
            "default_options" => array(
                "" => "All"
            )
        )
    );

    $type_option_property = array(
        "input_option" => array(
            "status_update" => "Notification Active Status",
            "kyc_status" => "Notification KYC Status",
            "karatpay_purchase" => "Notification Karatpay Purchase"
        ),
        "input_property" => array(
            "class_name" => "option-change",
            "is_search_allow" => 0,
            "default_options" => array(
                "" => "All"
            )
        )
    );

    $config['search_criteria'] =
        array(
            "custom_sql" => array(
                "sql" => "SELECT * FROM (
                                SELECT * FROM history_karatpay WHERE {{COMPLAINCE_KYC_STATUS}}
                           ) main",
                "sql_criteria" => array(
                    "keyword_type" => KBConstant::CONDITIONAL_KEYWORD,
                    "conditional_keyword_column" => "kyc_status",
                    "custom_search_column" => array("kyc_status"),
                    "keywords" => array(
                        "all" => array(
                            'COMPLAINCE_KYC_STATUS' => " 1 "
                        ),
                        "0" => array(
                            'COMPLAINCE_KYC_STATUS' => " (kyc_status IS NULL || kyc_status = 0 )"
                        ),
                        "1" => array(
                            'COMPLAINCE_KYC_STATUS' => " (kyc_status = 1 )"
                        ),
                        "2" => array(
                            'COMPLAINCE_KYC_STATUS' => " (kyc_status = 2 )"
                        ),
                        "3" => array(
                            'COMPLAINCE_KYC_STATUS' => " (kyc_status = 3 )"
                        )
                    )
                )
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
                "type" => array(

                ),
                "security" => array(

                ),
                "active_status" => array(
                    "alignment" => "center",
                    "header_class" => "text-center"
                ),
                "quantity" => array(
                    "alignment" => "right",
                    "header_class" => "text-right"
                ),
                "product_id" => array(
                    "alignment" => "center",
                    "header_class" => "text-center"
                ),
                "kyc_status" => array(
                    "alignment" => "center",
                    "header_class" => "text-center"
                ),
                "poi_url" => array(

                ),
                "poa_url" => array(

                ),
                "error_message" => array(
                    "caption" => "Error Message"
                ),
                "datetime" => array(
                    "caption" => "Registered Time",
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
                "type" => array(
                    "option_property" => $type_option_property
                ),
                "active_status" => array(
                    "option_property" => $active_status_option_property
                ),
                "kyc_status" => array(
                    "option_property" => $status_option_property,
                    "caption" => "KYC Status"
                ),
                "datetime" => array(
                    "caption" => "Created Date",
                    "input_type" => KBConstant::DATE_INPUT
                ),
                "error_message" => array(
                    "caption" => "Error Message"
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
        <div class="wel_cen"><h2>History Karatpay</h2></div>
    </div>

    <?php
    $kbSearchManager->generateSearchHtml();
} else { ?>
    <br>
    <blockquote>
        You don't have access to this function. Access priviledges are set by your super admin.
    </blockquote>
<?php } ?>

<script>
    function viewAllErrors(obj, uid, username)
    {
        $(".modal-body").html('');
        $(".modal-header h3").html('View all errors for ' + username);
        $(".modal").fadeIn(1200);
        $('.modal-content').attr('style', 'width: 720px !important');

        $.ajax({
            url: rootPath + '/adminstats/route.php',
            data: "ajax_page=ajax_karatpay&action=karatpay_user_errors&uid=" + uid,
            dataType: 'text',
            type: 'POST',
            success: function (data) {
                if (data != '') {
                    $('.modal-body').html(data);
                }
            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
            }
        });
        return false;
    }
</script>