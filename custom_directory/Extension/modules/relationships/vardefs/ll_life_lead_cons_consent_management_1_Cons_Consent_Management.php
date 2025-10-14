<?php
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
