<?php
 // created: 2018-04-17 10:12:03
$layout_defs["Leads"]["subpanel_setup"]['leads_rq_rate_quote_1'] = array (
  'order' => 100,
  'module' => 'RQ_Rate_Quote',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_LEADS_RQ_RATE_QUOTE_1_FROM_RQ_RATE_QUOTE_TITLE',
  'get_subpanel_data' => 'leads_rq_rate_quote_1',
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
