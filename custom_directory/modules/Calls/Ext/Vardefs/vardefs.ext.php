<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_direction.php

 // created: 2018-07-20 16:53:47
$dictionary['Call']['fields']['direction']['default']='Outbound';
$dictionary['Call']['fields']['direction']['audited']=false;
$dictionary['Call']['fields']['direction']['massupdate']=true;
$dictionary['Call']['fields']['direction']['comments']='Indicates whether call is inbound or outbound';
$dictionary['Call']['fields']['direction']['duplicate_merge']='enabled';
$dictionary['Call']['fields']['direction']['duplicate_merge_dom_value']='1';
$dictionary['Call']['fields']['direction']['merge_filter']='disabled';
$dictionary['Call']['fields']['direction']['calculated']=false;
$dictionary['Call']['fields']['direction']['dependency']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/rq_rate_quote_activities_1_calls_Calls.php

// created: 2018-04-17 10:39:38
$dictionary["Call"]["fields"]["rq_rate_quote_activities_1_calls"] = array (
  'name' => 'rq_rate_quote_activities_1_calls',
  'type' => 'link',
  'relationship' => 'rq_rate_quote_activities_1_calls',
  'source' => 'non-db',
  'module' => 'RQ_Rate_Quote',
  'bean_name' => 'RQ_Rate_Quote',
  'vname' => 'LBL_RQ_RATE_QUOTE_ACTIVITIES_1_CALLS_FROM_RQ_RATE_QUOTE_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_name.php

 // created: 2018-08-29 15:19:35
$dictionary['Call']['fields']['name']['audited']=false;
$dictionary['Call']['fields']['name']['massupdate']=false;
$dictionary['Call']['fields']['name']['comments']='Brief description of the call';
$dictionary['Call']['fields']['name']['importable']='false';
$dictionary['Call']['fields']['name']['duplicate_merge']='disabled';
$dictionary['Call']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['name']['merge_filter']='disabled';
$dictionary['Call']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.41',
  'searchable' => true,
);
$dictionary['Call']['fields']['name']['calculated']='1';
$dictionary['Call']['fields']['name']['formula']='concat("Follow up ","#",toString(timestamp(now())))';
$dictionary['Call']['fields']['name']['enforced']=true;

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/make_search_disable.php


$dictionary['Call']['fields']['name']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Call']['fields']['description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);


?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/make_personal_disable.php




?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/make_personal_enable.php




?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_timestamp_start_date_c.php

 // created: 2024-02-06 10:18:01
$dictionary['Call']['fields']['timestamp_start_date_c']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['timestamp_start_date_c']['labelValue']='TimeStamp Start Date';
$dictionary['Call']['fields']['timestamp_start_date_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Call']['fields']['timestamp_start_date_c']['calculated']='true';
$dictionary['Call']['fields']['timestamp_start_date_c']['formula']='timestamp($date_start)';
$dictionary['Call']['fields']['timestamp_start_date_c']['enforced']='true';
$dictionary['Call']['fields']['timestamp_start_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_call_band_c.php

 // created: 2024-02-06 10:17:56
$dictionary['Call']['fields']['call_band_c']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['call_band_c']['labelValue']='Call Band';
$dictionary['Call']['fields']['call_band_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Call']['fields']['call_band_c']['calculated']='true';
$dictionary['Call']['fields']['call_band_c']['formula']='ifElse(
isWithinRange($hours_of_call_c,9,11),
"Morning",
ifElse(
isWithinRange($hours_of_call_c,12,17),
"Evening",
"Out of Working Hours"
)
)';
$dictionary['Call']['fields']['call_band_c']['enforced']='true';
$dictionary['Call']['fields']['call_band_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_hours_of_call_c.php

 // created: 2024-02-06 10:17:56
$dictionary['Call']['fields']['hours_of_call_c']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['hours_of_call_c']['labelValue']='Hours of Call';
$dictionary['Call']['fields']['hours_of_call_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Call']['fields']['hours_of_call_c']['calculated']='true';
$dictionary['Call']['fields']['hours_of_call_c']['formula']='hourOfDayCalc($date_start)';
$dictionary['Call']['fields']['hours_of_call_c']['enforced']='true';
$dictionary['Call']['fields']['hours_of_call_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_callcounter_c.php

 // created: 2024-02-06 10:17:56
$dictionary['Call']['fields']['callcounter_c']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['callcounter_c']['labelValue']='CallCounter';
$dictionary['Call']['fields']['callcounter_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Call']['fields']['callcounter_c']['calculated']='1';
$dictionary['Call']['fields']['callcounter_c']['formula']='ifElse(equal($status,"Complete"),1,0)';
$dictionary['Call']['fields']['callcounter_c']['enforced']='1';
$dictionary['Call']['fields']['callcounter_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_date_start_report_c.php

 // created: 2024-02-06 10:17:56
$dictionary['Call']['fields']['date_start_report_c']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['date_start_report_c']['labelValue']='Start Date for Report';
$dictionary['Call']['fields']['date_start_report_c']['calculated']='true';
$dictionary['Call']['fields']['date_start_report_c']['formula']='$date_start';
$dictionary['Call']['fields']['date_start_report_c']['enforced']='true';
$dictionary['Call']['fields']['date_start_report_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_save_for_later_c.php

 // created: 2024-02-06 10:18:01
$dictionary['Call']['fields']['save_for_later_c']['labelValue']='Save for later';
$dictionary['Call']['fields']['save_for_later_c']['enforced']='';
$dictionary['Call']['fields']['save_for_later_c']['dependency']='';
$dictionary['Call']['fields']['save_for_later_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_brand_c.php

 // created: 2024-02-06 10:17:56
$dictionary['Call']['fields']['brand_c']['labelValue']='Brand';
$dictionary['Call']['fields']['brand_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Call']['fields']['brand_c']['enforced']='false';
$dictionary['Call']['fields']['brand_c']['dependency']='';
$dictionary['Call']['fields']['brand_c']['required_formula']='';
$dictionary['Call']['fields']['brand_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_outcome_c.php

 // created: 2024-02-06 10:17:59
$dictionary['Call']['fields']['outcome_c']['labelValue']='Outcome';
$dictionary['Call']['fields']['outcome_c']['dependency']='';
$dictionary['Call']['fields']['outcome_c']['required_formula']='';
$dictionary['Call']['fields']['outcome_c']['readonly_formula']='';
$dictionary['Call']['fields']['outcome_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_description.php

 // created: 2023-11-14 13:45:32
$dictionary['Call']['fields']['description']['audited']=false;
$dictionary['Call']['fields']['description']['massupdate']=false;
$dictionary['Call']['fields']['description']['hidemassupdate']=false;
$dictionary['Call']['fields']['description']['comments']='Full text of the note';
$dictionary['Call']['fields']['description']['duplicate_merge']='enabled';
$dictionary['Call']['fields']['description']['duplicate_merge_dom_value']='1';
$dictionary['Call']['fields']['description']['merge_filter']='disabled';
$dictionary['Call']['fields']['description']['calculated']=false;
$dictionary['Call']['fields']['description']['rows']='6';
$dictionary['Call']['fields']['description']['cols']='80';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/life_contacts_activities_1_calls_Calls.php

// created: 2023-12-07 17:10:15
$dictionary["Call"]["fields"]["life_contacts_activities_1_calls"] = array (
  'name' => 'life_contacts_activities_1_calls',
  'type' => 'link',
  'relationship' => 'life_contacts_activities_1_calls',
  'source' => 'non-db',
  'module' => 'Life_Contacts',
  'bean_name' => 'Life_Contacts',
  'vname' => 'LBL_LIFE_CONTACTS_ACTIVITIES_1_CALLS_FROM_LIFE_CONTACTS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_outome_comment_c.php

 // created: 2024-02-06 10:18:00
$dictionary['Call']['fields']['outome_comment_c']['labelValue']='Outome Comment';
$dictionary['Call']['fields']['outome_comment_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Call']['fields']['outome_comment_c']['enforced']='';
$dictionary['Call']['fields']['outome_comment_c']['dependency']='';
$dictionary['Call']['fields']['outome_comment_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/ll_life_lead_activities_1_calls_Calls.php

// created: 2023-11-14 11:13:46
$dictionary["Call"]["fields"]["ll_life_lead_activities_1_calls"] = array (
  'name' => 'll_life_lead_activities_1_calls',
  'type' => 'link',
  'relationship' => 'll_life_lead_activities_1_calls',
  'source' => 'non-db',
  'module' => 'LL_Life_Lead',
  'bean_name' => 'LL_Life_Lead',
  'vname' => 'LBL_LL_LIFE_LEAD_ACTIVITIES_1_CALLS_FROM_LL_LIFE_LEAD_TITLE',
);

// $dictionary["Call"]["fields"]['opportunity_id'] = array(
//     'required' => false,
//     'name' => 'opportunity_id',
//     'vname' => 'LBL_OPPORTUNITY_NAME',
//     'type' => 'id',
//     'massupdate' => false,
//     'no_default' => false,
//     'help' => '',
//     'importable' => 'true',
//     'duplicate_merge' => 'enabled',
//     'duplicate_merge_dom_value' => 1,
//     'audited' => false,
//     'reportable' => false,
//     'unified_search' => false,
//     'merge_filter' => 'disabled',
//     'pii' => false,
//     'calculated' => false,
//     'len' => 36,
//     'size' => '20',
// );

// $dictionary["Call"]["fields"]['opportunity_name'] = array(
//     'required' => false,
//     'source' => 'non-db',
//     'name' => 'opportunity_name',
//     'vname' => 'LBL_OPPORTUNITY_NAME',
//     'type' => 'relate',
//     'massupdate' => false,
//     'no_default' => false,
//     'help' => '',
//     'importable' => 'true',
//     'duplicate_merge' => 'enabled',
//     'duplicate_merge_dom_value' => '1',
//     'audited' => false,
//     'reportable' => true,
//     'unified_search' => false,
//     'merge_filter' => 'disabled',
//     'pii' => false,
//     'calculated' => false,
//     'len' => 255,
//     'size' => '20',
//     'id_name' => 'opportunity_id',
//     'ext2' => 'Opportunities',
//     'module' => 'Opportunities',
//     'rname' => 'name',
//     'studio' => 'visible',
// );
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_agent_lead_score_c.php

 // created: 2024-02-06 10:17:56
$dictionary['Call']['fields']['agent_lead_score_c']['labelValue']='Agent Lead Score';
$dictionary['Call']['fields']['agent_lead_score_c']['enforced']='';
$dictionary['Call']['fields']['agent_lead_score_c']['dependency']='';
$dictionary['Call']['fields']['agent_lead_score_c']['required_formula']='';
$dictionary['Call']['fields']['agent_lead_score_c']['readonly_formula']='';
$dictionary['Call']['fields']['agent_lead_score_c']['visibility_grid']='';
$dictionary['Call']['fields']['agent_lead_score_c']['colors']=array (
  0 => '#ffffff',
  'Cold' => '#002aff',
  'Cool' => '#4df3ff',
  'Neutral' => '#57fb41',
  'Warm' => '#fe6767',
  'Hot' => '#bc0606',
);
$dictionary['Call']['fields']['agent_lead_score_c']['text_color']='#000000';

?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_status.php

 // created: 2024-03-07 18:41:00
$dictionary['Call']['fields']['status']['audited']=false;
$dictionary['Call']['fields']['status']['massupdate']=true;
$dictionary['Call']['fields']['status']['comments']='The status of the call (Held, Not Held, etc.)';
$dictionary['Call']['fields']['status']['duplicate_merge']='enabled';
$dictionary['Call']['fields']['status']['duplicate_merge_dom_value']='1';
$dictionary['Call']['fields']['status']['merge_filter']='disabled';
$dictionary['Call']['fields']['status']['calculated']=false;
$dictionary['Call']['fields']['status']['dependency']=false;
$dictionary['Call']['fields']['status']['default']='Planned';
$dictionary['Call']['fields']['status']['hidemassupdate']=false;
$dictionary['Call']['fields']['status']['full_text_search']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_life_mobile_c.php

 // created: 2024-06-11 21:04:13
$dictionary['Call']['fields']['life_mobile_c']['duplicate_merge_dom_value']=0;
$dictionary['Call']['fields']['life_mobile_c']['labelValue']='Mobile phone';
$dictionary['Call']['fields']['life_mobile_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Call']['fields']['life_mobile_c']['calculated']='1';
$dictionary['Call']['fields']['life_mobile_c']['formula']='related($ll_life_lead_activities_1_calls,"phone_mobile")';
$dictionary['Call']['fields']['life_mobile_c']['enforced']='1';
$dictionary['Call']['fields']['life_mobile_c']['dependency']='';
$dictionary['Call']['fields']['life_mobile_c']['required_formula']='';
$dictionary['Call']['fields']['life_mobile_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Call']['full_text_search']=false;

?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_not_proceeding_reason_c.php

 // created: 2024-07-03 20:31:32
$dictionary['Call']['fields']['not_proceeding_reason_c']['labelValue']='Not Proceeding Reason';
$dictionary['Call']['fields']['not_proceeding_reason_c']['enforced']='';
$dictionary['Call']['fields']['not_proceeding_reason_c']['dependency']='';
$dictionary['Call']['fields']['not_proceeding_reason_c']['required_formula']='';
$dictionary['Call']['fields']['not_proceeding_reason_c']['readonly_formula']='';
$dictionary['Call']['fields']['not_proceeding_reason_c']['visibility_grid']=array (
  'trigger' => 'outcome_c',
  'values' => 
  array (
    'Attempted' => 
    array (
      0 => '',
    ),
    'Contact Call Back' => 
    array (
      0 => '',
    ),
    'Not Proceeding' => 
    array (
      0 => '',
      1 => 'No Response',
      2 => 'No Contact',
      3 => 'Wrong Number',
      4 => 'Took Cover Elsewhere',
      5 => 'Price',
      6 => 'Price Loading',
      7 => 'Underwriting Outcome',
      8 => 'Referred to advice',
      9 => 'Duplicate Record',
      10 => 'Dummy Lead',
    ),
    'Contact Estimate' => 
    array (
      0 => '',
    ),
    'Contact Quote' => 
    array (
      0 => '',
      1 => 'Wrong Number',
    ),
    'Contact Not Proceeding' => 
    array (
      0 => '',
      1 => 'No Response',
      2 => 'No Contact',
      3 => 'Wrong Number',
      4 => 'Took Cover Elsewhere',
      5 => 'Price',
      6 => 'Price Loading',
      7 => 'Underwriting Outcome',
      8 => 'Referred to advice',
      9 => 'Duplicate Record',
      10 => 'Dummy Lead',
    ),
    'Contact Application' => 
    array (
      0 => '',
    ),
    'Contact TI Booked' => 
    array (
      0 => '',
    ),
    'Follow Up' => 
    array (
      0 => '',
    ),
    'Completed' => 
    array (
      0 => '',
    ),
    'Move To Application' => 
    array (
      0 => '',
    ),
    'Still In Underwriter' => 
    array (
      0 => '',
    ),
    'Suspense' => 
    array (
      0 => '',
    ),
    'Underwriting Completed' => 
    array (
      0 => '',
    ),
    'Attempt No Contact' => 
    array (
      0 => '',
    ),
    'Contact Member' => 
    array (
      0 => '',
    ),
    'Contact Insurer' => 
    array (
      0 => '',
    ),
    'Move To Underwriter' => 
    array (
      0 => '',
    ),
    'Sale' => 
    array (
      0 => '',
    ),
    'Continue Follow Up' => 
    array (
      0 => '',
    ),
    'Insurer Declined' => 
    array (
      0 => '',
    ),
    'Insurer Not Proceeding' => 
    array (
      0 => '',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_call_recording_provided_c.php

 // created: 2024-10-10 22:10:08
$dictionary['Call']['fields']['call_recording_provided_c']['labelValue']='Call Recording Provided';
$dictionary['Call']['fields']['call_recording_provided_c']['enforced']='';
$dictionary['Call']['fields']['call_recording_provided_c']['dependency']='ifElse(and(equal($status,"Held"),equal($direction,"Outbound")),true,false)';
$dictionary['Call']['fields']['call_recording_provided_c']['required_formula']='';
$dictionary['Call']['fields']['call_recording_provided_c']['readonly_formula']='';
$dictionary['Call']['fields']['call_recording_provided_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/calls_errors_fields.php


$dictionary["Call"]["fields"]["call_error"] = array(
    'required' => false,
    'name' => 'call_error',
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

$dictionary["Call"]["fields"]["call_error_description"] = array(
    'required' => false,
    'name' => 'call_error_description',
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
    'dependency' => 'equal($call_error, true)',
    'required' => true,
    'required_formula' => 'equal($call_error,true)',
);

$dictionary['Call']['fields']['error_module_name'] = array(
    'name' => 'error_module_name',
    'vname' => 'LBL_ERROR_MODULE_NAME',
    'type' => 'varchar',
    'len' => '255',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Field to identify the module type in reports'
);

$dictionary['Call']['fields']['error_date'] = array(
    'name' => 'error_date',
    'vname' => 'LBL_ERROR_DATE',
    'type' => 'datetime',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Date when an error was recorded'
);




?>
<?php
// Merged from custom/Extension/modules/Calls/Ext/Vardefs/sugarfield_sales_process_c.php

 // created: 2025-02-21 10:58:01
$dictionary['Call']['fields']['sales_process_c']['labelValue']='Sales process';
$dictionary['Call']['fields']['sales_process_c']['enforced']='';
$dictionary['Call']['fields']['sales_process_c']['dependency']='';
$dictionary['Call']['fields']['sales_process_c']['readonly_formula']='';
$dictionary['Call']['fields']['sales_process_c']['visibility_grid']=array (
);

 
?>
