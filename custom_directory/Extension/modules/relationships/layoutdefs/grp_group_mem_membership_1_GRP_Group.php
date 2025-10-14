<?php
 // created: 2017-11-24 15:13:27
$layout_defs["GRP_Group"]["subpanel_setup"]['grp_group_mem_membership_1'] = array (
  'order' => 100,
  'module' => 'mem_Membership',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_GRP_GROUP_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE',
  'get_subpanel_data' => 'grp_group_mem_membership_1',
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
