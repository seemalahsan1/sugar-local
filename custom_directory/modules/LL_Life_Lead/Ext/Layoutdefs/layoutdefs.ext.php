<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/LL_Life_Lead/Ext/Layoutdefs/ll_life_lead_activities_1_calls_LL_Life_Lead.php

 // created: 2023-11-14 11:13:46
$layout_defs["LL_Life_Lead"]["subpanel_setup"]['activities'] = array (
  'order' => 10,
  'sort_order' => 'desc',
  'sort_by' => 'date_start',
  'title_key' => 'LBL_ACTIVITIES_SUBPANEL_TITLE',
  'type' => 'collection',
  'subpanel_name' => 'activities',
  'module' => 'Activities',
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopCreateTaskButton',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopScheduleMeetingButton',
    ),
    2 => 
    array (
      'widget_class' => 'SubPanelTopScheduleCallButton',
    ),
    3 => 
    array (
      'widget_class' => 'SubPanelTopComposeEmailButton',
    ),
  ),
  'collection_list' => 
  array (
    'meetings' => 
    array (
      'module' => 'Meetings',
      'subpanel_name' => 'ForActivities',
      'get_subpanel_data' => 'll_life_lead_activities_1_meetings',
    ),
    'tasks' => 
    array (
      'module' => 'Tasks',
      'subpanel_name' => 'ForActivities',
      'get_subpanel_data' => 'll_life_lead_activities_1_tasks',
    ),
    'calls' => 
    array (
      'module' => 'Calls',
      'subpanel_name' => 'ForActivities',
      'get_subpanel_data' => 'll_life_lead_activities_1_calls',
    ),
  ),
  'get_subpanel_data' => 'activities',
);
$layout_defs["LL_Life_Lead"]["subpanel_setup"]['history'] = array (
  'order' => 20,
  'sort_order' => 'desc',
  'sort_by' => 'date_modified',
  'title_key' => 'LBL_HISTORY',
  'type' => 'collection',
  'subpanel_name' => 'history',
  'module' => 'History',
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopCreateNoteButton',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopArchiveEmailButton',
    ),
    2 => 
    array (
      'widget_class' => 'SubPanelTopSummaryButton',
    ),
  ),
  'collection_list' => 
  array (
    'meetings' => 
    array (
      'module' => 'Meetings',
      'subpanel_name' => 'ForHistory',
      'get_subpanel_data' => 'll_life_lead_activities_1_meetings',
    ),
    'tasks' => 
    array (
      'module' => 'Tasks',
      'subpanel_name' => 'ForHistory',
      'get_subpanel_data' => 'll_life_lead_activities_1_tasks',
    ),
    'calls' => 
    array (
      'module' => 'Calls',
      'subpanel_name' => 'ForHistory',
      'get_subpanel_data' => 'll_life_lead_activities_1_calls',
    ),
    'notes' => 
    array (
      'module' => 'Notes',
      'subpanel_name' => 'ForHistory',
      'get_subpanel_data' => 'll_life_lead_activities_1_notes',
    ),
    'emails' => 
    array (
      'module' => 'Emails',
      'subpanel_name' => 'ForHistory',
      'get_subpanel_data' => 'll_life_lead_activities_1_emails',
    ),
  ),
  'get_subpanel_data' => 'history',
);

?>
<?php
// Merged from custom/Extension/modules/LL_Life_Lead/Ext/Layoutdefs/ll_life_lead_documents_1_LL_Life_Lead.php

 // created: 2023-11-14 11:15:27
$layout_defs["LL_Life_Lead"]["subpanel_setup"]['ll_life_lead_documents_1'] = array (
  'order' => 100,
  'module' => 'Documents',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_LL_LIFE_LEAD_DOCUMENTS_1_FROM_DOCUMENTS_TITLE',
  'get_subpanel_data' => 'll_life_lead_documents_1',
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

?>
<?php
// Merged from custom/Extension/modules/LL_Life_Lead/Ext/Layoutdefs/ll_life_lead_escalations_1_LL_Life_Lead.php

 // created: 2023-11-14 14:00:16
$layout_defs["LL_Life_Lead"]["subpanel_setup"]['ll_life_lead_escalations_1'] = array (
  'order' => 100,
  'module' => 'Escalations',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_LL_LIFE_LEAD_ESCALATIONS_1_FROM_ESCALATIONS_TITLE',
  'get_subpanel_data' => 'll_life_lead_escalations_1',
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

?>
<?php
// Merged from custom/Extension/modules/LL_Life_Lead/Ext/Layoutdefs/ll_life_lead_cons_consent_management_1_LL_Life_Lead.php

 // created: 2023-12-07 10:43:28
$layout_defs["LL_Life_Lead"]["subpanel_setup"]['ll_life_lead_cons_consent_management_1'] = array (
  'order' => 100,
  'module' => 'Cons_Consent_Management',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_LL_LIFE_LEAD_CONS_CONSENT_MANAGEMENT_1_FROM_CONS_CONSENT_MANAGEMENT_TITLE',
  'get_subpanel_data' => 'll_life_lead_cons_consent_management_1',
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

?>
<?php
// Merged from custom/Extension/modules/LL_Life_Lead/Ext/Layoutdefs/_overrideLL_Life_Lead_subpanel_ll_life_lead_cons_consent_management_1.php

//auto-generated file DO NOT EDIT
$layout_defs['LL_Life_Lead']['subpanel_setup']['ll_life_lead_cons_consent_management_1']['override_subpanel_name'] = 'LL_Life_Lead_subpanel_ll_life_lead_cons_consent_management_1';

?>
