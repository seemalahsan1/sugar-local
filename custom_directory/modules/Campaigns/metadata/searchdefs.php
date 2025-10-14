<?php
$searchdefs['Campaigns'] = 
array (
  'layout' => 
  array (
    'basic_search' => 
    array (
      'name' => 
      array (
        'name' => 'name',
        'default' => true,
      ),
      'current_user_only' => 
      array (
        'name' => 'current_user_only',
        'label' => 'LBL_CURRENT_USER_FILTER',
        'type' => 'bool',
        'default' => true,
      ),
      'favorites_only' => 
      array (
        'name' => 'favorites_only',
        'label' => 'LBL_FAVORITES_FILTER',
        'type' => 'bool',
        'default' => true,
      ),
    ),
    'advanced_search' => 
    array (
      'name' => 
      array (
        'name' => 'name',
        'default' => true,
        'width' => 10,
      ),
      'start_date' => 
      array (
        'name' => 'start_date',
        'type' => 'date',
        'displayParams' => 
        array (
          'showFormats' => true,
        ),
        'default' => true,
        'width' => 10,
      ),
      'end_date' => 
      array (
        'name' => 'end_date',
        'type' => 'date',
        'displayParams' => 
        array (
          'showFormats' => true,
        ),
        'default' => true,
        'width' => 10,
      ),
      'status' => 
      array (
        'name' => 'status',
        'default' => true,
        'width' => 10,
      ),
      'campaign_type' => 
      array (
        'name' => 'campaign_type',
        'default' => true,
        'width' => 10,
      ),
      'referral_campaign_c' => 
      array (
        'type' => 'bool',
        'default' => true,
        'label' => 'LBL_REFERRAL_CAMPAIGN',
        'width' => 10,
        'name' => 'referral_campaign_c',
      ),
      'actual_end_date_c' => 
      array (
        'type' => 'date',
        'label' => 'LBL_ACTUAL_END_DATE',
        'width' => 10,
        'default' => true,
        'name' => 'actual_end_date_c',
      ),
      'assigned_user_id' => 
      array (
        'name' => 'assigned_user_id',
        'label' => 'LBL_ASSIGNED_TO',
        'type' => 'enum',
        'function' => 
        array (
          'name' => 'get_user_array',
          'params' => 
          array (
            0 => false,
          ),
        ),
        'default' => true,
        'width' => 10,
      ),
      'favorites_only' => 
      array (
        'name' => 'favorites_only',
        'label' => 'LBL_FAVORITES_FILTER',
        'type' => 'bool',
        'default' => true,
        'width' => 10,
      ),
    ),
  ),
  'templateMeta' => 
  array (
    'maxColumns' => '3',
    'maxColumnsBasic' => '4',
    'widths' => 
    array (
      'label' => '10',
      'field' => '30',
    ),
  ),
);
