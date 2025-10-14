<?php
$viewdefs['Leads'] = 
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
                'type' => 'manage-subscription',
                'name' => 'manage_subscription_button',
                'label' => 'LBL_MANAGE_SUBSCRIPTIONS',
                'acl_action' => 'view',
              ),
              6 => 
              array (
                'type' => 'vcard',
                'name' => 'vcard_button',
                'label' => 'LBL_VCARD_DOWNLOAD',
                'acl_action' => 'view',
              ),
              7 => 
              array (
                'type' => 'divider',
              ),
              8 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:find_duplicates_button:click',
                'name' => 'find_duplicates_button',
                'label' => 'LBL_DUP_MERGE',
                'acl_action' => 'edit',
              ),
              9 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:duplicate_button:click',
                'name' => 'duplicate_button',
                'label' => 'LBL_DUPLICATE_BUTTON_LABEL',
                'acl_module' => 'Leads',
                'acl_action' => 'create',
              ),
              10 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:historical_summary_button:click',
                'name' => 'historical_summary_button',
                'label' => 'LBL_HISTORICAL_SUMMARY',
                'acl_action' => 'view',
              ),
              11 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:audit_button:click',
                'name' => 'audit_button',
                'label' => 'LNK_VIEW_CHANGE_LOG',
                'acl_action' => 'view',
              ),
              12 => 
              array (
                'type' => 'divider',
              ),
              13 => 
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
            'type' => 'button',
            'name' => 'convert_to_membership',
            'id' => 'convert_to_membership',
            'label' => 'Convert To Membership',
            'css_class' => 'btn btn-primary',
            'showOn' => 'view',
            'events' => 
            array (
              'click' => 'button:convert_to_membership:click',
            ),
          ),
          4 => 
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
            'header' => true,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'picture',
                'type' => 'avatar',
                'size' => 'large',
                'dismiss_label' => true,
              ),
              1 => 
              array (
                'type' => 'favorite',
              ),
              2 => 
              array (
                'type' => 'follow',
                'readonly' => true,
              ),
              3 => 
              array (
                'name' => 'converted',
                'type' => 'badge',
                'dismiss_label' => true,
                'readonly' => true,
                'related_fields' => 
                array (
                  0 => 'account_id',
                  1 => 'account_name',
                  2 => 'contact_id',
                  3 => 'contact_name',
                  4 => 'opportunity_id',
                  5 => 'opportunity_name',
                  6 => 'converted_opp_name',
                ),
              ),
              4 => 
              array (
                'name' => 'is_converted_c',
                'readonly' => true,
              ),
              5 => 
              array (
                'name' => 'name',
                'type' => 'fullname',
                'label' => 'LBL_NAME',
                'dismiss_label' => true,
                'fields' => 
                array (
                  0 => 
                  array (
                    'name' => 'salutation',
                    'type' => 'enum',
                    'enum_width' => 'auto',
                    'searchBarThreshold' => 7,
                  ),
                  1 => 'first_name',
                  2 => 'last_name',
                ),
              ),
            ),
          ),
          1 => 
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
                'name' => 'brand_select_c',
                'label' => 'LBL_BRAND_SELECT',
              ),
              1 => 
              array (
                'name' => 'badge_brand_c',
                'label' => 'LBL_BADGE_BRAND',
              ),
              2 => 
              array (
                'name' => 'lead_source',
              ),
              3 => 
              array (
                'name' => 'status',
                'type' => 'status',
              ),
              4 => 
              array (
              ),
              5 => 
              array (
                'name' => 'reason_join_not_join_c',
                'label' => 'LBL_REASON_JOIN_NOT_JOIN',
              ),
              6 => 
              array (
              ),
              7 => 
              array (
                'readonly' => false,
                'name' => 'ineligibility_reason_new_c',
                'label' => 'LBL_INELIGIBILITY_REASON_NEW_C',
              ),
              8 => 
              array (
              ),
              9 => 
              array (
                'readonly' => false,
                'name' => 'profession_type_c',
                'label' => 'LBL_PROFESSION_TYPE_C',
              ),
              10 => 
              array (
                'readonly' => false,
                'name' => 'lead_type_c',
                'label' => 'LBL_LEAD_TYPE',
              ),
              11 => 
              array (
                'readonly' => false,
                'name' => 'agent_lead_score_c',
                'label' => 'LBL_AGENT_LEAD_SCORE',
              ),
              12 => 
              array (
                'name' => 'elidgability_c',
                'label' => 'LBL_ELIDGABILITY',
              ),
              13 => 
              array (
                'name' => 'eligilibilty_detail_c',
                'label' => 'LBL_ELIGILIBILTY_DETAIL',
              ),
              14 => 
              array (
                'name' => 'avant_employee_number_c',
                'readonly' => false,
                'label' => 'LBL_AVANT_EMPLOYEE_NUMBER',
              ),
              15 => 
              array (
              ),
              16 => 
              array (
                'name' => 'pr_citizen_c',
                'label' => 'LBL_PR_CITIZEN',
              ),
              17 => 
              array (
                'name' => 'gender_c',
                'label' => 'LBL_GENDER',
              ),
              18 => 
              array (
                'name' => 'birthdate',
                'comment' => 'The birthdate of the contact',
                'label' => 'LBL_BIRTHDATE',
              ),
              19 => 
              array (
                'name' => 'age_c',
                'label' => 'LBL_AGE',
              ),
              20 => 
              array (
                'name' => 'phone_mobile',
              ),
              21 => 
              array (
                'name' => 'phone_work',
              ),
              22 => 
              array (
                'name' => 'email',
              ),
              23 => 
              array (
              ),
              24 => 
              array (
                'name' => 'primary_address',
                'type' => 'fieldset',
                'css_class' => 'address',
                'label' => 'LBL_PRIMARY_ADDRESS',
                'fields' => 
                array (
                  0 => 
                  array (
                    'name' => 'primary_address_street',
                    'css_class' => 'address_street',
                    'placeholder' => 'LBL_PRIMARY_ADDRESS_STREET',
                  ),
                  1 => 
                  array (
                    'name' => 'primary_address_city',
                    'css_class' => 'address_city',
                    'placeholder' => 'LBL_PRIMARY_ADDRESS_CITY',
                  ),
                  2 => 
                  array (
                    'name' => 'primary_address_state',
                    'css_class' => 'address_state',
                    'placeholder' => 'LBL_PRIMARY_ADDRESS_STATE',
                  ),
                  3 => 
                  array (
                    'name' => 'primary_address_postalcode',
                    'css_class' => 'address_zip',
                    'placeholder' => 'LBL_PRIMARY_ADDRESS_POSTALCODE',
                  ),
                  4 => 
                  array (
                    'name' => 'primary_address_country',
                    'css_class' => 'address_country',
                    'placeholder' => 'LBL_PRIMARY_ADDRESS_COUNTRY',
                  ),
                ),
              ),
              25 => 
              array (
                'name' => 'alt_address',
                'type' => 'fieldset',
                'css_class' => 'address',
                'label' => 'LBL_ALT_ADDRESS',
                'fields' => 
                array (
                  0 => 
                  array (
                    'name' => 'alt_address_street',
                    'css_class' => 'address_street',
                    'placeholder' => 'LBL_ALT_ADDRESS_STREET',
                  ),
                  1 => 
                  array (
                    'name' => 'alt_address_city',
                    'css_class' => 'address_city',
                    'placeholder' => 'LBL_ALT_ADDRESS_CITY',
                  ),
                  2 => 
                  array (
                    'name' => 'alt_address_state',
                    'css_class' => 'address_state',
                    'placeholder' => 'LBL_ALT_ADDRESS_STATE',
                  ),
                  3 => 
                  array (
                    'name' => 'alt_address_postalcode',
                    'css_class' => 'address_zip',
                    'placeholder' => 'LBL_ALT_ADDRESS_POSTALCODE',
                  ),
                  4 => 
                  array (
                    'name' => 'alt_address_country',
                    'css_class' => 'address_country',
                    'placeholder' => 'LBL_ALT_ADDRESS_COUNTRY',
                  ),
                  5 => 
                  array (
                    'name' => 'copy',
                    'label' => 'NTC_COPY_PRIMARY_ADDRESS',
                    'type' => 'copy',
                    'mapping' => 
                    array (
                      'primary_address_street' => 'alt_address_street',
                      'primary_address_city' => 'alt_address_city',
                      'primary_address_state' => 'alt_address_state',
                      'primary_address_postalcode' => 'alt_address_postalcode',
                      'primary_address_country' => 'alt_address_country',
                    ),
                  ),
                ),
              ),
              26 => 
              array (
                'name' => 'reason_for_call_c',
                'readonly' => false,
                'label' => 'LBL_REASON_FOR_CALL',
              ),
              27 => 
              array (
                'readonly' => false,
                'name' => 'important_services_c',
                'label' => 'LBL_IMPORTANT_SERVICES',
              ),
              28 => 
              array (
                'readonly' => false,
                'name' => 'contact_us_notes_c',
                'studio' => 'visible',
                'label' => 'LBL_CONTACT_US_NOTES_C',
              ),
              29 => 
              array (
                'name' => 'cover_notes_c',
                'studio' => 'visible',
                'label' => 'LBL_COVER_NOTES',
              ),
              30 => 
              array (
                'name' => 'decision_date_c',
                'readonly' => false,
                'label' => 'LBL_DECISION_DATE',
              ),
              31 => 
              array (
                'name' => 'hdyh_c',
                'label' => 'LBL_HDYH',
              ),
              32 => 
              array (
                'readonly' => false,
                'name' => 'have_claimed_c',
                'label' => 'LBL_HAVE_CLAIMED',
              ),
              33 => 
              array (
                'readonly' => false,
                'name' => 'have_oms_c',
                'label' => 'LBL_HAVE_OMS',
              ),
              34 => 
              array (
                'readonly' => false,
                'name' => 'date_of_event_c',
                'label' => 'LBL_DATE_OF_EVENT',
              ),
              35 => 
              array (
                'name' => 'event_name_c',
                'label' => 'LBL_EVENT_NAME',
              ),
              36 => 
              array (
                'name' => 'bdm_name_c',
                'label' => 'LBL_BDM_NAME',
              ),
              37 => 
              array (
                'name' => 'bdm_type_c',
                'label' => 'LBL_BDM_TYPE',
              ),
            ),
          ),
          2 => 
          array (
            'newTab' => true,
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
                'name' => 'previous_healthfund_c',
                'label' => 'LBL_PREVIOUS_HEALTHFUND',
              ),
              1 => 
              array (
                'name' => 'previous_healthfund_mem_id_c',
                'label' => 'LBL_PREVIOUS_HEALTHFUND_MEM_ID',
              ),
              2 => 
              array (
                'name' => 'previous_fund_transfer_c',
                'label' => 'LBL_PREVIOUS_FUND_TRANSFER',
              ),
              3 => 
              array (
                'name' => 'current_phi_c',
                'label' => 'LBL_CURRENT_PHI',
              ),
              4 => 
              array (
                'name' => 'colling_off_c',
                'label' => 'LBL_COLLING_OFF',
              ),
              5 => 
              array (
                'readonly' => false,
                'name' => 'retained_age_based_dis_age_c',
                'label' => 'LBL_RETAINED_AGE_BASED_DIS_AGE',
              ),
              6 => 
              array (
                'name' => 'since_31st_age_c',
                'label' => 'LBL_SINCE_31ST_AGE',
              ),
              7 => 
              array (
                'name' => 'lhc_percentage_c',
                'label' => 'LBL_LHC_PERCENTAGE',
              ),
            ),
          ),
          3 => 
          array (
            'newTab' => true,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL14',
            'label' => 'LBL_RECORDVIEW_PANEL14',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'medicare_card_type_c',
                'label' => 'LBL_MEDICARE_CARD_TYPE',
              ),
              1 => 
              array (
                'name' => 'all_people_hold_policy',
                'label' => 'LBL_ALL_PEOPLE_HOLD_POLICY',
              ),
              2 => 
              array (
                'name' => 'medicarecardnumber_c',
                'label' => 'LBL_MEDICARECARDNUMBER',
              ),
              3 => 
              array (
                'name' => 'medicarecardreferencenumber_c',
                'label' => 'LBL_MEDICARECARDREFERENCENUMBER',
              ),
              4 => 
              array (
                'name' => 'medicarecardexpirymonth_c',
                'label' => 'LBL_MEDICARECARDEXPIRYMONTH',
              ),
              5 => 
              array (
                'name' => 'medicarecardexpiryyear_c',
                'label' => 'LBL_MEDICARECARDEXPIRYYEAR',
              ),
              6 => 
              array (
                'name' => 'medicarecardgivenname_c',
                'label' => 'LBL_MEDICARECARDGIVENNAME',
              ),
              7 => 
              array (
                'name' => 'medicarecardmiddlename_c',
                'label' => 'LBL_MEDICARECARDMIDDLENAME',
              ),
              8 => 
              array (
                'name' => 'medicarecardsurname_c',
                'label' => 'LBL_MEDICARECARDSURNAME',
              ),
              9 => 
              array (
                'readonly' => false,
                'name' => 'medicare_expiry_day_c',
                'label' => 'LBL_MEDICARE_EXPIRY_DAY',
              ),
              10 => 
              array (
                'name' => 'is_rebate_applicant_c',
                'label' => 'LBL_IS_REBATE_APPLICANT',
              ),
              11 => 
              array (
              ),
              12 => 
              array (
                'readonly' => '1',
                'name' => 'rebate_script_c',
                'studio' => 'visible',
                'label' => 'LBL_REBATE_SCRIPT',
              ),
              13 => 
              array (
                'readonly' => '1',
                'name' => 'rebate_script2_c',
                'studio' => 'visible',
                'label' => 'LBL_REBATE_SCRIPT2_C',
              ),
            ),
          ),
          4 => 
          array (
            'newTab' => true,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL11',
            'label' => 'LBL_RECORDVIEW_PANEL11',
            'columns' => 2,
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'waiting_periods_c',
                'label' => 'LBL_WAITING_PERIODS',
                'span' => 12,
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'extras_waiting_periods_c',
                'label' => 'LBL_EXTRAS_WAITING_PERIODS',
                'span' => 12,
              ),
              2 => 
              array (
                'name' => 'exclusive_restrict_c',
                'label' => 'LBL_EXCLUSIVE_RESTRICT',
                'span' => 12,
              ),
              3 => 
              array (
                'name' => 'rebate_gap_scheme_c',
                'label' => 'LBL_REBATE_GAP_SCHEME',
                'span' => 12,
              ),
              4 => 
              array (
                'name' => 'lhc_c',
                'label' => 'LBL_LHC',
                'span' => 12,
              ),
              5 => 
              array (
                'name' => 'excess_c',
                'label' => 'LBL_EXCESS',
                'span' => 12,
              ),
            ),
          ),
          5 => 
          array (
            'newTab' => true,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL12',
            'label' => 'LBL_RECORDVIEW_PANEL12',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'avant_member_c',
                'label' => 'LBL_AVANT_MEMBER',
                'span' => 12,
              ),
              1 => 
              array (
                'name' => 'become_member_receive_info_c',
                'label' => 'LBL_BECOME_MEMBER_RECEIVE_INFO',
              ),
              2 => 
              array (
                'name' => 'member_receive_info_list_c',
                'label' => 'LBL_MEMBER_RECEIVE_INFO_LIST',
              ),
              3 => 
              array (
                'name' => 'avant_member_id_c',
                'label' => 'LBL_AVANT_MEMBER_ID',
              ),
              4 => 
              array (
                'name' => 'is_partner_avant_member_c',
                'label' => 'LBL_IS_PARTNER_AVANT_MEMBER',
              ),
              5 => 
              array (
                'name' => 'become_partner_receive_info_c',
                'label' => 'LBL_BECOME_PARTNER_RECEIVE_INFO',
              ),
              6 => 
              array (
                'name' => 'partner_receive_info_list_c',
                'label' => 'LBL_PARTNER_RECEIVE_INFO_LIST',
              ),
              7 => 
              array (
                'name' => 'avan_member_spouse_id_c',
                'label' => 'LBL_AVAN_MEMBER_SPOUSE_ID',
              ),
              8 => 
              array (
              ),
              9 => 
              array (
                'name' => 'association_c',
                'label' => 'LBL_ASSOCIATION',
              ),
              10 => 
              array (
              ),
            ),
          ),
          6 => 
          array (
            'newTab' => true,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL5',
            'label' => 'LBL_RECORDVIEW_PANEL5',
            'columns' => 2,
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'quote_state_c',
                'label' => 'LBL_QUOTE_STATE',
              ),
              1 => 
              array (
                'readonly' => true,
                'name' => 'membership_class_c',
                'label' => 'LBL_MEMBERSHIP_CLASS',
              ),
              2 => 
              array (
                'name' => 'oldest_age_c',
                'label' => 'LBL_OLDEST_AGE',
              ),
              3 => 
              array (
                'name' => 'frequency_c',
                'label' => 'LBL_FREQUENCY',
              ),
              4 => 
              array (
                'name' => 'rebate_tier_text',
                'label' => 'LBL_REBATE_TIER',
              ),
              5 => 
              array (
                'name' => 'rebate_percentage_c',
                'label' => 'LBL_REBATE_PERCENTAGE',
              ),
              6 => 
              array (
                'name' => 'hospital_setcode_c',
                'label' => 'LBL_HOSPITAL_SETCODE',
              ),
              7 => 
              array (
                'name' => 'ancillary_setcode_c',
                'label' => 'LBL_ANCILLARY_SETCODE',
              ),
              8 => 
              array (
                'name' => 'product_rate_code_c',
                'label' => 'LBL_PRODUCT_RATE_CODE',
              ),
              9 => 
              array (
                'name' => 'product_rate_code_desc_c',
                'label' => 'LBL_PRODUCT_RATE_CODE_DESC',
              ),
              10 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'hospital_set_rate_c',
                'label' => 'LBL_HOSPITAL_SET_RATE',
              ),
              11 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'ancillary_set_rate_c',
                'label' => 'LBL_ANCILLARY_SET_RATE',
              ),
              12 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'total_rate_c',
                'label' => 'LBL_TOTAL_RATE',
              ),
              13 => 
              array (
              ),
              14 => 
              array (
                'readonly' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'est_lhc_amount_c',
                'label' => 'LBL_EST_LHC_AMOUNT',
              ),
              15 => 
              array (
                'name' => 'retained_age_based_discount_c',
                'label' => 'LBL_RETAINED_AGE_BASED_DISCOUNT',
              ),
              16 => 
              array (
                'readonly' => true,
                'name' => 'final_quote_c',
                'studio' => 'visible',
                'label' => 'LBL_FINAL_QUOTE',
              ),
              17 => 
              array (
                'readonly' => true,
                'name' => 'hambs_effective_date_c',
                'label' => 'LBL_HAMBS_EFFECTIVE_DATE',
              ),
            ),
          ),
          7 => 
          array (
            'newTab' => true,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL6',
            'label' => 'LBL_RECORDVIEW_PANEL6',
            'columns' => 2,
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'grp_group_leads_1_name',
              ),
              1 => 
              array (
                'name' => 'temp_crn_number_c',
                'label' => 'LBL_TEMP_CRN_NUMBER',
              ),
              2 => 
              array (
                'name' => 'debit_account_type_c',
                'label' => 'LBL_DEBIT_ACCOUNT_TYPE',
              ),
              3 => 
              array (
                'name' => 'copy_debit_to_credit_c',
                'label' => 'LBL_COPY_DEBIT_TO_CREDIT',
              ),
              4 => 
              array (
                'name' => 'direct_debit_start_date_c',
                'label' => 'LBL_DIRECT_DEBIT_START_DATE',
                'span' => 12,
              ),
              5 => 
              array (
                'name' => 'debit_bank_account_name_c',
                'label' => 'LBL_DEBIT_BANK_ACCOUNT_NAME',
              ),
              6 => 
              array (
                'name' => 'credit_bank_account_name_c',
                'label' => 'LBL_CREDIT_BANK_ACCOUNT_NAME',
              ),
              7 => 
              array (
                'name' => 'debit_bank_bsb_no_c',
                'label' => 'LBL_DEBIT_BANK_BSB_NO',
              ),
              8 => 
              array (
                'name' => 'credit_bank_bsb_no_c',
                'label' => 'LBL_CREDIT_BANK_BSB_NO',
              ),
              9 => 
              array (
                'name' => 'debit_bank_account_no_c',
                'label' => 'LBL_DEBIT_BANK_ACCOUNT_NO',
              ),
              10 => 
              array (
                'name' => 'credit_bank_account_no_c',
                'label' => 'LBL_CREDIT_BANK_ACCOUNT_NO',
              ),
              11 => 
              array (
                'name' => 'debit_bank_bsb_name_c',
                'label' => 'LBL_DEBIT_BANK_BSB_NAME',
              ),
              12 => 
              array (
                'name' => 'credit_bank_bsb_name_c',
                'label' => 'LBL_CREDIT_BANK_BSB_NAME',
              ),
              13 => 
              array (
                'name' => 'debit_bank_name_c',
                'label' => 'LBL_DEBIT_BANK_NAME',
              ),
              14 => 
              array (
                'name' => 'credit_bank_name_c',
                'label' => 'LBL_CREDIT_BANK_NAME',
              ),
              15 => 
              array (
                'name' => 'debit_bank_address_c',
                'studio' => 'visible',
                'label' => 'LBL_DEBIT_BANK_ADDRESS',
              ),
              16 => 
              array (
                'name' => 'credit_bank_address_c',
                'studio' => 'visible',
                'label' => 'LBL_CREDIT_BANK_ADDRESS',
              ),
              17 => 
              array (
                'name' => 'debit_bank_state_c',
                'label' => 'LBL_DEBIT_BANK_STATE',
              ),
              18 => 
              array (
                'name' => 'credit_bank_state_c',
                'label' => 'LBL_CREDIT_BANK_STATE',
              ),
              19 => 
              array (
              ),
              20 => 
              array (
              ),
            ),
          ),
          8 => 
          array (
            'newTab' => true,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL10',
            'label' => 'LBL_RECORDVIEW_PANEL10',
            'columns' => 2,
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'join_date_c',
                'label' => 'LBL_JOIN_DATE',
              ),
              1 => 
              array (
                'name' => 'welcome_call_c',
                'label' => 'LBL_WELCOME_CALL_C',
              ),
              2 => 
              array (
                'name' => 'claiming_process_c',
                'readonly' => false,
                'label' => 'LBL_CLAIMING_PROCESS',
              ),
              3 => 
              array (
                'name' => 'oms_registration_c',
                'readonly' => false,
                'label' => 'LBL_OMS_REGISTRATION',
              ),
              4 => 
              array (
                'name' => 'authority_level_c',
                'label' => 'LBL_AUTHORITY_LEVEL',
              ),
              5 => 
              array (
              ),
              6 => 
              array (
                'name' => 'additional_authority_c',
                'label' => 'LBL_ADDITIONAL_AUTHORITY',
              ),
              7 => 
              array (
                'name' => 'authority_relationship_c',
                'label' => 'LBL_AUTHORITY_RELATIONSHIP',
              ),
              8 => 
              array (
                'name' => 'referred_by_existing_member_c',
                'label' => 'LBL_REFERRED_BY_EXISTING_MEMBER',
              ),
              9 => 
              array (
                'name' => 'referrer_id_c',
                'label' => 'LBL_REFERRER_ID',
              ),
              10 => 'campaign_name',
              11 => 
              array (
                'name' => 'promotion_c',
                'label' => 'LBL_PROMOTION_C',
              ),
            ),
          ),
          9 => 
          array (
            'name' => 'panel_hidden',
            'label' => 'LBL_RECORD_SHOWMORE',
            'hide' => true,
            'columns' => 2,
            'labels' => true,
            'labelsOnTop' => true,
            'placeholders' => true,
            'newTab' => true,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'mem_membership_leads_name',
              ),
              1 => 
              array (
                'name' => 'membernumber_c',
                'label' => 'LBL_MEMBERNUMBER',
              ),
              2 => 'assigned_user_name',
              3 => 
              array (
                'readonly' => false,
                'name' => 'sold_by_c',
                'studio' => 'visible',
                'label' => 'LBL_SOLD_BY',
              ),
              4 => 
              array (
                'name' => 'selected_campaign_id_c',
                'label' => 'LBL_SELECTED_CAMPAIGN_ID',
              ),
              5 => 
              array (
                'name' => 'selected_campaign_dropdown_c',
                'label' => 'LBL_SELECTED_CAMPAIGN_DROPDOWN',
              ),
              6 => 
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
              7 => 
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
              8 => 
              array (
                'name' => 'new_date_modified',
                'readonly' => true,
                'label' => 'LBL_NEW_DATE_MODIFIED',
              ),
              9 => 
              array (
              ),
              10 => 
              array (
                'name' => 'no_of_members_c',
                'label' => 'LBL_NO_OF_MEMBERS',
              ),
              11 => 
              array (
                'name' => 'has_unread_email_c',
                'label' => 'LBL_HAS_UNREAD_EMAIL',
              ),
              12 => 
              array (
                'name' => 'want_to_merge_c',
                'label' => 'LBL_WANT_TO_MERGE',
              ),
              13 => 
              array (
                'name' => 'already_merged_c',
                'label' => 'LBL_ALREADY_MERGED',
              ),
              14 => 
              array (
                'name' => 'merged_from_c',
                'studio' => 'visible',
                'label' => 'LBL_MERGED_FROM',
              ),
              15 => 
              array (
                'name' => 'merged_to_c',
                'studio' => 'visible',
                'label' => 'LBL_MERGED_TO',
              ),
              16 => 
              array (
                'name' => 'team_name',
              ),
              17 => 
              array (
                'readonly' => false,
                'name' => 'uid_c',
                'label' => 'LBL_UID_C',
              ),
              18 => 
              array (
                'name' => 'ready_to_convert_c',
                'label' => 'LBL_READY_TO_CONVERT',
              ),
              19 => 
              array (
                'name' => 'lead_calls_c',
                'label' => 'LBL_LEAD_CALLS',
              ),
              20 => 
              array (
                'name' => 'age_group_c',
                'label' => 'LBL_AGE_GROUP',
              ),
              21 => 
              array (
                'name' => 'middle_name_c',
                'label' => 'LBL_MIDDLE_NAME',
              ),
              22 => 
              array (
                'readonly' => false,
                'name' => 'location_selection_c',
                'label' => 'LBL_LOCATION_SELECTION',
              ),
              23 => 
              array (
                'readonly' => false,
                'name' => 'site_selection_c',
                'label' => 'LBL_SITE_SELECTION',
              ),
              24 => 
              array (
                'readonly' => false,
                'name' => 'contact_made_c',
                'label' => 'LBL_CONTACT_MADE',
              ),
              25 => 
              array (
                'name' => 'manual_membership_conversion_c',
                'label' => 'LBL_MANUAL_MEMBERSHIP_CONVERSION',
              ),
              26 => 
              array (
                'name' => 'error',
                'label' => 'LBL_ERROR',
              ),
              27 => 
              array (
                'name' => 'error_description',
                'label' => 'LBL_ERROR_DESCRIPTION',
              ),
            ),
          ),
          10 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL16',
            'label' => 'LBL_RECORDVIEW_PANEL16',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'days_in_dead',
                'label' => 'LBL_DAYS_IN_DEAD',
              ),
              1 => 
              array (
                'name' => 'date_of_dead',
                'readonly' => true,
                'label' => 'LBL_DATE_OF_DEAD',
              ),
              2 => 
              array (
                'readonly' => true,
                'name' => 'marked_dead_by',
                'studio' => 'visible',
                'label' => 'LBL_MARKED_DEAD_BY',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'current_dhf_member_c',
                'label' => 'LBL_CURRENT_DHF_MEMBER_C',
              ),
            ),
          ),
          11 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL15',
            'label' => 'LBL_RECORDVIEW_PANEL15',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'reminder_application_maf_c',
                'label' => 'LBL_REMINDER_APPLICATION_MAF',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'next_email_reminder_for_two_c',
                'label' => 'LBL_NEXT_EMAIL_REMINDER_FOR_TWO',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'send_save_for_later_c',
                'label' => 'LBL_SEND_SAVE_FOR_LATER',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'next_email_reminder_for_send_c',
                'label' => 'LBL_NEXT_EMAIL_REMINDER_FOR_SEND',
              ),
              4 => 
              array (
                'readonly' => false,
                'name' => 'schedule_agent_call_c',
                'label' => 'LBL_SCHEDULE_AGENT_CALL',
              ),
              5 => 
              array (
                'readonly' => false,
                'name' => 'reminder_14_days_c',
                'label' => 'LBL_REMINDER_14_DAYS',
              ),
              6 => 
              array (
                'readonly' => false,
                'name' => 'membership_converted_c',
                'label' => 'LBL_MEMBERSHIP_CONVERTED',
              ),
              7 => 
              array (
                'readonly' => false,
                'name' => 'reference_no_c',
                'label' => 'LBL_REFERENCE_NO_C',
              ),
            ),
          ),
          12 => 
          array (
            'newTab' => false,
            'panelDefault' => 'collapsed',
            'name' => 'LBL_RECORDVIEW_PANEL13',
            'label' => 'LBL_RECORDVIEW_PANEL13',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'sms_deliverability_status_c',
                'label' => 'LBL_SMS_DELIVERABILITY_STATUS',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'smsdeliverability_status_his_c',
                'studio' => 'visible',
                'label' => 'LBL_SMSDELIVERABILITY_STATUS_HIS',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'sms_mobile_phone_failed_c',
                'label' => 'LBL_SMS_MOBILE_PHONE_FAILED',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'sms_mobile_phone_failed_reas_c',
                'label' => 'LBL_SMS_MOBILE_PHONE_FAILED_REAS',
              ),
              4 => 
              array (
                'readonly' => false,
                'name' => 'sms_opt_out_c',
                'label' => 'LBL_SMS_OPT_OUT',
              ),
              5 => 
              array (
                'readonly' => false,
                'name' => 'sms_response_c',
                'label' => 'LBL_SMS_RESPONSE',
              ),
              6 => 
              array (
                'readonly' => false,
                'name' => 'sms_response_history_c',
                'studio' => 'visible',
                'label' => 'LBL_SMS_RESPONSE_HISTORY',
              ),
              7 => 
              array (
              ),
            ),
          ),
          13 => 
          array (
            'name' => 'LBL_RECORD_BODY',
            'label' => 'LBL_RECORD_BODY',
            'columns' => 2,
            'placeholders' => 1,
            'newTab' => false,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'mkto_sync',
                'comment' => 'Should the Lead be synced to Marketo',
                'label' => 'LBL_MKTO_SYNC',
              ),
              1 => 
              array (
                'name' => 'mkto_lead_score',
                'comment' => NULL,
                'readonly' => true,
                'label' => 'LBL_MKTO_LEAD_SCORE',
              ),
              2 => 
              array (
                'name' => 'mkto_id',
                'comment' => 'Associated Marketo Lead ID',
                'readonly' => true,
                'label' => 'LBL_MKTO_ID',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'mkto_delete_c',
                'label' => 'LBL_MKTO_DELETE_C',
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
