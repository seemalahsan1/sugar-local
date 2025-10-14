<?php
$viewdefs['Opportunities'] = 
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
                'type' => 'escalate-action',
                'event' => 'button:escalate_button:click',
                'name' => 'escalate_button',
                'label' => 'LBL_ESCALATE_BUTTON_LABEL',
                'acl_action' => 'create',
              ),
              2 => 
              array (
                'type' => 'shareaction',
                'name' => 'share',
                'label' => 'LBL_RECORD_SHARE_BUTTON',
                'acl_action' => 'view',
              ),
              3 => 
              array (
                'type' => 'pdfaction',
                'name' => 'download-pdf',
                'label' => 'LBL_PDF_VIEW',
                'action' => 'download',
                'acl_action' => 'view',
              ),
              4 => 
              array (
                'type' => 'pdfaction',
                'name' => 'email-pdf',
                'label' => 'LBL_PDF_EMAIL',
                'action' => 'email',
                'acl_action' => 'view',
              ),
              5 => 
              array (
                'type' => 'divider',
              ),
              6 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:find_duplicates_button:click',
                'name' => 'find_duplicates_button',
                'label' => 'LBL_DUP_MERGE',
                'acl_action' => 'edit',
              ),
              7 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:duplicate_button:click',
                'name' => 'duplicate_button',
                'label' => 'LBL_DUPLICATE_BUTTON_LABEL',
                'acl_module' => 'Opportunities',
                'acl_action' => 'create',
              ),
              8 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:historical_summary_button:click',
                'name' => 'historical_summary_button',
                'label' => 'LBL_HISTORICAL_SUMMARY',
                'acl_action' => 'view',
              ),
              9 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:audit_button:click',
                'name' => 'audit_button',
                'label' => 'LNK_VIEW_CHANGE_LOG',
                'acl_action' => 'view',
              ),
              10 => 
              array (
                'type' => 'divider',
              ),
              11 => 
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
            'header' => true,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'picture',
                'type' => 'avatar',
                'size' => 'large',
                'dismiss_label' => true,
                'readonly' => true,
              ),
              1 => 
              array (
                'name' => 'name',
                'related_fields' => 
                array (
                  0 => 'total_revenue_line_items',
                  1 => 'closed_revenue_line_items',
                  2 => 'included_revenue_line_items',
                ),
              ),
              2 => 
              array (
                'name' => 'favorite',
                'label' => 'LBL_FAVORITE',
                'type' => 'favorite',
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
              4 => 
              array (
                'name' => 'renewal',
                'type' => 'renewal',
                'dismiss_label' => true,
              ),
              5 => 
              array (
                'name' => 'is_escalated',
                'type' => 'badge',
                'badge_label' => 'LBL_ESCALATED',
                'warning_level' => 'important',
                'dismiss_label' => true,
              ),
            ),
          ),
          1 => 
          array (
            'name' => 'panel_body',
            'label' => 'LBL_RECORD_BODY',
            'columns' => 2,
            'labels' => true,
            'labelsOnTop' => true,
            'placeholders' => true,
            'newTab' => false,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'member_code_c',
                'label' => 'LBL_MEMBER_CODE',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'consent_days_left_c',
                'label' => 'LBL_CONSENT_DAYS_LEFT',
              ),
              2 => 
              array (
                'name' => 'opportunity_number',
                'readonly' => true,
                'label' => 'LBL_OPPORTUNITY_NUMBER',
              ),
              3 => 
              array (
                'name' => 'description',
              ),
              4 => 
              array (
                'name' => 'lcam_life_campaign_opportunities_1_name',
              ),
              5 => 
              array (
                'readonly' => false,
                'name' => 'consent_expires_c',
                'label' => 'LBL_CONSENT_EXPIRES',
              ),
              6 => 
              array (
                'name' => 'commit_stage',
                'type' => 'enum-cascade',
                'disable_field' => 'closed_won_revenue_line_items',
                'disable_positive' => true,
                'related_fields' => 
                array (
                  0 => 'probability',
                  1 => 'closed_won_revenue_line_items',
                ),
                'span' => 6,
              ),
              7 => 
              array (
                'readonly' => false,
                'name' => 'll_email_c',
                'label' => 'LBL_LL_EMAIL_C',
                'span' => 6,
              ),
              8 => 
              array (
                'name' => 'mkto_sync',
                'comment' => 'Should the Lead be synced to Marketo',
                'label' => 'LBL_MKTO_SYNC',
              ),
              9 => 
              array (
                'name' => 'mkto_id',
                'comment' => 'Associated Marketo Lead ID',
                'readonly' => true,
                'label' => 'LBL_MKTO_ID',
              ),
              10 => 
              array (
                'readonly' => false,
                'name' => 'mrkto2_is_closed_c',
                'label' => 'LBL_MRKTO2_IS_CLOSED',
              ),
              11 => 
              array (
                'readonly' => false,
                'name' => 'mrkto2_is_won_c',
                'label' => 'LBL_MRKTO2_IS_WON',
              ),
              12 => 
              array (
                'readonly' => false,
                'name' => 'mrkto2_fiscal_quarter_c',
                'label' => 'LBL_MRKTO2_FISCAL_QUARTER',
              ),
              13 => 
              array (
                'readonly' => false,
                'name' => 'mrkto2_fiscal_year_c',
                'label' => 'LBL_MRKTO2_FISCAL_YEAR',
              ),
              14 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'mrkto2_expected_revenue_c',
                'label' => 'LBL_MRKTO2_EXPECTED_REVENUE',
              ),
              15 => 
              array (
              ),
              16 => 
              array (
                'name' => 'forecasted_likely',
                'comment' => 'Rollup of included RLIs on the Opportunity',
                'readonly' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'label' => 'LBL_FORECASTED_LIKELY',
                'span' => 6,
              ),
              17 => 
              array (
                'name' => 'lost',
                'comment' => 'Rollup of lost RLIs on the Opportunity',
                'readonly' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'label' => 'LBL_LOST',
                'span' => 6,
              ),
            ),
          ),
          2 => 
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
                'readonly' => false,
                'name' => 'sales_process_c',
                'label' => 'LBL_SALES_PROCESS',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'outcome_c',
                'label' => 'LBL_OUTCOME',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'outcome_comment_c',
                'studio' => 'visible',
                'label' => 'LBL_OUTCOME_COMMENT',
                'span' => 12,
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'not_proceeding_reason_c',
                'label' => 'LBL_NOT_PROCEEDING_REASON',
              ),
              4 => 
              array (
              ),
              5 => 
              array (
                'name' => 'tag',
                'span' => 6,
              ),
              6 => 
              array (
                'span' => 6,
              ),
            ),
          ),
          3 => 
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
                'name' => 'life_cover_sum_insured_c',
                'label' => 'LBL_LIFE_COVER_SUM_INSURED',
              ),
              3 => 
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
              4 => 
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
              5 => 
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
              6 => 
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
              7 => 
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
              8 => 
              array (
                'readonly' => false,
                'name' => 'policy_number_c',
                'label' => 'LBL_POLICY_NUMBER',
              ),
              9 => 
              array (
                'readonly' => false,
                'name' => 'insurer_c',
                'label' => 'LBL_INSURER',
              ),
              10 => 
              array (
                'readonly' => false,
                'name' => 'policy_start_c',
                'label' => 'LBL_POLICY_START',
              ),
              11 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'readonly' => false,
                'name' => 'total_premiums_c',
                'label' => 'LBL_TOTAL_PREMIUMS',
              ),
            ),
          ),
          4 => 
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
                'name' => 'life_cover_ownership_c',
                'label' => 'LBL_LIFE_COVER_OWNERSHIP_C',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'life_cover_pay_by_rollover_c',
                'label' => 'LBL_LIFE_COVER_PAY_BY_ROLLOVER_C',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'life_cover_structure_c',
                'label' => 'LBL_LIFE_COVER_STRUCTURE_C',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'life_cover_premium_waiver_c',
                'label' => 'LBL_LIFE_COVER_PREMIUM_WAIVER_C',
              ),
            ),
          ),
          5 => 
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
                'name' => 'tpd_ownership_c',
                'label' => 'LBL_TPD_OWNERSHIP_C',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'tpd_pay_by_rollover_c',
                'label' => 'LBL_TPD_PAY_BY_ROLLOVER_C',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'tpd_structure_c',
                'label' => 'LBL_TPD_STRUCTURE_C',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'tpd_occupation_type_c',
                'label' => 'LBL_TPD_OCCUPATION_TYPE_C',
              ),
              4 => 
              array (
                'readonly' => false,
                'name' => 'tpd_premium_waiver_c',
                'label' => 'LBL_TPD_PREMIUM_WAIVER_C',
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
            'name' => 'LBL_RECORDVIEW_PANEL3',
            'label' => 'LBL_RECORDVIEW_PANEL3',
            'columns' => 2,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'trauma_structure_c',
                'label' => 'LBL_TRAUMA_STRUCTURE_C',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'trauma_reinstatement_c',
                'label' => 'LBL_TRAUMA_REINSTATEMENT_C',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'trauma_ownership_c',
                'label' => 'LBL_TRAUMA_OWNERSHIP_C',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'trauma_premium_waiver_c',
                'label' => 'LBL_TRAUMA_PREMIUM_WAIVER_C',
              ),
            ),
          ),
          7 => 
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
                'name' => 'ip_monthly_cover_c',
                'label' => 'LBL_IP_MONTHLY_COVER_C',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'income_protection_ownership__c',
                'label' => 'LBL_INCOME_PROTECTION_OWNERSHIP_',
              ),
              2 => 
              array (
                'readonly' => false,
                'name' => 'ip_structure_c',
                'label' => 'LBL_IP_STRUCTURE_C',
              ),
              3 => 
              array (
                'readonly' => false,
                'name' => 'ip_accident_benefit_c',
                'label' => 'LBL_IP_ACCIDENT_BENEFIT_C',
              ),
              4 => 
              array (
                'readonly' => false,
                'name' => 'ip_increase_claim_benefit_c',
                'label' => 'LBL_IP_INCREASE_CLAIM_BENEFIT_C',
              ),
              5 => 
              array (
                'readonly' => false,
                'name' => 'ip_waiting_period_c',
                'label' => 'LBL_IP_WAITING_PERIOD_C',
              ),
              6 => 
              array (
                'readonly' => false,
                'name' => 'ip_benefit_period_c',
                'label' => 'LBL_IP_BENEFIT_PERIOD_C',
              ),
              7 => 
              array (
                'readonly' => false,
                'name' => 'ip_pay_by_rollover_c',
                'label' => 'LBL_IP_PAY_BY_ROLLOVER_C',
              ),
              8 => 
              array (
                'readonly' => false,
                'name' => 'ip_priority_c',
                'label' => 'LBL_IP_PRIORITY_C',
              ),
              9 => 
              array (
              ),
            ),
          ),
          8 => 
          array (
            'name' => 'panel_hidden',
            'label' => 'LBL_RECORD_SHOWMORE',
            'hide' => true,
            'labelsOnTop' => true,
            'placeholders' => true,
            'columns' => 2,
            'newTab' => false,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'readonly' => false,
                'name' => 'lead_group_c',
                'label' => 'LBL_LEAD_GROUP',
              ),
              1 => 
              array (
                'readonly' => false,
                'name' => 'life_lead_source_c',
                'label' => 'LBL_LIFE_LEAD_SOURCE',
              ),
              2 => 'assigned_user_name',
              3 => 'team_name',
              4 => 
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
              5 => 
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
              6 => 
              array (
                'readonly' => false,
                'name' => 'll_first_name_c',
                'label' => 'LBL_LL_FIRST_NAME_C',
              ),
              7 => 
              array (
                'readonly' => false,
                'name' => 'll_last_name_c',
                'label' => 'LBL_LL_LAST_NAME_C',
              ),
            ),
          ),
        ),
        'templateMeta' => 
        array (
          'useTabs' => false,
        ),
      ),
    ),
  ),
);
