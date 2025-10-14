<?php
 // created: 2017-12-04 17:07:43
$layout_defs["Leads"]["subpanel_setup"]['leads_crd_cardtoken_1'] = array (
  'order' => 100,
  'module' => 'CRD_CardToken',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_LEADS_CRD_CARDTOKEN_1_FROM_CRD_CARDTOKEN_TITLE',
  'get_subpanel_data' => 'leads_crd_cardtoken_1',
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
