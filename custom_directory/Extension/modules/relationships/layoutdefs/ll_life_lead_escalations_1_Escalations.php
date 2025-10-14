<?php
 // created: 2023-11-14 14:00:16
$layout_defs["Escalations"]["subpanel_setup"]['ll_life_lead_escalations_1'] = array (
  'order' => 100,
  'module' => 'LL_Life_Lead',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_LL_LIFE_LEAD_ESCALATIONS_1_FROM_LL_LIFE_LEAD_TITLE',
  'get_subpanel_data' => 'll_life_lead_escalations_1',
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
