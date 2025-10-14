<?php
// created: 2023-12-07 16:39:51
$dictionary["LL_Life_Lead"]["fields"]["opportunities_ll_life_lead_1"] = array (
  'name' => 'opportunities_ll_life_lead_1',
  'type' => 'link',
  'relationship' => 'opportunities_ll_life_lead_1',
  'source' => 'non-db',
  'module' => 'Opportunities',
  'bean_name' => 'Opportunity',
  'side' => 'right',
  'vname' => 'LBL_OPPORTUNITIES_LL_LIFE_LEAD_1_FROM_LL_LIFE_LEAD_TITLE',
  'id_name' => 'opportunities_ll_life_lead_1opportunities_ida',
  'link-type' => 'one',
);
$dictionary["LL_Life_Lead"]["fields"]["opportunities_ll_life_lead_1_name"] = array (
  'name' => 'opportunities_ll_life_lead_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_OPPORTUNITIES_LL_LIFE_LEAD_1_FROM_OPPORTUNITIES_TITLE',
  'save' => true,
  'id_name' => 'opportunities_ll_life_lead_1opportunities_ida',
  'link' => 'opportunities_ll_life_lead_1',
  'table' => 'opportunities',
  'module' => 'Opportunities',
  'rname' => 'name',
);
$dictionary["LL_Life_Lead"]["fields"]["opportunities_ll_life_lead_1opportunities_ida"] = array (
  'name' => 'opportunities_ll_life_lead_1opportunities_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_OPPORTUNITIES_LL_LIFE_LEAD_1_FROM_LL_LIFE_LEAD_TITLE_ID',
  'id_name' => 'opportunities_ll_life_lead_1opportunities_ida',
  'link' => 'opportunities_ll_life_lead_1',
  'table' => 'opportunities',
  'module' => 'Opportunities',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
