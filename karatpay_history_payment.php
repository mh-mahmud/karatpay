<?php
require_once ABSLPATHROOT . "library/kb_search_manager.php";
if (in_array('karatpay_surveillance_history_karatpay_payment', $ADMIN_ALL_ACCESS_ROLES)) {

    $signup_site_property = array(
        "input_option" => array(
            "0" => "Karatbars",
            "1" => "Karatgold"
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
                            SELECT d_hi.*, 
                                kds.kyc_status,
                                pr.orderid, 
                                pr.shipping_method,
                                pr.paid_amount,
                                pr.paid_time AS paid_date FROM ( SELECT 
                                hkp.id,
                                hkp.uid,
                                u.username,
                                u.sponsor,
                                u.email,
                                hkp.purchase_id,
                                hkp.trans_amount,
                                hkp.trans_reference,
                                hkp.trans_type,
                                hkp.trans_date,
                                hkp.transaction_id,
                                hkp.errorcode,
                                hkp.errormessage,
                                hkp.history_from,
                                ku.wallet_number,
                                hkp.site_option
                            FROM   
                                 history_karatpay_payment hkp,
                                 karatpay_users ku,
                                 users u
                            WHERE  
                                  u.uid = hkp.uid
                                  AND u.uid = ku.uid
                            ORDER BY hkp.id DESC) d_hi
                            LEFT JOIN 
                                purchase_request pr
                            ON 
                                d_hi.purchase_id = pr.id
                            LEFT JOIN 
                                kyc_docs_status kds
                            ON 
                                d_hi.uid = kds.uid
  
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
                        ),
                        "cell_customization" => array(
                            "method" => "setRowBackgroundColor",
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
                "site_option" => array(
                    "caption" => "Purchased Site",
                    "table_sorting" => "global",
                    "option" => array("0" => "Karatbars", "1" => "Karatgold")
                ),
                "sponsor" => array(
                    "table_sorting" => "global"
                ),
                "trans_reference" => array(
                    "caption" => "Trans Reference",
                    "show_html" => [
                        "html_tag" => "normal_link",
                        "html_onclick" => "karatpay_ref_pop(hparam_0)",
                        "html_title" => "hparam_0",
                        "html_attribute" => "data-toggle='modal' data-target='#modal-1'",
                        "html_params" => ["trans_reference"]
                    ]
                ),
                "transaction_id" => array(
                    "caption" => "Trans Id",
                    "table_sorting" => "global"
                ),
                "trans_type" => array(
                    "table_sorting" => "global"
                ),
                "trans_date" => array(
                    "table_sorting" => "global",
                    "custom_css" => "min-width: 150px;",
                    "is_date_format" => true,
                    "display_date" => "M d, Y H:i:s",
                    "order_by" => "desc"
                ),
                "paid_date" => array(
                    "table_sorting" => "global",
                    "is_date_format" => true,
                    "display_date" => "M d, Y H:i:s"
                ),
                "errorcode" => array(
                    "table_sorting" => "global",
                    "caption" => "Error Code",
                    "alignment" => "center",
                ),
                "errormessage" => array(
                    "caption" => "Error Message"
                ),
                "orderid" => array(
                    "caption" => "Order Id",
                    "alignment" => "center",
                    "onclick" => array("method" => "order_details", "modal" => true, "param" => array("orderid")),
                ),
                "product_name" => array(
                    "caption" => "Products",
                    "callback" => array("method" => "getProductName", "param" => array("orderid"))
                ),
                "shipping_method" => array(
                    "table_sorting" => "global",
                    "caption" => "Delivery Option",
                    "option" => array("" => "", "0" => "Shipping", "2" => "Storage")
                ),
                "kyc_status" => array(
                    "table_sorting" => "global",
                    "caption" => "KYC Status",
                    "alignment" => "center",
                    "option" => array("" => "Missing", "0" => "Missing", "1" => "Pending", "2" => "Approved", "3" => "Decline")
                ),
                "trans_amount" => array(
                    "caption" => "Trans Amount (Unv)",
                    "is_number_format" => true,
                    "table_sorting" => "global"
                ),
                "paid_amount" => array(
                    "table_sorting" => "global",
                    "caption" => "Paid Amount (€)",
                    "alignment" => "right",
                ),
                "invoice" => array(
                    "caption" => "Invoice",
                    "alignment" => "center",
                    "callback" => array("method" => "getPurchaseInvoice", "param" => array("purchase_id", "trans_type"))
                ),

            ),
            "search_column" => array(
                "username" => array(
                    "caption" => "Username",
                    "default" => true,
                    "is_requred" => 1,
                    "criteria" => array(
                        "exact" => "Exact"
                    )
                ),
                "site_option" => array(
                    'caption' => "Purchased Site",
                    "default" => true,
                    "is_static" => 1,
                    "option_property" => $signup_site_property
                ),
                "trans_reference" => array(
                    "is_requred" => 1,
                    "caption" => "Reference Id"
                ),
                "transaction_id" => array(
                    "is_requred" => 1,
                    "caption" => "Transaction Id"
                ),
                "sponsor" => array(
                    "is_requred" => 1,
                    "caption" => "Sponsor"
                ),
                "email" => array(
                    "is_requred" => 1,
                    "caption" => "Email"
                ),
                "errormessage" => array(
                    "caption" => "Error message"
                ),
                "trans_date" => array(
                    'caption' => "Date Range",
                    "is_requred" => 1,
                    "input_type" => KBConstant::DATE_INPUT,
                    "date_format" => KBConstant::YEAR_MONTH_DAY
                )
            ),
            "is_load_inital_data" => false,
            "no_record_msg" => "Search Above to find users",
            "cell_id" => "id",
        );
    $kbSearchManager = new KBSearchManager($config);
    $search_url = $kbSearchManager->getEditUrl();
    ?>
    <link rel="stylesheet" href="<?= $HOMEPAGE_ROOT; ?>/assets/css/admin/modal_popup.css"/>
    <div class="welcome">
        <div class="wel_cen"><h2>History Karatpay Payment</h2></div>
    </div>

    <?php
    $kbSearchManager->generateSearchHtml();
} else { ?>
    <br>
    <blockquote>
        You don't have access to this function. Access priviledges are set by your super admin.
    </blockquote>
<?php } ?>

<link rel="stylesheet" href="<?php echo $HOMEPAGE_ROOT ?>/assets/css/admin/surveillance.css">
<script src="<?php echo $HOMEPAGE_ROOT ?>/assets/js/admin/surveillance.js"></script>