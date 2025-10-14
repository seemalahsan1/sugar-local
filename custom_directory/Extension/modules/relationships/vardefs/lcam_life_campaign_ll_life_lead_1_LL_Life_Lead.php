<?php
// created: 2023-12-07 13:41:00
$dictionary["LL_Life_Lead"]["fields"]["lcam_life_campaign_ll_life_lead_1"] = array (
  'name' => 'lcam_life_campaign_ll_life_lead_1',
  'type' => 'link',
  'relationship' => 'lcam_life_campaign_ll_life_lead_1',
  'source' => 'non-db',
  'module' => 'LCAM_Life_Campaign',
  'bean_name' => 'LCAM_Life_Campaign',
  'side' => 'right',
  'vname' => 'LBL_LCAM_LIFE_CAMPAIGN_LL_LIFE_LEAD_1_FROM_LL_LIFE_LEAD_TITLE',
  'id_name' => 'lcam_life_campaign_ll_life_lead_1lcam_life_campaign_ida',
  'link-type' => 'one',
);
$dictionary["LL_Life_Lead"]["fields"]["lcam_life_campaign_ll_life_lead_1_name"] = array (
  'name' => 'lcam_life_campaign_ll_life_lead_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_LCAM_LIFE_CAMPAIGN_LL_LIFE_LEAD_1_FROM_LCAM_LIFE_CAMPAIGN_TITLE',
  'save' => true,
  'id_name' => 'lcam_life_campaign_ll_life_lead_1lcam_life_campaign_ida',
  'link' => 'lcam_life_campaign_ll_life_lead_1',
  'table' => 'lcam_life_campaign',
  'module' => 'LCAM_Life_Campaign',
  'rname' => 'name',
);
$dictionary["LL_Life_Lead"]["fields"]["lcam_life_campaign_ll_life_lead_1lcam_life_campaign_ida"] = array (
  'name' => 'lcam_life_campaign_ll_life_lead_1lcam_life_campaign_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_LCAM_LIFE_CAMPAIGN_LL_LIFE_LEAD_1_FROM_LL_LIFE_LEAD_TITLE_ID',
  'id_name' => 'lcam_life_campaign_ll_life_lead_1lcam_life_campaign_ida',
  'link' => 'lcam_life_campaign_ll_life_lead_1',
  'table' => 'lcam_life_campaign',
  'module' => 'LCAM_Life_Campaign',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
