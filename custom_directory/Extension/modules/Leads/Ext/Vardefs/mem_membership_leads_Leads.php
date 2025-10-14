<?php
// created: 2017-08-17 09:28:55
$dictionary["Lead"]["fields"]["mem_membership_leads"] = array (
  'name' => 'mem_membership_leads',
  'type' => 'link',
  'relationship' => 'mem_membership_leads',
  'source' => 'non-db',
  'module' => 'mem_Membership',
  'bean_name' => false,
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_MEM_MEMBERSHIP_TITLE',
  'id_name' => 'mem_membership_leadsmem_membership_ida',
);
$dictionary["Lead"]["fields"]["mem_membership_leads_name"] = array (
  'name' => 'mem_membership_leads_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_MEM_MEMBERSHIP_TITLE',
  'save' => true,
  'id_name' => 'mem_membership_leadsmem_membership_ida',
  'link' => 'mem_membership_leads',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'name',
);
$dictionary["Lead"]["fields"]["mem_membership_leadsmem_membership_ida"] = array (
  'name' => 'mem_membership_leadsmem_membership_ida',
  'type' => 'id',
  'source' => 'non-db',
  'vname' => 'LBL_MEM_MEMBERSHIP_LEADS_FROM_MEM_MEMBERSHIP_TITLE_ID',
  'id_name' => 'mem_membership_leadsmem_membership_ida',
  'link' => 'mem_membership_leads',
  'table' => 'mem_membership',
  'module' => 'mem_Membership',
  'rname' => 'id',
  'reportable' => false,
  'side' => 'left',
  'massupdate' => false,
  'duplicate_merge' => 'disabled',
  'hideacl' => true,
);
