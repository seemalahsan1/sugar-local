<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/rq_rate_quote_activities_1_tasks_Tasks.php

// created: 2018-04-17 10:39:44
$dictionary["Task"]["fields"]["rq_rate_quote_activities_1_tasks"] = array (
  'name' => 'rq_rate_quote_activities_1_tasks',
  'type' => 'link',
  'relationship' => 'rq_rate_quote_activities_1_tasks',
  'source' => 'non-db',
  'module' => 'RQ_Rate_Quote',
  'bean_name' => 'RQ_Rate_Quote',
  'vname' => 'LBL_RQ_RATE_QUOTE_ACTIVITIES_1_TASKS_FROM_RQ_RATE_QUOTE_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/make_personal_disable.php




?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/make_personal_enable.php




?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/make_search_disable.php


$dictionary['Task']['fields']['name']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Task']['fields']['description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);


?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/sugarfield_date_start.php

 // created: 2020-11-11 08:35:39
$dictionary['Task']['fields']['date_start']['audited']=true;
$dictionary['Task']['fields']['date_start']['massupdate']=true;
$dictionary['Task']['fields']['date_start']['duplicate_merge']='enabled';
$dictionary['Task']['fields']['date_start']['duplicate_merge_dom_value']='1';
$dictionary['Task']['fields']['date_start']['merge_filter']='disabled';
$dictionary['Task']['fields']['date_start']['unified_search']=false;
$dictionary['Task']['fields']['date_start']['calculated']=false;
$dictionary['Task']['fields']['date_start']['enable_range_search']='1';

 
?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/sugarfield_date_due.php

 // created: 2020-11-11 08:35:50
$dictionary['Task']['fields']['date_due']['audited']=true;
$dictionary['Task']['fields']['date_due']['massupdate']=true;
$dictionary['Task']['fields']['date_due']['duplicate_merge']='enabled';
$dictionary['Task']['fields']['date_due']['duplicate_merge_dom_value']='1';
$dictionary['Task']['fields']['date_due']['merge_filter']='disabled';
$dictionary['Task']['fields']['date_due']['unified_search']=false;
$dictionary['Task']['fields']['date_due']['full_text_search']=array (
);
$dictionary['Task']['fields']['date_due']['calculated']=false;
$dictionary['Task']['fields']['date_due']['enable_range_search']='1';

 
?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/life_contacts_activities_1_tasks_Tasks.php

// created: 2023-12-07 17:10:29
$dictionary["Task"]["fields"]["life_contacts_activities_1_tasks"] = array (
  'name' => 'life_contacts_activities_1_tasks',
  'type' => 'link',
  'relationship' => 'life_contacts_activities_1_tasks',
  'source' => 'non-db',
  'module' => 'Life_Contacts',
  'bean_name' => 'Life_Contacts',
  'vname' => 'LBL_LIFE_CONTACTS_ACTIVITIES_1_TASKS_FROM_LIFE_CONTACTS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/ll_life_lead_activities_1_tasks_Tasks.php

// created: 2023-11-14 11:13:55
$dictionary["Task"]["fields"]["ll_life_lead_activities_1_tasks"] = array (
  'name' => 'll_life_lead_activities_1_tasks',
  'type' => 'link',
  'relationship' => 'll_life_lead_activities_1_tasks',
  'source' => 'non-db',
  'module' => 'LL_Life_Lead',
  'bean_name' => 'LL_Life_Lead',
  'vname' => 'LBL_LL_LIFE_LEAD_ACTIVITIES_1_TASKS_FROM_LL_LIFE_LEAD_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/sugarfield_agent_lead_score_c.php

 // created: 2024-02-06 13:41:54
$dictionary['Task']['fields']['agent_lead_score_c']['labelValue']='Agent Lead Score';
$dictionary['Task']['fields']['agent_lead_score_c']['enforced']='';
$dictionary['Task']['fields']['agent_lead_score_c']['dependency']='';
$dictionary['Task']['fields']['agent_lead_score_c']['required_formula']='';
$dictionary['Task']['fields']['agent_lead_score_c']['readonly_formula']='';
$dictionary['Task']['fields']['agent_lead_score_c']['visibility_grid']='';
$dictionary['Task']['fields']['agent_lead_score_c']['colors']=array (
 0 => '#ffffff',
  'Cold' => '#002aff',
  'Cool' => '#4df3ff',
  'Neutral' => '#57fb41',
  'Warm' => '#fe6767',
  'Hot' => '#bc0606',
);
$dictionary['Task']['fields']['agent_lead_score_c']['text_color']='#000000';

 
?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/sugarfield_brand_c.php

 // created: 2024-02-29 14:37:35
$dictionary['Task']['fields']['brand_c']['labelValue']='Brand';
$dictionary['Task']['fields']['brand_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Task']['fields']['brand_c']['enforced']='';
$dictionary['Task']['fields']['brand_c']['dependency']='';
$dictionary['Task']['fields']['brand_c']['required_formula']='';
$dictionary['Task']['fields']['brand_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/sugarfield_description.php

 // created: 2024-03-07 18:40:30
$dictionary['Task']['fields']['description']['required']=false;
$dictionary['Task']['fields']['description']['audited']=true;
$dictionary['Task']['fields']['description']['massupdate']=false;
$dictionary['Task']['fields']['description']['hidemassupdate']=false;
$dictionary['Task']['fields']['description']['comments']='Full text of the note';
$dictionary['Task']['fields']['description']['duplicate_merge']='enabled';
$dictionary['Task']['fields']['description']['duplicate_merge_dom_value']='1';
$dictionary['Task']['fields']['description']['merge_filter']='disabled';
$dictionary['Task']['fields']['description']['unified_search']=false;
$dictionary['Task']['fields']['description']['calculated']=false;
$dictionary['Task']['fields']['description']['rows']='6';
$dictionary['Task']['fields']['description']['cols']='80';

 
?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Task']['full_text_search']=false;

?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/sugarfield_task_types_c.php

 // created: 2024-07-17 18:35:27
$dictionary['Task']['fields']['task_types_c']['labelValue']='Type of Task';
$dictionary['Task']['fields']['task_types_c']['enforced']='';
$dictionary['Task']['fields']['task_types_c']['dependency']='';
$dictionary['Task']['fields']['task_types_c']['required_formula']='';
$dictionary['Task']['fields']['task_types_c']['readonly_formula']='';
$dictionary['Task']['fields']['task_types_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Tasks/Ext/Vardefs/tasks_error_fields.php


$dictionary["Task"]["fields"]["error"] = array(
    'required' => false,
    'name' => 'error',
    'vname' => 'LBL_ERROR',
    'type' => 'bool',
    'massupdate' => true,
    'no_default' => false,
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'default' => false,
    'calculated' => false,
);

$dictionary["Task"]["fields"]["error_description"] = array(
    'required' => false,
    'name' => 'error_description',
    'vname' => 'LBL_ERROR_DESCRIPTION',
    'type' => 'text',
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'readonly' => false,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'default' => '',
    'full_text_search' => 
    array (
        'enabled' => '0',
        'boost' => '1',
        'searchable' => false,
    ),
    'calculated' => false,
    'dependency' => 'equal($error, true)',
    'required' => true,
    'required_formula' => 'equal($error,true)',
);

$dictionary['Task']['fields']['error_module_name'] = array(
    'name' => 'error_module_name',
    'vname' => 'LBL_ERROR_MODULE_NAME',
    'type' => 'varchar',
    'len' => '255',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Field to identify the module type in reports'
);

$dictionary['Task']['fields']['error_date'] = array(
    'name' => 'error_date',
    'vname' => 'LBL_ERROR_DATE',
    'type' => 'datetime',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Date when an error was recorded'
);


?>
