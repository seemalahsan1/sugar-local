<?php
$module_name = 'PR_Product_Rates';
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
                'acl_module' => 'PR_Product_Rates',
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
                'name' => 'effective_date_c',
                'label' => 'LBL_EFFECTIVE_DATE',
              ),
              1 => 
              array (
                'name' => 'qi_quote_information_pr_product_rates_1_name',
              ),
              2 => 
              array (
                'name' => 'group_code_c',
                'label' => 'LBL_GROUP_CODE',
              ),
              3 => 
              array (
                'name' => 'rebate_level_c',
                'label' => 'LBL_REBATE_LEVEL',
              ),
              4 => 
              array (
                'name' => 'product_rate_code_c',
                'label' => 'LBL_PRODUCT_RATE_CODE',
              ),
              5 => 
              array (
                'name' => 'payment_frequency_c',
                'label' => 'LBL_PAYMENT_FREQUENCY',
              ),
              6 => 
              array (
                'name' => 'is_discount_included_c',
                'label' => 'LBL_IS_DISCOUNT_INCLUDED',
              ),
              7 => 
              array (
                'name' => 'retained_age_based_discount_c',
                'label' => 'LBL_RETAINED_AGE_BASED_DISCOUNT',
              ),
              8 => 'assigned_user_name',
              9 => 'team_name',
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
                'name' => 'grossamount_c',
                'label' => 'LBL_GROSSAMOUNT',
              ),
              1 => 
              array (
                'name' => 'discountamount_c',
                'label' => 'LBL_DISCOUNTAMOUNT',
              ),
              2 => 
              array (
                'name' => 'rebateamount_c',
                'label' => 'LBL_REBATEAMOUNT',
              ),
              3 => 
              array (
                'name' => 'subsidyamount_c',
                'label' => 'LBL_SUBSIDYAMOUNT',
              ),
              4 => 
              array (
                'name' => 'abdamount_c',
                'label' => 'LBL_ABDAMOUNT',
              ),
              5 => 
              array (
              ),
              6 => 
              array (
                'name' => 'lhcloadingamount_c',
                'label' => 'LBL_LHCLOADINGAMOUNT',
              ),
              7 => 
              array (
                'name' => 'netamount_c',
                'label' => 'LBL_NETAMOUNT',
              ),
            ),
          ),
          3 => 
          array (
            'newTab' => false,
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
                'name' => 'hos_grossamount_c',
                'label' => 'LBL_HOS_GROSSAMOUNT',
              ),
              1 => 
              array (
                'name' => 'hos_discountamount_c',
                'label' => 'LBL_HOS_DISCOUNTAMOUNT',
              ),
              2 => 
              array (
                'name' => 'hos_rebateamount_c',
                'label' => 'LBL_HOS_REBATEAMOUNT',
              ),
              3 => 
              array (
                'name' => 'hos_subsidyamount_c',
                'label' => 'LBL_HOS_SUBSIDYAMOUNT',
              ),
              4 => 
              array (
                'name' => 'hos_abdamount_c',
                'label' => 'LBL_HOS_ABDAMOUNT',
              ),
              5 => 
              array (
              ),
              6 => 
              array (
                'name' => 'hos_lhcloadingamount_c',
                'label' => 'LBL_HOS_LHCLOADINGAMOUNT',
              ),
              7 => 
              array (
                'name' => 'hos_netamount_c',
                'label' => 'LBL_HOS_NETAMOUNT',
              ),
            ),
          ),
          4 => 
          array (
            'newTab' => false,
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
                'name' => 'anc_grossamount_c',
                'label' => 'LBL_ANC_GROSSAMOUNT',
              ),
              1 => 
              array (
                'name' => 'anc_discountamount_c',
                'label' => 'LBL_ANC_DISCOUNTAMOUNT',
              ),
              2 => 
              array (
                'name' => 'anc_rebateamount_c',
                'label' => 'LBL_ANC_REBATEAMOUNT',
              ),
              3 => 
              array (
                'name' => 'anc_subsidyamount_c',
                'label' => 'LBL_ANC_SUBSIDYAMOUNT',
              ),
              4 => 
              array (
                'name' => 'anc_abdamount_c',
                'label' => 'LBL_ANC_ABDAMOUNT',
              ),
              5 => 
              array (
              ),
              6 => 
              array (
                'name' => 'anc_lhcloadingamount_c',
                'label' => 'LBL_ANC_LHCLOADINGAMOUNT',
              ),
              7 => 
              array (
                'name' => 'anc_netamount_c',
                'label' => 'LBL_ANC_NETAMOUNT',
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
            'newTab' => false,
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
          'useTabs' => false,
        ),
      ),
    ),
  ),
);
