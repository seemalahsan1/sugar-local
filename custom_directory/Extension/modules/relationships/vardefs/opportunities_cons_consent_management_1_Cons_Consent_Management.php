<?php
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
