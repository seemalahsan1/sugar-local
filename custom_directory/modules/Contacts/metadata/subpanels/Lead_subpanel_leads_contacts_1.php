<?php
// created: 2021-10-28 17:36:43
$subpanel_layout['list_fields'] = array (
  'full_name' => 
  array (
    'type' => 'fullname',
    'studio' => 
    array (
      'listview' => false,
    ),
    'vname' => 'LBL_NAME',
    'width' => 10,
    'default' => true,
  ),
  'gender_c' => 
  array (
    'readonly' => false,
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_GENDER',
    'width' => 10,
  ),
  'relationship_code_c' => 
  array (
    'readonly_formula' => '',
    'readonly' => false,
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_RELATIONSHIP_CODE',
    'width' => 10,
  ),
  'birthdate' => 
  array (
    'type' => 'date',
    'vname' => 'LBL_BIRTHDATE',
    'width' => 10,
    'default' => true,
  ),
  'phone_mobile' => 
  array (
    'type' => 'phone',
    'vname' => 'LBL_MOBILE_PHONE',
    'width' => 10,
    'default' => true,
  ),
  'age_c' => 
  array (
    'readonly' => false,
    'type' => 'int',
    'vname' => 'LBL_AGE',
    'width' => 10,
    'default' => true,
  ),
  'lhc_age_c' => 
  array (
    'readonly' => true,
    'type' => 'int',
    'vname' => 'LBL_LHC_AGE',
    'width' => 10,
    'default' => true,
  ),
  'previous_healthfund_c' => 
  array (
    'readonly' => false,
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_PREVIOUS_HEALTHFUND',
    'width' => 10,
  ),
  'date_modified' => 
  array (
    'type' => 'datetime',
    'studio' => 
    array (
      'portaleditview' => false,
    ),
    'readonly' => true,
    'vname' => 'LBL_DATE_MODIFIED',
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
  'first_name' => 
  array (
    'name' => 'first_name',
    'usage' => 'query_only',
  ),
  'last_name' => 
  array (
    'name' => 'last_name',
    'usage' => 'query_only',
  ),
  'salutation' => 
  array (
    'name' => 'salutation',
    'usage' => 'query_only',
  ),
  'account_id' => 
  array (
    'usage' => 'query_only',
  ),
);