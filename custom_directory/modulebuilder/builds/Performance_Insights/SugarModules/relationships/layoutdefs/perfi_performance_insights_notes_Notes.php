<?php
 // created: 2018-05-01 16:26:48
$layout_defs["Notes"]["subpanel_setup"]['perfi_performance_insights_notes'] = array (
  'order' => 100,
  'module' => 'PerfI_Performance_Insights',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_PERFI_PERFORMANCE_INSIGHTS_NOTES_FROM_PERFI_PERFORMANCE_INSIGHTS_TITLE',
  'get_subpanel_data' => 'perfi_performance_insights_notes',
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopButtonQuickCreate',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopSelectButton',
      'mode' => 'MultiSelect',
    ),
  ),
);
