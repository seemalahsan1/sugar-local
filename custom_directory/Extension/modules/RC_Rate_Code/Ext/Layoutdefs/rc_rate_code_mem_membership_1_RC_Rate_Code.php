<?php
 // created: 2017-09-01 13:18:26
$layout_defs["RC_Rate_Code"]["subpanel_setup"]['rc_rate_code_mem_membership_1'] = array (
  'order' => 100,
  'module' => 'mem_Membership',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_RC_RATE_CODE_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE',
  'get_subpanel_data' => 'rc_rate_code_mem_membership_1',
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
