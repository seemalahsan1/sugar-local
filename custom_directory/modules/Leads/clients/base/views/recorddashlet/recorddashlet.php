<?php
$viewdefs['Leads'] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'recorddashlet' => 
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
            ),
          ),
          3 => 
          array (
            'type' => 'button',
            'name' => 'convert_to_membership',
            'id' => 'convert_to_membership',
            'label' => 'Convert To Membership',
            'css_class' => 'btn btn-primary hide',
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
                'name' => 'birthdate',
                'comment' => 'The birthdate of the contact',
                'label' => 'LBL_BIRTHDATE',
              ),
              5 => 
              array (
                'name' => 'reason_join_not_join_c',
                'label' => 'LBL_REASON_JOIN_NOT_JOIN',
              ),
              6 => 
              array (
                'name' => 'pr_citizen_c',
                'label' => 'LBL_PR_CITIZEN',
              ),
              7 => 
              array (
                'name' => 'ineligibility_reason_c',
                'studio' => 'visible',
                'label' => 'LBL_INELIGIBILITY_REASON',
              ),
              8 => 
              array (
                'name' => 'elidgability_c',
                'label' => 'LBL_ELIDGABILITY',
              ),
              9 => 
              array (
                'name' => 'eligilibilty_detail_c',
                'label' => 'LBL_ELIGILIBILTY_DETAIL',
              ),
              10 => 
              array (
                'name' => 'hdyh_c',
                'label' => 'LBL_HDYH',
              ),
              11 => 
              array (
                'readonly' => false,
                'name' => 'agent_lead_score_c',
                'label' => 'LBL_AGENT_LEAD_SCORE_C',
              ),
              12 => 
              array (
                'name' => 'age_c',
                'label' => 'LBL_AGE',
              ),
              13 => 
              array (
                'name' => 'retained_age_based_dis_age_c',
                'label' => 'LBL_RETAINED_AGE_BASED_DIS_AGE',
              ),
              14 => 
              array (
                'name' => 'gender_c',
                'label' => 'LBL_GENDER',
              ),
              15 => 
              array (
                'name' => 'email',
              ),
              16 => 
              array (
                'name' => 'phone_mobile',
              ),
              17 => 
              array (
                'name' => 'phone_work',
              ),
              18 => 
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
              19 => 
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
              20 => 
              array (
                'name' => 'event_code_c',
                'label' => 'LBL_EVENT_CODE',
              ),
              21 => 
              array (
                'name' => 'event_name_c',
                'label' => 'LBL_EVENT_NAME',
              ),
              22 => 
              array (
                'name' => 'bdm_name_c',
                'label' => 'LBL_BDM_NAME',
              ),
              23 => 
              array (
                'name' => 'bdm_type_c',
                'label' => 'LBL_BDM_TYPE',
              ),
              24 => 
              array (
                'name' => 'reference_no_c',
                'label' => 'LBL_REFERENCE_NO_C',
              ),
              25 => 
              array (
                'name' => 'contact_made_c',
                'label' => 'LBL_CONTACT_MADE',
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
                'name' => 'current_phi_c',
                'label' => 'LBL_CURRENT_PHI',
              ),
              3 => 
              array (
                'name' => 'cover_notes_c',
                'studio' => 'visible',
                'label' => 'LBL_COVER_NOTES',
              ),
              4 => 
              array (
                'name' => 'previous_fund_transfer_c',
                'label' => 'LBL_PREVIOUS_FUND_TRANSFER',
                'span' => 12,
              ),
              5 => 
              array (
                'name' => 'since_31st_age_c',
                'label' => 'LBL_SINCE_31ST_AGE',
              ),
              6 => 
              array (
                'name' => 'lhc_percentage_c',
                'label' => 'LBL_LHC_PERCENTAGE',
              ),
              7 => 
              array (
                'name' => 'is_rebate_applicant_c',
                'label' => 'LBL_IS_REBATE_APPLICANT',
                'span' => 12,
              ),
              8 => 
              array (
                'name' => 'medicarecardnumber_c',
                'label' => 'LBL_MEDICARECARDNUMBER',
              ),
              9 => 
              array (
                'name' => 'medicarecardreferencenumber_c',
                'label' => 'LBL_MEDICARECARDREFERENCENUMBER',
              ),
              10 => 
              array (
                'name' => 'medicare_card_type_c',
                'label' => 'LBL_MEDICARE_CARD_TYPE',
              ),
              11 => 
              array (
                'name' => 'medicare_expiry_day_c',
                'label' => 'LBL_MEDICARE_EXPIRY_DAY',
              ),
              12 => 
              array (
                'name' => 'medicarecardexpirymonth_c',
                'label' => 'LBL_MEDICARECARDEXPIRYMONTH',
              ),
              13 => 
              array (
                'name' => 'medicarecardexpiryyear_c',
                'label' => 'LBL_MEDICARECARDEXPIRYYEAR',
              ),
              14 => 
              array (
                'name' => 'medicarecardgivenname_c',
                'label' => 'LBL_MEDICARECARDGIVENNAME',
              ),
              15 => 
              array (
                'name' => 'medicarecardmiddlename_c',
                'label' => 'LBL_MEDICARECARDMIDDLENAME',
              ),
              16 => 
              array (
                'name' => 'medicarecardsurname_c',
                'label' => 'LBL_MEDICARECARDSURNAME',
              ),
              17 => 
              array (
              ),
            ),
          ),
          3 => 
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
                'name' => 'rebate_tier_c',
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
                'name' => 'exclusive_restrict_c',
                'label' => 'LBL_EXCLUSIVE_RESTRICT',
                'span' => 12,
              ),
              2 => 
              array (
                'name' => 'rebate_gap_scheme_c',
                'label' => 'LBL_REBATE_GAP_SCHEME',
                'span' => 12,
              ),
              3 => 
              array (
                'name' => 'lhc_c',
                'label' => 'LBL_LHC',
                'span' => 12,
              ),
              4 => 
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
              11 => 
              array (
              ),
              12 => 
              array (
              ),
            ),
          ),
          6 => 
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
                'name' => 'debit_bank_account_no_c',
                'label' => 'LBL_DEBIT_BANK_ACCOUNT_NO',
              ),
              8 => 
              array (
                'name' => 'credit_bank_account_no_c',
                'label' => 'LBL_CREDIT_BANK_ACCOUNT_NO',
              ),
              9 => 
              array (
                'name' => 'debit_bank_bsb_no_c',
                'label' => 'LBL_DEBIT_BANK_BSB_NO',
              ),
              10 => 
              array (
                'name' => 'credit_bank_bsb_no_c',
                'label' => 'LBL_CREDIT_BANK_BSB_NO',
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
                'name' => 'temp_crn_number_c',
                'label' => 'LBL_TEMP_CRN_NUMBER',
              ),
            ),
          ),
          7 => 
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
                'name' => 'colling_off_c',
                'label' => 'LBL_COLLING_OFF',
              ),
              1 => 
              array (
                'name' => 'welcome_call_c',
                'label' => 'LBL_WELCOME_CALL_C',
              ),
              2 => 
              array (
                'name' => 'authority_level_c',
                'label' => 'LBL_AUTHORITY_LEVEL',
                'span' => 12,
              ),
              3 => 
              array (
                'name' => 'additional_authority_c',
                'label' => 'LBL_ADDITIONAL_AUTHORITY',
              ),
              4 => 
              array (
                'name' => 'authority_relationship_c',
                'label' => 'LBL_AUTHORITY_RELATIONSHIP',
              ),
              5 => 
              array (
                'name' => 'referred_by_existing_member_c',
                'label' => 'LBL_REFERRED_BY_EXISTING_MEMBER',
              ),
              6 => 
              array (
                'name' => 'referrer_id_c',
                'label' => 'LBL_REFERRER_ID',
              ),
              7 => 'campaign_name',
              8 => 
              array (
                'name' => 'promotion_c',
                'label' => 'LBL_PROMOTION_C',
              ),
              9 => 
              array (
                'name' => 'join_date_c',
                'label' => 'LBL_JOIN_DATE',
              ),
              10 => 
              array (
                'name' => 'manual_membership_conversion_c',
                'label' => 'LBL_MANUAL_MEMBERSHIP_CONVERSION',
              ),
            ),
          ),
          8 => 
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
                'name' => 'mem_membership_leads_name',
              ),
              1 => 
              array (
                'name' => 'membernumber_c',
                'label' => 'LBL_MEMBERNUMBER',
              ),
              2 => 
              array (
                'name' => 'no_of_members_c',
                'label' => 'LBL_NO_OF_MEMBERS',
              ),
              3 => 
              array (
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
                'name' => 'want_to_merge_c',
                'label' => 'LBL_WANT_TO_MERGE',
              ),
              1 => 
              array (
                'name' => 'already_merged_c',
                'label' => 'LBL_ALREADY_MERGED',
              ),
              2 => 
              array (
                'name' => 'merged_from_c',
                'studio' => 'visible',
                'label' => 'LBL_MERGED_FROM',
              ),
              3 => 
              array (
                'name' => 'merged_to_c',
                'studio' => 'visible',
                'label' => 'LBL_MERGED_TO',
              ),
              4 => 'assigned_user_name',
              5 => 'team_name',
              6 => 
              array (
                'name' => 'selected_campaign_id_c',
                'label' => 'LBL_SELECTED_CAMPAIGN_ID',
              ),
              7 => 
              array (
                'name' => 'selected_campaign_dropdown_c',
                'label' => 'LBL_SELECTED_CAMPAIGN_DROPDOWN',
              ),
              8 => 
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
              9 => 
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
              10 => 
              array (
                'name' => 'ready_to_convert_c',
                'label' => 'LBL_READY_TO_CONVERT',
              ),
              11 => 
              array (
                'name' => 'lead_calls_c',
                'label' => 'LBL_LEAD_CALLS',
              ),
              12 => 
              array (
                'name' => 'age_group_c',
                'label' => 'LBL_AGE_GROUP',
              ),
              13 => 
              array (
                'name' => 'middle_name_c',
                'label' => 'LBL_MIDDLE_NAME',
              ),
              14 => 
              array (
                'name' => 'has_unread_email_c',
                'label' => 'LBL_HAS_UNREAD_EMAIL',
              ),
              15 => 
              array (
                'name' => 'lead_status_changed_date_c',
                'label' => 'LBL_LEAD_STATUS_CHANGED_DATE_C',
              ),
              16 => 
              array (
                'readonly' => false,
                'name' => 'location_selection_c',
                'label' => 'LBL_LOCATION_SELECTION',
              ),
              17 => 
              array (
                'readonly' => false,
                'name' => 'site_selection_c',
                'label' => 'LBL_SITE_SELECTION',
              ),
            ),
          ),
          10 => 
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
