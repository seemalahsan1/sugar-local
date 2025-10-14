<?php
$module_name = 'BR_Brand';
$viewdefs[$module_name] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'record' => 
      array (
        'buttons' => 
        array (
          0 => 
          array (
            'type' => 'button',
            'name' => 'cancel_button',
            'label' => 'LBL_CANCEL_BUTTON_LABEL',
            'css_class' => 'btn-invisible btn-link',
            'showOn' => 'edit',
            'events' => 
            array (
              'click' => 'button:cancel_button:click',
            ),
          ),
          1 => 
          array (
            'type' => 'rowaction',
            'event' => 'button:save_button:click',
            'name' => 'save_button',
            'label' => 'LBL_SAVE_BUTTON_LABEL',
            'css_class' => 'btn btn-primary',
            'showOn' => 'edit',
            'acl_action' => 'edit',
          ),
          2 => 
          array (
            'type' => 'actiondropdown',
            'name' => 'main_dropdown',
            'primary' => true,
            'showOn' => 'view',
            'buttons' => 
            array (
              0 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:edit_button:click',
                'name' => 'edit_button',
                'label' => 'LBL_EDIT_BUTTON_LABEL',
                'acl_action' => 'edit',
              ),
              1 => 
              array (
                'type' => 'shareaction',
                'name' => 'share',
                'label' => 'LBL_RECORD_SHARE_BUTTON',
                'acl_action' => 'view',
              ),
              2 => 
              array (
                'type' => 'pdfaction',
                'name' => 'download-pdf',
                'label' => 'LBL_PDF_VIEW',
                'action' => 'download',
                'acl_action' => 'view',
              ),
              3 => 
              array (
                'type' => 'pdfaction',
                'name' => 'email-pdf',
                'label' => 'LBL_PDF_EMAIL',
                'action' => 'email',
                'acl_action' => 'view',
              ),
              4 => 
              array (
                'type' => 'divider',
              ),
              5 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:find_duplicates_button:click',
                'name' => 'find_duplicates_button',
                'label' => 'LBL_DUP_MERGE',
                'acl_action' => 'edit',
              ),
              6 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:duplicate_button:click',
                'name' => 'duplicate_button',
                'label' => 'LBL_DUPLICATE_BUTTON_LABEL',
                'acl_module' => 'BR_Brand',
                'acl_action' => 'create',
              ),
              7 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:audit_button:click',
                'name' => 'audit_button',
                'label' => 'LNK_VIEW_CHANGE_LOG',
                'acl_action' => 'view',
              ),
              8 => 
              array (
                'type' => 'divider',
              ),
              9 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:delete_button:click',
                'name' => 'delete_button',
                'label' => 'LBL_DELETE_BUTTON_LABEL',
                'acl_action' => 'delete',
              ),
            ),
          ),
          3 => 
          array (
            'name' => 'sidebar_toggle',
            'type' => 'sidebartoggle',
          ),
        ),
        'panels' => 
        array (
          0 => 
          array (
            'name' => 'panel_header',
            'label' => 'LBL_RECORD_HEADER',
            'header' => true,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'picture',
                'type' => 'avatar',
                'width' => 42,
                'height' => 42,
                'dismiss_label' => true,
                'readonly' => true,
              ),
              1 => 'name',
              2 => 
              array (
                'name' => 'favorite',
                'label' => 'LBL_FAVORITE',
                'type' => 'favorite',
                'readonly' => true,
                'dismiss_label' => true,
              ),
              3 => 
              array (
                'name' => 'follow',
                'label' => 'LBL_FOLLOW',
                'type' => 'follow',
                'readonly' => true,
                'dismiss_label' => true,
              ),
            ),
          ),
          1 => 
          array (
            'name' => 'panel_body',
            'label' => 'LBL_RECORD_BODY',
            'columns' => 2,
            'labelsOnTop' => true,
            'placeholders' => true,
            'newTab' => true,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'brand_c',
                'label' => 'LBL_BRAND',
              ),
              1 => 
              array (
                'name' => 'agentcode_c',
                'label' => 'LBL_AGENTCODE',
              ),
              2 => 
              array (
                'name' => 'brand_logo_url_c',
                'label' => 'LBL_BRAND_LOGO_URL',
              ),
              3 => 
              array (
                'name' => 'brand_image_c',
                'studio' => 'visible',
                'label' => 'LBL_BRAND_IMAGE',
              ),
              4 => 
              array (
                'name' => 'isprospectiveflag_c',
                'label' => 'LBL_ISPROSPECTIVEFLAG',
              ),
              5 => 
              array (
              ),
              6 => 
              array (
                'name' => 'username_c',
                'label' => 'LBL_USERNAME',
              ),
              7 => 
              array (
                'name' => 'password_c',
                'label' => 'LBL_PASSWORD',
              ),
              8 => 
              array (
                'name' => 'basic_c',
                'label' => 'LBL_BASIC',
              ),
              9 => 
              array (
                'name' => 'grant_type_c',
                'label' => 'LBL_GRANT_TYPE',
              ),
              10 => 
              array (
                'name' => 'client_id_c',
                'label' => 'LBL_CLIENT_ID',
              ),
              11 => 
              array (
                'name' => 'client_secret_c',
                'label' => 'LBL_CLIENT_SECRET',
              ),
              12 => 
              array (
                'name' => 'membershipgetbasic_c',
                'label' => 'LBL_MEMBERSHIPGETBASIC',
              ),
              13 => 
              array (
                'name' => 'partyid_c',
                'label' => 'LBL_PARTYID',
              ),
              14 => 
              array (
                'name' => 'getbsburl_c',
                'label' => 'LBL_GETBSBURL',
              ),
              15 => 
              array (
                'name' => 'getratequotes_c',
                'label' => 'LBL_GETRATEQUOTES',
              ),
              16 => 
              array (
                'name' => 'geteligibleproductrates_c',
                'label' => 'LBL_GETELIGIBLEPRODUCTRATES',
              ),
              17 => 
              array (
                'name' => 'gethealthfunds_c',
                'label' => 'LBL_GETHEALTHFUNDS',
              ),
              18 => 
              array (
                'name' => 'getmembershipclassurl_c',
                'label' => 'LBL_GETMEMBERSHIPCLASSURL',
              ),
              19 => 
              array (
                'name' => 'getgrouplisturl_c',
                'label' => 'LBL_GETGROUPLISTURL',
              ),
              20 => 
              array (
                'name' => 'getproductseturl_c',
                'label' => 'LBL_GETPRODUCTSETURL',
              ),
              21 => 
              array (
                'name' => 'getrelationshipurl_c',
                'label' => 'LBL_GETRELATIONSHIPURL',
              ),
              22 => 
              array (
                'name' => 'gettitleurl_c',
                'label' => 'LBL_GETTITLEURL',
              ),
              23 => 
              array (
                'name' => 'loginurl_c',
                'label' => 'LBL_LOGINURL',
              ),
              24 => 
              array (
                'name' => 'membershipidlength_c',
                'label' => 'LBL_MEMBERSHIPIDLENGTH',
              ),
              25 => 
              array (
                'name' => 'membershipidrangecode_c',
                'label' => 'LBL_MEMBERSHIPIDRANGECODE',
              ),
              26 => 
              array (
                'name' => 'multi_product_rate_code_c',
                'label' => 'LBL_MULTI_PRODUCT_RATE_CODE',
              ),
              27 => 
              array (
                'name' => 'multibrand_c',
                'label' => 'LBL_MULTIBRAND',
              ),
              28 => 
              array (
                'name' => 'ownhealthfundcode_c',
                'label' => 'LBL_OWNHEALTHFUNDCODE',
              ),
              29 => 
              array (
                'name' => 'postmembershipurl_c',
                'label' => 'LBL_POSTMEMBERSHIPURL',
              ),
              30 => 
              array (
                'name' => 'prev_health_fund_default_c',
                'label' => 'LBL_PREV_HEALTH_FUND_DEFAULT',
              ),
              31 => 
              array (
                'name' => 'getmembershipurl_c',
                'label' => 'LBL_GETMEMBERSHIPURL',
              ),
              32 => 
              array (
                'name' => 'getmembershipcommgrpurl_c',
                'label' => 'LBL_GETMEMBERSHIPCOMMGRPURL',
              ),
              33 => 
              array (
                'name' => 'getpersonalcommgrpurl_c',
                'label' => 'LBL_GETPERSONALCOMMGRPURL',
              ),
              34 => 
              array (
                'name' => 'retained_age_based_discount_c',
                'label' => 'LBL_RETAINED_AGE_BASED_DISCOUNT',
              ),
              35 => 
              array (
                'name' => 'abd_percentage_calculation_c',
                'label' => 'LBL_ABD_PERCENTAGE_CALCULATION',
              ),
              36 => 
              array (
                'name' => 'email_from_name_c',
                'label' => 'LBL_EMAIL_FROM_NAME',
              ),
              37 => 
              array (
                'name' => 'getcalculatelhc_c',
                'label' => 'LBL_GETCALCULATELHC',
              ),
              38 => 'assigned_user_name',
              39 => 'team_name',
              40 => 
              array (
                'name' => 'tag',
                'span' => 6,
              ),
              41 => 
              array (
                'span' => 6,
              ),
            ),
          ),
          2 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL3',
            'label' => 'LBL_RECORDVIEW_PANEL3',
            'columns' => 2,
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'future_effective_date_c',
                'label' => 'LBL_FUTURE_EFFECTIVE_DATE',
              ),
              1 => 
              array (
                'name' => 'product_rate_code_desc_sel_c',
                'label' => 'LBL_PRODUCT_RATE_CODE_DESC_SEL',
              ),
              2 => 
              array (
                'name' => 'file_import_directory_c',
                'label' => 'LBL_FILE_IMPORT_DIRECTORY_C',
              ),
              3 => 
              array (
              ),
            ),
          ),
          3 => 
          array (
            'newTab' => true,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL1',
            'label' => 'LBL_RECORDVIEW_PANEL1',
            'columns' => 2,
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'nab_client_id_c',
                'label' => 'LBL_NAB_CLIENT_ID',
              ),
              1 => 
              array (
                'name' => 'nab_xml_url_c',
                'label' => 'LBL_NAB_XML_URL',
              ),
              2 => 
              array (
                'name' => 'nab_client_pwd_c',
                'label' => 'LBL_NAB_CLIENT_PWD',
              ),
              3 => 
              array (
              ),
            ),
          ),
          4 => 
          array (
            'newTab' => true,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL2',
            'label' => 'LBL_RECORDVIEW_PANEL2',
            'columns' => 2,
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'ss_api_url_c',
                'label' => 'LBL_SS_API_URL',
              ),
              1 => 
              array (
                'name' => 'ss_key_c',
                'label' => 'LBL_SS_KEY',
              ),
              2 => 
              array (
                'name' => 'ss_webhook_url_c',
                'label' => 'LBL_SS_WEBHOOK_URL',
              ),
              3 => 
              array (
                'name' => 'ss_secret_c',
                'label' => 'LBL_SS_SECRET',
              ),
              4 => 
              array (
                'name' => 'ss_referral_url_c',
                'label' => 'LBL_SS_REFERRAL_URL',
                'span' => 12,
              ),
              5 => 
              array (
                'name' => 'ss_embedded_page_url_c',
                'label' => 'LBL_SS_EMBEDDED_PAGE_URL',
              ),
              6 => 
              array (
                'name' => 'ss_rebate_expiry_days_c',
                'label' => 'LBL_SS_REBATE_EXPIRY_DAYS',
              ),
              7 => 
              array (
                'name' => 'ss_delete_existing_notes_c',
                'label' => 'LBL_SS_DELETE_EXISTING_NOTES',
              ),
              8 => 
              array (
                'name' => 'update_lead_in_rebate_form_c',
                'label' => 'LBL_UPDATE_LEAD_IN_REBATE_FORM',
              ),
              9 => 
              array (
                'name' => 'ss_integration_logs_c',
                'label' => 'LBL_SS_INTEGRATION_LOGS',
              ),
              10 => 
              array (
                'name' => 'ss_log_directory_c',
                'label' => 'LBL_SS_LOG_DIRECTORY',
              ),
            ),
          ),
          5 => 
          array (
            'name' => 'panel_hidden',
            'label' => 'LBL_SHOW_MORE',
            'hide' => true,
            'columns' => 2,
            'labelsOnTop' => true,
            'placeholders' => true,
            'newTab' => true,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'description',
                'span' => 12,
              ),
              1 => 
              array (
                'name' => 'date_modified_by',
                'readonly' => true,
                'inline' => true,
                'type' => 'fieldset',
                'label' => 'LBL_DATE_MODIFIED',
                'fields' => 
                array (
                  0 => 
                  array (
                    'name' => 'date_modified',
                  ),
                  1 => 
                  array (
                    'type' => 'label',
                    'default_value' => 'LBL_BY',
                  ),
                  2 => 
                  array (
                    'name' => 'modified_by_name',
                  ),
                ),
              ),
              2 => 
              array (
                'name' => 'date_entered_by',
                'readonly' => true,
                'inline' => true,
                'type' => 'fieldset',
                'label' => 'LBL_DATE_ENTERED',
                'fields' => 
                array (
                  0 => 
                  array (
                    'name' => 'date_entered',
                  ),
                  1 => 
                  array (
                    'type' => 'label',
                    'default_value' => 'LBL_BY',
                  ),
                  2 => 
                  array (
                    'name' => 'created_by_name',
                  ),
                ),
              ),
            ),
          ),
        ),
        'templateMeta' => 
        array (
          'useTabs' => true,
        ),
      ),
    ),
  ),
);
