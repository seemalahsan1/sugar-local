<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/rq_rate_quote_activities_1_emails_Emails.php

// created: 2018-04-17 10:39:46
$dictionary["Email"]["fields"]["rq_rate_quote_activities_1_emails"] = array (
  'name' => 'rq_rate_quote_activities_1_emails',
  'type' => 'link',
  'relationship' => 'rq_rate_quote_activities_1_emails',
  'source' => 'non-db',
  'module' => 'RQ_Rate_Quote',
  'bean_name' => 'RQ_Rate_Quote',
  'vname' => 'LBL_RQ_RATE_QUOTE_ACTIVITIES_1_EMAILS_FROM_RQ_RATE_QUOTE_TITLE',
);


$dictionary["Email"]["relationships"]["rq_rate_quote_activities_1_emails"]
 = array(
            'lhs_module' => 'Emails',
            'lhs_table' => 'emails',
            'lhs_key' => 'id',
            'rhs_module' => 'RQ_Rate_Quote',
            'rhs_table' => 'rq_rate_quote',
            'rhs_key' => 'id',
            'relationship_type' => 'many-to-many',
            'join_table' => 'emails_beans',
            'join_key_lhs' => 'email_id',
            'join_key_rhs' => 'bean_id',
            'relationship_role_column' => 'bean_module',
            'relationship_role_column_value' => 'RQ_Rate_Quote',
        );
?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/sugarfield_have_read_c.php

 // created: 2020-03-07 10:59:50
$dictionary['Email']['fields']['have_read_c']['labelValue']='Have Read';
$dictionary['Email']['fields']['have_read_c']['enforced']='';
$dictionary['Email']['fields']['have_read_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/sugarfield_have_read_needs_reply_c.php

 // created: 2020-11-12 17:58:40
$dictionary['Email']['fields']['have_read_needs_reply_c']['labelValue']='Needs Reply';
$dictionary['Email']['fields']['have_read_needs_reply_c']['enforced']='false';
$dictionary['Email']['fields']['have_read_needs_reply_c']['dependency']='not(equal($have_read_c,"0"))';

 
?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/sugarfield_have_read_no_response_needed_c.php

 // created: 2020-11-12 17:59:53
$dictionary['Email']['fields']['have_read_no_response_needed_c']['labelValue']='No Response Needed';
$dictionary['Email']['fields']['have_read_no_response_needed_c']['enforced']='';
$dictionary['Email']['fields']['have_read_no_response_needed_c']['dependency']='and(equal($have_read_c,"1"),equal($have_read_needs_reply_c,"0"))';

 
?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/sugarfield_brand_c.php

 // created: 2024-02-06 13:45:26
$dictionary['Email']['fields']['brand_c']['labelValue']='Brand';
$dictionary['Email']['fields']['brand_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Email']['fields']['brand_c']['enforced']='';
$dictionary['Email']['fields']['brand_c']['dependency']='';
$dictionary['Email']['fields']['brand_c']['required_formula']='';
$dictionary['Email']['fields']['brand_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/life_contacts_activities_1_emails_Emails.php

// created: 2023-12-07 17:10:34
$dictionary["Email"]["fields"]["life_contacts_activities_1_emails"] = array (
  'name' => 'life_contacts_activities_1_emails',
  'type' => 'link',
  'relationship' => 'life_contacts_activities_1_emails',
  'source' => 'non-db',
  'module' => 'Life_Contacts',
  'bean_name' => 'Life_Contacts',
  'vname' => 'LBL_LIFE_CONTACTS_ACTIVITIES_1_EMAILS_FROM_LIFE_CONTACTS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/ll_life_lead_activities_1_emails_Emails.php

// created: 2023-11-14 11:13:58
$dictionary["Email"]["fields"]["ll_life_lead_activities_1_emails"] = array (
  'name' => 'll_life_lead_activities_1_emails',
  'type' => 'link',
  'relationship' => 'll_life_lead_activities_1_emails',
  'source' => 'non-db',
  'module' => 'LL_Life_Lead',
  'bean_name' => 'LL_Life_Lead',
  'vname' => 'LBL_LL_LIFE_LEAD_ACTIVITIES_1_EMAILS_FROM_LL_LIFE_LEAD_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/sugarfield_agent_lead_score_c.php

 // created: 2024-02-06 13:45:53
$dictionary['Email']['fields']['agent_lead_score_c']['labelValue']='Agent Lead Score';
$dictionary['Email']['fields']['agent_lead_score_c']['enforced']='';
$dictionary['Email']['fields']['agent_lead_score_c']['dependency']='';
$dictionary['Email']['fields']['agent_lead_score_c']['required_formula']='';
$dictionary['Email']['fields']['agent_lead_score_c']['readonly_formula']='';
$dictionary['Email']['fields']['agent_lead_score_c']['visibility_grid']='';
$dictionary['Email']['fields']['agent_lead_score_c']['colors']=array (
 0 => '#ffffff',
  'Cold' => '#002aff',
  'Cool' => '#4df3ff',
  'Neutral' => '#57fb41',
  'Warm' => '#fe6767',
  'Hot' => '#bc0606',
);
$dictionary['Email']['fields']['agent_lead_score_c']['text_color']='#000000';

 
?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Email']['full_text_search']=true;

?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/parent_type.php


// $dictionary['Email']['fields']['parent_type']['default']='Leads';

?>
<?php
// Merged from custom/Extension/modules/Emails/Ext/Vardefs/emails_error_fields.php


$dictionary["Email"]["fields"]["error"] = array(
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

$dictionary["Email"]["fields"]["error_description"] = array(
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

$dictionary['Email']['fields']['error_module_name'] = array(
    'name' => 'error_module_name',
    'vname' => 'LBL_ERROR_MODULE_NAME',
    'type' => 'varchar',
    'len' => '255',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Field to identify the module type in reports'
);

$dictionary['Email']['fields']['error_date'] = array(
    'name' => 'error_date',
    'vname' => 'LBL_ERROR_DATE',
    'type' => 'datetime',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Date when an error was recorded'
);


?>
