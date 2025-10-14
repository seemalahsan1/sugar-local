<?php
// created: 2023-12-08 12:52:18
$dictionary["LL_Life_Lead"]["fields"]["businesscenters_ll_life_lead_1"] = array (
  'name' => 'businesscenters_ll_life_lead_1',
  'type' => 'link',
  'relationship' => 'businesscenters_ll_life_lead_1',
  'source' => 'non-db',
  'module' => 'BusinessCenters',
  'bean_name' => 'BusinessCenter',
  'side' => 'right',
  'vname' => 'LBL_BUSINESSCENTERS_LL_LIFE_LEAD_1_FROM_LL_LIFE_LEAD_TITLE',
  'id_name' => 'businesscenters_ll_life_lead_1businesscenters_ida',
  'link-type' => 'one',
);
$dictionary["LL_Life_Lead"]["fields"]["businesscenters_ll_life_lead_1_name"] = array (
  'name' => 'businesscenters_ll_life_lead_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_BUSINESSCENTERS_LL_LIFE_LEAD_1_FROM_BUSINESSCENTERS_TITLE',
  'save' => true,
  'id_name' => 'businesscenters_ll_life_lead_1businesscenters_ida',
  'link' => 'businesscenters_ll_life_lead_1',
  'table' => 'business_centers',
  'module' => 'BusinessCenters',
  'rname' => 'name',
);
$dictionary["LL_Life_Lead"]["fields"]["businesscenters_ll_life_lead_1businesscenters_ida"] = array (
  'name' => 'businesscenters_ll_life_lead_1businesscenters_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_BUSINESSCENTERS_LL_LIFE_LEAD_1_FROM_LL_LIFE_LEAD_TITLE_ID',
  'id_name' => 'businesscenters_ll_life_lead_1businesscenters_ida',
  'link' => 'businesscenters_ll_life_lead_1',
  'table' => 'business_centers',
  'module' => 'BusinessCenters',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
