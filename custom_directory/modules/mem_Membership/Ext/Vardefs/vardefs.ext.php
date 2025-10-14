<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/mem_membership_contacts_mem_Membership.php

// created: 2017-08-17 09:28:55
$dictionary["mem_Membership"]["fields"]["mem_membership_contacts"] = array (
  'name' => 'mem_membership_contacts',
  'type' => 'link',
  'relationship' => 'mem_membership_contacts',
  'source' => 'non-db',
  'module' => 'Contacts',
  'bean_name' => 'Contact',
  'vname' => 'LBL_MEM_MEMBERSHIP_CONTACTS_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'mem_membership_contactsmem_membership_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/mem_membership_cp_communicationpreference_1_mem_Membership.php

// created: 2017-11-22 16:31:30
$dictionary["mem_Membership"]["fields"]["mem_membership_cp_communicationpreference_1"] = array (
  'name' => 'mem_membership_cp_communicationpreference_1',
  'type' => 'link',
  'relationship' => 'mem_membership_cp_communicationpreference_1',
  'source' => 'non-db',
  'module' => 'CP_CommunicationPreference',
  'bean_name' => 'CP_CommunicationPreference',
  'vname' => 'LBL_MEM_MEMBERSHIP_CP_COMMUNICATIONPREFERENCE_1_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'mem_membership_cp_communicationpreference_1mem_membership_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/grp_group_mem_membership_1_mem_Membership.php

// created: 2017-11-24 15:13:27
$dictionary["mem_Membership"]["fields"]["grp_group_mem_membership_1"] = array (
  'name' => 'grp_group_mem_membership_1',
  'type' => 'link',
  'relationship' => 'grp_group_mem_membership_1',
  'source' => 'non-db',
  'module' => 'GRP_Group',
  'bean_name' => 'GRP_Group',
  'side' => 'right',
  'vname' => 'LBL_GRP_GROUP_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'grp_group_mem_membership_1grp_group_ida',
  'link-type' => 'one',
);
$dictionary["mem_Membership"]["fields"]["grp_group_mem_membership_1_name"] = array (
  'name' => 'grp_group_mem_membership_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_GRP_GROUP_MEM_MEMBERSHIP_1_FROM_GRP_GROUP_TITLE',
  'save' => true,
  'id_name' => 'grp_group_mem_membership_1grp_group_ida',
  'link' => 'grp_group_mem_membership_1',
  'table' => 'grp_group',
  'module' => 'GRP_Group',
  'rname' => 'name',
);
$dictionary["mem_Membership"]["fields"]["grp_group_mem_membership_1grp_group_ida"] = array (
  'name' => 'grp_group_mem_membership_1grp_group_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_GRP_GROUP_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE_ID',
  'id_name' => 'grp_group_mem_membership_1grp_group_ida',
  'link' => 'grp_group_mem_membership_1',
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
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/rc_rate_code_mem_membership_1_mem_Membership.php

// created: 2017-09-01 13:18:26
$dictionary["mem_Membership"]["fields"]["rc_rate_code_mem_membership_1"] = array (
  'name' => 'rc_rate_code_mem_membership_1',
  'type' => 'link',
  'relationship' => 'rc_rate_code_mem_membership_1',
  'source' => 'non-db',
  'module' => 'RC_Rate_Code',
  'bean_name' => 'RC_Rate_Code',
  'side' => 'right',
  'vname' => 'LBL_RC_RATE_CODE_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
  'link-type' => 'one',
);
$dictionary["mem_Membership"]["fields"]["rc_rate_code_mem_membership_1_name"] = array (
  'name' => 'rc_rate_code_mem_membership_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_RC_RATE_CODE_MEM_MEMBERSHIP_1_FROM_RC_RATE_CODE_TITLE',
  'save' => true,
  'id_name' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
  'link' => 'rc_rate_code_mem_membership_1',
  'table' => 'rc_rate_code',
  'module' => 'RC_Rate_Code',
  'rname' => 'name',
);
$dictionary["mem_Membership"]["fields"]["rc_rate_code_mem_membership_1rc_rate_code_ida"] = array (
  'name' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_RC_RATE_CODE_MEM_MEMBERSHIP_1_FROM_MEM_MEMBERSHIP_TITLE_ID',
  'id_name' => 'rc_rate_code_mem_membership_1rc_rate_code_ida',
  'link' => 'rc_rate_code_mem_membership_1',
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
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/mem_membership_leads_mem_Membership.php

// created: 2017-08-17 09:28:55
$dictionary["mem_Membership"]["fields"]["mem_membership_leads"] = array (
  'name' => 'mem_membership_leads',
  'type' => 'link',
  'relationship' => 'mem_membership_leads',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_LEADS_TITLE',
  'id_name' => 'mem_membership_leadsleads_idb',
);
$dictionary["mem_Membership"]["fields"]["mem_membership_leads_name"] = array (
  'name' => 'mem_membership_leads_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_LEADS_TITLE',
  'save' => true,
  'id_name' => 'mem_membership_leadsleads_idb',
  'link' => 'mem_membership_leads',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["mem_Membership"]["fields"]["mem_membership_leadsleads_idb"] = array (
  'name' => 'mem_membership_leadsleads_idb',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_LEADS_TITLE_ID',
  'id_name' => 'mem_membership_leadsleads_idb',
  'link' => 'mem_membership_leads',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'left',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/mem_membership_sec_securedsigning_1_mem_Membership.php

// created: 2019-03-07 19:41:54
$dictionary["mem_Membership"]["fields"]["mem_membership_sec_securedsigning_1"] = array (
  'name' => 'mem_membership_sec_securedsigning_1',
  'type' => 'link',
  'relationship' => 'mem_membership_sec_securedsigning_1',
  'source' => 'non-db',
  'module' => 'sec_SecuredSigning',
  'bean_name' => 'sec_SecuredSigning',
  'vname' => 'LBL_MEM_MEMBERSHIP_SEC_SECUREDSIGNING_1_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'mem_membership_sec_securedsigning_1mem_membership_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/mem_membership_notes_1_mem_Membership.php

// created: 2019-03-07 19:42:27
$dictionary["mem_Membership"]["fields"]["mem_membership_notes_1"] = array (
  'name' => 'mem_membership_notes_1',
  'type' => 'link',
  'relationship' => 'mem_membership_notes_1',
  'source' => 'non-db',
  'module' => 'Notes',
  'bean_name' => 'Note',
  'vname' => 'LBL_MEM_MEMBERSHIP_NOTES_1_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'mem_membership_notes_1mem_membership_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/ba_batches_mem_membership_1_mem_Membership.php

// created: 2020-03-07 09:42:21
$dictionary["mem_Membership"]["fields"]["ba_batches_mem_membership_1"] = array (
  'name' => 'ba_batches_mem_membership_1',
  'type' => 'link',
  'relationship' => 'ba_batches_mem_membership_1',
  'source' => 'non-db',
  'module' => 'ba_Batches',
  'bean_name' => 'ba_Batches',
  'vname' => 'LBL_BA_BATCHES_MEM_MEMBERSHIP_1_FROM_BA_BATCHES_TITLE',
  'id_name' => 'ba_batches_mem_membership_1ba_batches_ida',
);

?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_cover_status.php

 // created: 2018-07-25 14:55:50
$dictionary['mem_Membership']['fields']['cover_status']['options']='cover_status_hambs_list';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_name.php

 // created: 2017-09-05 21:07:24
$dictionary['mem_Membership']['fields']['name']['len']='255';
$dictionary['mem_Membership']['fields']['name']['audited']=false;
$dictionary['mem_Membership']['fields']['name']['massupdate']=false;
$dictionary['mem_Membership']['fields']['name']['importable']='false';
$dictionary['mem_Membership']['fields']['name']['duplicate_merge']='disabled';
$dictionary['mem_Membership']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['mem_Membership']['fields']['name']['merge_filter']='disabled';
$dictionary['mem_Membership']['fields']['name']['unified_search']=false;
$dictionary['mem_Membership']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.55',
  'searchable' => true,
);
$dictionary['mem_Membership']['fields']['name']['calculated']='true';
$dictionary['mem_Membership']['fields']['name']['formula']='concat($membership_id,"- ",$leadname_c)';
$dictionary['mem_Membership']['fields']['name']['enforced']=true;

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_membership_id_range_code.php

 // created: 2018-07-25 14:37:08
$dictionary['mem_Membership']['fields']['membership_id_range_code']['required']=true;

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_branchcode_c.php

 // created: 2020-03-07 09:45:19
$dictionary['mem_Membership']['fields']['branchcode_c']['labelValue']='BranchCode';
$dictionary['mem_Membership']['fields']['branchcode_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['branchcode_c']['enforced']='';
$dictionary['mem_Membership']['fields']['branchcode_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_base_rate.php

 // created: 2020-03-07 09:45:19

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_agentcode_c.php

 // created: 2020-03-07 09:45:19
$dictionary['mem_Membership']['fields']['agentcode_c']['labelValue']='AgentCode';
$dictionary['mem_Membership']['fields']['agentcode_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['agentcode_c']['enforced']='';
$dictionary['mem_Membership']['fields']['agentcode_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_agentcodeeffectivedate_c.php

 // created: 2020-03-07 09:45:19
$dictionary['mem_Membership']['fields']['agentcodeeffectivedate_c']['labelValue']='AgentCodeEffectiveDate';
$dictionary['mem_Membership']['fields']['agentcodeeffectivedate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['agentcodeeffectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_branchcodeeffectivedate_c.php

 // created: 2020-03-07 09:45:19
$dictionary['mem_Membership']['fields']['branchcodeeffectivedate_c']['labelValue']='BranchCodeEffectiveDate';
$dictionary['mem_Membership']['fields']['branchcodeeffectivedate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['branchcodeeffectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_concurrencytoken_c.php

 // created: 2020-03-07 09:45:20
$dictionary['mem_Membership']['fields']['concurrencytoken_c']['labelValue']='ConcurrencyToken';
$dictionary['mem_Membership']['fields']['concurrencytoken_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['concurrencytoken_c']['enforced']='';
$dictionary['mem_Membership']['fields']['concurrencytoken_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_brand_select_c.php

 // created: 2020-03-07 09:45:20
$dictionary['mem_Membership']['fields']['brand_select_c']['labelValue']='Brand';
$dictionary['mem_Membership']['fields']['brand_select_c']['dependency']='';
$dictionary['mem_Membership']['fields']['brand_select_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_cover_status_reasons_c.php

 // created: 2020-03-07 09:45:21
$dictionary['mem_Membership']['fields']['cover_status_reasons_c']['labelValue']='Cover Status Reasons';
$dictionary['mem_Membership']['fields']['cover_status_reasons_c']['dependency']='';
$dictionary['mem_Membership']['fields']['cover_status_reasons_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_cover_ratecode_c.php

 // created: 2020-03-07 09:45:21
$dictionary['mem_Membership']['fields']['cover_ratecode_c']['labelValue']='Health Cover RateCode';
$dictionary['mem_Membership']['fields']['cover_ratecode_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['cover_ratecode_c']['enforced']='';
$dictionary['mem_Membership']['fields']['cover_ratecode_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_credit_accounttypecode_c.php

 // created: 2020-03-07 09:45:22
$dictionary['mem_Membership']['fields']['credit_accounttypecode_c']['labelValue']='Credit AccountTypeCode';
$dictionary['mem_Membership']['fields']['credit_accounttypecode_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['credit_accounttypecode_c']['enforced']='';
$dictionary['mem_Membership']['fields']['credit_accounttypecode_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_credit_account_id_c.php

 // created: 2020-03-07 09:45:23
$dictionary['mem_Membership']['fields']['credit_account_id_c']['labelValue']='Credit Account ID';
$dictionary['mem_Membership']['fields']['credit_account_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['credit_account_id_c']['enforced']='';
$dictionary['mem_Membership']['fields']['credit_account_id_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_credit_account_name_c.php

 // created: 2020-03-07 09:45:24
$dictionary['mem_Membership']['fields']['credit_account_name_c']['labelValue']='Credit Account Name';
$dictionary['mem_Membership']['fields']['credit_account_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['credit_account_name_c']['enforced']='';
$dictionary['mem_Membership']['fields']['credit_account_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_credit_account_number_c.php

 // created: 2020-03-07 09:45:25
$dictionary['mem_Membership']['fields']['credit_account_number_c']['labelValue']='Credit Account Number';
$dictionary['mem_Membership']['fields']['credit_account_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['credit_account_number_c']['enforced']='';
$dictionary['mem_Membership']['fields']['credit_account_number_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_credit_account_type_code_c.php

 // created: 2020-03-07 09:45:26
$dictionary['mem_Membership']['fields']['credit_account_type_code_c']['labelValue']='Credit Account Type Code';
$dictionary['mem_Membership']['fields']['credit_account_type_code_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['credit_account_type_code_c']['enforced']='';
$dictionary['mem_Membership']['fields']['credit_account_type_code_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_credit_bsbnumber_c.php

 // created: 2020-03-07 09:45:27
$dictionary['mem_Membership']['fields']['credit_bsbnumber_c']['labelValue']='Credit BSBNumber';
$dictionary['mem_Membership']['fields']['credit_bsbnumber_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['credit_bsbnumber_c']['enforced']='';
$dictionary['mem_Membership']['fields']['credit_bsbnumber_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_custom_property_c.php

 // created: 2020-03-07 09:45:28
$dictionary['mem_Membership']['fields']['custom_property_c']['labelValue']='Custom Property';
$dictionary['mem_Membership']['fields']['custom_property_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['custom_property_c']['enforced']='';
$dictionary['mem_Membership']['fields']['custom_property_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_currency_id.php

 // created: 2020-03-07 09:45:28

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_custom_value_c.php

 // created: 2020-03-07 09:45:28
$dictionary['mem_Membership']['fields']['custom_value_c']['labelValue']='Custom Value';
$dictionary['mem_Membership']['fields']['custom_value_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['custom_value_c']['enforced']='';
$dictionary['mem_Membership']['fields']['custom_value_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_custom_key_c.php

 // created: 2020-03-07 09:45:28
$dictionary['mem_Membership']['fields']['custom_key_c']['labelValue']='Custom Key';
$dictionary['mem_Membership']['fields']['custom_key_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['custom_key_c']['enforced']='';
$dictionary['mem_Membership']['fields']['custom_key_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_custom_token_c.php

 // created: 2020-03-07 09:45:28
$dictionary['mem_Membership']['fields']['custom_token_c']['labelValue']='Custom Token';
$dictionary['mem_Membership']['fields']['custom_token_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['custom_token_c']['enforced']='';
$dictionary['mem_Membership']['fields']['custom_token_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_credit_isactive_c.php

 // created: 2020-03-07 09:45:28
$dictionary['mem_Membership']['fields']['credit_isactive_c']['labelValue']='Credit IsActive';
$dictionary['mem_Membership']['fields']['credit_isactive_c']['enforced']='';
$dictionary['mem_Membership']['fields']['credit_isactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_debit_account_id_c.php

 // created: 2020-03-07 09:45:29
$dictionary['mem_Membership']['fields']['debit_account_id_c']['labelValue']='Debit Account ID';
$dictionary['mem_Membership']['fields']['debit_account_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['debit_account_id_c']['enforced']='';
$dictionary['mem_Membership']['fields']['debit_account_id_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_debit_account_name_c.php

 // created: 2020-03-07 09:45:30
$dictionary['mem_Membership']['fields']['debit_account_name_c']['labelValue']='Debit Account Name';
$dictionary['mem_Membership']['fields']['debit_account_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['debit_account_name_c']['enforced']='';
$dictionary['mem_Membership']['fields']['debit_account_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_debit_account_number_c.php

 // created: 2020-03-07 09:45:32
$dictionary['mem_Membership']['fields']['debit_account_number_c']['labelValue']='Debit Account Number';
$dictionary['mem_Membership']['fields']['debit_account_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['debit_account_number_c']['enforced']='';
$dictionary['mem_Membership']['fields']['debit_account_number_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_debit_account_type_code_c.php

 // created: 2020-03-07 09:45:33
$dictionary['mem_Membership']['fields']['debit_account_type_code_c']['labelValue']='Debit Account Type Code';
$dictionary['mem_Membership']['fields']['debit_account_type_code_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['debit_account_type_code_c']['enforced']='';
$dictionary['mem_Membership']['fields']['debit_account_type_code_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_debit_bsbnumber_c.php

 // created: 2020-03-07 09:45:34
$dictionary['mem_Membership']['fields']['debit_bsbnumber_c']['labelValue']='Debit BSBNumber';
$dictionary['mem_Membership']['fields']['debit_bsbnumber_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['debit_bsbnumber_c']['enforced']='';
$dictionary['mem_Membership']['fields']['debit_bsbnumber_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_debit_isactive_c.php

 // created: 2020-03-07 09:45:35
$dictionary['mem_Membership']['fields']['debit_isactive_c']['labelValue']='Debit IsActive';
$dictionary['mem_Membership']['fields']['debit_isactive_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['debit_isactive_c']['enforced']='';
$dictionary['mem_Membership']['fields']['debit_isactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_debit_on_date_c.php

 // created: 2020-03-07 09:45:35
$dictionary['mem_Membership']['fields']['debit_on_date_c']['labelValue']='Debit On Date';
$dictionary['mem_Membership']['fields']['debit_on_date_c']['enforced']='';
$dictionary['mem_Membership']['fields']['debit_on_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_e5_email_address_c.php

 // created: 2020-03-07 09:45:36
$dictionary['mem_Membership']['fields']['e5_email_address_c']['labelValue']='E5 Email Address';
$dictionary['mem_Membership']['fields']['e5_email_address_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['e5_email_address_c']['enforced']='';
$dictionary['mem_Membership']['fields']['e5_email_address_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_eligibility_reason_code_c.php

 // created: 2020-03-07 09:45:36
$dictionary['mem_Membership']['fields']['eligibility_reason_code_c']['labelValue']='Eligibility Reason Code';
$dictionary['mem_Membership']['fields']['eligibility_reason_code_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['eligibility_reason_code_c']['enforced']='';
$dictionary['mem_Membership']['fields']['eligibility_reason_code_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_debit_reference_number_c.php

 // created: 2020-03-07 09:45:36
$dictionary['mem_Membership']['fields']['debit_reference_number_c']['labelValue']='Debit Reference Number';
$dictionary['mem_Membership']['fields']['debit_reference_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['debit_reference_number_c']['enforced']='';
$dictionary['mem_Membership']['fields']['debit_reference_number_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_frequencyeffectivedate_c.php

 // created: 2020-03-07 09:45:38
$dictionary['mem_Membership']['fields']['frequencyeffectivedate_c']['labelValue']='FrequencyEffectiveDate';
$dictionary['mem_Membership']['fields']['frequencyeffectivedate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['frequencyeffectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_error_message_c.php

 // created: 2020-03-07 09:45:38
$dictionary['mem_Membership']['fields']['error_message_c']['labelValue']='Error Message';
$dictionary['mem_Membership']['fields']['error_message_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['error_message_c']['enforced']='';
$dictionary['mem_Membership']['fields']['error_message_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_flg_rebate_followup_c.php

 // created: 2020-03-07 09:45:38
$dictionary['mem_Membership']['fields']['flg_rebate_followup_c']['labelValue']='Flg Rebate Followup';
$dictionary['mem_Membership']['fields']['flg_rebate_followup_c']['enforced']='';
$dictionary['mem_Membership']['fields']['flg_rebate_followup_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_flg_rebate_process_status_c.php

 // created: 2020-03-07 09:45:38
$dictionary['mem_Membership']['fields']['flg_rebate_process_status_c']['labelValue']='Flg Rebate Process Status';
$dictionary['mem_Membership']['fields']['flg_rebate_process_status_c']['dependency']='';
$dictionary['mem_Membership']['fields']['flg_rebate_process_status_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_flg_trigger_rebate_c.php

 // created: 2020-03-07 09:45:38
$dictionary['mem_Membership']['fields']['flg_trigger_rebate_c']['labelValue']='Flg Trigger Rebate';
$dictionary['mem_Membership']['fields']['flg_trigger_rebate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['flg_trigger_rebate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_home_address_state_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['home_address_state_c']['group']='home_address_c';
$dictionary['mem_Membership']['fields']['home_address_state_c']['group_label']='LBL_HOME_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_ispostaladdressactive_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['ispostaladdressactive_c']['labelValue']='IsPostalAddressActive';
$dictionary['mem_Membership']['fields']['ispostaladdressactive_c']['enforced']='';
$dictionary['mem_Membership']['fields']['ispostaladdressactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_home_address_street_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['home_address_street_c']['group']='home_address_c';
$dictionary['mem_Membership']['fields']['home_address_street_c']['group_label']='LBL_HOME_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_lastcontributionreceiptamt_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['lastcontributionreceiptamt_c']['labelValue']='LastContributionReceiptAmount';
$dictionary['mem_Membership']['fields']['lastcontributionreceiptamt_c']['enforced']='';
$dictionary['mem_Membership']['fields']['lastcontributionreceiptamt_c']['dependency']='';
$dictionary['mem_Membership']['fields']['lastcontributionreceiptamt_c']['related_fields']=array (
  0 => 'currency_id',
  1 => 'base_rate',
);

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_generation_source_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['generation_source_c']['labelValue']='Generation Source';
$dictionary['mem_Membership']['fields']['generation_source_c']['dependency']='';
$dictionary['mem_Membership']['fields']['generation_source_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_lastclaimstatuseffectivedate_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['lastclaimstatuseffectivedate_c']['labelValue']='LastClaimStatusEffectiveDate';
$dictionary['mem_Membership']['fields']['lastclaimstatuseffectivedate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['lastclaimstatuseffectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_lastclaimstatuscode_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['lastclaimstatuscode_c']['labelValue']='LastClaimStatusCode';
$dictionary['mem_Membership']['fields']['lastclaimstatuscode_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['lastclaimstatuscode_c']['enforced']='';
$dictionary['mem_Membership']['fields']['lastclaimstatuscode_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_groupcodeeffectivedate_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['groupcodeeffectivedate_c']['labelValue']='GroupCodeEffectiveDate';
$dictionary['mem_Membership']['fields']['groupcodeeffectivedate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['groupcodeeffectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_isprospectivemembership_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['isprospectivemembership_c']['labelValue']='IsProspectiveMembership';
$dictionary['mem_Membership']['fields']['isprospectivemembership_c']['enforced']='';
$dictionary['mem_Membership']['fields']['isprospectivemembership_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_lastcontributionreceiptid_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['lastcontributionreceiptid_c']['labelValue']='LastContributionReceiptId';
$dictionary['mem_Membership']['fields']['lastcontributionreceiptid_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['lastcontributionreceiptid_c']['enforced']='';
$dictionary['mem_Membership']['fields']['lastcontributionreceiptid_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_home_address_effective_date_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['home_address_effective_date_c']['labelValue']='Home Address Effective Date';
$dictionary['mem_Membership']['fields']['home_address_effective_date_c']['enforced']='';
$dictionary['mem_Membership']['fields']['home_address_effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_home_phone_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['home_phone_c']['labelValue']='Home Phone';
$dictionary['mem_Membership']['fields']['home_phone_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['home_phone_c']['enforced']='';
$dictionary['mem_Membership']['fields']['home_phone_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_ismobilephoneactive_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['ismobilephoneactive_c']['labelValue']='IsMobilePhoneActive';
$dictionary['mem_Membership']['fields']['ismobilephoneactive_c']['enforced']='';
$dictionary['mem_Membership']['fields']['ismobilephoneactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_groupcode_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['groupcode_c']['labelValue']='GroupCode';
$dictionary['mem_Membership']['fields']['groupcode_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['groupcode_c']['enforced']='';
$dictionary['mem_Membership']['fields']['groupcode_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_ishomephoneactive_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['ishomephoneactive_c']['labelValue']='Is Home Phone Active';
$dictionary['mem_Membership']['fields']['ishomephoneactive_c']['enforced']='';
$dictionary['mem_Membership']['fields']['ishomephoneactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_home_address_country_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['home_address_country_c']['group']='home_address_c';
$dictionary['mem_Membership']['fields']['home_address_country_c']['group_label']='LBL_HOME_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_lastclaimreceivedate_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['lastclaimreceivedate_c']['labelValue']='LastClaimReceiveDate';
$dictionary['mem_Membership']['fields']['lastclaimreceivedate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['lastclaimreceivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_ishomeaddressactive_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['ishomeaddressactive_c']['labelValue']='IsHomeAddressActive';
$dictionary['mem_Membership']['fields']['ishomeaddressactive_c']['enforced']='';
$dictionary['mem_Membership']['fields']['ishomeaddressactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_home_phone_token_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['home_phone_token_c']['labelValue']='Home Phone Token';
$dictionary['mem_Membership']['fields']['home_phone_token_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['home_phone_token_c']['enforced']='';
$dictionary['mem_Membership']['fields']['home_phone_token_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_isworkphoneactive_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['isworkphoneactive_c']['labelValue']='IsWorkPhoneActive';
$dictionary['mem_Membership']['fields']['isworkphoneactive_c']['enforced']='';
$dictionary['mem_Membership']['fields']['isworkphoneactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_lastclaimid_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['lastclaimid_c']['labelValue']='LastClaimID';
$dictionary['mem_Membership']['fields']['lastclaimid_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['lastclaimid_c']['enforced']='';
$dictionary['mem_Membership']['fields']['lastclaimid_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_home_address_postalcode_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['home_address_postalcode_c']['group']='home_address_c';
$dictionary['mem_Membership']['fields']['home_address_postalcode_c']['group_label']='LBL_HOME_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_isrebatedeclarationviewed_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['isrebatedeclarationviewed_c']['labelValue']='IsRebateDeclarationViewed';
$dictionary['mem_Membership']['fields']['isrebatedeclarationviewed_c']['enforced']='';
$dictionary['mem_Membership']['fields']['isrebatedeclarationviewed_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_home_address_city_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['home_address_city_c']['group']='home_address_c';
$dictionary['mem_Membership']['fields']['home_address_city_c']['group_label']='LBL_HOME_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_lastcontributionrceiveddate_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['lastcontributionrceiveddate_c']['labelValue']='LastContributionRceivedDate';
$dictionary['mem_Membership']['fields']['lastcontributionrceiveddate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['lastcontributionrceiveddate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_lastcontributionprcesseddate_c.php

 // created: 2020-03-07 09:45:39
$dictionary['mem_Membership']['fields']['lastcontributionprcesseddate_c']['labelValue']='LastContributionPrcessedDate';
$dictionary['mem_Membership']['fields']['lastcontributionprcesseddate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['lastcontributionprcesseddate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_leadname_c.php

 // created: 2020-03-07 09:45:40
$dictionary['mem_Membership']['fields']['leadname_c']['duplicate_merge_dom_value']=0;
$dictionary['mem_Membership']['fields']['leadname_c']['labelValue']='LeadName';
$dictionary['mem_Membership']['fields']['leadname_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['leadname_c']['calculated']='1';
$dictionary['mem_Membership']['fields']['leadname_c']['formula']='related($mem_membership_leads,"full_name")';
$dictionary['mem_Membership']['fields']['leadname_c']['enforced']='1';
$dictionary['mem_Membership']['fields']['leadname_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_last_updated_c.php

 // created: 2020-03-07 09:45:40
$dictionary['mem_Membership']['fields']['last_updated_c']['labelValue']='Last Updated';
$dictionary['mem_Membership']['fields']['last_updated_c']['enforced']='';
$dictionary['mem_Membership']['fields']['last_updated_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_mobile_phone_token_c.php

 // created: 2020-03-07 09:45:41
$dictionary['mem_Membership']['fields']['mobile_phone_token_c']['labelValue']='Mobile Phone Token';
$dictionary['mem_Membership']['fields']['mobile_phone_token_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['mobile_phone_token_c']['enforced']='';
$dictionary['mem_Membership']['fields']['mobile_phone_token_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_medicare_expiry_day_c.php

 // created: 2020-03-07 09:45:41
$dictionary['mem_Membership']['fields']['medicare_expiry_day_c']['labelValue']='Medicare Expiry Day';
$dictionary['mem_Membership']['fields']['medicare_expiry_day_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['medicare_expiry_day_c']['enforced']='';
$dictionary['mem_Membership']['fields']['medicare_expiry_day_c']['dependency']='equal($medicare_card_type_c,"Blue")';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_locationcode_c.php

 // created: 2020-03-07 09:45:41
$dictionary['mem_Membership']['fields']['locationcode_c']['labelValue']='LocationCode';
$dictionary['mem_Membership']['fields']['locationcode_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['locationcode_c']['enforced']='';
$dictionary['mem_Membership']['fields']['locationcode_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_mobile_phone_c.php

 // created: 2020-03-07 09:45:41
$dictionary['mem_Membership']['fields']['mobile_phone_c']['labelValue']='Mobile Phone';
$dictionary['mem_Membership']['fields']['mobile_phone_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['mobile_phone_c']['enforced']='';
$dictionary['mem_Membership']['fields']['mobile_phone_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_medicare_card_type_c.php

 // created: 2020-03-07 09:45:41
$dictionary['mem_Membership']['fields']['medicare_card_type_c']['labelValue']='Medicare Card Type';
$dictionary['mem_Membership']['fields']['medicare_card_type_c']['dependency']='';
$dictionary['mem_Membership']['fields']['medicare_card_type_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_nightly_process_check_c.php

 // created: 2020-03-07 09:45:42
$dictionary['mem_Membership']['fields']['nightly_process_check_c']['labelValue']='Nightly Process Check';
$dictionary['mem_Membership']['fields']['nightly_process_check_c']['enforced']='';
$dictionary['mem_Membership']['fields']['nightly_process_check_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_nightly_process_status_c.php

 // created: 2020-03-07 09:45:43
$dictionary['mem_Membership']['fields']['nightly_process_status_c']['labelValue']='Nightly Process Status';
$dictionary['mem_Membership']['fields']['nightly_process_status_c']['dependency']='';
$dictionary['mem_Membership']['fields']['nightly_process_status_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_postal_address_state_c.php

 // created: 2020-03-07 09:45:44
$dictionary['mem_Membership']['fields']['postal_address_state_c']['group']='postal_address_c';
$dictionary['mem_Membership']['fields']['postal_address_state_c']['group_label']='LBL_POSTAL_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_postal_address_postalcode_c.php

 // created: 2020-03-07 09:45:44
$dictionary['mem_Membership']['fields']['postal_address_postalcode_c']['group']='postal_address_c';
$dictionary['mem_Membership']['fields']['postal_address_postalcode_c']['group_label']='LBL_POSTAL_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_postal_address_street_c.php

 // created: 2020-03-07 09:45:44
$dictionary['mem_Membership']['fields']['postal_address_street_c']['group']='postal_address_c';
$dictionary['mem_Membership']['fields']['postal_address_street_c']['group_label']='LBL_POSTAL_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_postal_address_city_c.php

 // created: 2020-03-07 09:45:44
$dictionary['mem_Membership']['fields']['postal_address_city_c']['group']='postal_address_c';
$dictionary['mem_Membership']['fields']['postal_address_city_c']['group_label']='LBL_POSTAL_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_postal_address_country_c.php

 // created: 2020-03-07 09:45:44
$dictionary['mem_Membership']['fields']['postal_address_country_c']['group']='postal_address_c';
$dictionary['mem_Membership']['fields']['postal_address_country_c']['group_label']='LBL_POSTAL_ADDRESS';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_office_phone_c.php

 // created: 2020-03-07 09:45:44

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_contact_num_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_contact_num_c']['labelValue']='Rebate Contact Num';
$dictionary['mem_Membership']['fields']['rebate_contact_num_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebate_contact_num_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_contact_num_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_product_rate_code_desc_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['product_rate_code_desc_c']['labelValue']='Product Rate Code Desc';
$dictionary['mem_Membership']['fields']['product_rate_code_desc_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['product_rate_code_desc_c']['enforced']='';
$dictionary['mem_Membership']['fields']['product_rate_code_desc_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_medicardexpiryyear_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_medicardexpiryyear_c']['labelValue']='Rebate Medicare Card Expiry Year';
$dictionary['mem_Membership']['fields']['rebate_medicardexpiryyear_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebate_medicardexpiryyear_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_medicardexpiryyear_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_product_rate_code_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['product_rate_code_c']['labelValue']='Product Rate Code';
$dictionary['mem_Membership']['fields']['product_rate_code_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['product_rate_code_c']['enforced']='';
$dictionary['mem_Membership']['fields']['product_rate_code_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_postaddres_postalcode_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_postaddres_postalcode_c']['group']='rebate_postaddres_c';
$dictionary['mem_Membership']['fields']['rebate_postaddres_postalcode_c']['group_label']='LBL_REBATE_POSTADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_post_address_effective_date_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['post_address_effective_date_c']['labelValue']='Postal Address Effective Date';
$dictionary['mem_Membership']['fields']['post_address_effective_date_c']['enforced']='';
$dictionary['mem_Membership']['fields']['post_address_effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_first_name_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_first_name_c']['labelValue']='Rebate First Name';
$dictionary['mem_Membership']['fields']['rebate_first_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebate_first_name_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_first_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_gender_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_gender_c']['labelValue']='Rebate Gender';
$dictionary['mem_Membership']['fields']['rebate_gender_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebate_gender_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_gender_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_homeaddres_city_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_homeaddres_city_c']['group']='rebate_homeaddres_c';
$dictionary['mem_Membership']['fields']['rebate_homeaddres_city_c']['group_label']='LBL_REBATE_HOMEADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_homeaddres_state_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_homeaddres_state_c']['group']='rebate_homeaddres_c';
$dictionary['mem_Membership']['fields']['rebate_homeaddres_state_c']['group_label']='LBL_REBATE_HOMEADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebatestatus_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebatestatus_c']['labelValue']='RebateStatus';
$dictionary['mem_Membership']['fields']['rebatestatus_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebatestatus_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebatestatus_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_medicardexpirymonth_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_medicardexpirymonth_c']['labelValue']='Rebate Medicare Card Expiry Month';
$dictionary['mem_Membership']['fields']['rebate_medicardexpirymonth_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebate_medicardexpirymonth_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_medicardexpirymonth_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebatepercentage_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebatepercentage_c']['labelValue']='RebatePercentage';
$dictionary['mem_Membership']['fields']['rebatepercentage_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebatepercentage_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_medicarecardnum_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_medicarecardnum_c']['labelValue']='Rebate MedicareCardNum';
$dictionary['mem_Membership']['fields']['rebate_medicarecardnum_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebate_medicarecardnum_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_medicarecardnum_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_homeaddres_street_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_homeaddres_street_c']['group']='rebate_homeaddres_c';
$dictionary['mem_Membership']['fields']['rebate_homeaddres_street_c']['group_label']='LBL_REBATE_HOMEADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebatestatuseffectivedate_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebatestatuseffectivedate_c']['labelValue']='RebateStatusEffectiveDate';
$dictionary['mem_Membership']['fields']['rebatestatuseffectivedate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebatestatuseffectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_postaddres_country_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_postaddres_country_c']['group']='rebate_postaddres_c';
$dictionary['mem_Membership']['fields']['rebate_postaddres_country_c']['group_label']='LBL_REBATE_POSTADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_postaddres_street_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_postaddres_street_c']['group']='rebate_postaddres_c';
$dictionary['mem_Membership']['fields']['rebate_postaddres_street_c']['group_label']='LBL_REBATE_POSTADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_homeaddres_postalcode_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_homeaddres_postalcode_c']['group']='rebate_homeaddres_c';
$dictionary['mem_Membership']['fields']['rebate_homeaddres_postalcode_c']['group_label']='LBL_REBATE_HOMEADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_homeaddres_country_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_homeaddres_country_c']['group']='rebate_homeaddres_c';
$dictionary['mem_Membership']['fields']['rebate_homeaddres_country_c']['group_label']='LBL_REBATE_HOMEADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_last_name_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_last_name_c']['labelValue']='Rebate Last Name';
$dictionary['mem_Membership']['fields']['rebate_last_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebate_last_name_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_last_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_postaddres_city_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_postaddres_city_c']['group']='rebate_postaddres_c';
$dictionary['mem_Membership']['fields']['rebate_postaddres_city_c']['group_label']='LBL_REBATE_POSTADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_postaddres_state_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_postaddres_state_c']['group']='rebate_postaddres_c';
$dictionary['mem_Membership']['fields']['rebate_postaddres_state_c']['group_label']='LBL_REBATE_POSTADDRES';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_dob_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_dob_c']['labelValue']='Rebate DOB';
$dictionary['mem_Membership']['fields']['rebate_dob_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebate_dob_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_dob_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_medicare_expiry_day_c.php

 // created: 2020-03-07 09:45:45
$dictionary['mem_Membership']['fields']['rebate_medicare_expiry_day_c']['labelValue']='Rebate Medicare Expiry Day';
$dictionary['mem_Membership']['fields']['rebate_medicare_expiry_day_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['rebate_medicare_expiry_day_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_medicare_expiry_day_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_work_phone_token_c.php

 // created: 2020-03-07 09:45:46
$dictionary['mem_Membership']['fields']['work_phone_token_c']['labelValue']='Work Phone Token';
$dictionary['mem_Membership']['fields']['work_phone_token_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['work_phone_token_c']['enforced']='';
$dictionary['mem_Membership']['fields']['work_phone_token_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_send_via_email_c.php

 // created: 2020-03-07 09:45:46
$dictionary['mem_Membership']['fields']['send_via_email_c']['duplicate_merge_dom_value']=0;
$dictionary['mem_Membership']['fields']['send_via_email_c']['labelValue']='Send Via Email';
$dictionary['mem_Membership']['fields']['send_via_email_c']['calculated']='true';
$dictionary['mem_Membership']['fields']['send_via_email_c']['formula']='related($mem_membership_leads,"send_via_email_c")';
$dictionary['mem_Membership']['fields']['send_via_email_c']['enforced']='true';
$dictionary['mem_Membership']['fields']['send_via_email_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_send_visa_sms_c.php

 // created: 2020-03-07 09:45:46
$dictionary['mem_Membership']['fields']['send_visa_sms_c']['labelValue']='Send Via SMS';
$dictionary['mem_Membership']['fields']['send_visa_sms_c']['formula']='related($mem_membership_leads,"send_vis_sms_c")';
$dictionary['mem_Membership']['fields']['send_visa_sms_c']['enforced']='false';
$dictionary['mem_Membership']['fields']['send_visa_sms_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_siteeffectivedate_c.php

 // created: 2020-03-07 09:45:46
$dictionary['mem_Membership']['fields']['siteeffectivedate_c']['labelValue']='SiteEffectiveDate';
$dictionary['mem_Membership']['fields']['siteeffectivedate_c']['enforced']='';
$dictionary['mem_Membership']['fields']['siteeffectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_sitecode_c.php

 // created: 2020-03-07 09:45:46
$dictionary['mem_Membership']['fields']['sitecode_c']['labelValue']='SiteCode';
$dictionary['mem_Membership']['fields']['sitecode_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['sitecode_c']['enforced']='';
$dictionary['mem_Membership']['fields']['sitecode_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_work_phone_c.php

 // created: 2020-03-07 09:45:46
$dictionary['mem_Membership']['fields']['work_phone_c']['labelValue']='Work phone';
$dictionary['mem_Membership']['fields']['work_phone_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['mem_Membership']['fields']['work_phone_c']['enforced']='';
$dictionary['mem_Membership']['fields']['work_phone_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/sugarfield_rebate_tier_effective_date_c.php

 // created: 2020-03-07 09:45:46
$dictionary['mem_Membership']['fields']['rebate_tier_effective_date_c']['labelValue']='Rebate Tier Effective Date';
$dictionary['mem_Membership']['fields']['rebate_tier_effective_date_c']['enforced']='';
$dictionary['mem_Membership']['fields']['rebate_tier_effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/more_readonly_fields.php

//crmupdate
//crmupdate

$dictionary['mem_Membership']['fields']['brand_select_c']['readonly']=true;




?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/dataprivacy_mem_membership_1_mem_Membership.php

// created: 2020-03-07 11:16:11
$dictionary["mem_Membership"]["fields"]["dataprivacy_mem_membership_1"] = array (
  'name' => 'dataprivacy_mem_membership_1',
  'type' => 'link',
  'relationship' => 'dataprivacy_mem_membership_1',
  'source' => 'non-db',
  'module' => 'DataPrivacy',
  'bean_name' => 'DataPrivacy',
  'vname' => 'LBL_DATAPRIVACY_MEM_MEMBERSHIP_1_FROM_DATAPRIVACY_TITLE',
  'id_name' => 'dataprivacy_mem_membership_1dataprivacy_ida',
);

?>
<?php
// Merged from custom/Extension/modules/mem_Membership/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['mem_Membership']['full_text_search']=false;

?>
