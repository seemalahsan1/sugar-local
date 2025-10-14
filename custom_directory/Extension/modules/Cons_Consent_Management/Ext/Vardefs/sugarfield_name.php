<?php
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