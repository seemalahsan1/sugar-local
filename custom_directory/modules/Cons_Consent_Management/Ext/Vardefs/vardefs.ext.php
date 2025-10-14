<?php
// WARNING: The contents of this file are auto-generated.
?>
<?php
// Merged from custom/Extension/modules/Cons_Consent_Management/Ext/Vardefs/opportunities_cons_consent_management_1_Cons_Consent_Management.php

// created: 2023-12-07 10:36:00
$dictionary["Cons_Consent_Management"]["fields"]["opportunities_cons_consent_management_1"] = array (
  'name' => 'opportunities_cons_consent_management_1',
  'type' => 'link',
  'relationship' => 'opportunities_cons_consent_management_1',
  'source' => 'non-db',
  'module' => 'Opportunities',
  'bean_name' => 'Opportunity',
  'side' => 'right',
  'vname' => 'LBL_OPPORTUNITIES_CONS_CONSENT_MANAGEMENT_1_FROM_CONS_CONSENT_MANAGEMENT_TITLE',
  'id_name' => 'opportunities_cons_consent_management_1opportunities_ida',
  'link-type' => 'one',
);
$dictionary["Cons_Consent_Management"]["fields"]["opportunities_cons_consent_management_1_name"] = array (
  'name' => 'opportunities_cons_consent_management_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_OPPORTUNITIES_CONS_CONSENT_MANAGEMENT_1_FROM_OPPORTUNITIES_TITLE',
  'save' => true,
  'id_name' => 'opportunities_cons_consent_management_1opportunities_ida',
  'link' => 'opportunities_cons_consent_management_1',
  'table' => 'opportunities',
  'module' => 'Opportunities',
  'rname' => 'name',
);
$dictionary["Cons_Consent_Management"]["fields"]["opportunities_cons_consent_management_1opportunities_ida"] = array (
  'name' => 'opportunities_cons_consent_management_1opportunities_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_OPPORTUNITIES_CONS_CONSENT_MANAGEMENT_1_FROM_CONS_CONSENT_MANAGEMENT_TITLE_ID',
  'id_name' => 'opportunities_cons_consent_management_1opportunities_ida',
  'link' => 'opportunities_cons_consent_management_1',
  'table' => 'opportunities',
  'module' => 'Opportunities',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/Cons_Consent_Management/Ext/Vardefs/sugarfield_description.php

 // created: 2023-12-07 10:39:12
$dictionary['Cons_Consent_Management']['fields']['description']['audited']=false;
$dictionary['Cons_Consent_Management']['fields']['description']['massupdate']=false;
$dictionary['Cons_Consent_Management']['fields']['description']['hidemassupdate']=false;
$dictionary['Cons_Consent_Management']['fields']['description']['comments']='Full text of the note';
$dictionary['Cons_Consent_Management']['fields']['description']['duplicate_merge']='enabled';
$dictionary['Cons_Consent_Management']['fields']['description']['duplicate_merge_dom_value']='1';
$dictionary['Cons_Consent_Management']['fields']['description']['merge_filter']='disabled';
$dictionary['Cons_Consent_Management']['fields']['description']['unified_search']=false;
$dictionary['Cons_Consent_Management']['fields']['description']['full_text_search']=array (
  'enabled' => true,
  'boost' => '0.5',
  'searchable' => true,
);
$dictionary['Cons_Consent_Management']['fields']['description']['calculated']=false;
$dictionary['Cons_Consent_Management']['fields']['description']['rows']='6';
$dictionary['Cons_Consent_Management']['fields']['description']['cols']='80';

 
?>
<?php
// Merged from custom/Extension/modules/Cons_Consent_Management/Ext/Vardefs/ll_life_lead_cons_consent_management_1_Cons_Consent_Management.php

// created: 2023-12-07 10:43:28
$dictionary["Cons_Consent_Management"]["fields"]["ll_life_lead_cons_consent_management_1"] = array (
  'name' => 'll_life_lead_cons_consent_management_1',
  'type' => 'link',
  'relationship' => 'll_life_lead_cons_consent_management_1',
  'source' => 'non-db',
  'module' => 'LL_Life_Lead',
  'bean_name' => 'LL_Life_Lead',
  'side' => 'right',
  'vname' => 'LBL_LL_LIFE_LEAD_CONS_CONSENT_MANAGEMENT_1_FROM_CONS_CONSENT_MANAGEMENT_TITLE',
  'id_name' => 'll_life_lead_cons_consent_management_1ll_life_lead_ida',
  'link-type' => 'one',
);
$dictionary["Cons_Consent_Management"]["fields"]["ll_life_lead_cons_consent_management_1_name"] = array (
  'name' => 'll_life_lead_cons_consent_management_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_LL_LIFE_LEAD_CONS_CONSENT_MANAGEMENT_1_FROM_LL_LIFE_LEAD_TITLE',
  'save' => true,
  'id_name' => 'll_life_lead_cons_consent_management_1ll_life_lead_ida',
  'link' => 'll_life_lead_cons_consent_management_1',
  'table' => 'll_life_lead',
  'module' => 'LL_Life_Lead',
  'rname' => 'full_name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["Cons_Consent_Management"]["fields"]["ll_life_lead_cons_consent_management_1ll_life_lead_ida"] = array (
  'name' => 'll_life_lead_cons_consent_management_1ll_life_lead_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_LL_LIFE_LEAD_CONS_CONSENT_MANAGEMENT_1_FROM_CONS_CONSENT_MANAGEMENT_TITLE_ID',
  'id_name' => 'll_life_lead_cons_consent_management_1ll_life_lead_ida',
  'link' => 'll_life_lead_cons_consent_management_1',
  'table' => 'll_life_lead',
  'module' => 'LL_Life_Lead',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);

?>
<?php
// Merged from custom/Extension/modules/Cons_Consent_Management/Ext/Vardefs/sugarfield_name.php

 // created: 2023-12-07 13:06:16
$dictionary['Cons_Consent_Management']['fields']['name']['len']='255';
$dictionary['Cons_Consent_Management']['fields']['name']['audited']=false;
$dictionary['Cons_Consent_Management']['fields']['name']['massupdate']=false;
$dictionary['Cons_Consent_Management']['fields']['name']['hidemassupdate']=false;
$dictionary['Cons_Consent_Management']['fields']['name']['importable']='false';
$dictionary['Cons_Consent_Management']['fields']['name']['duplicate_merge']='disabled';
$dictionary['Cons_Consent_Management']['fields']['name']['duplicate_merge_dom_value']=0;
$dictionary['Cons_Consent_Management']['fields']['name']['merge_filter']='disabled';
$dictionary['Cons_Consent_Management']['fields']['name']['unified_search']=false;
$dictionary['Cons_Consent_Management']['fields']['name']['full_text_search']=array (
  'enabled' => true,
  'boost' => '1.55',
  'searchable' => true,
);
$dictionary['Cons_Consent_Management']['fields']['name']['calculated']='1';
$dictionary['Cons_Consent_Management']['fields']['name']['formula']='concat("Consent change for ",related($ll_life_lead_cons_consent_management_1,"name")," on ",toString($date_entered))';
$dictionary['Cons_Consent_Management']['fields']['name']['enforced']=true;

 
?>
<?php
// Merged from custom/Extension/modules/Cons_Consent_Management/Ext/Vardefs/sugarfield_consent_expiry_c.php

 // created: 2024-04-09 21:21:01
$dictionary['Cons_Consent_Management']['fields']['consent_expiry_c']['duplicate_merge_dom_value']=0;
$dictionary['Cons_Consent_Management']['fields']['consent_expiry_c']['labelValue']='Consent Expiry';
$dictionary['Cons_Consent_Management']['fields']['consent_expiry_c']['calculated']='1';
$dictionary['Cons_Consent_Management']['fields']['consent_expiry_c']['formula']='addDays(now(),84)';
$dictionary['Cons_Consent_Management']['fields']['consent_expiry_c']['enforced']='1';
$dictionary['Cons_Consent_Management']['fields']['consent_expiry_c']['dependency']='';
$dictionary['Cons_Consent_Management']['fields']['consent_expiry_c']['required_formula']='';
$dictionary['Cons_Consent_Management']['fields']['consent_expiry_c']['readonly_formula']='';

 
?>
<?php
// Merged from custom/Extension/modules/Cons_Consent_Management/Ext/Vardefs/full_text_search_admin.php

 // created: 2024-06-26 17:05:29
$dictionary['Cons_Consent_Management']['full_text_search']=true;

?>
