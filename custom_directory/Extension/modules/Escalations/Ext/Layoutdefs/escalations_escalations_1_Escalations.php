<?php
 // created: 2023-11-14 12:00:13
$layout_defs["Escalations"]["subpanel_setup"]['escalations_escalations_1'] = array (
  'order' => 100,
  'module' => 'Escalations',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ESCALATIONS_ESCALATIONS_1_FROM_ESCALATIONS_R_TITLE',
  'get_subpanel_data' => 'escalations_escalations_1',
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
