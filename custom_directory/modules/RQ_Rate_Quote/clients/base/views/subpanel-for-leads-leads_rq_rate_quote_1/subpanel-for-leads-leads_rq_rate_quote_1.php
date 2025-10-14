<?php
// created: 2022-09-28 18:30:39
$viewdefs['RQ_Rate_Quote']['base']['view']['subpanel-for-leads-leads_rq_rate_quote_1'] = array (
  'panels' => 
  array (
    0 => 
    array (
      'name' => 'panel_header',
      'label' => 'LBL_PANEL_1',
      'fields' => 
      array (
        0 => 
        array (
          'name' => 'status_c',
          'label' => 'LBL_STATUS',
          'enabled' => true,
          'default' => true,
        ),
        1 => 
        array (
          'name' => 'used_in_multi_quote_template_c',
          'label' => 'LBL_USED_IN_MULTI_QUOTE_TEMPLATE',
          'enabled' => true,
          'default' => true,
        ),
        2 => 
        array (
          'label' => 'LBL_NAME',
          'enabled' => true,
          'default' => true,
          'name' => 'name',
          'link' => true,
        ),
        3 => 
        array (
          'name' => 'effective_date_c',
          'label' => 'LBL_EFFECTIVE_DATE',
          'enabled' => true,
          'readonly' => true,
          'default' => true,
        ),
        4 => 
        array (
          'name' => 'date_entered',
          'label' => 'LBL_DATE_ENTERED',
          'enabled' => true,
          'readonly' => true,
          'default' => true,
        ),
        5 => 
        array (
          'name' => 'membership_type_c',
          'label' => 'LBL_MEMBERSHIP_TYPE',
          'enabled' => true,
          'default' => true,
        ),
        6 => 
        array (
          'name' => 'product_rate_code_c',
          'label' => 'LBL_PRODUCT_RATE_CODE',
          'enabled' => true,
          'readonly' => true,
          'default' => true,
        ),
        7 => 
        array (
          'name' => 'hospital_set_rate_c',
          'label' => 'LBL_HOSPITAL_SET_RATE',
          'enabled' => true,
          'related_fields' => 
          array (
            0 => 'currency_id',
            1 => 'base_rate',
          ),
          'currency_format' => true,
          'default' => true,
        ),
        8 => 
        array (
          'name' => 'ancillary_set_rate_c',
          'label' => 'LBL_ANCILLARY_SET_RATE',
          'enabled' => true,
          'related_fields' => 
          array (
            0 => 'currency_id',
            1 => 'base_rate',
          ),
          'currency_format' => true,
          'default' => true,
        ),
        9 => 
        array (
          'name' => 'total_rate_c',
          'label' => 'LBL_TOTAL_RATE',
          'enabled' => true,
          'related_fields' => 
          array (
            0 => 'currency_id',
            1 => 'base_rate',
          ),
          'currency_format' => true,
          'default' => true,
        ),
        10 => 
        array (
          'name' => 'assigned_user_name',
          'target_record_key' => 'assigned_user_id',
          'target_module' => 'Employees',
          'label' => 'LBL_ASSIGNED_USER',
          'enabled' => true,
          'default' => true,
        ),
      ),
    ),
  ),
  'type' => 'subpanel-list',
);