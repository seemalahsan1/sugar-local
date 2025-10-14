<?php
 // created: 2017-09-01 13:18:06
$layout_defs["RC_Rate_Code"]["subpanel_setup"]['rc_rate_code_leads_1'] = array (
  'order' => 100,
  'module' => 'Leads',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_RC_RATE_CODE_LEADS_1_FROM_LEADS_TITLE',
  'get_subpanel_data' => 'rc_rate_code_leads_1',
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
