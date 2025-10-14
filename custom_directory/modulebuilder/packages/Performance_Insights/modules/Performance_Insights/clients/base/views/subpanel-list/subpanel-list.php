<?php
// created: 2017-11-14 16:05:13
$viewdefs['PerfI_Performance_Insights']['base']['view']['subpanel-list'] = array (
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
          'label' => 'LBL_NAME',
          'enabled' => true,
          'default' => true,
          'name' => 'name',
          'link' => true,
        ),
        1 => 
        array (
          'name' => 'description',
          'label' => 'LBL_DESCRIPTION',
          'enabled' => true,
          'sortable' => false,
          'default' => true,
        ),
        2 => 
        array (
          'name' => 'video_link',
          'label' => 'LBL_VIDEO_LINK',
          'enabled' => true,
          'default' => true,
        ),
        3 => 
        array (
          'name' => 'sugar_module_focus',
          'label' => 'LBL_SUGAR_MODULE_FOCUS',
          'enabled' => true,
          'default' => true,
        ),
        4 => 
        array (
          'name' => 'resource_type',
          'label' => 'LBL_RESOURCE_TYPE',
          'enabled' => true,
          'default' => true,
        ),
        5 => 
        array (
          'label' => 'LBL_DATE_MODIFIED',
          'enabled' => true,
          'default' => true,
          'name' => 'date_modified',
        ),
      ),
    ),
  ),
  'orderBy' => 
  array (
    'field' => 'date_modified',
    'direction' => 'desc',
  ),
);