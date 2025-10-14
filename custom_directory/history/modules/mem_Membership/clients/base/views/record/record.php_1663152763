<?php
$module_name = 'mem_Membership';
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
                'acl_module' => 'mem_Membership',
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
              10 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:reload_membership:click',
                'name' => 'reload_membership',
                'label' => 'Reload MemberShip',
                'acl_action' => 'view',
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
                'name' => 'brand_select_c',
                'label' => 'LBL_BRAND_SELECT',
              ),
              1 => 
              array (
              ),
              2 => 
              array (
                'name' => 'membership_id',
                'label' => 'LBL_MEMBERSHIP_ID',
              ),
              3 => 
              array (
                'name' => 'membership_id_range_code',
                'label' => 'LBL_MEMBERSHIP_ID_RANGE_CODE',
              ),
              4 => 
              array (
                'name' => 'mem_membership_leads_name',
              ),
              5 => 
              array (
              ),
              6 => 
              array (
                'name' => 'cover_status',
                'label' => 'LBL_COVER_STATUS',
              ),
              7 => 
              array (
                'name' => 'membership_frequency',
                'label' => 'LBL_MEMBERSHIP_FREQUENCY',
              ),
              8 => 
              array (
                'name' => 'join_date',
                'label' => 'LBL_JOIN_DATE',
              ),
              9 => 
              array (
                'name' => 'due_date',
                'label' => 'LBL_DUE_DATE',
              ),
              10 => 
              array (
                'name' => 'effective_date',
                'label' => 'LBL_EFFECTIVE_DATE',
              ),
              11 => 
              array (
                'name' => 'paid_to_date',
                'label' => 'LBL_PAID_TO_DATE',
              ),
              12 => 
              array (
                'name' => 'product_rate_code_c',
                'label' => 'LBL_PRODUCT_RATE_CODE',
              ),
              13 => 
              array (
                'name' => 'product_rate_code_desc_c',
                'label' => 'LBL_PRODUCT_RATE_CODE_DESC',
              ),
            ),
          ),
          2 => 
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
                'name' => 'isprospectivemembership_c',
                'label' => 'LBL_ISPROSPECTIVEMEMBERSHIP',
              ),
              1 => 
              array (
                'name' => 'frequencyeffectivedate_c',
                'label' => 'LBL_FREQUENCYEFFECTIVEDATE',
              ),
              2 => 
              array (
                'name' => 'isrebatedeclarationviewed_c',
                'label' => 'LBL_ISREBATEDECLARATIONVIEWED',
              ),
              3 => 
              array (
                'name' => 'rebatestatus_c',
                'label' => 'LBL_REBATESTATUS',
              ),
              4 => 
              array (
                'name' => 'rebatestatuseffectivedate_c',
                'label' => 'LBL_REBATESTATUSEFFECTIVEDATE',
              ),
              5 => 
              array (
                'name' => 'rebatepercentage_c',
                'label' => 'LBL_REBATEPERCENTAGE',
              ),
              6 => 
              array (
                'name' => 'concurrencytoken_c',
                'label' => 'LBL_CONCURRENCYTOKEN',
              ),
              7 => 
              array (
                'name' => 'home_address_street_c',
                'studio' => 'visible',
                'label' => 'LBL_HOME_ADDRESS_STREET',
              ),
              8 => 
              array (
                'name' => 'home_address_city_c',
                'label' => 'LBL_HOME_ADDRESS_CITY',
              ),
              9 => 
              array (
                'name' => 'home_address_postalcode_c',
                'label' => 'LBL_HOME_ADDRESS_POSTALCODE',
              ),
              10 => 
              array (
                'name' => 'home_address_state_c',
                'label' => 'LBL_HOME_ADDRESS_STATE',
              ),
              11 => 
              array (
                'name' => 'home_address_country_c',
                'label' => 'LBL_HOME_ADDRESS_COUNTRY',
              ),
              12 => 
              array (
                'name' => 'ishomeaddressactive_c',
                'label' => 'LBL_ISHOMEADDRESSACTIVE',
              ),
              13 => 
              array (
                'name' => 'home_address_effective_date_c',
                'label' => 'LBL_HOME_ADDRESS_EFFECTIVE_DATE',
              ),
              14 => 
              array (
                'name' => 'postal_address_street_c',
                'studio' => 'visible',
                'label' => 'LBL_POSTAL_ADDRESS_STREET',
              ),
              15 => 
              array (
                'name' => 'postal_address_city_c',
                'label' => 'LBL_POSTAL_ADDRESS_CITY',
              ),
              16 => 
              array (
                'name' => 'postal_address_postalcode_c',
                'label' => 'LBL_POSTAL_ADDRESS_POSTALCODE',
              ),
              17 => 
              array (
                'name' => 'postal_address_state_c',
                'label' => 'LBL_POSTAL_ADDRESS_STATE',
              ),
              18 => 
              array (
                'name' => 'postal_address_country_c',
                'label' => 'LBL_POSTAL_ADDRESS_COUNTRY',
              ),
              19 => 
              array (
                'name' => 'post_address_effective_date_c',
                'label' => 'LBL_POST_ADDRESS_EFFECTIVE_DATE',
              ),
              20 => 
              array (
                'name' => 'ispostaladdressactive_c',
                'label' => 'LBL_ISPOSTALADDRESSACTIVE',
              ),
              21 => 
              array (
                'name' => 'home_phone_c',
                'label' => 'LBL_HOME_PHONE',
              ),
              22 => 
              array (
                'name' => 'ishomephoneactive_c',
                'label' => 'LBL_ISHOMEPHONEACTIVE',
              ),
              23 => 
              array (
                'name' => 'home_phone_token_c',
                'label' => 'LBL_HOME_PHONE_TOKEN',
              ),
              24 => 
              array (
                'name' => 'work_phone_c',
                'label' => 'LBL_WORK_PHONE',
              ),
              25 => 
              array (
                'name' => 'work_phone_token_c',
                'label' => 'LBL_WORK_PHONE_TOKEN',
              ),
              26 => 
              array (
                'name' => 'isworkphoneactive_c',
                'label' => 'LBL_ISWORKPHONEACTIVE',
              ),
              27 => 
              array (
                'name' => 'mobile_phone_c',
                'label' => 'LBL_MOBILE_PHONE',
              ),
              28 => 
              array (
                'name' => 'ismobilephoneactive_c',
                'label' => 'LBL_ISMOBILEPHONEACTIVE',
              ),
              29 => 
              array (
                'name' => 'mobile_phone_token_c',
                'label' => 'LBL_MOBILE_PHONE_TOKEN',
              ),
              30 => 
              array (
                'name' => 'groupcode_c',
                'label' => 'LBL_GROUPCODE',
              ),
              31 => 
              array (
                'name' => 'groupcodeeffectivedate_c',
                'label' => 'LBL_GROUPCODEEFFECTIVEDATE',
              ),
              32 => 
              array (
                'name' => 'agentcode_c',
                'label' => 'LBL_AGENTCODE',
              ),
              33 => 
              array (
                'name' => 'agentcodeeffectivedate_c',
                'label' => 'LBL_AGENTCODEEFFECTIVEDATE',
              ),
              34 => 
              array (
                'name' => 'branchcode_c',
                'label' => 'LBL_BRANCHCODE',
              ),
              35 => 
              array (
                'name' => 'branchcodeeffectivedate_c',
                'label' => 'LBL_BRANCHCODEEFFECTIVEDATE',
              ),
              36 => 
              array (
                'name' => 'sitecode_c',
                'label' => 'LBL_SITECODE',
              ),
              37 => 
              array (
                'name' => 'siteeffectivedate_c',
                'label' => 'LBL_SITEEFFECTIVEDATE',
              ),
              38 => 
              array (
                'name' => 'locationcode_c',
                'label' => 'LBL_LOCATIONCODE',
              ),
              39 => 
              array (
                'name' => 'custom_property_c',
                'studio' => 'visible',
                'label' => 'LBL_CUSTOM_PROPERTY',
              ),
              40 => 
              array (
                'name' => 'lastclaimid_c',
                'label' => 'LBL_LASTCLAIMID',
                'span' => 12,
              ),
              41 => 
              array (
                'name' => 'lastclaimreceivedate_c',
                'label' => 'LBL_LASTCLAIMRECEIVEDATE',
              ),
              42 => 
              array (
                'name' => 'lastclaimstatuseffectivedate_c',
                'label' => 'LBL_LASTCLAIMSTATUSEFFECTIVEDATE',
              ),
              43 => 
              array (
                'name' => 'lastclaimstatuscode_c',
                'label' => 'LBL_LASTCLAIMSTATUSCODE',
              ),
              44 => 
              array (
                'name' => 'lastcontributionreceiptid_c',
                'label' => 'LBL_LASTCONTRIBUTIONRECEIPTID',
              ),
              45 => 
              array (
                'name' => 'lastcontributionprcesseddate_c',
                'label' => 'LBL_LASTCONTRIBUTIONPRCESSEDDATE',
              ),
              46 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'lastcontributionreceiptamt_c',
                'label' => 'LBL_LASTCONTRIBUTIONRECEIPTAMT',
              ),
              47 => 
              array (
                'name' => 'lastcontributionrceiveddate_c',
                'label' => 'LBL_LASTCONTRIBUTIONRCEIVEDDATE',
              ),
              48 => 
              array (
              ),
            ),
          ),
          3 => 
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
                'name' => 'flg_trigger_rebate_c',
                'label' => 'LBL_FLG_TRIGGER_REBATE',
              ),
              1 => 
              array (
                'name' => 'flg_rebate_process_status_c',
                'label' => 'LBL_FLG_REBATE_PROCESS_STATUS_C',
              ),
              2 => 
              array (
                'name' => 'send_visa_sms_c',
                'label' => 'LBL_SEND_VISA_SMS',
              ),
              3 => 
              array (
                'name' => 'rebate_homeaddres_city_c',
                'label' => 'LBL_REBATE_HOMEADDRES_CITY',
              ),
              4 => 
              array (
                'name' => 'rebate_first_name_c',
                'label' => 'LBL_REBATE_FIRST_NAME',
              ),
              5 => 
              array (
                'name' => 'rebate_last_name_c',
                'label' => 'LBL_REBATE_LAST_NAME',
              ),
              6 => 
              array (
                'name' => 'rebate_homeaddres_street_c',
                'studio' => 'visible',
                'label' => 'LBL_REBATE_HOMEADDRES_STREET',
              ),
              7 => 
              array (
              ),
              8 => 
              array (
                'name' => 'rebate_homeaddres_state_c',
                'label' => 'LBL_REBATE_HOMEADDRES_STATE',
              ),
              9 => 
              array (
                'name' => 'rebate_homeaddres_postalcode_c',
                'label' => 'LBL_REBATE_HOMEADDRES_POSTALCODE',
              ),
              10 => 
              array (
                'name' => 'rebate_homeaddres_country_c',
                'label' => 'LBL_REBATE_HOMEADDRES_COUNTRY',
              ),
              11 => 
              array (
              ),
              12 => 
              array (
                'name' => 'rebate_postaddres_street_c',
                'studio' => 'visible',
                'label' => 'LBL_REBATE_POSTADDRES_STREET',
              ),
              13 => 
              array (
                'name' => 'rebate_postaddres_city_c',
                'label' => 'LBL_REBATE_POSTADDRES_CITY',
              ),
              14 => 
              array (
                'name' => 'rebate_postaddres_state_c',
                'label' => 'LBL_REBATE_POSTADDRES_STATE',
              ),
              15 => 
              array (
                'name' => 'rebate_postaddres_postalcode_c',
                'label' => 'LBL_REBATE_POSTADDRES_POSTALCODE',
              ),
              16 => 
              array (
                'name' => 'rebate_postaddres_country_c',
                'label' => 'LBL_REBATE_POSTADDRES_COUNTRY',
              ),
              17 => 
              array (
              ),
              18 => 
              array (
                'name' => 'rebate_contact_num_c',
                'label' => 'LBL_REBATE_CONTACT_NUM',
              ),
              19 => 
              array (
                'name' => 'rebate_gender_c',
                'label' => 'LBL_REBATE_GENDER',
              ),
              20 => 
              array (
                'name' => 'rebate_medicare_expiry_day_c',
                'label' => 'LBL_REBATE_MEDICARE_EXPIRY_DAY',
              ),
              21 => 
              array (
                'name' => 'rebate_medicarecardnum_c',
                'label' => 'LBL_REBATE_MEDICARECARDNUM',
              ),
              22 => 
              array (
                'name' => 'rebate_medicardexpirymonth_c',
                'label' => 'LBL_REBATE_MEDICARDEXPIRYMONTH',
              ),
              23 => 
              array (
                'name' => 'rebate_medicardexpiryyear_c',
                'label' => 'LBL_REBATE_MEDICARDEXPIRYYEAR',
              ),
              24 => 
              array (
              ),
              25 => 
              array (
                'name' => 'rebate_dob_c',
                'label' => 'LBL_REBATE_DOB',
              ),
              26 => 
              array (
                'name' => 'flg_rebate_followup_c',
                'label' => 'LBL_FLG_REBATE_FOLLOWUP',
              ),
              27 => 
              array (
              ),
            ),
          ),
          4 => 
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
                'name' => 'tag',
              ),
              1 => 
              array (
                'name' => 'nightly_process_check_c',
                'label' => 'LBL_NIGHTLY_PROCESS_CHECK',
              ),
              2 => 'assigned_user_name',
              3 => 'team_name',
              4 => 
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
              5 => 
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
              6 => 
              array (
                'name' => 'e5_email_address_c',
                'label' => 'LBL_E5_EMAIL_ADDRESS',
              ),
              7 => 
              array (
                'name' => 'nightly_process_status_c',
                'label' => 'LBL_NIGHTLY_PROCESS_STATUS',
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
