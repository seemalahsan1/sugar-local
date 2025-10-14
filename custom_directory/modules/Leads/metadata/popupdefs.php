<?php
$popupMeta = array (
    'moduleMain' => 'Lead',
    'varName' => 'LEAD',
    'orderBy' => 'last_name, first_name',
    'whereClauses' => array (
  'first_name' => 'leads.first_name',
  'last_name' => 'leads.last_name',
  'lead_source' => 'leads.lead_source',
  'status' => 'leads.status',
  'account_name' => 'leads.account_name',
  'assigned_user_id' => 'leads.assigned_user_id',
  'email' => 'leads.email',
  'follow_up_days_c' => 'leads_cstm.follow_up_days_c',
  'mkto_sync' => 'leads.mkto_sync',
  'lead_type_c' => 'leads_cstm.lead_type_c',
),
    'searchInputs' => array (
  0 => 'first_name',
  1 => 'last_name',
  2 => 'lead_source',
  3 => 'status',
  4 => 'account_name',
  5 => 'assigned_user_id',
  6 => 'email',
  8 => 'follow_up_days_c',
  9 => 'mkto_sync',
  10 => 'lead_type_c',
),
    'searchdefs' => array (
  'first_name' => 
  array (
    'name' => 'first_name',
    'width' => '10',
  ),
  'last_name' => 
  array (
    'name' => 'last_name',
    'width' => '10',
  ),
  'email' => 
  array (
    'name' => 'email',
    'width' => '10',
  ),
  'account_name' => 
  array (
    'type' => 'varchar',
    'label' => 'LBL_ACCOUNT_NAME',
    'width' => '10',
    'name' => 'account_name',
  ),
  'lead_source' => 
  array (
    'name' => 'lead_source',
    'width' => '10',
  ),
  'status' => 
  array (
    'name' => 'status',
    'width' => '10',
  ),
  'mkto_sync' => 
  array (
    'type' => 'bool',
    'label' => 'LBL_MKTO_SYNC',
    'width' => '10',
    'name' => 'mkto_sync',
  ),
  'follow_up_days_c' => 
  array (
    'type' => 'int',
    'label' => 'LBL_FOLLOW_UP_DAYS',
    'width' => '10',
    'name' => 'follow_up_days_c',
  ),
  'assigned_user_id' => 
  array (
    'name' => 'assigned_user_id',
    'type' => 'enum',
    'label' => 'LBL_ASSIGNED_TO',
    'function' => 
    array (
      'name' => 'get_user_array',
      'params' => 
      array (
        0 => false,
      ),
    ),
    'width' => '10',
  ),
  'lead_type_c' => 
  array (
    'readonly_formula' => '',
    'readonly' => false,
    'type' => 'enum',
    'label' => 'LBL_LEAD_TYPE_C',
    'width' => 10,
    'name' => 'lead_type_c',
  ),
),
    'listviewdefs' => array (
  'NAME' => 
  array (
    'width' => 10,
    'label' => 'LBL_LIST_NAME',
    'link' => true,
    'default' => true,
    'related_fields' => 
    array (
      0 => 'first_name',
      1 => 'last_name',
      2 => 'salutation',
    ),
    'name' => 'name',
  ),
  'STATUS' => 
  array (
    'width' => 10,
    'label' => 'LBL_LIST_STATUS',
    'default' => true,
    'name' => 'status',
  ),
  'ACCOUNT_NAME' => 
  array (
    'type' => 'varchar',
    'label' => 'LBL_ACCOUNT_NAME',
    'width' => 10,
    'default' => true,
    'name' => 'account_name',
  ),
  'MKTO_SYNC' => 
  array (
    'type' => 'bool',
    'default' => true,
    'label' => 'LBL_MKTO_SYNC',
    'width' => 10,
    'name' => 'mkto_sync',
  ),
  'PHONE_WORK' => 
  array (
    'type' => 'phone',
    'label' => 'LBL_OFFICE_PHONE',
    'width' => 10,
    'default' => true,
    'name' => 'phone_work',
  ),
  'LEAD_TYPE_C' => 
  array (
    'readonly_formula' => '',
    'readonly' => false,
    'type' => 'enum',
    'default' => true,
    'label' => 'LBL_LEAD_TYPE_C',
    'width' => 10,
  ),
),
);
