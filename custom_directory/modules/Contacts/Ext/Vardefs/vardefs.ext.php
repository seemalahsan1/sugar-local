<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/leads_contacts_1_Contacts.php

// created: 2017-08-16 15:10:37
$dictionary["Contact"]["fields"]["leads_contacts_1"] = array (
  'name' => 'leads_contacts_1',
  'type' => 'link',
  'relationship' => 'leads_contacts_1',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'side' => 'right',
  'vname' => 'LBL_LEADS_CONTACTS_1_FROM_CONTACTS_TITLE',
  'id_name' => 'leads_contacts_1leads_ida',
  'link-type' => 'one',
);
$dictionary["Contact"]["fields"]["leads_contacts_1_name"] = array (
  'name' => 'leads_contacts_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_CONTACTS_1_FROM_LEADS_TITLE',
  'save' => true,
  'id_name' => 'leads_contacts_1leads_ida',
  'link' => 'leads_contacts_1',
  'table' => 'leads',
  'module' => 'Leads',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["Contact"]["fields"]["leads_contacts_1leads_ida"] = array (
  'name' => 'leads_contacts_1leads_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_LEADS_CONTACTS_1_FROM_CONTACTS_TITLE_ID',
  'id_name' => 'leads_contacts_1leads_ida',
  'link' => 'leads_contacts_1',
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
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/contacts_cp_communicationpreference_1_Contacts.php

// created: 2017-11-22 16:31:02
$dictionary["Contact"]["fields"]["contacts_cp_communicationpreference_1"] = array (
  'name' => 'contacts_cp_communicationpreference_1',
  'type' => 'link',
  'relationship' => 'contacts_cp_communicationpreference_1',
  'source' => 'non-db',
  'module' => 'CP_CommunicationPreference',
  'bean_name' => 'CP_CommunicationPreference',
  'vname' => 'LBL_CONTACTS_CP_COMMUNICATIONPREFERENCE_1_FROM_CONTACTS_TITLE',
  'id_name' => 'contacts_cp_communicationpreference_1contacts_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/contacts_leads_1_Contacts.php

// created: 2018-05-24 17:13:07
$dictionary["Contact"]["fields"]["contacts_leads_1"] = array (
  'name' => 'contacts_leads_1',
  'type' => 'link',
  'relationship' => 'contacts_leads_1',
  'source' => 'non-db',
  'module' => 'Leads',
  'bean_name' => 'Lead',
  'vname' => 'LBL_CONTACTS_LEADS_1_FROM_CONTACTS_TITLE',
  'id_name' => 'contacts_leads_1contacts_ida',
  'link-type' => 'many',
  'side' => 'left',
);

?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_first_name.php

 // created: 2017-08-16 17:00:27
$dictionary['Contact']['fields']['first_name']['required']=true;
$dictionary['Contact']['fields']['first_name']['audited']=false;
$dictionary['Contact']['fields']['first_name']['massupdate']=false;
$dictionary['Contact']['fields']['first_name']['comments']='First name of the contact';
$dictionary['Contact']['fields']['first_name']['duplicate_merge']='enabled';
$dictionary['Contact']['fields']['first_name']['duplicate_merge_dom_value']='1';
$dictionary['Contact']['fields']['first_name']['merge_filter']='disabled';
$dictionary['Contact']['fields']['first_name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.99',
  'searchable' => true,
);
$dictionary['Contact']['fields']['first_name']['calculated']=false;
$dictionary['Contact']['fields']['first_name']['len']='16';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/mem_membership_contacts_Contacts.php

// created: 2017-08-17 09:28:55
$dictionary["Contact"]["fields"]["mem_membership_contacts"] = array (
  'name' => 'mem_membership_contacts',
  'type' => 'link',
  'relationship' => 'mem_membership_contacts',
  'source' => 'non-db',
  'module' => 'mem_Membership',
  'bean_name' => false,
  'side' => 'right',
  'vname' => 'LBL_MEM_MEMBERSHIP_CONTACTS_FROM_CONTACTS_TITLE',
  'id_name' => 'mem_membership_contactsmem_membership_ida',
  'link-type' => 'one',
);
$dictionary["Contact"]["fields"]["mem_membership_contacts_name"] = array (
  'name' => 'mem_membership_contacts_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_CONTACTS_FROM_MEM_MEMBERSHIP_TITLE',
  'save' => true,
  'id_name' => 'mem_membership_contactsmem_membership_ida',
  'link' => 'mem_membership_contacts',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'name',
);
$dictionary["Contact"]["fields"]["mem_membership_contactsmem_membership_ida"] = array (
  'name' => 'mem_membership_contactsmem_membership_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_CONTACTS_FROM_CONTACTS_TITLE_ID',
  'id_name' => 'mem_membership_contactsmem_membership_ida',
  'link' => 'mem_membership_contacts',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_phone_mobile.php

 // created: 2018-06-01 14:28:56
$dictionary['Contact']['fields']['phone_mobile']['len']='12';
$dictionary['Contact']['fields']['phone_mobile']['audited']=false;
$dictionary['Contact']['fields']['phone_mobile']['massupdate']=false;
$dictionary['Contact']['fields']['phone_mobile']['comments']='Mobile phone number of the contact';
$dictionary['Contact']['fields']['phone_mobile']['duplicate_merge']='enabled';
$dictionary['Contact']['fields']['phone_mobile']['duplicate_merge_dom_value']='1';
$dictionary['Contact']['fields']['phone_mobile']['merge_filter']='disabled';
$dictionary['Contact']['fields']['phone_mobile']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.09',
  'searchable' => true,
);
$dictionary['Contact']['fields']['phone_mobile']['calculated']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_readonly_fields.php

$dictionary['Contact']['fields']['lhc_age_c']['readonly']=true;

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_last_name.php

 // created: 2017-08-16 17:00:53
$dictionary['Contact']['fields']['last_name']['audited']=false;
$dictionary['Contact']['fields']['last_name']['massupdate']=false;
$dictionary['Contact']['fields']['last_name']['comments']='Last name of the contact';
$dictionary['Contact']['fields']['last_name']['duplicate_merge']='enabled';
$dictionary['Contact']['fields']['last_name']['duplicate_merge_dom_value']='1';
$dictionary['Contact']['fields']['last_name']['merge_filter']='disabled';
$dictionary['Contact']['fields']['last_name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.97',
  'searchable' => true,
);
$dictionary['Contact']['fields']['last_name']['calculated']=false;
$dictionary['Contact']['fields']['last_name']['len']='25';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_age_c.php

 // created: 2020-03-07 09:47:07
$dictionary['Contact']['fields']['age_c']['duplicate_merge_dom_value']=0;
$dictionary['Contact']['fields']['age_c']['labelValue']='Age';
$dictionary['Contact']['fields']['age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['age_c']['calculated']='1';
$dictionary['Contact']['fields']['age_c']['formula']='ifElse(equal($birthdate,""),
0,
ageCalculator($birthdate)
)';
$dictionary['Contact']['fields']['age_c']['enforced']='1';
$dictionary['Contact']['fields']['age_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_card_number_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['card_number_c']['labelValue']='Card Number';
$dictionary['Contact']['fields']['card_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['card_number_c']['enforced']='';
$dictionary['Contact']['fields']['card_number_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_endstudentdate_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['endstudentdate_c']['labelValue']='EndStudentDate';
$dictionary['Contact']['fields']['endstudentdate_c']['enforced']='';
$dictionary['Contact']['fields']['endstudentdate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_brand_select_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['brand_select_c']['labelValue']='Brand';
$dictionary['Contact']['fields']['brand_select_c']['dependency']='';
$dictionary['Contact']['fields']['brand_select_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_endchilddate_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['endchilddate_c']['labelValue']='EndChildDate';
$dictionary['Contact']['fields']['endchilddate_c']['enforced']='';
$dictionary['Contact']['fields']['endchilddate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_cardstatuseffectivedate_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['cardstatuseffectivedate_c']['labelValue']='CardStatusEffectiveDate';
$dictionary['Contact']['fields']['cardstatuseffectivedate_c']['enforced']='';
$dictionary['Contact']['fields']['cardstatuseffectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_copy_lead_home_address_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['copy_lead_home_address_c']['labelValue']='Copy Home Address From Lead';
$dictionary['Contact']['fields']['copy_lead_home_address_c']['enforced']='';
$dictionary['Contact']['fields']['copy_lead_home_address_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_expiry_year_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['expiry_year_c']['labelValue']='Expiry Year';
$dictionary['Contact']['fields']['expiry_year_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['expiry_year_c']['enforced']='';
$dictionary['Contact']['fields']['expiry_year_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_card_status_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['card_status_c']['labelValue']='Card Status';
$dictionary['Contact']['fields']['card_status_c']['dependency']='';
$dictionary['Contact']['fields']['card_status_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_expiry_month_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['expiry_month_c']['labelValue']='Expiry Month';
$dictionary['Contact']['fields']['expiry_month_c']['dependency']='';
$dictionary['Contact']['fields']['expiry_month_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_copy_lead_postal_address_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['copy_lead_postal_address_c']['labelValue']='Copy Postal Address From Lead';
$dictionary['Contact']['fields']['copy_lead_postal_address_c']['enforced']='';
$dictionary['Contact']['fields']['copy_lead_postal_address_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_current_fund_info_frm_lead_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['current_fund_info_frm_lead_c']['labelValue']='Copy Current Fund Info from Lead';
$dictionary['Contact']['fields']['current_fund_info_frm_lead_c']['enforced']='';
$dictionary['Contact']['fields']['current_fund_info_frm_lead_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_concurrencytoken_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['concurrencytoken_c']['labelValue']='ConcurrencyToken';
$dictionary['Contact']['fields']['concurrencytoken_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['concurrencytoken_c']['enforced']='';
$dictionary['Contact']['fields']['concurrencytoken_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_dnc_image_c.php

 // created: 2020-03-07 09:47:09
$dictionary['Contact']['fields']['dnc_image_c']['duplicate_merge_dom_value']=0;

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_hambs_person_id_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['hambs_person_id_c']['labelValue']='HAMBS Person id';
$dictionary['Contact']['fields']['hambs_person_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['hambs_person_id_c']['enforced']='';
$dictionary['Contact']['fields']['hambs_person_id_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_isphoneworkactive_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['isphoneworkactive_c']['labelValue']='IsPhoneWorkActive';
$dictionary['Contact']['fields']['isphoneworkactive_c']['enforced']='';
$dictionary['Contact']['fields']['isphoneworkactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_lhcisoverride_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['lhcisoverride_c']['labelValue']='LhcIsOverride';
$dictionary['Contact']['fields']['lhcisoverride_c']['enforced']='';
$dictionary['Contact']['fields']['lhcisoverride_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_lhcprevioushealthfundpaidhos_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['lhcprevioushealthfundpaidhos_c']['labelValue']='LhcPreviousHealthFundPaidHos';
$dictionary['Contact']['fields']['lhcprevioushealthfundpaidhos_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['lhcprevioushealthfundpaidhos_c']['enforced']='';
$dictionary['Contact']['fields']['lhcprevioushealthfundpaidhos_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_ishospitalcovervariation_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['ishospitalcovervariation_c']['labelValue']='IsHospitalCoverVariation';
$dictionary['Contact']['fields']['ishospitalcovervariation_c']['enforced']='';
$dictionary['Contact']['fields']['ishospitalcovervariation_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_issue_number_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['issue_number_c']['labelValue']='Issue Number';
$dictionary['Contact']['fields']['issue_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['issue_number_c']['enforced']='';
$dictionary['Contact']['fields']['issue_number_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_home_address_effective_date_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['home_address_effective_date_c']['labelValue']='Home Address Effective date';
$dictionary['Contact']['fields']['home_address_effective_date_c']['enforced']='';
$dictionary['Contact']['fields']['home_address_effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_ispreexistingailmentoverride_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['ispreexistingailmentoverride_c']['labelValue']='IsPreexistingAilmentOverride';
$dictionary['Contact']['fields']['ispreexistingailmentoverride_c']['enforced']='';
$dictionary['Contact']['fields']['ispreexistingailmentoverride_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_lhc_age_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['lhc_age_c']['labelValue']='LHCEntryAge';
$dictionary['Contact']['fields']['lhc_age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['lhc_age_c']['enforced']='false';
$dictionary['Contact']['fields']['lhc_age_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_ischilddependant_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['ischilddependant_c']['labelValue']='IsChildDependant';
$dictionary['Contact']['fields']['ischilddependant_c']['enforced']='';
$dictionary['Contact']['fields']['ischilddependant_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_lhcisentryageexempt_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['lhcisentryageexempt_c']['labelValue']='LhcIsEntryAgeExempt';
$dictionary['Contact']['fields']['lhcisentryageexempt_c']['enforced']='';
$dictionary['Contact']['fields']['lhcisentryageexempt_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_is_postal_active_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['is_postal_active_c']['labelValue']='Is Postal Address Active';
$dictionary['Contact']['fields']['is_postal_active_c']['enforced']='';
$dictionary['Contact']['fields']['is_postal_active_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_ispersonalemailactive_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['ispersonalemailactive_c']['labelValue']='IsPersonalEmailActive';
$dictionary['Contact']['fields']['ispersonalemailactive_c']['enforced']='';
$dictionary['Contact']['fields']['ispersonalemailactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_gender_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['gender_c']['labelValue']='Gender';
$dictionary['Contact']['fields']['gender_c']['dependency']='';
$dictionary['Contact']['fields']['gender_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_ispersonalemailconsent_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['ispersonalemailconsent_c']['labelValue']='IsPersonalEmailConsenttoEmail';
$dictionary['Contact']['fields']['ispersonalemailconsent_c']['enforced']='';
$dictionary['Contact']['fields']['ispersonalemailconsent_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_issue_date_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['issue_date_c']['labelValue']='Issue Date';
$dictionary['Contact']['fields']['issue_date_c']['enforced']='';
$dictionary['Contact']['fields']['issue_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_isphonehomeactive_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['isphonehomeactive_c']['labelValue']='IsPhoneHomeActive';
$dictionary['Contact']['fields']['isphonehomeactive_c']['enforced']='';
$dictionary['Contact']['fields']['isphonehomeactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_isrebateapplicant_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['isrebateapplicant_c']['labelValue']='IsRebateApplicant';
$dictionary['Contact']['fields']['isrebateapplicant_c']['enforced']='';
$dictionary['Contact']['fields']['isrebateapplicant_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_ismobileactive_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['ismobileactive_c']['labelValue']='IsMobileActive';
$dictionary['Contact']['fields']['ismobileactive_c']['enforced']='';
$dictionary['Contact']['fields']['ismobileactive_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_lhc_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['lhc_c']['labelValue']='LHC %';
$dictionary['Contact']['fields']['lhc_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['lhc_c']['enforced']='';
$dictionary['Contact']['fields']['lhc_c']['dependency']='equal($since_31st_age_c,"no")';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_is_home_active_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['is_home_active_c']['labelValue']='Is Home Address Active';
$dictionary['Contact']['fields']['is_home_active_c']['enforced']='';
$dictionary['Contact']['fields']['is_home_active_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_isancillarycovervariation_c.php

 // created: 2020-03-07 09:47:10
$dictionary['Contact']['fields']['isancillarycovervariation_c']['labelValue']='IsAncillaryCoverVariation';
$dictionary['Contact']['fields']['isancillarycovervariation_c']['enforced']='';
$dictionary['Contact']['fields']['isancillarycovervariation_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecard_expiry_year_c.php

 // created: 2020-03-07 09:47:12
$dictionary['Contact']['fields']['medicarecard_expiry_year_c']['labelValue']='Medicarecard Expiry Year';
$dictionary['Contact']['fields']['medicarecard_expiry_year_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['medicarecard_expiry_year_c']['enforced']='';
$dictionary['Contact']['fields']['medicarecard_expiry_year_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecard_given_name_c.php

 // created: 2020-03-07 09:47:14
$dictionary['Contact']['fields']['medicarecard_given_name_c']['labelValue']='Medicarecard Given Name';
$dictionary['Contact']['fields']['medicarecard_given_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['medicarecard_given_name_c']['enforced']='';
$dictionary['Contact']['fields']['medicarecard_given_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecard_middle_name_c.php

 // created: 2020-03-07 09:47:15
$dictionary['Contact']['fields']['medicarecard_middle_name_c']['labelValue']='Medicarecard Middle Name';
$dictionary['Contact']['fields']['medicarecard_middle_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['medicarecard_middle_name_c']['enforced']='';
$dictionary['Contact']['fields']['medicarecard_middle_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecard_ref_number_c.php

 // created: 2020-03-07 09:47:17
$dictionary['Contact']['fields']['medicarecard_ref_number_c']['labelValue']='Medicarecard Reference Number';
$dictionary['Contact']['fields']['medicarecard_ref_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['medicarecard_ref_number_c']['enforced']='';
$dictionary['Contact']['fields']['medicarecard_ref_number_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecard_surname_c.php

 // created: 2020-03-07 09:47:19
$dictionary['Contact']['fields']['medicarecard_surname_c']['labelValue']='Medicarecard Surname';
$dictionary['Contact']['fields']['medicarecard_surname_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['medicarecard_surname_c']['enforced']='';
$dictionary['Contact']['fields']['medicarecard_surname_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_rebate_dependant_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['rebate_dependant_c']['labelValue']='Rebate Dependant';
$dictionary['Contact']['fields']['rebate_dependant_c']['enforced']='';
$dictionary['Contact']['fields']['rebate_dependant_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_middlename_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['middlename_c']['labelValue']='MiddleName';
$dictionary['Contact']['fields']['middlename_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['middlename_c']['enforced']='';
$dictionary['Contact']['fields']['middlename_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mobileconcurrentsession_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['mobileconcurrentsession_c']['labelValue']='MobileConcurrentSession';
$dictionary['Contact']['fields']['mobileconcurrentsession_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['mobileconcurrentsession_c']['enforced']='';
$dictionary['Contact']['fields']['mobileconcurrentsession_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_rebate_dob_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['rebate_dob_c']['labelValue']='Rebate DOB';
$dictionary['Contact']['fields']['rebate_dob_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['rebate_dob_c']['enforced']='';
$dictionary['Contact']['fields']['rebate_dob_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_member_number_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['member_number_c']['labelValue']='Previous Member Number';
$dictionary['Contact']['fields']['member_number_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['member_number_c']['enforced']='';
$dictionary['Contact']['fields']['member_number_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_phonehomeconcurrencytoken_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['phonehomeconcurrencytoken_c']['labelValue']='PhoneHomeConcurrencyToken';
$dictionary['Contact']['fields']['phonehomeconcurrencytoken_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['phonehomeconcurrencytoken_c']['enforced']='';
$dictionary['Contact']['fields']['phonehomeconcurrencytoken_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_pref_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['pref_c']['duplicate_merge_dom_value']=0;

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_personeffectivedate_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['personeffectivedate_c']['labelValue']='PersonEffectiveDate';
$dictionary['Contact']['fields']['personeffectivedate_c']['enforced']='';
$dictionary['Contact']['fields']['personeffectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_membership_joining_date_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['membership_joining_date_c']['labelValue']='Membership Joining Date';
$dictionary['Contact']['fields']['membership_joining_date_c']['formula']='related($leads,"join_date_c")';
$dictionary['Contact']['fields']['membership_joining_date_c']['enforced']='false';
$dictionary['Contact']['fields']['membership_joining_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_personalemailpreferredformat_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['personalemailpreferredformat_c']['labelValue']='PersonalEmailPreferredFormat';
$dictionary['Contact']['fields']['personalemailpreferredformat_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['personalemailpreferredformat_c']['enforced']='';
$dictionary['Contact']['fields']['personalemailpreferredformat_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_personalemail_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['personalemail_c']['labelValue']='PersonalEmail';
$dictionary['Contact']['fields']['personalemail_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['personalemail_c']['enforced']='';
$dictionary['Contact']['fields']['personalemail_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_membership_effective_date_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['membership_effective_date_c']['duplicate_merge_dom_value']=0;
$dictionary['Contact']['fields']['membership_effective_date_c']['labelValue']='Membership Effective Date';
$dictionary['Contact']['fields']['membership_effective_date_c']['calculated']='true';
$dictionary['Contact']['fields']['membership_effective_date_c']['formula']='$membership_joining_date_c';
$dictionary['Contact']['fields']['membership_effective_date_c']['enforced']='true';
$dictionary['Contact']['fields']['membership_effective_date_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_rebate_first_name_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['rebate_first_name_c']['labelValue']='Rebate first name';
$dictionary['Contact']['fields']['rebate_first_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['rebate_first_name_c']['enforced']='';
$dictionary['Contact']['fields']['rebate_first_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_personalemailconcurrencytoke_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['personalemailconcurrencytoke_c']['labelValue']='PersonalEmailConcurrencyToken';
$dictionary['Contact']['fields']['personalemailconcurrencytoke_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['personalemailconcurrencytoke_c']['enforced']='';
$dictionary['Contact']['fields']['personalemailconcurrencytoke_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_rebate_gender_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['rebate_gender_c']['labelValue']='Rebate Gender';
$dictionary['Contact']['fields']['rebate_gender_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['rebate_gender_c']['enforced']='';
$dictionary['Contact']['fields']['rebate_gender_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicare_expiry_month_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['medicare_expiry_month_c']['labelValue']='Medicarecard Expiry Month';
$dictionary['Contact']['fields']['medicare_expiry_month_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['medicare_expiry_month_c']['enforced']='';
$dictionary['Contact']['fields']['medicare_expiry_month_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_rebate_last_name_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['rebate_last_name_c']['labelValue']='Rebate last name';
$dictionary['Contact']['fields']['rebate_last_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['rebate_last_name_c']['enforced']='';
$dictionary['Contact']['fields']['rebate_last_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_membershippersonstatusreason_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['membershippersonstatusreason_c']['labelValue']='MembershipPersonStatusReason';
$dictionary['Contact']['fields']['membershippersonstatusreason_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['membershippersonstatusreason_c']['enforced']='';
$dictionary['Contact']['fields']['membershippersonstatusreason_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_postal_address_effectivedate_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['postal_address_effectivedate_c']['labelValue']='Postal Address Effective Date';
$dictionary['Contact']['fields']['postal_address_effectivedate_c']['enforced']='';
$dictionary['Contact']['fields']['postal_address_effectivedate_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_phoneworkconcurrencytoken_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['phoneworkconcurrencytoken_c']['labelValue']='PhoneWorkConcurrencyToken';
$dictionary['Contact']['fields']['phoneworkconcurrencytoken_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['phoneworkconcurrencytoken_c']['enforced']='';
$dictionary['Contact']['fields']['phoneworkconcurrencytoken_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_membership_person_status_c.php

 // created: 2020-03-07 09:47:21
$dictionary['Contact']['fields']['membership_person_status_c']['labelValue']='Membership Person Status';
$dictionary['Contact']['fields']['membership_person_status_c']['dependency']='';
$dictionary['Contact']['fields']['membership_person_status_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_retained_age_based_dis_age_c.php

 // created: 2020-03-07 09:47:22
$dictionary['Contact']['fields']['retained_age_based_dis_age_c']['labelValue']='Retained Age Based Discount Age Override';
$dictionary['Contact']['fields']['retained_age_based_dis_age_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['retained_age_based_dis_age_c']['enforced']='';
$dictionary['Contact']['fields']['retained_age_based_dis_age_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_age_group_c.php

 // created: 2020-03-07 10:29:14
$dictionary['Contact']['fields']['age_group_c']['labelValue']='Age Group';
$dictionary['Contact']['fields']['age_group_c']['dependency']='';
$dictionary['Contact']['fields']['age_group_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/make_search_disable.php


$dictionary['Contact']['fields']['description']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Contact']['fields']['phone_home']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Contact']['fields']['phone_work']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Contact']['fields']['phone_other']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Contact']['fields']['phone_fax']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);
$dictionary['Contact']['fields']['primary_address_street']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);$dictionary['Contact']['fields']['alt_address_street']['full_text_search']=array('enabled' => '0','boost' => '1','searchable' => false,);


?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/make_personal_disable.php


$dictionary['Contact']['fields']['salutation']['pii']=false;
$dictionary['Contact']['fields']['title']['pii']=false;
$dictionary['Contact']['fields']['facebook']['pii']=false;
$dictionary['Contact']['fields']['twitter']['pii']=false;
$dictionary['Contact']['fields']['googleplus']['pii']=false;
$dictionary['Contact']['fields']['phone_home']['pii']=false;
$dictionary['Contact']['fields']['phone_other']['pii']=false;
$dictionary['Contact']['fields']['phone_fax']['pii']=false;
$dictionary['Contact']['fields']['primary_address_street']['pii']=false;
$dictionary['Contact']['fields']['primary_address_city']['pii']=false;
$dictionary['Contact']['fields']['primary_address_state']['pii']=false;
$dictionary['Contact']['fields']['primary_address_postalcode']['pii']=false;
$dictionary['Contact']['fields']['primary_address_country']['pii']=false;
$dictionary['Contact']['fields']['alt_address_street']['pii']=false;
$dictionary['Contact']['fields']['alt_address_city']['pii']=false;
$dictionary['Contact']['fields']['alt_address_state']['pii']=false;
$dictionary['Contact']['fields']['alt_address_postalcode']['pii']=false;
$dictionary['Contact']['fields']['alt_address_country']['pii']=false;
$dictionary['Contact']['fields']['assistant']['pii']=false;
$dictionary['Contact']['fields']['assistant_phone']['pii']=false;
$dictionary['Contact']['fields']['birthdate']['pii']=false;

?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/make_personal_enable.php



?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/make_search_enable.php



?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/more_readonly_fields.php

//crmupdate
//crmupdate
$dictionary['Contact']['fields']['brand_select_c']['readonly']=true;


 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_since_31st_age_c.php

 // created: 2021-01-15 09:46:01
$dictionary['Contact']['fields']['since_31st_age_c']['labelValue']='Have you had continuous private hospital cover since your 31st Birthday?';
$dictionary['Contact']['fields']['since_31st_age_c']['dependency']='';
$dictionary['Contact']['fields']['since_31st_age_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_current_fund_c.php

 // created: 2021-02-23 18:21:46
$dictionary['Contact']['fields']['current_fund_c']['labelValue']='Current Fund';
$dictionary['Contact']['fields']['current_fund_c']['dependency']='';
$dictionary['Contact']['fields']['current_fund_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_personid_c.php

 // created: 2021-02-23 18:22:00
$dictionary['Contact']['fields']['personid_c']['labelValue']='PersonId';
$dictionary['Contact']['fields']['personid_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['personid_c']['enforced']='';
$dictionary['Contact']['fields']['personid_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_middle_name_c.php

 // created: 2021-04-06 18:24:51
$dictionary['Contact']['fields']['middle_name_c']['labelValue']='Middle Name';
$dictionary['Contact']['fields']['middle_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['middle_name_c']['enforced']='';
$dictionary['Contact']['fields']['middle_name_c']['dependency']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/to_include_middle_name_in_name.php


$dictionary['Contact']['fields']['name']['fields']=array('first_name', 'middle_name_c' , 'last_name', 'salutation', 'title');
$dictionary['Contact']['fields']['name']['db_concat_fields']=array(0=>'first_name', 1=>'middle_name_c', 2=>'last_name');
$dictionary['Contact']['fields']['middle_name_c']['unified_search']=true;

$dictionary['Contact']['fields']['full_name']['fields']=array('first_name', 'middle_name_c' , 'last_name', 'salutation', 'title');
$dictionary['Contact']['fields']['full_name']['db_concat_fields']=array(0=>'first_name', 1=>'middle_name_c', 2=>'last_name');

$dictionary['Contact']['name_format_map']= array(
        'f' => 'first_name',
		'm' => 'middle_name_c',
        'l' => 'last_name',
        's' => 'salutation',
        't' => 'title',
    );




?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_salutation.php

 // created: 2021-06-15 19:02:22
$dictionary['Contact']['fields']['salutation']['default']='';
$dictionary['Contact']['fields']['salutation']['len']=100;
$dictionary['Contact']['fields']['salutation']['comments']='Contact salutation (e.g., Mr, Ms)';
$dictionary['Contact']['fields']['salutation']['duplicate_merge']='enabled';
$dictionary['Contact']['fields']['salutation']['duplicate_merge_dom_value']='1';
$dictionary['Contact']['fields']['salutation']['merge_filter']='disabled';
$dictionary['Contact']['fields']['salutation']['calculated']=false;
$dictionary['Contact']['fields']['salutation']['dependency']=false;
$dictionary['Contact']['fields']['salutation']['hidemassupdate']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/brand_value_autofill.php


$dictionary["Contact"]["fields"]["leads_contacts_1_name"]['populate_list'] = array(
		'brand_select_c' => 'brand_select_c',
		
	);


?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_anonymousip_c.php

 // created: 2021-10-21 14:25:54

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_do_not_call_reason_c.php

 // created: 2021-10-21 14:26:06

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_inferred_company_c.php

 // created: 2021-10-21 14:26:17

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_inferred_country_c.php

 // created: 2021-10-21 14:26:28

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_middle_name_c.php

 // created: 2021-10-21 14:26:39

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_rating_c.php

 // created: 2021-10-21 14:26:51

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_role_c.php

 // created: 2021-10-21 14:27:01

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_site_c.php

 // created: 2021-10-21 14:27:13

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_unsubscribed_c.php

 // created: 2021-10-21 14:27:24

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_unsubscribed_reason_c.php

 // created: 2021-10-21 14:27:36

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_unsubscribed_date_c.php

 // created: 2021-10-21 14:27:46

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_mrkto2_invalid_email_date_c.php

 // created: 2021-10-21 14:27:57

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_previous_healthfund_c.php

 // created: 2021-10-28 17:36:03
$dictionary['Contact']['fields']['previous_healthfund_c']['labelValue']='Previous Health Fund';
$dictionary['Contact']['fields']['previous_healthfund_c']['required_formula']='';
$dictionary['Contact']['fields']['previous_healthfund_c']['readonly_formula']='';
$dictionary['Contact']['fields']['previous_healthfund_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_previous_healthfund_join_dat_c.php

 // created: 2021-10-28 17:40:44
$dictionary['Contact']['fields']['previous_healthfund_join_dat_c']['labelValue']='Previous Health Fund Join Date';
$dictionary['Contact']['fields']['previous_healthfund_join_dat_c']['enforced']='';
$dictionary['Contact']['fields']['previous_healthfund_join_dat_c']['dependency']='not(isInList($previous_healthfund_c,createList("None","")))';
$dictionary['Contact']['fields']['previous_healthfund_join_dat_c']['required_formula']='';
$dictionary['Contact']['fields']['previous_healthfund_join_dat_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_previous_healthfund_mem_id_c.php

 // created: 2021-10-28 17:41:05
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['labelValue']='Previous Health Fund Membership ID';
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['enforced']='';
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['dependency']='not(isInList($previous_healthfund_c,createList("None","")))';
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['required_formula']='';
$dictionary['Contact']['fields']['previous_healthfund_mem_id_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_previous_healthfund_rate_cod_c.php

 // created: 2021-10-28 17:41:39
$dictionary['Contact']['fields']['previous_healthfund_rate_cod_c']['labelValue']='Previous Health Fund Rate Cod';
$dictionary['Contact']['fields']['previous_healthfund_rate_cod_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['previous_healthfund_rate_cod_c']['enforced']='';
$dictionary['Contact']['fields']['previous_healthfund_rate_cod_c']['dependency']='not(isInList($previous_healthfund_c,createList("None","")))';
$dictionary['Contact']['fields']['previous_healthfund_rate_cod_c']['required_formula']='';
$dictionary['Contact']['fields']['previous_healthfund_rate_cod_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecardnumber_c.php

 // created: 2018-07-30 09:49:42
$dictionary['Contact']['fields']['medicarecardnumber_c']['labelValue']='Medicare Card Number';
$dictionary['Contact']['fields']['medicarecardnumber_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['medicarecardnumber_c']['enforced']='';
//$dictionary['Contact']['fields']['medicarecardnumber_c']['dependency']='not(equal($relationship_code_c,"Baby"))';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecardreferencenumber_c.php

 // created: 2018-07-30 09:52:11
$dictionary['Contact']['fields']['medicarecardreferencenumber_c']['labelValue']='Medicare Card Reference Number';
//$dictionary['Contact']['fields']['medicarecardreferencenumber_c']['dependency']='and
//(
//greaterThan(strlen($medicarecardnumber_c),0),
//not(equal($relationship_code_c,"Baby"))
//)';
$dictionary['Contact']['fields']['medicarecardreferencenumber_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecardexpiryyear_c.php

 // created: 2018-07-30 10:06:25
$dictionary['Contact']['fields']['medicarecardexpiryyear_c']['labelValue']='Medicare Card ExpiryYear';
$dictionary['Contact']['fields']['medicarecardexpiryyear_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
//$dictionary['Contact']['fields']['medicarecardexpiryyear_c']['formula']='and
//(
//greaterThan(strlen($medicarecardnumber_c),0),
//not(equal($relationship_code_c,"Baby"))
//)';
//$dictionary['Contact']['fields']['medicarecardexpiryyear_c']['enforced']='false';
//$dictionary['Contact']['fields']['medicarecardexpiryyear_c']['dependency']='and
//(
//greaterThan(strlen($medicarecardnumber_c),0),
//not(equal($relationship_code_c,"Baby"))
//)';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecardsurname_c.php

 // created: 2018-07-30 09:52:37
$dictionary['Contact']['fields']['medicarecardsurname_c']['labelValue']='Medicare Card Surname';
$dictionary['Contact']['fields']['medicarecardsurname_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['medicarecardsurname_c']['enforced']='';
//$dictionary['Contact']['fields']['medicarecardsurname_c']['dependency']='and
//(
//greaterThan(strlen($medicarecardnumber_c),0),
//not(equal($relationship_code_c,"Baby"))
//)';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecardexpirymonth_c.php

 // created: 2018-07-30 09:50:51
$dictionary['Contact']['fields']['medicarecardexpirymonth_c']['labelValue']='Medicare Card Expiry Month';
//$dictionary['Contact']['fields']['medicarecardexpirymonth_c']['dependency']='and(
//greaterThan(strlen($medicarecardnumber_c),0),
//not(equal($relationship_code_c,"Baby"))
//)';
$dictionary['Contact']['fields']['medicarecardexpirymonth_c']['visibility_grid']='';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_medicarecardgivenname_c.php

 // created: 2018-07-30 09:51:42
$dictionary['Contact']['fields']['medicarecardgivenname_c']['labelValue']='Medicare Card Given Name';
$dictionary['Contact']['fields']['medicarecardgivenname_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['medicarecardgivenname_c']['enforced']='';
//$dictionary['Contact']['fields']['medicarecardgivenname_c']['dependency']='and
//(
//greaterThan(strlen($medicarecardnumber_c),0),
//not(equal($relationship_code_c,"Baby"))
//)';

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/denorm_account_name.php


// 'account_name'
$dictionary['Contact']['fields']['account_name']['is_denormalized'] = true;
$dictionary['Contact']['fields']['account_name']['denormalized_field_name'] = 'denorm_account_name';

// 'denorm_account_name'
$dictionary['Contact']['fields']['denorm_account_name']['name'] = 'denorm_account_name';
$dictionary['Contact']['fields']['denorm_account_name']['type'] = 'varchar';
$dictionary['Contact']['fields']['denorm_account_name']['dbType'] = 'varchar';
$dictionary['Contact']['fields']['denorm_account_name']['vname'] = 'LBL_ACCOUNT_NAME';
$dictionary['Contact']['fields']['denorm_account_name']['len'] = 255;
$dictionary['Contact']['fields']['denorm_account_name']['comment'] = 'Name of the Company';
$dictionary['Contact']['fields']['denorm_account_name']['unified_search'] = true;
$dictionary['Contact']['fields']['denorm_account_name']['full_text_search'] = array (
  'enabled' => true,
  'searchable' => true,
  'boost' => 1.91,
);
$dictionary['Contact']['fields']['denorm_account_name']['audited'] = true;
$dictionary['Contact']['fields']['denorm_account_name']['required'] = false;
$dictionary['Contact']['fields']['denorm_account_name']['importable'] = 'required';
$dictionary['Contact']['fields']['denorm_account_name']['duplicate_on_record_copy'] = 'always';
$dictionary['Contact']['fields']['denorm_account_name']['merge_filter'] = 'selected';
$dictionary['Contact']['fields']['denorm_account_name']['denorm_from_module'] = 'Accounts';
$dictionary['Contact']['fields']['denorm_account_name']['studio'] = false;

?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_birthdate.php

 // created: 2023-08-30 13:01:13
$dictionary['Contact']['fields']['birthdate']['required']=false;
$dictionary['Contact']['fields']['birthdate']['audited']=true;
$dictionary['Contact']['fields']['birthdate']['comments']='The birthdate of the contact';
$dictionary['Contact']['fields']['birthdate']['duplicate_merge']='enabled';
$dictionary['Contact']['fields']['birthdate']['duplicate_merge_dom_value']='1';
$dictionary['Contact']['fields']['birthdate']['merge_filter']='disabled';
$dictionary['Contact']['fields']['birthdate']['calculated']=false;
$dictionary['Contact']['fields']['birthdate']['enable_range_search']=false;
$dictionary['Contact']['fields']['birthdate']['hidemassupdate']=false;

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/customer_journey_parent.php

// created: 2024-04-23 18:36:38
VardefManager::createVardef('Contacts', 'Contact', [
                                'customer_journey_parent',
                        ]);
?>
<?php
// Merged from modules/Contacts/Ext/Vardefs/ActivityLogs.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

$dictionary['Contact']['fields']['activity_logs'] =
    array(
        'name' => 'activity_logs',
        'type' => 'link',
        'relationship' => 'activitylogs_contacts',
        'source' => 'non-db',
        'vname' => 'LBL_ACTIVITY_LOGS',
    );
?>
<?php
// Merged from modules/Contacts/Ext/Vardefs/MarketoFields.php

/*
* Copyright (c) 2014-2015 SugarCRM Inc.  This product is licensed by SugarCRM
* pursuant to the terms of the End User License Agreement available at
* http://support.sugarcrm.com/06_Customer_Center/10_Master_Subscription_Agreements/10_Marketo/
*/

// Marketo Fields
$dictionary['Contact']['fields']['mkto_sync'] =
    array(
        'name' => 'mkto_sync',
        'vname' => 'LBL_MKTO_SYNC',
        'type' => 'bool',
        'default' => '0',
        'comment' => 'Should the Contact be synced to Marketo',
        'massupdate' => true,
        'audited' => true,
        'duplicate_merge' => true,
        'reportable' => true,
        'importable' => 'true',
    );

$dictionary['Contact']['fields']['mkto_id'] =
    array(
        'name' => 'mkto_id',
        'vname' => 'LBL_MKTO_ID',
        'audited' => true,
        'calculated' => false,
        'comment' => 'Associated Marketo Lead ID',
        'default' => NULL,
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

$dictionary['Contact']['fields']['mkto_lead_score'] =
    array(
        'name' => 'mkto_lead_score',
        'vname' => 'LBL_MKTO_LEAD_SCORE',
        'comment' => NULL,
        'type' => 'int',
        'default_value' => NULL,
        'audited' => true,
        'mass_update' => false,
        'duplicate_merge' => true,
        'reportable' => true,
        'importable' => 'true',
        'readonly' => true,
        'duplicate_on_record_copy' => 'no',
    );

$dictionary['Contact']['fields']['opportunity_role_fields']['relationship_fields']['mkto_id'] = 'opportunity_role_mkto_id';

$dictionary['Contact']['fields']['opportunity_role_mkto_id'] =
    array(
        'name' => 'opportunity_role_mkto_id',
        'type' => 'int',
        'source' => 'non-db',
        'vname' => 'LBL_OPPORTUNITY_ROLE_MKTO_ID',
        'link' => 'opportunities',
        'rname_link' => 'mkto_id',
        'disable_num_format' => true,
        'readonly' => true,
    );
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Contact']['full_text_search']=false;

?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_relationship_code_c.php

 // created: 2024-07-04 20:36:18
$dictionary['Contact']['fields']['relationship_code_c']['labelValue']='Relationship Code';
$dictionary['Contact']['fields']['relationship_code_c']['enforced']='';
$dictionary['Contact']['fields']['relationship_code_c']['dependency']='';
$dictionary['Contact']['fields']['relationship_code_c']['required_formula']='';
$dictionary['Contact']['fields']['relationship_code_c']['readonly_formula']='';
$dictionary['Contact']['fields']['relationship_code_c']['visibility_grid']=array (
  'trigger' => 'brand_select_c',
  'values' => 
  array (
    '' => 
    array (
    ),
    'Main' => 
    array (
      0 => '',
      1 => 'Sps',
      2 => 'Ptnr',
      3 => 'Dfct',
      4 => 'Son',
      5 => 'Dtr',
      6 => 'FChld',
      7 => 'Other',
      8 => 'StpD',
      9 => 'StpS',
      10 => 'GdnCh',
      11 => 'ExSp',
      12 => 'ExchS',
      13 => 'GrnCh',
      14 => 'Membr',
      15 => 'ASon',
      16 => 'ADtr',
    ),
    'YDR2' => 
    array (
      0 => '',
      1 => 'Sps',
      2 => 'Ptnr',
      3 => 'Dfct',
      4 => 'Son',
      5 => 'Dtr',
      6 => 'FChld',
      7 => 'Other',
      8 => 'StpD',
      9 => 'StpS',
      10 => 'GdnCh',
      11 => 'ExSp',
      12 => 'ExchS',
      13 => 'GrnCh',
      14 => 'Membr',
      15 => 'ASon',
      16 => 'ADtr',
    ),
    'LEC' => 
    array (
      0 => '',
      1 => 'Sps',
      2 => 'Ptnr',
      3 => 'Dfct',
      4 => 'Son',
      5 => 'Dtr',
      6 => 'FChld',
      7 => 'Other',
      8 => 'StpD',
      9 => 'StpS',
      10 => 'GdnCh',
      11 => 'ExSp',
      12 => 'ExchS',
      13 => 'GrnCh',
      14 => 'Membr',
      15 => 'ASon',
      16 => 'ADtr',
    ),
  ),
);

 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_university_name_c.php


$dictionary['Contact']['fields']['university_name_c']['labelValue']='University name';
$dictionary['Contact']['fields']['university_name_c']['full_text_search']=array (
  'enabled' => '0',
  'boost' => '1',
  'searchable' => false,
);
$dictionary['Contact']['fields']['university_name_c']['enforced']='';
$dictionary['Contact']['fields']['university_name_c']['dependency']='and(
isWithinRange($age_c,21,31)
,equal($full_time_student_c, "Yes")
)';
$dictionary['Contact']['fields']['university_name_c']['required_formula']='';
$dictionary['Contact']['fields']['university_name_c']['readonly_formula']='';
$dictionary['Contact']['fields']['university_name_c']['required']=true;


 
?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_full_time_student_c.php


$dictionary['Contact']['fields']['full_time_student_c']['labelValue']='Full Time Student';
$dictionary['Contact']['fields']['full_time_student_c']['enforced']='';
$dictionary['Contact']['fields']['full_time_student_c']['dependency']='isWithinRange($age_c,21,31)';
$dictionary['Contact']['fields']['full_time_student_c']['readonly_formula']='';
$dictionary['Contact']['fields']['full_time_student_c']['type']='enum';
$dictionary['Contact']['fields']['full_time_student_c']['options']='simple_yes_no_list';
$dictionary['Contact']['fields']['full_time_student_c']['default']='';
$dictionary['Contact']['fields']['full_time_student_c']['required']='true';


?>
<?php
// Merged from custom/Extension/modules/Contacts/Ext/Vardefs/sugarfield_disability_override_c.php

 // created: 2024-12-09 18:54:50
$dictionary['Contact']['fields']['disability_override_c']['labelValue']='Dependent Disabled?';
$dictionary['Contact']['fields']['disability_override_c']['enforced']='';
$dictionary['Contact']['fields']['disability_override_c']['dependency']='greaterThan($age_c,20)';
$dictionary['Contact']['fields']['disability_override_c']['required_formula']='';
$dictionary['Contact']['fields']['disability_override_c']['readonly_formula']='';
$dictionary['Contact']['fields']['disability_override_c']['visibility_grid']=array (
);

 
?>
