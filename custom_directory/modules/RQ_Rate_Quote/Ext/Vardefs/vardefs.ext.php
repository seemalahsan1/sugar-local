<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_oldest_age_c.php

 // created: 2018-05-31 13:06:01
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_c']['labelValue']='Oldest Age';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_top_cover_hospital_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['top_cover_hospital_c']['labelValue']='Top Cover Hospital';
$dictionary['RQ_Rate_Quote']['fields']['top_cover_hospital_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['top_cover_hospital_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['top_cover_hospital_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/leads_rq_rate_quote_1_RQ_Rate_Quote_required.php


$dictionary["RQ_Rate_Quote"]["fields"]["leads_rq_rate_quote_1_name"]["required"]=true;
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_state_c.php

 // created: 2018-06-06 21:54:33
$dictionary['RQ_Rate_Quote']['fields']['state_c']['labelValue']='Quote state';
$dictionary['RQ_Rate_Quote']['fields']['state_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['state_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_total_rate_c.php

 // created: 2018-05-24 16:41:21
$dictionary['RQ_Rate_Quote']['fields']['total_rate_c']['labelValue']='Total premium';
$dictionary['RQ_Rate_Quote']['fields']['total_rate_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['total_rate_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['total_rate_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_membership_type_c.php

 // created: 2018-05-24 16:37:24
$dictionary['RQ_Rate_Quote']['fields']['membership_type_c']['labelValue']='Membership Class';
$dictionary['RQ_Rate_Quote']['fields']['membership_type_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['membership_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/leads_rq_rate_quote_1_RQ_Rate_Quote.php

// created: 2018-04-17 10:12:03
$dictionary["RQ_Rate_Quote"]["fields"]["leads_rq_rate_quote_1"] = array (
  'name' => 'leads_rq_rate_quote_1',
  'type' => 'link',
  'relationship' => 'leads_rq_rate_quote_1',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'side' => 'right',
  'vname' => 'LBL_LEADS_RQ_RATE_QUOTE_1_FROM_RQ_RATE_QUOTE_TITLE',
  'id_name' => 'leads_rq_rate_quote_1leads_ida',
  'link-type' => 'one',
);
$dictionary["RQ_Rate_Quote"]["fields"]["leads_rq_rate_quote_1_name"] = array (
  'name' => 'leads_rq_rate_quote_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_RQ_RATE_QUOTE_1_FROM_LEADS_TITLE',
  'save' => true,
  'id_name' => 'leads_rq_rate_quote_1leads_ida',
  'link' => 'leads_rq_rate_quote_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["RQ_Rate_Quote"]["fields"]["leads_rq_rate_quote_1leads_ida"] = array (
  'name' => 'leads_rq_rate_quote_1leads_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_RQ_RATE_QUOTE_1_FROM_RQ_RATE_QUOTE_TITLE_ID',
  'id_name' => 'leads_rq_rate_quote_1leads_ida',
  'link' => 'leads_rq_rate_quote_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_hospital_set_rate_c.php

 // created: 2018-05-24 16:40:49
$dictionary['RQ_Rate_Quote']['fields']['hospital_set_rate_c']['labelValue']='Hospital premium';
$dictionary['RQ_Rate_Quote']['fields']['hospital_set_rate_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['hospital_set_rate_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['hospital_set_rate_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_status_c.php

 // created: 2018-07-23 11:53:06
$dictionary['RQ_Rate_Quote']['fields']['status_c']['labelValue']='Status';
$dictionary['RQ_Rate_Quote']['fields']['status_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['status_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/rq_rate_quote_activities_1_meetings_RQ_Rate_Quote.php

// created: 2018-04-17 10:39:40
$dictionary["RQ_Rate_Quote"]["fields"]["rq_rate_quote_activities_1_meetings"] = array (
  'name' => 'rq_rate_quote_activities_1_meetings',
  'type' => 'link',
  'relationship' => 'rq_rate_quote_activities_1_meetings',
  'source' => 'non-db',
  'module' => 'Meetings',
  'bean_name' => 'Meeting',
  'vname' => 'LBL_RQ_RATE_QUOTE_ACTIVITIES_1_MEETINGS_FROM_MEETINGS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_hospital_setcode_c.php

 // created: 2018-05-24 16:39:54
$dictionary['RQ_Rate_Quote']['fields']['hospital_setcode_c']['labelValue']='Hospital Cover';
$dictionary['RQ_Rate_Quote']['fields']['hospital_setcode_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['hospital_setcode_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_payment_frequency_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['payment_frequency_c']['labelValue']='Payment Frequency';
$dictionary['RQ_Rate_Quote']['fields']['payment_frequency_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['payment_frequency_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/rq_rate_quote_activities_1_notes_RQ_Rate_Quote.php

// created: 2018-04-17 10:39:42
$dictionary["RQ_Rate_Quote"]["fields"]["rq_rate_quote_activities_1_notes"] = array (
  'name' => 'rq_rate_quote_activities_1_notes',
  'type' => 'link',
  'relationship' => 'rq_rate_quote_activities_1_notes',
  'source' => 'non-db',
  'module' => 'Notes',
  'bean_name' => 'Note',
  'vname' => 'LBL_RQ_RATE_QUOTE_ACTIVITIES_1_NOTES_FROM_NOTES_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_discount_factor_c.php

 // created: 2018-05-14 11:02:13
$dictionary['RQ_Rate_Quote']['fields']['discount_factor_c']['labelValue']='Discount Factor';
$dictionary['RQ_Rate_Quote']['fields']['discount_factor_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['discount_factor_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_ancillary_set_rate_c.php

 // created: 2018-05-24 16:41:05
$dictionary['RQ_Rate_Quote']['fields']['ancillary_set_rate_c']['labelValue']='Extras premium';
$dictionary['RQ_Rate_Quote']['fields']['ancillary_set_rate_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['ancillary_set_rate_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['ancillary_set_rate_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_currency_id.php

 // created: 2018-05-14 11:02:13

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_product_rate_code_desc_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_desc_c']['labelValue']='Product Rate Code Description';
$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_desc_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_desc_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_desc_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_first_name_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['labelValue']='First Name';
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['calculated']='true';
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['formula']='related($leads_rq_rate_quote_1,"first_name")';
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['enforced']='true';
$dictionary['RQ_Rate_Quote']['fields']['first_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_ancillary_setcode_c.php

 // created: 2018-05-24 16:40:21
$dictionary['RQ_Rate_Quote']['fields']['ancillary_setcode_c']['labelValue']='Extras Cover';
$dictionary['RQ_Rate_Quote']['fields']['ancillary_setcode_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['ancillary_setcode_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_total_monthly_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['total_monthly_c']['labelValue']='Total Monthly';
$dictionary['RQ_Rate_Quote']['fields']['total_monthly_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['total_monthly_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['total_monthly_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_billing_address_state.php

 // created: 2018-04-27 14:37:45
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['audited']=false;
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['massupdate']=false;
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['comments']='The state used for billing address';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['importable']='false';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['duplicate_merge']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['merge_filter']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['unified_search']=false;
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['formula']='related($leads_rq_rate_quote_1,"primary_address_state")';
$dictionary['RQ_Rate_Quote']['fields']['billing_address_state']['enforced']=true;

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_rebate_level_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['rebate_level_c']['labelValue']='Rebate Level';
$dictionary['RQ_Rate_Quote']['fields']['rebate_level_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['rebate_level_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_level_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_product_rate_code_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_c']['labelValue']='Product Rate Code';
$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_last_name_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['last_name_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['last_name_c']['labelValue']='Last Name';
$dictionary['RQ_Rate_Quote']['fields']['last_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['last_name_c']['calculated']='true';
$dictionary['RQ_Rate_Quote']['fields']['last_name_c']['formula']='related($leads_rq_rate_quote_1,"last_name")';
$dictionary['RQ_Rate_Quote']['fields']['last_name_c']['enforced']='true';
$dictionary['RQ_Rate_Quote']['fields']['last_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/rq_rate_quote_activities_1_calls_RQ_Rate_Quote.php

// created: 2018-04-17 10:39:38
$dictionary["RQ_Rate_Quote"]["fields"]["rq_rate_quote_activities_1_calls"] = array (
  'name' => 'rq_rate_quote_activities_1_calls',
  'type' => 'link',
  'relationship' => 'rq_rate_quote_activities_1_calls',
  'source' => 'non-db',
  'module' => 'Calls',
  'bean_name' => 'Call',
  'vname' => 'LBL_RQ_RATE_QUOTE_ACTIVITIES_1_CALLS_FROM_CALLS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_base_rate.php

 // created: 2018-05-14 11:02:13

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_salutation_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['labelValue']='Title:';
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['formula']='related($leads_rq_rate_quote_1,"salutation")';
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['enforced']='1';
$dictionary['RQ_Rate_Quote']['fields']['salutation_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/grp_group_rq_rate_quote_1_RQ_Rate_Quote.php

// created: 2018-04-18 13:10:33
$dictionary["RQ_Rate_Quote"]["fields"]["grp_group_rq_rate_quote_1"] = array (
  'name' => 'grp_group_rq_rate_quote_1',
  'type' => 'link',
  'relationship' => 'grp_group_rq_rate_quote_1',
  'source' => 'non-db',
  'module' => 'GRP_Group',
  'bean_name' => 'GRP_Group',
  'side' => 'right',
  'vname' => 'LBL_GRP_GROUP_RQ_RATE_QUOTE_1_FROM_RQ_RATE_QUOTE_TITLE',
  'id_name' => 'grp_group_rq_rate_quote_1grp_group_ida',
  'link-type' => 'one',
);
$dictionary["RQ_Rate_Quote"]["fields"]["grp_group_rq_rate_quote_1_name"] = array (
  'name' => 'grp_group_rq_rate_quote_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_GRP_GROUP_RQ_RATE_QUOTE_1_FROM_GRP_GROUP_TITLE',
  'save' => true,
  'id_name' => 'grp_group_rq_rate_quote_1grp_group_ida',
  'link' => 'grp_group_rq_rate_quote_1',
  'table' => 'grp_group',
  'module' => 'GRP_Group',
  'rname' => 'name',
);
$dictionary["RQ_Rate_Quote"]["fields"]["grp_group_rq_rate_quote_1grp_group_ida"] = array (
  'name' => 'grp_group_rq_rate_quote_1grp_group_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_GRP_GROUP_RQ_RATE_QUOTE_1_FROM_RQ_RATE_QUOTE_TITLE_ID',
  'id_name' => 'grp_group_rq_rate_quote_1grp_group_ida',
  'link' => 'grp_group_rq_rate_quote_1',
  'table' => 'grp_group',
  'module' => 'GRP_Group',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_total_annually_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['total_annually_c']['labelValue']='Total Annually';
$dictionary['RQ_Rate_Quote']['fields']['total_annually_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['total_annually_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['total_annually_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_total_extra_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['total_extra_c']['labelValue']='Total Extra';
$dictionary['RQ_Rate_Quote']['fields']['total_extra_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['total_extra_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['total_extra_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/rq_rate_quote_activities_1_emails_RQ_Rate_Quote.php

// created: 2018-04-17 10:39:46
$dictionary["RQ_Rate_Quote"]["fields"]["rq_rate_quote_activities_1_emails"] = array (
  'name' => 'rq_rate_quote_activities_1_emails',
  'type' => 'link',
  'relationship' => 'rq_rate_quote_activities_1_emails',
  'source' => 'non-db',
  'module' => 'Emails',
  'bean_name' => 'Email',
  'vname' => 'LBL_RQ_RATE_QUOTE_ACTIVITIES_1_EMAILS_FROM_EMAILS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_phone_office.php

 // created: 2018-04-18 11:27:38
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['len']='100';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['massupdate']=false;
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['comments']='The office phone number';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['importable']='false';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['duplicate_merge']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['merge_filter']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['unified_search']=false;
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['full_text_search']=array (
  'enabled' => true,
  'boost' => '0.91',
  'searchable' => true,
);
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['calculated']='true';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['formula']='related($leads_rq_rate_quote_1,"phone_work")';
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['enforced']=true;

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_total_with_lhc_c.php

 // created: 2018-05-25 10:54:03
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['labelValue']='Total with LHC';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['formula']='add($total_rate_c,$est_lhc_amount_c)';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['enforced']='1';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['total_with_lhc_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_essential_extras_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['essential_extras_c']['labelValue']='Essential Extras';
$dictionary['RQ_Rate_Quote']['fields']['essential_extras_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['essential_extras_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['essential_extras_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/rq_rate_quote_activities_1_tasks_RQ_Rate_Quote.php

// created: 2018-04-17 10:39:44
$dictionary["RQ_Rate_Quote"]["fields"]["rq_rate_quote_activities_1_tasks"] = array (
  'name' => 'rq_rate_quote_activities_1_tasks',
  'type' => 'link',
  'relationship' => 'rq_rate_quote_activities_1_tasks',
  'source' => 'non-db',
  'module' => 'Tasks',
  'bean_name' => 'Task',
  'vname' => 'LBL_RQ_RATE_QUOTE_ACTIVITIES_1_TASKS_FROM_TASKS_TITLE',
);

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_mobile_phone_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['mobile_phone_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['mobile_phone_c']['labelValue']='Mobile Phone';
$dictionary['RQ_Rate_Quote']['fields']['mobile_phone_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['mobile_phone_c']['calculated']='true';
$dictionary['RQ_Rate_Quote']['fields']['mobile_phone_c']['formula']='related($leads_rq_rate_quote_1,"phone_mobile")';
$dictionary['RQ_Rate_Quote']['fields']['mobile_phone_c']['enforced']='true';
$dictionary['RQ_Rate_Quote']['fields']['mobile_phone_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_first_2_admissions_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['first_2_admissions_c']['labelValue']='First 2 Admissions';
$dictionary['RQ_Rate_Quote']['fields']['first_2_admissions_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['first_2_admissions_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['first_2_admissions_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_position_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['position_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['position_c']['labelValue']='Position';
$dictionary['RQ_Rate_Quote']['fields']['position_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['position_c']['calculated']='true';
$dictionary['RQ_Rate_Quote']['fields']['position_c']['formula']='related($leads_rq_rate_quote_1,"title")';
$dictionary['RQ_Rate_Quote']['fields']['position_c']['enforced']='true';
$dictionary['RQ_Rate_Quote']['fields']['position_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_limits_c.php

 // created: 2018-05-14 11:02:14
$dictionary['RQ_Rate_Quote']['fields']['limits_c']['labelValue']='Limits';
$dictionary['RQ_Rate_Quote']['fields']['limits_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['limits_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_name.php

 // created: 2018-08-22 11:32:01
$dictionary['RQ_Rate_Quote']['fields']['name']['len']='150';
$dictionary['RQ_Rate_Quote']['fields']['name']['massupdate']=false;
$dictionary['RQ_Rate_Quote']['fields']['name']['comments']='Name of the Company';
$dictionary['RQ_Rate_Quote']['fields']['name']['importable']='false';
$dictionary['RQ_Rate_Quote']['fields']['name']['duplicate_merge']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['name']['merge_filter']='disabled';
$dictionary['RQ_Rate_Quote']['fields']['name']['unified_search']=false;
$dictionary['RQ_Rate_Quote']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.75',
  'searchable' => true,
);
$dictionary['RQ_Rate_Quote']['fields']['name']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['name']['formula']='concat(related($leads_rq_rate_quote_1,"first_name")," ",related($leads_rq_rate_quote_1,"last_name")," - ",toString(timestamp(now())))';
$dictionary['RQ_Rate_Quote']['fields']['name']['enforced']=true;

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_policy_start_date_c.php

 // created: 2019-03-07 18:54:09
$dictionary['RQ_Rate_Quote']['fields']['policy_start_date_c']['labelValue']='Policy Start Date';
$dictionary['RQ_Rate_Quote']['fields']['policy_start_date_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['policy_start_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_effective_date_c.php

 // created: 2019-03-07 18:54:24
$dictionary['RQ_Rate_Quote']['fields']['effective_date_c']['labelValue']='Effective Date';
$dictionary['RQ_Rate_Quote']['fields']['effective_date_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_pqd_productratequotedetail_id_c.php

 // created: 2019-03-07 18:54:51

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_product_rate_quote_detail_id_c.php

 // created: 2019-03-07 18:54:51
$dictionary['RQ_Rate_Quote']['fields']['product_rate_quote_detail_id_c']['labelValue']='Product Rate Quote Detail';
$dictionary['RQ_Rate_Quote']['fields']['product_rate_quote_detail_id_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_quote_information_id_c.php

 // created: 2019-03-07 18:55:19
$dictionary['RQ_Rate_Quote']['fields']['quote_information_id_c']['labelValue']='Quote Information';
$dictionary['RQ_Rate_Quote']['fields']['quote_information_id_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_qi_quote_information_id_c.php

 // created: 2019-03-07 18:55:19

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_product_rate_id_c.php

 // created: 2019-03-07 18:55:44
$dictionary['RQ_Rate_Quote']['fields']['product_rate_id_c']['labelValue']='Product Rate';
$dictionary['RQ_Rate_Quote']['fields']['product_rate_id_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_pr_product_rates_id_c.php

 // created: 2019-03-07 18:55:44

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_is_discount_included_c.php

 // created: 2019-03-07 18:56:02
$dictionary['RQ_Rate_Quote']['fields']['is_discount_included_c']['labelValue']='is Discount Included';
$dictionary['RQ_Rate_Quote']['fields']['is_discount_included_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['is_discount_included_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_used_in_multi_quote_template_c.php

 // created: 2019-03-07 18:56:24
$dictionary['RQ_Rate_Quote']['fields']['used_in_multi_quote_template_c']['labelValue']='used in Multi Quote Template';
$dictionary['RQ_Rate_Quote']['fields']['used_in_multi_quote_template_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['used_in_multi_quote_template_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_total_gross_amount_c.php

 // created: 2019-03-07 18:56:46
$dictionary['RQ_Rate_Quote']['fields']['total_gross_amount_c']['labelValue']='Total Gross Amount';
$dictionary['RQ_Rate_Quote']['fields']['total_gross_amount_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['total_gross_amount_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_total_rebate_amount_c.php

 // created: 2019-03-07 18:57:05
$dictionary['RQ_Rate_Quote']['fields']['total_rebate_amount_c']['labelValue']='Total Rebate Amount';
$dictionary['RQ_Rate_Quote']['fields']['total_rebate_amount_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['total_rebate_amount_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_total_subsidy_amount_c.php

 // created: 2019-03-07 18:57:20
$dictionary['RQ_Rate_Quote']['fields']['total_subsidy_amount_c']['labelValue']='Total Subsidy Amount';
$dictionary['RQ_Rate_Quote']['fields']['total_subsidy_amount_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['total_subsidy_amount_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_youngest_birthdate_c.php

 // created: 2019-03-07 18:57:41
$dictionary['RQ_Rate_Quote']['fields']['youngest_birthdate_c']['labelValue']='Youngest Birthdate';
$dictionary['RQ_Rate_Quote']['fields']['youngest_birthdate_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['youngest_birthdate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_oldest_birthdate_c.php

 // created: 2019-03-07 18:57:54
$dictionary['RQ_Rate_Quote']['fields']['oldest_birthdate_c']['labelValue']='Oldest Birthdate';
$dictionary['RQ_Rate_Quote']['fields']['oldest_birthdate_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['oldest_birthdate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_oldest_age_range_c.php

 // created: 2019-03-07 19:04:13
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['labelValue']='Oldest Age Range';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['calculated']='true';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['formula']='ifElse(
isWithinRange($oldest_age_c,0,64),
1,
ifElse(
isWithinRange($oldest_age_c,65,69),
2,
3
)
)';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['enforced']='true';
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_range_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_retained_age_based_discount_c.php

 // created: 2019-04-17 13:42:59
$dictionary['RQ_Rate_Quote']['fields']['retained_age_based_discount_c']['labelValue']='Age Based Discount %';
$dictionary['RQ_Rate_Quote']['fields']['retained_age_based_discount_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['retained_age_based_discount_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_hos_abd_amount_c.php

 // created: 2019-04-17 13:43:58
$dictionary['RQ_Rate_Quote']['fields']['hos_abd_amount_c']['labelValue']='Hos ABDAmount';
$dictionary['RQ_Rate_Quote']['fields']['hos_abd_amount_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['hos_abd_amount_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_anc_abd_amount_c.php

 // created: 2019-04-17 13:44:31
$dictionary['RQ_Rate_Quote']['fields']['anc_abd_amount_c']['labelValue']='Anc ABDAmount';
$dictionary['RQ_Rate_Quote']['fields']['anc_abd_amount_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['anc_abd_amount_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_abd_amount_c.php

 // created: 2019-04-17 13:44:49
$dictionary['RQ_Rate_Quote']['fields']['abd_amount_c']['labelValue']='ABD Amount';
$dictionary['RQ_Rate_Quote']['fields']['abd_amount_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['abd_amount_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['abd_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_est_lhc_amount_c.php

 // created: 2019-04-17 13:45:03
$dictionary['RQ_Rate_Quote']['fields']['est_lhc_amount_c']['labelValue']='LHC Amount';
$dictionary['RQ_Rate_Quote']['fields']['est_lhc_amount_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['est_lhc_amount_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['est_lhc_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_lhc_percentage_c.php

 // created: 2019-04-17 13:45:20
$dictionary['RQ_Rate_Quote']['fields']['lhc_percentage_c']['labelValue']='Quote LHC%';
$dictionary['RQ_Rate_Quote']['fields']['lhc_percentage_c']['enforced']='false';
$dictionary['RQ_Rate_Quote']['fields']['lhc_percentage_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/product_rate_code_readonly.php


$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['product_rate_code_desc_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['is_discount_included_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['state_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['membership_type_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['oldest_age_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['payment_frequency_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['hospital_setcode_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['ancillary_setcode_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['hospital_set_rate_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['ancillary_set_rate_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['total_rate_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['est_lhc_amount_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['effective_date_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['policy_start_date_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['lhc_percentage_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['product_rate_id_c']['readonly']=true;


$dictionary['RQ_Rate_Quote']['fields']['quote_information_id_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['product_rate_quote_detail_id_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['total_annually_c']['readonly']=true;

$dictionary['RQ_Rate_Quote']['fields']['retained_age_based_discount_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['hos_abd_amount_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['anc_abd_amount_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['abd_amount_c']['readonly']=true;



?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_brand_select_c.php

 // created: 2020-03-07 10:31:24
$dictionary['RQ_Rate_Quote']['fields']['brand_select_c']['labelValue']='Brand';
$dictionary['RQ_Rate_Quote']['fields']['brand_select_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['brand_select_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/make_personal_disable.php




?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/make_personal_enable.php


$dictionary['RQ_Rate_Quote']['fields']['name']['audited']=true;
$dictionary['RQ_Rate_Quote']['fields']['name']['pii']=true;
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['audited']=true;
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['pii']=true;
$dictionary['RQ_Rate_Quote']['fields']['mobile_phone_c']['audited']=true;
$dictionary['RQ_Rate_Quote']['fields']['mobile_phone_c']['pii']=true;

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/make_search_disable.php


$dictionary['RQ_Rate_Quote']['fields']['name']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['RQ_Rate_Quote']['fields']['description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);$dictionary['RQ_Rate_Quote']['fields']['phone_fax']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);$dictionary['RQ_Rate_Quote']['fields']['billing_address_street']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['RQ_Rate_Quote']['fields']['phone_office']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);$dictionary['RQ_Rate_Quote']['fields']['phone_alternate']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);$dictionary['RQ_Rate_Quote']['fields']['shipping_address_street']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['RQ_Rate_Quote']['fields']['email']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);


?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/more_readonly_fields.php

//crmupdate
//crmupdate

$dictionary['RQ_Rate_Quote']['fields']['brand_select_c']['readonly']=true;
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['readonly']=true;




?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/dataprivacy_rq_rate_quote_1_RQ_Rate_Quote.php

// created: 2020-03-07 11:17:36
$dictionary["RQ_Rate_Quote"]["fields"]["dataprivacy_rq_rate_quote_1"] = array (
  'name' => 'dataprivacy_rq_rate_quote_1',
  'type' => 'link',
  'relationship' => 'dataprivacy_rq_rate_quote_1',
  'source' => 'non-db',
  'module' => 'DataPrivacy',
  'bean_name' => 'DataPrivacy',
  'vname' => 'LBL_DATAPRIVACY_RQ_RATE_QUOTE_1_FROM_DATAPRIVACY_TITLE',
  'id_name' => 'dataprivacy_rq_rate_quote_1dataprivacy_ida',
);

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_badge_brand_c.php

 // created: 2021-09-28 15:08:40
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['labelValue']='Badge';
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['required_formula']='';
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['readonly']='1';
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['readonly_formula']='';
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['visibility_grid']='';
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['icon_height']='50';
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['icon_width']='50';
$dictionary['RQ_Rate_Quote']['fields']['badge_brand_c']['icons']=array (
  0 => 'undefined',
  'Main' => 'DHF_Logo_small.png.png',
  'YDR2' => 'ydr2_logo_image.png.png',
  'LEC' => 'LEC.png.png',
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['RQ_Rate_Quote']['full_text_search']=false;

?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/total_annaul_premium.php


$dictionary['RQ_Rate_Quote']['fields']['total_annual_premium'] = array (
  'labelValue' => 'Total Annual Premium',
  'enforced' => '',
  'dependency' => '',
  'related_fields' => 
  array (
    0 => 'currency_id',
    1 => 'base_rate',
  ),
  'readonly' => true,
  'required' => false,
  'name' => 'total_annual_premium',
  'vname' => 'LBL_TOTAL_ANNAUL_PREMIUM',
  'type' => 'currency',
  'massupdate' => false,
  'hidemassupdate' => false,
  'no_default' => false,
  'comments' => '',
  'help' => '',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => 1,
  'audited' => false,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'default' => '0',
  'calculated' => false,
  'len' => 26,
  'size' => '20',
  'enable_range_search' => false,
  'convertToBase' => true,
  'showTransactionalAmount' => true,
  'precision' => 6,
);
$dictionary['RQ_Rate_Quote']['fields']['total_annual_premium_discounted'] = array (
  'labelValue' => 'Total Annual Premium With 2.5% Discount',
  'enforced' => '',
  'dependency' => '',
  'related_fields' => 
  array (
    0 => 'currency_id',
    1 => 'base_rate',
  ),
  'readonly' => true,
  'required' => false,
  'name' => 'total_annual_premium_discounted',
  'vname' => 'LBL_TOTAL_ANNAUL_PREMIUM_DISCOUNTED',
  'type' => 'currency',
  'massupdate' => false,
  'hidemassupdate' => false,
  'no_default' => false,
  'comments' => '',
  'help' => '',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => 1,
  'audited' => false,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'default' => '0',
  'calculated' => false,
  'len' => 26,
  'size' => '20',
  'enable_range_search' => false,
  'convertToBase' => true,
  'showTransactionalAmount' => true,
  'precision' => 6,
);
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_rebate_percentage_c.php

 // created: 2025-03-31 21:44:13
$dictionary['RQ_Rate_Quote']['fields']['rebate_percentage_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['rebate_percentage_c']['labelValue']='Rebate Percentage';
$dictionary['RQ_Rate_Quote']['fields']['rebate_percentage_c']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['rebate_percentage_c']['formula']='ifElse(
equal($rebate_tier_c,"3"),
0,
ifElse
(
and(equal($rebate_tier_c,"4"),equal($oldest_age_range_c,1)),
24.288,
ifElse
(
and(equal($rebate_tier_c,"4"),equal($oldest_age_range_c,2)),
28.337,
ifElse
(
and(equal($rebate_tier_c,"4"),equal($oldest_age_range_c,3)),
32.385,
ifElse
(
and(equal($rebate_tier_c,"1"),equal($oldest_age_range_c,1)),
16.192,
ifElse
(
and(equal($rebate_tier_c,"1"),equal($oldest_age_range_c,2)),
20.240,
ifElse
(
and(equal($rebate_tier_c,"1"),equal($oldest_age_range_c,3)),
24.288,
ifElse
(
and(equal($rebate_tier_c,"2"),equal($oldest_age_range_c,1)),
8.095,
ifElse
(
and(equal($rebate_tier_c,"2"),equal($oldest_age_range_c,2)),
12.143,
ifElse
(
and(equal($rebate_tier_c,"2"),equal($oldest_age_range_c,3)),
16.192,
0
)
)
)
)
)
)
)
)
)
)';
$dictionary['RQ_Rate_Quote']['fields']['rebate_percentage_c']['enforced']='1';
$dictionary['RQ_Rate_Quote']['fields']['rebate_percentage_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_percentage_c']['required_formula']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_percentage_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_rebate_tier_c.php

 // created: 2025-06-30 22:58:13
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_c']['labelValue']='Old Rebate Tier';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_c']['enforced']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_c']['required_formula']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_c']['readonly']='1';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_c']['readonly_formula']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/RQ_Rate_Quote/Ext/Vardefs/sugarfield_rebate_tier_text_c.php

 // created: 2025-06-30 22:58:53
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['duplicate_merge_dom_value']=0;
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['labelValue']='Rebate tier';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['calculated']='1';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['formula']='ifElse(equal($membership_type_c,"Sgl"),getDropdownValue("rebate_tier_list",$rebate_tier_c),getDropdownValue("rebate_family_custom_list",$rebate_tier_c))';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['enforced']='1';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['dependency']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['required_formula']='';
$dictionary['RQ_Rate_Quote']['fields']['rebate_tier_text_c']['readonly_formula']='';

 
?>
