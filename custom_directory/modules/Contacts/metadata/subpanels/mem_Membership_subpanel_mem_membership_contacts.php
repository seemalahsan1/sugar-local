<?php
// created: 2017-08-31 13:20:09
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
  'relationship_code_c' => 
  array (
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_RELATIONSHIP_CODE',
    'width' => 10,
  ),
  'gender_c' => 
  array (
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_GENDER',
    'width' => 10,
  ),
  'membership_person_status_c' => 
  array (
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_MEMBERSHIP_PERSON_STATUS',
    'width' => 10,
  ),
  'membership_joining_date_c' => 
  array (
    'type' => 'date',
    'vname' => 'LBL_MEMBERSHIP_JOINING_DATE',
    'width' => 10,
    'default' => true,
  ),
  'membership_effective_date_c' => 
  array (
    'type' => 'date',
    'vname' => 'LBL_MEMBERSHIP_EFFECTIVE_DATE',
    'width' => 10,
    'default' => true,
  ),
  'phone_work' => 
  array (
    'name' => 'phone_work',
    'vname' => 'LBL_LIST_PHONE',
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