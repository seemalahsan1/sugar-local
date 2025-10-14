<?php
// created: 2017-09-05 21:00:19
$viewdefs['mem_Membership']['base']['view']['subpanel-for-rc_rate_code-rc_rate_code_mem_membership_1'] = array (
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
          'name' => 'membership_id',
          'label' => 'LBL_MEMBERSHIP_ID',
          'enabled' => true,
          'default' => true,
        ),
        1 => 
        array (
          'label' => 'LBL_NAME',
          'enabled' => true,
          'default' => true,
          'name' => 'name',
          'link' => true,
        ),
        2 => 
        array (
          'name' => 'cover_status',
          'label' => 'LBL_COVER_STATUS',
          'enabled' => true,
          'default' => true,
        ),
        3 => 
        array (
          'name' => 'join_date',
          'label' => 'LBL_JOIN_DATE',
          'enabled' => true,
          'default' => true,
        ),
        4 => 
        array (
          'label' => 'LBL_DATE_MODIFIED',
          'enabled' => true,
          'default' => true,
          'name' => 'date_modified',
        ),
        5 => 
        array (
          'name' => 'membership_ratecode',
          'label' => 'LBL_MEMBERSHIP_RATECODE',
          'enabled' => true,
          'default' => true,
        ),
      ),
    ),
  ),
  'orderBy' => 
  array (
    'field' => 'date_modified',
    'direction' => 'desc',
  ),
  'type' => 'subpanel-list',
);