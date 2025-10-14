<?php
 // created: 2020-03-07 11:16:11
$layout_defs["DataPrivacy"]["subpanel_setup"]['dataprivacy_mem_membership_1'] = array (
  'order' => 100,
  'module' => 'mem_Membership',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_DATAPRIVACY_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE',
  'get_subpanel_data' => 'dataprivacy_mem_membership_1',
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
