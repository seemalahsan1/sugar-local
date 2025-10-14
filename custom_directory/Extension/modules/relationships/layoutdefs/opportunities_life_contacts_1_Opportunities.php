<?php
 // created: 2023-12-07 10:44:48
$layout_defs["Opportunities"]["subpanel_setup"]['opportunities_life_contacts_1'] = array (
  'order' => 100,
  'module' => 'Life_Contacts',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_OPPORTUNITIES_LIFE_CONTACTS_1_FROM_LIFE_CONTACTS_TITLE',
  'get_subpanel_data' => 'opportunities_life_contacts_1',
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
