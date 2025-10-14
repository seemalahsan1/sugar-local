<?php
 // created: 2019-03-07 19:41:54
$layout_defs["mem_Membership"]["subpanel_setup"]['mem_membership_sec_securedsigning_1'] = array (
  'order' => 100,
  'module' => 'sec_SecuredSigning',
  'subpanel_name' => 'ForMem_membershipMem_membership_sec_securedsigning_1',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_MEM_MEMBERSHIP_SEC_SECUREDSIGNING_1_FROM_SEC_SECUREDSIGNING_TITLE',
  'get_subpanel_data' => 'mem_membership_sec_securedsigning_1',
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
