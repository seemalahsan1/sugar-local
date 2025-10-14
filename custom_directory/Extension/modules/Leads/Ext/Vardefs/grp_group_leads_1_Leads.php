<?php
// created: 2018-03-22 12:12:02
$dictionary["Lead"]["fields"]["grp_group_leads_1"] = array (
  'name' => 'grp_group_leads_1',
  'type' => 'link',
  'relationship' => 'grp_group_leads_1',
  'source' => 'non-db',
  'module' => 'GRP_Group',
  'bean_name' => 'GRP_Group',
  'side' => 'right',
  'vname' => 'LBL_GRP_GROUP_LEADS_1_FROM_LEADS_TITLE',
  'id_name' => 'grp_group_leads_1grp_group_ida',
  'link-type' => 'one',
);
$dictionary["Lead"]["fields"]["grp_group_leads_1_name"] = array (
  'name' => 'grp_group_leads_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_GRP_GROUP_LEADS_1_FROM_GRP_GROUP_TITLE',
  'save' => true,
  'id_name' => 'grp_group_leads_1grp_group_ida',
  'link' => 'grp_group_leads_1',
  'table' => 'grp_group',
  'module' => 'GRP_Group',
  'rname' => 'name',
);
$dictionary["Lead"]["fields"]["grp_group_leads_1grp_group_ida"] = array (
  'name' => 'grp_group_leads_1grp_group_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_GRP_GROUP_LEADS_1_FROM_LEADS_TITLE_ID',
  'id_name' => 'grp_group_leads_1grp_group_ida',
  'link' => 'grp_group_leads_1',
  'table' => 'grp_group',
  'module' => 'GRP_Group',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'right',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
