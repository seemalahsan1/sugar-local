<?php
// created: 2020-03-06 19:57:25
$viewdefs['Emails']['base']['view']['subpanel-for-leads'] = array (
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
          'name' => 'name',
          'default' => true,
          'label' => 'LBL_LIST_SUBJECT',
          'enabled' => true,
          'type' => 'name',
        ),
        1 => 
        array (
          'name' => 'status',
          'default' => true,
          'label' => 'LBL_LIST_STATUS',
          'enabled' => true,
          'type' => 'enum',
        ),
        2 => 
        array (
          'name' => 'date_entered',
          'default' => true,
          'label' => 'LBL_DATE_CREATED',
          'enabled' => true,
          'type' => 'datetime',
        ),
        3 => 
        array (
          'name' => 'date_modified',
          'default' => true,
          'label' => 'LBL_DATE_MODIFIED',
          'enabled' => true,
          'type' => 'datetime',
        ),
        4 => 
        array (
          'name' => 'assigned_user_name',
          'target_record_key' => 'assigned_user_id',
          'target_module' => 'Employees',
          'default' => true,
          'label' => 'LBL_ASSIGNED_USER',
          'enabled' => true,
          'link' => true,
          'type' => 'relate',
        ),
        5 => 
        array (
          'type' => 'relate',
          'link' => true,
          'default' => true,
          'target_module' => 'Users',
          'target_record_key' => 'created_by',
          'label' => 'LBL_CREATED',
          'enabled' => true,
          'name' => 'created_by_name',
        ),
        6 => 
        array (
          'type' => 'relate',
          'link' => true,
          'default' => true,
          'target_module' => 'Users',
          'target_record_key' => 'modified_user_id',
          'label' => 'LBL_MODIFIED_NAME',
          'enabled' => true,
          'name' => 'modified_by_name',
        ),
      ),
    ),
  ),
  'type' => 'subpanel-list',
);