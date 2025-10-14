<?php
$module_name = 'LL_Life_Lead';
$viewdefs[$module_name] = 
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
              2 => 'phone_work',
              3 => 'email',
              4 => 'phone_home',
              5 => 
              array (
                'readonly' => false,
                'name' => 'life_date_of_birth_c',
                'label' => 'LBL_LIFE_DATE_OF_BIRTH',
              ),
              6 => 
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
              7 => 
              array (
                'name' => 'description',
              ),
              8 => 
              array (
                'readonly' => false,
                'name' => 'status_c',
                'label' => 'LBL_STATUS',
              ),
              9 => 
              array (
              ),
              10 => 
              array (
                'readonly' => false,
                'name' => 'lead_group_c',
                'label' => 'LBL_LEAD_GROUP',
              ),
              11 => 
              array (
                'readonly' => false,
                'name' => 'lead_source_c',
                'label' => 'LBL_LEAD_SOURCE',
              ),
              12 => 'team_name',
              13 => 'do_not_call',
              14 => 
              array (
                'name' => 'tag',
                'span' => 12,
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
                'name' => 'next_followup_c',
                'label' => 'LBL_NEXT_FOLLOWUP',
              ),
              3 => 
              array (
                'name' => 'assigned_user_name',
              ),
              4 => 
              array (
                'readonly' => false,
                'name' => 'sales_process_c',
                'label' => 'LBL_SALES_PROCESS',
              ),
              5 => 
              array (
                'readonly' => false,
                'name' => 'outcome_c',
                'label' => 'LBL_OUTCOME',
              ),
              6 => 
              array (
                'readonly' => false,
                'name' => 'outcome_comment_c',
                'studio' => 'visible',
                'label' => 'LBL_OUTCOME_COMMENT',
                'span' => 12,
              ),
              7 => 
              array (
                'readonly' => false,
                'name' => 'not_proceeding_reason_c',
                'label' => 'LBL_NOT_PROCEEDING_REASON',
              ),
              8 => 
              array (
              ),
            ),
          ),
          3 => 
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
                'name' => 'income_protection_sum_insure_c',
                'label' => 'LBL_INCOME_PROTECTION_SUM_INSURE',
              ),
              7 => 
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
              8 => 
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
              9 => 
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
              10 => 
              array (
                'readonly' => false,
                'name' => 'policy_start_c',
                'label' => 'LBL_POLICY_START',
              ),
              11 => 
              array (
              ),
            ),
          ),
          4 => 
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
