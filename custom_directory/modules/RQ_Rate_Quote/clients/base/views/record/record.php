<?php
$module_name = 'RQ_Rate_Quote';
$_module_name = 'rq_rate_quote';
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
                'acl_module' => 'RQ_Rate_Quote',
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
            'newTab' => false,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'leads_rq_rate_quote_1_name',
              ),
              1 => 
              array (
                'readonly' => true,
                'name' => 'is_discount_included_c',
                'label' => 'LBL_IS_DISCOUNT_INCLUDED',
              ),
              2 => 
              array (
                'name' => 'state_c',
                'label' => 'LBL_STATE',
              ),
              3 => 
              array (
                'name' => 'membership_type_c',
                'label' => 'LBL_MEMBERSHIP_TYPE',
              ),
              4 => 
              array (
                'name' => 'oldest_age_c',
                'label' => 'LBL_OLDEST_AGE',
              ),
              5 => 
              array (
                'name' => 'payment_frequency_c',
                'label' => 'LBL_PAYMENT_FREQUENCY',
              ),
              6 => 
              array (
                'readonly' => false,
                'name' => 'rebate_tier_text_c',
                'label' => 'LBL_REBATE_TIER_TEXT',
              ),
              7 => 
              array (
                'name' => 'rebate_percentage_c',
                'label' => 'LBL_REBATE_PERCENTAGE',
              ),
              8 => 
              array (
                'name' => 'hospital_setcode_c',
                'label' => 'LBL_HOSPITAL_SETCODE',
              ),
              9 => 
              array (
                'name' => 'ancillary_setcode_c',
                'label' => 'LBL_ANCILLARY_SETCODE',
              ),
              10 => 
              array (
                'name' => 'product_rate_code_c',
                'label' => 'LBL_PRODUCT_RATE_CODE',
              ),
              11 => 
              array (
                'name' => 'product_rate_code_desc_c',
                'label' => 'LBL_PRODUCT_RATE_CODE_DESC',
              ),
              12 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'hospital_set_rate_c',
                'label' => 'LBL_HOSPITAL_SET_RATE',
              ),
              13 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'ancillary_set_rate_c',
                'label' => 'LBL_ANCILLARY_SET_RATE',
              ),
              14 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'total_rate_c',
                'label' => 'LBL_TOTAL_RATE',
              ),
              15 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'total_annual_premium_discounted',
                'label' => 'LBL_TOTAL_ANNAUL_PREMIUM_DISCOUNTED',
              ),
              16 => 
              array (
                'readonly' => true,
                'name' => 'lhc_percentage_c',
                'label' => 'LBL_LHC_PERCENTAGE',
              ),
              17 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'est_lhc_amount_c',
                'label' => 'LBL_EST_LHC_AMOUNT',
              ),
              18 => 
              array (
                'name' => 'retained_age_based_discount_c',
                'label' => 'LBL_RETAINED_AGE_BASED_DISCOUNT',
              ),
              19 => 
              array (
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'name' => 'abd_amount_c',
                'label' => 'LBL_ABD_AMOUNT',
              ),
              20 => 
              array (
                'name' => 'status_c',
                'label' => 'LBL_STATUS',
              ),
              21 => 
              array (
                'name' => 'used_in_multi_quote_template_c',
                'label' => 'LBL_USED_IN_MULTI_QUOTE_TEMPLATE',
              ),
              22 => 
              array (
                'readonly' => true,
                'name' => 'quote_information_id_c',
                'studio' => 'visible',
                'label' => 'LBL_QUOTE_INFORMATION_ID',
              ),
              23 => 
              array (
                'readonly' => true,
                'name' => 'product_rate_quote_detail_id_c',
                'studio' => 'visible',
                'label' => 'LBL_PRODUCT_RATE_QUOTE_DETAIL_ID',
              ),
            ),
          ),
          2 => 
          array (
            'name' => 'panel_hidden',
            'label' => 'LBL_SHOW_MORE',
            'hide' => true,
            'columns' => 2,
            'labelsOnTop' => true,
            'placeholders' => true,
            'newTab' => false,
            'panelDefault' => 'collapsed',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'email',
              ),
              1 => 
              array (
                'readonly' => true,
                'name' => 'brand_select_c',
                'label' => 'LBL_BRAND_SELECT',
              ),
              2 => 'assigned_user_name',
              3 => 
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
              4 => 'team_name',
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
