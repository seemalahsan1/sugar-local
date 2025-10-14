<?php
 // created: 2019-01-23 11:02:28
$layout_defs["Notes"]["subpanel_setup"]['notes_sign_signatories_1'] = array (
  'order' => 100,
  'module' => 'sign_Signatories',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_NOTES_SIGN_SIGNATORIES_1_FROM_SIGN_SIGNATORIES_TITLE',
  'get_subpanel_data' => 'notes_sign_signatories_1',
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
