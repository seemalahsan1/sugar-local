<?php
$module_name = 'PerfI_Performance_Insights';
$subpanel_layout = 
array (
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopCreateButton',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopSelectButton',
      'popup_module' => 'PerfI_Performance_Insights',
    ),
  ),
  'where' => '',
  'list_fields' => 
  array (
    'name' => 
    array (
      'vname' => 'LBL_NAME',
      'widget_class' => 'SubPanelDetailViewLink',
      'width' => '10%',
      'default' => true,
    ),
    'description' => 
    array (
      'type' => 'text',
      'vname' => 'LBL_DESCRIPTION',
      'sortable' => false,
      'width' => '10%',
      'default' => true,
    ),
    'video_link' => 
    array (
      'type' => 'url',
      'default' => true,
      'vname' => 'LBL_VIDEO_LINK',
      'width' => '10%',
    ),
    'sugar_module_focus' => 
    array (
      'type' => 'multienum',
      'default' => true,
      'vname' => 'LBL_SUGAR_MODULE_FOCUS',
      'width' => '10%',
    ),
    'resource_type' => 
    array (
      'type' => 'enum',
      'default' => true,
      'vname' => 'LBL_RESOURCE_TYPE',
      'width' => '10%',
    ),
    'date_modified' => 
    array (
      'vname' => 'LBL_DATE_MODIFIED',
      'width' => '10%',
      'default' => true,
    ),
    'edit_button' => 
    array (
      'vname' => 'LBL_EDIT_BUTTON',
      'widget_class' => 'SubPanelEditButton',
      'module' => 'PerfI_Performance_Insights',
      'width' => '4%',
    ),
    'remove_button' => 
    array (
      'vname' => 'LBL_REMOVE',
      'widget_class' => 'SubPanelRemoveButton',
      'module' => 'PerfI_Performance_Insights',
      'width' => '5%',
    ),
  ),
);
