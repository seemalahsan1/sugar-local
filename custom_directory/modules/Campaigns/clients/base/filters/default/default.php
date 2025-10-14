<?php
// created: 2019-09-02 10:06:44
$viewdefs['Campaigns']['base']['filter']['default'] = array (
  'default_filter' => 'all_records',
  'fields' => 
  array (
    'name' => 
    array (
    ),
    'start_date' => 
    array (
    ),
    'end_date' => 
    array (
    ),
    'status' => 
    array (
    ),
    'campaign_type' => 
    array (
    ),
    'referral_campaign_c' => 
    array (
      'type' => 'bool',
      'default' => true,
      'width' => 10,
      'name' => 'referral_campaign_c',
      'vname' => 'LBL_REFERRAL_CAMPAIGN',
    ),
    'actual_end_date_c' => 
    array (
      'type' => 'date',
      'width' => 10,
      'default' => true,
      'name' => 'actual_end_date_c',
      'vname' => 'LBL_ACTUAL_END_DATE',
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