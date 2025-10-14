<?php
 // created: 2019-03-07 19:42:27
$layout_defs["mem_Membership"]["subpanel_setup"]['mem_membership_notes_1'] = array (
  'order' => 100,
  'module' => 'Notes',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_MEM_MEMBERSHIP_NOTES_1_FROM_NOTES_TITLE',
  'get_subpanel_data' => 'mem_membership_notes_1',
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
