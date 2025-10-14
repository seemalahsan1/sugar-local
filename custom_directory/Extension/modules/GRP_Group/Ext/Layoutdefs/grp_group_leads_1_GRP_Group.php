<?php
 // created: 2018-03-22 12:12:02
$layout_defs["GRP_Group"]["subpanel_setup"]['grp_group_leads_1'] = array (
  'order' => 100,
  'module' => 'Leads',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_GRP_GROUP_LEADS_1_FROM_LEADS_TITLE',
  'get_subpanel_data' => 'grp_group_leads_1',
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
