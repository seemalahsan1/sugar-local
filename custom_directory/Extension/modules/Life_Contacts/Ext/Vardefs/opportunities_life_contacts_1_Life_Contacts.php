<?php
// created: 2023-12-07 10:44:48
$dictionary["Life_Contacts"]["fields"]["opportunities_life_contacts_1"] = array (
  'name' => 'opportunities_life_contacts_1',
  'type' => 'link',
  'relationship' => 'opportunities_life_contacts_1',
  'source' => 'non-db',
  'module' => 'Opportunities',
  'bean_name' => 'Opportunity',
  'side' => 'right',
  'vname' => 'LBL_OPPORTUNITIES_LIFE_CONTACTS_1_FROM_LIFE_CONTACTS_TITLE',
  'id_name' => 'opportunities_life_contacts_1opportunities_ida',
  'link-type' => 'one',
);
$dictionary["Life_Contacts"]["fields"]["opportunities_life_contacts_1_name"] = array (
  'name' => 'opportunities_life_contacts_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_OPPORTUNITIES_LIFE_CONTACTS_1_FROM_OPPORTUNITIES_TITLE',
  'save' => true,
  'id_name' => 'opportunities_life_contacts_1opportunities_ida',
  'link' => 'opportunities_life_contacts_1',
  'table' => 'opportunities',
  'module' => 'Opportunities',
  'rname' => 'name',
);
$dictionary["Life_Contacts"]["fields"]["opportunities_life_contacts_1opportunities_ida"] = array (
  'name' => 'opportunities_life_contacts_1opportunities_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_OPPORTUNITIES_LIFE_CONTACTS_1_FROM_LIFE_CONTACTS_TITLE_ID',
  'id_name' => 'opportunities_life_contacts_1opportunities_ida',
  'link' => 'opportunities_life_contacts_1',
  'table' => 'opportunities',
  'module' => 'Opportunities',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
