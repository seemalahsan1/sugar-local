<?php
// created: 2020-03-07 10:59:09
$viewdefs['EmailTemplates']['base']['filter']['default'] = array (
  'default_filter' => 'all_records',
  'fields' => 
  array (
    'name' => 
    array (
    ),
    'type' => 
    array (
    ),
    'subject' => 
    array (
    ),
    'brand_c' => 
    array (
      'type' => 'enum',
      'default' => true,
      'width' => 10,
      'name' => 'brand_c',
      'vname' => 'LBL_BRAND',
    ),
    'description' => 
    array (
    ),
    'assigned_user_name' => 
    array (
    ),
    '$owner' => 
    array (
      'predefined_filter' => true,
      'vname' => 'LBL_CURRENT_USER_FILTER',
    ),
    '$favorite' => 
    array (
      'predefined_filter' => true,
      'vname' => 'LBL_FAVORITES_FILTER',
    ),
  ),
);