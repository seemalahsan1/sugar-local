<?php
 // created: 2017-08-17 09:28:54
$layout_defs["mem_Membership"]["subpanel_setup"]['mem_membership_contacts'] = array (
  'order' => 100,
  'module' => 'Contacts',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_MEM_MEMBERSHIP_CONTACTS_FROM_CONTACTS_TITLE',
  'get_subpanel_data' => 'mem_membership_contacts',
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
