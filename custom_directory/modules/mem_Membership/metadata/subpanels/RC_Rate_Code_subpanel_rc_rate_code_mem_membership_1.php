<?php
// created: 2017-09-05 21:00:19
$subpanel_layout['list_fields'] = array (
  'membership_id' => 
  array (
    'type' => 'varchar',
    'default' => true,
    'vname' => 'LBL_MEMBERSHIP_ID',
    'width' => 10,
  ),
  'name' => 
  array (
    'vname' => 'LBL_NAME',
    'widget_class' => 'SubPanelDetailViewLink',
    'width' => 10,
    'default' => true,
  ),
  'cover_status' => 
  array (
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_COVER_STATUS',
    'width' => 10,
  ),
  'join_date' => 
  array (
    'type' => 'date',
    'vname' => 'LBL_JOIN_DATE',
    'width' => 10,
    'default' => true,
  ),
  'date_modified' => 
  array (
    'vname' => 'LBL_DATE_MODIFIED',
    'width' => 10,
    'default' => true,
  ),
  'membership_ratecode' => 
  array (
    'type' => 'enum',
    'default' => true,
    'vname' => 'LBL_MEMBERSHIP_RATECODE',
    'width' => 10,
  ),
);