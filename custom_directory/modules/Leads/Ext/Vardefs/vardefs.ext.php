<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/grp_group_leads_1_Leads.php

// created: 2018-03-22 12:12:02
$dictionary["Lead"]["fields"]["grp_group_leads_1"] = array (
  'name' => 'grp_group_leads_1',
  'type' => 'link',
  'relationship' => 'grp_group_leads_1',
  'source' => 'non-db',
  'module' => 'GRP_Group',
  'bean_name' => 'GRP_Group',
  'side' => 'right',
  'vname' => 'LBL_GRP_GROUP_LEADS_1_FROM_LEADS_TITLE',
  'id_name' => 'grp_group_leads_1grp_group_ida',
  'link-type' => 'one',
);
$dictionary["Lead"]["fields"]["grp_group_leads_1_name"] = array (
  'name' => 'grp_group_leads_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_GRP_GROUP_LEADS_1_FROM_GRP_GROUP_TITLE',
  'save' => true,
  'id_name' => 'grp_group_leads_1grp_group_ida',
  'link' => 'grp_group_leads_1',
  'table' => 'grp_group',
  'module' => 'GRP_Group',
  'rname' => 'name',
);
$dictionary["Lead"]["fields"]["grp_group_leads_1grp_group_ida"] = array (
  'name' => 'grp_group_leads_1grp_group_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_GRP_GROUP_LEADS_1_FROM_LEADS_TITLE_ID',
  'id_name' => 'grp_group_leads_1grp_group_ida',
  'link' => 'grp_group_leads_1',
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
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ancillary_lhc_loading_amount_c.php

 // created: 2018-05-14 11:05:10
$dictionary['Lead']['fields']['ancillary_lhc_loading_amount_c']['labelValue']='Ancillary LHC Loading Amount';
$dictionary['Lead']['fields']['ancillary_lhc_loading_amount_c']['enforced']='';
$dictionary['Lead']['fields']['ancillary_lhc_loading_amount_c']['dependency']='';
$dictionary['Lead']['fields']['ancillary_lhc_loading_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_current_hospital_level_c.php

 // created: 2018-05-23 12:51:57
$dictionary['Lead']['fields']['current_hospital_level_c']['labelValue']='Current Hospital Level';
$dictionary['Lead']['fields']['current_hospital_level_c']['dependency']='';
$dictionary['Lead']['fields']['current_hospital_level_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_copy_debit_to_credit_c.php

 // created: 2018-05-25 23:30:11
$dictionary['Lead']['fields']['copy_debit_to_credit_c']['labelValue']='Copy Debit Bank detail to Credit Bank';
$dictionary['Lead']['fields']['copy_debit_to_credit_c']['formula']='equal($debit_account_type_c,"Bank")';
$dictionary['Lead']['fields']['copy_debit_to_credit_c']['enforced']='false';
$dictionary['Lead']['fields']['copy_debit_to_credit_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lead_id_c.php

 // created: 2018-07-16 10:28:16

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/leads_rq_rate_quote_1_Leads.php

// created: 2018-04-17 10:12:03
$dictionary["Lead"]["fields"]["leads_rq_rate_quote_1"] = array (
  'name' => 'leads_rq_rate_quote_1',
  'type' => 'link',
  'relationship' => 'leads_rq_rate_quote_1',
  'source' => 'non-db',
  'module' => 'RQ_Rate_Quote',
  'bean_name' => 'RQ_Rate_Quote',
  'vname' => 'LBL_LEADS_RQ_RATE_QUOTE_1_FROM_LEADS_TITLE',
  'id_name' => 'leads_rq_rate_quote_1leads_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/leads_crd_cardtoken_1_Leads.php

// created: 2017-12-04 17:07:43
$dictionary["Lead"]["fields"]["leads_crd_cardtoken_1"] = array (
  'name' => 'leads_crd_cardtoken_1',
  'type' => 'link',
  'relationship' => 'leads_crd_cardtoken_1',
  'source' => 'non-db',
  'module' => 'CRD_CardToken',
  'bean_name' => 'CRD_CardToken',
  'vname' => 'LBL_LEADS_CRD_CARDTOKEN_1_FROM_LEADS_TITLE',
  'id_name' => 'leads_crd_cardtoken_1leads_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_final_quote_c.php

 // created: 2018-05-23 15:02:36
$dictionary['Lead']['fields']['final_quote_c']['labelValue']='Selected Quote Total to convert';
$dictionary['Lead']['fields']['final_quote_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_postaladdress_effective_date_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['postaladdress_effective_date_c']['labelValue']='Postal Address Effective Date';
$dictionary['Lead']['fields']['postaladdress_effective_date_c']['enforced']='';
$dictionary['Lead']['fields']['postaladdress_effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lead_priority_c.php

 // created: 2018-06-28 10:01:21
$dictionary['Lead']['fields']['lead_priority_c']['labelValue']='Lead priority';
$dictionary['Lead']['fields']['lead_priority_c']['enforced']='';
$dictionary['Lead']['fields']['lead_priority_c']['dependency']='';
$dictionary['Lead']['fields']['lead_priority_c']['visibility_grid']='';
$dictionary['Lead']['fields']['lead_priority_c']['colors']=array (
  'HIgh' => '#00ff40',
  'Medium' => '#ffff00',
  'Low' => '#0080ff',
  'Out of SLA' => '#ff0000',
);
$dictionary['Lead']['fields']['lead_priority_c']['text_color']='#000000';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_followupdatetime_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['followupdatetime_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['followupdatetime_c']['labelValue']='FollowUpDateTime';
$dictionary['Lead']['fields']['followupdatetime_c']['calculated']='true';
$dictionary['Lead']['fields']['followupdatetime_c']['formula']='addDays(today(),$follow_up_days_c)';
$dictionary['Lead']['fields']['followupdatetime_c']['enforced']='true';
$dictionary['Lead']['fields']['followupdatetime_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_debit_bank_account_no_c.php

 // created: 2018-05-25 23:26:40
$dictionary['Lead']['fields']['debit_bank_account_no_c']['labelValue']='Debit Bank Account No';
$dictionary['Lead']['fields']['debit_bank_account_no_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['debit_bank_account_no_c']['enforced']='false';
$dictionary['Lead']['fields']['debit_bank_account_no_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_no_of_members_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['no_of_members_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['no_of_members_c']['labelValue']='No Of Members';
$dictionary['Lead']['fields']['no_of_members_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['no_of_members_c']['calculated']='true';
$dictionary['Lead']['fields']['no_of_members_c']['formula']='count($leads_contacts_1)';
$dictionary['Lead']['fields']['no_of_members_c']['enforced']='true';
$dictionary['Lead']['fields']['no_of_members_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hospital_lhc_loading_amount_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['hospital_lhc_loading_amount_c']['labelValue']='Hospital LHC Loading Amount';
$dictionary['Lead']['fields']['hospital_lhc_loading_amount_c']['enforced']='';
$dictionary['Lead']['fields']['hospital_lhc_loading_amount_c']['dependency']='';
$dictionary['Lead']['fields']['hospital_lhc_loading_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_search_postal_address_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['search_postal_address_c']['labelValue']='Search Postal Address';
$dictionary['Lead']['fields']['search_postal_address_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['search_postal_address_c']['enforced']='';
$dictionary['Lead']['fields']['search_postal_address_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_total_rate_c.php

 // created: 2018-05-23 14:37:13
$dictionary['Lead']['fields']['total_rate_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['total_rate_c']['labelValue']='Total premium';
$dictionary['Lead']['fields']['total_rate_c']['calculated']='true';
$dictionary['Lead']['fields']['total_rate_c']['formula']='add($ancillary_set_rate_c,$hospital_set_rate_c)';
$dictionary['Lead']['fields']['total_rate_c']['enforced']='true';
$dictionary['Lead']['fields']['total_rate_c']['dependency']='';
$dictionary['Lead']['fields']['total_rate_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_desired_cover_level_c.php

 // created: 2018-05-23 13:02:42
$dictionary['Lead']['fields']['desired_cover_level_c']['labelValue']='Desired Cover Level';
$dictionary['Lead']['fields']['desired_cover_level_c']['dependency']='';
$dictionary['Lead']['fields']['desired_cover_level_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_card_exist_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['card_exist_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['card_exist_c']['labelValue']='Card Exist';
$dictionary['Lead']['fields']['card_exist_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['card_exist_c']['calculated']='1';
$dictionary['Lead']['fields']['card_exist_c']['formula']='ifElse(equal($debit_account_type_c,"Credit Card")
,
ifElse(greaterThan(strlen($crn_number_c),0)
,
"Credit Card is attached with Final CRN"
,
ifElse(greaterThan(strlen($temp_crn_number_c),0)
,
"Credit Card is attached with temporary CRN"
,
"No Credit Card Attached"
)
)
,
"Credit Card is not required"
)';
$dictionary['Lead']['fields']['card_exist_c']['enforced']='1';
$dictionary['Lead']['fields']['card_exist_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_current_extras_level_c.php

 // created: 2018-05-23 12:52:23
$dictionary['Lead']['fields']['current_extras_level_c']['labelValue']='Current Extras Level';
$dictionary['Lead']['fields']['current_extras_level_c']['dependency']='';
$dictionary['Lead']['fields']['current_extras_level_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_debit_bank_account_name_c.php

 // created: 2018-05-25 23:24:50
$dictionary['Lead']['fields']['debit_bank_account_name_c']['labelValue']='Debit Bank Account Name';
$dictionary['Lead']['fields']['debit_bank_account_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['debit_bank_account_name_c']['enforced']='';
$dictionary['Lead']['fields']['debit_bank_account_name_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_search_home_address_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['search_home_address_c']['labelValue']='Search Home Address';
$dictionary['Lead']['fields']['search_home_address_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['search_home_address_c']['enforced']='';
$dictionary['Lead']['fields']['search_home_address_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ancillary_subsidy_amount_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['ancillary_subsidy_amount_c']['labelValue']='Ancillary Subsidy Amount';
$dictionary['Lead']['fields']['ancillary_subsidy_amount_c']['enforced']='';
$dictionary['Lead']['fields']['ancillary_subsidy_amount_c']['dependency']='';
$dictionary['Lead']['fields']['ancillary_subsidy_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_total_subsidy_amount_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['total_subsidy_amount_c']['labelValue']='Total Subsidy Amount';
$dictionary['Lead']['fields']['total_subsidy_amount_c']['enforced']='';
$dictionary['Lead']['fields']['total_subsidy_amount_c']['dependency']='';
$dictionary['Lead']['fields']['total_subsidy_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_promo_c.php

 // created: 2018-05-24 17:10:22
$dictionary['Lead']['fields']['promo_c']['labelValue']='Promo (if applicable)';
$dictionary['Lead']['fields']['promo_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['promo_c']['enforced']='';
$dictionary['Lead']['fields']['promo_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ancillary_net_amount_c.php

 // created: 2018-05-14 11:05:10
$dictionary['Lead']['fields']['ancillary_net_amount_c']['labelValue']='Ancillary Net Amount';
$dictionary['Lead']['fields']['ancillary_net_amount_c']['enforced']='';
$dictionary['Lead']['fields']['ancillary_net_amount_c']['dependency']='';
$dictionary['Lead']['fields']['ancillary_net_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_already_merged_c.php

 // created: 2018-07-16 10:27:11
$dictionary['Lead']['fields']['already_merged_c']['labelValue']='Already Merged';
$dictionary['Lead']['fields']['already_merged_c']['enforced']='';
$dictionary['Lead']['fields']['already_merged_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/contacts_leads_1_Leads.php

// created: 2018-05-24 17:13:07
$dictionary["Lead"]["fields"]["contacts_leads_1"] = array (
  'name' => 'contacts_leads_1',
  'type' => 'link',
  'relationship' => 'contacts_leads_1',
  'source' => 'non-db',
  'module' => 'Contacts',
  'bean_name' => 'Contact',
  'side' => 'right',
  'vname' => 'LBL_CONTACTS_LEADS_1_FROM_LEADS_TITLE',
  'id_name' => 'contacts_leads_1contacts_ida',
  'link-type' => 'one',
);
$dictionary["Lead"]["fields"]["contacts_leads_1_name"] = array (
  'name' => 'contacts_leads_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_CONTACTS_LEADS_1_FROM_CONTACTS_TITLE',
  'save' => true,
  'id_name' => 'contacts_leads_1contacts_ida',
  'link' => 'contacts_leads_1',
  'table' => 'contacts',
  'module' => 'Contacts',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["Lead"]["fields"]["contacts_leads_1contacts_ida"] = array (
  'name' => 'contacts_leads_1contacts_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_CONTACTS_LEADS_1_FROM_LEADS_TITLE_ID',
  'id_name' => 'contacts_leads_1contacts_ida',
  'link' => 'contacts_leads_1',
  'table' => 'contacts',
  'module' => 'Contacts',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_bank_account_no_c.php

 // created: 2018-05-24 17:02:44
$dictionary['Lead']['fields']['credit_bank_account_no_c']['labelValue']='Benefit Bank Account no';
$dictionary['Lead']['fields']['credit_bank_account_no_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['credit_bank_account_no_c']['enforced']='';
$dictionary['Lead']['fields']['credit_bank_account_no_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_bank_bsb_name_c.php

 // created: 2018-05-24 17:03:10
$dictionary['Lead']['fields']['credit_bank_bsb_name_c']['labelValue']='Benefit Bank BSB Name';
$dictionary['Lead']['fields']['credit_bank_bsb_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['credit_bank_bsb_name_c']['enforced']='';
$dictionary['Lead']['fields']['credit_bank_bsb_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/rc_rate_code_leads_1_Leads.php

// created: 2017-09-01 13:18:06
$dictionary["Lead"]["fields"]["rc_rate_code_leads_1"] = array (
  'name' => 'rc_rate_code_leads_1',
  'type' => 'link',
  'relationship' => 'rc_rate_code_leads_1',
  'source' => 'non-db',
  'module' => 'RC_Rate_Code',
  'bean_name' => 'RC_Rate_Code',
  'side' => 'right',
  'vname' => 'LBL_RC_RATE_CODE_LEADS_1_FROM_LEADS_TITLE',
  'id_name' => 'rc_rate_code_leads_1rc_rate_code_ida',
  'link-type' => 'one',
);
$dictionary["Lead"]["fields"]["rc_rate_code_leads_1_name"] = array (
  'name' => 'rc_rate_code_leads_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_RC_RATE_CODE_LEADS_1_FROM_RC_RATE_CODE_TITLE',
  'save' => true,
  'id_name' => 'rc_rate_code_leads_1rc_rate_code_ida',
  'link' => 'rc_rate_code_leads_1',
  'table' => 'rc_rate_code',
  'module' => 'RC_Rate_Code',
  'rname' => 'name',
);
$dictionary["Lead"]["fields"]["rc_rate_code_leads_1rc_rate_code_ida"] = array (
  'name' => 'rc_rate_code_leads_1rc_rate_code_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_RC_RATE_CODE_LEADS_1_FROM_LEADS_TITLE_ID',
  'id_name' => 'rc_rate_code_leads_1rc_rate_code_ida',
  'link' => 'rc_rate_code_leads_1',
  'table' => 'rc_rate_code',
  'module' => 'RC_Rate_Code',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ancillary_gross_amount_c.php

 // created: 2018-05-14 11:05:10
$dictionary['Lead']['fields']['ancillary_gross_amount_c']['labelValue']='Ancillary Gross Amount';
$dictionary['Lead']['fields']['ancillary_gross_amount_c']['enforced']='';
$dictionary['Lead']['fields']['ancillary_gross_amount_c']['dependency']='';
$dictionary['Lead']['fields']['ancillary_gross_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_base_rate.php

 // created: 2018-05-14 11:05:11

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_total_discount_amount_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['total_discount_amount_c']['labelValue']='Total Discount Amount';
$dictionary['Lead']['fields']['total_discount_amount_c']['enforced']='';
$dictionary['Lead']['fields']['total_discount_amount_c']['dependency']='';
$dictionary['Lead']['fields']['total_discount_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_membership_creation_datetime_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['membership_creation_datetime_c']['labelValue']='Membership Creation DateTime';
$dictionary['Lead']['fields']['membership_creation_datetime_c']['enforced']='';
$dictionary['Lead']['fields']['membership_creation_datetime_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_follow_up_days_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['follow_up_days_c']['labelValue']='follow up days';
$dictionary['Lead']['fields']['follow_up_days_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['follow_up_days_c']['enforced']='';
$dictionary['Lead']['fields']['follow_up_days_c']['dependency']='equal($followuplead_c,"Yes")';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_cover_status_c.php

 // created: 2018-07-23 11:03:20
$dictionary['Lead']['fields']['cover_status_c']['labelValue']='has current cover?';
$dictionary['Lead']['fields']['cover_status_c']['dependency']='';
$dictionary['Lead']['fields']['cover_status_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_bank_account_name_c.php

 // created: 2018-05-24 17:02:08
$dictionary['Lead']['fields']['credit_bank_account_name_c']['labelValue']='Benefit Bank Account Name';
$dictionary['Lead']['fields']['credit_bank_account_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['credit_bank_account_name_c']['enforced']='';
$dictionary['Lead']['fields']['credit_bank_account_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_debit_bank_name_c.php

 // created: 2018-05-25 23:28:41
$dictionary['Lead']['fields']['debit_bank_name_c']['labelValue']='Debit Bank Name';
$dictionary['Lead']['fields']['debit_bank_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['debit_bank_name_c']['enforced']='';
$dictionary['Lead']['fields']['debit_bank_name_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hospital_rebate_amount_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['hospital_rebate_amount_c']['labelValue']='Hospital Rebate Amount';
$dictionary['Lead']['fields']['hospital_rebate_amount_c']['enforced']='';
$dictionary['Lead']['fields']['hospital_rebate_amount_c']['dependency']='';
$dictionary['Lead']['fields']['hospital_rebate_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hospital_gross_amount_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['hospital_gross_amount_c']['labelValue']='Hospital Gross Amount';
$dictionary['Lead']['fields']['hospital_gross_amount_c']['enforced']='';
$dictionary['Lead']['fields']['hospital_gross_amount_c']['dependency']='';
$dictionary['Lead']['fields']['hospital_gross_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_merged_to_c.php

 // created: 2018-07-16 10:30:57
$dictionary['Lead']['fields']['merged_to_c']['labelValue']='Merged to';
$dictionary['Lead']['fields']['merged_to_c']['dependency']='and($want_to_merge_c,
not(equal($already_merged_c,1)))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_total_net_amount_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['total_net_amount_c']['labelValue']='Total Net Amount';
$dictionary['Lead']['fields']['total_net_amount_c']['enforced']='';
$dictionary['Lead']['fields']['total_net_amount_c']['dependency']='';
$dictionary['Lead']['fields']['total_net_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_total_with_lhc_c.php

 // created: 2018-05-25 10:52:32
$dictionary['Lead']['fields']['total_with_lhc_c']['labelValue']='Total with LHC';
$dictionary['Lead']['fields']['total_with_lhc_c']['formula']='add($total_rate_c,$est_lhc_amount_c,$ancillary_set_rate_c)';
$dictionary['Lead']['fields']['total_with_lhc_c']['enforced']='false';
$dictionary['Lead']['fields']['total_with_lhc_c']['dependency']='';
$dictionary['Lead']['fields']['total_with_lhc_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_bank_state_c.php

 // created: 2018-05-24 17:03:49
$dictionary['Lead']['fields']['credit_bank_state_c']['labelValue']='Benefit Bank State';
$dictionary['Lead']['fields']['credit_bank_state_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['credit_bank_state_c']['enforced']='';
$dictionary['Lead']['fields']['credit_bank_state_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_total_gross_amount_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['total_gross_amount_c']['labelValue']='Total Gross amount';
$dictionary['Lead']['fields']['total_gross_amount_c']['enforced']='';
$dictionary['Lead']['fields']['total_gross_amount_c']['dependency']='';
$dictionary['Lead']['fields']['total_gross_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_bank_address_c.php

 // created: 2018-05-24 17:02:58
$dictionary['Lead']['fields']['credit_bank_address_c']['labelValue']='Benefit Bank Address';
$dictionary['Lead']['fields']['credit_bank_address_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['credit_bank_address_c']['enforced']='';
$dictionary['Lead']['fields']['credit_bank_address_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_oldest_age_c.php

 // created: 2018-07-25 12:21:55
$dictionary['Lead']['fields']['oldest_age_c']['labelValue']='Oldest Age';
$dictionary['Lead']['fields']['oldest_age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['oldest_age_c']['enforced']='false';
$dictionary['Lead']['fields']['oldest_age_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_product_rate_code_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['product_rate_code_c']['labelValue']='Product Rate Code';
$dictionary['Lead']['fields']['product_rate_code_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['product_rate_code_c']['enforced']='';
$dictionary['Lead']['fields']['product_rate_code_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ancillary_discount_amount_c.php

 // created: 2018-03-22 13:53:04
$dictionary['Lead']['fields']['ancillary_discount_amount_c']['labelValue']='Ancillary Discount Amount';
$dictionary['Lead']['fields']['ancillary_discount_amount_c']['enforced']='';
$dictionary['Lead']['fields']['ancillary_discount_amount_c']['dependency']='';
$dictionary['Lead']['fields']['ancillary_discount_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hospital_subsidy_amount_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['hospital_subsidy_amount_c']['labelValue']='Hospital Subsidy Amount';
$dictionary['Lead']['fields']['hospital_subsidy_amount_c']['enforced']='';
$dictionary['Lead']['fields']['hospital_subsidy_amount_c']['dependency']='';
$dictionary['Lead']['fields']['hospital_subsidy_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_debit_account_type_c.php

 // created: 2018-05-28 12:11:30
$dictionary['Lead']['fields']['debit_account_type_c']['labelValue']='Debit Account Type';
$dictionary['Lead']['fields']['debit_account_type_c']['dependency']='equal($group_type_c,"Direct Debit")';
$dictionary['Lead']['fields']['debit_account_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_is_converted_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['is_converted_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['is_converted_c']['labelValue']='Is Converted';
$dictionary['Lead']['fields']['is_converted_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['is_converted_c']['calculated']='true';
$dictionary['Lead']['fields']['is_converted_c']['formula']='ifElse($membership_converted_c,"Already Converted to Membership","")';
$dictionary['Lead']['fields']['is_converted_c']['enforced']='true';
$dictionary['Lead']['fields']['is_converted_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_reason_for_phi_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['reason_for_phi_c']['labelValue']='Reason For PHI';
$dictionary['Lead']['fields']['reason_for_phi_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['reason_for_phi_c']['enforced']='';
$dictionary['Lead']['fields']['reason_for_phi_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_bank_name_c.php

 // created: 2018-05-24 17:03:35
$dictionary['Lead']['fields']['credit_bank_name_c']['labelValue']='Benefit Bank Name';
$dictionary['Lead']['fields']['credit_bank_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['credit_bank_name_c']['enforced']='';
$dictionary['Lead']['fields']['credit_bank_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_policy_type_c.php

 // created: 2018-05-23 12:56:28
$dictionary['Lead']['fields']['policy_type_c']['labelValue']='Policy type';
$dictionary['Lead']['fields']['policy_type_c']['dependency']='';
$dictionary['Lead']['fields']['policy_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_debit_bank_bsb_no_c.php

 // created: 2018-05-25 23:28:20
$dictionary['Lead']['fields']['debit_bank_bsb_no_c']['labelValue']='Debit Bank BSB No';
$dictionary['Lead']['fields']['debit_bank_bsb_no_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['debit_bank_bsb_no_c']['enforced']='';
$dictionary['Lead']['fields']['debit_bank_bsb_no_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_is_primary_address_active_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['is_primary_address_active_c']['labelValue']='Home Address Active';
$dictionary['Lead']['fields']['is_primary_address_active_c']['enforced']='';
$dictionary['Lead']['fields']['is_primary_address_active_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ama_gap_c.php

 // created: 2018-07-23 09:33:36
$dictionary['Lead']['fields']['ama_gap_c']['labelValue']='AMA GAP';
$dictionary['Lead']['fields']['ama_gap_c']['enforced']='';
$dictionary['Lead']['fields']['ama_gap_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_total_lhc_loading_amount_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['total_lhc_loading_amount_c']['labelValue']='Total LHC Loading Amount';
$dictionary['Lead']['fields']['total_lhc_loading_amount_c']['enforced']='';
$dictionary['Lead']['fields']['total_lhc_loading_amount_c']['dependency']='';
$dictionary['Lead']['fields']['total_lhc_loading_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_max_member_old_age_c.php

 // created: 2018-05-28 12:21:45
$dictionary['Lead']['fields']['max_member_old_age_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['max_member_old_age_c']['labelValue']='Max Member Old Age';
$dictionary['Lead']['fields']['max_member_old_age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['max_member_old_age_c']['calculated']='1';
$dictionary['Lead']['fields']['max_member_old_age_c']['formula']='rollupMax($leads_contacts_1,"age_c")';
$dictionary['Lead']['fields']['max_member_old_age_c']['enforced']='1';
$dictionary['Lead']['fields']['max_member_old_age_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hospital_discount_amount_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['hospital_discount_amount_c']['labelValue']='Hospital Discount Amount';
$dictionary['Lead']['fields']['hospital_discount_amount_c']['enforced']='';
$dictionary['Lead']['fields']['hospital_discount_amount_c']['dependency']='';
$dictionary['Lead']['fields']['hospital_discount_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_quote_state_c.php

 // created: 2018-05-25 10:47:24
$dictionary['Lead']['fields']['quote_state_c']['labelValue']='Quote state';
$dictionary['Lead']['fields']['quote_state_c']['dependency']='';
$dictionary['Lead']['fields']['quote_state_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_birthdate.php

 // created: 2017-10-30 18:19:38
$dictionary['Lead']['fields']['birthdate']['audited']=false;
$dictionary['Lead']['fields']['birthdate']['comments']='The birthdate of the contact';
$dictionary['Lead']['fields']['birthdate']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['birthdate']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['birthdate']['merge_filter']='disabled';
$dictionary['Lead']['fields']['birthdate']['calculated']=false;
$dictionary['Lead']['fields']['birthdate']['enable_range_search']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_quicknote_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['quicknote_c']['labelValue']='Quick Note';
$dictionary['Lead']['fields']['quicknote_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['quicknote_c']['enforced']='';
$dictionary['Lead']['fields']['quicknote_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_currency_id.php

 // created: 2018-05-14 11:05:11

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/leads_contacts_1_Leads.php

// created: 2017-08-16 15:10:37
$dictionary["Lead"]["fields"]["leads_contacts_1"] = array (
  'name' => 'leads_contacts_1',
  'type' => 'link',
  'relationship' => 'leads_contacts_1',
  'source' => 'non-db',
  'module' => 'Contacts',
  'bean_name' => 'Contact',
  'vname' => 'LBL_LEADS_CONTACTS_1_FROM_LEADS_TITLE',
  'id_name' => 'leads_contacts_1leads_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_bank_bsb_no_c.php

 // created: 2018-05-24 17:03:23
$dictionary['Lead']['fields']['credit_bank_bsb_no_c']['labelValue']='Benefit Bank BSB No';
$dictionary['Lead']['fields']['credit_bank_bsb_no_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['credit_bank_bsb_no_c']['enforced']='';
$dictionary['Lead']['fields']['credit_bank_bsb_no_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_last_claim_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['last_claim_c']['labelValue']='Last Claim';
$dictionary['Lead']['fields']['last_claim_c']['enforced']='';
$dictionary['Lead']['fields']['last_claim_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ancillary_set_rate_c.php

 // created: 2018-05-23 14:35:59
$dictionary['Lead']['fields']['ancillary_set_rate_c']['labelValue']='Extras premium';
$dictionary['Lead']['fields']['ancillary_set_rate_c']['enforced']='';
$dictionary['Lead']['fields']['ancillary_set_rate_c']['dependency']='';
$dictionary['Lead']['fields']['ancillary_set_rate_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_rate_quote_date_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['rate_quote_date_c']['labelValue']='Rate Quote Date';
$dictionary['Lead']['fields']['rate_quote_date_c']['enforced']='';
$dictionary['Lead']['fields']['rate_quote_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_contact_made_c.php

 // created: 2018-06-22 11:50:47
$dictionary['Lead']['fields']['contact_made_c']['labelValue']='Contact Made?';
$dictionary['Lead']['fields']['contact_made_c']['enforced']='';
$dictionary['Lead']['fields']['contact_made_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_enquiry_type_c.php

 // created: 2018-06-21 14:04:11
$dictionary['Lead']['fields']['enquiry_type_c']['labelValue']='Enquiry Type';
$dictionary['Lead']['fields']['enquiry_type_c']['dependency']='';
$dictionary['Lead']['fields']['enquiry_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_effective_date_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['effective_date_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['effective_date_c']['labelValue']='Effective Date';
$dictionary['Lead']['fields']['effective_date_c']['calculated']='true';
$dictionary['Lead']['fields']['effective_date_c']['formula']='$join_date_c';
$dictionary['Lead']['fields']['effective_date_c']['enforced']='true';
$dictionary['Lead']['fields']['effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_rq_rate_quote_id_c.php

 // created: 2018-05-14 11:05:12

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hospital_net_amount_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['hospital_net_amount_c']['labelValue']='Hospital Net amount';
$dictionary['Lead']['fields']['hospital_net_amount_c']['enforced']='';
$dictionary['Lead']['fields']['hospital_net_amount_c']['dependency']='';
$dictionary['Lead']['fields']['hospital_net_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_followuplead_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['followuplead_c']['labelValue']='Follow Up Lead';
$dictionary['Lead']['fields']['followuplead_c']['dependency']='';
$dictionary['Lead']['fields']['followuplead_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_debit_bank_bsb_name_c.php

 // created: 2018-05-25 23:27:44
$dictionary['Lead']['fields']['debit_bank_bsb_name_c']['labelValue']='Debit Bank BSB Name';
$dictionary['Lead']['fields']['debit_bank_bsb_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['debit_bank_bsb_name_c']['enforced']='false';
$dictionary['Lead']['fields']['debit_bank_bsb_name_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_card_holder_name_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['card_holder_name_c']['labelValue']='Card Holder Name';
$dictionary['Lead']['fields']['card_holder_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['card_holder_name_c']['enforced']='';
$dictionary['Lead']['fields']['card_holder_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_direct_debit_start_date_c.php

 // created: 2018-05-25 23:20:12
$dictionary['Lead']['fields']['direct_debit_start_date_c']['labelValue']='Direct Debit Start Date';
$dictionary['Lead']['fields']['direct_debit_start_date_c']['enforced']='';
$dictionary['Lead']['fields']['direct_debit_start_date_c']['dependency']='equal($group_type_c,"Direct Debit")';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_debit_bank_state_c.php

 // created: 2018-05-25 23:28:59
$dictionary['Lead']['fields']['debit_bank_state_c']['labelValue']='Debit Bank State';
$dictionary['Lead']['fields']['debit_bank_state_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['debit_bank_state_c']['enforced']='';
$dictionary['Lead']['fields']['debit_bank_state_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_sentwelcomeemail_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['sentwelcomeemail_c']['labelValue']='SentWelcomeEmail';
$dictionary['Lead']['fields']['sentwelcomeemail_c']['enforced']='';
$dictionary['Lead']['fields']['sentwelcomeemail_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_bdm_name_c.php

 // created: 2018-07-20 16:25:12
$dictionary['Lead']['fields']['bdm_name_c']['labelValue']='BDM Name';
$dictionary['Lead']['fields']['bdm_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['bdm_name_c']['enforced']='';
$dictionary['Lead']['fields']['bdm_name_c']['dependency']='equal($lead_source,"Conference")';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_product_rate_code_desc_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['product_rate_code_desc_c']['labelValue']='Product Rate Code Description';
$dictionary['Lead']['fields']['product_rate_code_desc_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['product_rate_code_desc_c']['enforced']='';
$dictionary['Lead']['fields']['product_rate_code_desc_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_total_rebate_amount_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['total_rebate_amount_c']['labelValue']='Total Rebate Amount';
$dictionary['Lead']['fields']['total_rebate_amount_c']['enforced']='';
$dictionary['Lead']['fields']['total_rebate_amount_c']['dependency']='';
$dictionary['Lead']['fields']['total_rebate_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_is_postal_address_active_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['is_postal_address_active_c']['labelValue']='Postal Address Active';
$dictionary['Lead']['fields']['is_postal_address_active_c']['enforced']='';
$dictionary['Lead']['fields']['is_postal_address_active_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_debit_bank_address_c.php

 // created: 2018-05-25 23:27:02
$dictionary['Lead']['fields']['debit_bank_address_c']['labelValue']='Debit Bank Address';
$dictionary['Lead']['fields']['debit_bank_address_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['debit_bank_address_c']['enforced']='';
$dictionary['Lead']['fields']['debit_bank_address_c']['dependency']='and(equal($group_type_c,"Direct Debit"),equal($debit_account_type_c,"Bank"))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_merged_from_c.php

 // created: 2018-07-16 10:28:38
$dictionary['Lead']['fields']['merged_from_c']['labelValue']='Merged from';
$dictionary['Lead']['fields']['merged_from_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lead_id1_c.php

 // created: 2018-07-16 10:28:38

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/mem_membership_leads_Leads.php

// created: 2017-08-17 09:28:55
$dictionary["Lead"]["fields"]["mem_membership_leads"] = array (
  'name' => 'mem_membership_leads',
  'type' => 'link',
  'relationship' => 'mem_membership_leads',
  'source' => 'non-db',
  'module' => 'mem_Membership',
  'bean_name' => false,
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'mem_membership_leadsmem_membership_ida',
);
$dictionary["Lead"]["fields"]["mem_membership_leads_name"] = array (
  'name' => 'mem_membership_leads_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_MEM_MEMBERSHIP_TITLE',
  'save' => true,
  'id_name' => 'mem_membership_leadsmem_membership_ida',
  'link' => 'mem_membership_leads',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'name',
);
$dictionary["Lead"]["fields"]["mem_membership_leadsmem_membership_ida"] = array (
  'name' => 'mem_membership_leadsmem_membership_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_MEM_MEMBERSHIP_TITLE_ID',
  'id_name' => 'mem_membership_leadsmem_membership_ida',
  'link' => 'mem_membership_leads',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'left',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_membership_id_range_code_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['membership_id_range_code_c']['labelValue']='membership id range code';
$dictionary['Lead']['fields']['membership_id_range_code_c']['dependency']='';
$dictionary['Lead']['fields']['membership_id_range_code_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ancillary_rebate_amount_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['ancillary_rebate_amount_c']['labelValue']='Ancillary Rebate Amount';
$dictionary['Lead']['fields']['ancillary_rebate_amount_c']['enforced']='';
$dictionary['Lead']['fields']['ancillary_rebate_amount_c']['dependency']='';
$dictionary['Lead']['fields']['ancillary_rebate_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_card_type_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['card_type_c']['labelValue']='Card Type';
$dictionary['Lead']['fields']['card_type_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['card_type_c']['enforced']='';
$dictionary['Lead']['fields']['card_type_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hospital_set_rate_c.php

 // created: 2018-05-23 14:36:21
$dictionary['Lead']['fields']['hospital_set_rate_c']['labelValue']='Hospital premium';
$dictionary['Lead']['fields']['hospital_set_rate_c']['enforced']='';
$dictionary['Lead']['fields']['hospital_set_rate_c']['dependency']='';
$dictionary['Lead']['fields']['hospital_set_rate_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_group_code_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['group_code_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['group_code_c']['labelValue']='Group Code';
$dictionary['Lead']['fields']['group_code_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['group_code_c']['calculated']='true';
$dictionary['Lead']['fields']['group_code_c']['formula']='related($grp_group_leads_1,"group_code_c")';
$dictionary['Lead']['fields']['group_code_c']['enforced']='true';
$dictionary['Lead']['fields']['group_code_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_want_to_merge_c.php

 // created: 2018-07-16 10:29:18
$dictionary['Lead']['fields']['want_to_merge_c']['labelValue']='Want to Merge';
$dictionary['Lead']['fields']['want_to_merge_c']['enforced']='';
$dictionary['Lead']['fields']['want_to_merge_c']['dependency']='and
(
not(equal($already_merged_c,1)),
not(equal($status,"Stop"))
)';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ready_to_convert_c.php

 // created: 2018-05-14 11:05:12
$dictionary['Lead']['fields']['ready_to_convert_c']['labelValue']='Ready To Convert';
$dictionary['Lead']['fields']['ready_to_convert_c']['enforced']='';
$dictionary['Lead']['fields']['ready_to_convert_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_home_address_effective_date_c.php

 // created: 2018-05-14 11:05:11
$dictionary['Lead']['fields']['home_address_effective_date_c']['labelValue']='Home Address Effective date';
$dictionary['Lead']['fields']['home_address_effective_date_c']['enforced']='';
$dictionary['Lead']['fields']['home_address_effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hospital_needed_c.php

 // created: 2018-08-08 16:34:52
$dictionary['Lead']['fields']['hospital_needed_c']['labelValue']='Hospital Needed';
$dictionary['Lead']['fields']['hospital_needed_c']['dependency']='not(equal($policy_type_c,"Extras"))';
$dictionary['Lead']['fields']['hospital_needed_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_extras_needed_c.php

 // created: 2018-08-08 16:35:27
$dictionary['Lead']['fields']['extras_needed_c']['labelValue']='Extras Needed';
$dictionary['Lead']['fields']['extras_needed_c']['dependency']='not(equal($policy_type_c,"Hospital"))';
$dictionary['Lead']['fields']['extras_needed_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_first_name.php

 // created: 2018-08-09 16:43:01
$dictionary['Lead']['fields']['first_name']['len']='16';
$dictionary['Lead']['fields']['first_name']['audited']=false;
$dictionary['Lead']['fields']['first_name']['massupdate']=false;
$dictionary['Lead']['fields']['first_name']['comments']='First name of the contact';
$dictionary['Lead']['fields']['first_name']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['first_name']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['first_name']['merge_filter']='disabled';
$dictionary['Lead']['fields']['first_name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.87',
  'searchable' => true,
);
$dictionary['Lead']['fields']['first_name']['calculated']=false;
$dictionary['Lead']['fields']['first_name']['required']=true;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_last_name.php

 // created: 2018-08-09 16:43:12
$dictionary['Lead']['fields']['last_name']['len']='25';
$dictionary['Lead']['fields']['last_name']['audited']=false;
$dictionary['Lead']['fields']['last_name']['massupdate']=false;
$dictionary['Lead']['fields']['last_name']['comments']='Last name of the contact';
$dictionary['Lead']['fields']['last_name']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['last_name']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['last_name']['merge_filter']='disabled';
$dictionary['Lead']['fields']['last_name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.85',
  'searchable' => true,
);
$dictionary['Lead']['fields']['last_name']['calculated']=false;
$dictionary['Lead']['fields']['last_name']['required']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_covered_by_policy_c.php

 // created: 2018-08-29 14:38:26
$dictionary['Lead']['fields']['covered_by_policy_c']['labelValue']='Gap Scheme';
$dictionary['Lead']['fields']['covered_by_policy_c']['enforced']='';
$dictionary['Lead']['fields']['covered_by_policy_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_has_unread_email_c.php

 // created: 2018-08-29 16:38:44
$dictionary['Lead']['fields']['has_unread_email_c']['labelValue']='Has Unread Email';
$dictionary['Lead']['fields']['has_unread_email_c']['enforced']='';
$dictionary['Lead']['fields']['has_unread_email_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_phone_mobile.php

 // created: 2018-08-30 11:18:00
$dictionary['Lead']['fields']['phone_mobile']['len']='12';
$dictionary['Lead']['fields']['phone_mobile']['required']=false;
$dictionary['Lead']['fields']['phone_mobile']['audited']=false;
$dictionary['Lead']['fields']['phone_mobile']['massupdate']=false;
$dictionary['Lead']['fields']['phone_mobile']['comments']='Mobile phone number of the contact';
$dictionary['Lead']['fields']['phone_mobile']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['phone_mobile']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['phone_mobile']['merge_filter']='disabled';
$dictionary['Lead']['fields']['phone_mobile']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.01',
  'searchable' => true,
);
$dictionary['Lead']['fields']['phone_mobile']['calculated']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_name_c.php

 // created: 2018-10-03 10:29:01
$dictionary['Lead']['fields']['name_c']['labelValue']='Name (do not use)';
$dictionary['Lead']['fields']['name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['name_c']['enforced']='';
$dictionary['Lead']['fields']['name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hambs_effective_date_c.php

 // created: 2019-03-07 18:40:57
$dictionary['Lead']['fields']['hambs_effective_date_c']['labelValue']='Hambs Effective Date';
$dictionary['Lead']['fields']['hambs_effective_date_c']['enforced']='';
$dictionary['Lead']['fields']['hambs_effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_multi_quote_format_c.php

 // created: 2019-03-07 18:41:21
$dictionary['Lead']['fields']['multi_quote_format_c']['labelValue']='Multi Quote Format';
$dictionary['Lead']['fields']['multi_quote_format_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['multi_quote_format_c']['enforced']='';
$dictionary['Lead']['fields']['multi_quote_format_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_allowed_no_of_members_c.php

 // created: 2019-03-07 18:42:14
$dictionary['Lead']['fields']['allowed_no_of_members_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['allowed_no_of_members_c']['labelValue']='Allowed No of Members';
$dictionary['Lead']['fields']['allowed_no_of_members_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['allowed_no_of_members_c']['calculated']='true';
$dictionary['Lead']['fields']['allowed_no_of_members_c']['formula']='getDropdownValue("member_class_wise_count_list",$membership_class_c)';
$dictionary['Lead']['fields']['allowed_no_of_members_c']['enforced']='true';
$dictionary['Lead']['fields']['allowed_no_of_members_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_quote_lhc_percentage_c.php

 // created: 2019-03-07 18:45:24
$dictionary['Lead']['fields']['quote_lhc_percentage_c']['labelValue']='Quote LHC%';
$dictionary['Lead']['fields']['quote_lhc_percentage_c']['enforced']='';
$dictionary['Lead']['fields']['quote_lhc_percentage_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_rebate_level_dropdown_c.php

 // created: 2019-03-07 18:48:40
$dictionary['Lead']['fields']['rebate_level_dropdown_c']['labelValue']='Rebate Level';
$dictionary['Lead']['fields']['rebate_level_dropdown_c']['dependency']='';
$dictionary['Lead']['fields']['rebate_level_dropdown_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_send_via_email_c.php

 // created: 2018-11-27 09:23:18
$dictionary['Lead']['fields']['send_via_email_c']['labelValue']='Send Via Email';
$dictionary['Lead']['fields']['send_via_email_c']['enforced']='';
$dictionary['Lead']['fields']['send_via_email_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_advise_next_steps_c.php

 // created: 2019-03-07 21:35:37
$dictionary['Lead']['fields']['advise_next_steps_c']['labelValue']='Advised Next Steps';
$dictionary['Lead']['fields']['advise_next_steps_c']['enforced']='';
$dictionary['Lead']['fields']['advise_next_steps_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lead_status_changed_date_c.php

 // created: 2019-03-07 21:36:38
$dictionary['Lead']['fields']['lead_status_changed_date_c']['labelValue']='Lead Status Changed Date';
$dictionary['Lead']['fields']['lead_status_changed_date_c']['enforced']='';
$dictionary['Lead']['fields']['lead_status_changed_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_advise_transfer_join_c.php

 // created: 2019-03-07 21:44:44
$dictionary['Lead']['fields']['advise_transfer_join_c']['labelValue']='Advised how to join and transfer process ';
$dictionary['Lead']['fields']['advise_transfer_join_c']['enforced']='';
$dictionary['Lead']['fields']['advise_transfer_join_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_manual_membership_conversion_c.php

 // created: 2019-03-20 16:12:49
$dictionary['Lead']['fields']['manual_membership_conversion_c']['labelValue']='Online Self Signer';
$dictionary['Lead']['fields']['manual_membership_conversion_c']['enforced']='';
$dictionary['Lead']['fields']['manual_membership_conversion_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_rebate_percentage_c.php

 // created: 2019-04-16 11:19:23
$dictionary['Lead']['fields']['rebate_percentage_c']['labelValue']='Rebate Percentage';
$dictionary['Lead']['fields']['rebate_percentage_c']['enforced']='';
$dictionary['Lead']['fields']['rebate_percentage_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_age_c.php

 // created: 2019-04-17 13:35:04
$dictionary['Lead']['fields']['age_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['age_c']['labelValue']='Age';
$dictionary['Lead']['fields']['age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['age_c']['calculated']='true';
$dictionary['Lead']['fields']['age_c']['formula']='ifElse(equal($birthdate,""),
		0,
		ageCalculator($birthdate)
		)';
$dictionary['Lead']['fields']['age_c']['enforced']='true';
$dictionary['Lead']['fields']['age_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_retained_age_based_discount_c.php

 // created: 2019-04-17 13:36:29
$dictionary['Lead']['fields']['retained_age_based_discount_c']['labelValue']='Retained Age Based Discount %';
$dictionary['Lead']['fields']['retained_age_based_discount_c']['dependency']='';
$dictionary['Lead']['fields']['retained_age_based_discount_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_est_lhc_amount_c.php

 // created: 2019-04-17 13:36:48
$dictionary['Lead']['fields']['est_lhc_amount_c']['labelValue']='LHC Amount';
$dictionary['Lead']['fields']['est_lhc_amount_c']['enforced']='';
$dictionary['Lead']['fields']['est_lhc_amount_c']['dependency']='';
$dictionary['Lead']['fields']['est_lhc_amount_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_readonly_fields.php


$dictionary['Lead']['fields']['ancillary_setcode_c']['readonly']=true;
$dictionary['Lead']['fields']['crn_number_c']['readonly']=true;
$dictionary['Lead']['fields']['frequency_c']['readonly']=true;
$dictionary['Lead']['fields']['hospital_setcode_c']['readonly']=true;
$dictionary['Lead']['fields']['membership_class_c']['readonly']=true;
$dictionary['Lead']['fields']['temp_crn_number_c']['readonly']=true;
$dictionary['Lead']['fields']['product_rate_code_c']['readonly']=true;
$dictionary['Lead']['fields']['product_rate_code_desc_c']['readonly']=true;
$dictionary['Lead']['fields']['final_quote_c']['readonly']=true;
$dictionary['Lead']['fields']['ancillary_set_rate_c']['readonly']=true;
$dictionary['Lead']['fields']['hospital_set_rate_c']['readonly']=true;
$dictionary['Lead']['fields']['total_rate_c']['readonly']=true;
$dictionary['Lead']['fields']['hambs_effective_date_c']['readonly']=true;


$dictionary['Lead']['fields']['credit_bank_bsb_name_c']['readonly']=true;
$dictionary['Lead']['fields']['credit_bank_name_c']['readonly']=true;
$dictionary['Lead']['fields']['credit_bank_address_c']['readonly']=true;
$dictionary['Lead']['fields']['credit_bank_state_c']['readonly']=true;
$dictionary['Lead']['fields']['debit_bank_bsb_name_c']['readonly']=true;
$dictionary['Lead']['fields']['debit_bank_name_c']['readonly']=true;
$dictionary['Lead']['fields']['debit_bank_address_c']['readonly']=true;
$dictionary['Lead']['fields']['debit_bank_state_c']['readonly']=true;

$dictionary['Lead']['fields']['card_holder_name_c']['readonly']=true;
$dictionary['Lead']['fields']['card_type_c']['readonly']=true;
//$dictionary['Lead']['fields']['status']['readonly']=true;

$dictionary['Lead']['fields']['quote_state_c']['readonly']=true;
$dictionary['Lead']['fields']['oldest_age_c']['readonly']=true;
$dictionary['Lead']['fields']['rebate_tier_c']['readonly']=true;
$dictionary['Lead']['fields']['rebate_percentage_c']['readonly']=true;
//$dictionary['Lead']['fields']['lhc_percentage_c']['readonly']=true;
$dictionary['Lead']['fields']['est_lhc_amount_c']['readonly']=true;
$dictionary['Lead']['fields']['total_with_lhc_c']['readonly']=true;
$dictionary['Lead']['fields']['final_quote_c']['readonly']=true;

$dictionary['Lead']['fields']['merged_from_c']['readonly']=true;
$dictionary['Lead']['fields']['already_merged_c']['readonly']=true;
$dictionary['Lead']['fields']['quote_lhc_percentage_c']['readonly']=true;

$dictionary['Lead']['fields']['retained_age_based_discount_c']['readonly']=true;


?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_benefit_bank_required_c.php

 // created: 2019-05-13 14:33:29
$dictionary['Lead']['fields']['benefit_bank_required_c']['labelValue']='Benefit Bank Required?';
$dictionary['Lead']['fields']['benefit_bank_required_c']['dependency']='';
$dictionary['Lead']['fields']['benefit_bank_required_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lhc_percentage_c.php

 // created: 2019-07-15 14:33:48
$dictionary['Lead']['fields']['lhc_percentage_c']['labelValue']='LHC %';
$dictionary['Lead']['fields']['lhc_percentage_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['lhc_percentage_c']['enforced']='';
$dictionary['Lead']['fields']['lhc_percentage_c']['dependency']='equal($since_31st_age_c,"no")';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/set_campaign_dropdown_readonly.php

 // created: 2019-08-29 12:35:25
$dictionary['Lead']['fields']['selected_campaign_dropdown_c']['readonly']=true;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lead_calls_c.php

 // created: 2019-09-12 09:49:19
$dictionary['Lead']['fields']['lead_calls_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['lead_calls_c']['labelValue']='Lead Calls';
$dictionary['Lead']['fields']['lead_calls_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['lead_calls_c']['calculated']='1';
$dictionary['Lead']['fields']['lead_calls_c']['formula']='countConditional($calls_parent,"status",createList(
"Busy",
"Held",
"Left Message",
"Left Voicemail",
"No Answer",
"Planned",
"Fail",
"Restrictions"
)
)';
$dictionary['Lead']['fields']['lead_calls_c']['enforced']='1';
$dictionary['Lead']['fields']['lead_calls_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_rebate_level_c.php

 // created: 2020-03-07 09:26:54
$dictionary['Lead']['fields']['rebate_level_c']['labelValue']='(not used) Rebate Level';
$dictionary['Lead']['fields']['rebate_level_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['rebate_level_c']['enforced']='';
$dictionary['Lead']['fields']['rebate_level_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_group_type_c.php

 // created: 2020-03-07 09:28:32
$dictionary['Lead']['fields']['group_type_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['group_type_c']['labelValue']='Group Type';
$dictionary['Lead']['fields']['group_type_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['group_type_c']['calculated']='1';
$dictionary['Lead']['fields']['group_type_c']['formula']='related($grp_group_leads_1,"group_type_c")';
$dictionary['Lead']['fields']['group_type_c']['enforced']='1';
$dictionary['Lead']['fields']['group_type_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_final_quote_brand_c.php

 // created: 2020-03-07 10:00:55
$dictionary['Lead']['fields']['final_quote_brand_c']['labelValue']='Final Quote Brand';
$dictionary['Lead']['fields']['final_quote_brand_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['final_quote_brand_c']['enforced']='';
$dictionary['Lead']['fields']['final_quote_brand_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_age_group_c.php

 // created: 2020-03-07 10:06:30
$dictionary['Lead']['fields']['age_group_c']['labelValue']='Age Group';
$dictionary['Lead']['fields']['age_group_c']['dependency']='';
$dictionary['Lead']['fields']['age_group_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_agent_selection_c.php

 // created: 2020-03-07 10:25:09
$dictionary['Lead']['fields']['agent_selection_c']['labelValue']='Agent Selection';
$dictionary['Lead']['fields']['agent_selection_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    'Main' => 
    array (
      0 => '',
    ),
    '' => 
    array (
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_branch_selection_c.php

 // created: 2020-03-07 10:25:41
$dictionary['Lead']['fields']['branch_selection_c']['labelValue']='Branch Selection';
$dictionary['Lead']['fields']['branch_selection_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    'Main' => 
    array (
      0 => '',
    ),
    '' => 
    array (
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/make_personal_enable.php



?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/make_personal_disable.php

$dictionary['Lead']['fields']['salutation']['pii']=false;
$dictionary['Lead']['fields']['title']['pii']=false;
$dictionary['Lead']['fields']['facebook']['pii']=false;
$dictionary['Lead']['fields']['twitter']['pii']=false;
$dictionary['Lead']['fields']['googleplus']['pii']=false;
$dictionary['Lead']['fields']['phone_home']['pii']=false;
$dictionary['Lead']['fields']['phone_other']['pii']=false;
$dictionary['Lead']['fields']['phone_fax']['pii']=false;
$dictionary['Lead']['fields']['primary_address_city']['pii']=false;
$dictionary['Lead']['fields']['primary_address_state']['pii']=false;
$dictionary['Lead']['fields']['primary_address_postalcode']['pii']=false;
$dictionary['Lead']['fields']['primary_address_country']['pii']=false;
$dictionary['Lead']['fields']['alt_address_street']['pii']=false;
$dictionary['Lead']['fields']['alt_address_city']['pii']=false;
$dictionary['Lead']['fields']['alt_address_state']['pii']=false;
$dictionary['Lead']['fields']['alt_address_postalcode']['pii']=false;
$dictionary['Lead']['fields']['alt_address_country']['pii']=false;
$dictionary['Lead']['fields']['assistant']['pii']=false;
$dictionary['Lead']['fields']['assistant_phone']['pii']=false;
$dictionary['Lead']['fields']['lead_source_description']['pii']=false;
$dictionary['Lead']['fields']['birthdate']['pii']=false;
$dictionary['Lead']['fields']['additional_authority_c']['pii']=false;


?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/more_readonly_fields.php


$dictionary['Lead']['fields']['final_quote_brand_c']['readonly']=true;
$dictionary['Lead']['fields']['badge_brand_c']['readonly']=true;


?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/make_search_disable.php


$dictionary['Lead']['fields']['description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Lead']['fields']['phone_fax']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Lead']['fields']['lead_source_description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Lead']['fields']['membernumber_c']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Lead']['fields']['avant_member_id_c']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);


?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_referrer_id_c.php

 // created: 2020-04-28 09:10:09
$dictionary['Lead']['fields']['referrer_id_c']['labelValue']='Referrer ID';
$dictionary['Lead']['fields']['referrer_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['referrer_id_c']['enforced']='';
$dictionary['Lead']['fields']['referrer_id_c']['dependency']='and(not(equal($join_date_c,"")),not(equal($product_rate_code_c,"")),$referred_by_existing_member_c)';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_set_relation_visible.php

$dictionary["Lead"]["fields"]["campaign_name"]['dependency']=
'and(not(equal($join_date_c,"")),not(equal($product_rate_code_c,"")))';








?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_join_date_c.php

 // created: 2020-05-08 10:54:06
$dictionary['Lead']['fields']['join_date_c']['labelValue']='Join Date';
$dictionary['Lead']['fields']['join_date_c']['enforced']='';
$dictionary['Lead']['fields']['join_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lead_source_description.php

 // created: 2020-05-08 11:15:51
$dictionary['Lead']['fields']['lead_source_description']['audited']=true;
$dictionary['Lead']['fields']['lead_source_description']['massupdate']=false;
$dictionary['Lead']['fields']['lead_source_description']['comments']='Description of the lead source';
$dictionary['Lead']['fields']['lead_source_description']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['lead_source_description']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['lead_source_description']['merge_filter']='disabled';
$dictionary['Lead']['fields']['lead_source_description']['calculated']=false;
$dictionary['Lead']['fields']['lead_source_description']['rows']='4';
$dictionary['Lead']['fields']['lead_source_description']['cols']='20';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_selected_campaign_id_c.php

 // created: 2020-05-08 11:18:07
$dictionary['Lead']['fields']['selected_campaign_id_c']['duplicate_merge_dom_value']=0;
$dictionary['Lead']['fields']['selected_campaign_id_c']['labelValue']='Selected Campaign ID';
$dictionary['Lead']['fields']['selected_campaign_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['selected_campaign_id_c']['calculated']='1';
$dictionary['Lead']['fields']['selected_campaign_id_c']['formula']='related($campaign_leads,"promotion_id_c")';
$dictionary['Lead']['fields']['selected_campaign_id_c']['enforced']='1';
$dictionary['Lead']['fields']['selected_campaign_id_c']['dependency']='and(not(equal($join_date_c,"")),not(equal($product_rate_code_c,"")))';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_current_phi_c.php

 // created: 2020-05-08 11:20:14
$dictionary['Lead']['fields']['current_phi_c']['labelValue']='Policy Name';
$dictionary['Lead']['fields']['current_phi_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['current_phi_c']['enforced']='';
$dictionary['Lead']['fields']['current_phi_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_membership_converted_c.php

 // created: 2020-09-03 10:28:19
$dictionary['Lead']['fields']['membership_converted_c']['labelValue']='Membership Converted';
$dictionary['Lead']['fields']['membership_converted_c']['enforced']='';
$dictionary['Lead']['fields']['membership_converted_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_welcome_call_c.php

 // created: 2020-11-05 12:03:22
$dictionary['Lead']['fields']['welcome_call_c']['labelValue']='Welcome Call';
$dictionary['Lead']['fields']['welcome_call_c']['dependency']='';
$dictionary['Lead']['fields']['welcome_call_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_current_fund_c.php

 // created: 2021-02-23 18:21:14
$dictionary['Lead']['fields']['current_fund_c']['labelValue']='Current Fund';
$dictionary['Lead']['fields']['current_fund_c']['dependency']='';
$dictionary['Lead']['fields']['current_fund_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_middle_name_c.php

 // created: 2021-04-06 18:13:40
$dictionary['Lead']['fields']['middle_name_c']['labelValue']='Middle Name';
$dictionary['Lead']['fields']['middle_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['middle_name_c']['enforced']='';
$dictionary['Lead']['fields']['middle_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_authority_level_c.php

 // created: 2021-04-06 18:16:01
$dictionary['Lead']['fields']['authority_level_c']['labelValue']='Authority Level';
$dictionary['Lead']['fields']['authority_level_c']['dependency']='';
$dictionary['Lead']['fields']['authority_level_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_additional_authority_c.php

 // created: 2021-04-06 18:16:26
$dictionary['Lead']['fields']['additional_authority_c']['labelValue']='Additional Authority';
$dictionary['Lead']['fields']['additional_authority_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['additional_authority_c']['enforced']='';
$dictionary['Lead']['fields']['additional_authority_c']['dependency']='equal($authority_level_c,"Yes")';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_authority_relationship_c.php

 // created: 2021-04-06 18:16:46
$dictionary['Lead']['fields']['authority_relationship_c']['labelValue']='Authority Relationship';
$dictionary['Lead']['fields']['authority_relationship_c']['dependency']='equal($authority_level_c,"Yes")';
$dictionary['Lead']['fields']['authority_relationship_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_medicare_expiry_day_c.php

 // created: 2021-04-06 18:17:08
$dictionary['Lead']['fields']['medicare_expiry_day_c']['labelValue']='Medicare Expiry Day';
$dictionary['Lead']['fields']['medicare_expiry_day_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['medicare_expiry_day_c']['enforced']='';
$dictionary['Lead']['fields']['medicare_expiry_day_c']['dependency']='and(
equal($medicare_card_type_c,"Blue"),
greaterThan(strlen($medicarecardnumber_c),0),
or(equal($is_rebate_applicant_c,"yes"),isInList($rebate_tier_c,createList(4,1,2))
)
)';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_gender_c.php

 // created: 2021-05-11 17:37:26
$dictionary['Lead']['fields']['gender_c']['labelValue']='Gender';
$dictionary['Lead']['fields']['gender_c']['dependency']='';
$dictionary['Lead']['fields']['gender_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_reference_no_c.php

 // created: 2021-05-12 13:48:06
$dictionary['Lead']['fields']['reference_no_c']['labelValue']='Reference No';
$dictionary['Lead']['fields']['reference_no_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['reference_no_c']['enforced']='';
$dictionary['Lead']['fields']['reference_no_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_brand_select_c.php

 // created: 2021-06-15 18:52:30
$dictionary['Lead']['fields']['brand_select_c']['labelValue']='Brand';
$dictionary['Lead']['fields']['brand_select_c']['dependency']='';
$dictionary['Lead']['fields']['brand_select_c']['required_formula']='';
$dictionary['Lead']['fields']['brand_select_c']['readonly_formula']='';
$dictionary['Lead']['fields']['brand_select_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_salutation.php

 // created: 2021-06-15 18:53:22
$dictionary['Lead']['fields']['salutation']['default']='';
$dictionary['Lead']['fields']['salutation']['len']=100;
$dictionary['Lead']['fields']['salutation']['comments']='Contact salutation (e.g., Mr, Ms)';
$dictionary['Lead']['fields']['salutation']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['salutation']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['salutation']['merge_filter']='disabled';
$dictionary['Lead']['fields']['salutation']['calculated']=false;
$dictionary['Lead']['fields']['salutation']['dependency']=false;
$dictionary['Lead']['fields']['salutation']['hidemassupdate']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_is_rebate_applicant_c.php

 // created: 2021-07-26 12:09:22
$dictionary['Lead']['fields']['is_rebate_applicant_c']['labelValue']='Is Applicant claiming rebate?';
$dictionary['Lead']['fields']['is_rebate_applicant_c']['dependency']='';
$dictionary['Lead']['fields']['is_rebate_applicant_c']['required_formula']='';
$dictionary['Lead']['fields']['is_rebate_applicant_c']['readonly_formula']='';
$dictionary['Lead']['fields']['is_rebate_applicant_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_member_receive_info_list_c.php

 // created: 2021-08-06 16:44:13
$dictionary['Lead']['fields']['member_receive_info_list_c']['labelValue']='Information On';
$dictionary['Lead']['fields']['member_receive_info_list_c']['dependency']='and(isInList($elidgability_c,createList("1. Medical Practitioner")),
	equal($avant_member_c,"NonAv"),
	equal($become_member_receive_info_c,"Yes"))';
$dictionary['Lead']['fields']['member_receive_info_list_c']['required_formula']='';
$dictionary['Lead']['fields']['member_receive_info_list_c']['readonly_formula']='';
$dictionary['Lead']['fields']['member_receive_info_list_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_partner_receive_info_list_c.php

 // created: 2021-08-06 16:44:48
$dictionary['Lead']['fields']['partner_receive_info_list_c']['labelValue']='Information On (for Partner)';
$dictionary['Lead']['fields']['partner_receive_info_list_c']['dependency']='and(isInList($membership_class_c,createList("Cpl","Fam","FamX")),
equal($is_partner_avant_member_c,"No"),
equal($become_partner_receive_info_c,"Yes")
)';
$dictionary['Lead']['fields']['partner_receive_info_list_c']['required_formula']='';
$dictionary['Lead']['fields']['partner_receive_info_list_c']['readonly_formula']='';
$dictionary['Lead']['fields']['partner_receive_info_list_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_become_partner_receive_info_c.php

 // created: 2021-08-13 17:06:58
$dictionary['Lead']['fields']['become_partner_receive_info_c']['labelValue']='Would you like to receive information on becoming an Avant member (for Partner)?';
$dictionary['Lead']['fields']['become_partner_receive_info_c']['dependency']='and(isInList($membership_class_c,createList("Cpl","Fam","FamX")),
equal($is_partner_avant_member_c,"No"))';
$dictionary['Lead']['fields']['become_partner_receive_info_c']['required_formula']='';
$dictionary['Lead']['fields']['become_partner_receive_info_c']['readonly_formula']='';
$dictionary['Lead']['fields']['become_partner_receive_info_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_become_member_receive_info_c.php

 // created: 2021-08-13 17:07:25
$dictionary['Lead']['fields']['become_member_receive_info_c']['labelValue']='Would you like to receive information on becoming an Avant member?';
$dictionary['Lead']['fields']['become_member_receive_info_c']['dependency']='and(isInList($elidgability_c,createList("1. Medical Practitioner"))
,equal($avant_member_c,"NonAv"))';
$dictionary['Lead']['fields']['become_member_receive_info_c']['required_formula']='';
$dictionary['Lead']['fields']['become_member_receive_info_c']['readonly_formula']='';
$dictionary['Lead']['fields']['become_member_receive_info_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_avan_member_spouse_id_c.php

 // created: 2021-08-13 17:08:27
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['labelValue']='Avant Membership ID (Spouse)';
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['enforced']='';
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['dependency']='and(isInList($membership_class_c,createList("Cpl","Fam","FamX")),
equal($is_partner_avant_member_c,"Yes"))';
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['required_formula']='';
$dictionary['Lead']['fields']['avan_member_spouse_id_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_elidgability_c.php

 // created: 2021-09-28 14:58:41
$dictionary['Lead']['fields']['elidgability_c']['labelValue']='Eligibility';
$dictionary['Lead']['fields']['elidgability_c']['dependency']='';
$dictionary['Lead']['fields']['elidgability_c']['required_formula']='';
$dictionary['Lead']['fields']['elidgability_c']['readonly_formula']='';
$dictionary['Lead']['fields']['elidgability_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    '' => 
    array (
    ),
    'Main' => 
    array (
      0 => '',
      1 => '1. Medical Practitioner',
      2 => '2. Health Practitioner',
      3 => '3. Studying Medicine or Health',
      4 => '4. Registered for the AMC Exam',
      5 => '5. Employee of Hlth / Med Prac',
      6 => '6. Employee of an AMA',
      7 => '7. Employed by an association',
      8 => '8. Avant Employee',
      9 => '9. Family member of 1-8 above',
    ),
    'YDR2' => 
    array (
      0 => '',
      1 => 'AVINT',
      2 => 'AVRMO',
    ),
    'LEC' => 
    array (
      0 => '',
      1 => 'AVINT',
      2 => 'AVRMO',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_membernumber_c.php

 // created: 2021-09-30 14:02:08
$dictionary['Lead']['fields']['membernumber_c']['labelValue']='Member ID';
$dictionary['Lead']['fields']['membernumber_c']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1',
  'searchable' => true,
);
$dictionary['Lead']['fields']['membernumber_c']['enforced']='false';
$dictionary['Lead']['fields']['membernumber_c']['dependency']='';
$dictionary['Lead']['fields']['membernumber_c']['required_formula']='';
$dictionary['Lead']['fields']['membernumber_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_location_selection_c.php

 // created: 2021-10-08 15:32:14
$dictionary['Lead']['fields']['location_selection_c']['labelValue']='Location Selection';
$dictionary['Lead']['fields']['location_selection_c']['dependency']='';
$dictionary['Lead']['fields']['location_selection_c']['required_formula']='';
$dictionary['Lead']['fields']['location_selection_c']['readonly_formula']='';
$dictionary['Lead']['fields']['location_selection_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    'Main' => 
    array (
      0 => 'HOML',
    ),
    '' => 
    array (
    ),
    'YDR2' => 
    array (
      0 => 'YDR2',
    ),
    'LEC' => 
    array (
      0 => 'YDR2',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_site_selection_c.php

 // created: 2021-10-08 15:34:20
$dictionary['Lead']['fields']['site_selection_c']['labelValue']='Site Selection';
$dictionary['Lead']['fields']['site_selection_c']['dependency']='';
$dictionary['Lead']['fields']['site_selection_c']['required_formula']='';
$dictionary['Lead']['fields']['site_selection_c']['readonly_formula']='';
$dictionary['Lead']['fields']['site_selection_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    'Main' => 
    array (
      0 => 'Main',
    ),
    '' => 
    array (
    ),
    'YDR2' => 
    array (
      0 => 'YDR2',
    ),
    'LEC' => 
    array (
      0 => 'YDR2',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_anonymousip_c.php

 // created: 2021-10-21 14:21:56

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_do_not_call_reason_c.php

 // created: 2021-10-21 14:22:19

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_inferred_company_c.php

 // created: 2021-10-21 14:22:41

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_inferred_country_c.php

 // created: 2021-10-21 14:23:02

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_middle_name_c.php

 // created: 2021-10-21 14:23:20

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_rating_c.php

 // created: 2021-10-21 14:23:44

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_role_c.php

 // created: 2021-10-21 14:24:04

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_site_c.php

 // created: 2021-10-21 14:24:24

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_unsubscribed_c.php

 // created: 2021-10-21 14:24:42

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_unsubscribed_reason_c.php

 // created: 2021-10-21 14:24:59

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_unsubscribed_date_c.php

 // created: 2021-10-21 14:25:20

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_invalid_email_date_c.php

 // created: 2021-10-21 14:25:42

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_previous_healthfund_join_dat_c.php

 // created: 2021-10-28 17:39:26
$dictionary['Lead']['fields']['previous_healthfund_join_dat_c']['labelValue']='Previous Health Fund Join Date';
$dictionary['Lead']['fields']['previous_healthfund_join_dat_c']['enforced']='';
$dictionary['Lead']['fields']['previous_healthfund_join_dat_c']['dependency']='not(isInList($previous_healthfund_c,createList("None","")))';
$dictionary['Lead']['fields']['previous_healthfund_join_dat_c']['required_formula']='';
$dictionary['Lead']['fields']['previous_healthfund_join_dat_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_previous_healthfund_mem_id_c.php

 // created: 2021-10-28 17:39:43
$dictionary['Lead']['fields']['previous_healthfund_mem_id_c']['labelValue']='Previous Health Fund Membership ID';
$dictionary['Lead']['fields']['previous_healthfund_mem_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['previous_healthfund_mem_id_c']['enforced']='';
$dictionary['Lead']['fields']['previous_healthfund_mem_id_c']['dependency']='not(isInList($previous_healthfund_c,createList("None","")))';
$dictionary['Lead']['fields']['previous_healthfund_mem_id_c']['required_formula']='';
$dictionary['Lead']['fields']['previous_healthfund_mem_id_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_previous_healthfund_rate_cod_c.php

 // created: 2021-10-28 17:40:02
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['labelValue']='Previous Health Fund Rate Code';
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['enforced']='';
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['dependency']='not(isInList($previous_healthfund_c,createList("None","")))';
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['required_formula']='';
$dictionary['Lead']['fields']['previous_healthfund_rate_cod_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_have_claimed_c.php

 // created: 2021-12-14 08:46:37
$dictionary['Lead']['fields']['have_claimed_c']['labelValue']='Have Claimed?';
$dictionary['Lead']['fields']['have_claimed_c']['dependency']='isInList($brand_select_c,createList("LEC"))';
$dictionary['Lead']['fields']['have_claimed_c']['required_formula']='';
$dictionary['Lead']['fields']['have_claimed_c']['readonly_formula']='';
$dictionary['Lead']['fields']['have_claimed_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_have_oms_c.php

 // created: 2021-12-14 08:48:06
$dictionary['Lead']['fields']['have_oms_c']['labelValue']='Have OMS?';
$dictionary['Lead']['fields']['have_oms_c']['dependency']='isInList($brand_select_c,createList("LEC"))';
$dictionary['Lead']['fields']['have_oms_c']['required_formula']='';
$dictionary['Lead']['fields']['have_oms_c']['readonly_formula']='';
$dictionary['Lead']['fields']['have_oms_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mkto_delete_c.php

 // created: 2021-12-16 13:56:51
$dictionary['Lead']['fields']['mkto_delete_c']['labelValue']='Marketo Delete';
$dictionary['Lead']['fields']['mkto_delete_c']['enforced']='';
$dictionary['Lead']['fields']['mkto_delete_c']['dependency']='';
$dictionary['Lead']['fields']['mkto_delete_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_exclusive_restrict_c.php

 // created: 2022-02-14 14:50:49
$dictionary['Lead']['fields']['exclusive_restrict_c']['labelValue']='Exclusions/Restrictions';
$dictionary['Lead']['fields']['exclusive_restrict_c']['enforced']='';
$dictionary['Lead']['fields']['exclusive_restrict_c']['dependency']='';
$dictionary['Lead']['fields']['exclusive_restrict_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_rebate_gap_scheme_c.php

 // created: 2022-02-14 14:52:42
$dictionary['Lead']['fields']['rebate_gap_scheme_c']['labelValue']='Rebate';
$dictionary['Lead']['fields']['rebate_gap_scheme_c']['enforced']='';
$dictionary['Lead']['fields']['rebate_gap_scheme_c']['dependency']='';
$dictionary['Lead']['fields']['rebate_gap_scheme_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lhc_c.php

 // created: 2022-02-14 14:55:14
$dictionary['Lead']['fields']['lhc_c']['labelValue']='LHC';
$dictionary['Lead']['fields']['lhc_c']['enforced']='';
$dictionary['Lead']['fields']['lhc_c']['dependency']='';
$dictionary['Lead']['fields']['lhc_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_excess_c.php

 // created: 2022-02-14 14:56:30
$dictionary['Lead']['fields']['excess_c']['labelValue']='Excess Rules/Waiting Periods';
$dictionary['Lead']['fields']['excess_c']['enforced']='';
$dictionary['Lead']['fields']['excess_c']['dependency']='';
$dictionary['Lead']['fields']['excess_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_membership_class_c.php

 // created: 2022-03-31 21:27:07
$dictionary['Lead']['fields']['membership_class_c']['labelValue']='MemberShip Class';
$dictionary['Lead']['fields']['membership_class_c']['dependency']='';
$dictionary['Lead']['fields']['membership_class_c']['required_formula']='';
$dictionary['Lead']['fields']['membership_class_c']['readonly']='1';
$dictionary['Lead']['fields']['membership_class_c']['readonly_formula']='';
$dictionary['Lead']['fields']['membership_class_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    'Main' => 
    array (
      0 => '',
      1 => 'Sgl',
      2 => 'Cpl',
      3 => 'SPFam',
      4 => 'Fam',
      5 => 'FamX',
      6 => 'SPFaX',
      7 => 'FamD',
      8 => 'SPFaD',
    ),
    '' => 
    array (
    ),
    'YDR2' => 
    array (
      0 => '',
      1 => 'Sgl',
      2 => 'Cpl',
      3 => 'SPFam',
      4 => 'Fam',
      5 => 'FamX',
      6 => 'SPFaX',
      7 => 'FamD',
      8 => 'SPFaD',
    ),
    'LEC' => 
    array (
      0 => '',
      1 => 'Sgl',
      2 => 'Cpl',
      3 => 'SPFam',
      4 => 'Fam',
      5 => 'FamX',
      6 => 'SPFaX',
      7 => 'FamD',
      8 => 'SPFaD',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_send_save_for_later_c.php

 // created: 2022-05-19 18:50:47
$dictionary['Lead']['fields']['send_save_for_later_c']['labelValue']='Send Save for Later';
$dictionary['Lead']['fields']['send_save_for_later_c']['enforced']='';
$dictionary['Lead']['fields']['send_save_for_later_c']['dependency']='';
$dictionary['Lead']['fields']['send_save_for_later_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_next_email_reminder_for_send_c.php

 // created: 2022-05-19 18:51:53
$dictionary['Lead']['fields']['next_email_reminder_for_send_c']['labelValue']='Next Email Reminder for Send';
$dictionary['Lead']['fields']['next_email_reminder_for_send_c']['enforced']='';
$dictionary['Lead']['fields']['next_email_reminder_for_send_c']['dependency']='';
$dictionary['Lead']['fields']['next_email_reminder_for_send_c']['required_formula']='';
$dictionary['Lead']['fields']['next_email_reminder_for_send_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_next_email_reminder_for_two_c.php

 // created: 2022-05-19 18:52:49
$dictionary['Lead']['fields']['next_email_reminder_for_two_c']['labelValue']='Next Email Reminder for send two';
$dictionary['Lead']['fields']['next_email_reminder_for_two_c']['enforced']='';
$dictionary['Lead']['fields']['next_email_reminder_for_two_c']['dependency']='';
$dictionary['Lead']['fields']['next_email_reminder_for_two_c']['required_formula']='';
$dictionary['Lead']['fields']['next_email_reminder_for_two_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_reminder_application_maf_c.php

 // created: 2022-05-19 18:53:38
$dictionary['Lead']['fields']['reminder_application_maf_c']['labelValue']='Reminder Application MAF';
$dictionary['Lead']['fields']['reminder_application_maf_c']['enforced']='';
$dictionary['Lead']['fields']['reminder_application_maf_c']['dependency']='';
$dictionary['Lead']['fields']['reminder_application_maf_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_schedule_agent_call_c.php

 // created: 2022-05-19 18:54:30
$dictionary['Lead']['fields']['schedule_agent_call_c']['labelValue']='Schedule Agent Call';
$dictionary['Lead']['fields']['schedule_agent_call_c']['enforced']='';
$dictionary['Lead']['fields']['schedule_agent_call_c']['dependency']='';
$dictionary['Lead']['fields']['schedule_agent_call_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_reminder_14_days_c.php

 // created: 2022-05-19 18:55:16
$dictionary['Lead']['fields']['reminder_14_days_c']['labelValue']='Reminder 14 days';
$dictionary['Lead']['fields']['reminder_14_days_c']['enforced']='';
$dictionary['Lead']['fields']['reminder_14_days_c']['dependency']='';
$dictionary['Lead']['fields']['reminder_14_days_c']['required_formula']='';
$dictionary['Lead']['fields']['reminder_14_days_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_reminder_completed_c.php

 // created: 2022-05-19 19:08:46
$dictionary['Lead']['fields']['reminder_completed_c']['labelValue']='Reminder Completed';
$dictionary['Lead']['fields']['reminder_completed_c']['enforced']='';
$dictionary['Lead']['fields']['reminder_completed_c']['dependency']='';
$dictionary['Lead']['fields']['reminder_completed_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lead_source.php

 // created: 2022-06-03 08:41:01
$dictionary['Lead']['fields']['lead_source']['len']=100;
$dictionary['Lead']['fields']['lead_source']['required']=true;
$dictionary['Lead']['fields']['lead_source']['massupdate']=true;
$dictionary['Lead']['fields']['lead_source']['comments']='Lead source (ex: Web, print)';
$dictionary['Lead']['fields']['lead_source']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['lead_source']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['lead_source']['merge_filter']='disabled';
$dictionary['Lead']['fields']['lead_source']['calculated']=false;
$dictionary['Lead']['fields']['lead_source']['dependency']=false;
$dictionary['Lead']['fields']['lead_source']['default']='';
$dictionary['Lead']['fields']['lead_source']['options']='custom_lead_source_list';
$dictionary['Lead']['fields']['lead_source']['hidemassupdate']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_membership_person_fm_c.php

 // created: 2022-06-18 23:07:50
$dictionary['Lead']['fields']['membership_person_fm_c']['labelValue']='Membership Person Format';
$dictionary['Lead']['fields']['membership_person_fm_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['membership_person_fm_c']['enforced']='';
$dictionary['Lead']['fields']['membership_person_fm_c']['dependency']='equal($lead_type_c,"Upgrade")';
$dictionary['Lead']['fields']['membership_person_fm_c']['required_formula']='';
$dictionary['Lead']['fields']['membership_person_fm_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_sms_deliverability_status_c.php

 // created: 2022-07-16 17:50:43
$dictionary['Lead']['fields']['sms_deliverability_status_c']['labelValue']='SMS Deliverability Status';
$dictionary['Lead']['fields']['sms_deliverability_status_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['sms_deliverability_status_c']['enforced']='';
$dictionary['Lead']['fields']['sms_deliverability_status_c']['dependency']='';
$dictionary['Lead']['fields']['sms_deliverability_status_c']['required_formula']='';
$dictionary['Lead']['fields']['sms_deliverability_status_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_smsdeliverability_status_his_c.php

 // created: 2022-07-16 17:51:48
$dictionary['Lead']['fields']['smsdeliverability_status_his_c']['labelValue']='SMS Deliverability Status History';
$dictionary['Lead']['fields']['smsdeliverability_status_his_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['smsdeliverability_status_his_c']['enforced']='';
$dictionary['Lead']['fields']['smsdeliverability_status_his_c']['dependency']='';
$dictionary['Lead']['fields']['smsdeliverability_status_his_c']['required_formula']='';
$dictionary['Lead']['fields']['smsdeliverability_status_his_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_sms_mobile_phone_failed_c.php

 // created: 2022-07-16 17:53:05
$dictionary['Lead']['fields']['sms_mobile_phone_failed_c']['labelValue']='SMS Mobile Phone Failed';
$dictionary['Lead']['fields']['sms_mobile_phone_failed_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['sms_mobile_phone_failed_c']['enforced']='';
$dictionary['Lead']['fields']['sms_mobile_phone_failed_c']['dependency']='';
$dictionary['Lead']['fields']['sms_mobile_phone_failed_c']['required_formula']='';
$dictionary['Lead']['fields']['sms_mobile_phone_failed_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_sms_mobile_phone_failed_reas_c.php

 // created: 2022-07-16 17:54:04
$dictionary['Lead']['fields']['sms_mobile_phone_failed_reas_c']['labelValue']='SMS Mobile Phone Failed Reason';
$dictionary['Lead']['fields']['sms_mobile_phone_failed_reas_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['sms_mobile_phone_failed_reas_c']['enforced']='';
$dictionary['Lead']['fields']['sms_mobile_phone_failed_reas_c']['dependency']='';
$dictionary['Lead']['fields']['sms_mobile_phone_failed_reas_c']['required_formula']='';
$dictionary['Lead']['fields']['sms_mobile_phone_failed_reas_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_sms_opt_out_c.php

 // created: 2022-07-16 17:55:25
$dictionary['Lead']['fields']['sms_opt_out_c']['labelValue']='SMS Opt Out';
$dictionary['Lead']['fields']['sms_opt_out_c']['enforced']='';
$dictionary['Lead']['fields']['sms_opt_out_c']['dependency']='';
$dictionary['Lead']['fields']['sms_opt_out_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_sms_response_c.php

 // created: 2022-07-16 17:56:09
$dictionary['Lead']['fields']['sms_response_c']['labelValue']='SMS Response ';
$dictionary['Lead']['fields']['sms_response_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['sms_response_c']['enforced']='';
$dictionary['Lead']['fields']['sms_response_c']['dependency']='';
$dictionary['Lead']['fields']['sms_response_c']['required_formula']='';
$dictionary['Lead']['fields']['sms_response_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_sms_response_history_c.php

 // created: 2022-07-16 17:56:54
$dictionary['Lead']['fields']['sms_response_history_c']['labelValue']='SMS Response History';
$dictionary['Lead']['fields']['sms_response_history_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['sms_response_history_c']['enforced']='';
$dictionary['Lead']['fields']['sms_response_history_c']['dependency']='';
$dictionary['Lead']['fields']['sms_response_history_c']['required_formula']='';
$dictionary['Lead']['fields']['sms_response_history_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_membership_upgrade_email_c.php

 // created: 2022-08-09 16:49:15
$dictionary['Lead']['fields']['membership_upgrade_email_c']['labelValue']='Membership Upgrade Email Text';
$dictionary['Lead']['fields']['membership_upgrade_email_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['membership_upgrade_email_c']['enforced']='';
$dictionary['Lead']['fields']['membership_upgrade_email_c']['dependency']='equal($lead_type_c,"Upgrade")';
$dictionary['Lead']['fields']['membership_upgrade_email_c']['required_formula']='';
$dictionary['Lead']['fields']['membership_upgrade_email_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_membership_upgrade_document_c.php

 // created: 2022-08-09 16:49:54
$dictionary['Lead']['fields']['membership_upgrade_document_c']['labelValue']='Membership Upgrade Document Text';
$dictionary['Lead']['fields']['membership_upgrade_document_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['membership_upgrade_document_c']['enforced']='false';
$dictionary['Lead']['fields']['membership_upgrade_document_c']['dependency']='equal($lead_type_c,"Upgrade")';
$dictionary['Lead']['fields']['membership_upgrade_document_c']['required_formula']='';
$dictionary['Lead']['fields']['membership_upgrade_document_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_badge_brand_c.php

 // created: 2022-05-19 14:13:58
$dictionary['Lead']['fields']['badge_brand_c']['labelValue']='Badge';
$dictionary['Lead']['fields']['badge_brand_c']['enforced']='';
$dictionary['Lead']['fields']['badge_brand_c']['dependency']='';
$dictionary['Lead']['fields']['badge_brand_c']['required_formula']='';
$dictionary['Lead']['fields']['badge_brand_c']['readonly']='1';
$dictionary['Lead']['fields']['badge_brand_c']['readonly_formula']='';
$dictionary['Lead']['fields']['badge_brand_c']['visibility_grid']='';
$dictionary['Lead']['fields']['badge_brand_c']['icon_height']='50';
$dictionary['Lead']['fields']['badge_brand_c']['icon_width']='50';
$dictionary['Lead']['fields']['badge_brand_c']['icons']=array (
  0 => 'undefined',
  'Main' => 'DHF_Logo_small.png.png',
  'YDR2' => 'ydr2_logo_image.png.png',
  'LEC' => 'LEC.png.png',
  'REHC' => 'logo-pink-blue.png.png',
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_other_reason_c.php

 // created: 2019-07-10 14:10:21
$dictionary['Lead']['fields']['other_reason_c']['labelValue']='Other Reason';
$dictionary['Lead']['fields']['other_reason_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['other_reason_c']['enforced']='';
$dictionary['Lead']['fields']['other_reason_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_main_member_first_name_c.php

 // created: 2020-08-11 00:32:58
$dictionary['Lead']['fields']['main_member_first_name_c']['labelValue']='Main Member First Name';
$dictionary['Lead']['fields']['main_member_first_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['main_member_first_name_c']['enforced']='';
$dictionary['Lead']['fields']['main_member_first_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_previous_fund_transfer_c.php

 // created: 2022-09-19 10:41:14
$dictionary['Lead']['fields']['previous_fund_transfer_c']['labelValue']='Previous Fund Transfer';
$dictionary['Lead']['fields']['previous_fund_transfer_c']['dependency']='not(isInList($previous_healthfund_c,createList("None","")))';
$dictionary['Lead']['fields']['previous_fund_transfer_c']['required_formula']='';
$dictionary['Lead']['fields']['previous_fund_transfer_c']['readonly_formula']='';
$dictionary['Lead']['fields']['previous_fund_transfer_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_email.php

 // created: 2022-09-27 12:17:26
$dictionary['Lead']['fields']['email']['len']='100';
$dictionary['Lead']['fields']['email']['massupdate']=false;
$dictionary['Lead']['fields']['email']['hidemassupdate']=false;
$dictionary['Lead']['fields']['email']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['email']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['email']['merge_filter']='disabled';
$dictionary['Lead']['fields']['email']['full_text_search']=array (
  'enabled' => true,
  'boost' => '2',
  'searchable' => true,
);
$dictionary['Lead']['fields']['email']['calculated']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/to_include_middle_name_in_name.php


$dictionary['Lead']['fields']['name']['fields']=array('first_name', 'middle_name_c' , 'last_name', 'salutation', 'title');
// $dictionary['Lead']['fields']['name']['db_concat_fields']=array(0=>'first_name', 1=>'middle_name_c', 2=>'last_name');
$dictionary['Lead']['fields']['middle_name_c']['unified_search']=true;

$dictionary['Lead']['fields']['full_name']['fields']=array('first_name', 'middle_name_c' , 'last_name', 'salutation', 'title');
// $dictionary['Lead']['fields']['full_name']['db_concat_fields']=array(0=>'first_name', 1=>'middle_name_c', 2=>'last_name');

$dictionary['Lead']['name_format_map']= array(
        'f' => 'first_name',
		'm' => 'middle_name_c',
        'l' => 'last_name',
        's' => 'salutation',
        't' => 'title',
    );





?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_user_id_c.php

 // created: 2022-11-11 23:41:35

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_sold_by_c.php

 // created: 2022-11-11 23:41:35
$dictionary['Lead']['fields']['sold_by_c']['labelValue']='Sold by';
$dictionary['Lead']['fields']['sold_by_c']['dependency']='';
$dictionary['Lead']['fields']['sold_by_c']['required_formula']='';
$dictionary['Lead']['fields']['sold_by_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_pr_citizen_c.php

 // created: 2023-01-12 09:05:20
$dictionary['Lead']['fields']['pr_citizen_c']['labelValue']='PR /  Citizen';
$dictionary['Lead']['fields']['pr_citizen_c']['enforced']='';
$dictionary['Lead']['fields']['pr_citizen_c']['dependency']='';
$dictionary['Lead']['fields']['pr_citizen_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_avant_member_id_c.php

 // created: 2023-04-11 15:27:09
$dictionary['Lead']['fields']['avant_member_id_c']['labelValue']='Avant Membership ID';
$dictionary['Lead']['fields']['avant_member_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['avant_member_id_c']['enforced']='';
$dictionary['Lead']['fields']['avant_member_id_c']['dependency']='or(equal($avant_member_c,"AvMem"),equal($brand_select_c,"YDR2"),equal($brand_select_c,"LEC"))';
$dictionary['Lead']['fields']['avant_member_id_c']['required_formula']='';
$dictionary['Lead']['fields']['avant_member_id_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_eligilibilty_detail_c.php

 // created: 2023-08-07 07:39:10
$dictionary['Lead']['fields']['eligilibilty_detail_c']['labelValue']='Eligilibilty Detail';
$dictionary['Lead']['fields']['eligilibilty_detail_c']['dependency']='';
$dictionary['Lead']['fields']['eligilibilty_detail_c']['required_formula']='';
$dictionary['Lead']['fields']['eligilibilty_detail_c']['readonly_formula']='';
$dictionary['Lead']['fields']['eligilibilty_detail_c']['visibility_grid']=array (
  'trigger' => 'elidgability_c',
  'values' => 
  array (
    '1. Medical Practitioner' => 
    array (
      0 => '',
      1 => 'CMO',
      2 => 'General Practitioner',
      3 => 'Intern',
      4 => 'Other',
      5 => 'Registrar',
      6 => 'Resident',
      7 => 'Retired Doctor',
      8 => 'Specialist',
    ),
    '2. Health Practitioner' => 
    array (
      0 => '',
      1 => 'Dental',
      2 => 'Medical Radiation',
      3 => 'Occupational Therapy',
      4 => 'Optometry',
      5 => 'Physiotherapy',
      6 => 'Psychology',
    ),
    '3. Studying Medicine or Health' => 
    array (
      0 => '',
      1 => 'Dental',
      2 => 'Medical Radiation',
      3 => 'Medicine',
      4 => 'Occupational Therapy',
      5 => 'Optometry',
      6 => 'Physiotherapy',
      7 => 'Psychology',
    ),
    '4. Registered for the AMC Exam' => 
    array (
      0 => '',
      1 => 'AMC Exams',
    ),
    '5. Employee of Hlth / Med Prac' => 
    array (
      0 => '',
      1 => 'Health Practitioner',
      2 => 'Medical Pracitioner',
    ),
    '6. Employee of an AMA' => 
    array (
      0 => '',
      1 => 'Employee of an AMA',
    ),
    '7. Employed by an association' => 
    array (
      0 => '',
      1 => 'Employed by an association',
    ),
    '8. Avant Employee' => 
    array (
      0 => '',
      1 => 'Avant Employee',
    ),
    '9. Family member of 1-8 above' => 
    array (
      0 => '',
      1 => 'Spouse or partner',
      2 => 'Adult child',
      3 => 'Dependent child',
      4 => 'Siblings',
      5 => 'Parents',
      6 => 'Grandchildren',
      7 => 'Nieces and nephews',
    ),
    '' => 
    array (
    ),
    'AVINT' => 
    array (
      0 => '',
      1 => 'Avant Intern',
    ),
    'AVRMO' => 
    array (
      0 => '',
      1 => 'Avant RMO',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_selected_campaign_dropdown_c.php

 // created: 2023-08-31 10:05:15
$dictionary['Lead']['fields']['selected_campaign_dropdown_c']['labelValue']='Selected Campaign Dropdown';
$dictionary['Lead']['fields']['selected_campaign_dropdown_c']['dependency']='and(not(equal($join_date_c,"")),not(equal($product_rate_code_c,"")))';
$dictionary['Lead']['fields']['selected_campaign_dropdown_c']['required_formula']='';
$dictionary['Lead']['fields']['selected_campaign_dropdown_c']['readonly']='1';
$dictionary['Lead']['fields']['selected_campaign_dropdown_c']['readonly_formula']='';
$dictionary['Lead']['fields']['selected_campaign_dropdown_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/rebate_tier_text.php

/*
 *CASE 36521: Rebate income threshold is displaying incorrectly
 */

$dictionary["Lead"]["fields"]['rebate_tier_text'] = array(
  'name' => 'rebate_tier_text',
  'vname' => 'LBL_REBATE_TIER',
  'type' => 'text',
  'help' => '',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => '1',
  'audited' => true,
  'reportable' => true,
  'readonly' => true,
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
);
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_rebate_tier_c.php

 // created: 2023-10-26 21:30:29
$dictionary['Lead']['fields']['rebate_tier_c']['labelValue']='Rebate Tier';
$dictionary['Lead']['fields']['rebate_tier_c']['dependency']='';
$dictionary['Lead']['fields']['rebate_tier_c']['required_formula']='';
$dictionary['Lead']['fields']['rebate_tier_c']['readonly']='1';
$dictionary['Lead']['fields']['rebate_tier_c']['readonly_formula']='';
$dictionary['Lead']['fields']['rebate_tier_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_oms_registration_c.php

$dictionary["Lead"]["fields"]["oms_registration_c"] = array(
    'required' => false,
    'name' => 'oms_registration_c',
    'vname' => 'LBL_OMS_REGISTRATION',
    'type' => 'bool',
    'massupdate' => true,
    'no_default' => false,
    'help' => 'Explain how the member sets this up',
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

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/user_interface_migrate_fields.php

$dictionary['Lead']['fields']['reason_for_call_c'] = array (
  'required' => false,
  'name' => 'reason_for_call_c',
  'vname' => 'LBL_REASON_FOR_CALL',
  'type' => 'enum',
  'massupdate' => true,
  'no_default' => false,
  'default' => NULL,
  'help' => 'Why have they called DHF?',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => 1,
  'audited' => true,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'calculated' => false,
  'len' => 100,
  'options' => 'ReasonForCall',
  'size' => '20',
);
$dictionary["Lead"]["fields"]["important_services_c"] = array(
    'required' => false,
    'readonly' => false,
    'name' => 'important_services_c',
    'vname' => 'LBL_IMPORTANT_SERVICES',
    'type' => 'multienum',
    'isMultiSelect' => true,
    'options' => 'Important_Services',
    'massupdate' => true,
    'no_default' => false,
    'help' => 'Speak to the important services',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'default' => '^^',
    'calculated' => false,
    'size' => '20',
);
$dictionary["Lead"]["fields"]["decision_date_c"] = array(
    'required' => false,
    'name' => 'decision_date_c',
    'vname' => 'LBL_DECISION_DATE',
    'type' => 'date',
    'massupdate' => true,
    'no_default' => false,
    'help' => 'When are they thinking of having a decision by?',
    'importable' => 'false',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'default' => '',
);
// $dictionary["Lead"]["fields"]["agent_lead_score_c"] = array(
//   'required' => false,
//   'readonly' => false,
//   'name' => 'agent_lead_score_c',
//   'vname' => 'LBL_AGENT_LEAD_SCORE_C',
//   'type' => 'HighLightfield',
//   'massupdate' => false,
//   'hidemassupdate' => false,
//   'no_default' => false,
//   'comments' => '',
//   'help' => 'What is the likelihood of the prospect joining?',
//   'importable' => 'true',
//   'duplicate_merge' => 'enabled',
//   'duplicate_merge_dom_value' => 1,
//   'audited' => false,
//   'reportable' => true,
//   'unified_search' => false,
//   'merge_filter' => 'disabled',
//   'pii' => false,
//   'calculated' => false,
//   'len' => 100,
//   'size' => '20',
//   'options' => 'agent_priority_list',
//   'default' => NULL,
//   'dbType' => 'varchar',
// );
$dictionary["Lead"]["fields"]["rebate_script_c"] = array(
  'labelValue' => 'Rebate Script',
  'dependency' => '',
  'required_formula' => '',
  'readonly' => '1',
  'readonly_formula' => '',
  'required' => false,
//  'source' => 'non-db',
  'name' => 'rebate_script_c',
  'vname' => 'LBL_REBATE_SCRIPT',
  'type' => 'html',
  'massupdate' => false,
  'hidemassupdate' => false,
  'no_default' => false,
  'comments' => '',
  'help' => 'Read if claiming the rebate',
  'importable' => 'false',
  'duplicate_merge' => 'disabled',
  'duplicate_merge_dom_value' => 0,
  'audited' => false,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'calculated' => false,
  'default_value' => '<p><span style="font-family:arial, helvetica, sans-serif;"><em>Exact wording:</em> <strong>The information provided by you will be used to complete an application to receive the Australian Government Rebate on Private Health Insurance.</strong></span></p>
<p><span><strong>1) Can you confirm this policy is for yourself (and for your partner/family)?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Complete application process and re-quote without rebate reduction.</span></p>
<p><span>EXACT WORDING: (If No read statement): Applicants not covered by the policy cannot claim the Australian Government Rebate on Private Health Insurance (excluding child only policies) and employers and trustees of organizations cannot claim the Australian Government Rebate on Private Health Insurance on policies paid on behalf of employees.</span></p>
<p><span><strong>2)</strong> <strong>Are all people on the policy eligible for Medicare?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Persons not covered by Medicare cannot join the fund.</span></p>
<p><span>Personal details of all other persons are recorded on the new-join application.</span></p>
<div><span>If rebate process is standalone - Agent will need to obtain other persons details covered;Person One DOB&gt;</span></div>
<div> </div>
<div>
<p><span><strong>3) </strong><strong>What is your full name as its shown on your Medicare card? </strong>(Name printed on Medicare card).</span></p>
<div>
<p><span>If rebate process is standalone<strong> - </strong>Agent to confirm below;</span></p>
<p><span>-Medicare Card number and Valid to date</span></p>
<p><span>-Permanent home address and/or Postal address</span></p>
<p><span>-Date of birth</span></p>
<p><span>-Gender</span></p>
<p><span><strong><strong>4)  From what date would you like the premium reduction to commence? </strong>(This can be the start date of the policy).</strong></span></p>
<p><span><strong><span><strong>5) Do you declare that the information you have provided is complete and correct?  Do you understand that giving false or misleading information is a serious offence? </strong>(Please state clearly yes or no)</span></strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Agent to advise the application cannot be finalised without completing declaration. Agent to complete application process and re-quote without rebate reduction.</span></p>
<p><span><span> </span><span><strong>6)</strong> <strong>Privacy and your personal information:</strong></span></span></p>
<div>
<p><span><strong>The privacy and security of your personal information is important to us, and is protected by law. We need to collect this information so we can process and manage your applications and payments, and provide services to you. We only share your information with other parties where you have agreed, or where law allows or requires it. For more information, go to <a class="external-link" href="http://servicesaustralia.gov.au/privacy">servicesaustralia.gov.au/privacy</a></strong></span></p>
</div>
</div>
</div>',
      'default' => '<p><span style="font-family:arial, helvetica, sans-serif;"><em>Exact wording:</em> <strong>The information provided by you will be used to complete an application to receive the Australian Government Rebate on Private Health Insurance.</strong></span></p>
<p><span><strong>1) Can you confirm this policy is for yourself (and for your partner/family)?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Complete application process and re-quote without rebate reduction.</span></p>
<p><span>EXACT WORDING: (If No read statement): Applicants not covered by the policy cannot claim the Australian Government Rebate on Private Health Insurance (excluding child only policies) and employers and trustees of organizations cannot claim the Australian Government Rebate on Private Health Insurance on policies paid on behalf of employees.</span></p>
<p><span><strong>2)</strong> <strong>Are all people on the policy eligible for Medicare?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Persons not covered by Medicare cannot join the fund.</span></p>
<p><span>Personal details of all other persons are recorded on the new-join application.</span></p>
<div><span>If rebate process is standalone - Agent will need to obtain other persons details covered;Person One DOB&gt;</span></div>
<div> </div>
<div>
<p><span><strong>3) </strong><strong>What is your full name as its shown on your Medicare card? </strong>(Name printed on Medicare card).</span></p>
<div>
<p><span>If rebate process is standalone<strong> - </strong>Agent to confirm below;</span></p>
<p><span>-Medicare Card number and Valid to date</span></p>
<p><span>-Permanent home address and/or Postal address</span></p>
<p><span>-Date of birth</span></p>
<p><span>-Gender</span></p>
<p><span><strong><strong>4)  From what date would you like the premium reduction to commence? </strong>(This can be the start date of the policy).</strong></span></p>
<p><span><strong><span><strong>5) Do you declare that the information you have provided is complete and correct?  Do you understand that giving false or misleading information is a serious offence? </strong>(Please state clearly yes or no)</span></strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Agent to advise the application cannot be finalised without completing declaration. Agent to complete application process and re-quote without rebate reduction.</span></p>
<p><span><span> </span><span><strong>6)</strong> <strong>Privacy and your personal information:</strong></span></span></p>
<div>
<p><span><strong>The privacy and security of your personal information is important to us, and is protected by law. We need to collect this information so we can process and manage your applications and payments, and provide services to you. We only share your information with other parties where you have agreed, or where law allows or requires it. For more information, go to <a class="external-link" href="http://servicesaustralia.gov.au/privacy">servicesaustralia.gov.au/privacy</a></strong></span></p>
</div>
</div>
</div>',
  'dbType' => 'text',
);

$dictionary["Lead"]["fields"]["claiming_process_c"] = array(
    'required' => false,
    'name' => 'claiming_process_c',
    'vname' => 'LBL_CLAIMING_PROCESS',
    'type' => 'bool',
    'massupdate' => true,
    'no_default' => false,
    'help' => 'Explain to the prospect how to lodge claims',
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
$dictionary["Lead"]["fields"]["oms_registration_c"] = array(
    'required' => false,
    'name' => 'oms_registration_c',
    'vname' => 'LBL_OMS_REGISTRATION',
    'type' => 'bool',
    'massupdate' => true,
    'no_default' => false,
    'help' => 'Explain how the member sets this up',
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

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_contact_us_notes_c.php

 // created: 2023-11-15 20:03:26
$dictionary['Lead']['fields']['contact_us_notes_c']['labelValue']='Contact us Notes';
$dictionary['Lead']['fields']['contact_us_notes_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['contact_us_notes_c']['enforced']='';
$dictionary['Lead']['fields']['contact_us_notes_c']['dependency']='';
$dictionary['Lead']['fields']['contact_us_notes_c']['required_formula']='';
$dictionary['Lead']['fields']['contact_us_notes_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_cover_notes_c.php

 // created: 2023-11-15 20:03:46
$dictionary['Lead']['fields']['cover_notes_c']['labelValue']='Cover notes';
$dictionary['Lead']['fields']['cover_notes_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['cover_notes_c']['enforced']='';
$dictionary['Lead']['fields']['cover_notes_c']['dependency']='';
$dictionary['Lead']['fields']['cover_notes_c']['required_formula']='';
$dictionary['Lead']['fields']['cover_notes_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_colling_off_c.php

 // created: 2023-11-15 20:04:06
$dictionary['Lead']['fields']['colling_off_c']['labelValue']='Cooling off';
$dictionary['Lead']['fields']['colling_off_c']['enforced']='';
$dictionary['Lead']['fields']['colling_off_c']['dependency']='';
$dictionary['Lead']['fields']['colling_off_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_important_services_c.php

 // created: 2023-11-15 20:38:07
$dictionary['Lead']['fields']['important_services_c']['hidemassupdate']=false;
$dictionary['Lead']['fields']['important_services_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_reason_for_call_c.php

 // created: 2023-11-15 20:38:44
$dictionary['Lead']['fields']['reason_for_call_c']['hidemassupdate']=false;
$dictionary['Lead']['fields']['reason_for_call_c']['dependency']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_referred_by_existing_member_c.php

 // created: 2023-11-29 19:09:11
$dictionary['Lead']['fields']['referred_by_existing_member_c']['labelValue']='Have you been referred by an existing member as part of our ‘Refer a Friend’ promotion?';
$dictionary['Lead']['fields']['referred_by_existing_member_c']['enforced']='';
$dictionary['Lead']['fields']['referred_by_existing_member_c']['dependency']='and(and(not(equal($join_date_c,"")),not(equal($product_rate_code_c,""))),not(isInList($brand_select_c,createList("YDR2","LEC"))))';
$dictionary['Lead']['fields']['referred_by_existing_member_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_since_31st_age_c.php

 // created: 2024-01-29 19:23:27
$dictionary['Lead']['fields']['since_31st_age_c']['labelValue']='Have you had continuous private hospital cover since your 31st Birthday?';
$dictionary['Lead']['fields']['since_31st_age_c']['dependency']='';
$dictionary['Lead']['fields']['since_31st_age_c']['required_formula']='';
$dictionary['Lead']['fields']['since_31st_age_c']['readonly_formula']='';
$dictionary['Lead']['fields']['since_31st_age_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_medicarecardnumber_c.php

 // created: 2024-02-27 18:28:15
$dictionary['Lead']['fields']['medicarecardnumber_c']['labelValue']='Medicare Card Number';
$dictionary['Lead']['fields']['medicarecardnumber_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['medicarecardnumber_c']['formula']='equal($is_rebate_applicant_c,"yes")';
$dictionary['Lead']['fields']['medicarecardnumber_c']['enforced']='false';
$dictionary['Lead']['fields']['medicarecardnumber_c']['required_formula']='equal($is_rebate_applicant_c,"yes")';
$dictionary['Lead']['fields']['medicarecardnumber_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ancillary_setcode_c.php

 // created: 2024-02-14 20:39:59
$dictionary['Lead']['fields']['ancillary_setcode_c']['labelValue']='Extras Cover ';
$dictionary['Lead']['fields']['ancillary_setcode_c']['dependency']='';
$dictionary['Lead']['fields']['ancillary_setcode_c']['required_formula']='';
$dictionary['Lead']['fields']['ancillary_setcode_c']['readonly']='1';
$dictionary['Lead']['fields']['ancillary_setcode_c']['readonly_formula']='';
$dictionary['Lead']['fields']['ancillary_setcode_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    'Main' => 
    array (
      0 => '',
      1 => 'T',
      2 => 'E',
      3 => 'B',
    ),
    '' => 
    array (
    ),
    'YDR2' => 
    array (
      0 => '',
      1 => 'T',
      2 => 'E',
      3 => 'B',
    ),
    'LEC' => 
    array (
      0 => '',
      1 => 'T',
      2 => 'E',
      3 => 'B',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_frequency_c.php

 // created: 2024-02-15 13:03:52
$dictionary['Lead']['fields']['frequency_c']['labelValue']='Payment Frequency';
$dictionary['Lead']['fields']['frequency_c']['dependency']='';
$dictionary['Lead']['fields']['frequency_c']['required_formula']='';
$dictionary['Lead']['fields']['frequency_c']['readonly']='1';
$dictionary['Lead']['fields']['frequency_c']['readonly_formula']='';
$dictionary['Lead']['fields']['frequency_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    'Main' => 
    array (
      0 => '',
      1 => 'Monthly',
      2 => 'Quarterly',
      3 => 'SixMonthly',
      4 => 'Yearly',
    ),
    '' => 
    array (
    ),
    'YDR2' => 
    array (
      0 => '',
      1 => 'Monthly',
      2 => 'Quarterly',
      3 => 'SixMonthly',
      4 => 'Yearly',
    ),
    'LEC' => 
    array (
      0 => '',
      1 => 'Monthly',
      2 => 'Quarterly',
      3 => 'SixMonthly',
      4 => 'Yearly',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_avant_employee_number_c.php

 // created: 2024-03-01 15:28:48
$dictionary['Lead']['fields']['avant_employee_number_c']['name']='avant_employee_number_c';
$dictionary['Lead']['fields']['avant_employee_number_c']['vname']='LBL_AVANT_EMPLOYEE_NUMBER';
$dictionary['Lead']['fields']['avant_employee_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['avant_employee_number_c']['dependency']='and(isInList($elidgability_c,createList("8. Avant Employee")),
equal($eligilibilty_detail_c,"Avant Employee"))';
$dictionary['Lead']['fields']['avant_employee_number_c']['required']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['readonly']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['source']='custom_fields';
$dictionary['Lead']['fields']['avant_employee_number_c']['type']='varchar';
$dictionary['Lead']['fields']['avant_employee_number_c']['massupdate']=true;
$dictionary['Lead']['fields']['avant_employee_number_c']['hidemassupdate']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['no_default']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['comments']='';
$dictionary['Lead']['fields']['avant_employee_number_c']['help']='';
$dictionary['Lead']['fields']['avant_employee_number_c']['importable']='true';
$dictionary['Lead']['fields']['avant_employee_number_c']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['avant_employee_number_c']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['avant_employee_number_c']['audited']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['reportable']=true;
$dictionary['Lead']['fields']['avant_employee_number_c']['unified_search']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['merge_filter']='disabled';
$dictionary['Lead']['fields']['avant_employee_number_c']['pii']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['calculated']=false;
$dictionary['Lead']['fields']['avant_employee_number_c']['len']='255';
$dictionary['Lead']['fields']['avant_employee_number_c']['size']='20';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/save_for_later_link.php


$dictionary['Lead']['fields']['save_for_later_link'] = array(
  'labelValue' => 'Save for Later Link',
  'studio' => false,
  'dependency' => '',
  'required_formula' => '',
  'readonly' => '1',
  'readonly_formula' => '',
  'required' => false,
  'source' => 'non-db',
  'name' => 'save_for_later_link',
  'vname' => 'Save for Later Link',
  'type' => 'text',
  'massupdate' => false,
  'hidemassupdate' => false,
  'no_default' => false,
  'comments' => '',
  'help' => 'Field to add save for later link in email templates',
  'importable' => 'false',
  'duplicate_merge' => 'disabled',
  'duplicate_merge_dom_value' => 0,
  'audited' => false,
  'reportable' => false,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'calculated' => false,
);

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_card_expiry_month_c.php

 // created: 2024-03-07 19:06:35
$dictionary['Lead']['fields']['credit_card_expiry_month_c']['labelValue']='Credit Card Expiry Month';
$dictionary['Lead']['fields']['credit_card_expiry_month_c']['dependency']='';
$dictionary['Lead']['fields']['credit_card_expiry_month_c']['required_formula']='';
$dictionary['Lead']['fields']['credit_card_expiry_month_c']['readonly_formula']='';
$dictionary['Lead']['fields']['credit_card_expiry_month_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_card_expiry_year_c.php

 // created: 2024-03-07 19:07:07
$dictionary['Lead']['fields']['credit_card_expiry_year_c']['labelValue']='Credit Card Expiry Year';
$dictionary['Lead']['fields']['credit_card_expiry_year_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['credit_card_expiry_year_c']['enforced']='';
$dictionary['Lead']['fields']['credit_card_expiry_year_c']['dependency']='';
$dictionary['Lead']['fields']['credit_card_expiry_year_c']['required_formula']='';
$dictionary['Lead']['fields']['credit_card_expiry_year_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_credit_card_no_c.php

 // created: 2024-03-07 19:07:38
$dictionary['Lead']['fields']['credit_card_no_c']['labelValue']='Credit Card No';
$dictionary['Lead']['fields']['credit_card_no_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['credit_card_no_c']['enforced']='';
$dictionary['Lead']['fields']['credit_card_no_c']['dependency']='';
$dictionary['Lead']['fields']['credit_card_no_c']['required_formula']='';
$dictionary['Lead']['fields']['credit_card_no_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_date_of_event_c.php

 // created: 2024-03-07 19:07:58
$dictionary['Lead']['fields']['date_of_event_c']['labelValue']='Date Of Event';
$dictionary['Lead']['fields']['date_of_event_c']['enforced']='';
$dictionary['Lead']['fields']['date_of_event_c']['dependency']='equal($lead_source,"Conference")';
$dictionary['Lead']['fields']['date_of_event_c']['required_formula']='';
$dictionary['Lead']['fields']['date_of_event_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_lead_type_c.php

 // created: 2024-03-07 19:17:02
$dictionary['Lead']['fields']['lead_type_c']['labelValue']='Lead Type';
$dictionary['Lead']['fields']['lead_type_c']['dependency']='';
$dictionary['Lead']['fields']['lead_type_c']['required_formula']='';
$dictionary['Lead']['fields']['lead_type_c']['readonly_formula']='';
$dictionary['Lead']['fields']['lead_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_rebate_script2_c.php

 // created: 2024-01-31 07:58:15
$dictionary['Lead']['fields']['rebate_script2_c']['labelValue']='Rebate Script Cont';
$dictionary['Lead']['fields']['rebate_script2_c']['dependency']='equal($is_rebate_applicant_c,"yes")';
$dictionary['Lead']['fields']['rebate_script2_c']['required_formula']='';
$dictionary['Lead']['fields']['rebate_script2_c']['readonly']='1';
$dictionary['Lead']['fields']['rebate_script2_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_rebate_script_c.php

 // created: 2024-02-16 18:00:43
$dictionary['Lead']['fields']['rebate_script_c']['default_value']='<p><span style="font-family:arial, helvetica, sans-serif;"><em>Exact wording:</em> <strong>The information provided by you will be used to complete an application to receive the Australian Government Rebate on Private Health Insurance.</strong></span></p>
<p><span><strong>1) Can you confirm this policy is for yourself (and for your partner/family)?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Complete application process and re-quote without rebate reduction.</span></p>
<p><span>EXACT WORDING: (If No read statement): Applicants not covered by the policy cannot claim the Australian Government Rebate on Private Health Insurance (excluding child only policies) and employers and trustees of organizations cannot claim the Australian Government Rebate on Private Health Insurance on policies paid on behalf of employees.</span></p>
<p><span><strong>2)</strong> <strong>Are all people on the policy eligible for Medicare?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Persons not covered by Medicare cannot join the fund.</span></p>
<p><span>Personal details of all other persons are recorded on the new-join application.</span></p>
<div><span>If rebate process is standalone - Agent will need to obtain other persons details covered;Person One DOB&gt;</span></div>
<div> </div>';
$dictionary['Lead']['fields']['rebate_script_c']['default']='<p><span style="font-family:arial, helvetica, sans-serif;"><em>Exact wording:</em> <strong>The information provided by you will be used to complete an application to receive the Australian Government Rebate on Private Health Insurance.</strong></span></p>
<p><span><strong>1) Can you confirm this policy is for yourself (and for your partner/family)?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Complete application process and re-quote without rebate reduction.</span></p>
<p><span>EXACT WORDING: (If No read statement): Applicants not covered by the policy cannot claim the Australian Government Rebate on Private Health Insurance (excluding child only policies) and employers and trustees of organizations cannot claim the Australian Government Rebate on Private Health Insurance on policies paid on behalf of employees.</span></p>
<p><span><strong>2)</strong> <strong>Are all people on the policy eligible for Medicare?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Persons not covered by Medicare cannot join the fund.</span></p>
<p><span>Personal details of all other persons are recorded on the new-join application.</span></p>
<div><span>If rebate process is standalone - Agent will need to obtain other persons details covered;Person One DOB&gt;</span></div>
<div> </div>';
$dictionary['Lead']['fields']['rebate_script_c']['dependency']='equal($is_rebate_applicant_c,"yes")';
$dictionary['Lead']['fields']['rebate_script_c']['readonly']=true;

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/customer_journey_parent.php

// created: 2024-04-23 18:36:38
VardefManager::createVardef('Leads', 'Lead', [
                                'customer_journey_parent',
                        ]);
?>
<?php
// Merged from modules/Leads/Ext/Vardefs/ActivityLogs.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

$dictionary['Lead']['fields']['activity_logs'] =
    array(
        'name' => 'activity_logs',
        'type' => 'link',
        'relationship' => 'activitylogs_leads',
        'source' => 'non-db',
        'vname' => 'LBL_ACTIVITY_LOGS',
    );
?>
<?php
// Merged from modules/Leads/Ext/Vardefs/MarketoFields.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

// Marketo Fields
$dictionary['Lead']['fields']['mkto_sync'] =
    array(
        'name' => 'mkto_sync',
        'vname' => 'LBL_MKTO_SYNC',
        'type' => 'bool',
        'default' => '0',
        'comment' => 'Should the Lead be synced to Marketo',
        'massupdate' => true,
        'audited' => true,
        'duplicate_merge' => true,
        'reportable' => true,
        'importable' => 'true',
    );

$dictionary['Lead']['fields']['mkto_id'] =
    array(
        'name' => 'mkto_id',
        'vname' => 'LBL_MKTO_ID',
        'audited' => true,
        'calculated' => false,
        'comment' => 'Associated Marketo Lead ID',
        'default' => null,
        'disable_num_format' => true,
        'duplicate_merge' => true,
        'enable_range_search' => true,
        'full_text_search' =>
            array(
                'boost' => 3,
            ),
        'importable' => 'false',
        'mass_update' => false,
        'max' => false,
        'merge_filter' => 'disabled',
        'min' => false,
        'options' => 'numeric_range_search_dom',
        'readonly' => true,
        'reportable' => true,
        'type' => 'int',
        'unified_search' => true,
        'duplicate_on_record_copy' => 'no',
    );

$dictionary['Lead']['fields']['mkto_lead_score'] =
    array(
        'name' => 'mkto_lead_score',
        'vname' => 'LBL_MKTO_LEAD_SCORE',
        'comment' => null,
        'type' => 'int',
        'default_value' => null,
        'audited' => true,
        'mass_update' => false,
        'duplicate_merge' => true,
        'reportable' => true,
        'importable' => 'true',
        'readonly' => true,
        'duplicate_on_record_copy' => 'no',
    );
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_industry_c.php

 // created: 2024-04-23 19:59:24

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_number_of_employees_c.php

 // created: 2024-04-23 19:59:24

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_main_phone_c.php

 // created: 2024-04-23 19:59:24

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_sic_code_c.php

 // created: 2024-04-23 19:59:24

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_mrkto2_annualrevenue_c.php

 // created: 2024-04-23 19:59:24

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_medicarecardreferencenumber_c.php

 // created: 2024-03-01 15:26:05
$dictionary['Lead']['fields']['medicarecardreferencenumber_c']['labelValue']='Medicare Card Reference Number';
// $dictionary['Lead']['fields']['medicarecardreferencenumber_c']['dependency']='greaterThan(strlen($medicarecardnumber_c),0)';
$dictionary['Lead']['fields']['medicarecardreferencenumber_c']['required_formula']='';
$dictionary['Lead']['fields']['medicarecardreferencenumber_c']['readonly_formula']='';
$dictionary['Lead']['fields']['medicarecardreferencenumber_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_medicarecardexpirymonth_c.php

 // created: 2020-05-27 08:58:20
$dictionary['Lead']['fields']['medicarecardexpirymonth_c']['labelValue']='Medicare Card Expiry Month';
// $dictionary['Lead']['fields']['medicarecardexpirymonth_c']['dependency']='greaterThan(strlen($medicarecardnumber_c),0)';
$dictionary['Lead']['fields']['medicarecardexpirymonth_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_medicarecardexpiryyear_c.php

 // created: 2020-05-27 08:59:59
$dictionary['Lead']['fields']['medicarecardexpiryyear_c']['labelValue']='Medicare Card ExpiryYear';
$dictionary['Lead']['fields']['medicarecardexpiryyear_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['medicarecardexpiryyear_c']['enforced']='';
// $dictionary['Lead']['fields']['medicarecardexpiryyear_c']['dependency']='greaterThan(strlen($medicarecardnumber_c),0)';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_medicarecardgivenname_c.php

 // created: 2020-05-27 09:01:04
$dictionary['Lead']['fields']['medicarecardgivenname_c']['labelValue']='Medicare Card Given Name';
$dictionary['Lead']['fields']['medicarecardgivenname_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['medicarecardgivenname_c']['enforced']='';
// $dictionary['Lead']['fields']['medicarecardgivenname_c']['dependency']='greaterThan(strlen($medicarecardnumber_c),0)';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_medicarecardsurname_c.php

 // created: 2020-05-27 09:02:24
$dictionary['Lead']['fields']['medicarecardsurname_c']['labelValue']='Medicare Card Surname';
$dictionary['Lead']['fields']['medicarecardsurname_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['medicarecardsurname_c']['enforced']='';
// $dictionary['Lead']['fields']['medicarecardsurname_c']['dependency']='greaterThan(strlen($medicarecardnumber_c),0)';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_medicarecardmiddlename_c.php

 // created: 2021-04-06 18:14:38
$dictionary['Lead']['fields']['medicarecardmiddlename_c']['labelValue']='Medicare Card Middle Name';
$dictionary['Lead']['fields']['medicarecardmiddlename_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['medicarecardmiddlename_c']['enforced']='';
// $dictionary['Lead']['fields']['medicarecardmiddlename_c']['dependency']='greaterThan(strlen($medicarecardnumber_c),0)';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_medicare_card_type_c.php

 // created: 2024-02-28 18:17:33
$dictionary['Lead']['fields']['medicare_card_type_c']['labelValue']='Medicare Card Type';
// $dictionary['Lead']['fields']['medicare_card_type_c']['dependency']='greaterThan(strlen($medicarecardnumber_c),0)';
$dictionary['Lead']['fields']['medicare_card_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_event_name_c.php

 // created: 2024-05-30 16:35:49
$dictionary['Lead']['fields']['event_name_c']['labelValue']='Event Name';
$dictionary['Lead']['fields']['event_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['event_name_c']['enforced']='';
$dictionary['Lead']['fields']['event_name_c']['dependency']='equal($lead_source,"Conference")';
$dictionary['Lead']['fields']['event_name_c']['required_formula']='';
$dictionary['Lead']['fields']['event_name_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hospital_setcode_c.php

 // created: 2024-02-14 20:30:53
$dictionary['Lead']['fields']['hospital_setcode_c']['labelValue']='Hospital Cover ';
$dictionary['Lead']['fields']['hospital_setcode_c']['dependency']='';
$dictionary['Lead']['fields']['hospital_setcode_c']['required_formula']='';
$dictionary['Lead']['fields']['hospital_setcode_c']['readonly']='1';
$dictionary['Lead']['fields']['hospital_setcode_c']['readonly_formula']='';
$dictionary['Lead']['fields']['hospital_setcode_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    'Main' => 
    array (
      0 => '',
      1 => 'TC',
      2 => 'TC7',
      3 => 'PC',
      4 => 'PS5',
      5 => 'PC7',
      6 => 'SS5',
      7 => 'SS7',
    ),
    '' => 
    array (
    ),
    'YDR2' => 
    array (
      0 => '',
      1 => 'TC',
      2 => 'TC7',
      3 => 'PC',
      4 => 'PS5',
      5 => 'PC7',
      6 => 'SS5',
      7 => 'SS7',
    ),
    'LEC' => 
    array (
      0 => '',
      1 => 'TC',
      2 => 'TC7',
      3 => 'PC',
      4 => 'PS5',
      5 => 'PC7',
      6 => 'SS5',
      7 => 'SS7',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Lead']['full_text_search']=true;

?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_agent_lead_score_c.php


$dictionary['Lead']['fields']['agent_lead_score_c']['labelValue']='Agent Lead Score';
$dictionary['Lead']['fields']['agent_lead_score_c']['enforced']='';
$dictionary['Lead']['fields']['agent_lead_score_c']['dependency']='';
$dictionary['Lead']['fields']['agent_lead_score_c']['required']= true;
$dictionary['Lead']['fields']['agent_lead_score_c']['required_formula']='';
$dictionary['Lead']['fields']['agent_lead_score_c']['readonly_formula']='';
$dictionary['Lead']['fields']['agent_lead_score_c']['visibility_grid']='';
$dictionary['Lead']['fields']['agent_lead_score_c']['colors']=array (
  0 => '#ffffff',
  'Cold' => '#002aff',
  'Cool' => '#4df3ff',
  'Neutral' => '#57fb41',
  'Warm' => '#fe6767',
  'Hot' => '#bc0606',
);
$dictionary['Lead']['fields']['agent_lead_score_c']['text_color']='#000000';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/all_people_hold_policy.php


$dictionary["Lead"]["fields"]["all_people_hold_policy"] = array (
    'required' => false,
    'name' => 'all_people_hold_policy',
    'vname' => 'LBL_ALL_PEOPLE_HOLD_POLICY',
    'type' => 'enum',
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
    'default' => '',
    'calculated' => false,
    'len' => 10,
    'size' => '20',
    'options' => 'all_people_hold_policy_list',
);
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_marked_dead_by_id.php

/**
 * SR-39795-DHF: Amendments to the "Recycle Dead Lead" Process Definition
 */
$dictionary['Lead']['fields']['marked_dead_by_id'] = array(
    'required' => false,
    'readonly' => true,
    'name' => 'marked_dead_by_id',
    'vname' => 'LBL_MARKED_DEAD_BY_USER_ID',
    'type' => 'id',
    'massupdate' => false,
    'hidemassupdate' => false,
    'no_default' => false,
    'comments' => '',
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => 1,
    'audited' => false,
    'reportable' => false,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'calculated' => false,
    'len' => 36,
    'size' => '20',
);
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_marked_dead_by.php

/**
 * SR-39795-DHF: Amendments to the "Recycle Dead Lead" Process Definition
 */
$dictionary['Lead']['fields']['marked_dead_by'] =  array(
    'labelValue' => 'Marked Dead By',
    'dependency' => '',
    'required_formula' => '',
    'readonly_formula' => '',
    'required' => false,
    'readonly' => true,
    'source' => 'non-db',
    'name' => 'marked_dead_by',
    'vname' => 'LBL_MARKED_DEAD_BY',
    'type' => 'relate',
    'massupdate' => true,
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
    'calculated' => false,
    'len' => 255,
    'size' => '20',
    'id_name' => 'marked_dead_by_id',
    'ext2' => 'Users',
    'module' => 'Users',
    'rname' => 'name',
    'quicksearch' => 'enabled',
    'studio' => 'visible',
);
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_days_in_dead.php

/**
 * SR-39795-DHF: Amendments to the "Recycle Dead Lead" Process Definition
 */
$dictionary['Lead']['fields']['days_in_dead'] =  array(
  'labelValue' => 'Days in Dead',
  'full_text_search' =>
  array(
    'enabled' => '0',
    'boost' => '1',
    'searchable' => false,
  ),
  'calculated' => 'true',
  'formula' => 'abs(daysUntil($date_of_dead))',
  'enforced' => 'true',
  'name' => 'days_in_dead',
  'vname' => 'LBL_DAYS_IN_DEAD',
  'type' => 'int',
  'duplicate_merge' => 'disabled',
  'audited' => false,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'len' => 11,
  'size' => '20',
  'enable_range_search' => false,
  'disable_num_format' => NULL,
  'min' => false,
  'max' => false,
  'readonly' => true,
);
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_new_date_modified.php

/**
 * SR-38278:Introduce a new field to capture the date and time in show more
 */
$dictionary['Lead']['fields']['new_date_modified'] =  array(
    'labelValue' => 'Agent Date Modified',
    'name' => 'new_date_modified',
    'vname' => 'LBL_NEW_DATE_MODIFIED',
    'type' => 'datetime',
    'massupdate' => true,
    'hidemassupdate' => false,
    'no_default' => false,
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => 1,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'calculated' => false,
    'size' => '20',
    'enable_range_search' => false,
    'readonly' => true,
);
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_date_of_dead.php

/**
 * SR-39795-DHF: Amendments to the "Recycle Dead Lead" Process Definition
 */
$dictionary['Lead']['fields']['date_of_dead'] =  array(
    'labelValue' => 'Date of Dead',
    'name' => 'date_of_dead',
    'vname' => 'LBL_DATE_OF_DEAD',
    'type' => 'date',
    'massupdate' => true,
    'hidemassupdate' => false,
    'no_default' => false,
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => 1,
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'calculated' => false,
    'size' => '20',
    'enable_range_search' => false,
    'readonly' => true,
);
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_retained_age_based_dis_age_c.php

 // created: 2024-07-31 19:39:02
$dictionary['Lead']['fields']['retained_age_based_dis_age_c']['labelValue']='Retained Age Based Discount Age Override';
$dictionary['Lead']['fields']['retained_age_based_dis_age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['retained_age_based_dis_age_c']['enforced']='';
$dictionary['Lead']['fields']['retained_age_based_dis_age_c']['dependency']='';
$dictionary['Lead']['fields']['retained_age_based_dis_age_c']['required_formula']='';
$dictionary['Lead']['fields']['retained_age_based_dis_age_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/leads_error_fields.php


$dictionary["Lead"]["fields"]["error"] = array(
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

$dictionary["Lead"]["fields"]["error_description"] = array(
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


$dictionary['Lead']['fields']['error_module_name'] = array(
    'name' => 'error_module_name',
    'vname' => 'LBL_ERROR_MODULE_NAME',
    'type' => 'varchar',
    'len' => '255',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Field to identify the module type in reports'
);

$dictionary['Lead']['fields']['error_date'] = array(
    'name' => 'error_date',
    'vname' => 'LBL_ERROR_DATE',
    'type' => 'datetime',
    'readonly' => true,
    'reportable' => true,
    'comment' => 'Date when an error was recorded'
);


?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_bdm_type_c.php

 // created: 2024-12-13 07:51:17
$dictionary['Lead']['fields']['bdm_type_c']['labelValue']=' BDM Type';
$dictionary['Lead']['fields']['bdm_type_c']['enforced']='';
$dictionary['Lead']['fields']['bdm_type_c']['dependency']='equal($lead_source,"Conference")';
$dictionary['Lead']['fields']['bdm_type_c']['required_formula']='';
$dictionary['Lead']['fields']['bdm_type_c']['readonly_formula']='';
$dictionary['Lead']['fields']['bdm_type_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_previous_healthfund_c.php

 // created: 2025-04-01 13:19:32
$dictionary['Lead']['fields']['previous_healthfund_c']['labelValue']='Previous Fund';
$dictionary['Lead']['fields']['previous_healthfund_c']['enforced']='';
$dictionary['Lead']['fields']['previous_healthfund_c']['dependency']='';
$dictionary['Lead']['fields']['previous_healthfund_c']['required_formula']='';
$dictionary['Lead']['fields']['previous_healthfund_c']['readonly_formula']='';
$dictionary['Lead']['fields']['previous_healthfund_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_crn_number_c.php

 // created: 2025-04-10 18:32:33
$dictionary['Lead']['fields']['crn_number_c']['labelValue']='CRN Number';
$dictionary['Lead']['fields']['crn_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['crn_number_c']['enforced']='';
$dictionary['Lead']['fields']['crn_number_c']['dependency']='';
$dictionary['Lead']['fields']['crn_number_c']['required_formula']='';
$dictionary['Lead']['fields']['crn_number_c']['readonly']='1';
$dictionary['Lead']['fields']['crn_number_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_temp_crn_number_c.php

 // created: 2025-04-10 18:33:00
$dictionary['Lead']['fields']['temp_crn_number_c']['labelValue']='Temp CRN Number';
$dictionary['Lead']['fields']['temp_crn_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['temp_crn_number_c']['enforced']='';
$dictionary['Lead']['fields']['temp_crn_number_c']['dependency']='';
$dictionary['Lead']['fields']['temp_crn_number_c']['required_formula']='';
$dictionary['Lead']['fields']['temp_crn_number_c']['readonly']='1';
$dictionary['Lead']['fields']['temp_crn_number_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_avant_member_c.php

 // created: 2025-05-07 07:25:30
$dictionary['Lead']['fields']['avant_member_c']['labelValue']='Are you a member of our parent company AVANT for your medical indemnity insurance?';
$dictionary['Lead']['fields']['avant_member_c']['dependency']='isInList($elidgability_c,createList("1. Medical Practitioner","2. Health Practitioner"))';
$dictionary['Lead']['fields']['avant_member_c']['required_formula']='';
$dictionary['Lead']['fields']['avant_member_c']['readonly_formula']='';
$dictionary['Lead']['fields']['avant_member_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_is_partner_avant_member_c.php

 // created: 2025-05-07 07:26:10
$dictionary['Lead']['fields']['is_partner_avant_member_c']['labelValue']='is your partner a member of our parent company Avant for your medical indemnity insurance?';
$dictionary['Lead']['fields']['is_partner_avant_member_c']['dependency']='and(
isInList($elidgability_c,createList("1. Medical Practitioner","2. Health Practitioner")),
isInList($membership_class_c,createList("Cpl","Fam","FamX"))
)';
$dictionary['Lead']['fields']['is_partner_avant_member_c']['required_formula']='';
$dictionary['Lead']['fields']['is_partner_avant_member_c']['readonly_formula']='';
$dictionary['Lead']['fields']['is_partner_avant_member_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_current_dhf_member_c.php

 // created: 2025-05-21 07:56:21
$dictionary['Lead']['fields']['current_dhf_member_c']['labelValue']='Current member of DHF ?';
$dictionary['Lead']['fields']['current_dhf_member_c']['enforced']='';
$dictionary['Lead']['fields']['current_dhf_member_c']['dependency']='';
$dictionary['Lead']['fields']['current_dhf_member_c']['required_formula']='';
$dictionary['Lead']['fields']['current_dhf_member_c']['readonly_formula']='';
$dictionary['Lead']['fields']['current_dhf_member_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_status.php

 // created: 2025-05-30 11:46:04
$dictionary['Lead']['fields']['status']['default']='New';
$dictionary['Lead']['fields']['status']['len']=100;
$dictionary['Lead']['fields']['status']['massupdate']=true;
$dictionary['Lead']['fields']['status']['comments']='Status of the lead';
$dictionary['Lead']['fields']['status']['duplicate_merge']='enabled';
$dictionary['Lead']['fields']['status']['duplicate_merge_dom_value']='1';
$dictionary['Lead']['fields']['status']['merge_filter']='disabled';
$dictionary['Lead']['fields']['status']['calculated']=false;
$dictionary['Lead']['fields']['status']['dependency']=false;
$dictionary['Lead']['fields']['status']['hidemassupdate']=false;
$dictionary['Lead']['fields']['status']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_association_c.php

 // created: 2025-07-01 07:54:06
$dictionary['Lead']['fields']['association_c']['labelValue']='Association';
$dictionary['Lead']['fields']['association_c']['enforced']='';
$dictionary['Lead']['fields']['association_c']['dependency']='';
$dictionary['Lead']['fields']['association_c']['required_formula']='';
$dictionary['Lead']['fields']['association_c']['readonly_formula']='';
$dictionary['Lead']['fields']['association_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_promotion_c.php

 // created: 2025-09-01 18:40:17
$dictionary['Lead']['fields']['promotion_c']['labelValue']='Choose your Joining Gift';
$dictionary['Lead']['fields']['promotion_c']['enforced']='';
$dictionary['Lead']['fields']['promotion_c']['dependency']='';
$dictionary['Lead']['fields']['promotion_c']['required_formula']='';
$dictionary['Lead']['fields']['promotion_c']['readonly_formula']='';
$dictionary['Lead']['fields']['promotion_c']['visibility_grid']=array (
  'trigger' => 'selected_campaign_dropdown_c',
  'values' => 
  array (
    '' => 
    array (
      0 => '',
    ),
    'EOFY23' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'AVANT22' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '10 Weeks Free',
    ),
    'OCTRR22' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'MGM4' => 
    array (
      0 => 'Gift Card',
    ),
    'NY20' => 
    array (
      0 => '',
      1 => 'Gift Card',
      2 => 'Not Eligible',
    ),
    'RRFY20' => 
    array (
      0 => 'eGift Card',
    ),
    'EOFY20' => 
    array (
      0 => '',
      1 => 'eGift Card',
    ),
    'SEPTRR20' => 
    array (
      0 => '',
      1 => '8 Weeks Free',
      2 => 'Not Eligible',
    ),
    'RRFY21' => 
    array (
      0 => '',
      1 => '8 Weeks Free',
      2 => 'Not Eligible',
    ),
    'EOFY21' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => 'eGift Card',
    ),
    'PREZZEEGC21' => 
    array (
      0 => '',
      1 => 'Gift Card',
      2 => 'Not Eligible',
      3 => 'eGift Card',
    ),
    '8WEEKSFY22' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'EOFY22' => 
    array (
      0 => '',
      1 => '8 Weeks Free',
      2 => 'Not Eligible',
    ),
    'RAMSAY' => 
    array (
      0 => '',
      1 => 'eGift Card',
      2 => 'Not Eligible',
    ),
    'RRFY23' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'AVANT23' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '15 weeks free',
    ),
    'AVANTFY24' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '10 Weeks Free',
    ),
    'OCTDECFY24' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'RRFY24' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'AVANTRR24' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '10 Weeks Free',
    ),
    'EOFY24' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'AVANTEOFY24' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '15 weeks free',
    ),
    'AUGOCTFY25' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'FY25RR' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'FY25AVANTRR' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '15 weeks free',
    ),
    'FY25EOFY' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'FY26SEPOCT' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '8 Weeks Free',
    ),
    'FY26SEPOCTAVANT' => 
    array (
      0 => '',
      1 => 'Not Eligible',
      2 => '10 weeks free',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_hdyh_c.php

 // created: 2025-09-24 18:44:18
$dictionary['Lead']['fields']['hdyh_c']['labelValue']='How did you hear about us?';
$dictionary['Lead']['fields']['hdyh_c']['enforced']='';
$dictionary['Lead']['fields']['hdyh_c']['dependency']='';
$dictionary['Lead']['fields']['hdyh_c']['required_formula']='';
$dictionary['Lead']['fields']['hdyh_c']['readonly_formula']='';
$dictionary['Lead']['fields']['hdyh_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_waiting_periods_c.php

 // created: 2025-09-24 18:46:45
$dictionary['Lead']['fields']['waiting_periods_c']['labelValue']='Hospital Waiting Periods';
$dictionary['Lead']['fields']['waiting_periods_c']['enforced']='';
$dictionary['Lead']['fields']['waiting_periods_c']['dependency']='';
$dictionary['Lead']['fields']['waiting_periods_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_extras_waiting_periods_c.php

 // created: 2025-09-24 18:47:39
$dictionary['Lead']['fields']['extras_waiting_periods_c']['labelValue']='Extras Waiting Periods';
$dictionary['Lead']['fields']['extras_waiting_periods_c']['enforced']='';
$dictionary['Lead']['fields']['extras_waiting_periods_c']['dependency']='';
$dictionary['Lead']['fields']['extras_waiting_periods_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ineligibility_reason_c.php

 // created: 2025-09-24 18:51:56
$dictionary['Lead']['fields']['ineligibility_reason_c']['labelValue']='Ineligibility Reason old ';
$dictionary['Lead']['fields']['ineligibility_reason_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['ineligibility_reason_c']['enforced']='false';
$dictionary['Lead']['fields']['ineligibility_reason_c']['dependency']='equal($status,"NotEligible")';
$dictionary['Lead']['fields']['ineligibility_reason_c']['required_formula']='';
$dictionary['Lead']['fields']['ineligibility_reason_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_ineligibility_reason_new_c.php

 // created: 2025-09-24 18:56:18
$dictionary['Lead']['fields']['ineligibility_reason_new_c']['labelValue']='Ineligibility Reason';
$dictionary['Lead']['fields']['ineligibility_reason_new_c']['enforced']='';
$dictionary['Lead']['fields']['ineligibility_reason_new_c']['dependency']='equal($status,"NotEligible")';
$dictionary['Lead']['fields']['ineligibility_reason_new_c']['required_formula']='';
$dictionary['Lead']['fields']['ineligibility_reason_new_c']['readonly_formula']='';
$dictionary['Lead']['fields']['ineligibility_reason_new_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_profession_type_c.php

 // created: 2025-09-24 19:07:04
$dictionary['Lead']['fields']['profession_type_c']['labelValue']='Profession Type';
$dictionary['Lead']['fields']['profession_type_c']['enforced']='';
$dictionary['Lead']['fields']['profession_type_c']['dependency']='and(
equal($status,"NotEligible"),
equal($ineligibility_reason_new_c,"Not Eligible Profession")
)';
$dictionary['Lead']['fields']['profession_type_c']['required_formula']='';
$dictionary['Lead']['fields']['profession_type_c']['readonly_formula']='';
$dictionary['Lead']['fields']['profession_type_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_reason_join_not_join_c.php

 // created: 2025-09-24 19:19:03
$dictionary['Lead']['fields']['reason_join_not_join_c']['labelValue']='Reason for not joining';
$dictionary['Lead']['fields']['reason_join_not_join_c']['enforced']='';
$dictionary['Lead']['fields']['reason_join_not_join_c']['dependency']='equal($status,"Not Interested")';
$dictionary['Lead']['fields']['reason_join_not_join_c']['required_formula']='';
$dictionary['Lead']['fields']['reason_join_not_join_c']['readonly_formula']='';
$dictionary['Lead']['fields']['reason_join_not_join_c']['visibility_grid']=array (
);

 
?>
<?php
// Merged from custom/Extension/modules/Leads/Ext/Vardefs/sugarfield_uid_c.php

 // created: 2025-10-01 21:33:05
$dictionary['Lead']['fields']['uid_c']['labelValue']='UID';
$dictionary['Lead']['fields']['uid_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Lead']['fields']['uid_c']['enforced']='';
$dictionary['Lead']['fields']['uid_c']['dependency']='';
$dictionary['Lead']['fields']['uid_c']['required_formula']='';
$dictionary['Lead']['fields']['uid_c']['readonly_formula']='';

 
?>
