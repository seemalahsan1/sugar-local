<?php
// created: 2022-09-28 18:30:37
$subpanel_layout['list_fields'] = array (
  'status_c' => 
  array (
    'readonly' => false,
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_STATUS',
    'width' => 10,
  ),
  'used_in_multi_quote_template_c' => 
  array (
    'readonly' => false,
    'type' => 'bool',
    'default' => true,
    'vname' => 'LBL_USED_IN_MULTI_QUOTE_TEMPLATE',
    'width' => 10,
  ),
  'name' => 
  array (
    'vname' => 'LBL_NAME',
    'widget_class' => 'SubPanelDetailViewLink',
    'width' => 10,
    'default' => true,
  ),
  'effective_date_c' => 
  array (
    'readonly' => true,
    'type' => 'date',
    'vname' => 'LBL_EFFECTIVE_DATE',
    'width' => 10,
    'default' => true,
  ),
  'date_entered' => 
  array (
    'type' => 'datetime',
    'studio' => 
    array (
      'portaleditview' => false,
    ),
    'readonly' => true,
    'vname' => 'LBL_DATE_ENTERED',
    'width' => 10,
    'default' => true,
  ),
  'membership_type_c' => 
  array (
    'readonly' => true,
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_MEMBERSHIP_TYPE',
    'width' => 10,
  ),
  'product_rate_code_c' => 
  array (
    'readonly' => true,
    'type' => 'varchar',
    'vname' => 'LBL_PRODUCT_RATE_CODE',
    'width' => 10,
    'default' => true,
  ),
  'hospital_set_rate_c' => 
  array (
    'related_fields' => 
    array (
      0 => 'currency_id',
      1 => 'base_rate',
    ),
    'readonly' => true,
    'type' => 'currency',
    'default' => true,
    'vname' => 'LBL_HOSPITAL_SET_RATE',
    'currency_format' => true,
    'width' => 10,
  ),
  'ancillary_set_rate_c' => 
  array (
    'related_fields' => 
    array (
      0 => 'currency_id',
      1 => 'base_rate',
    ),
    'readonly' => true,
    'type' => 'currency',
    'default' => true,
    'vname' => 'LBL_ANCILLARY_SET_RATE',
    'currency_format' => true,
    'width' => 10,
  ),
  'total_rate_c' => 
  array (
    'related_fields' => 
    array (
      0 => 'currency_id',
      1 => 'base_rate',
    ),
    'readonly' => true,
    'type' => 'currency',
    'default' => true,
    'vname' => 'LBL_TOTAL_RATE',
    'currency_format' => true,
    'width' => 10,
  ),
  'assigned_user_name' => 
  array (
    'name' => 'assigned_user_name',
    'vname' => 'LBL_ASSIGNED_USER',
    'widget_class' => 'SubPanelDetailViewLink',
    'target_record_key' => 'assigned_user_id',
    'target_module' => 'Employees',
    'width' => 10,
    'default' => true,
  ),
);