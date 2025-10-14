<?php
$module_name = 'LL_Life_Lead';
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
            'type' => 'button',
            'name' => 'convert_av_lead_button',
            'label' => 'LBL_CONVERT_AV_LEAD_BUTTON',
            'css_class' => 'btn btn-primary',
            'showOn' => 'view',
            'events' => 
            array (
              'click' => 'button:convert_av_lead_button:click',
            ),
          ),
          3 => 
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
                'acl_module' => 'LL_Life_Lead',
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
                'type' => 'vcard',
                'name' => 'vcard_button',
                'label' => 'LBL_VCARD_DOWNLOAD',
                'acl_action' => 'edit',
              ),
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
                'size' => 'large',
              ),
              1 => 
              array (
                'name' => 'name',
                'label' => 'LBL_NAME',
                'dismiss_label' => true,
                'type' => 'fullname',
                'fields' => 
                array (
                  0 => 'salutation',
                  1 => 'first_name',
                  2 => 'last_name',
                ),
              ),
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
            'placeholders' => true,
            'newTab' => true,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 'title',
              1 => 'phone_mobile',
              2 => 
              array (
                'name' => 'life_lead_number',
                'readonly' => true,
                'label' => 'LBL_LEAD_NUMBER',
              ),
              3 => 
              array (
              ),
              4 => 
              array (
                'readonly' => false,
                'name' => 'occupation_c',
                'label' => 'LBL_OCCUPATION',
              ),
              5 => 
              array (
                'readonly' => false,
                'name' => 'specialty_c',
                'label' => 'LBL_SPECIALTY',
              ),
              6 => 
              array (
                'readonly' => false,
                'name' => 'lead_group_c',
                'label' => 'LBL_LEAD_GROUP',
              ),
              7 => 
              array (
                'readonly' => false,
                'name' => 'lead_source_c',
                'label' => 'LBL_LEAD_SOURCE',
              ),
              8 => 
              array (
                'name' => 'lcam_life_campaign_ll_life_lead_1_name',
              ),
              9 => 
              array (
                'readonly' => false,
                'name' => 'nextcheck_c',
                'label' => 'LBL_NEXTCHECK',
              ),
              10 => 'phone_other',
              11 => 'email',
              12 => 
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
              13 => 
              array (
                'readonly' => false,
                'name' => 'member_code_c',
                'label' => 'LBL_MEMBER_CODE',
              ),
              14 => 
              array (
                'name' => 'description',
                'span' => 6,
              ),
              15 => 
              array (
                'readonly' => false,
                'name' => 'gender_c',
                'label' => 'LBL_GENDER',
                'span' => 6,
              ),
              16 => 
              array (
                'readonly' => true,
                'name' => 'team_name',
              ),
              17 => 'do_not_call',
              18 => 
              array (
                'name' => 'tag',
                'span' => 6,
              ),
              19 => 
              array (
                'name' => 'opportunities_ll_life_lead_1_name',
                'span' => 6,
              ),
            ),
          ),
          2 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL1',
            'label' => 'LBL_RECORDVIEW_PANEL1',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'consent_expires_c',
                'label' => 'LBL_CONSENT_EXPIRES',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'consent_days_left_c',
                'label' => 'LBL_CONSENT_DAYS_LEFT',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'baseline_check_c',
                'label' => 'LBL_BASELINE_CHECK',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'next_followup_c',
                'label' => 'LBL_NEXT_FOLLOWUP',
              ),
              4 => 
              array (
                'name' => 'assigned_user_name',
                'span' => 12,
              ),
              5 => 
              array (
                'readonly' => false,
                'name' => 'sales_process_c',
                'label' => 'LBL_SALES_PROCESS',
              ),
              6 => 
              array (
                'readonly' => false,
                'name' => 'outcome_c',
                'label' => 'LBL_OUTCOME',
              ),
              7 => 
              array (
                'readonly' => false,
                'name' => 'outcome_comment_c',
                'studio' => 'visible',
                'label' => 'LBL_OUTCOME_COMMENT',
                'span' => 12,
              ),
              8 => 
              array (
                'readonly' => false,
                'name' => 'not_proceeding_reason_c',
                'label' => 'LBL_NOT_PROCEEDING_REASON',
              ),
              9 => 
              array (
                'name' => 'businesscenters_ll_life_lead_1_name',
              ),
            ),
          ),
          3 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL7',
            'label' => 'LBL_RECORDVIEW_PANEL7',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'income_protection_sum_insure_c',
                'label' => 'LBL_INCOME_PROTECTION_SUM_INSURE',
              ),
              1 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'income_protection_premium_c',
                'label' => 'LBL_INCOME_PROTECTION_PREMIUM',
              ),
              2 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'tpd_sum_insured_c',
                'label' => 'LBL_TPD_SUM_INSURED',
              ),
              3 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'tpd_premium_c',
                'label' => 'LBL_TPD_PREMIUM',
              ),
              4 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'trauma_sum_insured_c',
                'label' => 'LBL_TRAUMA_SUM_INSURED',
              ),
              5 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'trauma_premium_c',
                'label' => 'LBL_TRAUMA_PREMIUM',
              ),
              6 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'life_cover_sum_insured_c',
                'label' => 'LBL_LIFE_COVER_SUM_INSURED',
              ),
              7 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'life_cover_premium_c',
                'label' => 'LBL_LIFE_COVER_PREMIUM',
              ),
            ),
          ),
          4 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL3',
            'label' => 'LBL_RECORDVIEW_PANEL3',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'life_cover_ownership_c',
                'label' => 'LBL_LIFE_COVER_OWNERSHIP',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'life_cover_pay_by_rollover_c',
                'label' => 'LBL_LIFE_COVER_PAY_BY_ROLLOVER',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'life_cover_structure_c',
                'label' => 'LBL_LIFE_COVER_STRUCTURE',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'life_cover_premium_waiver_c',
                'label' => 'LBL_LIFE_COVER_PREMIUM_WAIVER',
              ),
            ),
          ),
          5 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL4',
            'label' => 'LBL_RECORDVIEW_PANEL4',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'tpd_ownership_c',
                'label' => 'LBL_TPD_OWNERSHIP',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'tpd_pay_by_rollover_c',
                'label' => 'LBL_TPD_PAY_BY_ROLLOVER',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'tpd_structure_c',
                'label' => 'LBL_TPD_STRUCTURE',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'tpd_occupation_type_c',
                'label' => 'LBL_TPD_OCCUPATION_TYPE',
              ),
              4 => 
              array (
                'readonly' => false,
                'name' => 'tpd_premium_waiver_c',
                'label' => 'LBL_TPD_PREMIUM_WAIVER',
              ),
              5 => 
              array (
              ),
            ),
          ),
          6 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL5',
            'label' => 'LBL_RECORDVIEW_PANEL5',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'trauma_structure_c',
                'label' => 'LBL_TRAUMA_STRUCTURE',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'trauma_reinstatement_c',
                'label' => 'LBL_TRAUMA_REINSTATEMENT',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'trauma_ownership_c',
                'label' => 'LBL_TRAUMA_OWNERSHIP',
              ),
              3 => 
              array (
              ),
            ),
          ),
          7 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL6',
            'label' => 'LBL_RECORDVIEW_PANEL6',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'ip_monthly_cover_c',
                'label' => 'LBL_IP_MONTHLY_COVER',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'income_protection_ownership_c',
                'label' => 'LBL_INCOME_PROTECTION_OWNERSHIP',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'ip_structure_c',
                'label' => 'LBL_IP_STRUCTURE',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'ip_accident_benefit_c',
                'label' => 'LBL_IP_ACCIDENT_BENEFIT',
              ),
              4 => 
              array (
                'readonly' => false,
                'name' => 'ip_increase_claim_benefit_c',
                'label' => 'LBL_IP_INCREASE_CLAIM_BENEFIT',
              ),
              5 => 
              array (
                'readonly' => false,
                'name' => 'ip_waiting_period_c',
                'label' => 'LBL_IP_WAITING_PERIOD',
              ),
              6 => 
              array (
                'readonly' => false,
                'name' => 'ip_benefit_period_c',
                'label' => 'LBL_IP_BENEFIT_PERIOD',
              ),
              7 => 
              array (
                'readonly' => false,
                'name' => 'ip_pay_by_rollover_c',
                'label' => 'LBL_IP_PAY_BY_ROLLOVER',
              ),
              8 => 
              array (
                'readonly' => false,
                'name' => 'ip_priority_c',
                'label' => 'LBL_IP_PRIORITY',
              ),
              9 => 
              array (
              ),
            ),
          ),
          8 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL2',
            'label' => 'LBL_RECORDVIEW_PANEL2',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'insurer_c',
                'label' => 'LBL_INSURER',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'policy_number_c',
                'label' => 'LBL_POLICY_NUMBER',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'policy_start_c',
                'label' => 'LBL_POLICY_START',
              ),
              3 => 
              array (
              ),
            ),
          ),
          9 => 
          array (
            'columns' => 2,
            'name' => 'panel_hidden',
            'label' => 'LBL_SHOW_MORE',
            'hide' => true,
            'placeholders' => true,
            'newTab' => true,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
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
              1 => 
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
              2 => 
              array (
                'readonly' => false,
                'name' => 'status_c',
                'label' => 'LBL_STATUS',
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
